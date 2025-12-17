<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
.chat-container {
  height: calc(100vh - 150px);
  max-height: 800px;
}

.chat-sidebar {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
}

.chat-sidebar-header {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  padding: 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.chat-sidebar-body {
  height: calc(100vh - 250px);
  max-height: 650px;
  overflow-y: auto;
  padding: 10px;
}

.chat-sidebar-body::-webkit-scrollbar {
  width: 6px;
}

.chat-sidebar-body::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1);
}

.chat-sidebar-body::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3);
  border-radius: 3px;
}

.room-category {
  color: rgba(255, 255, 255, 0.7);
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  padding: 15px 10px 5px;
}

.room-item {
  background: rgba(255, 255, 255, 0.05);
  border: none;
  border-radius: 10px;
  padding: 12px 15px;
  margin-bottom: 5px;
  color: white;
  transition: all 0.3s ease;
  cursor: pointer;
}

.room-item:hover {
  background: rgba(255, 255, 255, 0.15);
  transform: translateX(5px);
  color: white;
}

.room-item.active {
  background: rgba(255, 255, 255, 0.25);
  box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
  color: white;
}

.room-item i {
  margin-right: 8px;
  opacity: 0.8;
}

.btn-new-chat {
  background: rgba(255, 255, 255, 0.1);
  border: 2px dashed rgba(255, 255, 255, 0.3);
  border-radius: 10px;
  padding: 12px;
  color: white;
  transition: all 0.3s ease;
}

.btn-new-chat:hover {
  background: rgba(255, 255, 255, 0.2);
  border-color: rgba(255, 255, 255, 0.5);
  color: white;
}

.chat-main {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: column;
  height: calc(100vh - 150px);
  max-height: 800px;
}

.chat-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px 25px;
  border-bottom: none;
}

.chat-header h6 {
  color: white;
  font-size: 18px;
  font-weight: 600;
  margin: 0;
}

.chat-header .room-desc {
  color: rgba(255, 255, 255, 0.8);
  font-size: 13px;
}

.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 25px;
  background: #f8f9fa;
}

.chat-messages::-webkit-scrollbar {
  width: 8px;
}

.chat-messages::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.chat-messages::-webkit-scrollbar-thumb {
  background: #667eea;
  border-radius: 4px;
}

.message-bubble {
  max-width: 70%;
  margin-bottom: 15px;
  animation: fadeInUp 0.3s ease;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.message-bubble.me {
  margin-left: auto;
  text-align: right;
}

.message-bubble.other {
  margin-right: auto;
}

.message-sender {
  font-size: 12px;
  font-weight: 600;
  color: #667eea;
  margin-bottom: 5px;
}

.message-content {
  background: white;
  padding: 12px 16px;
  border-radius: 18px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  display: inline-block;
  word-wrap: break-word;
  max-width: 100%;
}

.message-bubble.me .message-content {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-bottom-right-radius: 4px;
}

.message-bubble.other .message-content {
  background: white;
  border-bottom-left-radius: 4px;
}

.message-time {
  font-size: 11px;
  color: #999;
  margin-top: 4px;
}

.chat-input-area {
  background: white;
  padding: 20px 25px;
  border-top: 1px solid #e9ecef;
}

.chat-input-area .form-control {
  border-radius: 25px;
  border: 2px solid #e9ecef;
  padding: 12px 20px;
  font-size: 14px;
  transition: all 0.3s ease;
}

.chat-input-area .form-control:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
}

.chat-input-area .btn {
  border-radius: 25px;
  padding: 12px 25px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  font-weight: 600;
  transition: all 0.3s ease;
}

.chat-input-area .btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #adb5bd;
}

.empty-state i {
  font-size: 80px;
  opacity: 0.3;
  margin-bottom: 20px;
}

.badge.unread-badge {
  border-radius: 12px;
  padding: 4px 8px;
  font-size: 11px;
  font-weight: 600;
}

.btn-delete-msg {
  position: absolute;
  top: -8px;
  right: -8px;
  background: rgba(220, 53, 69, 0.9);
  border: none;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  padding: 0;
  display: none;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.2s ease;
  z-index: 10;
}

.btn-delete-msg:hover {
  background: #dc3545;
  transform: scale(1.1);
}

.message-bubble.me:hover .btn-delete-msg {
  display: flex;
}

.message-content {
  position: relative;
}

