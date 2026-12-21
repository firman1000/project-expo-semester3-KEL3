
<template>
  <div class="queue-page">
    <div class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Daftar Antrean</h2>
        <p>Daftarkan kunjungan Anda untuk mendapatkan layanan hukum.</p>
      </div>
      <div class="heading-icon">▤</div>
    </div>

    <div class="queue-banner">
      <div class="banner-content">
        <span class="banner-label">PANTAU-HUKUM</span>
        <h3>Mulai Pendaftaran Antrean</h3>
        <p>
          Pilih layanan hukum yang Anda butuhkan dan tentukan
          tanggal kunjungan melalui formulir pendaftaran.
        </p>
        <button type="button" @click="$emit('buka-antrean')">
          + Daftar Antrean Sekarang
        </button>
      </div>
      <div class="banner-decoration">⚖</div>
    </div>

    <div class="content-grid">
      <div class="information-card">
        <span class="card-icon">▤</span>
        <div>
          <p class="card-label">TOTAL ANTREAN TERDAFTAR</p>
          <h3>{{ jumlahAntrean }}</h3>
          <p class="card-description">
            Jumlah pendaftaran antrean pada akun Anda.
          </p>
        </div>
      </div>

      <div class="information-card">
        <span class="card-icon">◷</span>
        <div>
          <p class="card-label">PANTAU PENDAFTARAN</p>
          <h3>Status Antrean</h3>
          <p class="card-description">
            Periksa nomor dan perkembangan antrean Anda.
          </p>
          <button
            type="button"
            class="text-button"
            @click="$emit('pindah-halaman', 'status-antrean')"
          >
            Lihat Status Antrean →
          </button>
        </div>
      </div>
    </div>

    <div class="guide-card">
      <h3>Alur Pendaftaran Antrean</h3>
      <div class="steps">
        <div class="step">
          <span>01</span>
          <div>
            <strong>Pilih Layanan</strong>
            <p>Tentukan jenis layanan hukum yang dibutuhkan.</p>
          </div>
        </div>
        <div class="step">
          <span>02</span>
          <div>
            <strong>Tentukan Tanggal</strong>
            <p>Pilih tanggal kunjungan yang tersedia.</p>
          </div>
        </div>
        <div class="step">
          <span>03</span>
          <div>
            <strong>Simpan Pendaftaran</strong>
            <p>Dapatkan nomor antrean dan pantau statusnya.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  jumlahAntrean: {
    type: Number,
    default: 0
  }
})

defineEmits([
  'buka-antrean',
  'pindah-halaman'
])
</script>

<style scoped>
.queue-page {
  color: #fff;
  animation: pageEnter .35s ease;
}

.page-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}

.eyebrow, .banner-label {
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 2px;
  font-weight: bold;
}

.page-heading h2 {
  margin: 9px 0;
  color: #f0d796;
  font-size: 25px;
}

.page-heading p {
  color: #cbd3df;
  font-size: 13px;
}

.heading-icon {
  width: 55px;
  height: 55px;
  display: grid;
  place-items: center;
  border: 1px solid #c9a65b;
  border-radius: 12px;
  color: #e5c77f;
  font-size: 27px;
  background: #10243e;
}

.queue-banner {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 25px;
  padding: 35px;
  margin-bottom: 24px;
  border: 1px solid #a8894c;
  border-radius: 12px;
  background: linear-gradient(120deg, #091426, #19304c);
}

.banner-content {
  max-width: 650px;
}

.banner-content h3 {
  color: #f0d796;
  font-size: 23px;
  margin: 13px 0;
}

.banner-content p {
  color: #dce3ed;
  line-height: 1.8;
  font-size: 13px;
}

.banner-content button {
  margin-top: 13px;
  padding: 13px 20px;
  border: 1px solid #e5c77f;
  border-radius: 6px;
  background: linear-gradient(120deg, #93651f, #e5c36b);
  color: #091426;
  font-weight: bold;
  cursor: pointer;
}

.banner-content button:hover {
  filter: brightness(1.12);
}

.banner-decoration {
  color: rgba(229, 199, 127, .3);
  font-size: 100px;
}

.content-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.information-card, .guide-card {
  padding: 24px;
  border: 1px solid rgba(201, 166, 91, .55);
  border-radius: 10px;
  background: rgba(9, 20, 38, .94);
}

.information-card {
  display: flex;
  align-items: flex-start;
  gap: 17px;
}

.card-icon {
  width: 45px;
  height: 45px;
  flex-shrink: 0;
  display: grid;
  place-items: center;
  border-radius: 9px;
  background: #10243e;
  color: #e5c77f;
  font-size: 22px;
}

.card-label {
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 1px;
  font-weight: bold;
}

.information-card h3 {
  color: #f0d796;
  font-size: 25px;
  margin: 10px 0;
}

.card-description {
  color: #cbd3df;
  font-size: 12px;
  line-height: 1.7;
}

.text-button {
  padding: 0;
  margin-top: 8px;
  border: 0;
  background: transparent;
  color: #e5c77f;
  font-weight: bold;
  cursor: pointer;
}

.guide-card h3 {
  color: #f0d796;
  margin-top: 0;
  margin-bottom: 22px;
}

.steps {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
}

.step {
  display: flex;
  gap: 12px;
}

.step > span {
  color: #e5c77f;
  font-size: 20px;
  font-weight: bold;
}

.step strong {
  color: #fff;
  font-size: 13px;
}

.step p {
  color: #cbd3df;
  font-size: 12px;
  line-height: 1.7;
}

@keyframes pageEnter {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 750px) {
  .content-grid, .steps {
    grid-template-columns: 1fr;
  }

  .banner-decoration {
    display: none;
  }

  .queue-banner {
    padding: 25px;
  }
}
</style>
