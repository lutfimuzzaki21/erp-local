<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatRoomModel extends Model
{
    protected $table = 'chat_rooms';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'type', 'description', 'created_by', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get rooms for specific user
     */
    public function getRoomsForUser($userId)
    {
        // Get all channels
        $channels = $this->where('type', 'channel')
                         ->where('is_active', 1)
                         ->orderBy('id', 'ASC')
                         ->findAll();

        // Get direct message rooms
        $directs = $this->db->table('chat_rooms cr')
            ->select('cr.*, u.username as other_username, u.id as other_user_id')
            ->join('chat_participants cp1', 'cp1.room_id = cr.id')
            ->join('chat_participants cp2', 'cp2.room_id = cr.id AND cp2.user_id != ' . $userId)
            ->join('users u', 'u.id = cp2.user_id')
            ->where('cr.type', 'direct')
            ->where('cp1.user_id', $userId)
            ->orderBy('cr.updated_at', 'DESC')
            ->get()
            ->getResultArray();

        return [
            'channels' => $channels,
            'directs' => $directs
        ];
    }

    /**
     * Get or create direct room between two users
     */
    public function getOrCreateDirectRoom($userId1, $userId2)
    {
        $participantModel = new ChatParticipantModel();
        
        // Find existing direct room
        $existingRoom = $this->db->table('chat_rooms')
            ->select('chat_rooms.*')
            ->join('chat_participants cp1', 'cp1.room_id = chat_rooms.id')
            ->join('chat_participants cp2', 'cp2.room_id = chat_rooms.id')
            ->where('chat_rooms.type', 'direct')
            ->where('cp1.user_id', $userId1)
            ->where('cp2.user_id', $userId2)
            ->get()
            ->getRowArray();

        if ($existingRoom) {
            return $existingRoom;
        }

        // Create new direct room
        $userModel = new \App\Models\UserModel();
        $user1 = $userModel->find($userId1);
        $user2 = $userModel->find($userId2);
        
        $roomName = ($user1['username'] ?? 'User') . ' & ' . ($user2['username'] ?? 'User');
        
        $roomId = $this->insert([
            'name' => $roomName,
            'type' => 'direct',
            'description' => 'Direct message',
            'created_by' => $userId1,
        ]);

        // Add participants
        $participantModel->insert(['room_id' => $roomId, 'user_id' => $userId1, 'joined_at' => date('Y-m-d H:i:s')]);
        $participantModel->insert(['room_id' => $roomId, 'user_id' => $userId2, 'joined_at' => date('Y-m-d H:i:s')]);

        return $this->find($roomId);
    }
}
