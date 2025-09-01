// Check if browser supports notifications
function checkNotificationPermission() {
    if (!("Notification" in window)) {
        console.log("This browser does not support desktop notifications");
        return;
    }
    
    // Check if permission is already granted
    if (Notification.permission === "granted") {
        return true;
    } 
    // Otherwise, ask for permission
    else if (Notification.permission !== "denied") {
        Notification.requestPermission().then(function (permission) {
            return permission === "granted";
        });
    }
    
    return false;
}

// Show desktop notification
function showDesktopNotification(title, message, priority = null) {
    if (!checkNotificationPermission()) {
        return;
    }
    
    let options = {
        body: message,
        icon: '/assets/img/logo.png'
    };
    
    // Add priority-specific options
    if (priority === 'Critical') {
        options.badge = '/assets/img/critical-badge.png';
        options.vibrate = [200, 100, 200, 100, 200, 100, 200];
        options.tag = 'critical-notification';
        options.renotify = true;
    } else if (priority === 'High') {
        options.badge = '/assets/img/high-badge.png';
        options.vibrate = [100, 50, 100];
        options.tag = 'high-notification';
        options.renotify = true;
    }
    
    const notification = new Notification(title, options);
    
    // Add click event to open the relevant page
    notification.onclick = function() {
        window.focus();
        // You can add code to navigate to a specific page here
    };
}

// Poll for new notifications
function pollForNotifications() {
    fetch('/api/check_new_notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.hasNewNotifications) {
                // Show desktop notification for each new critical/high notification
                data.notifications.forEach(notification => {
                    if (notification.priority === 'Critical' || notification.priority === 'High') {
                        showDesktopNotification(
                            notification.priority === 'Critical' ? 'CRITICAL ALERT' : 'HIGH PRIORITY',
                            notification.message,
                            notification.priority
                        );
                    }
                });
                
                // Update the notification count in the UI
                updateNotificationCount(data.count);
            }
        })
        .catch(error => console.error('Error checking notifications:', error));
}

// Update notification count in UI
function updateNotificationCount(count) {
    const badge = document.querySelector('#notificationDropdown .badge');
    if (badge) {
        if (count > 0) {
            badge.textContent = count > 9 ? '9+' : count;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }
}

// Start polling when document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Check for notifications permission
    checkNotificationPermission();
    
    // Poll for new notifications every 30 seconds
    setInterval(pollForNotifications, 30000);
});