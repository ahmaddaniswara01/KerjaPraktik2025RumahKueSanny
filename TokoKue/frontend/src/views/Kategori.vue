<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-brown font-weight-bold">Kategori Produk</h1>
            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#kategoriModal" @click="openModal('add')">
              <i class="fas fa-plus"></i> Tambah Kategori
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

          <!-- Kategori Cards -->
          <div v-else class="row">
            <div
              v-for="kat in kategoris"
              :key="kat.id"
              class="col-xl-3 col-lg-4 col-md-6 mb-4"
            >
              <div class="card shadow h-100">
                <div class="card-body text-center">
                  <div class="mb-3">
                    <i class="fas fa-tags fa-3x text-brown"></i>
                  </div>
                  <h5 class="font-weight-bold text-brown">{{ kat.nama_kategori }}</h5>
                </div>
                <div class="card-footer d-flex justify-content-center">
                  <button
                    class="btn btn-sm btn-outline-primary mr-2"
                    data-toggle="modal"
                    data-target="#kategoriModal"
                    @click="openModal('edit', kat)"
                  >
                    <i class="fas fa-edit"></i>
                  </button>
                  <button
                    class="btn btn-sm btn-outline-danger"
                    @click="deleteKategori(kat.id)"
                  >
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="!loading && kategoris.length === 0" class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada kategori.</p>
          </div>
        </div>
      </div>
      <Footer />
    </div>

    <!-- Modal Bootstrap 4 -->
    <div class="modal fade" id="kategoriModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form @submit.prevent="submitForm">
            <div class="modal-header">
              <h5 class="modal-title">
                {{ mode === "add" ? "Tambah" : "Edit" }} Kategori
              </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label>Nama Kategori</label>
                <input
                  v-model="form.nama_kategori"
                  type="text"
                  class="form-control"
                  required
                  placeholder="masukkan nama kategori"
                />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                Batal
              </button>
              <button type="submit" class="btn btn-warning text-white">
                {{ mode === "add" ? "Simpan" : "Update" }}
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
import { ref, onMounted } from "vue";
import axios from "axios";
import Swal from "sweetalert2";

const kategoris = ref([]);
const loading = ref(true);
const error = ref("");
const mode = ref("add");
const form = ref({ id: null, nama_kategori: "" });

const api = `${import.meta.env.VITE_API_ENDPOINT}/kategori`;

async function fetchKategori() {
  loading.value = true;
  try {
    const { data } = await axios.get(`${api}/list`);
    if (data.id === "1") {
      kategoris.value = data.data;
    } else {
      kategoris.value = [];
      error.value = data.message;
    }
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat kategori.";
  } finally {
    loading.value = false;
  }
}

function openModal(tipe, item = null) {
  mode.value = tipe;
  form.value = item
    ? { ...item }
    : { id: null, nama_kategori: "" };
}

async function submitForm() {
  try {
    let res;
    if (mode.value === "add") {
      res = await axios.post(`${api}/add`, {
        nama_kategori: form.value.nama_kategori,
      });
    } else {
      res = await axios.post(`${api}/update/${form.value.id}`, {
        nama_kategori: form.value.nama_kategori,
      });
    }

    if (res.data.id === "1") {
      Swal.fire("Berhasil!", res.data.message, "success");
      fetchKategori();
      $("#kategoriModal").modal("hide");
    } else {
      Swal.fire("Gagal!", res.data.message, "error");
    }
  } catch (err) {
    Swal.fire("Error!", err.response?.data?.message || "Terjadi kesalahan.", "error");
  }
}

async function deleteKategori(id) {
  const result = await Swal.fire({
    title: "Yakin hapus?",
    text: "Data yang dihapus tidak dapat dikembalikan.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Ya, hapus!",
  });
  if (!result.isConfirmed) return;

  try {
    const { data } = await axios.delete(`${api}/delete/${id}`);
    if (data.id === "1") {
      Swal.fire("Terhapus!", data.message, "success");
      fetchKategori();
    } else {
      Swal.fire("Gagal!", data.message, "error");
    }
  } catch (err) {
    Swal.fire("Error!", err.response?.data?.message || "Terjadi kesalahan.", "error");
  }
}

onMounted(() => fetchKategori());
</script>

<style scoped>
.text-brown {
  color: #8b4513 !important;
}
.card {
  border-radius: 10px;
}
</style>