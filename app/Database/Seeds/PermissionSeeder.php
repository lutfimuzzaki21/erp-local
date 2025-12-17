<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // User Management
            ['name' => 'view_users', 'display_name' => 'Lihat Daftar User', 'description' => 'Dapat melihat daftar user', 'category' => 'User Management'],
            ['name' => 'create_user', 'display_name' => 'Buat User Baru', 'description' => 'Dapat membuat user baru', 'category' => 'User Management'],
            ['name' => 'edit_user', 'display_name' => 'Edit User', 'description' => 'Dapat mengedit data user', 'category' => 'User Management'],
            ['name' => 'delete_user', 'display_name' => 'Hapus User', 'description' => 'Dapat menghapus user', 'category' => 'User Management'],
            
            // Role & Permission Management
            ['name' => 'manage_roles', 'display_name' => 'Kelola Role', 'description' => 'Dapat mengelola role dan permission', 'category' => 'Role Management'],
            ['name' => 'manage_permissions', 'display_name' => 'Kelola Permission', 'description' => 'Dapat mengelola permission', 'category' => 'Role Management'],
            
            // Inventarisasi - Barang
            ['name' => 'view_barang', 'display_name' => 'Lihat Barang', 'description' => 'Dapat melihat daftar barang', 'category' => 'Inventarisasi'],
            ['name' => 'create_barang', 'display_name' => 'Buat Barang', 'description' => 'Dapat membuat barang baru', 'category' => 'Inventarisasi'],
            ['name' => 'edit_barang', 'display_name' => 'Edit Barang', 'description' => 'Dapat mengedit data barang', 'category' => 'Inventarisasi'],
            ['name' => 'delete_barang', 'display_name' => 'Hapus Barang', 'description' => 'Dapat menghapus barang', 'category' => 'Inventarisasi'],
            
            // Inventarisasi - Pembelian
            ['name' => 'view_pembelian', 'display_name' => 'Lihat Pembelian', 'description' => 'Dapat melihat data pembelian', 'category' => 'Inventarisasi'],
            ['name' => 'create_pembelian', 'display_name' => 'Input Pembelian', 'description' => 'Dapat menginput pembelian baru', 'category' => 'Inventarisasi'],
            ['name' => 'approve_pembelian', 'display_name' => 'Approve Pembelian', 'description' => 'Dapat approve pembelian', 'category' => 'Inventarisasi'],
            ['name' => 'delete_pembelian', 'display_name' => 'Hapus Pembelian', 'description' => 'Dapat menghapus pembelian', 'category' => 'Inventarisasi'],
            
            // Inventarisasi - Penjualan
            ['name' => 'view_penjualan', 'display_name' => 'Lihat Penjualan', 'description' => 'Dapat melihat data penjualan', 'category' => 'Inventarisasi'],
            ['name' => 'create_penjualan', 'display_name' => 'Input Penjualan', 'description' => 'Dapat menginput penjualan baru', 'category' => 'Inventarisasi'],
            ['name' => 'approve_penjualan', 'display_name' => 'Approve Penjualan', 'description' => 'Dapat approve/verifikasi penjualan', 'category' => 'Inventarisasi'],
            ['name' => 'delete_penjualan', 'display_name' => 'Hapus Penjualan', 'description' => 'Dapat menghapus penjualan', 'category' => 'Inventarisasi'],
            
            // Inventarisasi - Stok Opname
            ['name' => 'view_opname', 'display_name' => 'Lihat Stok Opname', 'description' => 'Dapat melihat stok opname', 'category' => 'Inventarisasi'],
            ['name' => 'create_opname', 'display_name' => 'Buat Stok Opname', 'description' => 'Dapat membuat stok opname', 'category' => 'Inventarisasi'],
            ['name' => 'input_opname', 'display_name' => 'Input Data Opname', 'description' => 'Dapat menginput data stok opname', 'category' => 'Inventarisasi'],
            ['name' => 'approve_opname', 'display_name' => 'Approve Stok Opname', 'description' => 'Dapat approve stok opname', 'category' => 'Inventarisasi'],
            
            // Inventarisasi - Retur
            ['name' => 'view_retur', 'display_name' => 'Lihat Retur', 'description' => 'Dapat melihat data retur', 'category' => 'Inventarisasi'],
            ['name' => 'create_retur', 'display_name' => 'Buat Retur', 'description' => 'Dapat membuat retur', 'category' => 'Inventarisasi'],
            ['name' => 'approve_retur', 'display_name' => 'Approve Retur', 'description' => 'Dapat approve retur', 'category' => 'Inventarisasi'],
            
            // Inventarisasi - Transfer
            ['name' => 'view_transfer', 'display_name' => 'Lihat Transfer', 'description' => 'Dapat melihat transfer barang', 'category' => 'Inventarisasi'],
            ['name' => 'create_transfer', 'display_name' => 'Buat Transfer', 'description' => 'Dapat membuat transfer barang', 'category' => 'Inventarisasi'],
            ['name' => 'approve_transfer', 'display_name' => 'Approve Transfer', 'description' => 'Dapat approve transfer barang', 'category' => 'Inventarisasi'],
            
            // Laporan
            ['name' => 'view_laporan', 'display_name' => 'Lihat Laporan', 'description' => 'Dapat melihat semua laporan', 'category' => 'Laporan'],
            ['name' => 'export_laporan', 'display_name' => 'Export Laporan', 'description' => 'Dapat export laporan', 'category' => 'Laporan'],
            
            // Keuangan
            ['name' => 'view_keuangan', 'display_name' => 'Lihat Keuangan', 'description' => 'Dapat melihat data keuangan', 'category' => 'Keuangan'],
            ['name' => 'input_keuangan', 'display_name' => 'Input Keuangan', 'description' => 'Dapat menginput data keuangan', 'category' => 'Keuangan'],
            ['name' => 'approve_keuangan', 'display_name' => 'Approve Laporan Keuangan', 'description' => 'Dapat approve laporan keuangan', 'category' => 'Keuangan'],
            
            // Produksi
            ['name' => 'view_produksi', 'display_name' => 'Lihat Produksi', 'description' => 'Dapat melihat data produksi', 'category' => 'Produksi'],
            ['name' => 'create_produksi', 'display_name' => 'Buat Produksi', 'description' => 'Dapat membuat order produksi', 'category' => 'Produksi'],
            ['name' => 'manage_bahan_baku', 'display_name' => 'Kelola Bahan Baku', 'description' => 'Dapat mengelola bahan baku', 'category' => 'Produksi'],
            ['name' => 'manage_resep', 'display_name' => 'Kelola Resep', 'description' => 'Dapat mengelola resep produksi', 'category' => 'Produksi'],
            
            // Settings
            ['name' => 'manage_cabang', 'display_name' => 'Kelola Cabang', 'description' => 'Dapat mengelola cabang/toko', 'category' => 'Pengaturan'],
            ['name' => 'manage_plant', 'display_name' => 'Kelola Plant', 'description' => 'Dapat mengelola plant produksi', 'category' => 'Pengaturan'],
            ['name' => 'view_activity_logs', 'display_name' => 'Lihat Activity Logs', 'description' => 'Dapat melihat activity logs', 'category' => 'Pengaturan'],
        ];

        foreach ($permissions as $permission) {
            $permission['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('permissions')->insert($permission);
        }
        
        echo "✅ " . count($permissions) . " permissions berhasil dibuat!\n";
    }
}
