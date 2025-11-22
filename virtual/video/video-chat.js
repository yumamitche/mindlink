// video-chat/video-chat.js

let localStream, remoteStream, pc, role;

const api = async (action, data) => {
    const form = data ? Object.entries(data).map(([k,v]) => encodeURIComponent(k)+'='+encodeURIComponent(v)).join('&') : '';
    const res = await fetch(`api.php?action=${action}`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: form
    });
    return res.json();
};

function setRole(r) {
    role = r;
    console.log('Role set:', r);
    document.getElementById('role-select').style.display = 'none';
    document.getElementById('controls').style.display = '';
    document.getElementById('startBtn').style.display = r === 'social_worker' ? '' : 'none';
    document.getElementById('joinBtn').style.display = r === 'client' ? '' : 'none';
}

async function startCall() {
    await setupMedia();
    pc = createPeerConnection();
    const offer = await pc.createOffer();
    await pc.setLocalDescription(offer);
    await api('start_call', {offer: JSON.stringify(offer)});
    console.log('Call started, offer sent');
    pollSignaling();
}

async function joinCall() {
    await setupMedia();
    console.log('Client ready, polling for offer');
    pollForOffer();
}

async function pollForOffer() {
    let pollCount = 0;
    const maxPolls = 120; // 2 minutes max
    
    const poll = async () => {
        try {
            const res = await fetch('api.php?action=poll', {
                cache: 'no-cache',
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache',
                    'Expires': '0'
                }
            });
            const data = await res.json();
            
            if (data.status === 'waiting' && data.offer) {
                await handleOffer(data.offer);
            } else if (pollCount < maxPolls) {
                pollCount++;
                const delay = pollCount < 20 ? 500 : 1000;
                setTimeout(poll, delay);
            } else {
                console.warn('Polling timeout - no offer received');
            }
        } catch (error) {
            console.error('Polling error:', error);
            if (pollCount < maxPolls) {
                pollCount++;
                setTimeout(poll, 1000);
            }
        }
    };
    poll();
}

async function handleOffer(offerStr) {
    pc = createPeerConnection();
    await pc.setRemoteDescription(new RTCSessionDescription(JSON.parse(offerStr)));
    console.log('Received offer, set remote description');
    const answer = await pc.createAnswer();
    await pc.setLocalDescription(answer);
    await api('send_answer', {answer: JSON.stringify(answer)});
    console.log('Sent answer');
    pollSignaling();
}

