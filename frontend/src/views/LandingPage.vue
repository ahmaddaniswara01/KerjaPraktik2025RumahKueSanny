<template>
  <div class="landing-page">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-brown sticky-top navbar-shadow">
      <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
          <div class="brand-logo me-2">
            <img src="/img/amitie.jpg" class="img-fluid" alt="logo">
          </div>
          <span>Roti Sehat</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#products">Produk</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#testimonials">Testimoni</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about">Tentang Kami</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#contact">Kontak</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
      <div class="hero-background">
        <div class="hero-overlay"></div>
      </div>
      <div class="container position-relative">
        <div class="row align-items-center min-vh-100">
          <div class="col-lg-6">
            <div class="hero-content">
              <div class="badge bg-warning text-brown mb-3 animate-fadeIn">
                <i class="fas fa-star me-1"></i> Roti Terbaik di Kota
              </div>
              <h1 class="display-3 fw-bold mb-4 animate-fadeInUp">
                Nikmati <span class="text-warning">Roti Segar</span> Setiap Hari
              </h1>
              <p class="lead mb-4 animate-fadeInUp animate-delay-1">
                Roti buatan tangan dengan bahan berkualitas tinggi, tanpa pengawet, 
                dan selalu segar setiap hari.
              </p>
              <div class="hero-buttons animate-fadeInUp animate-delay-2">
                <button class="btn btn-warning btn-lg px-4 me-3 shadow-lg" @click="scrollToProducts">
                  <i class="fas fa-shopping-cart me-2"></i>Lihat Produk
                </button>
                <button class="btn btn-outline-light btn-lg px-4" @click="openWhatsApp">
                  <i class="fab fa-whatsapp me-2"></i>Pesan Sekarang
                </button>
              </div>
              
              <div class="hero-stats mt-5 animate-fadeInUp animate-delay-3">
                <div class="row">
                  <div class="col-4">
                    <div class="stat-item">
                      <h3 class="text-warning">{{ totalProducts }}+</h3>
                      <p>Varian Roti</p>
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="stat-item">
                      <h3 class="text-warning">{{ categories.length }}+</h3>
                      <p>Kategori</p>
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="stat-item">
                      <h3 class="text-warning">5★</h3>
                      <p>Rating Rata-rata</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-image-container animate-fadeInRight">
              <div class="hero-image-frame">
                <img 
                  src="https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                  alt="Roti Segar" 
                  class="img-fluid hero-image"
                >
                <div class="hero-image-badge">
                  <i class="fas fa-award text-warning"></i>
                  <span>Best Bakery 2023</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="hero-scroll-indicator">
        <div class="scroll-down"></div>
      </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-5 bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="display-5 fw-bold animate-fadeInUp">Produk Kami</h2>
          <p class="lead animate-fadeInUp animate-delay-1">
            Berbagai pilihan roti berkualitas untuk menemani harimu
          </p>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-grow text-warning" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-3">Memuat data produk...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="alert alert-danger text-center">
          <i class="fas fa-exclamation-triangle me-2"></i>
          {{ error }}
        </div>

        <!-- Product Filter -->
        <div v-else class="product-filter mb-4 animate-fadeInUp animate-delay-2">
          <div class="d-flex justify-content-center flex-wrap">
            <button 
              v-for="category in categories" 
              :key="category.id"
              class="filter-btn" 
              :class="{ active: activeFilter === category.id }" 
              @click="filterProducts(category.id)"
            >
              {{ category.nama_kategori }}
            </button>
          </div>
        </div>

        <div v-if="!loading && !error" class="row product-grid">
          <div 
            v-for="(product, index) in filteredProducts" 
            :key="product.id"
            class="col-lg-4 col-md-6 mb-4"
          >
            <div 
              class="product-card card border-0 shadow-sm h-100"
              :style="`animation-delay: ${index * 0.1}s`"
            >
              <div class="card-img-container">
                <div class="product-badge" v-if="product.isNew">
                  <span class="badge bg-warning text-brown">Baru</span>
                </div>
                <div class="product-favorite" @click="toggleFavorite(product)">
                  <i :class="favorites.some(f => f.id === product.id) ? 'fas' : 'far'" class="fa-heart"></i>
                </div>
                <img 
                  :src="'https://test.ubtprojek.com/storage/' + product.gambar_produk" 
                  :alt="product.gambar_produk" 
                  class="card-img-top"
                >
                <div class="card-overlay">
                  <button class="btn btn-primary" @click="openWhatsApp(product)">
                    <i class="fab fa-whatsapp me-2"></i>Pesan via WA
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="product-category mb-1">{{ product.kategori.nama_kategori }}</div>
                <h5 class="card-title fw-bold">{{ product.nama_produk }}</h5>
                <p class="card-text text-muted">{{ product.deskripsi_produk }}</p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                  <span class="price text-warning fw-bold fs-4">
                    Rp {{ formatPrice(product.harga_produk) }}
                  </span>
                  <div class="rating">
                    <i 
                      v-for="star in 5" 
                      :key="star"
                      class="fas fa-star"
                      :class="star <= (product.rating || 5) ? 'text-warning' : 'text-muted'"
                    ></i>
                    <span class="rating-count ms-1">({{ product.reviews || 0 }})</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- <div v-if="!loading && !error" class="text-center mt-5">
          <button class="btn btn-brown btn-lg">
            Lihat Semua Produk
            <i class="fas fa-arrow-right ms-2"></i>
          </button>
        </div> -->
      </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="display-5 fw-bold animate-fadeInUp">Apa Kata Mereka</h2>
          <p class="lead animate-fadeInUp animate-delay-1">
            Testimoni dari pelanggan setia kami
          </p>
        </div>
        
        <div class="testimonial-carousel">
          <div class="row">
            <div class="col-md-4 mb-4" v-for="(testimonial, index) in testimonials" :key="index">
              <div class="testimonial-card card border-0 shadow-sm h-100">
                <div class="card-body">
                  <div class="testimonial-rating mb-3">
                    <i v-for="star in 5" :key="star" class="fas fa-star text-warning"></i>
                  </div>
                  <p class="card-text">"{{ testimonial.text }}"</p>
                  <div class="d-flex align-items-center mt-4">
                    <img :src="testimonial.avatar" :alt="testimonial.name" class="testimonial-avatar rounded-circle">
                    <div class="ms-3">
                      <h6 class="mb-0 fw-bold">{{ testimonial.name }}</h6>
                      <small class="text-muted">{{ testimonial.date }}</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="about-image-container">
              <div class="about-image-frame">
                <img 
                  src="/img/amitie.jpg" 
                  alt="Tentang Kami" 
                  class="img-fluid rounded-3 shadow"
                >
              </div>
              <div class="about-experience-badge">
                <div class="badge-content">
                  <h3 class="mb-0">12+</h3>
                  <p>Pengalaman</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="about-content">
              <h2 class="display-5 fw-bold mb-4">Tentang Roti Sehat</h2>
              <p class="mb-3">
                Kami adalah toko roti keluarga yang telah berdiri sejak 2010. 
                Setiap roti kami dibuat dengan cinta dan bahan berkualitas terbaik.
              </p>
              <p class="mb-4">
                Dengan resep turun-temurun dan proses pembuatan yang higienis, 
                kami berkomitmen untuk memberikan roti terbaik untuk keluarga Anda.
              </p>
              
              <div class="row mb-4">
                <div class="col-6 mb-3">
                  <div class="feature-box">
                    <div class="feature-icon">
                      <i class="fas fa-medal text-warning"></i>
                    </div>
                    <h5>Bahan Premium</h5>
                    <p class="text-muted small">Kualitas terjamin</p>
                  </div>
                </div>
                <div class="col-6 mb-3">
                  <div class="feature-box">
                    <div class="feature-icon">
                      <i class="fas fa-clock text-warning"></i>
                    </div>
                    <h5>Fresh Daily</h5>
                    <p class="text-muted small">Dibuat setiap hari</p>
                  </div>
                </div>
                <div class="col-6 mb-3">
                  <div class="feature-box">
                    <div class="feature-icon">
                      <i class="fas fa-leaf text-warning"></i>
                    </div>
                    <h5>Tanpa Pengawet</h5>
                    <p class="text-muted small">100% alami</p>
                  </div>
                </div>
                <div class="col-6 mb-3">
                  <div class="feature-box">
                    <div class="feature-icon">
                      <i class="fas fa-shipping-fast text-warning"></i>
                    </div>
                    <h5>Pengiriman Cepat</h5>
                    <p class="text-muted small">Same day delivery</p>
                  </div>
                </div>
              </div>
              
              <!-- <button class="btn btn-brown btn-lg">
                Pelajari Lebih Lanjut
                <i class="fas fa-arrow-right ms-2"></i>
              </button> -->
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="display-5 fw-bold">Hubungi Kami</h2>
          <p class="lead">Pesan roti favoritmu sekarang juga!</p>
        </div>
        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="contact-card card border-0 shadow">
              <div class="card-body p-5">
                <div class="row">
                  <div class="col-md-6">
                    <h5 class="fw-bold mb-3">Informasi Kontak</h5>
                    <div class="contact-info">
                      <div class="contact-item">
                        <div class="contact-icon">
                          <i class="fas fa-map-marker-alt text-warning"></i>
                        </div>
                        <div class="contact-text">
                          <h6>Alamat</h6>
                          <p>Jl. Roti No. 123, Jakarta</p>
                        </div>
                      </div>
                      <div class="contact-item">
                        <div class="contact-icon">
                          <i class="fas fa-phone text-warning"></i>
                        </div>
                        <div class="contact-text">
                          <h6>Telepon</h6>
                          <p>+62 812-3456-7890</p>
                        </div>
                      </div>
                      <div class="contact-item">
                        <div class="contact-icon">
                          <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div class="contact-text">
                          <h6>Jam Buka</h6>
                          <p>Setiap Hari: 06:00 - 20:00 WIB</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold mb-3">Pesan Sekarang</h5>
                    <div class="contact-buttons">
                      <button 
                        class="btn btn-success btn-lg w-100 mb-3" 
                        @click="openWhatsApp"
                      >
                        <i class="fab fa-whatsapp me-2"></i>
                        Chat WhatsApp
                      </button>
                      <button class="btn btn-outline-brown btn-lg w-100">
                        <i class="fas fa-envelope me-2"></i>
                        Kirim Email
                      </button>
                    </div>
                    
                    <div class="social-media mt-4">
                      <h6 class="mb-3">Ikuti Kami</h6>
                      <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- CTA Section -->
    <!-- <section class="py-5 bg-brown text-white">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h3 class="fw-bold mb-2">Dapatkan Diskon 20% untuk Pemesanan Pertama</h3>
            <p>Dapatkan penawaran terbaik dengan mendaftar newsletter kami</p>
          </div>
          <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <button class="btn btn-warning btn-lg">
              <i class="fas fa-gift me-2"></i>
              Klaim Diskon
            </button>
          </div>
        </div>
      </div>
    </section> -->

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script>
import axios from "axios";
import Swal from "sweetalert2";
import Footer from "../components/general/Footer.vue";

