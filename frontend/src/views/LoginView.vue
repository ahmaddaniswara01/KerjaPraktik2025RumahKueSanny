<template>
  <div class="login-page">
    <div class="container-fluid">
      <div class="row min-vh-100">
        <!-- Left Panel - Welcome Section -->
        <div class="col-md-6 d-none d-md-block left-panel">
          <div class="welcome-content">
            <div class="animate-fadeInUp">
              <h1 class="display-4 fw-bold mb-3">Selamat Datang Kembali!</h1>
              <p class="lead mb-4">
                Masuk untuk mengelola produk roti Anda dan pantau pesanan
                pelanggan.
              </p>
              <div class="features mt-5">
                <div class="feature-item mb-3">
                  <i class="fas fa-chart-line text-warning me-3"></i>
                  <span>Pantau penjualan harian</span>
                </div>
                <div class="feature-item mb-3">
                  <i class="fas fa-bread-slice text-warning me-3"></i>
                  <span>Kelola stok produk</span>
                </div>
                <div class="feature-item">
                  <i class="fas fa-users text-warning me-3"></i>
                  <span>Kelola pelanggan</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Panel - Login Form -->
        <div class="col-md-6 right-panel d-flex align-items-center">
          <div class="login-form-container w-100">
            <div
              class="card border-0 shadow-lg mx-auto"
              style="max-width: 400px"
            >
              <div class="card-body p-5">
                <!-- Logo -->
                <div class="text-center mb-4">
                  <div class="brand-icon mb-3">
                    <i class="fas fa-bread-slice"></i>
                  </div>
                  <h3 class="fw-bold">Roti Sehat</h3>
                  <p class="text-muted">Admin Login</p>
                </div>

                <!-- Login Form -->
                <form @submit.prevent="handleLogin" novalidate>
                  <!-- Email Field -->
                  <div class="mb-4">
                    <label class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-envelope text-muted"></i>
                      </span>
                      <input
                        type="email"
                        class="form-control border-start-0"
                        :class="{ 'is-invalid': errors.email }"
                        v-model="form.email"
                        placeholder="admin@rotisehat.com"
                        required
                      />
                      <div class="invalid-feedback" v-if="errors.email">
                        {{ errors.email }}
                      </div>
                    </div>
                  </div>

                  <!-- Password Field -->
                  <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-lock text-muted"></i>
                      </span>
                      <input
                        :type="showPassword ? 'text' : 'password'"
                        class="form-control border-start-0 border-end-0"
                        :class="{ 'is-invalid': errors.password }"
                        v-model="form.password"
                        placeholder="••••••••"
                        required
                      />
                      <button
                        type="button"
                        class="btn btn-light border-start-0"
                        @click="showPassword = !showPassword"
                      >
                        <i
                          :class="
                            showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'
                          "
                        ></i>
                      </button>
                      <div class="invalid-feedback" v-if="errors.password">
                        {{ errors.password }}
                      </div>
                    </div>
                  </div>

                  <!-- Remember Me & Forgot Password -->
                  <div
                    class="d-flex justify-content-between align-items-center mb-4"
                  >
                    <div class="form-check">
                      <input
                        type="checkbox"
                        class="form-check-input"
                        id="rememberMe"
                        v-model="rememberMe"
                      />
                      <label class="form-check-label" for="rememberMe">
                        Ingat saya
                      </label>
                    </div>
                    <a
                      href="#"
                      class="text-decoration-none"
                      @click.prevent="forgotPassword"
                    >
                      Lupa password?
                    </a>
                  </div>

                  <!-- Login Button -->
                  <button
                    type="submit"
                    class="btn btn-warning w-100 mb-3"
                    :disabled="isLoading"
                  >
                    <span v-if="!isLoading">
                      <i class="fas fa-sign-in-alt me-2"></i>
                      Masuk
                    </span>
                    <span v-else>
                      <span
                        class="spinner-border spinner-border-sm me-2"
                        role="status"
                      ></span>
                      Memproses...
                    </span>
                  </button>

                  <!-- Demo Credentials -->
                  <div class="demo-credentials mt-3">
                    <small class="text-muted">
                      Demo: admin@rotisehat.com / admin123
                    </small>
                  </div>
                </form>
              </div>
            </div>

            <!-- Floating Elements -->
            <div class="floating-bread floating-bread-1"></div>
            <div class="floating-bread floating-bread-2"></div>
            <div class="floating-bread floating-bread-3"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
      <div
        class="toast align-items-center text-white bg-danger border-0"
        :class="{ show: toast.show }"
        role="alert"
      >
        <div class="d-flex">
          <div class="toast-body">
            {{ toast.message }}
          </div>
          <button
            type="button"
            class="btn-close btn-close-white me-2 m-auto"
            @click="toast.show = false"
          ></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import Swal from "sweetalert2";

