<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-brown font-weight-bold">Laporan Penjualan</h1>
            <div class="d-flex gap-2">
              <input v-model="periode" type="month" class="form-control form-control-sm w-auto" @change="loadAll" />
              <button class="btn btn-warning btn-sm" @click="downloadPDF">
                <i class="fas fa-file-pdf"></i> Export PDF
              </button>
            </div>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-warning" role="status"><span class="sr-only">Loading...</span></div>
          </div>

          <!-- Error -->
          <div v-else-if="error" class="alert alert-danger">{{ error }}</div>

          <!-- Ringkasan -->
          <div v-else>
            <!-- Card Ringkasan -->
            <div class="row mb-4">
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-brown text-uppercase mb-1">Total Penjualan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ formatPrice(ringkasan.total_penjualan) }}</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Qty</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ ringkasan.total_qty }} pcs</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Invoice</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ ringkasan.total_invoice }}</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Capaian Target</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ avgTarget }}%</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-bullseye fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Grafik -->
            <div class="row">
              <!-- Grafik Harian -->
              <div class="col-lg-8">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-brown">Penjualan Harian</h6>
                  </div>
                  <div class="card-body">
                    <canvas ref="chartHarianRef" height="120"></canvas>
                  </div>
                </div>
              </div>

              <!-- Pie Kategori -->
              <div class="col-lg-4">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-brown">Per Kategori</h6>
                  </div>
                  <div class="card-body">
                    <canvas ref="chartKategoriRef"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tabel Lengkap -->
            <div class="row">
              <div class="col-lg-6">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-brown">Produk Terlaris</h6>
                  </div>
                  <div class="card-body">
                    <table class="table table-sm">
                      <thead>
                        <tr>
                          <th>Produk</th>
                          <th class="text-right">Qty</th>
                          <th class="text-right">Total</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="p in produkReport" :key="p.product.id">
                          <td>{{ p.product.nama_produk }}</td>
                          <td class="text-right">{{ p.total_qty }}</td>
                          <td class="text-right">Rp {{ formatPrice(p.total_penjualan) }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <div class="col-lg-6">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-brown">Target vs Realisasi</h6>
                  </div>
                  <div class="card-body">
                    <table class="table table-sm">
                      <thead>
                        <tr>
                          <th>Produk</th>
                          <th class="text-right">Target</th>
                          <th class="text-right">Real</th>
                          <th class="text-right">%</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="t in targetReport" :key="t.produk.id">
                          <td>{{ t.produk.nama_produk }}</td>
                          <td class="text-right">{{ t.target }}</td>
                          <td class="text-right">{{ t.realisasi }}</td>
                          <td class="text-right">
                            <span :class="t.persentase >= 100 ? 'badge badge-success' : 'badge badge-warning'">{{ t.persentase }}%</span>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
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
import { ref, computed, onMounted, nextTick } from "vue";
import axios from "axios";
import Swal from "sweetalert2";
import { Chart } from "chart.js"; // ✅ pakai module, bukan CDN

// Reactive data
const loading = ref(true);
const error = ref("");
const periode = ref("2025-08"); // ganti ke 2025-06 kalau data di sana

const ringkasan = ref({ total_penjualan: 0, total_qty: 0, total_invoice: 0 });
const harian = ref([]);
const kategori = ref([]);
const produkReport = ref([]);
const targetReport = ref([]);

// Ref untuk canvas (Chart.js pakai module)
const chartHarianRef = ref(null);
const chartKategoriRef = ref(null);

const api = `${import.meta.env.VITE_API_ENDPOINT}/report`;

// Fetch semua laporan
async function loadAll() {
  loading.value = true;
  try {
    const [resRing, resHar, resKat, resPro, resTar] = await Promise.all([
      axios.get(`${api}/dashboard`),
      axios.get(`${api}/harian`, { params: { start: `${periode.value}-01`, end: `${periode.value}-31` } }),
      axios.get(`${api}/per-kategori`, { params: { start: `${periode.value}-01`, end: `${periode.value}-31` } }),
      axios.get(`${api}/per-produk`, { params: { start: `${periode.value}-01`, end: `${periode.value}-31` } }),
      axios.get(`${api}/target-vs-realisasi`, { params: { bulan: periode.value } }),
    ]);

    if (resRing.data.id === "1") ringkasan.value = resRing.data.data;
    if (resHar.data.id === "1") harian.value = resHar.data.data;
    if (resKat.data.id === "1") kategori.value = resKat.data.data;
    if (resPro.data.id === "1") produkReport.value = resPro.data.data;
    if (resTar.data.id === "1") targetReport.value = resTar.data.data;

    await nextTick(); // tunggu DOM selesai
    drawCharts();
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat laporan.";
  } finally {
    loading.value = false;
  }
}

// Computed
const avgTarget = computed(() => {
  if (!targetReport.value.length) return 0;
  const avg = targetReport.value.reduce((sum, t) => sum + t.persentase, 0) / targetReport.value.length;
  return Math.round(avg);
});

// Draw charts (aman karena pakai ref & nextTick)
function drawCharts() {
  console.log('drawCharts dipanggil');
  console.log('harian', harian.value);
  console.log('kategori', kategori.value);

  if (!harian.value.length) {
    console.warn('Data harian kosong');
    return;
  }
  if (!kategori.value.length) {
    console.warn('Data kategori kosong');
    return;
  }

  // Harian (line)
  if (chartHarianRef.value) {
    new Chart(chartHarianRef.value, {
      type: 'line',
      data: {
        labels: harian.value.map(h => h.tanggal),
        datasets: [{
          label: 'Penjualan (Rp)',
          data: harian.value.map(h => h.total_penjualan),
          borderColor: '#D2691E',
          backgroundColor: 'rgba(210, 105, 30, 0.1)',
          tension: 0.3,
          fill: true,
        }],
      },
      options: { responsive: true, maintainAspectRatio: false },
    });
  }

  // Kategori (doughnut)
  if (chartKategoriRef.value) {
    new Chart(chartKategoriRef.value, {
      type: 'doughnut',
      data: {
        labels: kategori.value.map(k => k.kategori?.nama_kategori ?? 'Tidak Berkategori'),
        datasets: [{
          data: kategori.value.map(k => k.total_penjualan),
          backgroundColor: ['#8B4513', '#D2691E', '#F4A460', '#DEB887', '#BC8F8F'],
        }],
      },
      options: { responsive: true, maintainAspectRatio: false },
    });
  }
}

// Export PDF (placeholder)
function downloadPDF() {
  Swal.fire('Info', 'Fitur export PDF akan segera tersedia.', 'info');
}

// Util
function formatPrice(val) {
  return new Intl.NumberFormat("id-ID").format(val);
}

onMounted(() => loadAll());
</script>

<style scoped>
.text-brown {
  color: #8b4513 !important;
}
.bg-brown {
  background-color: #8b4513 !important;
}
.card {
  border-radius: 10px;
}
canvas {
  max-height: 300px;
}
</style>