.message-bubble {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
</style>

<div class="container-fluid px-4 py-3">
  <div class="row chat-container">
    <!-- Sidebar Chat Rooms -->
    <div class="col-md-3 mb-3">
      <div class="chat-sidebar">
        <div class="chat-sidebar-header">
          <h5 class="mb-0 text-white"><i class="bi bi-chat-dots-fill"></i> Messages</h5>
        </div>
        <div class="chat-sidebar-body">
          <!-- Channels -->
          <div class="room-category">
            <i class="bi bi-hash"></i> Channels
          </div>
          <?php foreach($rooms['channels'] as $channel): ?>
          <div class="room-item" data-room-id="<?= $channel['id'] ?>" data-room-type="channel">
            <div class="d-flex justify-content-between align-items-center">
              <span><i class="bi bi-hash"></i> <?= esc($channel['name']) ?></span>
              <span class="badge bg-danger unread-badge" data-room-id="<?= $channel['id'] ?>" style="display:none;">0</span>
            </div>
          </div>
          <?php endforeach; ?>

          <!-- Direct Messages -->
          <div class="room-category mt-3">
            <i class="bi bi-person-fill"></i> Direct Messages
          </div>
          <?php if(!empty($rooms['directs'])): ?>
            <?php foreach($rooms['directs'] as $direct): ?>
            <div class="room-item" data-room-id="<?= $direct['id'] ?>" data-room-type="direct">
              <div class="d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-circle"></i> <?= esc($direct['other_username']) ?></span>
                <span class="badge bg-danger unread-badge" data-room-id="<?= $direct['id'] ?>" style="display:none;">0</span>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
          
          <!-- Button New DM -->
          <button type="button" class="btn btn-new-chat w-100 mt-2" data-bs-toggle="modal" data-bs-target="#newChatModal">
            <i class="bi bi-plus-circle"></i> New Direct Message
          </button>
        </div>
      </div>
    </div>

    <!-- Chat Area -->
    <div class="col-md-9">
      <div class="chat-main">
        <div class="chat-header">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 id="roomName"><i class="bi bi-chat-square-text-fill"></i> Select a conversation</h6>
              <div class="room-desc" id="roomDesc"></div>
            </div>
            <div class="dropdown" id="chatActions" style="display:none;">
              <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-three-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item text-danger" href="#" id="btnClearChat"><i class="bi bi-trash"></i> Hapus Semua Pesan</a></li>
              </ul>
            </div>
          </div>
        </div>
        
        <div class="chat-messages" id="chatMessages">
          <div class="empty-state">
            <i class="bi bi-chat-dots"></i>
            <p>Select a channel or direct message to start chatting</p>
          </div>
        </div>

        <div class="chat-input-area" id="chatInputArea" style="display:none;">
          <form id="chatForm">
            <div class="input-group">
              <input type="text" class="form-control" id="messageInput" placeholder="Type a message..." autocomplete="off">
              <button type="submit" class="btn btn-primary ms-2">
                <i class="bi bi-send-fill"></i> Send
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal New Direct Message -->
<div class="modal fade" id="newChatModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> New Direct Message</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-label">Pilih User:</label>
        <select class="form-select" id="selectUser">
          <option value="">-- Pilih User --</option>
          <?php foreach($users as $user): ?>
            <?php if($user['id'] != session('user')['id']): ?>
            <option value="<?= $user['id'] ?>"><?= esc($user['username']) ?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btnStartChat">Mulai Chat</button>
      </div>
    </div>
  </div>
</div>

<style>
.room-item.active {
  background-color: #0d6efd;
  color: white;
  border-color: #0d6efd;
}

.room-item.active .unread-badge {
  background-color: white !important;
  color: #0d6efd !important;
}

.message-bubble {
  max-width: 70%;
  margin-bottom: 15px;
}

.message-bubble.me {
  margin-left: auto;
}

.message-bubble.other {
  margin-right: auto;
}

.message-content {
  padding: 10px 15px;
  border-radius: 15px;
  word-wrap: break-word;
}

.message-bubble.me .message-content {
  background-color: #0d6efd;
  color: white;
}

.message-bubble.other .message-content {
  background-color: #e9ecef;
  color: #212529;
}

.message-time {
  font-size: 0.75rem;
  color: #6c757d;
  margin-top: 2px;
}

.message-sender {
  font-size: 0.8rem;
  font-weight: bold;
  margin-bottom: 3px;
  color: #495057;
}

#chatMessages {
  display: flex;
  flex-direction: column;
}
</style>

<script>
let currentRoomId = null;
let currentRoomType = null;
let pollingInterval = null;
let lastMessageId = 0;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
  setupRoomListeners();
  setupChatForm();
  setupNewChatModal();
  setupClearChat();
  startUnreadCountPolling();
  
  // Auto-load first room if available
  const urlParams = new URLSearchParams(window.location.search);
  const roomIdFromUrl = urlParams.get('room');
  
  if (roomIdFromUrl) {
    // Load room from URL parameter
    const roomItem = document.querySelector(`.room-item[data-room-id="${roomIdFromUrl}"]`);
    if (roomItem) {
      roomItem.click();
    }
  } else {
    // Auto-load first channel by default
    const firstRoom = document.querySelector('.room-item');
    if (firstRoom) {
      firstRoom.click();
    }
  }
});