export default {
  components: {
    Footer,
  },
  data() {
    return {
      loading: true,
      error: null,
      activeFilter: 'all',
      favorites: [],
      categories: [],
      products: [],
      testimonials: [
        {
          name: "Andi Wijaya",
          text: "Roti di sini benar-benar enak dan segar! Favorit saya adalah roti sobek coklatnya.",
          avatar: "https://randomuser.me/api/portraits/men/32.jpg",
          date: "2 hari yang lalu"
        },
        {
          name: "Siti Nurhaliza",
          text: "Saya sudah pelanggan setia selama 3 tahun. Kualitas roti selalu konsisten dan pelayanannya ramah.",
          avatar: "https://randomuser.me/api/portraits/women/44.jpg",
          date: "1 minggu yang lalu"
        },
        {
          name: "Budi Santoso",
          text: "Croissant butternya terenak yang pernah saya coba! Teksturnya pas dan rasanya premium.",
          avatar: "https://randomuser.me/api/portraits/men/67.jpg",
          date: "3 hari yang lalu"
        }
      ]
    };
  },
  computed: {
    filteredProducts() {
      if (this.activeFilter === 'all') {
        return this.products;
      }
      return this.products.filter(product => product.kategori_id === this.activeFilter);
    },
    totalProducts() {
      return this.products.length;
    }
  },
  methods: {
    formatPrice(price) {
      return new Intl.NumberFormat('id-ID').format(price);
    },
    scrollToProducts() {
      document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
    },
    openWhatsApp(product = null) {
      const phoneNumber = '6281234567890'; // Ganti dengan nomor WhatsApp toko
      let message = 'Halo, saya ingin memesan roti dari Roti Sehat';
      
      if (product) {
        message = `Halo, saya ingin memesan ${product.nama_produk} - Rp ${this.formatPrice(product.harga_produk)}`;
      }
      
      const url = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
      window.open(url, '_blank');
    },
    filterProducts(categoryId) {
      this.activeFilter = categoryId;
      
      // Update active button
      const buttons = document.querySelectorAll('.filter-btn');
      buttons.forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
    },
    toggleFavorite(product) {
      const index = this.favorites.findIndex(item => item.id === product.id);
      if (index === -1) {
        this.favorites.push(product);
        Swal.fire({
          icon: 'success',
          title: 'Ditambahkan ke Favorit',
          text: `${product.nama_produk} telah ditambahkan ke daftar favorit`,
          timer: 1500,
          showConfirmButton: false
        });
      } else {
        this.favorites.splice(index, 1);
        Swal.fire({
          icon: 'info',
          title: 'Dihapus dari Favorit',
          text: `${product.nama_produk} telah dihapus dari daftar favorit`,
          timer: 1500,
          showConfirmButton: false
        });
      }
    },
    async fetchCategories() {
      try {
        const response = await axios.get(`${import.meta.env.VITE_API_ENDPOINT}/kategori/list`);
        if (response.data.id === '1') {
          this.categories = response.data.data;
        } else {
          this.error = 'Gagal memuat data kategori';
        }
      } catch (err) {
        this.error = 'Terjadi kesalahan saat memuat data kategori';
        console.error(err);
      }
    },
    async fetchProducts() {
      try {
        const response = await axios.get(`${import.meta.env.VITE_API_ENDPOINT}/produk/list `);
        if (response.data.id === '1') {
          this.products = response.data.data.map(product => ({
            ...product,
            isNew: Math.random() > 0.7, // Random new badge
            rating: 5, // Default rating
            reviews: Math.floor(Math.random() * 200) + 50 // Random reviews
          }));
        } else {
          this.error = 'Gagal memuat data produk';
        }
      } catch (err) {
        this.error = 'Terjadi kesalahan saat memuat data produk';
        console.error(err);
      } finally {
        this.loading = false;
      }
    }
  },
  async created() {
    // Fetch data from API
    await Promise.all([
      this.fetchCategories(),
      this.fetchProducts()
    ]);
    
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });
    
    // Add scroll animation
    window.addEventListener('scroll', () => {
      const scrollPosition = window.scrollY;
      const navbar = document.querySelector('.navbar');
      
      if (scrollPosition > 50) {
        navbar.classList.add('navbar-scrolled');
      } else {
        navbar.classList.remove('navbar-scrolled');
      }
    });
  }
};
</script>

