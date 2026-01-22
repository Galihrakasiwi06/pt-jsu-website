/**
 * RealTimeManager - Handles real-time updates via polling
 * Provides efficient polling for notifications and system updates
 */
class RealTimeManager {
    constructor(options = {}) {
        this.baseUrl = options.baseUrl || this.detectBaseUrl();
        this.pollInterval = options.pollInterval || 10000; // 10 seconds
        this.maxRetries = options.maxRetries || 3;
        this.retryDelay = options.retryDelay || 5000; // 5 seconds

        this.isPolling = false;
        this.pollTimer = null;
        this.retryCount = 0;
        this.lastUpdateTimestamp = null;

        this.csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        // Callbacks
        this.onNotificationUpdate = options.onNotificationUpdate || null;
        this.onStockUpdate = options.onStockUpdate || null;
        this.onOrderUpdate = options.onOrderUpdate || null;
        this.onError = options.onError || null;

        console.log("RealTimeManager initialized", {
            baseUrl: this.baseUrl,
            pollInterval: this.pollInterval,
        });
    }

    /**
     * Auto-detect base URL based on current path
     */
    detectBaseUrl() {
        const path = window.location.pathname;
        const pathParts = path.split("/").filter((part) => part !== "");
        let basePath = "";

        // Handle subdirectory installations
        if (
            pathParts.length > 1 &&
            (pathParts[1] === "admin" || pathParts[1] === "staff")
        ) {
            basePath = "/" + pathParts[0];
        }

        if (path.includes("/admin/")) {
            return basePath + "/admin/notifications";
        } else if (path.includes("/staff/")) {
            return basePath + "/staff/notifications";
        }

        return basePath + "/admin/notifications"; // fallback
    }

    /**
     * Start real-time polling
     */
    start() {
        if (this.isPolling) {
            console.log("RealTimeManager: Already polling");
            return;
        }

        this.isPolling = true;
        this.retryCount = 0;
        console.log("RealTimeManager: Starting polling");

        // Initial poll
        this.poll();

        // Set up interval
        this.pollTimer = setInterval(() => {
            this.poll();
        }, this.pollInterval);
    }

    /**
     * Stop real-time polling
     */
    stop() {
        if (!this.isPolling) {
            return;
        }

        this.isPolling = false;
        if (this.pollTimer) {
            clearInterval(this.pollTimer);
            this.pollTimer = null;
        }

        console.log("RealTimeManager: Stopped polling");
    }

