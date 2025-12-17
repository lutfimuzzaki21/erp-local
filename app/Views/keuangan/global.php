<?php
// app/Views/keuangan/global.php
?>
<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-2">Keuangan Global</h2>
  <p class="text-muted mb-4">Manajemen keuangan perusahaan secara keseluruhan dan laporan konsolidasi.</p>

  <!-- Info Perusahaan -->
  <div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
      <i class="bi bi-building"></i>
      <strong>Casandra Group</strong> - Sistem Keuangan Terintegrasi
    </div>
    <div class="text-end">
      <small class="text-muted">Last Update: <?= date('d/m/Y H:i') ?></small>
    </div>
  </div>

  <!-- Menu utama -->
  <div class="row g-4">

    <!-- Dashboard Keuangan Global -->
    <div class="col-md-3">
      <a href="/keuangan/global/dashboard" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-speedometer2 display-6 mb-2"></i>
            <h6 class="mb-0">Dashboard</h6>
            <small class="text-muted">Ringkasan Global</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Laporan Keuangan -->
    <div class="col-md-3">
      <a href="/keuangan/global/laporan-keuangan" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-file-earmark-spreadsheet display-6 mb-2"></i>
            <h6 class="mb-0">Laporan Keuangan</h6>
            <small class="text-muted">Neraca, Laba Rugi, Arus Kas</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Konsolidasi -->
    <div class="col-md-3">
      <a href="/keuangan/global/konsolidasi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-collection display-6 mb-2"></i>
            <h6 class="mb-0">Konsolidasi</h6>
            <small class="text-muted">Laporan Terintegrasi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Budget & Planning -->
    <div class="col-md-3">
      <a href="/keuangan/global/budget-planning" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-graph-up display-6 mb-2"></i>
            <h6 class="mb-0">Budget Planning</h6>
            <small class="text-muted">Perencanaan Strategis</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Tax Management -->
    <div class="col-md-3">
      <a href="/keuangan/global/tax-management" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-receipt display-6 mb-2"></i>
            <h6 class="mb-0">Tax Management</h6>
            <small class="text-muted">Pajak & Compliance</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Audit & Compliance -->
    <div class="col-md-3">
      <a href="/keuangan/global/audit-compliance" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-shield-check display-6 mb-2"></i>
            <h6 class="mb-0">Audit & Compliance</h6>
            <small class="text-muted">Audit Internal & Eksternal</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Treasury Management -->
    <div class="col-md-3">
      <a href="/keuangan/global/treasury" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-bank display-6 mb-2"></i>
            <h6 class="mb-0">Treasury</h6>
            <small class="text-muted">Manajemen Kas & Investasi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Financial Analytics -->
    <div class="col-md-3">
      <a href="/keuangan/global/analytics" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-bar-chart-line display-6 mb-2"></i>
            <h6 class="mb-0">Analytics</h6>
            <small class="text-muted">Analisis & Insights</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Risk Management -->
    <div class="col-md-3">
      <a href="/keuangan/global/risk-management" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-exclamation-triangle display-6 mb-2"></i>
            <h6 class="mb-0">Risk Management</h6>
            <small class="text-muted">Manajemen Risiko</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Stakeholder Reporting -->
    <div class="col-md-3">
      <a href="/keuangan/global/stakeholder-reporting" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-people display-6 mb-2"></i>
            <h6 class="mb-0">Stakeholder</h6>
            <small class="text-muted">Laporan Stakeholder</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Sistem Akuntansi -->
    <div class="col-md-3">
      <a href="/keuangan/global/sistem-akuntansi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-journal-text display-6 mb-2"></i>
            <h6 class="mb-0">Sistem Akuntansi</h6>
            <small class="text-muted">Konfigurasi & Setup</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Integrasi Sistem -->
    <div class="col-md-3">
      <a href="/keuangan/global/integrasi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-link display-6 mb-2"></i>
            <h6 class="mb-0">Integrasi</h6>
            <small class="text-muted">Sistem Terintegrasi</small>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<?= $this->endSection() ?>