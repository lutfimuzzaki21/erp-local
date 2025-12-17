<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitAuthData extends Seeder
{
    public function run()
    {
        // roles
        $roles = [
            ['name'=>'admin','description'=>'Administrator'],
            ['name'=>'owner','description'=>'Owner'],
            ['name'=>'gudang','description'=>'Akses inventarisasi (multi-cabang)'],
            ['name'=>'produksi','description'=>'Akses produksi (multi-site)'],
        ];
        $this->db->table('roles')->ignore(true)->insertBatch($roles);

        // ambil id role admin
        $roleAdmin = $this->db->table('roles')->where('name','admin')->get()->getRowArray();
        $roleOwner = $this->db->table('roles')->where('name','owner')->get()->getRowArray();

        // optional: buat 1 cabang & 1 plant contoh
        $this->db->table('branches')->ignore(true)->insert(['name'=>'Cabang Pusat','address'=>'-']);
        $this->db->table('plants')->ignore(true)->insert(['name'=>'Plant Utama','location'=>'-']);

        $branch = $this->db->table('branches')->where('name','Cabang Pusat')->get()->getRowArray();
        $plant  = $this->db->table('plants')->where('name','Plant Utama')->get()->getRowArray();

        // admin default
        $this->db->table('users')->ignore(true)->insert([
            'username'      => 'admin',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role_id'       => $roleAdmin['id'] ?? 1,
            'branch_id'     => $branch['id'] ?? null,
            'plant_id'      => $plant['id'] ?? null,
            'active'        => 1,
        ]);

        // owner contoh
        $this->db->table('users')->ignore(true)->insert([
            'username'      => 'owner',
            'password_hash' => password_hash('owner123', PASSWORD_DEFAULT),
            'role_id'       => $roleOwner['id'] ?? 2,
            'active'        => 1,
        ]);
    }
}
