/**
 * Chat System for WB Time - Final Fixed Version
 */

class Chat {
    constructor() {
        this.baseUrl = '/includes/chat.php';
        this.lastMessageId = 0;
        this.isLoading = false;
        this.currentUser = null;
        this.initialize();
    }

    initialize() {
        console.log('Initializing chat...');
        this.fixContainerPosition();
        this.bindEvents();
        this.loadCurrentUser();
        this.loadMessages();
        this.startPolling();
        
        // Убедимся, что модальное окно скрыто при инициализации
        this.hideImageModal();
    }

    fixContainerPosition() {
        // Исправляем позиционирование контейнера
        const container = document.getElementById('chat-container');
        if (container) {
            container.style.position = 'fixed';
            container.style.bottom = '20px';
            container.style.right = '20px';
            container.style.top = 'auto';
            container.style.left = 'auto';
            container.style.zIndex = '1000';
        }
    }

    bindEvents() {
        const self = this;
        
        // Send message on button click
        document.getElementById('chat-send-btn').addEventListener('click', function() {
            self.sendMessage();
        });

        // Send message on Enter key
        const messageInput = document.getElementById('chat-message-input');
        if (messageInput) {
            messageInput.addEventListener('keypress', function(e) {
                if (e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    self.sendMessage();
                }
            });

            // Auto-resize textarea
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });
        }

        // Handle image upload
        document.getElementById('chat-image-input').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                self.sendMessage();
            }
        });

        // Toggle chat
        const toggleBtn = document.querySelector('.chat-toggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                const container = document.getElementById('chat-container');
                const isMinimized = container.classList.contains('minimized');
                
                if (isMinimized) {
                    container.classList.remove('minimized');
                    this.textContent = '−';
                    // Фокусируемся на input при открытии
                    setTimeout(() => {
                        const input = document.getElementById('chat-message-input');
                        if (input) input.focus();
                    }, 100);
                } else {
                    container.classList.add('minimized');
                    this.textContent = '+';
                }
            });
        }

        // Expand chat
        const expandBtn = document.querySelector('.expand-btn');
        if (expandBtn) {
            expandBtn.addEventListener('click', function() {
                document.getElementById('chat-container').classList.toggle('expanded');
            });
        }

        // Close modal
        const closeModal = document.querySelector('.close-modal');
        if (closeModal) {
            closeModal.addEventListener('click', function() {
                self.hideImageModal();
            });
        }

        // Click outside modal to close
        const imageModal = document.getElementById('image-modal');
        if (imageModal) {
            imageModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    self.hideImageModal();
                }
            });
        }

        console.log('Chat events bound successfully');
    }

    loadCurrentUser() {
        // User is already in session from PHP
        if (typeof currentUser !== 'undefined') {
            this.currentUser = currentUser;
            console.log('User loaded from session:', this.currentUser);
        }
    }

    async sendMessage() {
        const messageInput = document.getElementById('chat-message-input');
        const imageInput = document.getElementById('chat-image-input');
        const message = messageInput.value.trim();
        
        if (!message && (!imageInput.files || imageInput.files.length === 0)) {
            return;
        }

        const formData = new FormData();
        formData.append('action', 'send_message');
        
        if (message) {
            formData.append('message', message);
        }
        
        if (imageInput.files[0]) {
            formData.append('image', imageInput.files[0]);
        }

        try {
            const response = await fetch(this.baseUrl, {
                method: 'POST',
                body: formData,
                credentials: 'include'
            });
            
            const data = await response.json();
            
            if (data.success) {
                messageInput.value = '';
                messageInput.style.height = 'auto';
                imageInput.value = '';
                this.loadMessages();
            } else {
                console.error('Send error:', data.message);
                alert('Ошибка отправки: ' + data.message);
            }
        } catch (error) {
            console.error('Send error:', error);
            alert('Ошибка сети при отправке сообщения');
        }
    }

    async loadMessages() {
        if (this.isLoading) return;
        this.isLoading = true;

        try {
            const formData = new FormData();
            formData.append('action', 'get_messages');
            formData.append('last_id', this.lastMessageId);

            const response = await fetch(this.baseUrl, {
                method: 'POST',
                body: formData,
                credentials: 'include'
            });
            
            const data = await response.json();
            
            if (data.success && data.messages) {
                this.displayMessages(data.messages);
                
                // Update last message ID
                if (data.messages.length > 0) {
                    this.lastMessageId = Math.max(...data.messages.map(m => m.id));
                }
            }
        } catch (error) {
            console.error('Load messages error:', error);
        } finally {
            this.isLoading = false;
        }
    }

    displayMessages(messages) {
        const container = document.getElementById('chat-messages');
        if (!container) return;
        
        // Remove loading indicator if present
        const loading = container.querySelector('.loading');
        if (loading) {
            loading.remove();
        }
        
        if (messages.length === 0) {
            if (container.children.length === 0) {
                container.innerHTML = '<div class="empty-state">Нет сообщений</div>';
            }
            return;
        }

        messages.forEach(message => {
            const messageEl = this.createMessageElement(message);
            container.innerHTML += messageEl;
        });

        // Добавляем обработчики для изображений
        this.bindImageHandlers();

        this.scrollToBottom();
    }

    createMessageElement(message) {
        const isOwn = message.is_own || false;
        const messageClass = isOwn ? 'own-message' : 'other-message';
        
        return `
            <div class="chat-message ${messageClass}" data-message-id="${message.id}">
                <div class="message-header">
                    <span class="message-user-name">${this.escapeHtml(message.user_name)}</span>
                    <span class="message-time">${message.time}</span>
                </div>
                <div class="message-content">
                    ${message.message ? `<div class="message-text">${this.escapeHtml(message.message)}</div>` : ''}
                    ${message.image ? `<img src="${message.image}" class="chat-image" alt="Изображение" data-image="${message.image}">` : ''}
                    ${this.renderReactions(message.reactions, message.id)}
                </div>
            </div>
        `;
    }

    renderReactions(reactions, messageId) {
        if (!reactions || reactions.length === 0) return '';
        
        let html = '<div class="message-reactions">';
        const reactionCounts = {};
        
        // Считаем реакции
        reactions.forEach(reaction => {
            reactionCounts[reaction.reaction] = (reactionCounts[reaction.reaction] || 0) + 1;
        });
        
        // Отображаем реакции
        Object.entries(reactionCounts).forEach(([reaction, count]) => {
            const isOwn = reactions.some(r => r.reaction === reaction && r.is_own);
            const reactionClass = isOwn ? 'reaction-badge own-reaction' : 'reaction-badge';
            
            html += `
                <span class="${reactionClass}" onclick="chat.addReaction(${messageId}, '${reaction}')">
                    ${reaction} ${count}
                </span>
            `;
        });
        
        html += '</div>';
        return html;
    }

    bindImageHandlers() {
        // Добавляем обработчики клика для изображений
        const images = document.querySelectorAll('.chat-image');
        images.forEach(img => {
            img.addEventListener('click', (e) => {
                const imageUrl = e.target.getAttribute('data-image') || e.target.src;
                this.showImageModal(imageUrl);
            });
        });
    }

    showImageModal(imageUrl) {
        const modalImage = document.getElementById('modal-image');
        const imageModal = document.getElementById('image-modal');
        
        if (modalImage && imageModal) {
            modalImage.src = imageUrl;
            imageModal.style.display = 'flex';
        }
    }

    hideImageModal() {
        const imageModal = document.getElementById('image-modal');
        const modalImage = document.getElementById('modal-image');
        
        if (imageModal && modalImage) {
            imageModal.style.display = 'none';
            modalImage.src = '';
        }
    }

    async addReaction(messageId, reaction) {
        try {
            const formData = new FormData();
            formData.append('action', 'add_reaction');
            formData.append('message_id', messageId);
            formData.append('reaction', reaction);

            const response = await fetch(this.baseUrl, {
                method: 'POST',
                body: formData,
                credentials: 'include'
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.loadMessages();
            }
        } catch (error) {
            console.error('Add reaction error:', error);
        }
    }

    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    scrollToBottom() {
        const container = document.getElementById('chat-messages');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    startPolling() {
        // Poll for new messages every 3 seconds
        setInterval(() => {
            this.loadMessages();
        }, 3000);

        // Update online status every minute
        setInterval(() => {
            this.updateOnlineStatus();
        }, 60000);

        // Load online users every 10 seconds
        setInterval(() => {
            this.loadOnlineUsers();
        }, 10000);
    }

    async updateOnlineStatus() {
        try {
            const formData = new FormData();
            formData.append('action', 'update_online_status');
            
            await fetch(this.baseUrl, {
                method: 'POST',
                body: formData,
                credentials: 'include'
            });
        } catch (error) {
            console.error('Online status error:', error);
        }
    }

    async loadOnlineUsers() {
        try {
            const formData = new FormData();
            formData.append('action', 'get_online_users');
            
            const response = await fetch(this.baseUrl, {
                method: 'POST',
                body: formData,
                credentials: 'include'
            });
            
            const data = await response.json();
            
            if (data.success && data.online_users) {
                this.displayOnlineUsers(data.online_users);
            }
        } catch (error) {
            console.error('Load online users error:', error);
        }
    }

    displayOnlineUsers(users) {
        const container = document.getElementById('online-users-list');
        const countElement = document.getElementById('online-users-count');
        
        if (!container || !countElement) return;
        
        countElement.textContent = users.length;
        
        if (users.length === 0) {
            container.innerHTML = '<div class="no-online">Нет пользователей онлайн</div>';
            return;
        }
        
        const usersHtml = users.map(user => `
            <div class="online-user">
                <span class="online-dot">●</span>
                <span class="user-name">${this.escapeHtml(user.full_name)}</span>
            </div>
        `).join('');
        
        container.innerHTML = usersHtml;
    }
}

// Initialize chat when document is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Document ready, initializing chat...');
    
    try {
        window.chat = new Chat();
        console.log('Chat initialized successfully');
        
        // Фокусируемся на input после загрузки
        setTimeout(() => {
            const input = document.getElementById('chat-message-input');
            if (input) input.focus();
        }, 1000);
        
    } catch (error) {
        console.error('Failed to initialize chat:', error);
        const messagesContainer = document.getElementById('chat-messages');
        if (messagesContainer) {
            messagesContainer.innerHTML = `
                <div class="error-message">
                    Ошибка загрузки чата. Пожалуйста, обновите страницу.
                </div>
            `;
        }
    }
});

// Global function for adding reactions
function addReaction(messageId, reaction) {
    if (window.chat) {
        window.chat.addReaction(messageId, reaction);
    }
}