function createPeerConnection() {
    const config = {
        iceServers: [
            // STUN servers for NAT discovery
            {urls: 'stun:stun.l.google.com:19302'},
            {urls: 'stun:stun1.l.google.com:19302'},
            {urls: 'stun:stun2.l.google.com:19302'},
            {urls: 'stun:stun3.l.google.com:19302'},
            {urls: 'stun:stun4.l.google.com:19302'},
            {urls: 'stun:stun.stunprotocol.org:3478'},
            {urls: 'stun:stun.voiparound.com'},
            {urls: 'stun:stun.voipbuster.com'},
            {urls: 'stun:stun.voipstunt.com'},
            {urls: 'stun:stun.counterpath.com'},
            {urls: 'stun:stun.1und1.de'},
            {urls: 'stun:stun.gmx.net'},
            {urls: 'stun:stun.schlund.de'},
            // TURN servers for NAT traversal (free public TURN servers)
            {
                urls: 'turn:numb.viagenie.ca',
                credential: 'muazkh',
                username: 'webrtc@live.com'
            },
            {
                urls: 'turn:192.158.29.39:3478?transport=udp',
                credential: 'JZEOEt2V3Qb0y27GRntt2u2PAYA=',
                username: '28224511:1379330808'
            },
            {
                urls: 'turn:192.158.29.39:3478?transport=tcp',
                credential: 'JZEOEt2V3Qb0y27GRntt2u2PAYA=',
                username: '28224511:1379330808'
            }
        ],
        iceCandidatePoolSize: 20,
        iceTransportPolicy: 'all',
        bundlePolicy: 'max-bundle',
        rtcpMuxPolicy: 'require'
    };
    const pc = new RTCPeerConnection(config);

    pc.onicecandidate = e => {
        if (e.candidate) {
            console.log('Sending ICE candidate', e.candidate);
            api('send_candidate', {candidate: JSON.stringify(e.candidate), role});
        }
    };

    pc.ontrack = e => {
        console.log('Received remote track', e.track);
        if (!remoteStream) {
            remoteStream = new MediaStream();
            document.getElementById('remoteVideo').srcObject = remoteStream;
        }
        remoteStream.addTrack(e.track);
    };

    // Add connection state monitoring
    pc.onconnectionstatechange = () => {
        console.log('PC connectionState:', pc.connectionState);
        if (pc.connectionState === 'connected') {
            console.log('WebRTC connection established successfully');
            document.getElementById('status').textContent = 'Connected';
            document.getElementById('status').style.backgroundColor = '#4CAF50';
        } else if (pc.connectionState === 'connecting') {
            console.log('WebRTC connection in progress...');
            document.getElementById('status').textContent = 'Connecting...';
            document.getElementById('status').style.backgroundColor = '#FF9800';
        } else if (pc.connectionState === 'disconnected') {
            console.warn('WebRTC connection disconnected');
            document.getElementById('status').textContent = 'Disconnected';
            document.getElementById('status').style.backgroundColor = '#f44336';
            // Try to reconnect
            setTimeout(() => {
                if (pc && pc.connectionState === 'disconnected') {
                    console.log('Attempting to reconnect...');
                    reconnectCall();
                }
            }, 3000);
        } else if (pc.connectionState === 'failed') {
            console.error('WebRTC connection failed');
            document.getElementById('status').textContent = 'Connection Failed';
            document.getElementById('status').style.backgroundColor = '#f44336';
            // Try to reconnect with new peer connection
            setTimeout(() => {
                console.log('Attempting to restart call...');
                restartCall();
            }, 5000);
        }
    };

    pc.oniceconnectionstatechange = () => {
        console.log('ICE connection state changed:', pc.iceConnectionState);
        if (pc.iceConnectionState === 'failed') {
            console.error('ICE connection failed - trying to restart ICE');
            pc.restartIce();
        }
    };

    // Monitor ICE gathering state
    pc.onicegatheringstatechange = () => {
        console.log('ICE gathering state:', pc.iceGatheringState);
    };

    // Monitor signaling state
    pc.onsignalingstatechange = () => {
        console.log('Signaling state:', pc.signalingState);
    };

    if (localStream) {
        localStream.getTracks().forEach(track => {
            console.log('Adding local track', track);
            pc.addTrack(track, localStream);
        });
    }

    return pc;
}

async function setupMedia() {
    try {
        // Check if getUserMedia is supported
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error('getUserMedia is not supported in this browser');
        }

        // Request media with constraints
        const constraints = {
            video: {
                width: { ideal: 1280 },
                height: { ideal: 720 },
                frameRate: { ideal: 30, max: 60 }
            },
            audio: {
                echoCancellation: true,
                noiseSuppression: true,
                autoGainControl: true
            }
        };

        localStream = await navigator.mediaDevices.getUserMedia(constraints);
        document.getElementById('localVideo').srcObject = localStream;
        console.log('Local media stream started');
        
        // Add error handling for media tracks
        localStream.getTracks().forEach(track => {
            track.onended = () => {
                console.warn('Media track ended:', track.kind);
            };
        });
        
    } catch (error) {
        console.error('Error accessing media devices:', error);
        throw error;
    }
}

