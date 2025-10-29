<template>
  <footer class="footer-modern">
    <!-- Top Section -->
    <div class="footer-top py-5">
      <div class="container">
        <div class="row gy-4">
          <!-- Brand -->
          <div class="col-lg-4">
            <h4 class="fw-bold text-brown mb-3">
              <i class="fas fa-bread-slice me-2"></i>Roti Sehat
            </h4>
            <p class="mb-3">
              Nikmati roti segar setiap hari dengan bahan pilihan tanpa pengawet.
            </p>
            <div class="social-links">
              <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
              <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
              <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="col-lg-2 col-6">
            <h6 class="fw-bold text-brown mb-3">Menu</h6>
            <ul class="list-unstyled">
              <li><a href="/#home">Home</a></li>
              <li><a href="/#products">Produk</a></li>
              <li><a href="/#about">Tentang</a></li>
              <li><a href="/#contact">Kontak</a></li>
            </ul>
          </div>

          <!-- Contact -->
          <div class="col-lg-3 col-6">
            <h6 class="fw-bold text-brown mb-3">Kontak</h6>
            <ul class="list-unstyled">
              <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Roti No.123, Jakarta</li>
              <li><i class="fas fa-phone me-2"></i>+62 812-3456-7890</li>
              <li><i class="fas fa-envelope me-2"></i>hello@rotisehat.com</li>
            </ul>
          </div>

          <!-- Newsletter -->
          <div class="col-lg-3">
            <h6 class="fw-bold text-brown mb-3">Dapatkan Promo!</h6>
            <form @submit.prevent="subscribeNewsletter">
              <div class="input-group">
                <input
                  v-model="email"
                  type="email"
                  class="form-control"
                  placeholder="Email kamu"
                  required
                />
                <button class="btn btn-warning" type="submit">
                  <i class="fas fa-paper-plane"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Section -->
    <div class="footer-bottom py-3">
      <div class="container text-center">
        <small class="text-muted">
          &copy; {{ new Date().getFullYear() }} Roti Sehat. Crafted with ❤️ & 🍞
        </small>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref } from "vue";
import Swal from "sweetalert2";

const email = ref("");

function subscribeNewsletter() {
  Swal.fire({
    icon: "success",
    title: "Berhasil!",
    text: `Terima kasih! Kami akan kirim promo ke ${email.value}`,
    timer: 2000,
    showConfirmButton: false,
  });
  email.value = "";
}
</script>

<style scoped>
.footer-modern {
  background: linear-gradient(135deg, #8b4513 0%, #a0522d 100%);
  color: #fff;
  font-size: 0.95rem;
}

.footer-top a {
  color: #f8f9fa;
  text-decoration: none;
  transition: color 0.3s;
}

.footer-top a:hover {
  color: #fac800;
}

.social-links a {
  font-size: 1.3rem;
  margin-right: 1rem;
  color: #fac800;
  transition: transform 0.3s;
}

.social-links a:hover {
  transform: scale(1.2);
}

.text-brown {
  color: #fac800 !important;
}

.footer-bottom {
  background: #6f4e37;
  color: #e0e0e0;
}

.input-group .btn-warning {
  border-color: #fac800;
}

.input-group .form-control:focus {
  box-shadow: none;
  border-color: #fac800;
}

@media (max-width: 576px) {
  .footer-top .row > div {
    text-align: center;
  }
}
</style>