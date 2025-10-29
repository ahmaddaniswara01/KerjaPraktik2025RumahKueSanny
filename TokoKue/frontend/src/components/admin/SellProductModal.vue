<!-- components/SellProductModal.vue -->
<template>
  <div
    class="modal fade"
    id="sellProductModal"
    tabindex="-1"
    aria-labelledby="sellProductModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="sellProductModalLabel">
            Sell Product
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
        <form @submit.prevent="sellProduct">
          <div class="modal-body">
            <p>
              Selling:
              <strong>{{ selectedProduct?.name_product || '-' }}</strong>
              (Available: {{ selectedProduct?.quantity ?? 0 }})
            </p>
            <p>
              Price:
              <strong>{{ selectedProduct?.sell_price || '-' }}</strong>
            </p>
            <div class="form-group">
              <label for="sellQuantity">Quantity to Sell</label>
              <input
                type="number"
                class="form-control"
                id="sellQuantity"
                v-model="sellData.quantity"
                required
                min="1"
                placeholder="Enter quantity to sell"
                :max="selectedProduct?.quantity || 1"
              />
            </div>
            <div class="form-group">
              <label for="sellPriceModal">Sell Price</label>
              <input
                type="number"
                class="form-control"
                id="sellPriceModal"
                v-model="sellData.sell_price"
                placeholder="Enter sell price"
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
            <button type="submit" class="btn btn-warning">Sell</button>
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
  name: 'SellProductModal',
  props: {
    selectedProduct: {
      type: Object,
      required: true,
    },
  },
  emits: ['product-sold'],
  data() {
    return {
      sellData: {
        quantity: null,
        sell_price: null,
      },
    };
  },
  methods: {
    async sellProduct() {
      if (!this.selectedProduct) return;

      if (this.sellData.quantity > this.selectedProduct.quantity) {
        Swal.fire(
          'Warning!',
          'Cannot sell more than available stock.',
          'warning'
        );
        return;
      }

      try {
        const response = await axios.post(
          `${import.meta.env.VITE_API_ENDPOINT}/product/sell/${this.selectedProduct.id}`,
          this.sellData,
          {
            headers: {
              Authorization: 'Bearer ' + localStorage.getItem('token'),
            },
          }
        );

        if (response.data.id === '1') {
          Swal.fire('Success!', 'Product sold successfully!', 'success');

          // Emit ke parent
          this.$emit('product-sold');

          // Tutup modal
          $('#sellProductModal').modal('hide');

          // Reset form
          this.sellData = {
            quantity: null,
            sell_price: null,
          };
        } else {
          Swal.fire(
            'Error!',
            response.data.message || 'Failed to sell product.',
            'error'
          );
        }
      } catch (error) {
        console.error('Error selling product:', error);
        Swal.fire('Error!', 'Failed to sell product. Please try again.', 'error');
      }
    },
  },
};
</script>
