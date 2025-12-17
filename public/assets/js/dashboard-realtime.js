// File: assets/js/dashboard-realtime.js

class DashboardRealtime {
    constructor(options = {}) {
        this.branchId = options.branchId || 1;
        this.updateInterval = options.updateInterval || 60000; // 1 minute
        this.alertCheckInterval = options.alertCheckInterval || 300000; // 5 minutes
        this.baseUrl = options.baseUrl || '';
        this.isActive = true;
        this.intervalId = null;
        this.alertIntervalId = null;
        
        this.init();
    }

    init() {
        this.startRealtimeUpdates();
        this.startAlertCheck();
        this.bindEvents();
        this.setupVisibilityChange();
    }

    // Start real-time updates
    startRealtimeUpdates() {
        if (this.intervalId) {
            clearInterval(this.intervalId);
        }
        
        this.intervalId = setInterval(() => {
            if (this.isActive) {
                this.updateDashboardData();
            }
        }, this.updateInterval);
    }

    // Start alert checking
    startAlertCheck() {
        if (this.alertIntervalId) {
            clearInterval(this.alertIntervalId);
        }
        
        this.alertIntervalId = setInterval(() => {
            if (this.isActive) {
                this.checkAlerts();
            }
        }, this.alertCheckInterval);
        
        // Check alerts immediately
        this.checkAlerts();
    }

