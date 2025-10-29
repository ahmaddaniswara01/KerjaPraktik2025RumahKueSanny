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
            <h1 class="h3 mb-0 text-brown font-weight-bold">
              Invoice & Penjualan
            </h1>
            <button
              class="btn btn-success btn-sm"
              data-toggle="modal"
              data-target="#invoiceModal"
              @click="openModal('invoice')"
            >
              <i class="fas fa-file-invoice"></i> Buat Invoice
            </button>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-warning" role="status">
              <span class="sr-only">Loading...</span>
            </div>
          </div>

          <!-- Error -->
          <div v-else-if="error" class="alert alert-danger">{{ error }}</div>

          <!-- Search & Filter -->
          <div v-else>
            <div class="card shadow mb-3">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <input
                      v-model="search"
                      class="form-control form-control-sm"
                      placeholder="Cari invoice / produk..."
                    />
                  </div>
                  <div class="col-md-6 text-right">
                    <select
                      v-model="filterStatus"
                      class="form-control form-control-sm d-inline-block w-auto"
                    >
                      <option value="">Semua Status</option>
                      <option value="0">Belum Lunas</option>
                      <option value="1">Lunas</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Grouping per Invoice -->
            <div
              v-for="inv in groupedFiltered"
              :key="inv.no_invoice"
              class="card shadow mb-4"
            >
              <div class="card-header bg-brown text-white">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h5 class="mb-0">
                      <i class="fas fa-file-invoice mr-2"></i
                      >{{ inv.no_invoice }}
                    </h5>
                    <small
                      >{{ formatDate(inv.tanggal) }} •
                      {{ inv.customer || "Umum" }}</small
                    >
                  </div>
                  <span :class="badgeStatus(inv.status)" class="badge">{{
                    inv.status
                  }}</span>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-sm">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th class="text-center">Qty</th>
                      <th class="text-right">Harga</th>
                      <th class="text-right">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="p in inv.penjualans" :key="p.id">
                      <td>{{ p.product?.nama_produk }}</td>
                      <td class="text-center">{{ p.jumlah }}</td>
                      <td class="text-right">
                        Rp {{ formatPrice(p.product?.harga_produk) }}
                      </td>
                      <td class="text-right">
                        <strong>Rp {{ formatPrice(p.total_harga) }}</strong>
                      </td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr class="table-light">
                      <td colspan="3" class="text-right font-weight-bold">
                        Total Tagihan
                      </td>
                      <td class="text-right font-weight-bold text-brown">
                        Rp {{ formatPrice(inv.total_tagihan) }}
                      </td>
                    </tr>
                  </tfoot>
                </table>

                <!-- Aksi -->
                <div class="text-right mt-2">
                  <button
                    class="btn btn-sm btn-outline-primary mr-1"
                    data-toggle="modal"
                    data-target="#invoiceModal"
                    @click="openModal('edit', inv)"
                  >
                    <i class="fas fa-edit"></i> Edit
                  </button>
                  <button
                    class="btn btn-sm btn-outline-danger"
                    @click="deleteInvoice(inv.id)"
                  >
                    <i class="fas fa-trash"></i> Hapus
                  </button>
                </div>
              </div>
            </div>

            <!-- Empty -->
            <div
              v-if="!loading && groupedFiltered.length === 0"
              class="text-center py-5"
            >
              <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
              <p class="text-muted">Belum ada penjualan.</p>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </div>

    <!-- Modal Invoice -->
    <div
      class="modal fade"
      id="invoiceModal"
      tabindex="-1"
      role="dialog"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form @submit.prevent="submitInvoice">
            <div class="modal-header">
              <h5 class="modal-title">
                {{ modalMode === "edit" ? "Edit" : "Buat" }} Invoice
              </h5>
              <button type="button" class="close" data-dismiss="modal">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label>No Invoice</label>
                  <input
                    v-model="invoiceForm.no_invoice"
                    type="text"
                    class="form-control"
                    required
                    placeholder="masukkan nomor invoice"
                  />
                </div>
                <div class="form-group col-md-6">
                  <label>Tanggal</label>
                  <input
                    v-model="invoiceForm.tanggal"
                    type="date"
                    class="form-control"
                    placeholder="masukkan tanggal"
                    required
                  />
                </div>
              </div>
              <div class="form-group">
                <label>Customer (opsional)</label>
                <input
                  v-model="invoiceForm.customer"
                  type="text"
                  class="form-control"
                  placeholder="Nama pembeli"
                />
              </div>
              <div class="form-group">
                <label>Status</label>
                <select
                  v-model="invoiceForm.status"
                  class="form-control"
                  required
                >
                  <option value="" selected>Pilih Status Pembayaran</option>
                  <option value="0">Belum Lunas</option>
                  <option value="1">Lunas</option>
                  <!-- <option value="cancelled">Cancelled</option> -->
                </select>
              </div>

              <!-- Detail Produk -->
              <hr />
              <h6 class="font-weight-bold">Detail Produk</h6>
              <div
                v-for="(item, i) in invoiceItems"
                :key="i"
                class="row align-items-center mb-2"
              >
                <div class="col-md-5">
                  <select
                    v-model="item.product_id"
                    class="form-control form-control-sm"
                    @change="updateHarga(i)"
                  >
                    <option value="" disabled>Pilih Produk</option>
                    <option v-for="p in produkList" :key="p.id" :value="p.id">
                      {{ p.nama_produk }}
                    </option>
                  </select>
                </div>
                <div class="col-md-2">
                  <input
                    v-model.number="item.jumlah"
                    type="number"
                    class="form-control form-control-sm"
                    min="1"
                    @input="updateSubtotal(i)"
                  />
                </div>
                <div class="col-md-3 text-right">
                  <small>Rp {{ formatPrice(item.harga) }}</small>
                </div>
                <div class="col-md-2 text-right">
                  <strong>Rp {{ formatPrice(item.subtotal) }}</strong>
                </div>
              </div>
              <div class="text-right mt-2">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  @click="addItem"
                >
                  <i class="fas fa-plus"></i> Tambah Item
                </button>
              </div>
              <hr />
              <div class="text-right">
                <h5>
                  Total Tagihan:
                  <span class="text-brown"
                    >Rp {{ formatPrice(invoiceTotal) }}</span
                  >
                </h5>
                <!-- <h5>Total Tagihan: <span class="text-brown">Rp {{ formatPrice(invoiceTotal) }}</span></h5> -->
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
              <button type="submit" class="btn btn-success">
                Simpan Invoice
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
const invoices = ref([]);
const produkList = ref([]);
const loading = ref(true);
const error = ref("");
const search = ref("");
const filterStatus = ref("");
const modalMode = ref("invoice");