function setupRoomListeners() {
  document.querySelectorAll('.room-item').forEach(item => {
    item.addEventListener('click', function(e) {
      e.preventDefault();
      const roomId = this.dataset.roomId;
      const roomType = this.dataset.roomType;
      loadRoom(roomId, roomType);
      
      // Set active
      document.querySelectorAll('.room-item').forEach(r => r.classList.remove('active'));
      this.classList.add('active');
    });
  });
}

function loadRoom(roomId, roomType) {
  currentRoomId = roomId;
  currentRoomType = roomType;
  lastMessageId = 0;
  
  // Stop previous polling
  if (pollingInterval) {
    clearInterval(pollingInterval);
  }
  
  // Load room info
  fetch(`/chat/room/${roomId}`)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        document.getElementById('roomName').innerHTML = 
          `<i class="bi bi-${roomType === 'channel' ? 'hash' : 'person-circle'}"></i> ${data.room.name}`;
        document.getElementById('roomDesc').textContent = data.room.description || '';
        document.getElementById('chatInputArea').style.display = 'block';
        
        // Check if read-only (pengumuman channel for non-owner)
        const isOwner = <?= session('user')['role'] === 'owner' ? 'true' : 'false' ?>;
        const isAdmin = <?= session('user')['role'] === 'admin' ? 'true' : 'false' ?>;
        const isPengumumanChannel = data.room.name === 'pengumuman' && roomType === 'channel';
        
        if (isPengumumanChannel && !isOwner) {
          document.getElementById('messageInput').disabled = true;
          document.getElementById('messageInput').placeholder = 'Channel ini hanya untuk pengumuman dari Owner';
        } else {
          document.getElementById('messageInput').disabled = false;
          document.getElementById('messageInput').placeholder = 'Ketik pesan...';
        }
        
        // Show/hide clear chat button
        if ((roomType === 'channel' && (isOwner || isAdmin)) || roomType === 'direct') {
          document.getElementById('chatActions').style.display = 'block';
        } else {
          document.getElementById('chatActions').style.display = 'none';
        }
      }
    });
  
  // Load messages
  loadMessages();
  
  // Start polling for new messages
  pollingInterval = setInterval(loadMessages, 3000); // Poll every 3 seconds
  
  // Mark as read
  markAsRead(roomId);
}

function loadMessages() {
  if (!currentRoomId) return;
  
  fetch(`/chat/messages/${currentRoomId}?after=${lastMessageId}`)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        const chatMessages = document.getElementById('chatMessages');
        
        // Clear if first load
        if (lastMessageId === 0) {
          chatMessages.innerHTML = '';
        }
        
        // Only process if there are new messages
        if (data.messages && data.messages.length > 0) {
          // Append new messages (check for duplicates)
          data.messages.forEach(msg => {
            // Check if message already exists
            if (!document.querySelector(`[data-message-id="${msg.id}"]`)) {
              appendMessage(msg);
            }
          });
          
          // Update lastMessageId to the highest ID
          const maxId = Math.max(...data.messages.map(m => m.id));
          if (maxId > lastMessageId) {
            lastMessageId = maxId;
          }
          
          // Scroll to bottom only if new messages
          chatMessages.scrollTop = chatMessages.scrollHeight;
          
          // Mark as read
          markAsRead(currentRoomId);
        }
      }
    })
    .catch(err => console.error('Failed to load messages:', err));
}

function appendMessage(msg) {
  const chatMessages = document.getElementById('chatMessages');
  const currentUserId = <?= session('user')['id'] ?>;
  const isMe = msg.user_id == currentUserId;
  
  const messageDiv = document.createElement('div');
  messageDiv.className = `message-bubble ${isMe ? 'me' : 'other'}`;
  messageDiv.setAttribute('data-message-id', msg.id);
  
  let html = '<div style="position:relative;">';
  if (!isMe) {
    html += `<div class="message-sender">${msg.username}</div>`;
  }
  
  html += `<div class="message-content">${escapeHtml(msg.message)}`;
  
  // Add delete button for own messages in direct messages
  if (isMe && currentRoomType === 'direct') {
    html += `<button class="btn-delete-msg" onclick="deleteMessage(${msg.id})" title="Hapus pesan">
      <i class="bi bi-x-circle"></i>
    </button>`;
  }
  
  html += `</div>`;
  html += `<div class="message-time text-${isMe ? 'end' : 'start'}">${formatTime(msg.created_at)}</div>`;
  html += '</div>';
  
  messageDiv.innerHTML = html;
  chatMessages.appendChild(messageDiv);
}

