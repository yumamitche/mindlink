<?php
/**
 * Subscription Check Helper
 * Checks if counselor has active subscription
 * Returns true if subscribed, false otherwise
 */

function checkCounselorSubscription($counselor_id) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT subscription_status, subscription_expires_at FROM counselors WHERE id = ?");
        $stmt->execute([$counselor_id]);
        $counselor = $stmt->fetch();
        
        if (!$counselor) {
            return false;
        }
        
        $is_subscribed = ($counselor['subscription_status'] === 'subscribed' && 
                         ($counselor['subscription_expires_at'] === null || 
                          strtotime($counselor['subscription_expires_at']) > time()));
        
        return $is_subscribed;
    } catch (PDOException $e) {
        return false;
    }
}

function showSubscriptionPrompt() {
    echo '<div style="background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%); color: white; padding: 2rem; border-radius: 15px; text-align: center; margin: 2rem 0;">';
    echo '<h3 style="margin: 0 0 1rem 0;">🔒 Premium Feature</h3>';
    echo '<p style="margin: 0 0 1.5rem 0; opacity: 0.95;">This feature requires an active subscription. Subscribe now to unlock all premium features!</p>';
    echo '<a href="subscription.php" class="btn-primary" style="background: white; color: #FF8C00; text-decoration: none; padding: 0.75rem 2rem; border-radius: 25px; font-weight: bold; display: inline-block;">Subscribe Now</a>';
    echo '</div>';
}
?>

