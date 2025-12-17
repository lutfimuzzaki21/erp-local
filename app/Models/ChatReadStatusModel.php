<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatReadStatusModel extends Model
{
    protected $table = 'chat_read_status';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_id', 'user_id', 'last_read_message_id', 'last_read_at'];
    protected $useTimestamps = false;

    /**
     * Mark messages as read
     */
    public function markAsRead($roomId, $userId)
    {
        // Get last message ID in room
        $lastMessage = $this->db->table('chat_messages')
            ->where('room_id', $roomId)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!$lastMessage) {
            return;
        }

        // Upsert last_read_message_id
        $existing = $this->where('room_id', $roomId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            $this->update($existing['id'], [
                'last_read_message_id' => $lastMessage['id'],
                'last_read_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            $this->insert([
                'room_id' => $roomId,
                'user_id' => $userId,
                'last_read_message_id' => $lastMessage['id'],
                'last_read_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Get last read message ID for user in room
     */
    public function getLastReadMessageId($roomId, $userId)
    {
        $status = $this->where('room_id', $roomId)
            ->where('user_id', $userId)
            ->first();

        return $status['last_read_message_id'] ?? 0;
    }
}
