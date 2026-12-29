<template>
  <div>
    <!-- WELCOME BANNER -->
    <section class="welcome-banner">
      <div class="banner-content">
        <span class="banner-label">PORTAL LAYANAN HUKUM DIGITAL</span>
        <h2>Selamat Datang di PANTAU-HUKUM</h2>
        <p>
          Akses layanan hukum secara online dengan mudah.
          Pantau antrean, status perkara, dan jadwal sidang
          melalui satu aplikasi.
        </p>
      </div>
      <div class="banner-decoration">⚖</div>
    </section>

    <!-- RINGKASAN AKTIVITAS -->
    <section class="section">
      <div class="section-heading">
        <h2>Ringkasan Aktivitas</h2>
        <p>Informasi aktivitas layanan hukum Anda.</p>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon">▤</div>
          <div>
            <p>Total Antrean Saya</p>
            <h3>{{ statistik.total_antrean }}</h3>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">⚖</div>
          <div>
            <p>Total Perkara Saya</p>
            <h3>{{ statistik.total_perkara }}</h3>
          </div>
        </div>
      </div>
    </section>

    <!-- AKSES CEPAT -->
    <section class="section quick-links-section">
      <div class="section-heading">
        <h2>Akses Cepat</h2>
        <p>Pilih menu untuk melanjutkan aktivitas Anda.</p>
      </div>

      <div class="services">
        <article
          v-for="menu in menuAksesCepat"
          :key="menu.halaman"
          class="service-card"
        >
          <div class="service-card-heading">
            <div class="service-icon">{{ menu.icon }}</div>
            <span class="service-label">{{ menu.label }}</span>
          </div>
          <h3>{{ menu.judul }}</h3>
          <p>{{ menu.deskripsi }}</p>
          <button
            type="button"
            @click="menu.aksi === 'antrean'
              ? $emit('buka-antrean')
              : $emit('pindah-halaman', menu.halaman)"
          >
            {{ menu.tombol }}
            <span aria-hidden="true">→</span>
          </button>
        </article>
      </div>
    </section>
  </div>
</template>

<script setup>
defineProps({
  statistik: {
    type: Object,
    default: () => ({
      total_antrean: 0,
      total_perkara: 0
    })
  }
})

defineEmits(['pindah-halaman', 'buka-antrean'])

const menuAksesCepat = [
  {
    halaman: 'layanan',
    icon: '⚖',
    label: 'LAYANAN',
    judul: 'Layanan Hukum',
    deskripsi: 'Lihat daftar dan informasi layanan hukum yang tersedia.',
    tombol: 'Lihat Layanan'
  },
  {
    halaman: 'antrean',
    aksi: 'antrean',
    icon: '▤',
    label: 'ANTREAN',
    judul: 'Daftar Layanan',
    deskripsi: 'Ambil nomor antrean dan pantau kunjungan Anda.',
    tombol: 'Daftar Sekarang'
  },
  {
    halaman: 'perkara',
    icon: '▣',
    label: 'PERKARA',
    judul: 'Lacak Perkara',
    deskripsi: 'Pantau perkembangan dan status perkara Anda.',
    tombol: 'Lacak Perkara'
  },
  {
    halaman: 'daftar-sidang',
    icon: '▧',
    label: 'SIDANG',
    judul: 'Daftar Sidang',
    deskripsi: 'Ajukan permohonan jadwal untuk perkara Anda.',
    tombol: 'Ajukan Jadwal'
  },
  {
    halaman: 'jadwal',
    icon: '▦',
    label: 'JADWAL',
    judul: 'Jadwal Sidang',
    deskripsi: 'Lihat tanggal, waktu, dan lokasi sidang Anda.',
    tombol: 'Buka Jadwal'
  },
  {
    halaman: 'riwayat',
    icon: '↺',
    label: 'RIWAYAT',
    judul: 'Riwayat Layanan',
    deskripsi: 'Tinjau riwayat kunjungan dan layanan sebelumnya.',
    tombol: 'Lihat Riwayat'
  }
]
</script>

<style scoped>
.welcome-banner {
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 35px;
  margin-bottom: 32px;
  border: 1px solid #a8894c;
  border-radius: 10px;
  background: rgba(9, 20, 38, 0.88);
  color: white;
}

.banner-content {
  position: relative;
  z-index: 1;
  max-width: 650px;
}

.banner-label {
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 2px;
  font-weight: bold;
}

.banner-content h2 {
  color: #e5c77f;
  font-size: 25px;
  margin: 15px 0;
}

.banner-content p {
  color: #e0e5ed;
  font-size: 14px;
  line-height: 1.8;
}

.banner-decoration {
  color: rgba(213, 182, 111, 0.35);
  font-size: 115px;
  padding: 0 20px;
}

.section {
  margin-bottom: 32px;
}

.section-heading {
  margin-bottom: 18px;
}

.section-heading h2 {
  color: #f0d796;
  font-size: 19px;
  margin: 0 0 7px;
}

.section-heading p {
  color: #e0e5ed;
  font-size: 13px;
  margin: 0;
}

.stats {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 20px;
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 23px;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.94);
  border: 1px solid #a8894c;
  border-bottom: 3px solid #c9a65b;
}

.stat-icon {
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 9px;
  background: #10243e;
  color: #e5c77f;
  font-size: 23px;
}

.stat-card p {
  color: #dce3ed;
  font-size: 13px;
  margin: 0 0 8px;
}

.stat-card h3 {
  color: #e5c77f;
  font-size: 29px;
  margin: 0;
}

.services {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
}

.service-card {
  min-width: 0;
  min-height: 235px;
  display: flex;
  flex-direction: column;
  padding: 22px;
  border: 1px solid #a8894c;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.94);
  transition: 0.3s;
}

.service-card:hover {
  transform: translateY(-3px);
  border-color: #e5c77f;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.18);
}

.service-card-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.service-icon {
  width: 45px;
  height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  background: #10243e;
  color: #e5c77f;
  font-size: 22px;
}

.service-label {
  color: #c7a961;
  font-size: 9px;
  font-weight: bold;
  letter-spacing: 1.4px;
}

.service-card h3 {
  color: #e5c77f;
  font-size: 17px;
  margin: 17px 0 10px;
}

.service-card p {
  flex: 1;
  min-height: 42px;
  color: #dce3ed;
  font-size: 13px;
  line-height: 1.7;
}

.service-card button {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  width: 100%;
  padding: 11px 17px;
  margin-top: 10px;
  border: 1px solid #c9a65b;
  border-radius: 5px;
  background: #10243e;
  color: #e5c77f;
  font-size: 12px;
  font-weight: bold;
  cursor: pointer;
  opacity: 1;
}

.service-card button:hover {
  background: #c9a65b;
  color: #091426;
}

@media (max-width: 950px) {
  .services {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 650px) {
  .stats,
  .services {
    grid-template-columns: 1fr;
  }

  .welcome-banner {
    padding: 25px;
  }

  .banner-decoration {
    display: none;
  }
}
</style>