    /**
     * Perform a single poll for updates
     */
    async poll() {
        if (!this.isPolling) {
            return;
        }

        try {
            const response = await fetch(`${this.baseUrl}/updates`, {
                method: "GET",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": this.csrfToken,
                },
                signal: AbortSignal.timeout(8000), // 8 second timeout
            });

            if (!response.ok) {
                throw new Error(
                    `HTTP ${response.status}: ${response.statusText}`
                );
            }

            const data = await response.json();

            if (data.success) {
                this.handleUpdates(data.data);
                this.retryCount = 0; // Reset retry count on success
            } else {
                throw new Error(data.message || "Failed to get updates");
            }
        } catch (error) {
            console.error("RealTimeManager: Poll error", error);
            this.handlePollError(error);
        }
    }

    /**
     * Handle updates from server
     */
    handleUpdates(data) {
        const { unread_count, updates, timestamp } = data;

        // Update notification count if changed
        if (this.onNotificationUpdate) {
            this.onNotificationUpdate(unread_count);
        }

        // Handle real-time updates
        if (updates && updates.timestamp !== this.lastUpdateTimestamp) {
            this.lastUpdateTimestamp = updates.timestamp;

            switch (updates.type) {
                case "notification_update":
                    this.handleNotificationUpdate(updates.data);
                    break;
                case "stock_status_change":
                    this.handleStockUpdate(updates.data);
                    break;
                case "order_status_change":
                    this.handleOrderUpdate(updates.data);
                    break;
            }
        }

        // Check if cache was refreshed and force page reload for stock updates
        if (data.cache_refreshed) {
            console.log("Cache refreshed, checking for stock changes...");
            // Reload page after a short delay to show updated stock status
            setTimeout(() => {
                console.log("Reloading page due to cache refresh...");
                window.location.reload();
            }, 2000);
        }
    }

    /**
     * Handle notification updates
     */
    handleNotificationUpdate(data) {
        console.log("RealTimeManager: Notification update received", data);

        if (this.onNotificationUpdate) {
            this.onNotificationUpdate(data.unread_count || 0);
        }

        // Show notification toast if new notification
        if (data.type === "new_notification" && data.notification) {
            this.showNotificationToast(data.notification);
        }
    }

    /**
     * Handle stock updates
     */
    handleStockUpdate(data) {
        console.log("RealTimeManager: Stock update received", data);

        if (this.onStockUpdate) {
            this.onStockUpdate(data);
        }

        // Show stock alert toast
        this.showStockAlert(data);

        // Force page reload for stock updates to show latest data
        if (data.force_refresh) {
            console.log("Stock update requires page refresh...");
            setTimeout(() => {
                window.location.reload();
            }, 3000); // Give time for user to see the toast
        }
    }

    /**
     * Handle order updates
     */
    handleOrderUpdate(data) {
        console.log("RealTimeManager: Order update received", data);

        if (this.onOrderUpdate) {
            this.onOrderUpdate(data);
        }
    }

    /**
     * Handle polling errors
     */
    handlePollError(error) {
        this.retryCount++;

        if (this.retryCount >= this.maxRetries) {
            console.error(
                "RealTimeManager: Max retries reached, stopping polling"
            );
            this.stop();

            if (this.onError) {
                this.onError(
                    "Koneksi real-time terputus. Silakan refresh halaman."
                );
            }
            return;
        }

        // Exponential backoff
        const delay = this.retryDelay * Math.pow(2, this.retryCount - 1);
        console.log(
            `RealTimeManager: Retrying in ${delay}ms (attempt ${this.retryCount}/${this.maxRetries})`
        );

        setTimeout(() => {
            if (this.isPolling) {
                this.poll();
            }
        }, delay);
    }

    /**
     * Show notification toast
     */
    showNotificationToast(notification) {
        const toast = document.createElement("div");
        toast.className =
            "fixed top-4 right-4 z-50 max-w-sm bg-blue-600 text-white p-4 rounded-lg shadow-lg";
        toast.innerHTML = `
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 7h6m0 0V1m0 6l5-5M9 7L4 2v5h5z"></path>
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium">${notification.title}</p>
                    <p class="text-xs text-blue-200 mt-1">${notification.message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-blue-200 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(toast);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
    }

    /**
     * Show stock alert toast
     */
    showStockAlert(data) {
        const { product, status } = data;
        const colors = {
            habis: "bg-red-600",
            kritis: "bg-yellow-600",
            menipis: "bg-orange-600",
            ready: "bg-green-600",
        };

        const messages = {
            habis: "🚨 Stok Habis!",
            kritis: "⚠️ Stok Kritis!",
            menipis: "📦 Stok Menipis",
            ready: "✅ Stok Ready",
        };

        const toast = document.createElement("div");
        toast.className = `fixed top-4 right-4 z-50 max-w-sm ${
            colors[status] || "bg-gray-600"
        } text-white p-4 rounded-lg shadow-lg`;
        toast.innerHTML = `
            <div class="flex items-start">
                <div class="flex-1">
                    <p class="text-sm font-medium">${
                        messages[status] || "Update Stok"
                    }</p>
                    <p class="text-xs opacity-90 mt-1">Produk: ${
                        product.name
                    }</p>
                    <p class="text-xs opacity-75">Stok: ${
                        product.current_stock || 0
                    } kg</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 opacity-75 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(toast);

        // Auto remove after 7 seconds for stock alerts
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 7000);
    }

    /**
     * Update notification counter in UI
     */
    updateNotificationCounter(count) {
        // Update counter elements
        const counterElements = document.querySelectorAll(
            ".notification-count"
        );
        counterElements.forEach((element) => {
            element.textContent = count > 999 ? "999+" : count;
        });

        // Update badge in navigation
        const navBadge = document.querySelector(".notification-badge");
        if (navBadge) {
            if (count > 0) {
                navBadge.textContent = count > 999 ? "999+" : count;
                navBadge.style.display = "inline-block";
            } else {
                navBadge.style.display = "none";
            }
        }

        // Update count text
        const countText = document.querySelector(".notification-count-text");
        if (countText) {
            const pluralText = count === 1 ? "notifikasi" : "notifikasi";
            const userType = window.location.pathname.includes("/admin/")
                ? "staff"
                : "admin";
            countText.textContent = `🔔 Anda memiliki ${count} ${pluralText} baru${
                userType === "staff" ? " dari staff" : ""
            }`;
        }
    }
}

// Export for use in other files
window.RealTimeManager = RealTimeManager;
