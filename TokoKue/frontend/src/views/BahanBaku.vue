<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-brown font-weight-bold">Bahan Baku</h1>
            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#bahanModal" @click="openModal('add')">
              <i class="fas fa-plus"></i> Tambah Bahan
            </button>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-warning" role="status">
              <span class="sr-only">Loading...</span>
            </div>
          </div>

          <!-- Error -->
          <div v-else-if="error" class="alert alert-danger">
            {{ error }}
          </div>

          <!-- Bahan Cards -->
          <div v-else class="row">
            <div
              v-for="item in filteredBahan"
              :key="item.id"
              class="col-xl-3 col-lg-4 col-md-6 mb-4"
            >
              <div class="card shadow h-100">
                <div class="card-body text-center">
                  <div class="mb-3">
                    <i class="fas fa-flask fa-3x text-brown"></i>
                  </div>
                  <h5 class="font-weight-bold text-brown">{{ item.nama_bahan }}</h5>
                  <p class="mb-1">Stok: <strong>{{ item.stok }}</strong> {{ item.satuan }}</p>
                  <p class="mb-0">Harga: <strong>Rp {{ formatPrice(item.harga_bahan) }}</strong></p>
                </div>
                <div class="card-footer d-flex justify-content-center">
                  <button
                    class="btn btn-sm btn-outline-primary mr-2"
                    data-toggle="modal"
                    data-target="#bahanModal"
                    @click="openModal('edit', item)"
                  >
                    <i class="fas fa-edit"></i>
                  </button>
                  <button
                    class="btn btn-sm btn-outline-danger"
                    @click="deleteBahan(item.id)"
                  >
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="!loading && filteredBahan.length === 0" class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada bahan baku.</p>
          </div>
        </div>
      </div>
      <Footer />
    </div>

    <!-- Modal Bootstrap 4 -->
    <div class="modal fade" id="bahanModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form @submit.prevent="submitForm">
            <div class="modal-header">
              <h5 class="modal-title">{{ modalMode === 'add' ? 'Tambah' : 'Edit' }} Bahan Baku</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label>Nama Bahan</label>
                <input v-model="form.nama_bahan" type="text" class="form-control" required placeholder="masukkan nama bahan"/>
              </div>
              <div class="form-group">
                <label>Stok</label>
                <input v-model.number="form.stok" type="number" class="form-control" required placeholder="masukkan stok"/>
              </div>
              <div class="form-group">
                <label>Satuan</label>
                <input v-model="form.satuan" type="text" class="form-control" required placeholder="masukkan satuan"/>
              </div>
              <div class="form-group">
                <label>Harga per Satuan</label>
                <input v-model.number="form.harga_bahan" type="number" class="form-control" required placeholder="masukkan harga satuan"/>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-warning text-white">
                {{ modalMode === 'add' ? 'Simpan' : 'Update' }}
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
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import Swal from "sweetalert2";

// Data
const bahanBaku = ref([]);
const loading = ref(true);
const error = ref("");
const modalMode = ref("add");
const search = ref("");

const form = ref({
  id: null,
  nama_bahan: "",
  stok: 0,
  satuan: "",
  harga_bahan: 0
});

const api = `${import.meta.env.VITE_API_ENDPOINT}/bahan-baku`;

// Fetch
async function fetchBahan() {
  loading.value = true;
  try {
    const { data } = await axios.get(`${api}/list`);
    if (data.id === "1") {
      bahanBaku.value = data.data;
    } else {
      bahanBaku.value = [];
      error.value = data.message;
    }
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat bahan baku.";
  } finally {
    loading.value = false;
  }
}

// Search
const filteredBahan = computed(() => {
  return bahanBaku.value.filter(b =>
    b.nama_bahan.toLowerCase().includes(search.value.toLowerCase())
  );
});

// Modal
function openModal(mode, item = null) {
  modalMode.value = mode;
  form.value = item
    ? { ...item }
    : { id: null, nama_bahan: "", stok: 0, satuan: "", harga_bahan: 0 };
}

// Submit
async function submitForm() {
  try {
    let res;
    if (modalMode.value === "add") {
      res = await axios.post(`${api}/add`, form.value);
    } else {
      res = await axios.post(`${api}/update/${form.value.id}`, form.value);
    }

    if (res.data.id === "1") {
      Swal.fire("Berhasil!", res.data.message, "success");
      fetchBahan();
      $("#bahanModal").modal("hide");
    } else {
      Swal.fire("Gagal!", res.data.message, "error");
    }
  } catch (err) {
    Swal.fire("Error!", err.response?.data?.message || "Terjadi kesalahan.", "error");
  }
}

// Delete
async function deleteBahan(id) {
  const result = await Swal.fire({
    title: "Yakin hapus?",
    text: "Data tidak bisa dikembalikan!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Ya, hapus!"
  });
  if (!result.isConfirmed) return;

  try {
    const { data } = await axios.delete(`${api}/delete/${id}`);
    if (data.id === "1") {
      Swal.fire("Terhapus!", data.message, "success");
      fetchBahan();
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

onMounted(() => fetchBahan());
</script>

<style scoped>
.text-brown {
  color: #8b4513 !important;
}
.card {
  border-radius: 10px;
}
</style>