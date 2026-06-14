/**
 * PetFinder Notifications System with Laravel Echo
 * Polls for notifications AND listens for real-time broadcasts via Echo
 */

(function () {
    'use strict';

    console.log('%c NOTIFICATIONS.JS LOADED (V2 - DEBUG) ', 'background: #222; color: #bada55; padding: 10px; font-size: 20px;');
    console.log('Checking Echo availability...');

    // Shift lines down to avoid 303 confusion
    // .
    // .
    // .
    // .


    const POLL_INTERVAL = 30000; // 30 seconds
    let isDropdownOpen = false;
    let lastCount = 0;

    // DOM Elements
    const wrapper = document.getElementById('notification-wrapper');
    const toggle = document.getElementById('notification-toggle');
    const badge = document.getElementById('notification-badge');
    const dropdown = document.getElementById('notification-dropdown');
    const list = document.getElementById('notification-list');
    const markAllBtn = document.getElementById('mark-all-read');

    // Exit if not authenticated (no notification elements)
    if (!wrapper || !toggle) return;

    // Toast container
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }

    /**
     * Show a toast notification
     */
    function showToast(message, type = 'info', url = null) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;

        const icon = getToastIcon(type);
        const content = document.createElement('div');
        content.className = 'toast-content';
        content.innerHTML = `
            <div class="toast-icon">${icon}</div>
            <div class="toast-message">${escapeHtml(message)}</div>
            <button class="toast-close" aria-label="Fermer">&times;</button>
        `;

        toast.appendChild(content);

        // Click to navigate
        if (url) {
            toast.style.cursor = 'pointer';
            toast.addEventListener('click', (e) => {
                if (!e.target.classList.contains('toast-close')) {
                    window.location.href = url;
                }
            });
        }

        // Close button
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            removeToast(toast);
        });

        toastContainer.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.add('toast-visible');
        });

        // Auto remove after 5 seconds
        setTimeout(() => removeToast(toast), 5000);
    }

    function removeToast(toast) {
        toast.classList.remove('toast-visible');
        toast.classList.add('toast-hiding');
        setTimeout(() => toast.remove(), 300);
    }

    function getToastIcon(type) {
        switch (type) {
            case 'success':
                return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>`;
            case 'error':
                return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
            case 'warning':
                return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`;
            default:
                return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>`;
        }
    }

    /**
     * Fetch notifications from server
     */
    async function fetchNotifications() {
        try {
            const response = await fetch('/notifications', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return null;
            return await response.json();
        } catch (error) {
            console.error('Error fetching notifications:', error);
            return null;
        }
    }

    /**
     * Update the notification badge
     */
    function updateBadge(count) {
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';

            // Animate if count increased
            if (count > lastCount && lastCount > 0) {
                badge.classList.add('notification-pulse');
                setTimeout(() => badge.classList.remove('notification-pulse'), 500);
            }
        } else {
            badge.style.display = 'none';
        }
        lastCount = count;
    }

    /**
     * Render notifications in dropdown
     */
    function renderNotifications(notifications) {
        if (!notifications || notifications.length === 0) {
            list.innerHTML = '<div class="notification-empty">Aucune notification</div>';
            return;
        }

        list.innerHTML = notifications.map(notif => `
            <a href="${notif.url || '#'}" class="notification-item" data-id="${notif.id}">
                <div class="notification-icon">
                    ${getNotificationIcon(notif.type)}
                </div>
                <div class="notification-content">
                    <p class="notification-message">${escapeHtml(notif.message)}</p>
                    <span class="notification-time">${notif.created_at}</span>
                </div>
            </a>
        `).join('');

        // Add click handlers to mark as read
        list.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', async (e) => {
                const id = item.dataset.id;
                await markAsRead(id);
            });
        });
    }

    /**
     * Get icon HTML based on notification type
     */
    function getNotificationIcon(type) {
        switch (type) {
            case 'adoption_request':
                return `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>`;
            case 'adoption_status':
                return `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>`;
            case 'report_status':
                return `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>`;
            default:
                return `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>`;
        }
    }

    /**
     * Escape HTML to prevent XSS
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Mark a notification as read
     */
    async function markAsRead(id) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            await fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    /**
     * Mark all notifications as read
     */
    async function markAllAsRead() {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            await fetch('/notifications/read-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            updateBadge(0);
            list.innerHTML = '<div class="notification-empty">Aucune notification</div>';
        } catch (error) {
            console.error('Error marking all as read:', error);
        }
    }

    /**
     * Toggle dropdown visibility
     */
    function toggleDropdown() {
        isDropdownOpen = !isDropdownOpen;
        dropdown.classList.toggle('active', isDropdownOpen);

        if (isDropdownOpen) {
            // Refresh notifications when opening
            refreshNotifications();
        }
    }

    /**
     * Refresh notifications from server
     */
    async function refreshNotifications() {
        const data = await fetchNotifications();
        if (data) {
            updateBadge(data.unread_count);
            renderNotifications(data.notifications);
        }
    }

    /**
     * Handle incoming broadcast notification
     */
    function handleBroadcastNotification(notification) {
        console.log('Received broadcast notification:', notification);

        // Show toast
        const type = notification.type?.includes('approved') ? 'success' :
            notification.type?.includes('rejected') ? 'error' : 'info';
        showToast(notification.message, type, notification.url);

        // Update badge count
        updateBadge(lastCount + 1);

        // Refresh dropdown if open
        if (isDropdownOpen) {
            refreshNotifications();
        }
    }

    /**
     * Initialize Laravel Echo listeners
     */
    function initEcho() {
        if (typeof window.Echo === 'undefined') {
            console.log('Laravel Echo not available, using polling only');
            return;
        }

        const userId = document.querySelector('meta[name="user-id"]')?.content;
        if (!userId) {
            console.log('User ID not found, cannot subscribe to private channel');
            return;
        }

        console.log('Subscribing to private channel for user:', userId);

        // Listen to the user's private notification channel
        window.Echo.private(`App.Models.User.${userId}`)
            .subscribed(() => {
                console.log('✅ Successfully subscribed to private channel');
            })
            .error((error) => {
                console.error('❌ Error subscribing to private channel:', error);
            })
            .notification((notification) => {
                console.log('Standard .notification() received:', notification);
                handleBroadcastNotification(notification);
            })
            // Listen for the raw event if the .notification() helper misses it
            .listen('.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', (e) => {
                console.log('Raw BroadcastNotificationCreated received:', e);
                // Check if the structure is nested or direct
                // Laravel Reverb/Pusher might send it as e.type, e.id etc, or e.notification
                if (e.id && e.type) {
                    handleBroadcastNotification(e);
                } else if (e.notification) {
                    handleBroadcastNotification(e.notification);
                } else {
                    console.warn('Unknown event structure:', e);
                }
            });
    }

    // Event Listeners
    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleDropdown();
    });

    markAllBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        markAllAsRead();
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (isDropdownOpen && !wrapper.contains(e.target)) {
            isDropdownOpen = false;
            dropdown.classList.remove('active');
        }
    });

    // Initial load
    refreshNotifications();

    // Start polling (backup for when Echo is not available)
    setInterval(refreshNotifications, POLL_INTERVAL);

    // Initialize Echo when ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEcho);
    } else {
        // DOM already loaded, wait a bit for Echo to initialize
        setTimeout(initEcho, 500);
    }

})();
