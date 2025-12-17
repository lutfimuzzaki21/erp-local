<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Transaksi Pembelian</h4>
  <div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
      <i class="bi bi-upload"></i> Import Pembelian
    </button>
  </div>
</div>

<?php if (session()->getFlashdata('warning')): ?>
  <div class="alert alert-warning"><?= session()->getFlashdata('warning') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- ========== FORM INPUT PEMBELIAN (PENDING) ========== -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold">Input Pembelian (stok belum berubah)</div>
  <div class="card-body">
    <form method="post" action="<?= site_url('/inventarisasi/pembelian/simpan') ?>" id="formPembelian">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label small text-muted">No. Faktur</label>
          <input type="text" class="form-control" name="no_faktur" value="<?= esc($no_faktur) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label small text-muted">Tanggal</label>
          <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small text-muted">Catatan (opsional)</label>
          <input type="text" class="form-control" name="catatan" placeholder="Catatan pembelian ...">
        </div>
      </div>

      <div class="table-responsive mt-3">
        <table class="table table-bordered align-middle">
          <thead class="table-dark">
            <tr class="text-center">
              <th style="width:25%;">Barang (Nama/SKU/MSKU/SKU Supplier)</th>
              <th style="width:15%">SKU Supplier</th>
              <?php if (canViewHargaBeli()): ?>
              <th style="width:12%">Harga Beli</th>
              <?php endif; ?>
              <th style="width:12%">Harga Jual</th>
              <th style="width:8%">Qty</th>
              <th style="width:15%">Jenis</th>
              <?php if (canViewHargaBeli()): ?>
              <th style="width:10%">Subtotal Beli</th>
              <?php endif; ?>
              <th style="width:10%">Aksi</th>
            </tr>
          </thead>
          <tbody id="tbodyItems">
            <tr>
              <td>
                <input type="hidden" name="barang_id[]" class="barang_id" required>
                <input type="text" class="form-control form-control-sm barang_search" placeholder="Cari barang..." autocomplete="off">
                <div class="list-group position-absolute w-50 shadow-sm d-none search_results" style="z-index: 1000;"></div>
                <div class="small text-muted selected_info mt-1"></div>
              </td>
              <td><input type="text" class="form-control form-control-sm sku_supplier" name="sku_supplier[]" readonly placeholder="SKU Supplier"></td>
              <?php if (canViewHargaBeli()): ?>
              <td><input type="number" class="form-control form-control-sm harga_beli" name="harga_beli[]" min="0" value="0"></td>
              <?php endif; ?>
              <td><input type="number" class="form-control form-control-sm harga_jual" name="harga_jual[]" min="0" value="0"></td>
              <td><input type="number" class="form-control form-control-sm qty" name="qty[]" min="1" value="1"></td>
              <td>
                <select name="jenis_pembelian[]" class="form-select form-select-sm jenis">
                  <option value="restok">Restok</option>
                  <option value="barang_baru">Barang Baru</option>
                </select>
              </td>
              <?php if (canViewHargaBeli()): ?>
              <td class="text-end subtotal">0</td>
              <?php endif; ?>
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger btnRemove"><i class="bi bi-x-lg"></i></button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="<?= canViewHargaBeli() ? '7' : '5' ?>">
                <button type="button" class="btn btn-sm btn-secondary" id="btnAddRow">
                  <i class="bi bi-plus-circle"></i> Tambah Baris
                </button>
              </td>
            </tr>
            <tr>
              <th colspan="<?= canViewHargaBeli() ? '6' : '4' ?>" class="text-end">TOTAL QTY</th>
              <th class="text-end" id="grandTotalQty">0</th>
              <?php if (canViewHargaBeli()): ?>
              <th></th>
              <?php endif; ?>
              <th></th>
            </tr>
            <?php if (canViewHargaBeli()): ?>
            <tr>
              <th colspan="6" class="text-end">TOTAL BELI</th>
              <th class="text-end" id="grandTotal">0</th>
              <th></th>
            </tr>
            <?php endif; ?>
          </tfoot>
        </table>
      </div>

      <div class="d-flex justify-content-end">
        <button class="btn btn-primary">
          <i class="bi bi-save"></i> Simpan (Pending)
        </button>
      </div>
    </form>
  </div>
</div>

<!-- 🔹 Filter Riwayat Pembelian -->
<div class="card mb-3 shadow-sm">
  <div class="card-body">
    <form method="get" id="formFilter">
      <div class="row g-2">
        <!-- Periode -->
        <div class="col-md-2">
          <label class="form-label small text-muted">Tanggal Awal</label>
          <input type="date" name="tanggal_awal" value="<?= esc($filter['tanggal_awal']??'') ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
          <label class="form-label small text-muted">Tanggal Akhir</label>
          <input type="date" name="tanggal_akhir" value="<?= esc($filter['tanggal_akhir']??'') ?>" class="form-control form-control-sm">
        </div>

        <!-- Supplier -->
        <div class="col-md-2">
          <label class="form-label small text-muted">Supplier</label>
          <select name="supplier_id" class="form-select form-select-sm">
            <option value="">Semua</option>
            <?php foreach($supplier as $s): ?>
              <option value="<?= $s['id'] ?>" <?= ($filter['supplier_id']??'')==$s['id']?'selected':'' ?>>
                <?= esc($s['nama']) ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>

        <!-- Status -->
        <div class="col-md-2">
          <label class="form-label small text-muted">Status</label>
          <select name="status" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="pending"   <?= ($filter['status']??'')=='pending'?'selected':'' ?>>Pending</option>
            <option value="disetujui" <?= ($filter['status']??'')=='disetujui'?'selected':'' ?>>Disetujui</option>
            <option value="ditolak"   <?= ($filter['status']??'')=='ditolak'?'selected':'' ?>>Ditolak</option>
          </select>
        </div>

        <!-- Keyword -->
        <div class="col-md-3">
          <label class="form-label small text-muted">Cari</label>
          <input type="text" name="keyword" value="<?= esc($filter['keyword']??'') ?>" class="form-control form-control-sm" placeholder="No Faktur / Catatan">
        </div>

        <!-- Tombol -->
        <div class="col-md-1 d-flex align-items-end gap-1">
          <button type="submit" class="btn btn-primary btn-sm" title="Terapkan Filter">
            <i class="bi bi-filter"></i>
          </button>
          <button type="button" class="btn btn-secondary btn-sm" id="btnResetFilter" title="Reset Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<!-- ========== RIWAYAT PEMBELIAN ========== -->
<?php if (hasPermission('verify_pembelian') || hasPermission('approve_pembelian')): ?>
<form method="post" action="<?= site_url('/inventarisasi/pembelian/verifikasi-bulk') ?>" id="formBulkVerifikasi">
  <?= csrf_field() ?>
