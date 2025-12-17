<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table = 'chat_messages';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_id', 'user_id', 'message', 'attachment_path'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get messages for a room with user info
     */
    public function getMessagesWithUser($roomId, $limit = 50, $offset = 0, $afterId = 0)
    {
        $builder = $this->select('chat_messages.*, users.username')
            ->join('users', 'users.id = chat_messages.user_id', 'left')
            ->where('chat_messages.room_id', $roomId)
            ->where('chat_messages.is_deleted', 0);
        
        if ($afterId > 0) {
            $builder->where('chat_messages.id >', $afterId);
        }
        
        return $builder->orderBy('chat_messages.created_at', 'ASC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get new messages since last check
     */
    public function getNewMessages($roomId, $sinceTimestamp)
    {
        return $this->select('chat_messages.*, users.nama as user_nama, users.username as user_username')
            ->join('users', 'users.id = chat_messages.user_id', 'left')
            ->where('chat_messages.room_id', $roomId)
            ->where('chat_messages.created_at >', $sinceTimestamp)
            ->orderBy('chat_messages.created_at', 'ASC')
            ->findAll();
    }

    /**
     * Get unread message count for user across all rooms
     */
    public function getUnreadCountForUser($userId)
    {
        $result = $this->db->query("
            SELECT COUNT(*) as total
            FROM chat_messages cm
            JOIN chat_participants cp ON cp.room_id = cm.room_id
            WHERE cp.user_id = ?
            AND cm.user_id != ?
            AND cm.created_at > COALESCE(cp.last_read_at, '1970-01-01')
        ", [$userId, $userId])->getRow();

        return $result ? (int)$result->total : 0;
    }
}
