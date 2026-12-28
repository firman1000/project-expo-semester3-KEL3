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
        <div class="service-card">
          <div class="service-icon">⚖</div>
          <h3>Layanan Hukum</h3>
          <p>Lihat layanan hukum yang tersedia.</p>
          <button type="button" @click="$emit('pindah-halaman', 'layanan')">
            Lihat Layanan
          </button>
        </div>

        <div class="service-card">
          <div class="service-icon">▤</div>
          <h3>Daftar Layanan</h3>
          <p>Daftarkan dan pantau kunjungan layanan hukum Anda.</p>
          <button type="button" @click="$emit('buka-antrean')">
            Daftar Sekarang
          </button>
        </div>

        <div class="service-card">
          <div class="service-icon">▧</div>
          <h3>Daftar Sidang</h3>
          <p>Ajukan permohonan jadwal sidang perkara Anda.</p>
          <button type="button" @click="$emit('pindah-halaman', 'daftar-sidang')">
            Ajukan Jadwal
          </button>
        </div>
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
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 20px;
}

.service-card {
  padding: 25px;
  border: 1px solid #a8894c;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.94);
  transition: 0.3s;
}

.service-card:hover {
  transform: translateY(-3px);
  border-color: #e5c77f;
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

.service-card h3 {
  color: #e5c77f;
  font-size: 17px;
  margin: 17px 0 10px;
}

.service-card p {
  min-height: 45px;
  color: #dce3ed;
  font-size: 13px;
  line-height: 1.7;
}

.service-card button {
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