<?php endif; ?>
<div class="card shadow-sm">
  <div class="card-header fw-bold d-flex justify-content-between align-items-center">
    <span>Riwayat Pembelian</span>
    <div>
      <a href="<?= site_url('/inventarisasi/pembelian/cetakBarcode') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-barcode"></i> Cetak Barcode Barang
      </a>
      <?php if (hasPermission('verify_pembelian') || hasPermission('approve_pembelian')): ?>
        <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check2-circle"></i> Verifikasi Terpilih</button>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered table-hover m-0 align-middle">
        <thead class="table-dark">
          <tr class="text-center">
            <?php if (hasPermission('verify_pembelian') || hasPermission('approve_pembelian')): ?><th style="width:30px"><input type="checkbox" id="checkAll"></th><?php endif; ?>
            <th>No. Faktur</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <?php if (canViewHargaBeli()): ?>
            <th>Total Harga Beli</th>
            <?php endif; ?>
            <th>Total Harga Jual</th>
            <th>Catatan</th>
            <th>Verifikator</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($pembelian as $p): ?>
          <tr>
            <?php if (hasPermission('verify_pembelian') || hasPermission('approve_pembelian')): ?>
              <td class="text-center">
                <?php if($p['status_verifikasi'] === 'pending'): ?>
                  <input type="checkbox" name="pembelian_ids[]" value="<?= $p['id'] ?>">
                <?php endif; ?>
              </td>
            <?php endif; ?>
            <td><?= esc($p['no_faktur']) ?></td>
            <td><?= esc($p['tanggal']) ?></td>
            <td class="text-end"><?= number_format($p['total'] ?? 0, 0, ',', '.') ?></td>
            <td>
              <?php if($p['status_verifikasi']=='pending'): ?>
                <span class="badge bg-warning">Pending</span>
              <?php elseif($p['status_verifikasi']=='disetujui'): ?>
                <span class="badge bg-success">Disetujui</span>
              <?php else: ?>
                <span class="badge bg-danger">Ditolak</span>
              <?php endif; ?>
            </td>
            <?php if (canViewHargaBeli()): ?>
            <td class="text-end">
              <strong>Rp <?= number_format($p['total_harga_beli'] ?? 0, 0, ',', '.') ?></strong>
            </td>
            <?php endif; ?>
            <td class="text-end">
              <strong>Rp <?= number_format($p['total_harga_jual'] ?? 0, 0, ',', '.') ?></strong>
            </td>
            <td><small><?= esc($p['catatan'] ?? '-') ?></small></td>
            <td><?= esc($p['verified_by'] ?? '-') ?><br><small class="text-muted"><?= esc($p['verified_at'] ?? '') ?></small></td>
            <td class="text-nowrap">
              <button type="button"
                      class="btn btn-sm btn-info btnDetail"
                      data-id="<?= $p['id'] ?>"
                      data-faktur="<?= esc($p['no_faktur']) ?>"
                      data-tanggal="<?= esc($p['tanggal']) ?>"
                      data-status="<?= $p['status_verifikasi'] ?>">
                <i class="bi bi-eye"></i>
              </button>
              <?php 
              // Cek permission edit berdasarkan status
              $canEdit = false;
              if ($p['status_verifikasi'] === 'pending' && hasPermission('edit_pembelian')) {
                $canEdit = true;
              } elseif ($p['status_verifikasi'] === 'disetujui' && hasPermission('edit_pembelian_verified')) {
                $canEdit = true;
              }
              
              if ($canEdit): 
              ?>
                <button type="button"
                        class="btn btn-sm btn-warning btnEditPembelian"
                        data-id="<?= $p['id'] ?>"
                        data-faktur="<?= esc($p['no_faktur']) ?>"
                        data-tanggal="<?= esc($p['tanggal']) ?>"
                        data-status="<?= $p['status_verifikasi'] ?>"
                        title="Edit">
                  <i class="bi bi-pencil"></i>
                </button>
              <?php endif; ?>
              <?php if ($p['status_verifikasi']=='pending' && (hasPermission('verify_pembelian') || hasPermission('approve_pembelian'))): ?>
                <a href="<?= site_url('/inventarisasi/pembelian/verifikasi/'.$p['id']) ?>" class="btn btn-sm btn-success"
                  onclick="return confirm('Verifikasi pembelian ini?')">
                  <i class="bi bi-check2"></i>
                </a>
                <a href="<?= site_url('inventarisasi/pembelian/tolak/'.$p['id']) ?>" class="btn btn-sm btn-secondary"
                  onclick="return confirm('Tolak pembelian ini?')">
                  <i class="bi bi-x-circle"></i>
                </a>
              <?php endif; ?>
              <?php if (hasPermission('delete_pembelian')): ?>
              <a href="<?= site_url('inventarisasi/pembelian/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger"
                onclick="return confirm('Hapus pembelian ini? (Stok akan disesuaikan jika sudah diverifikasi)')">
                <i class="bi bi-trash"></i>
              </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    <?= $pager->links('pembelian', 'custom') ?>
  </div>
</div>
<?php if (hasPermission('verify_pembelian') || hasPermission('approve_pembelian')): ?>
</form>
<?php endif; ?>

<!-- 🔹 Modal Detail (hanya 1 global, bukan per-row) - READ ONLY -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Pembelian (Read Only)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0">
        <table class="table table-sm table-bordered m-0">
           <thead class="table-light">
             <tr>
               <th>SKU</th>
               <th>SKU Supplier</th>
               <th>Nama</th>
               <th>Supplier</th>
               <th>Jenis</th>
               <?php if (canViewHargaBeli()): ?>
               <th class="text-end">Harga Beli</th>
               <?php endif; ?>
               <th class="text-end">Harga Jual</th>
               <th class="text-end">Qty</th>
               <?php if (canViewHargaBeli()): ?>
               <th class="text-end">Subtotal</th>
               <?php endif; ?>
               <th>Aksi</th>
             </tr>
           </thead>
          <tbody id="tbodyDetail">
            <tr><td colspan="<?= canViewHargaBeli() ? '10' : '8' ?>" class="text-center text-muted">Pilih pembelian untuk melihat detail</td></tr>
          </tbody>
          <tfoot>
            <?php if (canViewHargaBeli()): ?>
            <tr>
              <th colspan="7" class="text-end">TOTAL HARGA BELI</th>
              <th class="text-end" id="totalDetail">0</th>
              <th class="text-end">&nbsp;</th>
            </tr>
            <?php endif; ?>
            <tr>
              <th colspan="<?= canViewHargaBeli() ? '7' : '5' ?>" class="text-end">TOTAL HARGA JUAL</th>
              <th class="text-end" id="totalHargaJualDetail">0</th>
              <?php if (canViewHargaBeli()): ?>
              <th class="text-end">&nbsp;</th>
              <?php endif; ?>
              <th class="text-end">&nbsp;</th>
            </tr>
            <tr>
              <th colspan="<?= canViewHargaBeli() ? '7' : '5' ?>" class="text-end">TOTAL QTY</th>
              <th class="text-end" id="totalQtyDetail">0</th>
              <?php if (canViewHargaBeli()): ?>
              <th class="text-end">&nbsp;</th>
              <?php endif; ?>
              <th class="text-end">&nbsp;</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <div>
          <button class="btn btn-info btn-sm" id="btnTestWooCommerce">
            <i class="fas fa-plug"></i> Test API
          </button>
          <button class="btn btn-success btn-sm" id="btnExportFdc" style="display: none;">
            <i class="fas fa-file-download"></i> Template FDC
          </button>
          <button class="btn btn-primary btn-sm" id="btnCetakBarcode" data-pembelian-id="">
            <i class="fas fa-barcode"></i> Cetak Barcode
          </button>
        </div>
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
          <i class="fas fa-times"></i> Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<!-- 🔹 Modal Edit Pembelian - SEPARATE MODAL FOR EDITING (Admin/Owner only) -->
<div class="modal fade" id="modalEditPembelian" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Pembelian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0">
        <table class="table table-sm table-bordered m-0" style="table-layout: fixed;">
           <thead class="table-light">
             <tr>
               <th style="width: 10%;">SKU</th>
               <th style="width: 15%;">Nama</th>
               <th style="width: 12%;">Supplier</th>
               <th style="width: 10%;">SKU Supplier</th>
               <th style="width: 8%;">Jenis</th>
               <?php if (canViewHargaBeli()): ?>
               <th class="text-end" style="width: 10%;">Harga Beli</th>
               <?php endif; ?>
               <th class="text-end" style="width: 10%;">Harga Jual</th>
               <th class="text-end" style="width: 8%;">Qty</th>
               <?php if (canViewHargaBeli()): ?>
               <th class="text-end" style="width: 10%;">Subtotal</th>
               <?php endif; ?>
               <th class="text-center" style="width: 7%;">Aksi</th>
             </tr>
           </thead>
          <tbody id="tbodyEditPembelian">
            <tr><td colspan="<?= canViewHargaBeli() ? '10' : '8' ?>" class="text-center text-muted">Memuat...</td></tr>
          </tbody>
          <tfoot>
            <?php if (canViewHargaBeli()): ?>
            <tr>
              <th colspan="7" class="text-end">TOTAL HARGA BELI</th>
              <th class="text-end" id="totalEditPembelian">0</th>
              <th class="text-end">&nbsp;</th>
              <th class="text-end">&nbsp;</th>
            <?php else: ?>
            <tr>
              <th colspan="6" class="text-end">TOTAL HARGA JUAL</th>
              <th class="text-end" id="totalEditPembelian">0</th>
              <th class="text-end">&nbsp;</th>
            <?php endif; ?>
            </tr>
            <tr>
              <th colspan="7" class="text-end">TOTAL QTY</th>
              <th class="text-end" id="totalQtyEditPembelian">0</th>
              <th class="text-end">&nbsp;</th>
              <th class="text-end">&nbsp;</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success btn-sm" id="btnUpdateAll">
          <i class="bi bi-check-all"></i> Update Semua
        </button>
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
          <i class="fas fa-times"></i> Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ===== JS SECTION (autocomplete, kalkulasi, detail) ===== -->
<script>
// Define canViewHargaBeli as a JavaScript constant
const canViewHargaBeli = <?= canViewHargaBeli() ? 'true' : 'false' ?>;

