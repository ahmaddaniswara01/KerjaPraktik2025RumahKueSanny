<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <!-- Header Section -->
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
              <div class="row align-items-center">
                <div class="col-md-6">
                  <h1 class="h2 mb-0 text-brown font-weight-bold d-flex align-items-center">
                    <i class="fas fa-bread-slice mr-3"></i>
                    Resep Roti & Harga Jual
                  </h1>
                  <p class="text-muted mb-0 mt-1">Kelola resep dan hitung harga jual produk roti Anda</p>
                </div>
                <div class="col-md-6 text-md-right mt-3 mt-md-0">
                  <button
                    class="btn btn-warning btn-lg px-4 shadow-sm"
                    data-toggle="modal"
                    data-target="#resepModal"
                    @click="openModal('add')"
                  >
                    <i class="fas fa-plus mr-2"></i> Tambah Bahan
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Control Panel -->
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
              <h5 class="text-brown mb-3">
                <i class="fas fa-sliders-h mr-2"></i> Kontrol Perhitungan Harga
              </h5>
              
              <div class="row">
                <div class="col-md-2 col-6 mb-3" v-for="(slider, key) in sliders" :key="key">
                  <div class="slider-container">
                    <label class="font-weight-bold text-brown">
                      <i :class="slider.icon"></i> {{ slider.label }}
                    </label>
                    <div class="position-relative">
                      <input
                        v-model.number="sliderValues[key]"
                        type="range"
                        :min="slider.min"
                        :max="slider.max"
                        class="form-control-range custom-slider"
                        @change="updateSlider(key, $event)"
                      />
                      <div class="slider-value-badge">
                        {{ sliderValues[key] }}%
                      </div>
                    </div>
                    <small class="text-muted">{{ slider.description }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-grow text-warning" role="status">
              <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Memuat data resep...</p>
          </div>

          <!-- Error State -->
          <div v-else-if="error" class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle mr-3"></i>
            <div>{{ error }}</div>
          </div>

          <!-- Main Content -->
          <div v-else>
            <!-- Search Bar -->
            <div class="card shadow-sm border-0 mb-4">
              <div class="card-body p-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text bg-brown text-white border-0">
                      <i class="fas fa-search"></i>
                    </span>
                  </div>
                  <input
                    v-model="search"
                    class="form-control border-left-0"
                    placeholder="Cari nama produk atau bahan..."
                  />
                </div>
              </div>
            </div>

            <!-- Recipe Cards -->
            <div v-if="groupedFiltered.length > 0" class="row">
              <div
                v-for="(grp, idx) in groupedFiltered"
                :key="idx"
                class="col-lg-6 col-xl-4 mb-4"
              >
                <div class="card h-100 shadow-sm border-0 recipe-card">
                  <div
                    class="card-header bg-brown text-white d-flex justify-content-between align-items-center"
                    data-toggle="collapse"
                    :data-target="'#collapse-' + idx"
                    style="cursor: pointer"
                  >
                    <h5 class="mb-0 font-weight-bold">
                      <i class="fas fa-bread-slice mr-2"></i>{{ grp.produk }}
                    </h5>
                    <span class="badge badge-light font-weight-bold">
                      Rp {{ formatPrice(grp.hargaPerBiji) }}/biji
                    </span>
                  </div>

                  <div :id="'collapse-' + idx" class="collapse show">
                    <div class="card-body">
                      <!-- Ingredients Table -->
                      <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover">
                          <thead>
                            <tr>
                              <th>Bahan</th>
                              <th class="text-right">Takaran</th>
                              <th class="text-right">Harga</th>
                              <th class="text-right">Subtotal</th>
                              <th class="text-center">Aksi</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="item in grp.items" :key="item.id">
                              <td>{{ item.bahan_baku.nama_bahan }}</td>
                              <td class="text-right">{{ item.takaran }} {{ item.bahan_baku.satuan }}</td>
                              <td class="text-right">
                                Rp {{ formatPrice(item.bahan_baku.harga_bahan) }}
                              </td>
                              <td class="text-right font-weight-bold">
                                Rp {{ formatPrice(subTotal(item)) }}
                              </td>
                              <td class="text-center">
                                <button
                                  class="btn btn-sm btn-outline-primary mr-1"
                                  data-toggle="modal"
                                  data-target="#resepModal"
                                  @click="openModal('edit', item)"
                                  title="Edit"
                                >
                                  <i class="fas fa-edit"></i>
                                </button>
                                <button
                                  class="btn btn-sm btn-outline-danger"
                                  @click="deleteResep(item.id)"
                                  title="Hapus"
                                >
                                  <i class="fas fa-trash"></i>
                                </button>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>

                      <!-- Price Calculation -->
                      <div class="mt-3">
                        <button
                          class="btn btn-sm btn-outline-brown w-100"
                          data-toggle="collapse"
                          :data-target="'#harga-' + idx"
                        >
                          <i class="fas fa-calculator mr-2"></i> Lihat Perhitungan Harga
                        </button>
                        <div :id="'harga-' + idx" class="collapse mt-3">
                          <div class="card bg-light border-0">
                            <div class="card-body p-3">
                              <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                  <tr>
                                    <td class="text-right">Total Biaya Bahan:</td>
                                    <td class="text-right font-weight-bold text-brown">
                                      Rp {{ formatPrice(grp.totalBiaya) }}
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-right">Tenaga Kerja ({{ tenagaKerjaPct }}%):</td>
                                    <td class="text-right font-weight-bold text-info">
                                      Rp {{ formatPrice(grp.tenagaKerja) }}
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-right">Operasional ({{ operasionalPct }}%):</td>
                                    <td class="text-right font-weight-bold text-info">
                                      Rp {{ formatPrice(grp.operasional) }}
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-right">Resiko ({{ resikoPct }}%):</td>
                                    <td class="text-right font-weight-bold text-warning">
                                      Rp {{ formatPrice(grp.resiko) }}
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-right">Marketing ({{ marketingPct }}%):</td>
                                    <td class="text-right font-weight-bold text-primary">
                                      Rp {{ formatPrice(grp.marketing) }}
                                    </td>
                                  </tr>
                                  <tr class="border-top">
                                    <td class="text-right font-weight-bold">Total + Lain-lain:</td>
                                    <td class="text-right font-weight-bold text-dark">
                                      Rp {{ formatPrice(grp.totalDenganLain) }}
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-right font-weight-bold">Laba ({{ markupPercent }}%):</td>
                                    <td class="text-right font-weight-bold text-success">
                                      Rp {{ formatPrice(grp.laba) }}
                                    </td>
                                  </tr>
                                  <tr class="table-success">
                                    <td class="text-right font-weight-bold">Harga Jual Total:</td>
                                    <td class="text-right font-weight-bold">
                                      Rp {{ formatPrice(grp.hargaJualTotal) }}
                                    </td>
                                  </tr>
                                  <tr class="table-primary">
                                    <td class="text-right font-weight-bold">Harga Per Biji ({{ grp.jumlahBiji }} pcs):</td>
                                    <td class="text-right font-weight-bold">
                                      Rp {{ formatPrice(grp.hargaPerBiji) }}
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
              </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-5">
              <div class="empty-state-illustration mb-4">
                <i class="fas fa-utensils fa-5x text-muted"></i>
              </div>
              <h4 class="text-muted">Belum ada resep</h4>
              <p class="text-muted">Tambahkan resep roti untuk memulai perhitungan harga jual</p>
              <button
                class="btn btn-warning mt-3"
                data-toggle="modal"
                data-target="#resepModal"
                @click="openModal('add')"
              >
                <i class="fas fa-plus mr-2"></i> Tambah Resep Pertama
              </button>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </div>

    <!-- Modal -->
    <div
      class="modal fade"
      id="resepModal"
      tabindex="-1"
      role="dialog"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
          <div class="modal-header bg-brown text-white border-0">
            <h5 class="modal-title font-weight-bold">
              <i class="fas fa-edit mr-2"></i>
              {{ modalMode === "add" ? "Tambah" : "Edit" }} Bahan ke Resep
            </h5>
            <button
              type="button"
              class="close text-white"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form @submit.prevent="submitForm">
            <div class="modal-body p-4">
              <div class="form-group">
                <label class="font-weight-bold">Produk Roti</label>
                <select v-model="form.product_id" class="form-control form-control-lg" required>
                  <option value="" disabled>Pilih Produk</option>
                  <option v-for="p in produkList" :key="p.id" :value="p.id">
                    {{ p.nama_produk }}
                  </option>
                </select>
              </div>
              <div class="form-group">
                <label class="font-weight-bold">Bahan Baku</label>
                <select
                  v-model="form.bahan_baku_id"
                  class="form-control form-control-lg"
                  required
                >
                  <option value="" disabled>Pilih Bahan</option>
                  <option v-for="b in bahanList" :key="b.id" :value="b.id">
                    {{ b.nama_bahan }} ({{ b.satuan }})
                  </option>
                </select>
              </div>
              <div class="form-group">
                <label class="font-weight-bold">Takaran (dalam satuan bahan)</label>
                <div class="input-group">
                  <input
                    v-model.number="form.takaran"
                    type="number"
                    class="form-control form-control-lg"
                    min="1"
                    placeholder="masukkan jumlah takaran"
                    required
                  />
                  <div class="input-group-append">
                    <span class="input-group-text" v-if="selectedBahan">
                      {{ selectedBahan.satuan }}
                    </span>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="font-weight-bold">Jumlah Bijian (dalam satu resep)</label>
                <div class="input-group">
                  <input
                    v-model.number="form.jumlah_bijian"
                    type="number"
                    class="form-control form-control-lg"
                    min="1"
                    placeholder="masukkan jumlah biji dalam satu resep"
                    required
                  />
                </div>
              </div>
            </div>
            <div class="modal-footer border-0">
              <button
                type="button"
                class="btn btn-secondary btn-lg"
                data-dismiss="modal"
              >
                Batal
              </button>
              <button type="submit" class="btn btn-warning btn-lg text-white">
                <i class="fas fa-save mr-2"></i>
                {{ modalMode === "add" ? "Simpan" : "Update" }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import Sidebar from "@/components/admin/Sidebar.vue";
import Navbar from "@/components/general/Navbar.vue";
import Footer from "@/components/general/Footer.vue";
import { ref, computed, onMounted, watch } from "vue";
import axios from "axios";
import Swal from "sweetalert2";

// Reactive data
const loading = ref(true);
const error = ref("");
const modalMode = ref("add");
const search = ref("");

const resepList = ref([]);
const produkList = ref([]);
const bahanList = ref([]);

const form = ref({
  id: null,
  product_id: "",
  bahan_baku_id: "",
  takaran: 0,
  jumlah_bijian: 0
});

// Persen biaya lain (dinamis)
const tenagaKerjaPct = ref(20);
const operasionalPct = ref(20);
const resikoPct = ref(10);
const marketingPct = ref(20);
const markupPercent = ref(50);

// Slider configuration
const sliders = {
  tenagaKerja: {
    label: "Tenaga Kerja",
    icon: "fas fa-users",
    min: 0,
    max: 100,
    description: "Biaya tenaga kerja",
    value: tenagaKerjaPct
  },
  operasional: {
    label: "Operasional",
    icon: "fas fa-cogs",
    min: 0,
    max: 100,
    description: "Biaya operasional",
    value: operasionalPct
  },
  resiko: {
    label: "Resiko",
    icon: "fas fa-exclamation-triangle",
    min: 0,
    max: 100,
    description: "Tingkat resiko",
    value: resikoPct
  },
  marketing: {
    label: "Marketing",
    icon: "fas fa-bullhorn",
    min: 0,
    max: 100,
    description: "Biaya marketing",
    value: marketingPct
  },
  markup: {
    label: "Mark-up Laba",
    icon: "fas fa-chart-line",
    min: 10,
    max: 100,
    description: "Persentase laba",
    value: markupPercent
  }
};

// Computed slider values for easier access
const sliderValues = computed(() => ({
  tenagaKerja: tenagaKerjaPct.value,
  operasional: operasionalPct.value,
  resiko: resikoPct.value,
  marketing: marketingPct.value,
  markup: markupPercent.value
}));

// Watch for slider changes and save to localStorage
Object.keys(sliders).forEach(key => {
  watch(sliders[key].value, (newValue) => {
    localStorage.setItem(`slider_${key}`, newValue);
  });
});

// Load slider values from localStorage
const loadSliderValues = () => {
  Object.keys(sliders).forEach(key => {
    const savedValue = localStorage.getItem(`slider_${key}`);
    if (savedValue) {
      sliders[key].value.value = parseInt(savedValue);
    }
  });
};

// Update slider value
const updateSlider = (key, event) => {
  const value = parseInt(event.target.value);
  sliders[key].value.value = value;
  loadAll();
};

// API endpoints
const apiResep = `${import.meta.env.VITE_API_ENDPOINT}/resep`;
const apiProduk = `${import.meta.env.VITE_API_ENDPOINT}/produk/list`;
const apiBahan = `${import.meta.env.VITE_API_ENDPOINT}/bahan-baku/list`;

// Fetch data
async function fetchData() {
  loading.value = true;
  try {
    const [resResep, resProduk, resBahan] = await Promise.all([
      axios.get(`${apiResep}/list`),
      axios.get(apiProduk),
      axios.get(apiBahan),
    ]);

    if (resResep.data.id === "1") resepList.value = resResep.data.data;
    else resepList.value = [];

    if (resProduk.data.id === "1") produkList.value = resProduk.data.data;
    else produkList.value = [];

    if (resBahan.data.id === "1") bahanList.value = resBahan.data.data;
    else bahanList.value = [];
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat data.";
  } finally {
    loading.value = false;
  }
}

// Search functionality
const filteredResep = computed(() => {
  if (!search.value) return resepList.value;
  return resepList.value.filter(
    (r) =>
      r.produk?.nama_produk
        .toLowerCase()
        .includes(search.value.toLowerCase()) ||
      r.bahan_baku?.nama_bahan
        .toLowerCase()
        .includes(search.value.toLowerCase())
  );
});

// Grouping per produk + hitungan lengkap
const groupedFiltered = computed(() => {
  const map = {};
  filteredResep.value.forEach((item) => {
    const key = item.produk?.id;
    if (!key) return;
    if (!map[key]) {
      map[key] = {
        produk: item.produk.nama_produk,
        items: [],
        totalBiaya: 0,
        jumlahBiji: item.jumlah_bijian,
      };
    }
    map[key].items.push(item);
    map[key].totalBiaya += subTotal(item);
  });

  return Object.values(map).map((g) => {
    const tenagaKerja = g.totalBiaya * (tenagaKerjaPct.value / 100);
    const operasional = g.totalBiaya * (operasionalPct.value / 100);
    const resiko = g.totalBiaya * (resikoPct.value / 100);
    const marketing = g.totalBiaya * (marketingPct.value / 100);

    const totalDenganLain = g.totalBiaya + tenagaKerja + operasional + resiko + marketing;
    const laba = totalDenganLain * (markupPercent.value / 100);
    const hargaJualTotal = totalDenganLain + laba;
    const hargaPerBiji = hargaJualTotal / g.jumlahBiji;

    return {
      ...g,
      tenagaKerja,
      operasional,
      resiko,
      marketing,
      totalDenganLain,
      laba,
      hargaJualTotal,
      hargaPerBiji,
    };
  });
});

// Modal functions
function openModal(mode, item = null) {
  modalMode.value = mode;
  form.value = item
    ? { ...item }
    : { id: null, product_id: "", bahan_baku_id: "", takaran: 0 };
}

// Submit form
async function submitForm() {
  try {
    let res;
    if (modalMode.value === "add") {
      res = await axios.post(`${apiResep}/add`, form.value);
    } else {
      res = await axios.post(`${apiResep}/update/${form.value.id}`, form.value);
    }
    if (res.data.id === "1") {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: res.data.message,
        timer: 2000,
        showConfirmButton: false
      });
      fetchData();
      $("#resepModal").modal("hide");
    } else {
      Swal.fire('Gagal!', res.data.message, 'error');
    }
  } catch (err) {
    Swal.fire(
      'Error!',
      err.response?.data?.message || 'Terjadi kesalahan.',
      'error'
    );
  }
}