    // Update dashboard data via AJAX
    async updateDashboardData() {
        try {
            const response = await fetch(this.baseUrl + '/inventarisasi/dashboard/realtime-data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    branch_id: this.branchId
                })
            });

            if (!response.ok) throw new Error('Network response was not ok');

            const data = await response.json();
            
            if (data.success) {
                this.updateSummaryCards(data.data.summary);
                this.updateRecentActivities(data.data.recent_activities);
                this.updateLastUpdateTime(data.data.timestamp);
                this.showUpdateIndicator();
            }
        } catch (error) {
            console.error('Error updating dashboard:', error);
            this.showError('Gagal memperbarui data dashboard');
        }
    }

    // Update summary cards
    updateSummaryCards(summary) {
        const updates = {
            'totalBarang': this.formatNumber(summary.total_barang),
            'totalStok': this.formatNumber(summary.total_stok),
            'nilaiInventori': this.formatCurrency(summary.nilai_inventori),
            'stokRendah': summary.barang_stok_rendah,
            'penjualanBulan': this.formatCurrency(summary.penjualan_bulan_ini),
            'pembelianBulan': this.formatCurrency(summary.pembelian_bulan_ini),
            'pembelianPending': summary.pembelian_pending,
            'penjualanPending': summary.penjualan_pending
        };

        Object.entries(updates).forEach(([elementId, value]) => {
            const element = document.getElementById(elementId);
            if (element && element.textContent !== value.toString()) {
                this.animateValueChange(element, value);
            }
        });
    }

    // Update recent activities
    updateRecentActivities(activities) {
        const container = document.getElementById('recentActivities');
        if (!container) return;

        const newHtml = activities.map(activity => `
            <div class="activity-item ${this.getActivityClass(activity.aksi)}">
                <strong>${this.escapeHtml(activity.aksi)}</strong> - ${this.escapeHtml(activity.nama_barang || '-')}<br>
                <small class="text-muted">
                    oleh ${this.escapeHtml(activity.username || 'System')} • 
                    ${this.formatTimeAgo(activity.created_at)}
                </small>
            </div>
        `).join('');

        if (container.innerHTML !== newHtml) {
            container.innerHTML = newHtml;
            this.highlightNewActivities(container);
        }
    }

    // Check for system alerts
    async checkAlerts() {
        try {
            const response = await fetch(this.baseUrl + '/inventarisasi/dashboard/get-alerts', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    branch_id: this.branchId
                })
            });

            if (!response.ok) throw new Error('Network response was not ok');

            const data = await response.json();
            
            if (data.alerts && data.alerts.length > 0) {
                this.showAlerts(data.alerts);
            }
        } catch (error) {
            console.error('Error checking alerts:', error);
        }
    }

    // Show system alerts
    showAlerts(alerts) {
        alerts.forEach(alert => {
            this.showNotification(alert);
        });
    }

    // Show notification
    showNotification(alert) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${alert.type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        
        notification.innerHTML = `
            <i class="bi bi-${this.getAlertIcon(alert.type)} me-2"></i>
            <strong>${alert.title}</strong><br>
            <small>${alert.message}</small>
            ${alert.action_url ? `
                <div class="mt-2">
                    <a href="${alert.action_url}" class="btn btn-sm btn-outline-${alert.type}">
                        ${alert.action_text || 'Lihat Detail'}
                    </a>
                </div>
            ` : ''}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 10 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 10000);
    }

    // Animate value change
    animateValueChange(element, newValue) {
        element.style.transition = 'all 0.3s ease';
        element.style.transform = 'scale(1.1)';
        element.style.color = '#28a745';
        
        setTimeout(() => {
            element.textContent = newValue;
            element.style.transform = 'scale(1)';
            element.style.color = '';
        }, 150);
    }

    // Show update indicator
    showUpdateIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'position-fixed bg-success text-white px-3 py-1 rounded';
        indicator.style.cssText = 'top: 10px; left: 50%; transform: translateX(-50%); z-index: 9999; font-size: 12px;';
        indicator.innerHTML = '<i class="bi bi-check-circle me-1"></i>Dashboard diperbarui';
        
        document.body.appendChild(indicator);
        
        setTimeout(() => {
            indicator.remove();
        }, 2000);
    }

    // Show error message
    showError(message) {
        const error = document.createElement('div');
        error.className = 'position-fixed bg-danger text-white px-3 py-1 rounded';
        error.style.cssText = 'top: 10px; left: 50%; transform: translateX(-50%); z-index: 9999; font-size: 12px;';
        error.innerHTML = `<i class="bi bi-exclamation-circle me-1"></i>${message}`;
        
        document.body.appendChild(error);
        
        setTimeout(() => {
            error.remove();
        }, 5000);
    }

    // Highlight new activities
    highlightNewActivities(container) {
        const items = container.querySelectorAll('.activity-item');
        items.forEach((item, index) => {
            if (index < 3) { // Highlight first 3 items as "new"
                item.style.backgroundColor = 'rgba(40, 167, 69, 0.1)';
                item.style.borderLeftWidth = '4px';
                
                setTimeout(() => {
                    item.style.backgroundColor = '';
                    item.style.borderLeftWidth = '';
                }, 3000);
            }
        });
    }

    // Update last update time
    updateLastUpdateTime(timestamp) {
        const element = document.getElementById('lastUpdate');
        if (element) {
            const date = new Date(timestamp);
            element.textContent = date.toLocaleString('id-ID');
        }
    }

    // Setup visibility change handling
    setupVisibilityChange() {
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.isActive = false;
            } else {
                this.isActive = true;
                // Update immediately when page becomes visible
                this.updateDashboardData();
            }
        });
    }

    // Bind events
    bindEvents() {
        // Branch selector change
        const branchSelector = document.getElementById('branchSelector');
        if (branchSelector) {
            branchSelector.addEventListener('change', (e) => {
                this.branchId = parseInt(e.target.value);
                this.updateDashboardData();
            });
        }

        // Manual refresh button (if exists)
        const refreshBtn = document.getElementById('refreshDashboard');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                this.updateDashboardData();
            });
        }

        // Export buttons
        document.querySelectorAll('[data-export]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const format = btn.dataset.export;
                this.exportDashboard(format);
            });
        });
    }

    // Export dashboard
    exportDashboard(format) {
        const url = `${this.baseUrl}/inventarisasi/dashboard/export/${format}?branch_id=${this.branchId}`;
        window.open(url, '_blank');
    }

    // Utility methods
    formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    formatCurrency(amount) {
        if (amount >= 1000000) {
            return 'Rp ' + (amount / 1000000).toFixed(1) + 'M';
        } else if (amount >= 1000) {
            return 'Rp ' + (amount / 1000).toFixed(0) + 'K';
        }
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    formatTimeAgo(datetime) {
        const time = Math.floor((Date.now() - new Date(datetime).getTime()) / 1000);
        
        if (time < 60) return 'baru saja';
        if (time < 3600) return Math.floor(time / 60) + ' menit lalu';
        if (time < 86400) return Math.floor(time / 3600) + ' jam lalu';
        if (time < 2592000) return Math.floor(time / 86400) + ' hari lalu';
        
        return new Date(datetime).toLocaleDateString('id-ID');
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    getActivityClass(action) {
        const actionLower = action.toLowerCase();
        if (actionLower.includes('tambah') || actionLower.includes('add')) return 'add';
        if (actionLower.includes('update') || actionLower.includes('edit')) return 'update';
        if (actionLower.includes('hapus') || actionLower.includes('delete')) return 'delete';
        return '';
    }

    getAlertIcon(type) {
        const icons = {
            'warning': 'exclamation-triangle',
            'danger': 'exclamation-octagon',
            'info': 'info-circle',
            'success': 'check-circle'
        };
        return icons[type] || 'info-circle';
    }

    // Public methods
    setBranchId(branchId) {
        this.branchId = branchId;
        this.updateDashboardData();
    }

    setUpdateInterval(interval) {
        this.updateInterval = interval;
        this.startRealtimeUpdates();
    }

    stop() {
        this.isActive = false;
        if (this.intervalId) clearInterval(this.intervalId);
        if (this.alertIntervalId) clearInterval(this.alertIntervalId);
    }

    start() {
        this.isActive = true;
        this.startRealtimeUpdates();
        this.startAlertCheck();
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get initial branch ID from PHP
    const branchId = window.currentBranchId || 1;
    const baseUrl = window.baseUrl || '';
    
    // Initialize real-time dashboard
    window.dashboardRealtime = new DashboardRealtime({
        branchId: branchId,
        baseUrl: baseUrl,
        updateInterval: 60000, // 1 minute
        alertCheckInterval: 300000 // 5 minutes
    });
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + R for refresh
        if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
            e.preventDefault();
            window.dashboardRealtime.updateDashboardData();
        }
        
        // Ctrl/Cmd + E for export to Excel
        if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
            e.preventDefault();
            window.dashboardRealtime.exportDashboard('excel');
        }
    });
});