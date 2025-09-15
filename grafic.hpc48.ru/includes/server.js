const WebSocket = require('ws');
const http = require('http');
const url = require('url');
const fs = require('fs');
const path = require('path');

class ChatServer {
    constructor(port = 3000) {
        this.port = port;
        this.clients = new Map();
        this.messages = [];
        this.typingUsers = new Set();
        
        this.setupServer();
        this.loadMessages();
    }

    setupServer() {
        this.server = http.createServer((req, res) => {
            this.handleHttpRequest(req, res);
        });

        this.wss = new WebSocket.Server({ server: this.server });

        this.wss.on('connection', (ws, req) => {
            this.handleConnection(ws, req);
        });

        // Очистка typing users каждые 2 секунды
        setInterval(() => this.cleanupTypingUsers(), 2000);
    }

    handleHttpRequest(req, res) {
        const parsedUrl = url.parse(req.url, true);
        const pathname = parsedUrl.pathname;

        // CORS headers
        res.setHeader('Access-Control-Allow-Origin', '*');
        res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        res.setHeader('Access-Control-Allow-Headers', 'Content-Type');

        if (req.method === 'OPTIONS') {
            res.writeHead(200);
            res.end();
            return;
        }

        if (pathname === '/api/messages' && req.method === 'GET') {
            this.handleGetMessages(req, res);
        } else if (pathname === '/api/messages' && req.method === 'POST') {
            this.handlePostMessage(req, res);
        } else if (pathname === '/api/users' && req.method === 'GET') {
            this.handleGetUsers(req, res);
        } else if (pathname === '/api/health' && req.method === 'GET') {
            this.handleHealthCheck(req, res);
        } else {
            this.handleStaticFiles(req, res);
        }
    }

    handleStaticFiles(req, res) {
        const filePath = path.join(__dirname, req.url === '/' ? 'index.html' : req.url);
        const extname = path.extname(filePath).toLowerCase();
        
        const mimeTypes = {
            '.html': 'text/html',
            '.js': 'text/javascript',
            '.css': 'text/css',
            '.json': 'application/json',
            '.png': 'image/png',
            '.jpg': 'image/jpg',
            '.gif': 'image/gif',
            '.svg': 'image/svg+xml',
            '.ico': 'image/x-icon'
        };

        const contentType = mimeTypes[extname] || 'application/octet-stream';

        fs.readFile(filePath, (error, content) => {
            if (error) {
                if (error.code === 'ENOENT') {
                    res.writeHead(404);
                    res.end('File not found');
                } else {
                    res.writeHead(500);
                    res.end('Server error: ' + error.code);
                }
            } else {
                res.writeHead(200, { 'Content-Type': contentType });
                res.end(content, 'utf-8');
            }
        });
    }

    handleConnection(ws, req) {
        const clientId = this.generateClientId();
        console.log('Client connected:', clientId);

        ws.clientId = clientId;
        this.clients.set(clientId, { ws, user: null });

        ws.on('message', (data) => {
            try {
                const message = JSON.parse(data);
                this.handleMessage(ws, message);
            } catch (error) {
                console.error('Error parsing message:', error);
                this.sendError(ws, 'Invalid message format');
            }
        });

        ws.on('close', () => {
            this.handleDisconnection(ws);
        });

        ws.on('error', (error) => {
            console.error('WebSocket error:', error);
            this.handleDisconnection(ws);
        });

        // Отправляем историю сообщений новому клиенту
        this.sendMessageHistory(ws);
    }

    handleMessage(ws, message) {
        try {
            switch (message.type) {
                case 'user_join':
                    this.handleUserJoin(ws, message.user);
                    break;
                    
                case 'message':
                    this.handleChatMessage(ws, message.message);
                    break;
                    
                case 'typing_start':
                    this.handleTypingStart(ws, message.user);
                    break;
                    
                case 'typing_stop':
                    this.handleTypingStop(ws, message.userId);
                    break;
                    
                case 'message_reaction':
                    this.handleMessageReaction(ws, message.messageId, message.reaction, message.action);
                    break;
                    
                default:
                    console.warn('Unknown message type:', message.type);
                    this.sendError(ws, 'Unknown message type');
            }
        } catch (error) {
            console.error('Error handling message:', error);
            this.sendError(ws, 'Internal server error');
        }
    }