(function() {
  function rupiah(x){ x = Number(x||0); return x.toLocaleString('id-ID'); }
  function rowSubtotal(tr){
    const hargaBeliEl = tr.querySelector('.harga_beli');
    const harga = hargaBeliEl ? Number(hargaBeliEl.value || 0) : 0;
    const qty   = Number(tr.querySelector('.qty')?.value || 0);
    const subtotalEl = tr.querySelector('.subtotal');
    if (subtotalEl) {
      subtotalEl.innerText = rupiah(harga * qty);
    }
  }
  function calcGrand(){
    let total = 0;
    let totalQty = 0;
    document.querySelectorAll('#tbodyItems tr').forEach(tr=>{
      const hargaBeliEl = tr.querySelector('.harga_beli');
      const harga = hargaBeliEl ? Number(hargaBeliEl.value || 0) : 0;
      const qty   = Number(tr.querySelector('.qty')?.value || 0);
      total += harga * qty;
      totalQty += qty;
    });
    const grandTotalEl = document.getElementById('grandTotal');
    if (grandTotalEl) {
      grandTotalEl.innerText = rupiah(total);
    }
    document.getElementById('grandTotalQty').innerText = totalQty.toLocaleString('id-ID');
  }
  function bindRow(tr){
    const inputSelectors = tr.querySelector('.harga_beli') ? '.harga_beli,.qty' : '.qty';
    tr.querySelectorAll(inputSelectors).forEach(inp=>{
      inp.addEventListener('input', ()=>{ rowSubtotal(tr); calcGrand(); });
    });
    tr.querySelector('.btnRemove').addEventListener('click', ()=>{
      if(document.querySelectorAll('#tbodyItems tr').length===1){
        tr.querySelector('.barang_id').value='';
        tr.querySelector('.barang_search').value='';
        tr.querySelector('.sku_supplier').value='';
        tr.querySelector('.selected_info').innerHTML='';
        const hargaBeliEl = tr.querySelector('.harga_beli');
        if (hargaBeliEl) hargaBeliEl.value = 0;
        tr.querySelector('.harga_jual').value=0;
        tr.querySelector('.qty').value=1;
        tr.querySelector('.jenis').value='restok';
        rowSubtotal(tr); calcGrand();
      } else {
        tr.remove(); calcGrand();
      }
    });
    const search = tr.querySelector('.barang_search');
    const box    = tr.querySelector('.search_results');
    search.addEventListener('input', async ()=>{
      const q = search.value.trim();
      if(q.length<2){ box.classList.add('d-none'); box.innerHTML=''; return; }
      try{
        const res = await fetch('<?= site_url('/inventarisasi/pembelian/cari-barang') ?>?keyword='+encodeURIComponent(q));
        const data = await res.json();
        box.innerHTML = '';
        data.forEach(item=>{
          const a = document.createElement('a');
          a.href="#";
          a.className="list-group-item list-group-item-action";
          a.innerHTML = `<div class="d-flex justify-content-between"><div><strong>${item.sku||'-'}</strong> - ${item.nama}</div><small>MSKU: ${item.msku||'-'}</small></div>`;
          a.addEventListener('click', (e)=>{
            e.preventDefault();
            tr.querySelector('.barang_id').value = item.id;
            search.value = (item.sku||'-')+' - '+item.nama;
            tr.querySelector('.sku_supplier').value = item.sku_supplier || '';
            tr.querySelector('.selected_info').innerHTML = `Stok: <strong>${item.stok}</strong> | HJ: ${new Intl.NumberFormat('id-ID').format(item.harga_jual||0)}`;
            box.classList.add('d-none'); box.innerHTML='';
            const hargaBeliEl = tr.querySelector('.harga_beli');
            if(hargaBeliEl && Number(hargaBeliEl.value||0)===0){
              hargaBeliEl.value = item.harga_beli || 0;
            }
            // Auto-fill harga jual always
            tr.querySelector('.harga_jual').value = item.harga_jual || 0;
            rowSubtotal(tr); calcGrand();
          });
          box.appendChild(a);
        });
        box.classList.toggle('d-none', data.length===0);
      }catch(e){ console.error(e); }
    });
    search.addEventListener('blur', ()=>{ setTimeout(()=>{ box.classList.add('d-none'); }, 200); });
  }

  document.querySelectorAll('#tbodyItems tr').forEach(bindRow);
  document.getElementById('btnAddRow').addEventListener('click', ()=>{
    const tbody = document.getElementById('tbodyItems');
    const tr = tbody.querySelector('tr').cloneNode(true);
    tr.querySelector('.barang_id').value='';
    tr.querySelector('.barang_search').value='';
    tr.querySelector('.sku_supplier').value='';
    tr.querySelector('.selected_info').innerHTML='';
    const hargaBeliEl = tr.querySelector('.harga_beli');
    if (hargaBeliEl) hargaBeliEl.value = 0;
    tr.querySelector('.harga_jual').value=0;
    tr.querySelector('.qty').value=1;
    tr.querySelector('.jenis').value='restok';
    const subtotalEl = tr.querySelector('.subtotal');
    if (subtotalEl) subtotalEl.innerText = '0';
    tbody.appendChild(tr);
    bindRow(tr);
  });

  const checkAll = document.getElementById('checkAll');
  if (checkAll) {
    checkAll.addEventListener('change', ()=>{
      document.querySelectorAll('input[name="pembelian_ids[]"]').forEach(cb=> cb.checked = checkAll.checked);
    });
  }
})();

document.getElementById('formPembelian').addEventListener('submit', function(e) {
  let valid = true;
  document.querySelectorAll('#tbodyItems tr').forEach(tr=>{
    if (!tr.querySelector('.barang_id').value) {
      valid = false;
    }
  });
  if (!valid) {
    e.preventDefault();
    alert('Silakan pilih barang dari autocomplete, jangan hanya mengetik.');
  }
});

// 🔹 Load detail via AJAX
document.querySelectorAll('.btnDetail').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id;
    const faktur = btn.dataset.faktur;
    const tanggal = btn.dataset.tanggal;
    const status = btn.dataset.status;

    // Update judul modal
    document.querySelector('#modalDetail .modal-title').innerText = `Detail Pembelian: ${faktur} (${tanggal})`;

    const tbody = document.getElementById('tbodyDetail');

    // Tampilkan loading
    tbody.innerHTML = `<tr><td colspan="10" class="text-center text-muted">Memuat...</td></tr>`;
    
    // Reset totals (check if elements exist - may not exist for non-admin users)
    const totalEl = document.getElementById('totalDetail');
    if (totalEl) {
      totalEl.innerText = '0';
    }
    const totalHargaJualEl = document.getElementById('totalHargaJualDetail');
    if (totalHargaJualEl) {
      totalHargaJualEl.innerText = '0';
    }

    // Store status in modal for later use
    document.getElementById('modalDetail').dataset.pembelianId = id;
    document.getElementById('modalDetail').dataset.status = status;

    try {
      const res = await fetch(`<?= site_url('inventarisasi/pembelian/detail') ?>/${id}`);
      let data;
      try {
        data = await res.json();
      } catch (jsonErr) {
        // If response is not valid JSON, log raw text to console to aid debugging
        try {
          const txt = await res.text();
          console.error('Pembelian detail: invalid JSON response body:', txt);
        } catch (tErr) {
          console.error('Pembelian detail: failed reading response text', tErr);
        }
        throw jsonErr;
      }

      tbody.innerHTML = '';

      // Default permissions
      let canEdit = false;
      const userRole = '<?= session('role') ?: (session('user.role') ?? '') ?>';

      if (!data.detail || data.detail.length === 0) {
        tbody.innerHTML = `<tr><td colspan="10" class="text-center text-muted">Belum ada detail pembelian</td></tr>`;
      } else {
  // Check if user is admin/owner
  canEdit = ['owner', 'admin'].includes(userRole.toLowerCase()) && (status === 'pending' || status === 'disetujui');

        // Group items by MSKU untuk menampilkan tombol upload yang tepat
        const groupedByMsku = {};
        data.detail.forEach(d => {
          const msku = d.msku || d.sku;
          if (!groupedByMsku[msku]) {
            groupedByMsku[msku] = [];
          }
          groupedByMsku[msku].push(d);
        });

        data.detail.forEach(d => {
          let aksiButtons = '';

          // Show Upload Website buttons only for disetujui status
          if (status === 'disetujui') {
            const msku = d.msku || d.sku;
            const groupItems = groupedByMsku[msku];
            const hasMaster = groupItems.some(item => item.jenis_pembelian === 'barang_master_auto');
            const hasVariant = groupItems.some(item => item.jenis_pembelian === 'barang_baru');

            if (d.jenis_pembelian === 'barang_master_auto') {
              // Tombol untuk produk induk
              aksiButtons = `
                <button type="button" class="btn btn-primary btn-upload-woo"
                        style="font-size: 11px; padding: 2px 8px;"
                        data-detail-id="${d.id}"
                        data-jenis="${d.jenis_pembelian}"
                        data-sku="${d.sku}"
                        data-msku="${msku}"
                        data-nama="${d.barang_nama || d.nama_barang}"
                        data-harga="${d.harga_jual || d.harga_beli || 0}"
                        onclick="uploadToWooCommerce(this)">
                  <i class="bi bi-sitemap"></i> Upload Parent
                </button>`;
            } else if (d.jenis_pembelian === 'barang_baru') {
              // Tombol untuk variasi produk
              aksiButtons = `
                <button type="button" class="btn btn-success btn-upload-woo"
                        style="font-size: 11px; padding: 2px 8px;"
                                        data-detail-id="${d.id}"
                        data-jenis="${d.jenis_pembelian}"
                        data-sku="${d.sku}"
                        data-msku="${msku}"
                        data-nama="${d.barang_nama || d.nama_barang}"
                        data-harga="${d.harga_jual || d.harga_beli || 0}"
                        onclick="uploadToWooCommerce(this)">
                  <i class="bi bi-cloud-upload"></i> Upload Variant
                </button>`;

              // Jika belum ada master, tampilkan warning
              if (!hasMaster) {
                aksiButtons += `
                  <small class="text-warning d-block mt-1">
                    <i class="bi bi-exclamation-triangle"></i> Parent belum ada
                  </small>`;
              }
            } else if (d.jenis_pembelian === 'restok') {
              // Tombol untuk restok (update stok existing)
              aksiButtons = `
                <button type="button" class="btn btn-info btn-upload-woo"
                        style="font-size: 11px; padding: 2px 8px;"
                        data-detail-id="${d.id}"
                        data-jenis="${d.jenis_pembelian}"
                        data-sku="${d.sku}"
                        data-msku="${msku}"
                        data-nama="${d.barang_nama || d.nama_barang}"
                        data-harga="${d.harga_jual || d.harga_beli || 0}"
                        onclick="uploadToWooCommerce(this)">
                  <i class="bi bi-plus-circle"></i> Update Stok
                </button>`;
            }
          }

          // Harga Beli column - read-only in detail modal. Editing is done in the separate Edit modal.
          // canViewHargaBeli is already defined at top of script
          const hargaBeliCell = canViewHargaBeli ? `<td class="text-end">Rp ${Number(d.harga_beli || 0).toLocaleString('id-ID')}</td>` : '';
          const subtotalCell = canViewHargaBeli ? `<td class="text-end" data-subtotal="${d.subtotal || 0}">Rp ${Number(d.subtotal || 0).toLocaleString('id-ID')}</td>` : '';

          tbody.innerHTML += `
            <tr data-detail-id="${d.id}">
              <td>${d.sku ?? '-'}</td>
              <td>${d.sku_supplier ?? '-'}</td>
              <td>${d.barang_nama ?? d.nama_barang ?? '-'}</td>
              <td>${d.supplier_nama ?? '-'}</td>
              <td>
                <span class="badge bg-${
                  d.jenis_pembelian === 'restok' ? 'primary' :
                  (d.jenis_pembelian === 'barang_baru' ? 'info' : 'secondary')
                }">${d.jenis_pembelian ?? '-'}</span>
              </td>
              ${hargaBeliCell}
              <td class="text-end">Rp ${Number(d.harga_jual || 0).toLocaleString('id-ID')}</td>
              <td class="text-end">${Number(d.qty || 0).toLocaleString('id-ID')}</td>
              ${subtotalCell}
              <td class="text-center">${aksiButtons}
                <!-- Edit button will be inserted by JS for admin/owner -->
                ${ (function(){
                    try{
                      const userRole = '<?= session('role') ?: (session('user.role') ?? '') ?>'.toLowerCase();
                      if(['owner','admin'].includes(userRole) && status === 'pending'){
                        return ` <button class="btn btn-sm btn-outline-secondary btn-edit-detail" data-detail-id="${d.id}" style="font-size:11px;padding:2px 6px;">Edit</button>`;
                      }
                    }catch(e){ }
                    return '';
                  })()
                }
              </td>
            </tr>`;
        });
      }

      // Update totals - check if elements exist (may not exist for non-admin users)
      const totalEl = document.getElementById('totalDetail');
      if (totalEl) {
        totalEl.innerText = Number(data.total || 0).toLocaleString('id-ID');
      }
      const totalHargaJualEl = document.getElementById('totalHargaJualDetail');
      if (totalHargaJualEl) {
        totalHargaJualEl.innerText = Number(data.total_harga_jual || 0).toLocaleString('id-ID');
      }
      // Total Qty
      const totalQtyEl = document.getElementById('totalQtyDetail');
      if (totalQtyEl) {
        const totalQty = (data.detail || []).reduce((s, it) => s + (Number(it.qty) || 0), 0);
        totalQtyEl.innerText = Number(totalQty).toLocaleString('id-ID');
      }

      // Editing is handled by the separate Edit modal (modalEditDetail). No inline editing in detail modal.

      // Show export template button for all purchases
      document.getElementById('btnExportFdc').style.display = 'inline-block';
      document.getElementById('btnExportFdc').setAttribute('data-pembelian-id', id);

    } catch (e) {
      console.error(e);
      tbody.innerHTML = `<tr><td colspan="10" class="text-center text-danger">Gagal memuat data</td></tr>`;
      document.getElementById('btnExportFdc').style.display = 'inline-block';
    }

    // Set pembelian ID for barcode button
    document.getElementById('btnCetakBarcode').setAttribute('data-pembelian-id', id);

    // Add event listener for barcode button
    const btnCetakBarcode = document.getElementById('btnCetakBarcode');
    if (btnCetakBarcode) {
      btnCetakBarcode.addEventListener('click', function() {
        const pembelianId = this.getAttribute('data-pembelian-id');
        if (pembelianId) {
          window.open('<?= site_url('/inventarisasi/pembelian/cetakBarcodePembelian') ?>/' + pembelianId, '_blank');
        }
      });
    }

    // Tampilkan modal
    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    modal.show();
  });
});

