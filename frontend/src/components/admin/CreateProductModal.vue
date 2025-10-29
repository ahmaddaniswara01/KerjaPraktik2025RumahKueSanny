<!-- components/CreateProductModal.vue -->
<template>
  <div
    class="modal fade"
    id="createProductModal"
    tabindex="-1"
    aria-labelledby="createProductModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createProductModalLabel">
            Create New Product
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
        <form @submit.prevent="createProduct">
          <div class="modal-body">
            <div class="form-group">
              <label for="productName">Product Name</label>
              <input
                type="text"
                class="form-control"
                id="productName"
                v-model="newProduct.name_product"
                placeholder="Enter product name"
                required
              />
            </div>
            <div class="form-group">
              <label for="quantity">Quantity</label>
              <input
                type="number"
                class="form-control"
                id="quantity"
                v-model="newProduct.quantity"
                placeholder="Enter quantity"
                required
              />
            </div>
            <div class="form-group">
              <label for="buyPrice">Buy Price</label>
              <input
                type="number"
                class="form-control"
                id="buyPrice"
                v-model="newProduct.buy_price"
                placeholder="Enter buy price"
                required
              />
            </div>
            <div class="form-group">
              <label for="sellPrice">Sell Price</label>
              <input
                type="number"
                class="form-control"
                id="sellPrice"
                v-model="newProduct.sell_price"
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
            <button type="submit" class="btn btn-success">
              Save Product
            </button>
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
  name: 'CreateProductModal',
  emits: ['product-created'],
  data() {
    return {
      newProduct: {
        name_product: '',
        quantity: null,
        buy_price: null,
        sell_price: null,
      },
    };
  },
  methods: {
    async createProduct() {
      try {
        const response = await axios.post(
          `${import.meta.env.VITE_API_ENDPOINT}/product/create`,
          this.newProduct,
          {
            headers: {
              Authorization: 'Bearer ' + localStorage.getItem('token'),
            },
          }
        );

        if (response.data.id === '1') {
          Swal.fire('Success!', 'Product created successfully!', 'success');

          // Emit ke parent agar dia bisa refresh produk
          this.$emit('product-created');

          // Close modal
          $('#createProductModal').modal('hide');

          // Reset form
          this.newProduct = {
            name_product: '',
            quantity: null,
            buy_price: null,
            sell_price: null,
          };
        } else {
          Swal.fire(
            'Error!',
            response.data.message || 'Failed to create product.',
            'error'
          );
        }
      } catch (error) {
        console.error('Error creating product:', error);
        Swal.fire('Error!', 'Failed to create product. Please try again.', 'error');
      }
    },
  },
};
</script>
