<template>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>PANTAU-HUKUM</h2>
      <p>ADMIN PANEL</p>

    <nav>
        <a href="#" @click.prevent="halamanAktif = 'dashboard'">Dashboard</a>
        <a href="#">Data Pengguna</a>
        <a href="#" @click.prevent="halamanAktif = 'layanan'">Data Layanan</a>
        <a href="#">Antrean</a>
        <a href="#">Data Perkara</a>
        <a href="#">Jadwal Sidang</a>
        <a href="#">Notifikasi</a>
        <a href="#">Laporan</a>
    </nav>


      <button @click="$emit('logout')">Keluar</button>
    </aside>


<main class="main-content">

  <template v-if="halamanAktif === 'dashboard'">
    <header>
      <h1>Dashboard Admin</h1>
      <p>Selamat datang, {{ namaAdmin }}!</p>

      <p v-if="pesanError" style="color: red">
        {{ pesanError }}
      </p>
    </header>

    <section class="stats">
      <div class="card">
        <h3>Total Pengguna</h3>
        <h2>{{ statistik.total_pengguna }}</h2>
      </div>

      <div class="card">
        <h3>Antrean Hari Ini</h3>
        <h2>{{ statistik.antrean_hari_ini }}</h2>
      </div>

      <div class="card">
        <h3>Perkara Aktif</h3>
        <h2>{{ statistik.perkara_aktif }}</h2>
      </div>

      <div class="card">
        <h3>Jadwal Sidang</h3>
        <h2>{{ statistik.jadwal_sidang }}</h2>
      </div>
    </section>

    <section class="welcome">
      <h2>Panel Pengelolaan Layanan Hukum</h2>
      <p>
        Admin dapat mengelola pengguna, antrean,
        status perkara, jadwal sidang, dan notifikasi.
      </p>
    </section>
  </template>

  <Layanan v-else-if="halamanAktif === 'layanan'" />

</main>

  </div>
</template>



<script setup>
import Layanan from './Layanan.vue'
import { ref, onMounted } from 'vue'
import { apiRequest } from '../services/api'

defineEmits(['logout'])

const namaAdmin = ref('Admin')
const pesanError = ref('')
const halamanAktif = ref('dashboard')

const statistik = ref({
  total_pengguna: 0,
  antrean_hari_ini: 0,
  perkara_aktif: 0,
  jadwal_sidang: 0
})

onMounted(async () => {
  try {
    const hasilAdmin = await apiRequest('admin.php')
    namaAdmin.value = hasilAdmin.data.nama_lengkap

    const hasilStatistik = await apiRequest('dashboard.php')
    statistik.value = hasilStatistik.data

  } catch (error) {
    pesanError.value = error.message
  }
})
</script>



<style scoped>
.dashboard {
  min-height: 100vh;
  display: flex;
  background: #f3f6fa;
  color: #1e293b;
}

.sidebar {
  width: 250px;
  background: #17365d;
  color: white;
  padding: 25px 18px;
}

.sidebar h2 {
  font-size: 19px;
}

.sidebar p {
  color: #cbd5e1;
  font-size: 12px;
  margin-bottom: 30px;
}

nav a {
  display: block;
  color: white;
  text-decoration: none;
  padding: 13px 10px;
  border-radius: 6px;
}

nav a:hover {
  background: #294d78;
}

.sidebar button {
  margin-top: 30px;
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.main-content {
  flex: 1;
  padding: 35px;
}

header {
  margin-bottom: 30px;
}

.stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.card, .welcome {
  background: white;
  padding: 22px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,.05);
}

.card h3 {
  color: #64748b;
  font-size: 14px;
}

.card h2 {
  color: #17365d;
  font-size: 30px;
}

.welcome {
  margin-top: 25px;
}

@media (max-width: 800px) {
  .stats {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 550px) {
  .sidebar {
    width: 170px;
  }

  .main-content {
    padding: 15px;
  }

  .stats {
    grid-template-columns: 1fr;
  }
}
</style>
