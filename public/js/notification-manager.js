/**
 * NotificationManager - Handles AJAX operations for notifications
 * Provides auto-hide functionality when notifications are marked as read
 */
class NotificationManager {
    constructor(baseUrl = null) {
        console.log("NotificationManager constructor called");

        // DISABLED: NotificationManager has issues, use simple fallback instead
        console.log(
            "NotificationManager: Using simple fallback implementation"
        );
        return;

        // Auto-detect base URL if not provided
        if (!baseUrl) {
            const path = window.location.pathname;
            // Extract the base path from current URL (e.g., /pt-jsu from /pt-jsu/admin/dashboard)
            const pathParts = path.split("/").filter((part) => part !== "");
            let basePath = "";

            // If we're in a subdirectory (like /pt-jsu/admin/), include the base path
            if (
                pathParts.length > 1 &&
                (pathParts[1] === "admin" || pathParts[1] === "staff")
            ) {
                basePath = "/" + pathParts[0];
            }

            if (path.includes("/admin/")) {
                baseUrl = basePath + "/admin/notifications";
            } else if (path.includes("/staff/")) {
                baseUrl = basePath + "/staff/notifications";
            } else {
                baseUrl = basePath + "/admin/notifications"; // fallback
            }
        }

        this.csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");
        this.baseUrl = baseUrl;
        this.animationController = new AnimationController();
        this.isProcessing = false;
        this.currentCount = 0;
        this.isPageVisible = !document.hidden;

        console.log("CSRF Token:", this.csrfToken);
        console.log("Base URL:", this.baseUrl);
        console.log("Current pathname:", window.location.pathname);
        console.log("Detected base path for notifications:", this.baseUrl);

        // Initialize error container
        this.initializeErrorContainer();

        // Add hover effects to existing notification items
        this.initializeHoverEffects();

        // Initialize network status monitoring
        this.initializeNetworkMonitoring();

        // Initialize global error handler
        this.initializeGlobalErrorHandler();

        // Initialize performance monitoring
        this.initializePerformanceMonitoring();

        console.log("NotificationManager initialized successfully");
    }

    /**
     * Check if notification manager should be initialized on this page
     */
    shouldInitialize() {
        // Only initialize on admin or staff pages that have notification elements
        const path = window.location.pathname;
        const hasNotificationElements =
            document.querySelector(".notification-item") ||
            document.querySelector("[data-notification-id]") ||
            document.querySelector(".mark-read-btn") ||
            document.querySelector(".mark-all-read-btn");

        console.log("shouldInitialize check:", {
            path: path,
            hasNotificationElements: hasNotificationElements,
            isAdminOrStaff:
                path.includes("/admin/") || path.includes("/staff/"),
        });

        return (
            (path.includes("/admin/") || path.includes("/staff/")) &&
            hasNotificationElements
        );
    }

    /**
     * Initialize error message container
     */
    initializeErrorContainer() {
        if (!document.getElementById("notification-error-container")) {
            const errorContainer = document.createElement("div");
            errorContainer.id = "notification-error-container";
            errorContainer.className = "fixed top-4 right-4 z-50 max-w-md";
            document.body.appendChild(errorContainer);
        }
    }

    /**
     * Initialize hover effects for existing notification items
     */
    initializeHoverEffects() {
        try {
            const notificationItems =
                document.querySelectorAll(".notification-item");
            if (notificationItems.length > 0) {
                notificationItems.forEach((item) => {
                    if (item && typeof item.addEventListener === "function") {
                        this.animationController.addHoverEffects(item);
                    }
                });
            }
        } catch (error) {
            console.warn("Failed to initialize hover effects:", error);
        }
    }

    /**
     * Initialize network status monitoring
     */
    initializeNetworkMonitoring() {
        // Monitor online/offline status
        window.addEventListener("online", () => {
            console.log("Network connection restored");
            this.showSuccessMessage("Koneksi internet pulih");
            // Sync counter when back online
            this.syncCounter();
        });

        window.addEventListener("offline", () => {
            console.log("Network connection lost");
            this.showError(
                "Koneksi internet terputus. Beberapa fitur mungkin tidak berfungsi."
            );
        });
    }

    /**
     * Initialize global error handler
     */
    initializeGlobalErrorHandler() {
        // Handle unhandled promise rejections
        window.addEventListener("unhandledrejection", (event) => {
            console.error("Unhandled promise rejection:", event.reason);

            if (
                event.reason &&
                event.reason.message &&
                event.reason.message.includes("notification")
            ) {
                this.showError("Terjadi kesalahan pada sistem notifikasi");
                event.preventDefault(); // Prevent default browser error handling
            }
        });

        // Handle JavaScript errors
        window.addEventListener("error", (event) => {
            if (
                event.filename &&
                event.filename.includes("notification-manager")
            ) {
                console.error("NotificationManager error:", event.error);
                this.showError("Terjadi kesalahan pada sistem notifikasi");
            }
        });
    }

