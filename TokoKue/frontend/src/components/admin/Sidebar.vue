<template>
  <ul
    class="navbar-nav bg-gradient-brown sidebar sidebar-dark accordion"
    :class="{ toggled: sidebarToggled }"
    id="accordionSidebar"
  >
    <!-- Brand -->
    <router-link class="sidebar-brand d-flex align-items-center justify-content-center" to="/dashboard">
      <div class="sidebar-brand-icon">
        <i class="fas fa-bread-slice"></i>
      </div>
      <div class="sidebar-brand-text mx-3">Roti Sehat</div>
    </router-link>

    <hr class="sidebar-divider my-0" />

    <!-- Dashboard -->
    <li class="nav-item active">
      <router-link class="nav-link" to="/dashboard">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
      </router-link>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider" />

    <!-- Heading: Master Data -->
    <div class="sidebar-heading">Master Data</div>

    <li class="nav-item">
      <router-link class="nav-link" to="/products">
        <i class="fas fa-fw fa-bread-slice"></i>
        <span>Produk</span>
      </router-link>
    </li>
    <li class="nav-item">
      <router-link class="nav-link" to="/kategori">
        <i class="fas fa-fw fa-tags"></i>
        <span>Kategori</span>
      </router-link>
    </li>
    <li class="nav-item">
      <router-link class="nav-link" to="/bahan-baku">
        <i class="fas fa-fw fa-flask"></i>
        <span>Bahan Baku</span>
      </router-link>
    </li>
    <li class="nav-item">
      <router-link class="nav-link" to="/resep">
        <i class="fas fa-fw fa-utensils"></i>
        <span>Resep</span>
      </router-link>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider" />

    <!-- Heading: Transaksi -->
    <div class="sidebar-heading">Transaksi</div>

    <li class="nav-item">
      <router-link class="nav-link" to="/target-penjualan">
        <i class="fas fa-fw fa-shopping-cart"></i>
        <span>Target Penjualan</span>
      </router-link>
    </li>
    <li class="nav-item">
      <router-link class="nav-link" to="/pesanan">
        <i class="fas fa-fw fa-shopping-cart"></i>
        <span>Pesanan</span>
      </router-link>
    </li>
    <li class="nav-item">
      <router-link class="nav-link" to="/laporan">
        <i class="fas fa-fw fa-chart-line"></i>
        <span>Laporan</span>
      </router-link>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block" />

    <!-- Toggler -->
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
  </ul>
</template>

<script setup>
defineProps({
  sidebarToggled: Boolean
});
</script>

<style scoped>
.bg-gradient-brown {
  background: linear-gradient(180deg, #8b4513 10%, #d2691e 100%);
}
.sidebar-heading {
  color: #fac800;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 0 1rem 0.5rem 1rem;
}
</style>