<!-- components/AddStockModal.vue -->
<template>
  <div
    class="modal fade"
    id="addStockModal"
    tabindex="-1"
    aria-labelledby="addStockModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addStockModalLabel">Add Stock</h5>
          <button
            type="button"
            class="close"
            data-dismiss="modal"
            aria-label="Close"
          >
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form @submit.prevent="addStock">
          <div class="modal-body">
            <p>
              Adding stock for:
              <strong>{{ selectedProduct?.name_product || '-' }}</strong>
            </p>
            <div class="form-group">
              <label for="addQuantity">Quantity to Add</label>
              <input
                type="number"
                class="form-control"
                id="addQuantity"
                v-model="stockData.quantity"
                required
                placeholder="Enter quantity to add"
                min="1"
              />
            </div>
            <div class="form-group">
              <label for="addBuyPrice">Buy Price for Added Stock</label>
              <input
                type="number"
                class="form-control"
                id="addBuyPrice"
                v-model="stockData.buy_price"
                placeholder="Enter buy price"
                required
              />
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-dismiss="modal"
            >
              Close
            </button>
            <button type="submit" class="btn btn-info">Add Stock</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
  name: 'AddStockModal',
  props: {
    selectedProduct: {
      type: Object,
      required: true,
    },
  },
  emits: ['stock-added'],
  data() {
    return {
      stockData: {
        quantity: null,
        buy_price: null,
      },
    };
  },
  methods: {
    async addStock() {
      if (!this.selectedProduct) return;

      try {
        const response = await axios.post(
          `${import.meta.env.VITE_API_ENDPOINT}/product/buy/${this.selectedProduct.id}`,
          this.stockData,
          {
            headers: {
              Authorization: 'Bearer ' + localStorage.getItem('token'),
            },
          }
        );

        if (response.data.id === '1') {
          Swal.fire('Success!', 'Stock added successfully!', 'success');

          // Emit ke parent agar dia bisa refresh produk
          this.$emit('stock-added');

          // Tutup modal
          $('#addStockModal').modal('hide');

          // Reset form
          this.stockData = {
            quantity: null,
            buy_price: null,
          };
        } else {
          Swal.fire(
            'Error!',
            response.data.message || 'Failed to add stock.',
            'error'
          );
        }
      } catch (error) {
        console.error('Error adding stock:', error);
        Swal.fire('Error!', 'Failed to add stock. Please try again.', 'error');
      }
    },
  },
};
</script>
