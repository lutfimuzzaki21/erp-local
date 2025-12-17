<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturSupplierModel extends Model
{
    protected $table = 'retur_supplier';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['barang_id', 'jumlah', 'alasan', 'tanggal', 'user_id', 'branch_id', 'status', 'approved_by', 'approved_at', 'reject_reason', 'canceled_by', 'canceled_at', 'cancel_reason'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAll(array $filters = [])
    {
        $builder = $this->select('retur_supplier.*, barang.nama as nama_barang, barang.sku, 
                                users.username as nama_user,
                                branches.name as nama_cabang,
                                supplier.nama as nama_supplier,
                                approved.username as approved_by_username,
                                canceled.username as canceled_by_username')
            ->join('barang', 'barang.id = retur_supplier.barang_id')
            ->join('users', 'users.id = retur_supplier.user_id')
            ->join('branches', 'branches.id = retur_supplier.branch_id')
            ->join('supplier', 'supplier.id = barang.supplier_id', 'left')
            ->join('users as approved', 'approved.id = retur_supplier.approved_by', 'left')
            ->join('users as canceled', 'canceled.id = retur_supplier.canceled_by', 'left');

        // Apply filters
        if (!empty($filters['tanggal_awal'])) {
            $builder->where('retur_supplier.tanggal >=', $filters['tanggal_awal']);
        }
        if (!empty($filters['tanggal_akhir'])) {
            $builder->where('retur_supplier.tanggal <=', $filters['tanggal_akhir']);
        }
        if (!empty($filters['status'])) {
            $builder->where('retur_supplier.status', $filters['status']);
        }
        if (!empty($filters['supplier_id'])) {
            $builder->where('supplier.id', $filters['supplier_id']);
        }
        if (!empty($filters['search'])) {
            $builder->groupStart()
                ->like('barang.nama', $filters['search'])
                ->orLike('barang.sku', $filters['search'])
                ->orLike('supplier.nama', $filters['search'])
                ->groupEnd();
        }
        
        // Always filter by branch unless explicitly showing all
        if (!isset($filters['show_all_branches'])) {
            $builder->where('retur_supplier.branch_id', session('branch_filter'));
        }

        return $builder->orderBy('retur_supplier.tanggal', 'DESC');
    }
}