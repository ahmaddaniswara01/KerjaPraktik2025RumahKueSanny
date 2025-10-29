<template>
  <div id="wrapper">
    <Sidebar />
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <Navbar />

        <div class="container-fluid">
          <div
            class="d-sm-flex align-items-center justify-content-between mb-4"
          >
            <h1 class="h3 mb-0 text-brown font-weight-bold">Produk Roti</h1>
            <button
              class="btn btn-warning btn-sm"
              data-toggle="modal"
              data-target="#productModal"
              @click="openModal('add')"
            >
              <i class="fas fa-plus"></i> Tambah Produk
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

          <!-- Products Table -->
          <div v-else class="card shadow mb-4">
            <div class="card-header py-3">
              <div class="row">
                <div class="col-md-6">
                  <input
                    v-model="search"
                    class="form-control form-control-sm"
                    placeholder="Cari produk..."
                  />
                </div>
                <div class="col-md-6 text-right">
                  <select
                    v-model="filterStatus"
                    class="form-control form-control-sm d-inline-block w-auto"
                  >
                    <option value="">Semua Status</option>
                    <option value="1">Tersedia</option>
                    <option value="0">Habis</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead class="table-light">
                    <tr>
                      <th>No</th>
                      <th>Foto</th>
                      <th>Nama</th>
                      <th>Kategori</th>
                      <th>Harga</th>
                      <!-- <th>Stok</th> -->
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(item, index) in filteredProducts"
                      :key="item.id"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>
                        <img
                          :src="
                            item.gambar_produk
                              ? 'https://test.ubtprojek.com/storage/' +
                                item.gambar_produk
                              : '/img/no-image.png'
                          "
                          width="60"
                          class="rounded"
                        />
                        <!-- {{ item.gambar_produk }} -->
                      </td>
                      <td>{{ item.nama_produk }}</td>
                      <td>{{ item.kategori?.nama_kategori || "-" }}</td>
                      <td>Rp {{ formatPrice(item.harga_produk) }}</td>
                      <!-- <td>{{ item.stok ?? 0 }}</td> -->
                      <td>
                        <span
                          :class="
                            item.status_produk
                              ? 'badge badge-success'
                              : 'badge badge-danger'
                          "
                        >
                          {{ item.status_produk ? "Tersedia" : "Habis" }}
                        </span>
                      </td>
                      <td>
                        <button
                          class="btn btn-sm btn-warning mr-1"
                          data-toggle="modal"
                          data-target="#productModal"
                          @click="openModal('edit', item)"
                        >
                          <i class="fas fa-edit"></i>
                        </button>
                        <button
                          class="btn btn-sm btn-danger"
                          @click="deleteProduct(item.id)"
                        >
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </div>

    <!-- Modal Bootstrap 4 -->
    <div
      class="modal fade"
      id="productModal"
      tabindex="-1"
      role="dialog"
      aria-hidden="true"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form @submit.prevent="submitForm">
            <div class="modal-header">
              <h5 class="modal-title">
                {{ modalMode === "add" ? "Tambah" : "Edit" }} Produk
              </h5>
              <button
                type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close"
              >
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label>Nama Produk</label>
                <input
                  v-model="productForm.nama_produk"
                  type="text"
                  class="form-control"
                  placeholder="masukkan nama produk"
                  required
                />
              </div>
              <div class="form-group">
                <label>Kategori</label>
                <select
                  v-model="productForm.kategori_id"
                  class="form-control"
                  required
                >
                  <option value="" disabled>Pilih Kategori</option>
                  <option
                    v-for="kat in kategoris"
                    :key="kat.id"
                    :value="kat.id"
                  >
                    {{ kat.nama_kategori }}
                  </option>
                </select>
              </div>
              <div class="form-group">
                <label>Harga</label>
                <input
                  v-model.number="productForm.harga_produk"
                  type="number"
                  class="form-control"
                  required
                />
              </div>
              <!-- <div class="form-group">
                <label>Stok</label>
                <input
                  v-model.number="productForm.stok"
                  type="number"
                  class="form-control"
                  required
                />
              </div> -->
              <!-- <div class="form-group">
                <label>Gambar URL</label>
                <input v-model="productForm.gambar_produk" type="text" class="form-control" />
              </div> -->
              <div class="form-group">
                <label>Gambar Produk</label>
                <input
                  type="file"
                  class="form-control-file"
                  @change="onFileChange"
                  accept="image/*"
                />
                <small class="form-text text-muted"
                  >Format: JPG, PNG, maks 2MB</small
                >
              </div>
              <div class="form-group">
                <label>Deskripsi</label>
                <textarea
                  v-model="productForm.deskripsi_produk"
                  class="form-control"
                  rows="3"
                  placeholder="masukkan deskripsi produk"
                ></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-dismiss="modal"
              >
                Batal
              </button>
              <button type="submit" class="btn btn-warning text-white">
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
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import Swal from "sweetalert2";

