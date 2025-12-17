<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-4">Database Master</h2>
  <p class="text-muted mb-4">Referensi semua data master dengan ID database.</p>

  <div class="accordion" id="masterDataAccordion">

    <!-- Kategori -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#kategori" aria-expanded="false" aria-controls="kategori">
          <i class="bi bi-tags me-2"></i> Kategori (<?= count($kategori ?? []) ?>)
        </button>
      </h2>
      <div id="kategori" class="accordion-collapse collapse <?= ($active_accordion ?? null) === 'kategori' ? 'show' : '' ?>" data-bs-parent="#masterDataAccordion">
        <div class="accordion-body">
          <!-- Search Input -->
          <div class="mb-3">
            <div class="input-group" style="max-width: 400px;">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" id="search_kategori" class="form-control" placeholder="Cari kategori..." value="<?= esc($search_kategori ?? '') ?>" autocomplete="off">
              <?php if (!empty($search_kategori)): ?>
                <button type="button" class="btn btn-outline-secondary" onclick="clearSearch('search_kategori')">
                  <i class="bi bi-x"></i>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nama</th>
                  <th>WooCommerce ID</th>
                  <th>Kode FDC</th>
                  <th>Kode BigSeller</th>
                  <th>Kode TikTok</th>
                  <th>Kode Shopee</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($kategori ?? [] as $item): ?>
                <tr>
                  <td class="fw-bold"><?= esc($item['id']) ?></td>
                  <td><?= esc($item['nama']) ?></td>
                  <td><?= esc($item['woocommerce_id'] ?? '-') ?></td>
                  <td><?= esc($item['kode_fdc'] ?? '-') ?></td>
                  <td><?= esc($item['kode_bigseller'] ?? '-') ?></td>
                  <td><?= esc($item['kode_tiktok'] ?? '-') ?></td>
                  <td><?= esc($item['kode_shopee'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($kategori)): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted">Tidak ada data yang ditemukan</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Jenis -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#jenis" aria-expanded="false" aria-controls="jenis">
          <i class="bi bi-collection me-2"></i> Jenis (<?= count($jenis ?? []) ?>)
        </button>
      </h2>
      <div id="jenis" class="accordion-collapse collapse <?= ($active_accordion ?? 'kategori') === 'jenis' ? 'show' : '' ?>" data-bs-parent="#masterDataAccordion">
        <div class="accordion-body">
          <!-- Search Input -->
          <div class="mb-3">
            <div class="input-group" style="max-width: 400px;">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" id="search_jenis" class="form-control" placeholder="Cari jenis..." value="<?= esc($search_jenis ?? '') ?>" autocomplete="off">
              <?php if (!empty($search_jenis)): ?>
                <button type="button" class="btn btn-outline-secondary" onclick="clearSearch('search_jenis')">
                  <i class="bi bi-x"></i>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nama</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($jenis ?? [] as $item): ?>
                <tr>
                  <td class="fw-bold"><?= esc($item['id']) ?></td>
                  <td><?= esc($item['nama']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($jenis)): ?>
                <tr>
                  <td colspan="2" class="text-center text-muted">Tidak ada data yang ditemukan</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Warna -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#warna" aria-expanded="false" aria-controls="warna">
          <i class="bi bi-palette me-2"></i> Warna (<?= count($warna ?? []) ?>)
        </button>
      </h2>
      <div id="warna" class="accordion-collapse collapse <?= ($active_accordion ?? 'kategori') === 'warna' ? 'show' : '' ?>" data-bs-parent="#masterDataAccordion">
        <div class="accordion-body">
          <!-- Search Input -->
          <div class="mb-3">
            <div class="input-group" style="max-width: 400px;">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" id="search_warna" class="form-control" placeholder="Cari warna atau kode hex..." value="<?= esc($search_warna ?? '') ?>" autocomplete="off">
              <?php if (!empty($search_warna)): ?>
                <button type="button" class="btn btn-outline-secondary" onclick="clearSearch('search_warna')">
                  <i class="bi bi-x"></i>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nama</th>
                  <th>Kode Hex</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($warna ?? [] as $item): ?>
                <tr>
                  <td class="fw-bold"><?= esc($item['id']) ?></td>
                  <td><?= esc($item['nama']) ?></td>
                  <td>
                    <?php if ($item['kode_hex']): ?>
                      <span class="badge" style="background-color: <?= esc($item['kode_hex']) ?>; color: #<?= esc($item['kode_hex']) ?>; border: 1px solid #ccc;">
                        <?= esc($item['kode_hex']) ?>
                      </span>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($warna)): ?>
                <tr>
                  <td colspan="3" class="text-center text-muted">Tidak ada data yang ditemukan</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Ukuran -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ukuran" aria-expanded="false" aria-controls="ukuran">
          <i class="bi bi-aspect-ratio me-2"></i> Ukuran (<?= count($ukuran ?? []) ?>)
        </button>
      </h2>
      <div id="ukuran" class="accordion-collapse collapse <?= ($active_accordion ?? 'kategori') === 'ukuran' ? 'show' : '' ?>" data-bs-parent="#masterDataAccordion">
        <div class="accordion-body">
          <!-- Search Input -->
          <div class="mb-3">
            <div class="input-group" style="max-width: 400px;">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" id="search_ukuran" class="form-control" placeholder="Cari ukuran..." value="<?= esc($search_ukuran ?? '') ?>" autocomplete="off">
              <?php if (!empty($search_ukuran)): ?>
                <button type="button" class="btn btn-outline-secondary" onclick="clearSearch('search_ukuran')">
                  <i class="bi bi-x"></i>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Jenis ID</th>
                  <th>Nama</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($ukuran ?? [] as $item): ?>
                <tr>
                  <td class="fw-bold"><?= esc($item['id']) ?></td>
                  <td><?= esc($item['jenis_id']) ?></td>
                  <td><?= esc($item['nama']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($ukuran)): ?>
                <tr>
                  <td colspan="3" class="text-center text-muted">Tidak ada data yang ditemukan</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Supplier -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#supplier" aria-expanded="false" aria-controls="supplier">
          <i class="bi bi-truck me-2"></i> Supplier (<?= count($supplier ?? []) ?>)
        </button>
      </h2>
      <div id="supplier" class="accordion-collapse collapse <?= ($active_accordion ?? 'kategori') === 'supplier' ? 'show' : '' ?>" data-bs-parent="#masterDataAccordion">
        <div class="accordion-body">
          <!-- Search Input -->
          <div class="mb-3">
            <div class="input-group" style="max-width: 400px;">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" id="search_supplier" class="form-control" placeholder="Cari supplier, telepon, atau alamat..." value="<?= esc($search_supplier ?? '') ?>" autocomplete="off">
              <?php if (!empty($search_supplier)): ?>
                <button type="button" class="btn btn-outline-secondary" onclick="clearSearch('search_supplier')">
                  <i class="bi bi-x"></i>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nama</th>
                  <th>Telepon</th>
                  <th>Alamat</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($supplier ?? [] as $item): ?>
                <tr>
                  <td class="fw-bold"><?= esc($item['id']) ?></td>
                  <td><?= esc($item['nama']) ?></td>
                  <td><?= esc($item['telepon'] ?? '-') ?></td>
                  <td><?= esc($item['alamat'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($supplier)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted">Tidak ada data yang ditemukan</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
// Auto-search functionality with debouncing
let searchTimeouts = {};

function debounceSearch(searchType, value) {
    clearTimeout(searchTimeouts[searchType]);

    searchTimeouts[searchType] = setTimeout(() => {
        performSearch(searchType, value);
    }, 500); // 500ms delay
}

function performSearch(searchType, value) {
    const url = new URL(window.location);
    if (value.trim() === '') {
        url.searchParams.delete(`search_${searchType}`);
    } else {
        url.searchParams.set(`search_${searchType}`, value);
    }

    // Clear other search parameters to avoid conflicts
    ['kategori', 'jenis', 'warna', 'ukuran', 'supplier'].forEach(type => {
        if (type !== searchType) {
            url.searchParams.delete(`search_${type}`);
        }
    });

    window.location.href = url.toString();
}

function clearSearch(searchType) {
    const input = document.getElementById(searchType);
    if (input) {
        input.value = '';
        performSearch(searchType.replace('search_', ''), '');
    }
}

// Initialize auto-search for all inputs
document.addEventListener('DOMContentLoaded', function() {
    const searchInputs = ['search_kategori', 'search_jenis', 'search_warna', 'search_ukuran', 'search_supplier'];

    searchInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('input', function() {
                const searchType = inputId.replace('search_', '');
                debounceSearch(searchType, this.value);
            });
        }
    });
});
</script>

<?= $this->endSection() ?>