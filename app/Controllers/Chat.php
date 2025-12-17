<?php

namespace App\Controllers;

use App\Models\ChatRoomModel;
use App\Models\ChatMessageModel;
use App\Models\ChatParticipantModel;
use App\Models\ChatReadStatusModel;
use App\Models\UserModel;

class Chat extends BaseController
{
    protected $chatRoom;
    protected $chatMessage;
    protected $chatParticipant;
    protected $chatReadStatus;
    protected $userModel;

    public function __construct()
    {
        $this->chatRoom = new ChatRoomModel();
        $this->chatMessage = new ChatMessageModel();
        $this->chatParticipant = new ChatParticipantModel();
        $this->chatReadStatus = new ChatReadStatusModel();
        $this->userModel = new UserModel();
    }

    /**
     * Main chat page
     */
    public function index()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return redirect()->to('/auth/login');
        }

        $rooms = $this->chatRoom->getRoomsForUser($userId);
        $users = $this->userModel->findAll(); // For direct message list

        return view('chat/index', [
            'title' => 'Chat Casandra',
            'rooms' => $rooms,
            'users' => $users,
        ]);
    }

    /**
     * Get single room info (AJAX)
     */
    public function getRoom($roomId)
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $room = $this->chatRoom->find($roomId);
        if (!$room) {
            return $this->response->setJSON(['success' => false, 'message' => 'Room not found']);
        }

        return $this->response->setJSON(['success' => true, 'room' => $room]);
    }

    /**
     * Get rooms list (AJAX)
     */
    public function getRooms()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $rooms = $this->chatRoom->getRoomsForUser($userId);
        return $this->response->setJSON(['success' => true, 'rooms' => $rooms]);
    }

    /**
     * Get messages for a room (AJAX)
     */
    public function getMessages($roomId)
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $room = $this->chatRoom->find($roomId);
        if (!$room) {
            return $this->response->setJSON(['success' => false, 'message' => 'Room not found']);
        }

        $afterId = (int)($this->request->getGet('after') ?? 0);

        $messages = $this->chatMessage->getMessagesWithUser($roomId, 100, 0, $afterId);

        return $this->response->setJSON([
            'success' => true,
            'messages' => $messages,
            'room' => $room,
        ]);
    }

    /**
     * Send message (AJAX)
     */
    public function sendMessage()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $json = $this->request->getJSON(true);
        $roomId = $json['room_id'] ?? null;
        $message = trim($json['message'] ?? '');

        if (!$roomId || !$message) {
            return $this->response->setJSON(['success' => false, 'message' => 'Room ID and message required']);
        }

        $room = $this->chatRoom->find($roomId);
        if (!$room) {
            return $this->response->setJSON(['success' => false, 'message' => 'Room not found']);
        }

        // Check if pengumuman channel (only owner can post)
        if ($room['type'] === 'channel' && strtolower($room['name']) === 'pengumuman') {
            $userRole = strtolower(session('user')['role'] ?? '');
            if ($userRole !== 'owner') {
                return $this->response->setJSON(['success' => false, 'message' => 'Hanya Owner yang bisa posting di channel pengumuman']);
            }
        }

        // Insert message
        $messageId = $this->chatMessage->insert([
            'room_id' => $roomId,
            'user_id' => $userId,
            'message' => $message,
        ]);

        if ($messageId) {
            // Mark as read for sender
            $this->chatReadStatus->markAsRead($roomId, $userId);

            $newMessage = $this->chatMessage->select('chat_messages.*, users.username')
                ->join('users', 'users.id = chat_messages.user_id', 'left')
                ->find($messageId);

            return $this->response->setJSON(['success' => true, 'message' => $newMessage]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to send message']);
    }

    /**
     * Get unread count for badge (AJAX)
     */
    public function getUnreadCount()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'count' => 0]);
        }

        // Count unread messages across all rooms
        $rooms = $this->chatRoom->getRoomsForUser($userId);
        $totalUnread = 0;

        foreach ($rooms['channels'] as $room) {
            $lastRead = $this->chatReadStatus->getLastReadMessageId($room['id'], $userId);
            $unreadCount = $this->chatMessage
                ->where('room_id', $room['id'])
                ->where('user_id !=', $userId)
                ->where('id >', $lastRead)
                ->countAllResults();
            $totalUnread += $unreadCount;
        }

        foreach ($rooms['directs'] as $room) {
            $lastRead = $this->chatReadStatus->getLastReadMessageId($room['id'], $userId);
            $unreadCount = $this->chatMessage
                ->where('room_id', $room['id'])
                ->where('user_id !=', $userId)
                ->where('id >', $lastRead)
                ->countAllResults();
            $totalUnread += $unreadCount;
        }

        return $this->response->setJSON(['success' => true, 'count' => $totalUnread]);
    }

    /**
     * Create direct message room (AJAX)
     */
    public function createDirectMessage()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $json = $this->request->getJSON(true);
        $targetUserId = $json['other_user_id'] ?? $json['user_id'] ?? null;

        if (!$targetUserId) {
            return $this->response->setJSON(['success' => false, 'message' => 'User ID required']);
        }

        $room = $this->chatRoom->getOrCreateDirectRoom($userId, $targetUserId);

        if ($room) {
            return $this->response->setJSON(['success' => true, 'room_id' => $room['id']]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to create direct message']);
    }

    /**
     * Mark room as read
     */
    public function markAsRead()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false]);
        }

        $json = $this->request->getJSON(true);
        $roomId = $json['room_id'] ?? null;

        if ($roomId) {
            $this->chatReadStatus->markAsRead($roomId, $userId);
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    /**
     * Clear all messages in a room (admin/owner for channels, any user for direct)
     */
    public function clearRoom()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $json = $this->request->getJSON(true);
        $roomId = $json['room_id'] ?? null;

        if (!$roomId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Room ID required']);
        }

        $room = $this->chatRoom->find($roomId);
        if (!$room) {
            return $this->response->setJSON(['success' => false, 'message' => 'Room not found']);
        }

        // Check permission
        $userRole = strtolower(session('user')['role'] ?? '');
        if ($room['type'] === 'channel') {
            // Only admin/owner can clear channel messages
            if (!in_array($userRole, ['admin', 'owner'])) {
                return $this->response->setJSON(['success' => false, 'message' => 'Hanya Admin/Owner yang bisa menghapus pesan channel']);
            }
        } elseif ($room['type'] === 'direct') {
            // Check if user is participant
            $isParticipant = $this->chatParticipant
                ->where('room_id', $roomId)
                ->where('user_id', $userId)
                ->first();
            
            if (!$isParticipant) {
                return $this->response->setJSON(['success' => false, 'message' => 'Anda bukan peserta chat ini']);
            }
        }

        // Soft delete all messages by setting is_deleted = 1
        $db = \Config\Database::connect();
        $builder = $db->table('chat_messages');
        
        $affected = $builder
            ->where('room_id', $roomId)
            ->where('is_deleted', 0)
            ->update(['is_deleted' => 1]);

        // Even if no rows affected (already deleted), consider it success
        return $this->response->setJSON([
            'success' => true, 
            'message' => $affected > 0 ? 'Semua pesan berhasil dihapus' : 'Tidak ada pesan untuk dihapus'
        ]);
    }

    /**
     * Delete a single message (only own messages in direct chats)
     */
    public function deleteMessage()
    {
        $userId = session('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $json = $this->request->getJSON(true);
        $messageId = $json['message_id'] ?? null;

        if (!$messageId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Message ID required']);
        }

        $message = $this->chatMessage->find($messageId);
        if (!$message) {
            return $this->response->setJSON(['success' => false, 'message' => 'Message not found']);
        }

        // Check if user owns the message
        if ($message['user_id'] != $userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa menghapus pesan sendiri']);
        }

        // Check if already deleted
        if ($message['is_deleted'] == 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesan sudah dihapus']);
        }

        // Soft delete
        $result = $this->chatMessage->update($messageId, ['is_deleted' => 1]);

        if ($result === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus pesan']);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Pesan berhasil dihapus']);
    }
}
