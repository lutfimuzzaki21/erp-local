<?php
namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table      = 'barang';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'branch_id','jenis_barang','parent_id','msku','sku','nama',
        'jenis_id','supplier_id','sku_supplier',
        'warna_id','ukuran_id','deskripsi','berat','panjang','lebar','tinggi','tags',
        'harga_jual','harga_beli','foto','photo_links','stok','hidden'
    ];
    protected $useTimestamps = true;

    public function withBranch()
    {
        return $this->select('
                barang.*,
                branches.name AS branch_name,
                jenis.nama AS jenis_nama,
                supplier.nama AS supplier_nama,
                warna.nama AS warna_nama,
                ukuran.nama AS ukuran_nama,
                parent.nama AS master_nama
            ')
            ->join('branches', 'branches.id = barang.branch_id', 'left')
            ->join('jenis','jenis.id=barang.jenis_id','left')
            ->join('supplier','supplier.id=barang.supplier_id','left')
            ->join('warna','warna.id=barang.warna_id','left')
            ->join('ukuran','ukuran.id=barang.ukuran_id','left')
            ->join('barang parent','parent.id=barang.parent_id','left');
    }

    public function withRelations()
    {
        return $this->select('
                barang.*,
                jenis.nama AS jenis_nama,
                supplier.nama AS supplier_nama,
                warna.nama AS warna_nama,
                ukuran.nama AS ukuran_nama,
                parent.nama AS master_nama
            ')
            ->join('jenis','jenis.id=barang.jenis_id','left')
            ->join('supplier','supplier.id=barang.supplier_id','left')
            ->join('warna','warna.id=barang.warna_id','left')
            ->join('ukuran','ukuran.id=barang.ukuran_id','left')
            ->join('barang parent','parent.id=barang.parent_id','left');
    }


    // Generate MSKU khusus MASTER
    public function generateMSKUMaster()
    {
        do {
            // Random length between 10-11 digits (no leading zero)
            $length = random_int(10, 11);
            $min = ($length === 10) ? 1000000000 : 10000000000;
            $max = ($length === 10) ? 9999999999 : 99999999999;
            $msku = (string)random_int($min, $max);
            $exists = $this->where('msku', $msku)
                           ->where('jenis_barang', 'master')
                           ->first();
        } while ($exists);
        return $msku;
    }

    // Generate SKU unik (untuk variasi)
    public function generateSKU($branchId = null, $msku = null)
    {
        do {
            // Jika ada MSKU (untuk variasi), buat SKU yang dekat dengan MSKU
            if ($msku) {
                // Tambahkan angka 1-999 ke MSKU untuk membuat SKU variasi yang dekat
                $offset = random_int(1, 999);
                $sku = (string)((int)$msku + $offset);
            } else {
                // Untuk single/master, generate random 10-11 digits (no leading zero)
                $length = random_int(10, 11);
                $min = ($length === 10) ? 1000000000 : 10000000000;
                $max = ($length === 10) ? 9999999999 : 99999999999;
                $sku = (string)random_int($min, $max);
            }
            
            // Cek apakah SKU sudah ada di database
            $query = $this->where('sku', $sku)->orWhere('msku', $sku);
            if ($branchId) {
                $query->where('branch_id', $branchId);
            }
            $exists = $query->first();
        } while ($exists);
        return $sku;
    }

    /**
     * Get categories for a specific barang
     */
    public function getKategori($barangId)
    {
        $barangKategoriModel = new \App\Models\BarangKategoriModel();
        return $barangKategoriModel->getKategoriByBarang($barangId);
    }

    /**
     * Get kategori IDs for a specific barang
     */
    public function getKategoriIds($barangId)
    {
        $barangKategoriModel = new \App\Models\BarangKategoriModel();
        return $barangKategoriModel->getKategoriIdsByBarang($barangId);
    }

    /**
     * Get photo links as array
     */
    public function getPhotoLinks($barangId)
    {
        $barang = $this->find($barangId);
        if (!$barang || empty($barang['photo_links'])) {
            return [];
        }

        $links = json_decode($barang['photo_links'], true);
        return is_array($links) ? $links : [];
    }

    /**
     * Set photo links from array
     */
    public function setPhotoLinks($barangId, array $links)
    {
        $jsonLinks = json_encode(array_filter($links));
        return $this->update($barangId, ['photo_links' => $jsonLinks]);
    }

    /**
     * Add photo link to existing links
     */
    public function addPhotoLink($barangId, $link)
    {
        $currentLinks = $this->getPhotoLinks($barangId);

        // Prevent duplicates
        if (!in_array($link, $currentLinks)) {
            $currentLinks[] = $link;
            return $this->setPhotoLinks($barangId, $currentLinks);
        }

        // Return true if link already exists (no change needed)
        return true;
    }

    /**
     * Remove photo link
     */
    public function removePhotoLink($barangId, $linkToRemove)
    {
        $currentLinks = $this->getPhotoLinks($barangId);
        $filteredLinks = array_filter($currentLinks, function($link) use ($linkToRemove) {
            return $link !== $linkToRemove;
        });
        return $this->setPhotoLinks($barangId, array_values($filteredLinks));
    }

    /**
     * Get items with photo links for kreator dashboard
     */
    public function getItemsWithPhotos($branchId, $limit = 50)
    {
        $items = $this->select('
                barang.*,
                jenis.nama AS jenis_nama,
                supplier.nama AS supplier_nama,
                warna.nama AS warna_nama,
                ukuran.nama AS ukuran_nama
            ')
            ->join('jenis','jenis.id=barang.jenis_id','left')
            ->join('supplier','supplier.id=barang.supplier_id','left')
            ->join('warna','warna.id=barang.warna_id','left')
            ->join('ukuran','ukuran.id=barang.ukuran_id','left')
            ->where('barang.branch_id', $branchId)
            ->where('barang.photo_links IS NOT NULL')
            ->where('barang.photo_links !=', '')
            ->where('barang.photo_links !=', '[]')
            ->where('barang.hidden', 0)
            ->orderBy('barang.updated_at', 'DESC')
            ->limit($limit)
            ->findAll();

        // Decode photo_links JSON for each item
        foreach ($items as &$item) {
            $photoLinks = json_decode($item['photo_links'] ?? '[]', true);
            $item['photo_links'] = is_array($photoLinks) ? $photoLinks : [];
            $item['photo_count'] = count($item['photo_links']);
        }

        return $items;
    }
}