export default {
  data() {
    return {
      form: {
        email: "",
        password: "",
      },
      errors: {
        email: "",
        password: "",
      },
      showPassword: false,
      rememberMe: false,
      isLoading: false,
      toast: {
        show: false,
        message: "",
      },
      uniqueValue: "",
      cheked: false,
      captchaValidate: true,
    };
  },
  methods: {
    async handleLogin() {
      // Reset errors
      this.errors = {
        email: "",
        password: "",
      };

      // Validasi input
      let isValid = true;

      if (!this.form.email) {
        this.errors.email = "Email wajib diisi";
        isValid = false;
      } else if (!this.validateEmail(this.form.email)) {
        this.errors.email = "Format email tidak valid";
        isValid = false;
      }

      if (!this.form.password) {
        this.errors.password = "Password wajib diisi";
        isValid = false;
      }

      if (!isValid) return;

      // Mulai loading
      this.isLoading = true;

      try {
        // Buat FormData
        const formData = new FormData();
        formData.append("email", this.form.email);
        formData.append("password", this.form.password);

        // Kirim request login
        const response = await axios.post(
          `${import.meta.env.VITE_API_ENDPOINT}/auth/login`,
          formData,
          {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          }
        );

        // Simpan ke localStorage jika "Ingat saya" dicentang
        if (this.rememberMe) {
          localStorage.setItem("login", JSON.stringify(this.form));
        } else {
          localStorage.removeItem("login");
        }

        // Simpan token
        const token = response.data.access_token;
        if (token) {
          sessionStorage.setItem("token", token);
        }

        // Redirect berdasarkan level
        // const level = response.data.level;
        // const routes = {
        //   0: "/admin-dashboard",
        //   1: "/divisi-dashboard",
        //   2: "/manager-dashboard",
        //   3: "/coor-dashboard",
        //   4: "/unit-dashboard",
        // };

        // Redirect ke halaman sesuai level

        // const redirectTo = routes[level] || "/unauthorized";
        this.$router.push('/dashboard');

        // Notifikasi sukses
        await Swal.fire({
          icon: "success",
          title: "Login Berhasil!",
          text: "Selamat datang di dashboard admin Roti Sehat",
          timer: 2000,
          showConfirmButton: false,
          customClass: {
            popup: "animate__animated animate__fadeInUp",
          },
        });
      } catch (error) {
        console.error("Login error:", error);

        // Tampilkan pesan error dari backend atau fallback
        const message =
          error.response?.data?.message ||
          "Login gagal. Periksa email dan password Anda.";

        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: message,
        });

        this.captchaValidate = true;
      } finally {
        this.isLoading = false;
      }
    },

    validateEmail(email) {
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return re.test(email);
    },

    forgotPassword() {
      Swal.fire({
        icon: "info",
        title: "Reset Password",
        text: "Fitur reset password akan segera tersedia",
        confirmButtonColor: "#ffc107",
      });
    },

    showToast(message) {
      this.toast.message = message;
      this.toast.show = true;
      setTimeout(() => {
        this.toast.show = false;
      }, 3000);
    },

    // Add enter key support
    handleKeyPress(e) {
      if (e.key === "Enter") {
        this.handleLogin();
      }
    },
  },
  mounted() {
    // Add keyboard event listener
    document.addEventListener("keypress", this.handleKeyPress);
  },
  beforeUnmount() {
    // Remove event listener
    document.removeEventListener("keypress", this.handleKeyPress);
  },
};
</script>

<style scoped>
.login-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

/* Left Panel Styles */
.left-panel {
  background: linear-gradient(135deg, #8b4513 0%, #d2691e 100%);
  position: relative;
  overflow: hidden;
}

.left-panel::before {
  content: "";
  position: absolute;
  width: 200%;
  height: 200%;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
  animation: float 20s infinite linear;
}

.welcome-content {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
  padding: 2rem;
  color: white;
  text-align: center;
}

.feature-item {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
}

/* Right Panel Styles */
.right-panel {
  position: relative;
  background-color: #f8f9fa;
}

.brand-icon {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #8b4513, #d2691e);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1rem;
  font-size: 2rem;
  color: white;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
  100% {
    transform: scale(1);
  }
}

/* Form Styles */
.input-group-text {
  border-right: none;
}

.form-control {
  transition: all 0.3s ease;
}

.form-control:focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
  border-color: #ffc107;
}

/* Floating Elements */
.floating-bread {
  position: absolute;
  width: 40px;
  height: 40px;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="%23D2691E" d="M12,2C8.13,2 5,5.13 5,9C5,11.38 6.19,13.47 8,14.74V17C8,17.55 8.45,18 9,18H15C15.55,18 16,17.55 16,17V14.74C17.81,13.47 19,11.38 19,9C19,5.13 15.87,2 12,2M10,10.5C10,11.33 9.33,12 8.5,12C7.67,12 7,11.33 7,10.5C7,9.67 7.67,9 8.5,9C9.33,9 10,9.67 10,10.5M15.5,12C14.67,12 14,11.33 14,10.5C14,9.67 14.67,9 15.5,9C16.33,9 17,9.67 17,10.5C17,11.33 16.33,12 15.5,12Z"/></svg>')
    no-repeat center;
  background-size: contain;
  opacity: 0.1;
  animation: float 6s infinite ease-in-out;
}

.floating-bread-1 {
  top: 20%;
  left: 10%;
  animation-delay: 0s;
}

.floating-bread-2 {
  top: 60%;
  right: 15%;
  animation-delay: 2s;
}

.floating-bread-3 {
  bottom: 20%;
  left: 20%;
  animation-delay: 4s;
}

@keyframes float {
  0%,
  100% {
    transform: translateY(0) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(180deg);
  }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fadeInUp {
  opacity: 0;
  animation: fadeInUp 0.8s ease forwards;
}

/* Card Styles */
.card {
  border-radius: 15px;
  overflow: hidden;
}

.card-body {
  background: white;
}

/* Button Styles */
.btn-warning {
  background-color: #d2691e;
  border-color: #d2691e;
  color: white;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-warning:hover {
  background-color: #8b4513;
  border-color: #8b4513;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
  .left-panel {
    display: none;
  }

  .right-panel {
    padding: 2rem;
  }

  .card {
    margin: 1rem;
  }
}

/* Loading Animation */
.spinner-border {
  width: 1rem;
  height: 1rem;
}

/* Toast Styles */
.toast {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
}
</style>