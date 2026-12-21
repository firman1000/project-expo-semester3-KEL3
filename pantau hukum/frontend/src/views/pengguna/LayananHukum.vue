<template>
  <section class="page-content">
    <div class="section-heading">
      <h2>Layanan Hukum</h2>
      <p>Pilih layanan hukum yang ingin Anda gunakan.</p>
    </div>

    <div v-if="loading" class="message">
      Memuat daftar layanan...
    </div>

    <div v-else-if="layanan.length === 0" class="empty-state">
      Belum ada layanan hukum yang tersedia.
    </div>

    <div v-else class="services">
      <article
        v-for="item in layanan"
        :key="item.id_layanan"
        class="service-card"
      >
        <div class="service-icon">⚖</div>

        <h3>{{ item.nama_layanan }}</h3>
        <p>{{ item.deskripsi || 'Informasi layanan hukum.' }}</p>

        <div class="service-footer">
          <span>{{ item.status || 'Tersedia' }}</span>
          <button type="button" @click="$emit('daftar-antrean', item)">
            Daftar Layanan
          </button>
        </div>
      </article>
    </div>
  </section>
</template>

<script setup>
defineProps({
  layanan: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
})

defineEmits(['daftar-antrean'])
</script>

<style scoped>
.page-content {
  width: 100%;
}

.section-heading {
  margin-bottom: 22px;
}

.section-heading h2 {
  color: #f0d796;
  font-size: 22px;
  margin: 0 0 8px;
}

.section-heading p {
  color: #e0e5ed;
  font-size: 13px;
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
  margin: 17px 0 10px;
}

.service-card p {
  color: #dce3ed;
  font-size: 13px;
  line-height: 1.7;
  min-height: 40px;
}

.service-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-top: 18px;
}

.service-footer span {
  color: #d5b66f;
  font-size: 12px;
}

.service-footer button {
  padding: 10px 15px;
  border: 1px solid #c9a65b;
  border-radius: 5px;
  background: #10243e;
  color: #e5c77f;
  cursor: pointer;
}

.service-footer button:hover {
  background: #c9a65b;
  color: #091426;
}

.message,
.empty-state {
  padding: 25px;
  color: #e0e5ed;
  background: rgba(9, 20, 38, 0.94);
  border: 1px solid #a8894c;
  border-radius: 9px;
}

@media (max-width: 650px) {
  .services {
    grid-template-columns: 1fr;
  }
}
</style>