    handleUserJoin(ws, userData) {
        const client = this.clients.get(ws.clientId);
        if (!client) return;

        // Проверяем, не занято ли имя пользователя
        const userNameExists = Array.from(this.clients.values()).some(
            c => c.user && c.user.name === userData.name && c.ws.clientId !== ws.clientId
        );

        if (userNameExists) {
            this.sendError(ws, 'Username already taken');
            return;
        }

        client.user = {
            id: userData.id || this.generateUserId(),
            name: userData.name,
            position: userData.position || 'User',
            joinTime: Date.now()
        };

        console.log('User joined:', client.user.name);

        // Уведомляем всех о новом пользователе
        this.broadcast({
            type: 'user_join',
            user: client.user
        }, ws);

        // Отправляем обновленный список пользователей
        this.broadcastOnlineUsers();

        // Отправляем подтверждение пользователю
        this.send(ws, {
            type: 'user_joined',
            user: client.user,
            onlineUsers: this.getOnlineUsers()
        });
    }

    handleChatMessage(ws, messageData) {
        const client = this.clients.get(ws.clientId);
        if (!client || !client.user) {
            this.sendError(ws, 'You must join first');
            return;
        }

        // Валидация сообщения
        if (!this.validateMessage(messageData)) {
            this.sendError(ws, 'Invalid message');
            return;
        }

        const message = {
            id: messageData.id || this.generateMessageId(),
            user: client.user,
            content: messageData.content,
            timestamp: messageData.timestamp || Date.now(),
            replyTo: messageData.replyTo || null,
            reactions: messageData.reactions || {}
        };

        // Сохраняем сообщение
        this.messages.push(message);
        if (this.messages.length > 1000) {
            this.messages = this.messages.slice(-500); // Сохраняем только последние 500 сообщений
        }

        // Рассылаем всем клиентам
        this.broadcast({
            type: 'message',
            message: message
        });

        // Сохраняем в файл
        this.saveMessages();

        console.log('Message from', client.user.name, ':', 
                   message.content.type === 'text' ? 
                   message.content.text.substring(0, 50) + (message.content.text.length > 50 ? '...' : '') : 
                   '📷 Image');
    }

    handleTypingStart(ws, userData) {
        const client = this.clients.get(ws.clientId);
        if (!client || !client.user) return;

        this.typingUsers.add(client.user.id);
        
        this.broadcast({
            type: 'typing_start',
            user: client.user
        }, ws);
    }

    handleTypingStop(ws, userId) {
        this.typingUsers.delete(userId);
        
        this.broadcast({
            type: 'typing_stop',
            userId: userId
        }, ws);
    }

    handleMessageReaction(ws, messageId, reaction, action) {
        const client = this.clients.get(ws.clientId);
        if (!client || !client.user) return;

        const message = this.messages.find(m => m.id === messageId);
        if (!message) {
            this.sendError(ws, 'Message not found');
            return;
        }

        if (!message.reactions) {
            message.reactions = {};
        }

        if (!message.reactions[reaction]) {
            message.reactions[reaction] = [];
        }

        const userId = client.user.id;
        const currentReaction = message.reactions[reaction];

        if (action === 'toggle') {
            const index = currentReaction.indexOf(userId);
            if (index > -1) {
                currentReaction.splice(index, 1);
                if (currentReaction.length === 0) {
                    delete message.reactions[reaction];
                }
                action = 'remove';
            } else {
                currentReaction.push(userId);
                action = 'add';
            }
        } else if (action === 'add') {
            if (!currentReaction.includes(userId)) {
                currentReaction.push(userId);
            }
        } else if (action === 'remove') {
            const index = currentReaction.indexOf(userId);
            if (index > -1) {
                currentReaction.splice(index, 1);
                if (currentReaction.length === 0) {
                    delete message.reactions[reaction];
                }
            }
        }

        // Рассылаем обновление реакции
        this.broadcast({
            type: 'message_reaction',
            messageId: messageId,
            reaction: reaction,
            userId: userId,
            action: action
        });

        // Сохраняем сообщения
        this.saveMessages();
    }

    handleDisconnection(ws) {
        const client = this.clients.get(ws.clientId);
        if (!client) return;

        if (client.user) {
            console.log('User left:', client.user.name);
            
            // Удаляем из typing users
            this.typingUsers.delete(client.user.id);
            
            // Уведомляем о выходе пользователя
            this.broadcast({
                type: 'user_leave',
                userId: client.user.id
            });
        }

        this.clients.delete(ws.clientId);
        
        // Обновляем список онлайн пользователей
        this.broadcastOnlineUsers();
    }

    cleanupTypingUsers() {
        const now = Date.now();
        // Здесь можно добавить логику для автоматического удаления старых typing users
        // если нужно по таймауту
    }

    sendMessageHistory(ws) {
        // Отправляем последние 50 сообщений
        const recentMessages = this.messages.slice(-50);
        
        recentMessages.forEach(message => {
            this.send(ws, {
                type: 'message',
                message: message
            });
        });
    }