async function pollSignaling() {
    let lastOffererIndex = 0, lastAnswererIndex = 0;
    let pollCount = 0;
    const maxPolls = 300; // 5 minutes max

    const poll = async () => {
        try {
            const res = await fetch('api.php?action=poll', {
                cache: 'no-cache',
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache',
                    'Expires': '0'
                }
            });
            const data = await res.json();

        // Auto end call if other user ends it
       if (data.status === 'ended') {
    console.log('Remote party ended the call.');
    
    // Use a slight delay to ensure endCall finishes cleanly
    endCall();

    // Delay the alert to prevent rendering conflicts on mobile
    setTimeout(() => {
      Swal.fire({
        title: 'Call Ended',
        text: 'The other user has ended the video call.',
        icon: 'info',
        confirmButtonText: 'OK'
      }).then(() => {
        // Optional: reload page after OK
        location.reload();
      });
    }, 300);

    return; // stop polling
}

        if (data.answer && pc.signalingState !== 'stable') {
            console.log('Setting remote description with answer');
            await pc.setRemoteDescription(new RTCSessionDescription(JSON.parse(data.answer)));
        }

        if (role === 'social_worker' && data.answererCandidates) {
            for (let i = lastAnswererIndex; i < data.answererCandidates.length; i++) {
                const c = data.answererCandidates[i];
                if (c) {
                    try { await pc.addIceCandidate(new RTCIceCandidate(JSON.parse(c))); } catch (err) { console.error(err); }
                }
            }
            lastAnswererIndex = data.answererCandidates.length;
        } else if (role === 'client' && data.offererCandidates) {
            for (let i = lastOffererIndex; i < data.offererCandidates.length; i++) {
                const c = data.offererCandidates[i];
                if (c) {
                    try { await pc.addIceCandidate(new RTCIceCandidate(JSON.parse(c))); } catch (err) { console.error(err); }
                }
            }
            lastOffererIndex = data.offererCandidates.length;
        }

        // Continue polling with adaptive delay
        if (pollCount < maxPolls) {
            pollCount++;
            let delay = 500;
            if (pollCount > 30) delay = 1000;
            if (pollCount > 60) delay = 1500;
            
            setTimeout(poll, delay);
        } else {
            console.warn('Signaling polling timeout');
        }
    } catch (error) {
        console.error('Signaling polling error:', error);
        if (pollCount < maxPolls) {
            pollCount++;
            setTimeout(poll, 1000);
        }
    }
    };

    poll();
}

function endCall() {
    console.log('Ending call...');

    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
        localStream = null;
    }

    if (remoteStream) {
        remoteStream.getTracks().forEach(track => track.stop());
        remoteStream = null;
    }

    if (pc) {
        pc.close();
        pc = null;
    }

    const remoteVideo = document.getElementById('remoteVideo');
    const localVideo = document.getElementById('localVideo');
    if (remoteVideo) {
        remoteVideo.srcObject = null;
        remoteVideo.pause();
    }
    if (localVideo) {
        localVideo.srcObject = null;
        localVideo.pause();
    }

    // Notify server only if this user initiates the end
    api('end_call', {role}).catch(err => console.warn('Error notifying server:', err));

    // Reset the UI — Use timeout for safe DOM update
    setTimeout(() => {
        document.getElementById('role-select').style.display = '';
        document.getElementById('controls').style.display = 'none';
        document.getElementById('videos').style.display = 'none';

        // Optional: Reload page after ending (to fully reset state)
        location.reload();
    }, 300);
}

// === MEDIA CONTROL FUNCTIONS ===

// Toggle microphone on/off
function toggleLocalAudio() {
    if (!localStream) return;
    localStream.getAudioTracks().forEach(track => {
        track.enabled = !track.enabled;
        console.log(`Microphone ${track.enabled ? 'enabled' : 'muted'}`);
    });
}

// Toggle camera on/off
function toggleLocalVideo() {
    if (!localStream) return;
    localStream.getVideoTracks().forEach(track => {
        track.enabled = !track.enabled;
        console.log(`Camera ${track.enabled ? 'enabled' : 'disabled'}`);
    });
}

