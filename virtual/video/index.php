<?php
session_start();
$userType = isset($_SESSION['type']) ? $_SESSION['type'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Video Chat (Polling)</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.min.css"/>
  <style>
    :root {
      --primary-color: #6366f1;
      --primary-hover: #4f46e5;
      --danger-color: #ef4444;
      --danger-hover: #dc2626;
      --dark-color: #1e293b;
      --light-color: #f8fafc;
      --success-color: #10b981;
      --warning-color: #f59e0b;
      --glass-bg: rgba(255, 255, 255, 0.1);
      --glass-border: rgba(255, 255, 255, 0.2);
      --card-bg: rgba(15, 23, 42, 0.8);
      --text-primary: #f1f5f9;
      --text-secondary: #94a3b8;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: var(--text-primary);
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: stretch;
    }
    
    .zoom-header {
      background: var(--dark-color);
      color: var(--text-primary);
      padding: 18px 0;
      text-align: center;
      font-size: 1.7rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
      border-bottom: 1px solid var(--glass-border);
      position: relative;
      z-index: 10;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    
    .zoom-header i {
      margin-right: 12px;
      color: var(--primary-color);
      font-size: 1.8rem;
    }
    
    .zoom-toolbar {
      background: var(--card-bg);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 12px 0;
      gap: 16px;
      box-shadow: 0 -4px 30px rgba(0, 0, 0, 0.3);
      border-top: 1px solid var(--glass-border);
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100vw;
      z-index: 100;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    
    .zoom-toolbar .button {
      background: var(--glass-bg);
      color: var(--text-primary);
      border: 1px solid var(--glass-border);
      padding: 12px 24px;
      border-radius: 12px;
      cursor: pointer;
      font-size: 15px;
      font-weight: 500;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      min-width: 44px;
      justify-content: center;
      height: 48px;
    }
    
    .zoom-toolbar .button:hover {
      background: var(--primary-color);
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
      border-color: transparent;
    }
    
    .zoom-toolbar .button:active {
      transform: translateY(0);
    }
    
    .zoom-toolbar .button.recording {
      background: var(--danger-color);
      animation: pulse 1.5s infinite;
      border-color: transparent;
    }
    
    .zoom-toolbar .button.success {
      background: var(--success-color);
      border-color: transparent;
    }
    
    .zoom-toolbar .button.warning {
      background: var(--warning-color);
      color: var(--dark-color);
      border-color: transparent;
    }
    
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
      70% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
      100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
    
    .zoom-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 30px 20px 120px;
      min-height: 0;
      position: relative;
      overflow: hidden;
    }
    
    .zoom-info {
      margin: 18px 0 24px;
      color: var(--text-primary);
      font-size: 1.05rem;
      text-align: center;
      background: var(--glass-bg);
      border-radius: 16px;
      padding: 16px 24px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      max-width: 600px;
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      line-height: 1.6;
    }
    
    .zoom-info b {
      color: var(--primary-color);
      font-weight: 600;
    }
    
    #role-select {
      margin: 20px 0 30px;
      display: flex;
      flex-direction: row;
      gap: 24px;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
    }
    
    .button {
      background-color: var(--primary-color);
      color: white;
      border: none;
      padding: 14px 32px;
      margin: 5px;
      border-radius: 12px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 500;
      box-shadow: 0 4px 20px rgba(99, 102, 241, 0.3);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      align-items: center;
      gap: 10px;
      letter-spacing: 0.5px;
    }
    
    .button i {
      font-size: 1.1rem;
    }
    
    .button:hover {
      background-color: var(--primary-hover);
      transform: translateY(-3px);
      box-shadow: 0 6px 25px rgba(99, 102, 241, 0.4);
    }
    
    .button:active {
      transform: translateY(0);
    }
    
    #videos {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 20px;
      position: relative;
      width: 100vw;
      max-width: 1000px;
      gap: 24px;
      transition: all 0.3s;
    }
    
    .video-card {
      background: var(--card-bg);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      overflow: hidden;
      width: 800px;
      height: 450px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      aspect-ratio: 16/9;
      border: 1px solid var(--glass-border);
    }
    
    .video-card::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(99, 102, 241, 0));
      z-index: 1;
      pointer-events: none;
      border-radius: inherit;
    }
    
    .small-video {
      width: 220px;
      height: 124px;
      aspect-ratio: 16/9;
      border: 2px solid var(--glass-border);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      position: absolute;
      bottom: 24px;
      right: 24px;
      background: #000;
      z-index: 2;
      transition: all 0.3s ease;
      aspect-ratio: 16/9;
    }
    
    /* Fullscreen: keep layout, expand remote to fit screen */
    #videos.fullscreen-active {
      max-width: 100vw;
      width: 100vw;
      height: 100vh;
    }
    #videos.fullscreen-active .video-card {
      width: 100vw;
      height: 100vh;
      max-width: 100vw;
      max-height: 100vh;
      aspect-ratio: auto;
    }
    #videos.fullscreen-active #remoteVideo {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    /* Minimal UI when in fullscreen: show only videos and bottom controls */
    body.fullscreen-minimal .zoom-header,
    body.fullscreen-minimal .zoom-info,
    body.fullscreen-minimal #role-select,
    body.fullscreen-minimal .bubbles,
    body.fullscreen-minimal .notification {
      display: none !important;
    }
    body.fullscreen-minimal .zoom-main {
      padding-top: 10px;
      padding-bottom: 100px; /* leave space for toolbar */
    }
    
    .video-card .name-label {
      position: absolute;
      bottom: 16px;
      left: 20px;
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      padding: 8px 16px;
      border-radius: 50px;
      font-size: 1rem;
      letter-spacing: 0.5px;
      font-weight: 500;
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      border: 1px solid var(--glass-border);
      z-index: 3;
    }
    
    video {
      width: 100%;
      height: 100%;
      background: #000;
      object-fit: cover;
      transition: all 0.3s;
    }
    
    .connection-status {
      position: absolute;
      top: 16px;
      right: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      padding: 8px 16px;
      border-radius: 50px;
      font-size: 0.9rem;
      z-index: 5;
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
    }
    
    .connection-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #ccc;
    }
    
    .connection-dot.connected {
      background: var(--success-color);
      animation: pulse 2s infinite;
    }
    
    /* Floating bubbles background */
    .bubbles {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: -1;
    }
    
    .bubble {
      position: absolute;
      bottom: -100px;
      background: rgba(99, 102, 241, 0.1);
      border-radius: 50%;
      animation: float 15s infinite ease-in;
    }
    
    .bubble:nth-child(1) {
      width: 40px;
      height: 40px;
      left: 10%;
      animation-duration: 20s;
    }
    
    .bubble:nth-child(2) {
      width: 20px;
      height: 20px;
      left: 20%;
      animation-duration: 15s;
      animation-delay: 2s;
    }
    
    .bubble:nth-child(3) {
      width: 50px;
      height: 50px;
      left: 35%;
      animation-duration: 25s;
      animation-delay: 4s;
    }
    
    .bubble:nth-child(4) {
      width: 80px;
      height: 80px;
      left: 50%;
      animation-duration: 30s;
      animation-delay: 1s;
    }
    
    .bubble:nth-child(5) {
      width: 35px;
      height: 35px;
      left: 55%;
      animation-duration: 18s;
      animation-delay: 5s;
    }
    
    .bubble:nth-child(6) {
      width: 60px;
      height: 60px;
      left: 65%;
      animation-duration: 22s;
      animation-delay: 3s;
    }
    
    .bubble:nth-child(7) {
      width: 25px;
      height: 25px;
      left: 75%;
      animation-duration: 17s;
      animation-delay: 7s;
    }
    
    .bubble:nth-child(8) {
      width: 45px;
      height: 45px;
      left: 80%;
      animation-duration: 19s;
      animation-delay: 6s;
    }
    
    .bubble:nth-child(9) {
      width: 30px;
      height: 30px;
      left: 90%;
      animation-duration: 16s;
      animation-delay: 8s;
    }
    
    @keyframes float {
      0% {
        bottom: -100px;
        transform: translateX(0);
      }
      50% {
        transform: translateX(100px);
      }
      100% {
        bottom: 100vh;
        transform: translateX(-200px);
      }
    }
    
    /* Responsive for tablets */
    @media (max-width: 1100px) {
      #videos {
        max-width: 98vw;
      }
      .video-card {
        width: 90vw;
        height: 50vw;
        min-height: 220px;
        min-width: 220px;
        max-width: 98vw;
        max-height: 60vw;
        aspect-ratio: 16/9;
      }
      .small-video {
        width: 120px;
        height: 68px;
        bottom: 16px;
        right: 16px;
        aspect-ratio: 16/9;
      }
    }
    
    /* Responsive for mobile: portrait video */
    @media (max-width: 700px) {
      .zoom-main {
        padding-bottom: 140px;
      }
      #videos {
        flex-direction: column;
        align-items: center;
        gap: 16px;
        max-width: 100vw;
      }
      .video-card {
        width: 90vw;
        height: 120vw;
        min-width: 120px;
        min-height: 180px;
        max-width: 100vw;
        max-height: 140vw;
        aspect-ratio: 9/16;
      }
      .small-video {
        width: 80px;
        height: 120px;
        bottom: 12px;
        right: 12px;
        aspect-ratio: 3/4;
      }
      .zoom-toolbar {
        gap: 8px;
        padding: 12px 0;
      }
      .zoom-toolbar .button {
        padding: 10px 12px;
        font-size: 14px;
        height: 44px;
      }
      .zoom-toolbar .button span {
        display: none;
      }
      .zoom-toolbar .button i {
        margin: 0;
        font-size: 1rem;
      }
      .zoom-info {
        font-size: 0.95rem;
        padding: 14px 20px;
      }
    }
    
    @media (max-width: 500px) {
      .video-card {
        width: 94vw;
        height: 140vw;
        min-width: 80px;
        min-height: 120px;
        max-width: 100vw;
        max-height: 160vw;
        aspect-ratio: 9/16;
      }
      .small-video {
        width: 60px;
        height: 90px;
        bottom: 8px;
        right: 8px;
        aspect-ratio: 3/4;
      }
      .zoom-header {
        font-size: 1.4rem;
        padding: 14px 0;
      }
      #role-select {
        gap: 16px;
      }
      .button {
        padding: 12px 24px;
        font-size: 15px;
      }
    }
    
    .swal2-container {
      z-index: 99999 !important;
    }
    
    /* Loading animation */
    .loading-spinner {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 50px;
      height: 50px;
      border: 5px solid rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      border-top-color: var(--primary-color);
      animation: spin 1s ease-in-out infinite;
      z-index: 10;
    }
    
    @keyframes spin {
      to { transform: translate(-50%, -50%) rotate(360deg); }
    }
    
    /* Floating notification */
    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--dark-color);
      color: white;
      padding: 14px 22px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      z-index: 1000;
      transform: translateX(200%);
      transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      display: flex;
      align-items: center;
      gap: 10px;
      max-width: 300px;
    }
    
    .notification.show {
      transform: translateX(0);
    }
    
    .notification i {
      font-size: 1.2rem;
    }
    
    .notification.success i {
      color: var(--success-color);
    }
    
    .notification.warning i {
      color: var(--warning-color);
    }
    
    .notification.error i {
      color: var(--danger-color);
    }
    
    /* Modern scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: rgba(255, 255, 255, 0.05);
    }
    
    ::-webkit-scrollbar-thumb {
      background: var(--primary-color);
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary-hover);
    }
  </style>
</head>
<body>

  <div class="zoom-header">
    <i class="fas fa-video"></i> Video Meeting
  </div>
  
  <div class="zoom-main">
    <!-- Floating bubbles background -->
    <div class="bubbles">
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
      <div class="bubble"></div>
    </div>
    
    <div class="zoom-info">
      <b>Note:</b> Please allow camera and microphone access when prompted.<br>
      The social worker must start the call. The client can only join after the call is started.
    </div>
    
    <div id="role-select">
      <button class="button" id="swBtn" onclick="setRole('social_worker')"><i class="fas fa-user-md"></i>Social Worker</button>
      <button class="button" id="clientBtn" onclick="setRole('client')"><i class="fas fa-user"></i>Client</button>
    </div>
    
    <div id="videos" style="display:flex">
      <div class="video-card">
        <div class="connection-status" id="connectionStatus" style="display:none">
          <div class="connection-dot"></div>
          <span>Connecting...</span>
        </div>
        <video id="remoteVideo" autoplay playsinline></video>
        <div class="name-label" id="remoteName">Remote</div>
      </div>
      <video class="small-video" id="localVideo" autoplay playsinline muted></video>
    </div>
    
    <div class="loading-spinner" id="loadingSpinner" style="display:none"></div>
  </div>
  
  <div class="zoom-toolbar" id="controls" style="display:none">
    <button class="button" id="startBtn" onclick="startCall()"><i class="fas fa-phone"></i><span>Start Call</span></button>
    <button class="button" id="joinBtn" onclick="joinCall()"><i class="fas fa-user-plus"></i><span>Join Call</span></button>
    <button class="button" id="micBtn" onclick="toggleMic()"><i class="fas fa-microphone"></i><span>Mic</span></button>
    <button class="button" id="camBtn" onclick="toggleCam()"><i class="fas fa-video"></i><span>Camera</span></button>
    <button class="button" id="screenBtn" onclick="toggleScreenShareBtn()"><i class="fas fa-desktop"></i><span>Share</span></button>
    <button class="button" id="recordBtn" onclick="toggleRecordingBtn()"><i class="fas fa-record-vinyl"></i><span>Record</span></button>
    <button class="button" id="fsBtn" onclick="toggleFullscreen()" aria-label="Fullscreen"><i class="fas fa-expand"></i><span>Fullscreen</span></button>
    <button class="button" id="endBtn" onclick="confirmEndCall()"><i class="fas fa-phone-slash"></i><span>End</span></button>
  </div>
  
  <div class="notification" id="notification"></div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.all.min.js"></script>
  <script>
    // Injected from PHP session
    var sessionUserType = "<?php echo $userType; ?>";
  </script>
  <script>

    // === GLOBAL STATE ===
    let localStream = null;
    let remoteStream = null;
    let pc = null;
    let role = null;
    let screenStream = null;
    let mediaRecorder = null;
    let recordedChunks = [];
    let recording = false;

    // --- UI Helpers ---
    function setNameLabels(local, remote) {
      document.getElementById('remoteName').textContent = remote || 'Remote';
    }

    function showNotification(message, type = 'info', duration = 3000) {
      const notification = document.getElementById('notification');
      notification.innerHTML = '';
      
      let icon = '';
      if (type === 'success') icon = '<i class="fas fa-check-circle"></i>';
      else if (type === 'error') icon = '<i class="fas fa-exclamation-circle"></i>';
      else if (type === 'warning') icon = '<i class="fas fa-exclamation-triangle"></i>';
      else icon = '<i class="fas fa-info-circle"></i>';
      
      notification.innerHTML = `${icon}<span>${message}</span>`;
      notification.className = `notification show ${type}`;
      
      setTimeout(() => { 
        notification.classList.remove('show'); 
      }, duration);
    }

    function updateConnectionStatus(connected) {
      const statusElement = document.getElementById('connectionStatus');
      if (!statusElement) return;
      statusElement.style.display = 'flex';
      const dot = statusElement.querySelector('.connection-dot');
      const text = statusElement.querySelector('span');
      if (connected) {
        dot.classList.add('connected');
        text.textContent = 'Connected';
        showNotification('Connection established', 'success');
      } else {
        dot.classList.remove('connected');
        text.textContent = 'Disconnected';
      }
    }

    // --- Fullscreen toggle with fit-to-screen ---
    function isFullscreenActive() {
      return document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement;
    }

    function requestAnyFullscreen(element) {
      if (element.requestFullscreen) return element.requestFullscreen();
      if (element.webkitRequestFullscreen) return element.webkitRequestFullscreen();
      if (element.msRequestFullscreen) return element.msRequestFullscreen();
    }

    function exitAnyFullscreen() {
      if (document.exitFullscreen) return document.exitFullscreen();
      if (document.webkitExitFullscreen) return document.webkitExitFullscreen();
      if (document.msExitFullscreen) return document.msExitFullscreen();
    }

    function applyFitToScreenStyles(videoEl) {
      if (!videoEl) return;
      videoEl.dataset.prevObjectFit = videoEl.style.objectFit || '';
      videoEl.dataset.prevWidth = videoEl.style.width || '';
      videoEl.dataset.prevHeight = videoEl.style.height || '';
      videoEl.style.objectFit = 'contain';
      videoEl.style.width = '100%';
      videoEl.style.height = '100%';
    }

    function restoreVideoStyles(videoEl) {
      if (!videoEl) return;
      if (videoEl.dataset.prevObjectFit !== undefined) videoEl.style.objectFit = videoEl.dataset.prevObjectFit;
      if (videoEl.dataset.prevWidth !== undefined) videoEl.style.width = videoEl.dataset.prevWidth;
      if (videoEl.dataset.prevHeight !== undefined) videoEl.style.height = videoEl.dataset.prevHeight;
    }

    function handleFullscreenChange() {
      const fsBtn = document.getElementById('fsBtn');
      const active = isFullscreenActive();
      if (!active) {
        // Restore styles when leaving fullscreen
        restoreVideoStyles(document.getElementById('remoteVideo'));
        const container = document.getElementById('videos');
        if (container) container.classList.remove('fullscreen-active');
        document.body.classList.remove('fullscreen-minimal');
        if (fsBtn) {
          fsBtn.classList.remove('success');
          const icon = fsBtn.querySelector('i');
          if (icon) icon.className = 'fas fa-expand';
        }
      } else {
        const container = document.getElementById('videos');
        if (container) container.classList.add('fullscreen-active');
        document.body.classList.add('fullscreen-minimal');
        if (fsBtn) {
          fsBtn.classList.add('success');
          const icon = fsBtn.querySelector('i');
          if (icon) icon.className = 'fas fa-compress';
        }
      }
    }

    document.addEventListener('fullscreenchange', handleFullscreenChange);
    document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
    document.addEventListener('msfullscreenchange', handleFullscreenChange);

    function toggleFullscreen() {
      const container = document.getElementById('videos');
      const fullscreenTarget = document.documentElement || document.body;
      const remoteVideo = document.getElementById('remoteVideo');

      if (!isFullscreenActive()) {
        // Ensure container fills screen and videos fit
        applyFitToScreenStyles(remoteVideo);
        if (container) container.classList.add('fullscreen-active');
        requestAnyFullscreen(fullscreenTarget);
      } else {
        exitAnyFullscreen();
      }
    }

    function showLoading(show) {
      document.getElementById('loadingSpinner').style.display = show ? 'block' : 'none';
    }

    // === API wrapper ===
    const api = async (action, data) => {
        const form = data ? Object.entries(data).map(([k,v]) => encodeURIComponent(k)+'='+encodeURIComponent(v)).join('&') : '';
        const res = await fetch(`api.php?action=${action}`, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: form
        });
        return res.json();
    };

    // === ROLE / UI ===
    function setRole(r) {
      role = r;
      console.log('Role set:', r);
      document.getElementById('role-select').style.display = 'none';
      document.getElementById('controls').style.display = '';
      document.getElementById('startBtn').style.display = r === 'social_worker' ? '' : 'none';
      document.getElementById('joinBtn').style.display = r === 'client' ? '' : 'none';
      document.getElementById('videos').style.display = 'flex';
      showNotification(`You joined as ${r === 'social_worker' ? 'Social Worker' : 'Client'}`, 'info');
    }

    // On page load, set role and restrict buttons based on session
    document.addEventListener('DOMContentLoaded', function() {
      if (sessionUserType === 'social_worker') {
        document.getElementById('swBtn').style.display = '';
        document.getElementById('clientBtn').style.display = 'none';
        setRole('social_worker');
      } else if (sessionUserType === 'client') {
        document.getElementById('swBtn').style.display = 'none';
        document.getElementById('clientBtn').style.display = '';
        setRole('client');
        // Auto-join for client when arriving from dashboard incoming-call accept
        // No need to click Join; start polling for offer immediately
        try { joinCall(); } catch (e) { console.warn('Auto-join failed:', e); }
      } else {
        // If not logged in, show both (or redirect/login)
        document.getElementById('swBtn').style.display = '';
        document.getElementById('clientBtn').style.display = '';
      }
    });

    // === CALL FLOW ===
    async function startCall() {
      try {
        showLoading(true);
        await setupMedia();
        pc = createPeerConnection();
        const offer = await pc.createOffer();
        await pc.setLocalDescription(offer);
        await api('start_call', {offer: JSON.stringify(offer)});
        console.log('Call started, offer sent');
        pollSignaling();
        showNotification('Call started - waiting for participant', 'success');
      } catch (err) {
        console.error('Error starting call:', err);
        showNotification('Failed to start call', 'error');
      } finally {
        showLoading(false);
      }
    }

    async function joinCall() {
      try {
        showLoading(true);
        await setupMedia();
        console.log('Client ready, polling for offer');
        showNotification('Waiting for call invitation...', 'info');
        pollForOffer();
      } catch (err) {
        console.error('Error joining call:', err);
        showNotification('Failed to join call', 'error');
      } finally {
        showLoading(false);
      }
    }

    async function pollForOffer() {
    const poll = async () => {
      try {
        const res = await fetch('api.php?action=poll');
        const data = await res.json();
        if (data.status === 'waiting' && data.offer) {
          // Notify client that social worker started the call
          Swal.fire({
            title: 'Video Call Started',
            text: 'The social worker has started the video call. Please join now.',
            icon: 'info',
            confirmButtonColor: '#6366f1'
          });
          await handleOffer(data.offer);
        } else {
          setTimeout(poll, 1500);
        }
      } catch (err) {
        console.error('Poll for offer error', err);
        setTimeout(poll, 1500);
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
        const config = {iceServers: [{urls: 'stun:stun.l.google.com:19302'}]};
        const connection = new RTCPeerConnection(config);
        connection.onicecandidate = e => {
            if (e.candidate) {
                console.log('Sending ICE candidate', e.candidate);
                api('send_candidate', {candidate: JSON.stringify(e.candidate), role});
            }
        };

        connection.ontrack = e => {
            console.log('Received remote track', e.track);
            if (!remoteStream) {
                remoteStream = new MediaStream();
                document.getElementById('remoteVideo').srcObject = remoteStream;
            }
            remoteStream.addTrack(e.track);
        };

        // Add existing local tracks (if any) when pc created
        if (localStream) {
            localStream.getTracks().forEach(track => {
                console.log('Adding local track', track);
                connection.addTrack(track, localStream);
            });
        }

        connection.onconnectionstatechange = () => {
            console.log('PC connectionState:', connection.connectionState);
            if (connection.connectionState === 'connected') updateConnectionStatus(true);
            if (connection.connectionState === 'disconnected' || connection.connectionState === 'failed' || connection.connectionState === 'closed') updateConnectionStatus(false);
        };

        return connection;
    }

    async function setupMedia() {
        if (localStream) return;
        try {
            localStream = await navigator.mediaDevices.getUserMedia({video: true, audio: true});
            document.getElementById('localVideo').srcObject = localStream;
            console.log('Local media stream started');

            // If pc already exists (rare), add the tracks
            if (pc) {
                try {
                    localStream.getTracks().forEach(track => {
                        pc.addTrack(track, localStream);
                    });
                } catch (err) {
                    console.warn('Error adding tracks to existing pc', err);
                }
            }
        } catch (err) {
            console.error('Error accessing media devices', err);
            Swal.fire({
              title: 'Media Error',
              text: 'Unable to access camera/microphone. Check permissions.',
              icon: 'error',
              confirmButtonColor: 'var(--primary-color)',
              background: 'var(--card-bg)',
              color: 'var(--text-primary)'
            });
            throw err;
        }
    }

    async function pollSignaling() {
        let lastOffererIndex = 0, lastAnswererIndex = 0;

        const poll = async () => {
            try {
                const res = await fetch('api.php?action=poll');
                const data = await res.json();

                // Auto end call if other user ends it
               if (data.status === 'ended') {
                    console.log('Remote party ended the call.');
                    endCall();
                    setTimeout(() => {
                      Swal.fire({
                        title: 'Call Ended',
                        text: 'The other user has ended the video call.',
                        icon: 'info',
                        confirmButtonText: 'OK',
                        background: 'var(--card-bg)',
                        color: 'var(--text-primary)'
                      }).then(() => { location.reload(); });
                    }, 300);
                    return; // stop polling
                }

                if (data.answer && pc && pc.signalingState !== 'stable') {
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

            } catch (err) {
                console.error('Polling error', err);
            }

            // Continue polling
            setTimeout(poll, 1500);
        };

        poll();
    }

    function endCall() {
        console.log('Ending call...');

        // stop recording if active
        if (recording) {
          stopRecording();
        }

        // stop screen share if active
        if (screenStream) {
          stopScreenShare();
        }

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
            // Optionally keep videos visible or hide
            // document.getElementById('videos').style.display = 'none';

            // Optional: Reload page after ending (to fully reset state)
            location.reload();
        }, 300);
    }

    // === MEDIA CONTROL FUNCTIONS ===

    // Mic / Cam UI wrappers (create async functions to allow getUserMedia fallback)
    async function toggleMic() {
      if (!localStream) {
        await setupMedia();
      }
      toggleLocalAudio();
    }

    async function toggleCam() {
      if (!localStream) {
        await setupMedia();
      }
      toggleLocalVideo();
    }

    async function toggleScreenShareBtn() {
      await toggleScreenShare();
    }

    async function toggleRecordingBtn() {
      if (!recording) {
        startRecording();
      } else {
        stopRecording();
      }
    }

    // Toggle microphone on/off
    function toggleLocalAudio() {
        if (!localStream) return;
        const audioTracks = localStream.getAudioTracks();
        if (audioTracks.length === 0) {
            console.warn('No audio track found.');
            return;
        }
        audioTracks.forEach(track => {
            track.enabled = !track.enabled;
        });
        const enabled = audioTracks.some(t => t.enabled);
        const micBtn = document.getElementById('micBtn');
        micBtn.innerHTML = enabled ? '<i class="fas fa-microphone"></i><span>Mic</span>' : '<i class="fas fa-microphone-slash"></i><span>Unmute</span>';
        micBtn.style.background = enabled ? '' : 'rgba(255,255,255,0.2)';
        showNotification(enabled ? 'Microphone enabled' : 'Microphone muted', enabled ? 'success' : 'warning');
        console.log(`Microphone ${enabled ? 'enabled' : 'muted'}`);
    }

    // Toggle camera on/off
    function toggleLocalVideo() {
        if (!localStream) return;
        const videoTracks = localStream.getVideoTracks();
        if (videoTracks.length === 0) {
            console.warn('No video track found.');
            return;
        }
        videoTracks.forEach(track => {
            track.enabled = !track.enabled;
        });
        const enabled = videoTracks.some(t => t.enabled);
        const camBtn = document.getElementById('camBtn');
        camBtn.innerHTML = enabled ? '<i class="fas fa-video"></i><span>Camera</span>' : '<i class="fas fa-video-slash"></i><span>Show</span>';
        camBtn.style.background = enabled ? '' : 'rgba(255,255,255,0.2)';
        showNotification(enabled ? 'Camera enabled' : 'Camera disabled', enabled ? 'success' : 'warning');
        console.log(`Camera ${enabled ? 'enabled' : 'disabled'}`);
    }

    // Toggle screen sharing on/off
    async function toggleScreenShare() {
        // If no pc (not in a call), just open the local preview share
        if (!screenStream) {
            try {
                const s = await navigator.mediaDevices.getDisplayMedia({ video: true });
                screenStream = s;
                const screenTrack = screenStream.getVideoTracks()[0];

                // Replace video track in peer connection if exists
                if (pc) {
                    const sender = pc.getSenders().find(s => s.track && s.track.kind === 'video');
                    if (sender) {
                        try { sender.replaceTrack(screenTrack); } catch (err) { console.warn('replaceTrack failed', err); }
                    } else {
                        // If no sender, add track
                        try { pc.addTrack(screenTrack, screenStream); } catch (err) { console.warn('addTrack screen failed', err); }
                    }
                }

                // Update local preview
                document.getElementById('localVideo').srcObject = screenStream;

                // Update UI
                const screenBtn = document.getElementById('screenBtn');
                screenBtn.innerHTML = '<i class="fas fa-stop"></i><span>Stop Share</span>';
                screenBtn.style.background = 'var(--success-color)';
                showNotification('Screen sharing started', 'success');
                console.log('Screen sharing started');

                // When user stops sharing via browser UI
                screenTrack.onended = () => {
                    stopScreenShare();
                };

            } catch (err) {
                console.error('Error starting screen share:', err);
                showNotification('Screen share canceled or failed', 'error');
            }
        } else {
            // stop sharing
            stopScreenShare();
        }
    }

    function stopScreenShare() {
        if (!screenStream) return;
        // stop screen stream tracks
        screenStream.getTracks().forEach(t => t.stop());
        screenStream = null;

        // Revert to camera track if available
        if (localStream && pc) {
            const cameraTrack = localStream.getVideoTracks()[0];
            const sender = pc.getSenders().find(s => s.track && s.track.kind === 'video');
            if (sender) {
                try { sender.replaceTrack(cameraTrack); } catch (err) { console.warn('replaceTrack revert failed', err); }
            } else {
                try { pc.addTrack(cameraTrack, localStream); } catch (err) { console.warn('addTrack revert failed', err); }
            }
        }

        // Restore preview to camera if available
        if (localStream) {
            document.getElementById('localVideo').srcObject = localStream;
        } else {
            document.getElementById('localVideo').srcObject = null;
        }

        const screenBtn = document.getElementById('screenBtn');
        screenBtn.innerHTML = '<i class="fas fa-desktop"></i><span>Share</span>';
        screenBtn.style.background = '';
        showNotification('Screen sharing stopped', 'info');
        console.log('Screen sharing stopped');
    }

    // === RECORDING ===
    function startRecording() {
      // Prefer remoteStream, fallback to captureStream from remoteVideo
      let streamToRecord = remoteStream;
      const remoteVideo = document.getElementById('remoteVideo');

      if (!streamToRecord || streamToRecord.getTracks().length === 0) {
        // Try captureStream as fallback
        if (remoteVideo && remoteVideo.captureStream) {
          try {
            streamToRecord = remoteVideo.captureStream();
            console.log('Using remoteVideo.captureStream() for recording fallback');
          } catch (err) {
            console.warn('captureStream failed', err);
            streamToRecord = null;
          }
        } else {
          streamToRecord = null;
        }
      }

      if (!streamToRecord) {
        Swal.fire({
          title: 'Nothing to record',
          text: 'No remote video available to record yet.',
          icon: 'warning',
          confirmButtonColor: 'var(--primary-color)',
          background: 'var(--card-bg)',
          color: 'var(--text-primary)'
        });
        return;
      }

      recordedChunks = [];
      try {
        mediaRecorder = new MediaRecorder(streamToRecord, { mimeType: 'video/webm;codecs=vp9' });
      } catch (e) {
        try {
          mediaRecorder = new MediaRecorder(streamToRecord);
        } catch (err) {
          console.error('MediaRecorder not supported or cannot be created', err);
          Swal.fire({
            title: 'Recording Unsupported',
            text: 'Your browser does not support recording this stream.',
            icon: 'error',
            confirmButtonColor: 'var(--primary-color)',
            background: 'var(--card-bg)',
            color: 'var(--text-primary)'
          });
          return;
        }
      }

      mediaRecorder.ondataavailable = function(e) {
        if (e.data && e.data.size > 0) recordedChunks.push(e.data);
      };

      mediaRecorder.onstop = function() {
        saveRecording();
      };

      mediaRecorder.start(1000);
      recording = true;
      const recordBtn = document.getElementById('recordBtn');
      recordBtn.classList.add('recording');
      recordBtn.innerHTML = '<i class="fas fa-stop-circle"></i><span>Stop Recording</span>';
      showNotification('Recording started', 'success');
      console.log('Recording started');
    }

    function stopRecording() {
      if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
      }
      recording = false;
      const recordBtn = document.getElementById('recordBtn');
      recordBtn.classList.remove('recording');
      recordBtn.innerHTML = '<i class="fas fa-record-vinyl"></i><span>Record</span>';
      showNotification('Recording stopped — preparing download', 'info');
      console.log('Recording stopped');
    }

    function saveRecording() {
      if (recordedChunks.length === 0) {
        console.warn('No recorded chunks to save');
        return;
      }
      const blob = new Blob(recordedChunks, { type: 'video/webm' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.style.display = 'none';
      a.href = url;
      a.download = `meeting-recording-${new Date().toISOString().slice(0,10)}.webm`;
      document.body.appendChild(a);
      a.click();
      setTimeout(() => {
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
      }, 100);
      showNotification('Recording saved', 'success');
      console.log('Recording saved and download triggered');
    }

    // === End call confirmation (UI) ===
    function confirmEndCall() {
      Swal.fire({
        title: 'End Call?',
        text: "Are you sure you want to end the video call?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: 'var(--danger-color)',
        cancelButtonColor: 'var(--primary-color)',
        confirmButtonText: 'Yes, end it',
        cancelButtonText: 'Cancel',
        backdrop: 'rgba(0,0,0,0.4)',
        background: 'var(--card-bg)',
        color: 'var(--text-primary)'
      }).then((result) => {
        if (result.isConfirmed) {
          endCall();
          Swal.fire({
            title: 'Call Ended',
            text: 'The video call has been ended.',
            icon: 'success',
            confirmButtonColor: 'var(--primary-color)',
            background: 'var(--card-bg)',
            color: 'var(--text-primary)'
          });
        }
      });
    }

    // Simulate connection status for demo (optional)
    setTimeout(() => {
      // initial disconnected state hidden until connected
      // updateConnectionStatus(true);
    }, 2000);

  </script>
</body>
</html>