    broadcastOnlineUsers() {
        const onlineUsers = this.getOnlineUsers();
        
        this.broadcast({
            type: 'online_users',
            users: onlineUsers
        });
    }

    getOnlineUsers() {
        return Array.from(this.clients.values())
            .filter(client => client.user !== null)
            .map(client => client.user);
    }

    validateMessage(message) {
        if (!message.content) return false;
        
        if (message.content.type === 'text') {
            return typeof message.content.text === 'string' && 
                   message.content.text.trim().length > 0 &&
                   message.content.text.length <= 2000;
        } else if (message.content.type === 'image') {
            return typeof message.content.url === 'string' &&
                   message.content.url.startsWith('data:image/') &&
                   message.content.url.length < 10 * 1024 * 1024; // 10MB max
        }
        
        return false;
    }

    broadcast(message, excludeWs = null) {
        const data = JSON.stringify(message);
        
        this.clients.forEach((client, clientId) => {
            if (client.ws !== excludeWs && client.ws.readyState === WebSocket.OPEN) {
                client.ws.send(data);
            }
        });
    }

    send(ws, message) {
        if (ws.readyState === WebSocket.OPEN) {
            ws.send(JSON.stringify(message));
        }
    }

    sendError(ws, errorMessage) {
        this.send(ws, {
            type: 'error',
            message: errorMessage
        });
    }

    // HTTP handlers
    handleGetMessages(req, res) {
        const since = parseInt(req.query.since) || 0;
        const limit = Math.min(parseInt(req.query.limit) || 50, 100);
        
        const filteredMessages = this.messages
            .filter(m => m.timestamp > since)
            .slice(-limit);
        
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({
            messages: filteredMessages,
            hasMore: this.messages.length > limit
        }));
    }

    handlePostMessage(req, res) {
        let body = '';
        
        req.on('data', chunk => {
            body += chunk.toString();
        });
        
        req.on('end', () => {
            try {
                const message = JSON.parse(body);
                
                if (!this.validateMessage(message)) {
                    res.writeHead(400);
                    res.end(JSON.stringify({ error: 'Invalid message' }));
                    return;
                }
                
                const fullMessage = {
                    id: this.generateMessageId(),
                    user: message.user || { id: 'anonymous', name: 'Anonymous' },
                    content: message.content,
                    timestamp: Date.now(),
                    reactions: {}
                };
                
                this.messages.push(fullMessage);
                this.saveMessages();
                
                // Рассылаем через WebSocket
                this.broadcast({
                    type: 'message',
                    message: fullMessage
                });
                
                res.writeHead(201, { 'Content-Type': 'application/json' });
                res.end(JSON.stringify(fullMessage));
                
            } catch (error) {
                res.writeHead(400);
                res.end(JSON.stringify({ error: 'Invalid JSON' }));
            }
        });
    }

    handleGetUsers(req, res) {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify(this.getOnlineUsers()));
    }

    handleHealthCheck(req, res) {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({
            status: 'ok',
            clients: this.clients.size,
            messages: this.messages.length,
            uptime: process.uptime()
        }));
    }

    generateClientId() {
        return Math.random().toString(36).substr(2, 9);
    }

    generateUserId() {
        return 'user-' + Math.random().toString(36).substr(2, 9);
    }

    generateMessageId() {
        return Date.now().toString(36) + Math.random().toString(36).substr(2, 5);
    }

    loadMessages() {
        try {
            const data = fs.readFileSync('./messages.json', 'utf8');
            this.messages = JSON.parse(data);
            console.log('Loaded', this.messages.length, 'messages from storage');
        } catch (error) {
            if (error.code === 'ENOENT') {
                console.log('No message storage found, starting fresh');
            } else {
                console.error('Error loading messages:', error);
            }
            this.messages = [];
        }
    }

    saveMessages() {
        try {
            fs.writeFileSync('./messages.json', JSON.stringify(this.messages, null, 2));
        } catch (error) {
            console.error('Error saving messages:', error);
        }
    }

    start() {
        this.server.listen(this.port, () => {
            console.log(`Chat server running on port ${this.port}`);
            console.log(`WebSocket server ready for connections`);
            console.log(`HTTP API available at http://localhost:${this.port}/api`);
        });
    }

    stop() {
        this.wss.close();
        this.server.close();
        console.log('Chat server stopped');
    }
}

// Запуск сервера
if (require.main === module) {
    const port = process.env.PORT || 3000;
    const server = new ChatServer(port);
    server.start();

    // Graceful shutdown
    process.on('SIGINT', () => {
        console.log('\nShutting down server...');
        server.stop();
        process.exit(0);
    });

    process.on('SIGTERM', () => {
        console.log('\nShutting down server...');
        server.stop();
        process.exit(0);
    });
}

module.exports = ChatServer;