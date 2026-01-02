<div class="container-fluid mt-4">
    <h2><i class="fas fa-comments"></i> Quản Lý Chat Hỗ Trợ</h2>
    
    <div class="row mt-4">
        <!-- Conversation List -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Danh Sách Cuộc Trò Chuyện</h5>
                </div>
                <div class="card-body p-0" style="max-height: 600px; overflow-y: auto;">
                    <?php
                    $conversations = get_active_conversations();
                    if (!empty($conversations)):
                        foreach ($conversations as $conv):
                    ?>
                    <div class="conversation-item p-3 border-bottom <?= isset($_GET['conv_id']) && $_GET['conv_id'] == $conv['id_conversation'] ? 'bg-light' : '' ?>" 
                         onclick="window.location.href='?action=chat_management&conv_id=<?= $conv['id_conversation'] ?>'">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">
                                    <i class="fas fa-user"></i> <?= htmlspecialchars($conv['user_name']) ?>
                                    <?php if ($conv['unread_count'] > 0): ?>
                                        <span class="badge badge-danger"><?= $conv['unread_count'] ?></span>
                                    <?php endif; ?>
                                </h6>
                                <small class="text-muted"><?= $conv['user_email'] ?></small>
                                <p class="mb-0 text-truncate" style="max-width: 250px;">
                                    <small><?= htmlspecialchars($conv['last_message']) ?></small>
                                </p>
                            </div>
                        </div>
                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($conv['updated_at'])) ?></small>
                    </div>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Chưa có cuộc trò chuyện nào</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Chat Messages -->
        <div class="col-md-8">
            <?php if (isset($_GET['conv_id'])): 
                $conv_id = intval($_GET['conv_id']);
                $messages = get_chat_messages($conv_id);
                mark_messages_read($conv_id, 'admin');
                
                // Get conversation info
                $conv_info = null;
                foreach ($conversations as $c) {
                    if ($c['id_conversation'] == $conv_id) {
                        $conv_info = $c;
                        break;
                    }
                }
            ?>
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($conv_info['user_name']) ?>
                        </h5>
                        <small><?= $conv_info['user_email'] ?></small>
                    </div>
                    <button class="btn btn-sm btn-light" onclick="closeConversation(<?= $conv_id ?>)">
                        <i class="fas fa-times"></i> Đóng
                    </button>
                </div>
                
                <div class="card-body" style="height: 450px; overflow-y: auto;" id="chat-messages-admin">
                    <?php if (!empty($messages)): 
                        foreach ($messages as $msg):
                    ?>
                    <div class="message-item mb-3 <?= $msg['sender_type'] == 'customer' ? 'text-left' : 'text-right' ?>">
                        <div class="d-inline-block" style="max-width: 70%;">
                            <div class="p-3 rounded <?= $msg['sender_type'] == 'customer' ? 'bg-light' : 'bg-primary text-white' ?>">
                                <?= nl2br(htmlspecialchars($msg['message'])) ?>
                            </div>
                            <small class="text-muted d-block mt-1">
                                <?= date('H:i d/m/Y', strtotime($msg['created_at'])) ?>
                            </small>
                        </div>
                    </div>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <div class="text-center text-muted mt-5">
                        <i class="fas fa-comments fa-3x mb-3"></i>
                        <p>Chưa có tin nhắn</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-footer">
                    <form method="POST" action="?action=send_admin_reply" id="reply-form">
                        <input type="hidden" name="conversation_id" value="<?= $conv_id ?>">
                        <div class="input-group">
                            <textarea class="form-control" 
                                      name="message" 
                                      id="admin-message-input"
                                      placeholder="Nhập tin nhắn trả lời..." 
                                      rows="2" 
                                      required></textarea>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Gửi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-hand-pointer fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Chọn một cuộc trò chuyện để xem chi tiết</h5>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.conversation-item {
    cursor: pointer;
    transition: background-color 0.2s;
}

.conversation-item:hover {
    background-color: #f8f9fa !important;
}

#chat-messages-admin {
    background: #f5f5f5;
}

.message-item {
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
// Auto scroll to bottom
const chatContainer = document.getElementById('chat-messages-admin');
function scrollToBottom() {
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
}
scrollToBottom();

// AJAX Polling
<?php if (isset($_GET['conv_id'])): ?>
const convId = <?= intval($_GET['conv_id']) ?>;
// Initialize lastMessageId based on current messages
let lastMessageId = 0;
// We need to find the last message ID from the PHP rendered list
const messageItems = document.querySelectorAll('.message-item');
// In a real app we'd attach data-id to the element, but here we can't easily without editing the loop
// So we rely on the backend to just give us everything > 0 initially or handle duplicates
// To make it robust without changing the PHP loop significantly right now:
<?php 
    $last_id = 0;
    if(!empty($messages)) {
        $last_msg = end($messages);
        $last_id = $last_msg['id_message'];
    }
    echo "lastMessageId = $last_id;";
?>

// Poll every 3 seconds
setInterval(() => {
    fetch(`<?= CONTROLLERS_ADMIN ?>/post.php?action=get_messages_ajax&conv_id=${convId}&last_id=${lastMessageId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.messages.length > 0) {
            data.messages.forEach(msg => {
                appendMessage(msg);
                lastMessageId = Math.max(lastMessageId, msg.id_message);
            });
            scrollToBottom();
        }
    })
    .catch(err => console.error('Polling error:', err));
}, 3000);

function appendMessage(msg) {
    const isCustomer = msg.sender_type === 'customer';
    const alignClass = isCustomer ? 'text-left' : 'text-right';
    const bgClass = isCustomer ? 'bg-light' : 'bg-primary text-white';
    
    // Format date
    const date = new Date(msg.created_at);
    const timeStr = date.getHours().toString().padStart(2, '0') + ':' + date.getMinutes().toString().padStart(2, '0') + ' ' + 
                   date.getDate().toString().padStart(2, '0') + '/' + (date.getMonth()+1).toString().padStart(2, '0') + '/' + date.getFullYear();

    const html = `
    <div class="message-item mb-3 ${alignClass}">
        <div class="d-inline-block" style="max-width: 70%;">
            <div class="p-3 rounded ${bgClass}">
                ${escapeHtml(msg.message).replace(/\n/g, '<br>')}
            </div>
            <small class="text-muted d-block mt-1">
                ${timeStr}
            </small>
        </div>
    </div>
    `;
    
    const div = document.createElement('div');
    div.innerHTML = html.trim();
    chatContainer.appendChild(div.firstChild);
}

function escapeHtml(text) {
  const map = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  };
  return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

<?php endif; ?>

// Handle form submission
document.getElementById('reply-form')?.addEventListener('submit', function(e) {
    const input = document.getElementById('admin-message-input');
    if (!input.value.trim()) {
        e.preventDefault();
        alert('Vui lòng nhập tin nhắn');
    }
});

function closeConversation(convId) {
    if (confirm('Bạn có chắc muốn đóng cuộc trò chuyện này?')) {
        window.location.href = '?action=close_conversation&conv_id=' + convId;
    }
}
</script>
