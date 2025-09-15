document.addEventListener("DOMContentLoaded", () => {
    const chatMessages = document.getElementById("chat-messages");
    const chatInput = document.getElementById("chat-message");
    const chatSend = document.getElementById("chat-send");

    // Загружаем сообщения
    async function loadMessages() {
        try {
            const response = await fetch("/includes/chat.php?action=load");
            const data = await response.json();

            if (data.success) {
                chatMessages.innerHTML = "";
                data.messages.forEach(msg => {
                    const div = document.createElement("div");
                    div.classList.add("chat-message");
                    div.innerHTML = `
                        <strong>${msg.full_name}:</strong> 
                        ${msg.message} 
                        <span class="chat-time">${msg.created_at}</span>
                    `;
                    chatMessages.appendChild(div);
                });
                chatMessages.scrollTop = chatMessages.scrollHeight;
            } else {
                chatMessages.innerHTML = "Ошибка загрузки сообщений.";
            }
        } catch (error) {
            console.error("Ошибка:", error);
            chatMessages.innerHTML = "Не удалось загрузить чат.";
        }
    }

    // Отправляем сообщение
    async function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        try {
            const response = await fetch("/includes/chat.php?action=send", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "message=" + encodeURIComponent(message)
            });
            const data = await response.json();

            if (data.success) {
                chatInput.value = "";
                loadMessages();
            } else {
                alert("Ошибка отправки сообщения.");
            }
        } catch (error) {
            console.error("Ошибка:", error);
        }
    }

    chatSend.addEventListener("click", sendMessage);
    chatInput.addEventListener("keypress", e => {
        if (e.key === "Enter") sendMessage();
    });

    // Автообновление
    setInterval(loadMessages, 3000);
    loadMessages();
});