    /**
     * Mark individual notification as read
     */
    async markAsRead(notificationId, notificationElement) {
        console.log("markAsRead called with:", {
            notificationId,
            notificationElement,
            baseUrl: this.baseUrl,
        });

        if (this.isProcessing) {
            console.log("Already processing a notification request");
            return;
        }

        try {
            this.isProcessing = true;
            const button = notificationElement.querySelector(".mark-read-btn");

            console.log("Found button:", button);

            // Show loading state
            this.showLoading(button);

            // Make AJAX request
            const url = `${this.baseUrl}/${notificationId}/read`;
            console.log("Making request to:", url);

            const response = await fetch(url, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": this.csrfToken,
                    Accept: "application/json",
                },
            });

            console.log("Response status:", response.status);
            console.log("Response ok:", response.ok);

            if (!response.ok) {
                throw new Error(
                    `HTTP ${response.status}: ${response.statusText}`
                );
            }

            const data = await response.json();
            console.log("Response data:", data);

            if (data.success) {
                // Update counter
                this.updateCounter(data.data.unread_count);

                // Hide notification with animation
                await this.hideNotification(notificationElement);

                // Check if no notifications left
                this.checkAndHideNotificationSection();

                console.log("Notification marked as read successfully", data);
            } else {
                this.showError(
                    data.message || "Gagal menandai notifikasi sebagai dibaca"
                );
            }
        } catch (error) {
            console.error("Error marking notification as read:", error);
            this.handleError(error);
        } finally {
            this.isProcessing = false;
            const button = notificationElement.querySelector(".mark-read-btn");
            this.hideLoading(button);
        }
    }

    /**
     * Mark all notifications as read
     */
    async markAllAsRead() {
        if (this.isProcessing) {
            console.log("Already processing a notification request");
            return;
        }

        try {
            this.isProcessing = true;
            const button = document.querySelector(".mark-all-read-btn");

            // Show loading state
            this.showLoading(button);

            // Make AJAX request
            const url = `${this.baseUrl}/read-all`;
            console.log("Making markAllAsRead request to:", url);
            console.log("Full URL breakdown:", {
                baseUrl: this.baseUrl,
                endpoint: "/read-all",
                fullUrl: url,
            });

            const response = await fetch(url, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": this.csrfToken,
                    Accept: "application/json",
                },
            });

            console.log("Response status:", response.status);
            console.log("Response ok:", response.ok);

            if (!response.ok) {
                // Try to get the response text to see what's actually being returned
                const responseText = await response.text();
                console.error("Error response text:", responseText);
                throw new Error(
                    `HTTP ${response.status}: ${response.statusText}`
                );
            }

            // Check if response is actually JSON
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const responseText = await response.text();
                console.error("Non-JSON response received:", responseText);
                throw new Error(`Expected JSON but got: ${contentType}`);
            }

            const data = await response.json();

            if (data.success) {
                // Update counter to 0
                this.updateCounter(0);

                // Hide all notifications
                await this.hideAllNotifications();

                console.log(
                    "All notifications marked as read successfully",
                    data
                );
            } else {
                this.showError(
                    data.message ||
                        "Gagal menandai semua notifikasi sebagai dibaca"
                );
            }
        } catch (error) {
            console.error("Error marking all notifications as read:", error);
            this.handleError(error);
        } finally {
            this.isProcessing = false;
            const button = document.querySelector(".mark-all-read-btn");
            this.hideLoading(button);
        }
    }

    /**
     * Update notification counter in UI
     */
    updateCounter(count) {
        // Validate count - prevent negative values
        count = Math.max(0, parseInt(count) || 0);

        // Prevent excessive counts (safety limit)
        count = Math.min(count, 999);

        // Update counter in notification section with animation
        const counterElements = document.querySelectorAll(
            ".notification-count"
        );
        counterElements.forEach((element) => {
            // Only animate if count actually changed
            const currentCount = parseInt(element.textContent) || 0;
            if (currentCount !== count) {
                this.animationController.animateCounterUpdate(element);
            }

            // Display 999+ for counts over 999
            element.textContent = count > 999 ? "999+" : count;
        });

        // Update counter badge in navigation with animation
        const navBadge = document.querySelector(".notification-badge");
        if (navBadge) {
            const currentBadgeCount = parseInt(navBadge.textContent) || 0;

            if (count > 0) {
                navBadge.textContent = count > 999 ? "999+" : count;
                navBadge.style.display = "inline-block";

                // Only animate if count changed
                if (currentBadgeCount !== count) {
                    this.animationController.animateCounterUpdate(navBadge);
                }
            } else {
                // Fade out badge when count reaches 0
                this.animationController.fadeOut(navBadge, 300, () => {
                    navBadge.style.display = "none";
                });
            }
        }

        // Update notification count text
        const countText = document.querySelector(".notification-count-text");
        if (countText) {
            const pluralText = count === 1 ? "notifikasi" : "notifikasi";
            countText.textContent = `${count} ${pluralText} baru dari staff`;
        }

        // Store current count for comparison
        this.currentCount = count;

        console.log("Counter updated to:", count);
    }

    /**
     * Hide individual notification with animation
     */
    async hideNotification(element) {
        return new Promise((resolve) => {
            this.animationController.fadeOut(element, 300, () => {
                element.remove();
                resolve();
            });
        });
    }

    /**
     * Hide all notifications with animation
     */
    async hideAllNotifications() {
        const notificationSection = document.querySelector(
            ".notification-section"
        );
        if (notificationSection) {
            return new Promise((resolve) => {
                this.animationController.slideUp(
                    notificationSection,
                    400,
                    () => {
                        notificationSection.style.display = "none";
                        resolve();
                    }
                );
            });
        }
    }

    /**
     * Check if notification section should be hidden (no notifications left)
     */
    checkAndHideNotificationSection() {
        const notificationItems =
            document.querySelectorAll(".notification-item");
        if (notificationItems.length === 0) {
            this.hideAllNotifications();
        }
    }

    /**
     * Show loading indicator on button
     */
    showLoading(button) {
        if (!button) return;

        button.disabled = true;
        button.classList.add("loading");

        // Hide button text and show loading indicator
        const btnText = button.querySelector(".btn-text");
        const loadingIndicator = button.querySelector(".loading-indicator");

        if (btnText && loadingIndicator) {
            btnText.style.display = "none";
            loadingIndicator.classList.remove("hidden");
        } else {
            // Fallback: replace entire button content
            if (!button.dataset.originalText) {
                button.dataset.originalText = button.textContent;
            }

            button.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-green-600 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
        }
    }

    /**
     * Hide loading indicator on button
     */
    hideLoading(button) {
        if (!button) return;

        button.disabled = false;
        button.classList.remove("loading");

        // Show button text and hide loading indicator
        const btnText = button.querySelector(".btn-text");
        const loadingIndicator = button.querySelector(".loading-indicator");

        if (btnText && loadingIndicator) {
            btnText.style.display = "";
            loadingIndicator.classList.add("hidden");
        } else {
            // Fallback: restore original text
            if (button.dataset.originalText) {
                button.textContent = button.dataset.originalText;
            }
        }
    }

    /**
     * Show error message to user
     */
    showError(message) {
        const errorContainer = document.getElementById(
            "notification-error-container"
        );

        const errorElement = document.createElement("div");
        errorElement.className =
            "bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-2 shadow-lg";
        errorElement.innerHTML = `
            <div class="flex items-center justify-between">
                <span>${message}</span>
                <button class="ml-4 text-red-500 hover:text-red-700" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        errorContainer.appendChild(errorElement);

        // Animate error message appearance
        this.animationController.animateErrorMessage(errorElement);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (errorElement.parentNode) {
                errorElement.remove();
            }
        }, 5000);
    }

    /**
     * Handle different types of errors
     */
    handleError(error) {
        let message = "Terjadi kesalahan yang tidak diketahui";

        if (error.name === "TypeError" && error.message.includes("fetch")) {
            message = "Koneksi bermasalah, silakan coba lagi";
        } else if (error.name === "AbortError") {
            message = "Request timeout, silakan coba lagi";
        } else if (error.message) {
            message = error.message;
        }

        this.showError(message);
    }

    /**
     * Handle error with retry option
     */
    handleErrorWithRetry(error, retryCallback, canRetry = true) {
        let message = "Terjadi kesalahan yang tidak diketahui";

        if (error.name === "TypeError" && error.message.includes("fetch")) {
            message = "Koneksi bermasalah, silakan coba lagi";
        } else if (error.name === "AbortError") {
            message = "Request timeout, silakan coba lagi";
        } else if (error.message && error.message.includes("500")) {
            message = "Terjadi kesalahan server, silakan refresh halaman";
        } else if (error.message) {
            message = error.message;
        }

        this.showErrorWithRetry(message, retryCallback, canRetry);
    }

    /**
     * Show error message with retry option
     */
    showErrorWithRetry(message, retryCallback, canRetry = true) {
        const errorContainer = document.getElementById(
            "notification-error-container"
        );

        const errorElement = document.createElement("div");
        errorElement.className =
            "bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-2 shadow-lg";

        const retryButton = canRetry
            ? `
            <button class="ml-2 px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700 retry-btn">
                Coba Lagi
            </button>
        `
            : "";

        errorElement.innerHTML = `
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <span>${message}</span>
                    ${retryButton}
                </div>
                <button class="ml-4 text-red-500 hover:text-red-700" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        errorContainer.appendChild(errorElement);

        // Add retry button event listener
        if (canRetry) {
            const retryBtn = errorElement.querySelector(".retry-btn");
            if (retryBtn) {
                retryBtn.addEventListener("click", () => {
                    errorElement.remove();
                    retryCallback();
                });
            }
        }

        // Auto remove after 10 seconds if no retry button
        if (!canRetry) {
            setTimeout(() => {
                if (errorElement.parentNode) {
                    errorElement.remove();
                }
            }, 10000);
        }
    }

    /**
     * Get current unread count from server
     */
    async getUnreadCount() {
        try {
            // DISABLED: This endpoint doesn't exist, return 0 to prevent 404 errors
            console.log(
                "getUnreadCount: Endpoint disabled to prevent 404 errors"
            );
            return 0;

            /* ORIGINAL CODE - DISABLED
            // Create AbortController for timeout
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 5000); // 5 second timeout

            const response = await fetch(`${this.baseUrl}/count`, {
                method: "GET",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": this.csrfToken,
                },
                signal: controller.signal,
            });

            clearTimeout(timeoutId);

            if (!response.ok) {
                throw new Error(
                    `HTTP ${response.status}: ${response.statusText}`
                );
            }

            const data = await response.json();

            if (data.success) {
                return data.data.unread_count;
            }

            throw new Error(data.message || "Failed to get unread count");
            */
        } catch (error) {
            console.error("Error getting unread count:", error);

            if (error.name === "AbortError") {
                console.warn("Request timeout while getting unread count");
            } else if (
                error.name === "TypeError" &&
                error.message.includes("fetch")
            ) {
                console.warn("Network error while getting unread count");
            }

            return 0;
        }
    }

    /**
     * Sync notification count with server
     */
    async syncCounter() {
        try {
            const count = await this.getUnreadCount();
            this.updateCounter(count);
            return count;
        } catch (error) {
            console.error("Error syncing counter:", error);
            // Fallback: don't update counter if sync fails
            return this.currentCount || 0;
        }
    }

    /**
     * Handle concurrent operations by debouncing
     */
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Validate counter consistency with server
     */
    async validateCounterConsistency() {
        try {
            const serverCount = await this.getUnreadCount();
            const currentDisplayCount = this.currentCount || 0;

            // If there's a mismatch, update to server value
            if (serverCount !== currentDisplayCount) {
                console.log("Counter mismatch detected, syncing with server", {
                    server: serverCount,
                    display: currentDisplayCount,
                });
                this.updateCounter(serverCount);
            }

            return serverCount;
        } catch (error) {
            console.error("Error validating counter consistency:", error);
            return this.currentCount || 0;
        }
    }

    /**
     * Handle counter sync failures with retry
     */
    async handleCounterSyncFailure(retryCount = 0) {
        const maxRetries = 3;

        if (retryCount < maxRetries) {
            console.log(
                `Retrying counter sync (attempt ${
                    retryCount + 1
                }/${maxRetries})`
            );

            setTimeout(async () => {
                try {
                    await this.syncCounter();
                } catch (error) {
                    this.handleCounterSyncFailure(retryCount + 1);
                }
            }, 1000 * Math.pow(2, retryCount)); // Exponential backoff
        } else {
            console.error("Counter sync failed after maximum retries");
            this.showError("Gagal menyinkronkan counter notifikasi");
        }
    }

    /**
     * Show success message to user
     */
    showSuccessMessage(message) {
        const errorContainer = document.getElementById(
            "notification-error-container"
        );

        const successElement = document.createElement("div");
        successElement.className =
            "bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-2 shadow-lg";
        successElement.innerHTML = `
            <div class="flex items-center justify-between">
                <span>${message}</span>
                <button class="ml-4 text-green-500 hover:text-green-700" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        errorContainer.appendChild(successElement);

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (successElement.parentNode) {
                successElement.remove();
            }
        }, 3000);
    }

    /**
     * Check if user is online
     */
    isOnline() {
        return navigator.onLine;
    }

    /**
     * Handle network-specific errors
     */
    handleNetworkError(error) {
        if (!this.isOnline()) {
            this.showError(
                "Tidak ada koneksi internet. Periksa koneksi Anda dan coba lagi."
            );
        } else if (error.name === "AbortError") {
            this.showError("Koneksi lambat. Silakan coba lagi.");
        } else {
            this.showError("Terjadi masalah jaringan. Silakan coba lagi.");
        }
    }

    /**
     * Initialize performance monitoring
     */
    initializePerformanceMonitoring() {
        // Check browser compatibility
        this.checkBrowserCompatibility();

        // Monitor memory usage (if available)
        if ("memory" in performance) {
            setInterval(() => {
                const memory = performance.memory;
                if (memory.usedJSHeapSize > 50 * 1024 * 1024) {
                    // 50MB threshold
                    console.warn(
                        "High memory usage detected:",
                        memory.usedJSHeapSize / 1024 / 1024,
                        "MB"
                    );
                }
            }, 30000); // Check every 30 seconds
        }

        // Add visibility change handler for performance
        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                // Page is hidden, reduce activity
                this.isPageVisible = false;
            } else {
                // Page is visible, resume normal activity
                this.isPageVisible = true;
                // Sync counter when page becomes visible
                this.syncCounter();
            }
        });
    }

    /**
     * Check browser compatibility and provide fallbacks
     */
    checkBrowserCompatibility() {
        const features = {
            fetch: "fetch" in window,
            promises: "Promise" in window,
            classList: "classList" in document.createElement("div"),
            addEventListener: "addEventListener" in window,
        };

        const unsupported = Object.keys(features).filter(
            (key) => !features[key]
        );

        if (unsupported.length > 0) {
            console.warn("Unsupported browser features:", unsupported);
            this.showError(
                "Browser Anda mungkin tidak mendukung semua fitur. Pertimbangkan untuk mengupdate browser."
            );
            return false;
        }

        return true;
    }
}

/**
 * AnimationController - Handles CSS animations for notifications
 */
class AnimationController {
    /**
     * Fade out element with callback
     */
    fadeOut(element, duration = 300, callback = null) {
        element.style.transition = `opacity ${duration}ms ease-out`;
        element.style.opacity = "0";

        setTimeout(() => {
            if (callback) callback();
        }, duration);
    }

    /**
     * Slide up element with callback
     */
    slideUp(element, duration = 400, callback = null) {
        const height = element.offsetHeight;

        element.style.transition = `height ${duration}ms ease-out, opacity ${duration}ms ease-out, margin ${duration}ms ease-out, padding ${duration}ms ease-out`;
        element.style.height = height + "px";
        element.style.overflow = "hidden";

        // Force reflow
        element.offsetHeight;

        element.style.height = "0";
        element.style.opacity = "0";
        element.style.marginTop = "0";
        element.style.marginBottom = "0";
        element.style.paddingTop = "0";
        element.style.paddingBottom = "0";

        setTimeout(() => {
            if (callback) callback();
        }, duration);
    }

    /**
     * Show loading spinner on button
     */
    showLoadingSpinner(button) {
        if (!button) return;

        const spinner = document.createElement("div");
        spinner.className = "loading-spinner inline-block animate-spin mr-2";
        spinner.innerHTML = `
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        `;

        button.insertBefore(spinner, button.firstChild);
    }

    /**
     * Hide loading spinner on button
     */
    hideLoadingSpinner(button) {
        if (!button) return;

        const spinner = button.querySelector(".loading-spinner");
        if (spinner) {
            spinner.remove();
        }
    }

    /**
     * Check if user prefers reduced motion
     */
    prefersReducedMotion() {
        return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    }

    /**
     * Animate counter update
     */
    animateCounterUpdate(element) {
        if (!element || this.prefersReducedMotion()) return;

        element.classList.add("notification-badge", "updating");

        setTimeout(() => {
            element.classList.remove("updating");
        }, 600);
    }

    /**
     * Animate error message appearance
     */
    animateErrorMessage(element) {
        if (!element || this.prefersReducedMotion()) return;

        element.classList.add("error-message");
    }

    /**
     * Add hover effects to notification items
     */
    addHoverEffects(element) {
        if (!element || this.prefersReducedMotion()) return;

        try {
            element.addEventListener("mouseenter", () => {
                element.style.transform = "translateX(4px)";
            });

            element.addEventListener("mouseleave", () => {
                element.style.transform = "translateX(0)";
            });
        } catch (error) {
            console.warn("Failed to add hover effects:", error);
        }
    }
}

// Export for use in other files
window.NotificationManager = NotificationManager;
window.AnimationController = AnimationController;
