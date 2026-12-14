<template>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>PANTAU-HUKUM</h2>
      <p>PORTAL PENGGUNA</p>

      <nav>
        <a href="#">Dashboard</a>
        <a href="#">Layanan Hukum</a>
        <a href="#">Daftar Antrean</a>
        <a href="#">Status Antrean</a>
        <a href="#">Lacak Perkara</a>
        <a href="#">Jadwal Sidang</a>
        <a href="#">Notifikasi</a>
        <a href="#">Riwayat Layanan</a>
      </nav>

      <button @click="$emit('logout')">Keluar</button>
    </aside>

    <main class="main-content">

    <header>
     <h1>Dashboard Pengguna</h1>
        <p>Selamat datang, {{ namaPengguna }}!</p>

         <p v-if="pesanError" style="color: red">
        {{ pesanError }}
         </p>
    </header>


      <section class="welcome">
        <h2>Selamat Datang!</h2>
        <p>
          Akses layanan hukum secara online dengan mudah.
          Pantau antrean, status perkara, dan jadwal sidang
          melalui satu aplikasi.
        </p>
      </section>


        <section class="stats">
            <div class="card">
                <h3>Total Antrean Saya</h3>
                <h2>{{ statistik.total_antrean }}</h2>
            </div>

            <div class="card">
                <h3>Total Perkara Saya</h3>
                <h2>{{ statistik.total_perkara }}</h2>
            </div>
        </section>


      <section class="services">
        <div class="card">
          <h3>Daftar Antrean</h3>
          <p>Daftarkan diri untuk mendapatkan nomor antrean.</p>
          <button>Daftar Sekarang</button>
        </div>

        <div class="card">
          <h3>Lacak Perkara</h3>
          <p>Periksa perkembangan dan status perkara Anda.</p>
          <button>Lacak Perkara</button>
        </div>

        <div class="card">
          <h3>Jadwal Sidang</h3>
          <p>Lihat informasi jadwal persidangan.</p>
          <button>Lihat Jadwal</button>
        </div>

        <div class="card">
          <h3>Notifikasi</h3>
          <p>Lihat pemberitahuan dan pembaruan layanan.</p>
          <button>Lihat Notifikasi</button>
        </div>
      </section>
    </main>
  </div>
</template>



<script setup>
import { ref, onMounted } from 'vue'
import { apiRequest } from '../services/api'

defineEmits(['logout'])

const namaPengguna = ref('Pengguna')
const pesanError = ref('')

const statistik = ref({
  total_antrean: 0,
  total_perkara: 0
})

onMounted(async () => {
  try {
    const hasilProfil = await apiRequest('profile.php')
    namaPengguna.value = hasilProfil.data.nama_lengkap

    const hasilStatistik = await apiRequest('pengguna-dashboard.php')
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
  flex-shrink: 0;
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

.welcome {
  background: white;
  padding: 25px;
  border-radius: 10px;
  margin-bottom: 25px;
}

.services {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
}

.card {
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,.05);
}

.card h3 {
  color: #17365d;
}

.card p {
  color: #64748b;
  line-height: 1.6;
}

.card button {
  background: #17365d;
  color: white;
  border: none;
  padding: 11px 18px;
  border-radius: 6px;
  cursor: pointer;
}

@media (max-width: 800px) {
  .services {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 550px) {
  .sidebar {
    width: 170px;
  }

  .main-content {
    padding: 15px;
  }
}

.stats {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
  margin-bottom: 25px;
}

.stats .card h2 {
  color: #17365d;
  font-size: 30px;
}

@media (max-width: 550px) {
  .stats {
    grid-template-columns: 1fr;
  }
}

</style>
