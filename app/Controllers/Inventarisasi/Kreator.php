<?php

namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;

class Kreator extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    /** Ambil branch aktif */
    private function currentBranchId(): ?int
    {
        return session('branch_filter') ?: (session('user.branch_id') ?? null);
    }

    public function index()
    {
        if (!hasPermission('manage_kreator')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->currentBranchId();
        if (!$branchId) {
            return redirect()->to('/inventarisasi/barang')
                ->with('warning', 'Silakan pilih cabang terlebih dahulu (branch filter).');
        }

        // Get items that have photo links (already decoded and with photo_count)
        $itemsWithPhotos = $this->barangModel->getItemsWithPhotos($branchId);

        return view('inventarisasi/kreator/index', [
            'title' => 'Kreator Konten',
            'itemsWithPhotos' => $itemsWithPhotos
        ]);
    }

    public function manage($barangId)
    {
        if (!hasPermission('manage_kreator')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->currentBranchId();
        $barang = $this->barangModel->where('branch_id', $branchId)->find($barangId);

        if (!$barang) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan.');
        }

        $photoLinks = $this->barangModel->getPhotoLinks($barangId);

        return view('inventarisasi/kreator/manage', [
            'title' => 'Kelola Foto: ' . esc($barang['nama']),
            'barang' => $barang,
            'photoLinks' => $photoLinks
        ]);
    }

    public function addPhoto()
    {
        if (!hasPermission('manage_kreator')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ]);
        }

        $barangId = $this->request->getPost('barang_id');
        $photoLink = trim($this->request->getPost('photo_link'));

        if (!$barangId || !$photoLink) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
        }

        // Basic URL validation
        if (!filter_var($photoLink, FILTER_VALIDATE_URL)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Link foto tidak valid'
            ]);
        }

        // Check if barang exists and belongs to current branch
        $branchId = $this->currentBranchId();
        $barang = $this->barangModel->where('branch_id', $branchId)->find($barangId);

        if (!$barang) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        try {
            $result = $this->barangModel->addPhotoLink($barangId, $photoLink);

            if ($result) {
                // Get updated photo links to return to frontend
                $updatedLinks = $this->barangModel->getPhotoLinks($barangId);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Foto berhasil ditambahkan',
                    'photo_links' => $updatedLinks
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menambahkan foto'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function removePhoto()
    {
        $barangId = $this->request->getPost('barang_id');
        $photoIndex = $this->request->getPost('photo_index');

        if (!$barangId || $photoIndex === null || $photoIndex === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
        }

        // Check if barang exists and belongs to current branch
        $branchId = $this->currentBranchId();
        $barang = $this->barangModel->where('branch_id', $branchId)->find($barangId);

        if (!$barang) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        // Get current photo links
        $currentLinks = $this->barangModel->getPhotoLinks($barangId);

        if (!isset($currentLinks[$photoIndex])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Foto tidak ditemukan'
            ]);
        }

        // Remove the photo at the specified index
        $photoToRemove = $currentLinks[$photoIndex];
        unset($currentLinks[$photoIndex]);
        $updatedLinks = array_values($currentLinks); // Re-index array

        try {
            $result = $this->barangModel->setPhotoLinks($barangId, $updatedLinks);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Foto berhasil dihapus',
                    'photo_links' => $updatedLinks
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menghapus foto'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updatePhotos()
    {
        $barangId = $this->request->getPost('barang_id');
        $photoLinksRaw = $this->request->getPost('photo_links') ?? [];

        if (!$barangId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID barang tidak valid'
            ]);
        }

        // Handle photo_links - could be JSON string or array
        if (is_string($photoLinksRaw)) {
            $decoded = json_decode($photoLinksRaw, true);
            $photoLinks = is_array($decoded) ? $decoded : [];
        } elseif (is_array($photoLinksRaw)) {
            $photoLinks = $photoLinksRaw;
        } else {
            $photoLinks = [];
        }

        // Ensure photoLinks is always an array
        if (!is_array($photoLinks)) {
            $photoLinks = [];
        }

        // Validate URLs
        $validLinks = [];
        foreach ($photoLinks as $link) {
            $link = trim($link);
            if (!empty($link)) {
                if (filter_var($link, FILTER_VALIDATE_URL)) {
                    $validLinks[] = $link;
                }
            }
        }

        // Check if barang exists and belongs to current branch
        $branchId = $this->currentBranchId();
        $barang = $this->barangModel->where('branch_id', $branchId)->find($barangId);

        if (!$barang) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        try {
            $result = $this->barangModel->setPhotoLinks($barangId, $validLinks);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Foto berhasil diperbarui'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal memperbarui foto'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // AJAX: Get photo links for preview
    public function getPhotoLinks($barangId)
    {
        $branchId = $this->currentBranchId();
        $barang = $this->barangModel->where('branch_id', $branchId)->find($barangId);

        if (!$barang) {
            return $this->response->setJSON([]);
        }

        $photoLinks = $this->barangModel->getPhotoLinks($barangId);

        return $this->response->setJSON([
            'barang' => $barang,
            'photo_links' => $photoLinks
        ]);
    }

    // Search items for adding photos
    public function cariBarang()
    {
        $branchId = $this->currentBranchId();
        $q = trim((string) $this->request->getGet('keyword'));

        $builder = $this->barangModel->where('branch_id', $branchId);
        if ($q !== '') {
            $builder->groupStart()
                    ->like('nama', $q)
                    ->orLike('sku', $q)
                    ->orLike('msku', $q)
                    ->groupEnd();
        }
        $barang = $builder->where('hidden', 0)
                          ->orderBy('nama', 'ASC')
                          ->limit(20)
                          ->findAll();

        $out = [];
        foreach ($barang as $b) {
            $photoLinks = $this->barangModel->getPhotoLinks($b['id']);
            $out[] = [
                'id'          => $b['id'],
                'nama'        => $b['nama'],
                'sku'         => $b['sku'] ?? '',
                'msku'        => $b['msku'] ?? '',
                'photo_count' => count($photoLinks)
            ];
        }

        return $this->response->setJSON($out);
    }
}