// Delete function
async function deleteResep(id) {
  const result = await Swal.fire({
    title: 'Yakin hapus?',
    text: "Data tidak bisa dikembalikan!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  });
  
  if (!result.isConfirmed) return;
  
  try {
    const { data } = await axios.delete(`${apiResep}/delete/${id}`);
    if (data.id === "1") {
      Swal.fire({
        icon: 'success',
        title: 'Terhapus!',
        text: data.message,
        timer: 2000,
        showConfirmButton: false
      });
      fetchData();
    } else {
      Swal.fire('Gagal!', data.message, 'error');
    }
  } catch (err) {
    Swal.fire(
      'Error!',
      err.response?.data?.message || 'Terjadi kesalahan.',
      'error'
    );
  }
}

// Utility functions
function formatPrice(val) {
  return new Intl.NumberFormat('id-ID').format(val);
}

function subTotal(item) {
  if (!item.bahan_baku) return 0;
  return (item.bahan_baku.harga_bahan / 1) * item.takaran;
}

// Computed property for selected bahan
const selectedBahan = computed(() => {
  if (!form.value.bahan_baku_id) return null;
  return bahanList.value.find(b => b.id === form.value.bahan_baku_id);
});

// Load all data
function loadAll() {
  fetchData();
}

// Initialize
onMounted(() => {
  loadSliderValues();
  fetchData();
});
</script>

<style scoped>
/* Custom Styles */
.text-brown {
  color: #8b4513 !important;
}

.bg-brown {
  background-color: #8b4513 !important;
}

.btn-outline-brown {
  border-color: #8b4513;
  color: #8b4513;
}

.btn-outline-brown:hover {
  background-color: #8b4513;
  color: white;
}

/* Card Styles */
.card {
  border-radius: 15px;
  transition: all 0.3s ease;
  border: 1px solid rgba(139, 69, 19, 0.1);
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}

.recipe-card {
  transition: all 0.3s ease;
}

.recipe-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 15px rgba(139, 69, 19, 0.2) !important;
}

/* Slider Styles */
.slider-container {
  position: relative;
  padding: 15px;
  background: #f8f9fa;
  border-radius: 10px;
  height: 100%;
}

.custom-slider {
  width: 100%;
  height: 8px;
  border-radius: 5px;
  background: #e9ecef;
  outline: none;
  -webkit-appearance: none;
}

.custom-slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #8b4513;
  cursor: pointer;
  transition: all 0.3s ease;
}