// 🔹 Handler for Edit Pembelian button (separate edit modal for admin/owner)
document.querySelectorAll('.btnEditPembelian').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id;
    const faktur = btn.dataset.faktur;
    const tanggal = btn.dataset.tanggal;
    const status = btn.dataset.status;

    document.querySelector('#modalEditPembelian .modal-title').innerText = `Edit Pembelian: ${faktur} (${tanggal})`;
    const tbody = document.getElementById('tbodyEditPembelian');
    const totalEl = document.getElementById('totalEditPembelian');
    const totalQtyEl = document.getElementById('totalQtyEditPembelian');

    tbody.innerHTML = `<tr><td colspan="${canViewHargaBeli ? '10' : '8'}" class="text-center text-muted">Memuat...</td></tr>`;
    totalEl.innerText = '0';
    totalQtyEl.innerText = '0';

    document.getElementById('modalEditPembelian').dataset.pembelianId = id;
    document.getElementById('modalEditPembelian').dataset.status = status;

    try {
      const res = await fetch(`<?= site_url('inventarisasi/pembelian/detail') ?>/${id}`);
      let data;
      try {
        data = await res.json();
      } catch (jsonErr) {
        try {
          const txt = await res.text();
          console.error('Edit pembelian: invalid JSON response body:', txt);
        } catch (tErr) {
          console.error('Edit pembelian: failed reading response text', tErr);
        }
        throw jsonErr;
      }

      tbody.innerHTML = '';

      // canViewHargaBeli is already defined at top of script
      const colspanCount = canViewHargaBeli ? '10' : '8';
      
      if (!data.detail || data.detail.length === 0) {
        tbody.innerHTML = `<tr><td colspan="${colspanCount}" class="text-center text-muted">Belum ada detail pembelian</td></tr>`;
      } else {
        data.detail.forEach(d => {
          const subtotal = (d.harga_beli || 0) * (d.qty || 0);
          const hargaBeliCell = canViewHargaBeli ? `
              <td class="text-end">
                <input type="number" class="form-control form-control-sm text-end edit-harga-beli" 
                       value="${d.harga_beli || 0}" 
                       data-detail-id="${d.id}" 
                       data-original="${d.harga_beli || 0}"
                       style="width: 100px;">
              </td>` : '';
          const subtotalCell = canViewHargaBeli ? `
              <td class="text-end subtotal-cell" data-subtotal="${subtotal}">Rp ${Number(subtotal).toLocaleString('id-ID')}</td>` : '';
          
          tbody.innerHTML += `
            <tr data-detail-id="${d.id}">
              <td style="word-wrap: break-word;">${d.sku ?? '-'}</td>
              <td style="word-wrap: break-word;">${d.barang_nama ?? d.nama_barang ?? '-'}</td>
              <td style="word-wrap: break-word;">${d.supplier_nama ?? '-'}</td>
              <td style="word-wrap: break-word;">${d.sku_supplier ?? '-'}</td>
              <td>
                <span class="badge bg-${
                  d.jenis_pembelian === 'restok' ? 'primary' :
                  (d.jenis_pembelian === 'barang_baru' ? 'info' : 'secondary')
                }">${d.jenis_pembelian ?? '-'}</span>
              </td>
              ${hargaBeliCell}
              <td class="text-end">
                <input type="number" class="form-control form-control-sm text-end edit-harga-jual" 
                       value="${d.harga_jual || 0}" 
                       data-detail-id="${d.id}" 
                       data-original="${d.harga_jual || 0}"
                       style="width: 100px;">
              </td>
              <td class="text-end">
                <input type="number" class="form-control form-control-sm text-end edit-qty" 
                       value="${d.qty || 0}" 
                       data-detail-id="${d.id}" 
                       data-original="${d.qty || 0}"
                       style="width: 80px;">
              </td>
              ${subtotalCell}
              <td class="text-center">
                <button type="button" class="btn btn-success btn-sm btn-save-detail-edit" data-detail-id="${d.id}">
                  <i class="bi bi-check"></i>
                </button>
                <?php if (hasPermission('delete_pembelian')): ?>
                <button type="button" class="btn btn-danger btn-sm btn-delete-detail-edit" 
                        data-detail-id="${d.id}" 
                        data-barang-id="${d.barang_id || ''}"
                        data-qty="${d.qty || 0}"
                        data-jenis="${d.jenis_pembelian || ''}"
                        data-nama="${d.barang_nama || d.nama_barang || ''}">
                  <i class="bi bi-trash"></i>
                </button>
                <?php endif; ?>
              </td>
            </tr>`;
        });

        // Attach save handlers
        document.querySelectorAll('.btn-save-detail-edit').forEach(saveBtn => {
          saveBtn.addEventListener('click', async function() {
            const detailId = this.dataset.detailId;
            const row = this.closest('tr');
            const hargaBeliEl = row.querySelector('.edit-harga-beli');
            const hargaBeli = hargaBeliEl ? Number(hargaBeliEl.value || 0) : 0;
            const hargaJual = Number(row.querySelector('.edit-harga-jual').value || 0);
            const qty = Number(row.querySelector('.edit-qty').value || 0);

            this.disabled = true;
            this.innerHTML = '<i class="bi bi-hourglass-split"></i>';

            try {
              const response = await fetch('<?= site_url('inventarisasi/pembelian/updateDetail') ?>', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                  detail_id: detailId,
                  harga_beli: hargaBeli,
                  harga_jual: hargaJual,
                  qty: qty
                })
              });

              const result = await response.json();

              if (result.success) {
                // Update subtotal
                const newSubtotal = hargaBeli * qty;
                const subtotalCell = row.querySelector('.subtotal-cell');
                subtotalCell.dataset.subtotal = newSubtotal;
                subtotalCell.innerHTML = `Rp ${newSubtotal.toLocaleString('id-ID')}`;

                // Update original values
                row.querySelector('.edit-harga-beli').dataset.original = hargaBeli;
                row.querySelector('.edit-harga-jual').dataset.original = hargaJual;
                row.querySelector('.edit-qty').dataset.original = qty;

                // Recalculate totals
                let total = 0;
                let totalQty = 0;
                document.querySelectorAll('#tbodyEditPembelian tr').forEach(tr => {
                  const sub = Number(tr.querySelector('.subtotal-cell')?.dataset.subtotal || 0);
                  const q = Number(tr.querySelector('.edit-qty')?.value || 0);
                  total += sub;
                  totalQty += q;
                });
                const totalEl = document.getElementById('totalEditPembelian');
                const totalQtyEl = document.getElementById('totalQtyEditPembelian');
                if (totalEl) {
                  totalEl.innerText = total.toLocaleString('id-ID');
                }
                if (totalQtyEl) {
                  totalQtyEl.innerText = totalQty.toLocaleString('id-ID');
                }

                this.innerHTML = '<i class="bi bi-check text-success"></i>';
                setTimeout(() => {
                  this.innerHTML = '<i class="bi bi-check"></i>';
                }, 2000);
              } else {
                alert('Gagal update: ' + (result.message || 'Unknown error'));
                this.innerHTML = '<i class="bi bi-x text-danger"></i>';
              }
            } catch (error) {
              console.error('Error updating detail:', error);
              alert('Terjadi kesalahan saat update');
              this.innerHTML = '<i class="bi bi-x text-danger"></i>';
            } finally {
              this.disabled = false;
            }
          });
        });
      }

      // Calculate initial totals
      let total = 0;
      let totalQty = 0;
      document.querySelectorAll('#tbodyEditPembelian tr').forEach(tr => {
        const sub = Number(tr.querySelector('.subtotal-cell')?.dataset.subtotal || 0);
        const q = Number(tr.querySelector('.edit-qty')?.value || 0);
        total += sub;
        totalQty += q;
      });
      if (totalEl) {
        totalEl.innerText = total.toLocaleString('id-ID');
      }
      if (totalQtyEl) {
        totalQtyEl.innerText = totalQty.toLocaleString('id-ID');
      }

    } catch (e) {
      console.error(e);
      tbody.innerHTML = `<tr><td colspan="9" class="text-center text-danger">Gagal memuat data</td></tr>`;
    }

    const modal = new bootstrap.Modal(document.getElementById('modalEditPembelian'));
    modal.show();
  });
});

