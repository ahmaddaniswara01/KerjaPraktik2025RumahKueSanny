# Gunakan Node.js versi stabil
FROM node:18

# Tentukan direktori kerja di dalam container
WORKDIR /app

# Salin file konfigurasi dulu (biar caching efisien)
COPY package*.json ./

# Install dependency
RUN npm install

# Salin semua file proyek ke container
COPY . .

# Build aplikasi untuk production
RUN npm run build

# Expose port default untuk Vite
EXPOSE 5173

# Jalankan server development
CMD ["npm", "run", "dev", "--", "--host"]