// Toggle screen sharing on/off
let screenStream = null;
async function toggleScreenShare() {
    if (!pc) return;

    if (!screenStream) {
        try {
            screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
            const screenTrack = screenStream.getVideoTracks()[0];

            // Replace video track in peer connection
            const sender = pc.getSenders().find(s => s.track && s.track.kind === 'video');
            if (sender) sender.replaceTrack(screenTrack);

            // Update local preview
            document.getElementById('localVideo').srcObject = screenStream;

            // When user stops sharing, revert to camera
            screenTrack.onended = () => {
                stopScreenShare();
            };

            console.log('Screen sharing started');
        } catch (err) {
            console.error('Error starting screen share:', err);
        }
    } else {
        stopScreenShare();
    }
}

function stopScreenShare() {
    if (screenStream) {
        screenStream.getTracks().forEach(track => track.stop());
        screenStream = null;
    }
    if (localStream) {
        const cameraTrack = localStream.getVideoTracks()[0];
        const sender = pc.getSenders().find(s => s.track && s.track.kind === 'video');
        if (sender) sender.replaceTrack(cameraTrack);
        document.getElementById('localVideo').srcObject = localStream;
    }
    console.log('Screen sharing stopped');
}

// === SCREEN RECORDING ===
let mediaRecorder;
let recordedChunks = [];

function startScreenRecording() {
    if (!remoteStream) {
        console.warn('No remote stream to record');
        return;
    }
    mediaRecorder = new MediaRecorder(remoteStream, { mimeType: 'video/webm; codecs=vp9' });
    recordedChunks = [];

    mediaRecorder.ondataavailable = event => {
        if (event.data.size > 0) recordedChunks.push(event.data);
    };
    mediaRecorder.onstop = saveRecording;

    mediaRecorder.start();
    console.log('Screen recording started');
}

function stopScreenRecording() {
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
        console.log('Screen recording stopped');
    }
}

function saveRecording() {
    const blob = new Blob(recordedChunks, { type: 'video/webm' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.style.display = 'none';
    a.href = url;
    a.download = `recording_${Date.now()}.webm`;
    document.body.appendChild(a);
    a.click();
    setTimeout(() => {
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }, 100);
}

// Reconnection functions
async function reconnectCall() {
    if (!pc || pc.connectionState === 'connected') return;
    
    console.log('Attempting to reconnect call...');
    try {
        // Try to restart ICE
        if (pc.iceConnectionState === 'failed') {
            pc.restartIce();
        }
        
        // If we have an offer, try to create a new answer
        if (role === 'client' && pc.signalingState === 'have-remote-offer') {
            const answer = await pc.createAnswer();
            await pc.setLocalDescription(answer);
            await api('send_answer', {answer: JSON.stringify(answer)});
            console.log('Sent reconnection answer');
        }
    } catch (error) {
        console.error('Reconnection failed:', error);
    }
}

async function restartCall() {
    console.log('Restarting call with new peer connection...');
    
    // Clean up existing connection
    if (pc) {
        pc.close();
        pc = null;
    }
    
    // Wait a moment before restarting
    setTimeout(async () => {
        try {
            if (role === 'social_worker') {
                await startCall();
            } else if (role === 'client') {
                await joinCall();
            }
        } catch (error) {
            console.error('Call restart failed:', error);
        }
    }, 2000);
}

// Add connection quality monitoring
function monitorConnectionQuality() {
    if (!pc) return;
    
    setInterval(async () => {
        if (pc.connectionState === 'connected') {
            try {
                const stats = await pc.getStats();
                let audioLevel = 0;
                let videoBitrate = 0;
                
                stats.forEach(report => {
                    if (report.type === 'media-source' && report.kind === 'audio') {
                        audioLevel = report.audioLevel || 0;
                    }
                    if (report.type === 'outbound-rtp' && report.kind === 'video') {
                        videoBitrate = report.bytesSent || 0;
                    }
                });
                
                console.log('Connection quality - Audio level:', audioLevel, 'Video bitrate:', videoBitrate);
            } catch (error) {
                console.error('Error getting connection stats:', error);
            }
        }
    }, 10000); // Check every 10 seconds
}