// Data
const products = ref([]);
const kategoris = ref([]);
const loading = ref(true);
const error = ref("");
const search = ref("");
const filterStatus = ref("");
const modalMode = ref("add");

const productForm = ref({
  id: null,
  nama_produk: "",
  harga_produk: 0,
  stok: 0,
  gambar_produk: "",
  deskripsi_produk: "",
  kategori_id: "",
  status_produk: 1,
});

const api = `${import.meta.env.VITE_API_ENDPOINT}/produk`;

// Fetch produk & kategori
async function fetchData() {
  loading.value = true;
  try {
    const [resProduk, resKategori] = await Promise.all([
      axios.get(`${api}/list`),
      axios.get(`${import.meta.env.VITE_API_ENDPOINT}/kategori/list`),
    ]);

    if (resProduk.data.id === "1") products.value = resProduk.data.data;
    else products.value = [];

    if (resKategori.data.id === "1") kategoris.value = resKategori.data.data;
    else kategoris.value = [];
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat data.";
  } finally {
    loading.value = false;
  }
}

// Filter
const filteredProducts = computed(() => {
  return products.value.filter((p) => {
    const matchSearch = p.nama_produk
      .toLowerCase()
      .includes(search.value.toLowerCase());
    const matchStatus =
      filterStatus.value === "" ? true : p.status_produk == filterStatus.value;
    return matchSearch && matchStatus;
  });
});

// Modal
function openModal(mode, item = null) {
  modalMode.value = mode;
  if (mode === "edit" && item) {
    productForm.value = { ...item };
  } else {
    productForm.value = {
      id: null,
      nama_produk: "",
      harga_produk: 0,
      stok: 0,
      gambar_produk: "",
      deskripsi_produk: "",
      kategori_id: "",
      status_produk: 1,
    };
  }
}

// Submit
async function submitForm() {
  try {
    const formData = new FormData();
    formData.append("nama_produk", productForm.value.nama_produk);
    formData.append("harga_produk", productForm.value.harga_produk);
    formData.append("deskripsi_produk", productForm.value.deskripsi_produk);
    formData.append("status_produk", productForm.value.stok > 0 ? 1 : 0);
    formData.append("kategori_id", productForm.value.kategori_id);
    if (selectedFile.value) {
      formData.append("gambar_produk", selectedFile.value);
    }

    let res;
    if (modalMode.value === "add") {
      res = await axios.post(`${api}/add`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
    } else {
      res = await axios.post(
        `${api}/update/${productForm.value.id}`,
        formData,
        {
          headers: { "Content-Type": "multipart/form-data" },
        }
      );
    }

    if (res.data.id === "1") {
      Swal.fire("Berhasil!", res.data.message, "success");
      fetchData();
      $("#productModal").modal("hide");
      selectedFile.value = null;
    } else {
      Swal.fire("Gagal!", res.data.message, "error");
    }
  } catch (err) {
    Swal.fire(
      "Error!",
      err.response?.data?.message || "Terjadi kesalahan.",
      "error"
    );
  }
}

const selectedFile = ref(null);

function onFileChange(e) {
  selectedFile.value = e.target.files[0];
}

// Delete
async function deleteProduct(id) {
  const result = await Swal.fire({
    title: "Yakin hapus?",
    text: "Data tidak bisa dikembalikan!",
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
      fetchData();
    } else {
      Swal.fire("Gagal!", data.message, "error");
    }
  } catch (err) {
    Swal.fire(
      "Error!",
      err.response?.data?.message || "Terjadi kesalahan.",
      "error"
    );
  }
}

// Utils
function formatPrice(val) {
  return new Intl.NumberFormat("id-ID").format(val);
}

onMounted(() => fetchData());
</script>

<style scoped>
.text-brown {
  color: #8b4513 !important;
}
.table-responsive {
  min-height: 300px;
}
.badge {
  font-size: 0.75em;
}
</style>