// 🔹 Handler untuk tombol Update Semua
document.getElementById('btnUpdateAll')?.addEventListener('click', async function() {
  const btn = this;
  const rows = document.querySelectorAll('#tbodyEditPembelian tr[data-detail-id]');
  
  if (rows.length === 0) {
    alert('Tidak ada data untuk diupdate');
    return;
  }
  
  if (!confirm(`Update semua ${rows.length} item?`)) {
    return;
  }
  
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Updating...';
  
  let successCount = 0;
  let failCount = 0;
  
  for (const row of rows) {
    const detailId = row.dataset.detailId;
    const hargaBeliEl = row.querySelector('.edit-harga-beli');
    const hargaBeli = hargaBeliEl ? Number(hargaBeliEl.value || 0) : 0;
    const hargaJual = Number(row.querySelector('.edit-harga-jual')?.value || 0);
    const qty = Number(row.querySelector('.edit-qty')?.value || 0);
    
    try {
      const response = await fetch('<?= site_url('inventarisasi/pembelian/updateDetail') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
          detail_id: detailId,
          harga_beli: hargaBeli,
          harga_jual: hargaJual,
          qty: qty
        })
      });
      
      const result = await response.json();
      if (result.success) {
        successCount++;
        // Update subtotal display
        if (canViewHargaBeli) {
          const subtotal = hargaBeli * qty;
          const subtotalCell = row.querySelector('.subtotal-cell');
          if (subtotalCell) {
            subtotalCell.dataset.subtotal = subtotal;
            subtotalCell.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
          }
        }
      } else {
        failCount++;
      }
    } catch (error) {
      console.error('Error updating detail:', detailId, error);
      failCount++;
    }
  }
  
  // Recalculate totals
  let total = 0;
  let totalQty = 0;
  document.querySelectorAll('#tbodyEditPembelian tr').forEach(tr => {
    const sub = Number(tr.querySelector('.subtotal-cell')?.dataset.subtotal || 0);
    const q = Number(tr.querySelector('.edit-qty')?.value || 0);
    total += sub;
    totalQty += q;
  });
  
  const totalEl = document.getElementById('totalEditPembelian');
  const totalQtyEl = document.getElementById('totalQtyEditPembelian');
  if (totalEl) totalEl.innerText = total.toLocaleString('id-ID');
  if (totalQtyEl) totalQtyEl.innerText = totalQty.toLocaleString('id-ID');
  
  btn.disabled = false;
  btn.innerHTML = '<i class="bi bi-check-all"></i> Update Semua';
  
  if (failCount > 0) {
    alert(`Update selesai: ${successCount} berhasil, ${failCount} gagal`);
  } else {
    alert(`✓ Semua ${successCount} item berhasil diupdate!`);
  }
});

// ----- Reset Filter Button Handler -----
document.getElementById('btnResetFilter')?.addEventListener('click', function() {
  window.location.href = '<?= site_url('inventarisasi/pembelian') ?>';
});

// ----- Bulk Verifikasi Handlers -----
// Check All functionality
document.getElementById('checkAll')?.addEventListener('change', function() {
  const checkboxes = document.querySelectorAll('input[name="pembelian_ids[]"]');
  checkboxes.forEach(cb => cb.checked = this.checked);
});

// Form validation before submit
document.getElementById('formBulkVerifikasi')?.addEventListener('submit', function(e) {
  const checkedBoxes = document.querySelectorAll('input[name="pembelian_ids[]"]:checked');
  if (checkedBoxes.length === 0) {
    e.preventDefault();
    alert('Pilih minimal 1 pembelian untuk diverifikasi');
    return false;
  }
  return confirm(`Verifikasi ${checkedBoxes.length} pembelian terpilih?`);
});