const invoiceForm = ref({
  id: null,
  no_invoice: "",
  tanggal: "",
  customer: "",
  status: "0",
  total_tagihan: 0,
});
const invoiceItems = ref([]);

const apiInvoice = `${import.meta.env.VITE_API_ENDPOINT}/invoice`;
const apiPenjualan = `${import.meta.env.VITE_API_ENDPOINT}/penjualan`;
const apiProduk = `${import.meta.env.VITE_API_ENDPOINT}/produk/list`;

// Fetch
async function fetchData() {
  loading.value = true;
  try {
    const [resInv, resProd] = await Promise.all([
      axios.get(`${apiInvoice}/list`),
      axios.get(apiProduk),
    ]);
    if (resInv.data.id === "1") invoices.value = resInv.data.data;
    else invoices.value = [];
    if (resProd.data.id === "1") produkList.value = resProd.data.data;
    else produkList.value = [];
  } catch (err) {
    error.value = err.response?.data?.message || "Gagal memuat data.";
  } finally {
    loading.value = false;
  }
}

// Search & Filter
const groupedFiltered = computed(() => {
  let data = invoices.value;
  if (filterStatus.value)
    data = data.filter((inv) => inv.status === filterStatus.value);
  if (search.value) {
    data = data.filter(
      (inv) =>
        inv.no_invoice.toLowerCase().includes(search.value.toLowerCase()) ||
        inv.penjualan?.some((p) =>
          p.product?.nama_produk
            .toLowerCase()
            .includes(search.value.toLowerCase())
        )
    );
  }
  return data.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));
});