let isSending = false;

function setupChatForm() {
  const chatForm = document.getElementById('chatForm');
  const messageInput = document.getElementById('messageInput');
  
  // Remove old listener if exists
  const newForm = chatForm.cloneNode(true);
  chatForm.parentNode.replaceChild(newForm, chatForm);
  
  newForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const message = newForm.querySelector('#messageInput').value.trim();
    
    if (!message || !currentRoomId || isSending) return;
    
    isSending = true;
    
    fetch('/chat/send', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({
        room_id: currentRoomId,
        message: message
      })
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        newForm.querySelector('#messageInput').value = '';
        // Append sent message immediately
        if (data.message) {
          appendMessage(data.message);
          lastMessageId = data.message.id;
          document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
        }
      }
    })
    .catch(err => {
      console.error('Failed to send message:', err);
      Swal.fire({
        icon: 'error',
        title: 'Gagal Mengirim',
        text: 'Gagal mengirim pesan. Silakan coba lagi.',
        timer: 2000
      });
    })
    .finally(() => {
      isSending = false;
    });
  });
}

function setupNewChatModal() {
  document.getElementById('btnStartChat').addEventListener('click', function() {
    const userId = document.getElementById('selectUser').value;
    if (!userId) return;
    
    fetch('/chat/direct', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({other_user_id: userId})
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('newChatModal')).hide();
        location.reload(); // Reload to show new DM in sidebar
      }
    });
  });
}

function markAsRead(roomId) {
  if (!roomId) return;
  
  fetch('/chat/mark-read', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({room_id: roomId})
  });
  
  // Update unread badge
  const badge = document.querySelector(`.unread-badge[data-room-id="${roomId}"]`);
  if (badge) {
    badge.style.display = 'none';
  }
}

function startUnreadCountPolling() {
  updateUnreadCount();
  setInterval(updateUnreadCount, 5000); // Check every 5 seconds
}

function updateUnreadCount() {
  fetch('/chat/unread-count')
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        const totalUnread = data.count || 0;
        const chatBadge = document.getElementById('chatUnreadBadge');
        
        if (totalUnread > 0) {
          chatBadge.textContent = totalUnread;
          chatBadge.style.display = 'inline-block';
        } else {
          chatBadge.style.display = 'none';
        }
      }
    })
    .catch(err => console.error('Failed to update unread count:', err));
}

function setupClearChat() {
  document.getElementById('btnClearChat').addEventListener('click', function(e) {
    e.preventDefault();
    
    if (!currentRoomId) return;
    
    Swal.fire({
      title: 'Hapus Semua Pesan?',
      text: 'Tindakan ini tidak dapat dibatalkan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'Menghapus...',
          text: 'Mohon tunggu',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
        
        fetch('/chat/clear-room', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({room_id: currentRoomId})
        })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            document.getElementById('chatMessages').innerHTML = 
              '<div class="text-center text-muted py-5"><i class="bi bi-check-circle display-4"></i><p class="mt-3">Semua pesan telah dihapus</p></div>';
            lastMessageId = 0;
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: 'Semua pesan telah dihapus',
              timer: 2000,
              showConfirmButton: false
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Gagal!',
              text: data.message || 'Gagal menghapus pesan'
            });
          }
        })
        .catch(err => {
          console.error('Failed to clear chat:', err);
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat menghapus pesan'
          });
        });
      }
    });
  });
}

function deleteMessage(messageId) {
  Swal.fire({
    title: 'Hapus pesan?',
    text: 'Pesan akan dihapus secara permanen',
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Hapus',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      fetch('/chat/delete-message', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({message_id: messageId})
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          // Remove message from UI with animation
          const msgElement = document.querySelector(`[data-message-id="${messageId}"]`);
          if (msgElement) {
            msgElement.style.opacity = '0';
            msgElement.style.transform = 'scale(0.8)';
            setTimeout(() => msgElement.remove(), 300);
          }
          
          Swal.fire({
            icon: 'success',
            title: 'Terhapus!',
            text: 'Pesan berhasil dihapus',
            timer: 1500,
            showConfirmButton: false
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: data.message || 'Gagal menghapus pesan'
          });
        }
      })
      .catch(err => {
        console.error('Failed to delete message:', err);
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'Terjadi kesalahan saat menghapus pesan'
        });
      });
    }
  });
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

function formatTime(timestamp) {
  const date = new Date(timestamp);
  const now = new Date();
  const diff = now - date;
  
  if (diff < 60000) return 'Baru saja';
  if (diff < 3600000) return Math.floor(diff / 60000) + ' menit lalu';
  if (diff < 86400000) return date.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
  return date.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'});
}
</script>

<?= $this->endSection() ?>
