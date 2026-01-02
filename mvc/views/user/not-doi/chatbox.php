<!-- Floating Chatbox Widget - DEBUG VERSION -->
<div id="chat-widget">
    <!-- Chat Button -->
    <div id="chat-button" onclick="toggleChat()">
        <i class="fas fa-comments"></i>
        <span id="chat-badge" class="chat-badge" style="display: none;">0</span>
    </div>
    
    <!-- Chat Window -->
    <div id="chat-window" style="display: none;">
        <div class="chat-header">
            <div class="chat-header-content">
                <i class="fas fa-headset"></i>
                <span>Hỗ trợ trực tuyến</span>
            </div>
            <div class="chat-header-actions">
                <button onclick="minimizeChat()" class="chat-btn-minimize">
                    <i class="fas fa-minus"></i>
                </button>
                <button onclick="closeChat()" class="chat-btn-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <div id="chat-messages" class="chat-messages">
            <div class="chat-welcome">
                <i class="fas fa-robot fa-3x text-primary mb-2"></i>
                <p><strong>Xin chào!</strong></p>
                <p>Chúng tôi có thể giúp gì cho bạn?</p>
            </div>
        </div>
        
        <div class="chat-input-container">
            <input type="text" 
                   id="chat-input" 
                   placeholder="Nhập tin nhắn..." 
                   onkeypress="handleChatKeyPress(event)">
            <button onclick="sendMessage()" class="chat-send-btn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<style>
/* Chat Widget Styles */
#chat-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    font-family: Arial, sans-serif;
}

#chat-button {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    position: relative;
}

#chat-button:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

#chat-button i {
    font-size: 28px;
}

.chat-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4444;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

#chat-window {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 380px;
    height: 500px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chat-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 12px 12px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-header-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.chat-header-content i {
    font-size: 20px;
}

.chat-header-actions {
    display: flex;
    gap: 5px;
}

.chat-btn-minimize,
.chat-btn-close {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    transition: background 0.2s;
}

.chat-btn-minimize:hover,
.chat-btn-close:hover {
    background: rgba(255,255,255,0.3);
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    background: #f5f5f5;
}

.chat-welcome {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.chat-message {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

.chat-message.customer {
    align-items: flex-end;
}

.chat-message.admin {
    align-items: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 18px;
    word-wrap: break-word;
}

.chat-message.customer .message-bubble {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom-right-radius: 4px;
}

.chat-message.admin .message-bubble {
    background: white;
    color: #333;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.message-time {
    font-size: 11px;
    color: #999;
    margin-top: 5px;
}

.chat-input-container {
    display: flex;
    padding: 15px;
    background: white;
    border-top: 1px solid #e0e0e0;
    border-radius: 0 0 12px 12px;
}

#chat-input {
    flex: 1;
    border: 1px solid #e0e0e0;
    border-radius: 25px;
    padding: 10px 15px;
    outline: none;
    font-size: 14px;
}

#chat-input:focus {
    border-color: #667eea;
}

.chat-send-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-left: 10px;
    cursor: pointer;
    transition: transform 0.2s;
}

.chat-send-btn:hover {
    transform: scale(1.1);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    #chat-window {
        width: calc(100% - 40px);
        height: calc(100% - 120px);
        bottom: 90px;
        right: 20px;
        left: 20px;
    }
}
</style>

<script>
const STORAGE_KEY_CONV_ID = 'chat_conversation_id';
let chatOpen = false;
let conversationId = localStorage.getItem(STORAGE_KEY_CONV_ID);
let lastMessageId = 0;
let pollInterval = null;
let isConnecting = false;

// Get base path dynamically
const basePath = window.location.pathname.includes('/controllers/') 
    ? '../controllers/user/' 
    : './controllers/user/';

console.log('Chat widget loaded. Base path:', basePath);

// Auto-open if chat was previously open or if we have a conversation
if (conversationId) {
    console.log('Found existing conversation ID:', conversationId);
    // Optionally restore chat window state if you save that too
    // For now, let's just ensure we have the ID ready. 
    // If we want to auto-load messages even when closed:
    loadMessages();
}

function toggleChat() {
    console.log('Toggle chat clicked');
    if (chatOpen) {
        closeChat();
    } else {
        openChat();
    }
}

function openChat() {
    console.log('Opening chat...');
    document.getElementById('chat-window').style.display = 'flex';
    document.getElementById('chat-button').style.display = 'none';
    chatOpen = true;
    
    // Start conversation if not exists
    if (!conversationId) {
        startConversation();
    } else {
        // If we have an ID, ensure we load latest messages immediately
        loadMessages();
        updateInputState(true);
    }
    
    // Start polling for new messages
    startPolling();
    
    // Focus input
    document.getElementById('chat-input').focus();
}