// ----- Edit detail modal handlers -----
// Insert edit modal markup at end of body (only once)
(function(){
  if (!document.getElementById('modalEditDetail')) {
    const tpl = `
    <div class="modal fade" id="modalEditDetail" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Detail Pembelian</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="edit_detail_id">
            <div class="mb-2">
              <label class="form-label small">Nama Barang</label>
              <input id="edit_nama_barang" class="form-control form-control-sm">
            </div>
            ${canViewHargaBeli ? `
            <div class="mb-2">
              <label class="form-label small">Harga Beli</label>
              <input id="edit_harga_beli" type="number" class="form-control form-control-sm text-end">
            </div>` : '<input type="hidden" id="edit_harga_beli" value="0">'}
            <div class="mb-2">
              <label class="form-label small">Harga Jual</label>
              <input id="edit_harga_jual" type="number" class="form-control form-control-sm text-end">
            </div>
            <div class="mb-2">
              <label class="form-label small">Qty</label>
              <input id="edit_qty" type="number" class="form-control form-control-sm text-end">
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button id="btnSaveEditDetail" class="btn btn-primary btn-sm">Simpan</button>
          </div>
        </div>
      </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', tpl);

  // Save handler
  document.getElementById('btnSaveEditDetail').addEventListener('click', async function(){
      const id = document.getElementById('edit_detail_id').value;
      const nama = document.getElementById('edit_nama_barang').value;
      const hargaBeli = Number(document.getElementById('edit_harga_beli').value || 0);
      const hargaJual = Number(document.getElementById('edit_harga_jual').value || 0);
      const qty = Number(document.getElementById('edit_qty').value || 0);
      const btn = this; btn.disabled = true;
      try {
        const res = await fetch('<?= site_url('inventarisasi/pembelian/updateDetail') ?>', {
          method: 'POST', headers: {'Content-Type':'application/json','X-Requested-With':'XMLHttpRequest'},
          body: JSON.stringify({detail_id: id, nama_barang: nama, harga_beli: hargaBeli, harga_jual: hargaJual, qty: qty})
        });
        const data = await res.json();
        if (data.success) {
          // Update the row in detail table
          const row = document.querySelector(`#tbodyDetail tr [data-detail-id='${id}']`)?.closest('tr');
          if (row) {
            row.children[2].innerText = nama || row.children[2].innerText; // nama column
            row.children[5].innerHTML = `Rp ${Number(hargaBeli||0).toLocaleString('id-ID')}`;
            row.children[6].innerHTML = `Rp ${Number(hargaJual||0).toLocaleString('id-ID')}`;
            row.children[7].innerText = Number(qty||0).toLocaleString('id-ID');
            const newSubtotal = (hargaBeli||0) * (qty||0);
            const subtotalCell = row.querySelector('[data-subtotal]');
            if (subtotalCell) { subtotalCell.dataset.subtotal = newSubtotal; subtotalCell.innerHTML = `Rp ${newSubtotal.toLocaleString('id-ID')}`; }
            // Recalculate totals
            const totalEl = document.getElementById('totalDetail');
            let total = 0; document.querySelectorAll('[data-subtotal]').forEach(el=> total += Number(el.dataset.subtotal||0));
            totalEl.innerText = total.toLocaleString('id-ID');
            const totalQtyEl = document.getElementById('totalQtyDetail');
            if (totalQtyEl) {
              const totalQty = Array.from(document.querySelectorAll('#tbodyDetail tr')).reduce((s,tr)=> s + (Number(tr.children[7].innerText.replace(/\./g,''))||0),0);
              totalQtyEl.innerText = Number(totalQty).toLocaleString('id-ID');
            }
          }
          bootstrap.Modal.getInstance(document.getElementById('modalEditDetail')).hide();
        } else {
          alert('Gagal menyimpan: ' + (data.message || 'Unknown'));
        }
      } catch (e) {
        console.error(e); alert('Terjadi kesalahan saat menyimpan');
      } finally { btn.disabled = false; }
    });
    // Open edit modal when edit button clicked (delegation)
    document.body.addEventListener('click', function(ev){
      const btn = ev.target.closest('.btn-edit-detail');
      if (!btn) return;
      const id = btn.dataset.detailId;
  // build selector dynamically
      const selector = `#tbodyDetail tr[data-detail-id='${id}']`;
      const r = document.querySelector(selector);
      if (!r) return;
      // Populate modal fields
      document.getElementById('edit_detail_id').value = id;
      document.getElementById('edit_nama_barang').value = r.children[2].innerText.trim();
      // harga beli may be inside input or text
      const hb = r.querySelector('.editable-harga');
      const hargaBeliVal = hb ? hb.value : r.children[5].innerText.replace(/[^0-9]/g,'');
      document.getElementById('edit_harga_beli').value = Number(hargaBeliVal) || 0;
      const hargaJualText = r.children[6].innerText.replace(/[^0-9]/g,'');
      document.getElementById('edit_harga_jual').value = Number(hargaJualText) || 0;
      const qtyText = r.children[7].innerText.replace(/\./g,'').replace(/[^0-9]/g,'');
      document.getElementById('edit_qty').value = Number(qtyText) || 0;
      const mdl = new bootstrap.Modal(document.getElementById('modalEditDetail'));
      mdl.show();
    });
  }
})();

// 🔹 Handler untuk Hapus Item Barang dari Modal Edit (dengan delegation)
<?php if (hasPermission('delete_pembelian')): ?>
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.btn-delete-detail-edit');
  if (!btn) return;
  
  const detailId = btn.dataset.detailId;
  const barangId = btn.dataset.barangId;
  const qty = btn.dataset.qty;
  const jenis = btn.dataset.jenis;
  const nama = btn.dataset.nama;
  const pembelianId = document.getElementById('modalEditPembelian').dataset.pembelianId;
  const status = document.getElementById('modalEditPembelian').dataset.status;
  
  // Use SweetAlert for confirmation
  Swal.fire({
    title: 'Hapus item barang ini?',
    html: `<div class="text-start">
      <p><strong>Nama:</strong> ${nama}</p>
      <p><strong>Qty:</strong> ${qty}</p>
      <p class="text-muted small">Barang akan dihapus dari pembelian dan stok akan disesuaikan.</p>
    </div>`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, Hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (!result.isConfirmed) return;
    
    btn.disabled = true;
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    fetch('<?= site_url('inventarisasi/pembelian/deleteDetail') ?>', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify({
      detail_id: detailId,
      pembelian_id: pembelianId,
      barang_id: barangId,
      qty: qty,
      jenis_pembelian: jenis,
      status_verifikasi: status
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      // Remove row from table
      const row = btn.closest('tr');
      row.remove();
      
      // Recalculate totals
      let total = 0;
      let totalQty = 0;
      document.querySelectorAll('#tbodyEditPembelian tr').forEach(tr => {
        const subtotalCell = tr.querySelector('.subtotal-cell');
        if (subtotalCell) {
          total += Number(subtotalCell.dataset.subtotal || 0);
        }
        const qtyInput = tr.querySelector('.edit-qty');
        if (qtyInput) {
          totalQty += Number(qtyInput.value || 0);
        }
      });
      
      const totalEl = document.getElementById('totalEditPembelian');
      const totalQtyEl = document.getElementById('totalQtyEditPembelian');
      if (totalEl) totalEl.innerText = total.toLocaleString('id-ID');
      if (totalQtyEl) totalQtyEl.innerText = totalQty.toLocaleString('id-ID');
      
      // Show empty message if no items left
      if (document.querySelectorAll('#tbodyEditPembelian tr').length === 0) {
        document.getElementById('tbodyEditPembelian').innerHTML = 
          '<tr><td colspan="<?= canViewHargaBeli() ? '9' : '7' ?>" class="text-center text-muted">Tidak ada item</td></tr>';
      }
      
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: data.message || 'Item berhasil dihapus dan stok telah disesuaikan',
        timer: 2000,
        showConfirmButton: false
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: data.message || 'Unknown error'
      });
      btn.disabled = false;
      btn.innerHTML = originalHTML;
    }
  })
  .catch(err => {
    console.error(err);
    Swal.fire({
      icon: 'error',
      title: 'Error!',
      text: 'Terjadi kesalahan saat menghapus item'
    });
    btn.disabled = false;
    btn.innerHTML = originalHTML;
  });
  });
});
<?php endif; ?>

// 🔹 Test WooCommerce API - Event listener untuk modal
document.addEventListener('DOMContentLoaded', function() {
  document.getElementById('btnTestWooCommerce').addEventListener('click', async () => {
    const button = document.getElementById('btnTestWooCommerce');
    const originalText = button.innerHTML;

    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing...';

    try {
      const response = await fetch('<?= site_url('inventarisasi/pembelian/testWooCommerceAPI') ?>');
      const result = await response.json();

      if (result.success) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'API Test Berhasil!',
            html: `
              <div class="text-start">
                <p><strong>Status:</strong> ${result.status}</p>
                <p><strong>Response:</strong></p>
                <pre class="bg-light p-2 rounded small">${JSON.stringify(result.response, null, 2)}</pre>
              </div>
            `,
            icon: 'success',
            width: '600px'
          });
        } else {
          alert('API Test Berhasil! Status: ' + result.status);
        }
      } else {
        throw new Error(result.error || 'API test failed');
      }

    } catch (error) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: 'API Test Gagal',
          text: error.message,
          icon: 'error'
        });
      } else {
        alert('API Test Gagal: ' + error.message);
      }
    } finally {
      button.disabled = false;
      button.innerHTML = originalText;
    }
  });
});

