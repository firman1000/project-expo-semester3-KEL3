<template>
  <div class="page-content">
    <div class="section-heading">
      <h2>Pendaftaran Antrean</h2>
      <p>Daftarkan diri Anda untuk mendapatkan antrean layanan hukum.</p>
    </div>

    <div class="action-panel">
      <div>
        <h3>Butuh layanan hukum?</h3>
        <p>Pilih layanan hukum yang tersedia dan daftarkan antrean Anda.</p>
      </div>

      <button type="button" @click="$emit('buka-antrean')">
        Daftar Antrean
      </button>
    </div>

    <div class="queue-table-card">
      <h3>Informasi Antrean</h3>
      <p>
        Jumlah antrean terdaftar:
        <strong>{{ jumlahAntrean }}</strong>
      </p>

      <button
        type="button"
        class="secondary-button"
        @click="$emit('pindah-halaman', 'status-antrean')"
      >
        Lihat Status Antrean
      </button>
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

defineEmits(['buka-antrean', 'pindah-halaman'])
</script>

<style scoped>
.page-content {
  color: #fff;
}

.section-heading {
  margin-bottom: 25px;
}

.section-heading h2 {
  color: #e5c36b;
  margin-bottom: 8px;
}

.section-heading p,
.action-panel p {
  color: #c5c5c5;
}

.action-panel,
.queue-table-card {
  background: #14243b;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 14px;
  padding: 25px;
  margin-bottom: 22px;
}

.action-panel {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  flex-wrap: wrap;
}

.action-panel h3,
.queue-table-card h3 {
  color: #e5c36b;
  margin-top: 0;
}

button {
  background: linear-gradient(135deg, #93651f, #e5c36b);
  color: #101b2c;
  border: none;
  border-radius: 8px;
  padding: 12px 20px;
  font-weight: 700;
  cursor: pointer;
}

.secondary-button {
  margin-top: 15px;
  background: transparent;
  border: 1px solid #c99a3c;
  color: #e5c36b;
}
</style>