<style scoped>
/* Custom Styles */
.bg-brown {
  background-color: #8B4513;
}

.text-brown {
  color: #8B4513;
}

.btn-brown {
  background-color: #8B4513;
  color: white;
  border: none;
}

.btn-brown:hover {
  background-color: #a0522d;
  color: white;
}

.btn-outline-brown {
  border-color: #8B4513;
  color: #8B4513;
}

.btn-outline-brown:hover {
  background-color: #8B4513;
  color: white;
}

/* Navbar Styles */
.navbar-shadow {
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.navbar-scrolled {
  padding: 0.5rem 0;
  background-color: rgba(139, 69, 19, 0.95) !important;
}

.brand-logo {
  width: 40px;
  height: 40px;
  background-color: #fff;
  color: #8B4513;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

/* Hero Section */
.hero-section {
  position: relative;
  overflow: hidden;
  color: white;
  min-height: 100vh;
}

.hero-background {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url('https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
  z-index: -2;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(139, 69, 19, 0.9) 0%, rgba(210, 105, 30, 0.8) 100%);
  z-index: -1;
}

.hero-image-container {
  position: relative;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.hero-image-frame {
  position: relative;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
  transform: rotate(3deg);
  transition: all 0.5s ease;
}

.hero-image-frame:hover {
  transform: rotate(0) scale(1.03);
}

.hero-image {
  width: 100%;
  height: auto;
  display: block;
}

.hero-image-badge {
  position: absolute;
  bottom: 20px;
  right: -10px;
  background-color: #fff;
  color: #8B4513;
  padding: 10px 20px;
  border-radius: 30px;
  font-weight: bold;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.hero-stats {
  margin-top: 3rem;
}

.stat-item {
  text-align: center;
}

.stat-item h3 {
  font-size: 2rem;
  margin-bottom: 0;
}

.stat-item p {
  font-size: 0.9rem;
  opacity: 0.8;
}

.hero-scroll-indicator {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 10;
}

.scroll-down {
  width: 30px;
  height: 50px;
  border: 2px solid #fff;
  border-radius: 25px;
  position: relative;
}

.scroll-down::before {
  content: "";
  position: absolute;
  top: 10px;
  left: 50%;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background-color: #fff;
  transform: translateX(-50%);
  animation: scrollDown 2s infinite;
}

@keyframes scrollDown {
  0% {
    transform: translateX(-50%) translateY(0);
    opacity: 0;
  }
  40% {
    opacity: 1;
  }
  80% {
    opacity: 0;
  }
  100% {
    transform: translateX(-50%) translateY(20px);
    opacity: 0;
  }
}

/* Product Section */
.product-filter {
  margin-bottom: 2rem;
}

.filter-btn {
  background: transparent;
  border: 1px solid #ddd;
  color: #8B4513;
  padding: 8px 20px;
  border-radius: 30px;
  margin: 0 5px 10px;
  font-weight: 500;
  transition: all 0.3s ease;
}

.filter-btn:hover, .filter-btn.active {
  background-color: #8B4513;
  color: white;
  border-color: #8B4513;
}

.product-card {
  transition: all 0.3s ease;
  overflow: hidden;
  border-radius: 15px;
}

.product-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.card-img-container {
  position: relative;
  overflow: hidden;
  height: 250px;
}

.card-img-top {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.product-card:hover .card-img-top {
  transform: scale(1.1);
}

.product-badge {
  position: absolute;
  top: 15px;
  left: 15px;
  z-index: 2;
}

.product-favorite {
  position: absolute;
  top: 15px;
  right: 15px;
  width: 35px;
  height: 35px;
  background-color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 2;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.product-favorite:hover {
  transform: scale(1.1);
}

.product-favorite i {
  color: #8B4513;
}

.card-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.product-card:hover .card-overlay {
  opacity: 1;
}

.product-category {
  font-size: 0.8rem;
  color: #8B4513;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.rating {
  display: flex;
  align-items: center;
}

.rating-count {
  font-size: 0.8rem;
  color: #6c757d;
}

/* Testimonials Section */
.testimonial-card {
  border-radius: 15px;
  transition: all 0.3s ease;
}

.testimonial-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.testimonial-rating {
  color: #ffc107;
}

.testimonial-avatar {
  width: 50px;
  height: 50px;
  object-fit: cover;
}

/* About Section */
.about-image-container {
  position: relative;
}

.about-image-frame {
  position: relative;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
}

.about-experience-badge {
  position: absolute;
  bottom: -20px;
  right: -20px;
  width: 100px;
  height: 100px;
  background-color: #8B4513;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.badge-content {
  color: white;
  text-align: center;
}

.feature-box {
  background-color: #f8f9fa;
  border-radius: 10px;
  padding: 20px;
  text-align: center;
  transition: all 0.3s ease;
}

.feature-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
}

.feature-icon {
  width: 60px;
  height: 60px;
  background-color: rgba(255, 193, 7, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 15px;
}

.feature-icon i {
  font-size: 1.5rem;
}

/* Contact Section */
.contact-card {
  border-radius: 15px;
  background-color: #f8f9fa;
}

.contact-item {
  display: flex;
  margin-bottom: 20px;
}

.contact-icon {
  width: 50px;
  height: 50px;
  background-color: rgba(255, 193, 7, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 15px;
}

.contact-icon i {
  color: #8B4513;
  font-size: 1.2rem;
}

.social-icons {
  display: flex;
}

.social-icon {
  width: 40px;
  height: 40px;
  background-color: #f8f9fa;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 10px;
  color: #8B4513;
  transition: all 0.3s ease;
}

.social-icon:hover {
  background-color: #8B4513;
  color: white;
  transform: translateY(-3px);
}

/* Animations */
.animate-fadeIn {
  opacity: 0;
  animation: fadeIn 0.8s ease forwards;
}

.animate-fadeInUp {
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 0.8s ease forwards;
}

.animate-fadeInRight {
  opacity: 0;
  transform: translateX(30px);
  animation: fadeInRight 0.8s ease forwards;
}

.animate-delay-1 {
  animation-delay: 0.2s;
}

.animate-delay-2 {
  animation-delay: 0.4s;
}

.animate-delay-3 {
  animation-delay: 0.6s;
}

@keyframes fadeIn {
  to {
    opacity: 1;
  }
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeInRight {
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Loading Spinner */
.spinner-grow {
  width: 3rem;
  height: 3rem;
}

/* Responsive */
@media (max-width: 768px) {
  .hero-section {
    padding: 2rem 0;
    text-align: center;
  }
  
  .hero-content {
    margin-bottom: 3rem;
  }
  
  .hero-image-frame {
    transform: rotate(0);
    max-width: 80%;
    margin: 0 auto;
  }
  
  .hero-stats {
    margin-top: 2rem;
  }
  
  .stat-item {
    margin-bottom: 1rem;
  }
  
  .about-image-container {
    margin-bottom: 2rem;
  }
  
  .about-experience-badge {
    bottom: 10px;
    right: 10px;
    width: 80px;
    height: 80px;
  }
}
</style>