function updateInputState(enabled, placeholder = 'Nhập tin nhắn...') {
    const input = document.getElementById('chat-input');
    const btn = document.querySelector('.chat-send-btn');
    if (enabled) {
        input.disabled = false;
        btn.disabled = false;
        btn.style.opacity = '1';
        input.placeholder = placeholder;
    } else {
        input.disabled = true;
        btn.disabled = true;
        btn.style.opacity = '0.5';
        input.placeholder = placeholder;
    }
}

function closeChat() {
    console.log('Closing chat...');
    document.getElementById('chat-window').style.display = 'none';
    document.getElementById('chat-button').style.display = 'flex';
    chatOpen = false;
    
    // Stop polling
    stopPolling();
}

function minimizeChat() {
    closeChat();
}

function startConversation() {
    console.log('Starting conversation...');
    if (isConnecting) return; // Prevent multiple calls
    
    isConnecting = true;
    updateInputState(false, 'Đang kết nối...');
    
    const url = basePath + 'chat_ajax.php?action=start_conversation';
    console.log('Fetch URL:', url);
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'name=Khách&email='
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Start conversation response:', data);
        if (data.success) {
            conversationId = data.conversation_id;
            localStorage.setItem(STORAGE_KEY_CONV_ID, conversationId);
            console.log('Conversation ID:', conversationId);
            loadMessages();
            updateInputState(true);
        } else {
            console.error('Failed to start conversation:', data);
            updateInputState(false, 'Lỗi kết nối');
            alert('Lỗi: ' + (data.message || 'Không thể kết nối chat'));
        }
    })
    .catch(error => {
        console.error('Error starting conversation:', error);
        updateInputState(false, 'Lỗi kết nối');
        alert('Lỗi kết nối: ' + error.message);
    })
    .finally(() => {
        isConnecting = false;
    });
}

function sendMessage() {
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    
    console.log('Sending message:', message);
    
    if (!message) {
        console.log('Empty message, not sending');
        return;
    }
    
    if (!conversationId) {
        if (isConnecting) {
             console.log('Still connecting, waiting...');
             return;
        }
        console.error('No conversation ID');
        // Try connecting again if failed previously
        startConversation();
        return;
    }
    
    // Add message to UI immediately
    addMessageToUI('customer', message);
    input.value = '';
    
    // Send to server
    const url = basePath + 'chat_ajax.php?action=send_message';
    console.log('Send message URL:', url);
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `conversation_id=${conversationId}&message=${encodeURIComponent(message)}`
    })
    .then(response => response.json())
    .then(data => {
        console.log('Send message response:', data);
        if (!data.success) {
            console.error('Failed to send message:', data);
            alert('Không thể gửi tin nhắn: ' + (data.message || 'Lỗi không xác định'));
        }
    })
    .catch(error => {
        console.error('Error sending message:', error);
        alert('Lỗi gửi tin nhắn: ' + error.message);
    });
}

function loadMessages() {
    if (!conversationId) return;
    
    const url = basePath + `chat_ajax.php?action=get_messages&conversation_id=${conversationId}&last_message_id=${lastMessageId}`;
    
    fetch(url)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.messages.length > 0) {
            console.log('Loaded messages:', data.messages.length);
            data.messages.forEach(msg => {
                addMessageToUI(msg.sender_type, msg.message, msg.created_at);
                lastMessageId = msg.id_message;
            });
            
            // Update badge
            updateUnreadBadge();
        }
    })
    .catch(error => {
        console.error('Error loading messages:', error);
    });
}

function addMessageToUI(senderType, message, time = null) {
    const messagesContainer = document.getElementById('chat-messages');
    
    // Remove welcome message if exists
    const welcome = messagesContainer.querySelector('.chat-welcome');
    if (welcome) {
        welcome.remove();
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${senderType}`;
    
    const bubble = document.createElement('div');
    bubble.className = 'message-bubble';
    bubble.textContent = message;
    
    messageDiv.appendChild(bubble);
    
    if (time) {
        const timeSpan = document.createElement('div');
        timeSpan.className = 'message-time';
        timeSpan.textContent = formatTime(time);
        messageDiv.appendChild(timeSpan);
    }
    
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
}

function handleChatKeyPress(event) {
    if (event.key === 'Enter') {
        sendMessage();
    }
}

function startPolling() {
    console.log('Starting polling...');
    // Poll every 3 seconds
    pollInterval = setInterval(() => {
        if (chatOpen && conversationId) {
            loadMessages();
        }
    }, 3000);
}

function stopPolling() {
    console.log('Stopping polling...');
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
}

function updateUnreadBadge() {
    const url = basePath + 'chat_ajax.php?action=get_unread_count';
    
    fetch(url)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('chat-badge');
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }
    })
    .catch(error => {
        console.error('Error updating badge:', error);
    });
}

// Check for unread messages every 10 seconds
setInterval(updateUnreadBadge, 10000);

// Initial check
updateUnreadBadge();

console.log('Chat widget initialized');
</script>