// Perbaikan fungsi JavaScript untuk Upload to WooCommerce
async function uploadToWooCommerce(button) {
  const detailId = button.dataset.detailId;
  const jenis = button.dataset.jenis;
  const sku = button.dataset.sku;
  const msku = button.dataset.msku;
  const nama = button.dataset.nama;
  const harga = button.dataset.harga;

  // Log data untuk debugging
  console.log('Upload data:', { detailId, jenis, sku, msku, nama, harga });

  // Validasi data
  if (!detailId || !jenis || !sku || !nama) {
    alert('Data tidak lengkap. Pastikan semua field terisi.');
    return;
  }

  // Validasi untuk variasi: pastikan parent sudah ada
  if (jenis === 'barang_baru') {
    const result = await Swal.fire({
      title: 'Upload Variasi Produk',
      html: `
        <div class="text-start">
          <p><strong>Produk:</strong> ${nama}</p>
          <p><strong>Jenis:</strong> Variasi Produk</p>
          <p class="text-warning mt-3">
            <i class="fas fa-exclamation-triangle"></i>
            Pastikan produk induk (parent) sudah dibuat terlebih dahulu.
          </p>
        </div>
      `,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="fas fa-cloud-upload-alt"></i> Ya, Upload Variasi',
      cancelButtonText: 'Batal'
    });
    if (!result.isConfirmed) return;
  } else if (jenis === 'barang_master_auto') {
    const result = await Swal.fire({
      title: 'Upload Produk Induk',
      html: `
        <div class="text-start">
          <p><strong>Produk:</strong> ${nama}</p>
          <p><strong>Jenis:</strong> Produk Induk (Parent)</p>
          <p class="text-info mt-3">
            <i class="fas fa-info-circle"></i>
            Produk ini akan menjadi parent untuk variasi-variasinya.
          </p>
        </div>
      `,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#007bff',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="fas fa-sitemap"></i> Ya, Upload Parent',
      cancelButtonText: 'Batal'
    });
    if (!result.isConfirmed) return;
  } else if (jenis === 'restok') {
    const result = await Swal.fire({
      title: 'Update Stok Produk',
      html: `
        <div class="text-start">
          <p><strong>Produk:</strong> ${nama}</p>
          <p><strong>Jenis:</strong> Update Stok</p>
          <p class="text-success mt-3">
            <i class="fas fa-plus-circle"></i>
            Stok akan ditambahkan ke produk yang sudah ada di WooCommerce.
          </p>
        </div>
      `,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#17a2b8',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="fas fa-plus-circle"></i> Ya, Update Stok',
      cancelButtonText: 'Batal'
    });
    if (!result.isConfirmed) return;
  }

  // Disable button and show loading
  button.disabled = true;
  const originalText = button.innerHTML;
  button.innerHTML = '<i class="bi bi-hourglass-split"></i> Uploading...';

  try {
    // Ambil CSRF token jika ada
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    const headers = {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    };
    
    if (csrfToken) {
      headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
    }

    const requestBody = {
      detail_id: detailId,
      jenis: jenis,
      sku: sku,
      msku: msku,
      nama: nama,
      harga: parseFloat(harga) || 0
    };

    console.log('Sending request:', requestBody);

    const response = await fetch('<?= site_url('inventarisasi/pembelian/uploadToWooCommerce') ?>', {
      method: 'POST',
      headers: headers,
      body: JSON.stringify(requestBody)
    });

    console.log('Response status:', response.status);
    console.log('Response headers:', response.headers);

    const result = await response.json();
    console.log('Response data:', result);

    if (result.success) {
      button.className = 'btn btn-sm btn-success';
      button.innerHTML = '<i class="bi bi-check-circle"></i> Uploaded';
      button.disabled = true;

      // Show success message with Swal
      await Swal.fire({
        title: 'Upload Berhasil! 🎉',
        html: `
          <div class="text-start">
            <p class="mb-2"><strong>${result.message}</strong></p>
            <p class="text-success mb-0">
              <i class="fas fa-check-circle"></i>
              Produk telah berhasil diupload ke WooCommerce
            </p>
          </div>
        `,
        icon: 'success',
        timer: 4000,
        showConfirmButton: false,
        customClass: {
          popup: 'animated fadeInDown'
        }
      });
    } else {
      throw new Error(result.message || 'Upload gagal');
    }

  } catch (error) {
    console.error('Upload error:', error);

    // Reset button
    button.disabled = false;
    button.innerHTML = originalText;

    // Show error message with Swal
    const errorMessage = error.message || 'Terjadi kesalahan saat upload';

    await Swal.fire({
      title: 'Upload Gagal ❌',
      html: `
        <div class="text-start">
          <p class="text-danger mb-2"><strong>Error:</strong> ${errorMessage}</p>
          <p class="text-muted mb-0">
            <small>
              <i class="fas fa-info-circle"></i>
              Periksa console browser untuk detail lebih lanjut atau coba lagi.
            </small>
          </p>
        </div>
      `,
      icon: 'error',
      confirmButtonText: 'Tutup',
      customClass: {
        popup: 'animated shake'
      }
    });
  }
}

// Debug JavaScript untuk WooCommerce Testing

// Enhanced Test Functions
document.addEventListener('DOMContentLoaded', function() {
  // Replace original test button functionality
  const testButton = document.getElementById('btnTestWooCommerce');
  if (testButton) {
    // Remove existing listeners and add our debug version
    testButton.replaceWith(testButton.cloneNode(true));
    const newTestButton = document.getElementById('btnTestWooCommerce');
    
    newTestButton.addEventListener('click', async () => {
      await runComprehensiveDebug();
    });
  }
});

async function runComprehensiveDebug() {
  const button = document.getElementById('btnTestWooCommerce');
  const originalText = button.innerHTML;

  try {
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-cog fa-spin"></i> Running Debug Tests...';
    
    // Step 1: Basic Connection Test
    button.innerHTML = '<i class="fas fa-wifi fa-spin"></i> Testing Basic Connection...';
    const basicTest = await testBasicConnection();
    
    // Step 2: Authentication Debug
    button.innerHTML = '<i class="fas fa-key fa-spin"></i> Debug Authentication...';
    const authDebug = await debugAuthentication();
    
    // Step 3: Known Good Credentials Test
    button.innerHTML = '<i class="fas fa-shield-alt fa-spin"></i> Testing Known Credentials...';
    const knownTest = await testKnownCredentials();
    
    // Show comprehensive results
    showDebugResults({
      basicConnection: basicTest,
      authenticationDebug: authDebug,
      knownCredentials: knownTest
    });
    
    // Update button based on results
    const hasAnySuccess = checkForAnySuccess(basicTest, authDebug, knownTest);
    if (hasAnySuccess) {
      button.className = 'btn btn-success';
      button.innerHTML = '<i class="fas fa-check-circle"></i> Some Tests Passed';
    } else {
      button.className = 'btn btn-danger';
      button.innerHTML = '<i class="fas fa-exclamation-triangle"></i> All Tests Failed';
    }
    
  } catch (error) {
    console.error('Debug test error:', error);
    button.className = 'btn btn-danger';
    button.innerHTML = '<i class="fas fa-times-circle"></i> Debug Failed';
    
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Debug Error',
        text: error.message,
        icon: 'error'
      });
    }
  } finally {
    setTimeout(() => {
      button.disabled = false;
    }, 3000);
  }
}

async function testBasicConnection() {
   try {
     console.log('Testing basic connection...');
     const response = await fetch('<?= site_url('inventarisasi/pembelian/debugWooCommerceAuth') ?>', {
       method: 'GET',
       headers: {
         'Content-Type': 'application/json',
         'X-Requested-With': 'XMLHttpRequest'
       }
     });

     if (!response.ok) {
       throw new Error(`HTTP ${response.status}: ${response.statusText}`);
     }

     const result = await response.json();
     console.log('Basic connection result:', result);

     // Check if we got a valid response
     if (result && typeof result === 'object') {
       return {
         success: true,
         tests: result.debug_results || [],
         message: 'Connection successful'
       };
     } else {
       return { success: false, error: 'Invalid response format' };
     }
   } catch (error) {
     console.error('Basic connection test failed:', error);
     return {
       success: false,
       error: error.message || 'Unknown error occurred',
       details: error.toString()
     };
   }
 }

