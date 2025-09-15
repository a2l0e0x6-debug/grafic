<?php if (isLoggedIn()): ?>
<!-- Чат сотрудников -->
<div id="chat-container" class="chat-container minimized">
    <div class="chat-header">
        <div class="chat-title">Чат сотрудников</div>
        <button class="chat-toggle">+</button>
    </div>
    
    <div id="chat-messages" class="chat-messages" style="display: none;"></div>
    
    <div class="chat-input-container" style="display: none;">
        <div class="chat-input-wrapper">
            <textarea 
                id="chat-message-input" 
                class="chat-message-input" 
                placeholder="Введите сообщение..."
                rows="1"
            ></textarea>
            
            <div class="chat-actions">
                <button id="chat-emoji-btn" class="emoji-btn" title="Смайлики">😊</button>
                <label for="chat-image-input" class="image-btn" title="Отправить изображение">
                    📎
                    <input 
                        type="file" 
                        id="chat-image-input" 
                        accept="image/*" 
                        style="display: none"
                    >
                </label>
                <button id="chat-send-btn" class="chat-btn" title="Отправить">➤</button>
            </div>
        </div>
    </div>
</div>

<!-- Кнопка быстрого доступа к чату -->
<div id="chat-quick-access" class="chat-quick-access" style="display: none;">
    <button class="chat-quick-btn" title="Открыть чат">
        💬
        <span class="unread-count">0</span>
    </button>
</div>

<style>
.chat-container.minimized {
    height: 40px;
    width: 200px;
    max-height: 40px;
    bottom: 10px;
    right: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.chat-container.minimized .chat-header {
    cursor: pointer;
    padding: 10px;
    height: 40px;
}

.chat-container.minimized .chat-title {
    font-size: 14px;
    margin: 0;
    line-height: 20px;
}

.chat-container.minimized .chat-toggle {
    font-size: 16px;
    width: 20px;
    height: 20px;
    line-height: 16px;
}

.chat-quick-access {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1001;
}

.chat-quick-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #6632a8;
    color: white;
    border: none;
    font-size: 20px;
    cursor: pointer;
    position: relative;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    transition: transform 0.2s ease;
}

.chat-quick-btn:hover {
    transform: scale(1.1);
    background: #5a2c95;
}

.unread-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
}

/* Анимация для новых сообщений */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.chat-quick-btn.has-unread {
    animation: pulse 1s ease-in-out;
}

/* Адаптивность для мобильных */
@media (max-width: 768px) {
    .chat-container.minimized {
        width: 160px;
        bottom: 5px;
        right: 5px;
    }
    
    .chat-quick-access {
        bottom: 15px;
        right: 15px;
    }
    
    .chat-quick-btn {
        width: 45px;
        height: 45px;
        font-size: 18px;
    }
    
    .unread-count {
        width: 18px;
        height: 18px;
        font-size: 10px;
    }
}

/* Темная тема */
body.dark-theme .chat-quick-btn {
    background: #8c5ccd;
    box-shadow: 0 2px 10px rgba(0,0,0,0.4);
}

body.dark-theme .chat-quick-btn:hover {
    background: #7a4bb8;
}

body.dark-theme .unread-count {
    background: #ff6b81;
    border-color: #2d3748;
}
</style>

<script>
// Скрипт для быстрого доступа
document.addEventListener('DOMContentLoaded', function() {
    const quickAccess = document.getElementById('chat-quick-access');
    const quickBtn = document.querySelector('.chat-quick-btn');
    const unreadCount = document.querySelector('.unread-count');
    const chatContainer = document.getElementById('chat-container');
    const chatToggle = document.querySelector('.chat-toggle');
    
    let unreadMessages = 0;
    
    // Показываем кнопку быстрого доступа когда чат свернут
    function updateQuickAccessVisibility() {
        if (chatContainer.classList.contains('minimized')) {
            quickAccess.style.display = 'block';
        } else {
            quickAccess.style.display = 'none';
            unreadMessages = 0;
            unreadCount.textContent = '0';
            unreadCount.style.display = 'none';
            quickBtn.classList.remove('has-unread');
        }
    }
    
    // Обработчик для кнопки быстрого доступа
    quickBtn.addEventListener('click', function() {
        // Раскрываем чат
        chatContainer.classList.remove('minimized');
        document.getElementById('chat-messages').style.display = 'block';
        document.querySelector('.chat-input-container').style.display = 'block';
        chatToggle.textContent = '−';
        
        // Прокручиваем вниз и загружаем сообщения
        if (window.chat) {
            window.chat.scrollToBottom();
            window.chat.loadMessages();
        }
        
        updateQuickAccessVisibility();
    });
    
    // Счетчик непрочитанных сообщений
    window.addEventListener('chatNewMessage', function(e) {
        if (chatContainer.classList.contains('minimized')) {
            unreadMessages++;
            unreadCount.textContent = unreadMessages;
            unreadCount.style.display = 'flex';
            quickBtn.classList.add('has-unread');
            
            // Мигание иконки
            quickBtn.style.animation = 'none';
            setTimeout(() => {
                quickBtn.style.animation = 'pulse 0.5s ease-in-out 2';
            }, 10);
        }
    });
    
    // Инициализация видимости
    updateQuickAccessVisibility();
    
    // Также обновляем при ручном переключении
    chatToggle.addEventListener('click', function() {
        setTimeout(updateQuickAccessVisibility, 300);
    });
});
</script>
<?php endif; ?>