const invoiceTotal = computed(() => {
  return invoiceItems.value.reduce(
    (sum, item) => sum + (item.subtotal || 0),
    0
  );
});

// Badge
function badgeStatus(status) {
  const map = {
    pending: "badge-warning",
    paid: "badge-success",
    cancelled: "badge-danger",
  };
  return map[status] || "badge-secondary";
}

// Modal
function openModal(mode, inv = null) {
  modalMode.value = mode;
  if (mode === "edit" && inv) {
    invoiceForm.value = { ...inv };
    invoiceItems.value =
      inv.penjualan?.map((p) => ({
        id: p.id,
        product_id: p.product_id,
        jumlah: p.jumlah,
        harga: p.product?.harga_produk || 0,
        subtotal: p.total_harga,
      })) || [];
  } else {
    invoiceForm.value = {
      id: null,
      no_invoice: "",
      tanggal: today(),
      customer: "",
      status: "pending",
      total_tagihan: 0,
    };
    invoiceItems.value = [{ product_id: "", jumlah: 1, harga: 0, subtotal: 0 }];
  }
}

// Tambah / Kurangi Item
function addItem() {
  invoiceItems.value.push({ product_id: "", jumlah: 1, harga: 0, subtotal: 0 });
}
function updateHarga(idx) {
  const p = produkList.value.find(
    (x) => x.id === invoiceItems.value[idx].product_id
  );
  invoiceItems.value[idx].harga = p ? p.harga_produk : 0;
  updateSubtotal(idx);
}
function updateSubtotal(idx) {
  const item = invoiceItems.value[idx];
  item.subtotal = item.harga * item.jumlah;
  invoiceForm.value.total_tagihan = invoiceItems.value.reduce(
    (sum, i) => sum + i.subtotal,
    0
  );
}

// Submit
async function submitInvoice() {
  try {
    const resInv = await axios.post(
      modalMode.value === "edit"
        ? `${apiInvoice}/update/${invoiceForm.value.id}`
        : `${apiInvoice}/add`,
      {
        ...invoiceForm.value,
        total_tagihan: invoiceTotal.value,
      }
    );
    if (resInv.data.id !== "1") throw new Error(resInv.data.message);
    const invId = resInv.data.data.id;

    // Hapus penjualan lama jika edit
    if (modalMode.value === "edit") {
      const old =
        invoices.value.find((i) => i.id === invoiceForm.value.id)?.penjualan ||
        [];
      for (const p of old) await axios.delete(`${apiPenjualan}/delete/${p.id}`);
    }

    // Tambah penjualan baru
    for (const it of invoiceItems.value) {
      await axios.post(`${apiPenjualan}/add`, {
        jumlah: it.jumlah,
        total_harga: it.subtotal,
        product_id: it.product_id,
        invoice_id: invId,
      });
    }

    Swal.fire("Berhasil!", "Invoice & penjualan tersimpan.", "success");
    fetchData();
    $("#invoiceModal").modal("hide");
  } catch (err) {
    Swal.fire(
      "Error!",
      err.response?.data?.message || "Terjadi kesalahan.",
      "error"
    );
  }
}

// Delete
async function deleteInvoice(id) {
  const result = await Swal.fire({
    title: "Yakin hapus?",
    text: "Invoice & penjualan akan ikut terhapus!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Ya, hapus!",
  });
  if (!result.isConfirmed) return;
  try {
    await axios.delete(`${apiInvoice}/delete/${id}`);
    Swal.fire("Terhapus!", "Invoice dihapus.", "success");
    fetchData();
  } catch (err) {
    Swal.fire(
      "Error!",
      err.response?.data?.message || "Terjadi kesalahan.",
      "error"
    );
  }
}

// Util
function formatPrice(val) {
  return new Intl.NumberFormat("id-ID").format(val);
}
function formatDate(date) {
  return new Intl.DateTimeFormat("id-ID", { dateStyle: "medium" }).format(
    new Date(date)
  );
}
function today() {
  return new Date().toISOString().substr(0, 10);
}

onMounted(() => fetchData());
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
.table-responsive {
  min-height: 300px;
}
</style>