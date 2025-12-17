<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatParticipantModel extends Model
{
    protected $table = 'chat_participants';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_id', 'user_id', 'last_read_at', 'joined_at'];
    protected $useTimestamps = false;

    /**
     * Mark room as read for user
     */
    public function markAsRead($roomId, $userId)
    {
        $existing = $this->where('room_id', $roomId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return $this->update($existing['id'], ['last_read_at' => date('Y-m-d H:i:s')]);
        } else {
            return $this->insert([
                'room_id' => $roomId,
                'user_id' => $userId,
                'last_read_at' => date('Y-m-d H:i:s'),
                'joined_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Add user to room
     */
    public function addUserToRoom($roomId, $userId)
    {
        $existing = $this->where('room_id', $roomId)
            ->where('user_id', $userId)
            ->first();

        if (!$existing) {
            return $this->insert([
                'room_id' => $roomId,
                'user_id' => $userId,
                'joined_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return true;
    }

    /**
     * Get participants for a room with user info
     */
    public function getParticipantsWithUser($roomId)
    {
        return $this->select('chat_participants.*, users.username, users.role_id')
            ->join('users', 'users.id = chat_participants.user_id')
            ->where('chat_participants.room_id', $roomId)
            ->findAll();
    }
}
