<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-brown font-weight-bold">Dashboard Toko Roti</h1>
            <span class="text-muted">Periode: {{ periode }}</span>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-warning" role="status"><span class="sr-only">Loading...</span></div>
          </div>

          <!-- Error -->
          <div v-else-if="error" class="alert alert-danger">{{ error }}</div>

          <!-- Card Ringkasan -->
          <div v-else class="row">
            <div class="col-lg-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-brown text-uppercase mb-1">Penjualan Hari Ini</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ formatPrice(dashboard.total_penjualan) }}</div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Qty Hari Ini</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">{{ dashboard.total_qty }} pcs</div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Invoice Hari Ini</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">{{ dashboard.total_invoice }}</div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-receipt fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
              <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Capaian Target</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">{{ avg }}%</div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-bullseye fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Grafik Mini -->
          <div class="row">
            <div class="col-lg-8">
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-brown">Penjualan 7 Hari Terakhir</h6>
                </div>
                <div class="card-body">
                  <canvas id="chartMini" height="100"></canvas>
                </div>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-brown">Produk Terlaris Hari Ini</h6>
                </div>
                <div class="card-body p-0">
                  <table class="table table-sm">
                    <tbody>
                      <tr v-for="p in topProduk" :key="p.product.id">
                        <td>{{ p.product.nama_produk }}</td>
                        <td class="text-right">{{ p.total_qty }} pcs</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- CTA -->
          <div class="text-center mt-4">
            <router-link to="/laporan" class="btn btn-warning">
              <i class="fas fa-chart-line mr-2"></i>Lihat Laporan Lengkap
            </router-link>
          </div>
        </div>
      </div>
      <Footer />
    </div>
  </div>
</template>

<script setup>
import Sidebar from "@/components/admin/Sidebar.vue";
import Navbar from "@/components/general/Navbar.vue";
import Footer from "@/components/general/Footer.vue";
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import Chart from 'chart.js/auto';

const dashboard = ref({ total_penjualan: 0, total_qty: 0, total_invoice: 0 });
const topProduk = ref([]);
const periode = ref("2025-08"); // hari ini nanti bisa pakai now()

const api = `${import.meta.env.VITE_API_ENDPOINT}/report`;

async function loadDashboard() {
  const res = await axios.get(`${api}/dashboard`);
  if (res.data.id === "1") {
    dashboard.value = res.data.data;
    // Top produk hari ini (ambil 3 teratas)
    const resTop = await axios.get(`${api}/per-produk`, { params: { start: "2025-08-01", end: "2025-08-31" } });
    if (resTop.data.id === "1") topProduk.value = resTop.data.data.slice(0, 3);
  }
}

function drawMiniChart() {
  const ctx = document.getElementById('chartMini');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['H-6', 'H-5', 'H-4', 'H-3', 'H-2', 'Kemarin', 'Hari Ini'],
      datasets: [{
        label: 'Penjualan (Rp)',
        data: [1200000, 1900000, 3000000, 5000000, 2000000, 3000000, dashboard.value.total_penjualan],
        backgroundColor: '#D2691E',
      }]
    },
    options: { responsive: true, maintainAspectRatio: false }
  });
}

const avg = computed(() => {
  if (!topProduk.value.length) return 0;
  const avg = topProduk.value.reduce((sum, p) => sum + p.persentase ?? 0, 0) / topProduk.value.length;
  return Math.round(avg);
});

function formatPrice(val) {
  return new Intl.NumberFormat("id-ID").format(val);
}

onMounted(async () => {
  await loadDashboard();
  drawMiniChart();
});
</script>

<style scoped>
.text-brown {
  color: #8b4513 !important;
}
.card {
  border-radius: 10px;
}
canvas {
  max-height: 250px;
}
</style>