.custom-slider::-webkit-slider-thumb:hover {
  transform: scale(1.2);
  background: #a0522d;
}

.custom-slider::-moz-range-thumb {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #8b4513;
  cursor: pointer;
  border: none;
}

.slider-value-badge {
  position: absolute;
  top: -35px;
  right: 0;
  background: #8b4513;
  color: white;
  padding: 3px 8px;
  border-radius: 15px;
  font-size: 12px;
  font-weight: bold;
}

/* Table Styles */
.table th {
  border-top: none;
  font-weight: 600;
  color: #495057;
}

.table-hover tbody tr:hover {
  background-color: rgba(139, 69, 19, 0.05);
  cursor: pointer;
}

/* Button Styles */
.btn {
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
}

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.875rem;
}

/* Modal Styles */
.modal-content {
  border-radius: 15px;
  overflow: hidden;
}

.modal-header {
  border-radius: 15px 15px 0 0;
}

/* Empty State */
.empty-state-illustration {
  opacity: 0.5;
}

/* Collapse Animation */
.collapse {
  transition: all 0.3s ease;
}

/* Responsive */
@media (max-width: 768px) {
  .slider-container {
    margin-bottom: 15px;
  }
  
  .card-body {
    padding: 1rem;
  }
  
  .table-responsive {
    font-size: 0.85rem;
  }
}

/* Loading Spinner */
.spinner-grow {
  width: 3rem;
  height: 3rem;
}

/* Input Group */
.input-group-text {
  border-radius: 8px 0 0 8px;
}

.input-group .form-control {
  border-radius: 0 8px 8px 0;
}

.input-group .form-control:focus {
  border-color: #8b4513;
  box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
}

/* Badge Styles */
.badge {
  padding: 0.5em 0.75em;
  font-weight: 600;
}
</style>