async function debugAuthentication() {
  try {
    console.log('Debug authentication...');
    const response = await fetch('<?= site_url('inventarisasi/pembelian/debugWooCommerceAuth') ?>', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    
    const result = await response.json();
    console.log('Auth debug result:', result);
    return result;
  } catch (error) {
    console.error('Auth debug failed:', error);
    return { success: false, error: error.message };
  }
}

async function testKnownCredentials() {
   try {
     console.log('Testing known credentials...');

     // First try to get a list of products to find a valid ID
     const listResponse = await fetch('<?= site_url('inventarisasi/pembelian/testWooCommerceAPI') ?>', {
       method: 'GET',
       headers: {
         'Content-Type': 'application/json',
         'X-Requested-With': 'XMLHttpRequest'
       }
     });

     if (!listResponse.ok) {
       throw new Error(`Failed to get product list: HTTP ${listResponse.status}`);
     }

     const listResult = await listResponse.json();
     console.log('Product list result:', listResult);

     if (listResult.success && listResult.tests && listResult.tests.query_auth && listResult.tests.query_auth.status === 200) {
       return {
         success: true,
         message: 'Successfully retrieved products list',
         product_count: listResult.tests.query_auth.product_count || 0
       };
     } else {
       // If we can't get products, at least the auth test passed
       return {
         success: listResult.success || false,
         message: listResult.overall_status || 'Auth test completed',
         details: listResult
       };
     }
   } catch (error) {
     console.error('Known credentials test failed:', error);
     return {
       success: false,
       error: error.message || 'Failed to test credentials',
       details: error.toString()
     };
   }
 }

function checkForAnySuccess(basicTest, authDebug, knownTest) {
  if (basicTest.success) return true;
  if (authDebug.working_methods && authDebug.working_methods.length > 0) return true;
  if (knownTest.success) return true;
  return false;
}

function showDebugResults(results) {
  if (typeof Swal === 'undefined') {
    // Fallback untuk browser tanpa SweetAlert
    let message = 'DEBUG RESULTS:\n\n';
    message += 'Basic Connection: ' + (results.basicConnection.success ? 'SUCCESS' : 'FAILED') + '\n';
    message += 'Authentication Debug: ' + (results.authenticationDebug.working_methods?.length > 0 ? 'SOME SUCCESS' : 'FAILED') + '\n';
    message += 'Known Credentials: ' + (results.knownCredentials.success ? 'SUCCESS' : 'FAILED') + '\n';
    alert(message);
    return;
  }

  let html = '<div class="text-start">';
  
  // Basic Connection Results
  html += '<h6 class="border-bottom pb-2">🌐 Basic Connection Test</h6>';
  if (results.basicConnection.success) {
    html += '<p class="text-success"><i class="fas fa-check"></i> WooCommerce API accessible</p>';
    if (results.basicConnection.tests) {
      html += '<ul class="small">';
      for (const [method, result] of Object.entries(results.basicConnection.tests)) {
        const icon = result.success ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>';
        const statusText = result.success ? 'Working' : `Failed (${result.status})`;
        html += `<li>${icon} ${method}: ${statusText}</li>`;
      }
      html += '</ul>';
    }
  } else {
    html += '<p class="text-danger"><i class="fas fa-times"></i> Connection failed</p>';
    html += `<p class="small text-muted">Error: ${results.basicConnection.error || 'Unknown error'}</p>`;
    if (results.basicConnection.details) {
      html += `<p class="small text-muted">Details: ${results.basicConnection.details}</p>`;
    }
  }

  // Authentication Debug Results
  html += '<h6 class="border-bottom pb-2 mt-4">🔐 Authentication Debug</h6>';
  if (results.authenticationDebug.working_methods?.length > 0) {
    html += `<p class="text-success"><i class="fas fa-check"></i> Working methods: ${results.authenticationDebug.working_methods.join(', ')}</p>`;
  } else {
    html += '<p class="text-danger"><i class="fas fa-times"></i> No working authentication methods</p>';
  }

  if (results.authenticationDebug.debug_results) {
    html += '<details class="mt-2"><summary class="small text-muted">Show detailed results</summary>';
    html += '<ul class="small mt-2">';
    for (const [method, result] of Object.entries(results.authenticationDebug.debug_results)) {
      const icon = result.success ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>';
      html += `<li>${icon} <strong>${method}:</strong> ${result.message} (Status: ${result.status})</li>`;
    }
    html += '</ul></details>';
  }

  // Known Credentials Test
  html += '<h6 class="border-bottom pb-2 mt-4">✅ API Functionality Test</h6>';
  if (results.knownCredentials.success) {
    html += '<p class="text-success"><i class="fas fa-check"></i> API working correctly</p>';
    if (results.knownCredentials.product_count !== undefined) {
      html += `<p class="small">Found ${results.knownCredentials.product_count} products in store</p>`;
    }
    if (results.knownCredentials.message) {
      html += `<p class="small text-muted">${results.knownCredentials.message}</p>`;
    }
  } else {
    html += '<p class="text-danger"><i class="fas fa-times"></i> API test failed</p>';
    html += `<p class="small text-muted">Error: ${results.knownCredentials.error || 'Unknown error'}</p>`;
    if (results.knownCredentials.details) {
      html += `<p class="small text-muted">Details: ${results.knownCredentials.details}</p>`;
    }
  }

  // Recommendations
  html += '<h6 class="border-bottom pb-2 mt-4">💡 Recommendations</h6>';

  const hasAnySuccess = results.basicConnection.success || results.knownCredentials.success;

  if (hasAnySuccess) {
    html += '<p class="text-success">✅ WooCommerce API is working! You can now upload products.</p>';
    html += '<p class="small">Available actions:</p>';
    html += '<ul class="small">';
    html += '<li>Upload parent products (barang_master_auto)</li>';
    html += '<li>Upload product variants (barang_baru)</li>';
    html += '<li>Update existing product stock (restok)</li>';
    html += '</ul>';
  } else {
    html += '<p class="text-danger">❌ WooCommerce API connection issues detected</p>';
    html += '<p class="small">Troubleshooting steps:</p>';
    html += '<ul class="small">';
    html += '<li>Verify WooCommerce REST API is enabled in WordPress</li>';
    html += '<li>Check Consumer Key and Secret are correct</li>';
    html += '<li>Ensure API permissions include read/write access</li>';
    html += '<li>Test with a simple REST client like Postman</li>';
    html += '<li>Check server firewall and SSL settings</li>';
    html += '</ul>';
  }

  html += '</div>';

  Swal.fire({
    title: 'WooCommerce Debug Results',
    html: html,
    icon: results.knownCredentials.success ? 'info' : 'warning',
    width: '800px',
    showConfirmButton: true,
    confirmButtonText: 'Got it!',
    customClass: {
      content: 'text-left'
    }
  });
}

// Enhanced upload function dengan lebih detail debugging
async function uploadToWooCommerceDebug(button) {
  const detailId = button.dataset.detailId;
  const jenis = button.dataset.jenis;
  const sku = button.dataset.sku;
  const msku = button.dataset.msku;
  const nama = button.dataset.nama;
  const harga = button.dataset.harga;

  console.log('Upload Debug - Data:', { detailId, jenis, sku, msku, nama, harga });

  if (!detailId || !jenis || !sku || !nama) {
    alert('Data tidak lengkap. Pastikan semua field terisi.');
    return;
  }

  button.disabled = true;
  const originalText = button.innerHTML;
  button.innerHTML = '<i class="bi bi-hourglass-split"></i> Debugging Upload...';

  try {
    // Step 1: Quick debug test
    console.log('Step 1: Running quick debug test...');
    button.innerHTML = '<i class="bi bi-bug"></i> Debug Test...';
    
    const debugResult = await testKnownCredentials();
    if (!debugResult.success) {
      throw new Error('Pre-upload debug failed: ' + (debugResult.error || 'API not accessible'));
    }
    
    console.log('Debug test passed, proceeding with upload...');

    // Step 2: Actual upload
    button.innerHTML = '<i class="bi bi-cloud-upload"></i> Uploading...';
    
    const requestBody = {
      detail_id: detailId,
      jenis: jenis,
      sku: sku,
      msku: msku,
      nama: nama,
      harga: parseFloat(harga) || 0
    };

    console.log('Sending upload request:', requestBody);

    const response = await fetch('<?= site_url('inventarisasi/pembelian/uploadToWooCommerce') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(requestBody)
    });

    console.log('Upload response status:', response.status);
    console.log('Upload response headers:', response.headers);

    const result = await response.json();
    console.log('Upload result:', result);

    if (result.success) {
      button.className = 'btn btn-sm btn-success';
      button.innerHTML = '<i class="bi bi-check-circle"></i> Uploaded';
      button.disabled = true;

      if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: 'Upload Berhasil!',
          text: result.message,
          icon: 'success',
          timer: 3000
        });
      } else {
        alert('Upload berhasil: ' + result.message);
      }
    } else {
      throw new Error(result.message || 'Upload gagal');
    }

  } catch (error) {
    console.error('Upload debug error:', error);

    button.disabled = false;
    button.innerHTML = originalText;

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Upload Gagal',
        html: `
          <div class="text-start">
            <p class="text-danger"><strong>Error:</strong> ${error.message}</p>
            <hr>
            <p><strong>Debug Info:</strong></p>
            <ul>
              <li>Check browser console for detailed logs</li>
              <li>Try running "Test WooCommerce API" first</li>
              <li>Verify internet connection is stable</li>
            </ul>
          </div>
        `,
        icon: 'error',
        showConfirmButton: true
      });
    } else {
      alert('Upload gagal: ' + error.message);
    }
  }
}

// Replace original upload function untuk testing
// Uncomment this line to use debug version instead of original
// window.uploadToWooCommerce = uploadToWooCommerceDebug;
</script>

<!-- Modal Import Pembelian -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= site_url('inventarisasi/pembelian/import') ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">Import Data Pembelian Historis</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="file_import" class="form-label">Upload file Excel (.xlsx) dengan data pembelian historis/lama.</label>
          <a href="/inventarisasi/pembelian/template" class="fw-bold">Download template</a>
          <input type="file" name="file_import" id="file_import" class="form-control" accept=".xlsx" required>
        </div>
        <div class="alert alert-info">
          <h6><i class="bi bi-info-circle"></i> Format File:</h6>
          <small>
            <strong>Kolom yang wajib:</strong><br>
            • Tanggal (YYYY-MM-DD atau DD/MM/YYYY)<br>
            • No Faktur<br>
            • Nama Barang<br>
            • Qty (angka)<br>
            • Harga Beli (angka)<br><br>

            <strong>Kolom opsional:</strong><br>
            • Nama/ID Supplier (bisa nama supplier atau ID supplier)<br>
            • Jenis Pembelian (restok/barang_baru)<br>
            • SKU Barang<br>
            • SKU Supplier<br>
            • Catatan<br><br>
            <strong>Status:</strong> Import langsung disetujui dan masuk ke riwayat pembelian
          </small>
        </div>
        <div class="alert alert-warning">
          <h6><i class="bi bi-exclamation-triangle"></i> Catatan Penting:</h6>
          <small>
            • <strong>Historical Reference</strong>: Import untuk data lama, tidak terhubung dengan data barang saat ini<br>
            • <strong>Tidak Ada Barang Link</strong>: Data barang hanya disimpan sebagai teks, tidak dibuat di inventory<br>
            • <strong>Supplier</strong>: Bisa diisi dengan nama supplier atau ID supplier (angka)<br>
            • Jika No Faktur sudah ada, data akan ditambahkan ke pembelian tersebut<br>
            • <strong>Tidak mempengaruhi stok</strong> atau data inventory sama sekali
          </small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Import</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
