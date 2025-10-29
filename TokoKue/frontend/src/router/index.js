import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: '',
      component: () => import('../views/LandingPage.vue')
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/LoginView.vue')
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('../views/Dashboard.vue')
    },        
    {
      path: '/products',
      name: 'products',
      component: () => import('../views/Products.vue')
    },        
    {
      path: '/pesanan',
      name: 'pesanan',
      component: () => import('../views/Pesanan.vue')
    },        
    {
      path: '/target-penjualan',
      name: 'target-penjualan',
      component: () => import('../views/TargetPenjualan.vue')
    },        
    {
      path: '/kategori',
      name: 'kategori',
      component: () => import('../views/Kategori.vue')
    },        
    {
      path: '/bahan-baku',
      name: 'bahan-baku',
      component: () => import('../views/BahanBaku.vue')
    },        
    {
      path: '/resep',
      name: 'resep',
      component: () => import('../views/Resep.vue')
    },        
    {
      path: '/laporan',
      name: 'laporan',
      component: () => import('../views/LaporanView.vue')
    },
  ]
})

export default router
