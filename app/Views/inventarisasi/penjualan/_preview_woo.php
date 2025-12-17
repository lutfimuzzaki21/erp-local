<?php if(empty($orders)): ?>
  <div class="alert alert-warning mb-0">
    Tidak ada order completed pada tanggal <?= esc($tanggal) ?>.
  </div>
<?php else: ?>
  <div class="mb-3 text-end">
    <a href="<?= site_url('/inventarisasi/penjualan/masukSemuaWoo?tanggal='.$tanggal) ?>"
       class="btn btn-success">
      <i class="bi bi-cart-plus"></i> Masukkan Semua ke Keranjang
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-sm align-middle">
      <thead class="table-dark text-center">
        <tr>
          <th>Order ID</th>
          <th>Tanggal</th>
          <th>Pelanggan</th>
          <th>Total</th>
          <th>Item</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($orders as $o): ?>
          <tr>
            <td><?= esc($o['id']) ?></td>
            <td><?= date('Y-m-d H:i', strtotime($o['date_created'])) ?></td>
            <td><?= esc($o['billing']['first_name'].' '.$o['billing']['last_name']) ?></td>
            <td class="text-end"><?= number_format($o['total'],0,',','.') ?></td>
            <td>
              <div class="table-responsive">
                <table class="table table-sm table-striped table-bordered mb-0" style="font-size: 0.875rem;">
                  <thead class="table-secondary">
                    <tr>
                      <th class="text-center">Produk</th>
                      <th class="text-center">Harga Jual</th>
                      <th class="text-center">Qty</th>
                      <th class="text-center">Diskon</th>
                      <th class="text-center">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      foreach($o['line_items'] as $item):
                        $sku = $item['sku'] ?? '';
                        $qty = intval($item['quantity'] ?? 0);
                        
                        // Harga asli per item (sebelum diskon) dari subtotal / qty
                        $subtotalBeforeDiscount = floatval($item['subtotal'] ?? 0);
                        $harga_jual = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                        
                        // Subtotal setelah diskon dari total
                        $subtotalAfterDiscount = floatval($item['total'] ?? 0);
                        
                        // Diskon total untuk item ini
                        $diskon_total = $subtotalBeforeDiscount - $subtotalAfterDiscount;
                    ?>
                      <tr>
                        <td class="fw-semibold text-dark"><?= esc($item['name']) ?></td>
                        <td class="text-end text-success">Rp <?= number_format($harga_jual,0,',','.') ?></td>
                        <td class="text-center"><span class="badge bg-light text-dark border"><?= $qty ?></span></td>
                        <td class="text-end text-muted">Rp <?= number_format($diskon_total,0,',','.') ?></td>
                        <td class="text-end text-primary fw-semibold">Rp <?= number_format($subtotalAfterDiscount,0,',','.') ?></td>
                      </tr>
                    <?php endforeach ?>
                  </tbody>
                  <tfoot class="table-light border-top">
                    <tr>
                      <td colspan="4" class="text-end fw-semibold text-dark">Total Order:</td>
                      <td class="text-end fw-semibold text-dark">
                        Rp <?= number_format(array_sum(array_map(function($item){ return floatval($item['total'] ?? 0) * intval($item['quantity'] ?? 0); }, $o['line_items'])), 0, ',', '.') ?>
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
<?php endif; ?>
