<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-brown font-weight-bold">Target Penjualan</h1>
            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#targetModal" @click="openModal()">
              <i class="fas fa-bullseye"></i> Tambah Target
            </button>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-warning" role="status"><span class="sr-only">Loading...</span></div>
          </div>

          <!-- Error -->
          <div v-else-if="error" class="alert alert-danger">{{ error }}</div>

          <!-- Tabel Target -->
          <div v-else class="card shadow mb-4">
            <div class="card-header py-3">
              <input v-model="search" class="form-control form-control-sm" placeholder="Cari bulan atau produk..." />
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead class="table-light">
                    <tr>
                      <th>Bulan Tahun</th>
                      <th>Produk</th>
                      <th>Target (pcs)</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="item in filteredTarget" :key="item.id">
                      <td>{{ item.bulan_tahun }}</td>
                      <td>{{ item.product?.nama_produk }}</td>
                      <td>{{ item.jumlah_target }}</td>
                      <td>
                        <button class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#targetModal" @click="openModal(item)">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" @click="deleteTarget(item.id)">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Empty -->
          <div v-if="!loading && filteredTarget.length === 0" class="text-center py-5">
            <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada target penjualan.</p>
          </div>
        </div>
      </div>
      <Footer />
    </div>

    <!-- Modal Target -->
    <div class="modal fade" id="targetModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form @submit.prevent="submitTarget">
            <div class="modal-header">
              <h5 class="modal-title">{{ modalMode === 'edit' ? 'Edit' : 'Tambah' }} Target</h5>
              <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label>Bulan Tahun</label>
                <input v-model="form.bulan_tahun" type="month" class="form-control" required />
              </div>
              <div class="form-group">
                <label>Produk</label>
                <select v-model="form.product_id" class="form-control" required>
                  <option value="" disabled>Pilih Produk</option>
                  <option v-for="p in produkList" :key="p.id" :value="p.id">{{ p.nama_produk }}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Jumlah Target (pcs)</label>
                <input v-model.number="form.jumlah_target" type="number" class="form-control" min="1" required />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-warning">Simpan</button>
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
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import Swal from "sweetalert2";

// Data
const targetList = ref([]);
const produkList = ref([]);
const loading = ref(true);
const error = ref("");
const search = ref("");

const form = ref({ id: null, bulan_tahun: "", product_id: "", jumlah_target: 0 });
const modalMode = ref("add");

const api = `${import.meta.env.VITE_API_ENDPOINT}/target-penjualan`;
const apiProduk = `${import.meta.env.VITE_API_ENDPOINT}/produk/list`;

// Fetch
async function fetchData() {
  loading.value = true;
  try {
    const [resTarget, resProduk] = await Promise.all([axios.get(`${api}/list`), axios.get(apiProduk)]);
    if (resTarget.data.id === "1") targetList.value = resTarget.data.data;
    else targetList.value = [];
    if (resProduk.data.id === "1") produkList.value = resProduk.data.data;
    else produkList.value = [];
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat data.";
  } finally {
    loading.value = false;
  }
}

// Search
const filteredTarget = computed(() => {
  if (!search.value) return targetList.value;
  return targetList.value.filter((t) =>
    t.bulan_tahun.includes(search.value) ||
    t.produk?.nama_produk.toLowerCase().includes(search.value.toLowerCase())
  );
});

// Modal
function openModal(item = null) {
  modalMode.value = item ? "edit" : "add";
  form.value = item
    ? { ...item }
    : { id: null, bulan_tahun: "", product_id: "", jumlah_target: 0 };
}

// Submit
async function submitTarget() {
  try {
    const res = await axios.post(modalMode.value === "edit" ? `${api}/update/${form.value.id}` : `${api}/add`, form.value);
    if (res.data.id === "1") {
      Swal.fire("Berhasil!", res.data.message, "success");
      fetchData();
      $("#targetModal").modal("hide");
    } else {
      Swal.fire("Gagal!", res.data.message, "error");
    }
  } catch (err) {
    Swal.fire("Error!", err.response?.data?.message || "Terjadi kesalahan.", "error");
  }
}

// Delete
async function deleteTarget(id) {
  const result = await Swal.fire({ title: "Yakin hapus?", text: "Data tidak bisa dikembalikan!", icon: "warning", showCancelButton: true, confirmButtonColor: "#d33", cancelButtonColor: "#3085d6", confirmButtonText: "Ya, hapus!" });
  if (!result.isConfirmed) return;
  try {
    const { data } = await axios.delete(`${api}/delete/${id}`);
    if (data.id === "1") {
      Swal.fire("Terhapus!", data.message, "success");
      fetchData();
    } else {
      Swal.fire("Gagal!", data.message, "error");
    }
  } catch (err) {
    Swal.fire("Error!", err.response?.data?.message || "Terjadi kesalahan.", "error");
  }
}

// Util
function formatPrice(val) {
  return new Intl.NumberFormat("id-ID").format(val);
}

onMounted(() => fetchData());
</script>

<style scoped>
.text-brown {
  color: #8b4513 !important;
}
.card {
  border-radius: 10px;
}
</style>