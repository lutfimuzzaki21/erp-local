<?php if(empty($refunds)): ?>
  <div class="alert alert-warning mb-0">
    Tidak ada refund completed pada tanggal <?= esc($tanggal) ?>.
  </div>
<?php else: ?>
  <div class="mb-3">
    <form id="formSelectRefundDates" method="post" action="<?= site_url('/inventarisasi/return/masukSemuaRefundWoo') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="tanggal_filter" value="<?= esc($tanggal) ?>">
      <div class="table-responsive mb-3">
        <table class="table table-bordered table-sm align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>Order ID</th>
              <th>Refund ID</th>
              <th>Tanggal Filter</th>
              <th class="text-danger">Tanggal Retur*</th>
              <th>Total Refund</th>
              <th>Item Refund</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($refunds as $r): ?>
              <tr>
                <td><?= esc($r['order_id']) ?></td>
                <td><?= esc($r['refund_id']) ?></td>
                <td><?= esc($tanggal) ?></td>
                <td>
                  <input type="date" 
                         name="dates[<?= esc($r['order_id']) ?>]" 
                         class="form-control form-control-sm" 
                         value="<?= esc($tanggal) ?>" 
                         required>
                </td>
                <td class="text-end">Rp <?= number_format($r['total'],0,',','.') ?></td>
            <td>
              <div class="table-responsive">
                <table class="table table-sm table-striped table-bordered mb-0" style="font-size: 0.875rem;">
                  <thead class="table-secondary">
                    <tr>
                      <th class="text-center">Produk</th>
                      <th class="text-center">SKU</th>
                      <th class="text-center">Qty Refund</th>
                      <th class="text-center">Harga Satuan</th>
                      <th class="text-center">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      foreach($r['line_items'] as $item):
                        $sku = $item['sku'] ?? '';
                        $nama = $item['name'] ?? '';
                        $qty = intval($item['quantity'] ?? 0);
                        $harga = floatval($item['price'] ?? 0);
                        $total = floatval($item['total'] ?? 0);
                    ?>
                      <tr>
                        <td class="fw-semibold text-dark"><?= esc($nama) ?></td>
                        <td class="text-center"><code><?= esc($sku) ?></code></td>
                        <td class="text-center"><span class="badge bg-danger text-white border"><?= $qty ?></span></td>
                        <td class="text-end">Rp <?= number_format($harga,0,',','.') ?></td>
                        <td class="text-end text-danger fw-semibold">Rp <?= number_format($total,0,',','.') ?></td>
                      </tr>
                    <?php endforeach ?>
                  </tbody>
                  <tfoot class="table-light border-top">
                    <tr>
                      <td colspan="4" class="text-end fw-semibold text-dark">Total Refund:</td>
                      <td class="text-end fw-semibold text-danger">
                        Rp <?= number_format(array_sum(array_map(function($item){ return floatval($item['total'] ?? 0); }, $r['line_items'])), 0, ',', '.') ?>
                      </td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </td>
          </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
      
      <div class="alert alert-info mb-3" role="alert">
        <i class="bi bi-info-circle"></i>
        <strong>Instruksi:</strong> Silakan pilih tanggal retur yang tepat untuk setiap Order ID. Tanggal yang berbeda diizinkan untuk setiap order.
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-success">
          <i class="bi bi-arrow-return-left"></i> Masukan Semua Retur
        </button>
      </div>
    </form>
  </div>
<?php endif; ?>