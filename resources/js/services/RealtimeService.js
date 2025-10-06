// Real-time service for handling WebSocket events
class RealtimeService {
    constructor() {
        this.echo = window.Echo;
        this.listeners = new Map();
        this.isConnected = false;
    }

    // Initialize real-time connections
    init(user) {
        if (!user || !this.echo) {
            console.warn('Echo not available or user not authenticated');
            return;
        }

        this.user = user;
        this.setupChannels();
        this.isConnected = true;
    }

    // Setup all real-time channels
    setupChannels() {
        // Listen to general tasks channel
        this.echo.channel('tasks')
            .listen('task.completed', (data) => {
                this.handleTaskCompleted(data);
            })
            .listen('task.status.updated', (data) => {
                this.handleTaskStatusUpdated(data);
            });

        // Listen to project-specific channels
        if (this.user.companies) {
            this.user.companies.forEach(company => {
                if (company.projects) {
                    company.projects.forEach(project => {
                        this.echo.channel(`project.${project.id}`)
                            .listen('task.completed', (data) => {
                                this.handleTaskCompleted(data);
                            })
                            .listen('task.status.updated', (data) => {
                                this.handleTaskStatusUpdated(data);
                            });
                    });
                }
            });
        }

        // Listen to user-specific private channel
        this.echo.private(`user.${this.user.id}`)
            .listen('task.completed', (data) => {
                this.handleTaskCompleted(data);
            })
            .listen('task.status.updated', (data) => {
                this.handleTaskStatusUpdated(data);
            });
    }

    // Handle task completion events
    handleTaskCompleted(data) {
        console.log('Task completed:', data);

        // Show notification
        this.showNotification({
            type: 'success',
            title: 'Task Completed',
            message: `"${data.task.title}" has been completed by ${data.completed_by.name}`,
            duration: 5000
        });

        // Emit event to listeners
        this.emit('taskCompleted', data);
    }

    // Handle task status updates
    handleTaskStatusUpdated(data) {
        console.log('Task status updated:', data);

        // Show notification
        this.showNotification({
            type: 'info',
            title: 'Task Status Updated',
            message: `"${data.task.title}" status changed from ${data.status_change.old_status} to ${data.status_change.new_status}`,
            duration: 3000
        });

        // Emit event to listeners
        this.emit('taskStatusUpdated', data);
    }

    // Show browser notification
    showNotification({ type, title, message, duration = 3000 }) {
        // Check if browser supports notifications
        if (!('Notification' in window)) {
            console.log('This browser does not support notifications');
            return;
        }

        // Request permission if not granted
        if (Notification.permission === 'default') {
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    this.createNotification(title, message, type);
                }
            });
        } else if (Notification.permission === 'granted') {
            this.createNotification(title, message, type);
        }

        // Also show in-app notification
        this.showInAppNotification({ type, title, message, duration });
    }

    // Create browser notification
    createNotification(title, message, type) {
        const notification = new Notification(title, {
            body: message,
            icon: '/favicon.ico',
            badge: '/favicon.ico',
            tag: 'task-notification',
            requireInteraction: false
        });

        // Auto-close after 5 seconds
        setTimeout(() => {
            notification.close();
        }, 5000);

        // Handle click
        notification.onclick = () => {
            window.focus();
            notification.close();
        };
    }

    // Show in-app notification
    showInAppNotification({ type, title, message, duration }) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 max-w-sm ${
            type === 'success' ? 'bg-green-500 text-white' :
            type === 'error' ? 'bg-red-500 text-white' :
            type === 'warning' ? 'bg-yellow-500 text-white' :
            'bg-blue-500 text-white'
        }`;

        notification.innerHTML = `
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    ${type === 'success' ? '✅' : type === 'error' ? '❌' : type === 'warning' ? '⚠️' : 'ℹ️'}
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold">${title}</h4>
                    <p class="text-sm opacity-90">${message}</p>
                </div>
                <button class="ml-4 text-white hover:text-gray-200" onclick="this.parentElement.parentElement.remove()">
                    ×
                </button>
            </div>
        `;

        // Add to page
        document.body.appendChild(notification);

        // Auto-remove after duration
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, duration);
    }

    // Event emitter functionality
    on(event, callback) {
        if (!this.listeners.has(event)) {
            this.listeners.set(event, []);
        }
        this.listeners.get(event).push(callback);
    }

    off(event, callback) {
        if (this.listeners.has(event)) {
            const callbacks = this.listeners.get(event);
            const index = callbacks.indexOf(callback);
            if (index > -1) {
                callbacks.splice(index, 1);
            }
        }
    }

    emit(event, data) {
        if (this.listeners.has(event)) {
            this.listeners.get(event).forEach(callback => {
                callback(data);
            });
        }
    }

    // Disconnect from all channels
    disconnect() {
        if (this.echo) {
            this.echo.disconnect();
        }
        this.isConnected = false;
        this.listeners.clear();
    }

    // Reconnect to channels
    reconnect() {
        if (this.user) {
            this.disconnect();
            this.init(this.user);
        }
    }
}

export default new RealtimeService();
