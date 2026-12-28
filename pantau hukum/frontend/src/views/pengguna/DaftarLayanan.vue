
<template>
  <div class="queue-page">
    <div class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Daftar Layanan</h2>
        <p>Daftarkan kunjungan dan pantau status layanan hukum Anda.</p>
      </div>
      <div class="heading-icon">▤</div>
    </div>

    <div class="queue-banner">
      <div class="banner-content">
        <span class="banner-label">PANTAU-HUKUM</span>
        <h3>Daftar Layanan Hukum</h3>
        <p>
          Pilih layanan hukum yang Anda butuhkan dan tentukan
          tanggal kunjungan melalui formulir pendaftaran.
        </p>
        <button type="button" @click="$emit('buka-antrean')">
          + Daftar Layanan Sekarang
        </button>
      </div>
      <div class="banner-decoration">⚖</div>
    </div>

    <div class="summary-grid">
      <div v-for="ringkasan in ringkasanStatus" :key="ringkasan.status" class="summary-card">
        <span class="card-icon">{{ ringkasan.icon }}</span>
        <div>
          <p class="card-label">{{ ringkasan.label }}</p>
          <h3>{{ hitungStatus(ringkasan.status) }}</h3>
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

    <section class="queue-table-card">
      <div class="queue-table-heading">
        <div>
          <h3>Status Layanan Saya</h3>
          <p>Nomor antrean dan perkembangan pendaftaran layanan Anda.</p>
        </div>
        <button
          type="button"
          class="refresh-button"
          :disabled="sedangMemuat"
          @click="$emit('refresh')"
        >
          {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
        </button>
      </div>
      <p v-if="pesanError" class="queue-error" role="alert">{{ pesanError }}</p>
      <div v-if="sedangMemuat" class="empty-state">Memuat data antrean...</div>
      <div v-else-if="antrean.length === 0" class="empty-state">
        Anda belum memiliki pendaftaran layanan.
      </div>
      <div v-else class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No.</th>
              <th>Nomor Antrean</th>
              <th>Nama Layanan</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, index) in antrean" :key="item.id_antrean">
              <td>{{ index + 1 }}</td>
              <td class="queue-number">A-{{ String(item.nomor_antrean).padStart(3, '0') }}</td>
              <td>{{ item.nama_layanan }}</td>
              <td>{{ formatTanggal(item.tanggal_antrean) }}</td>
              <td>
                <span class="status-badge" :class="String(item.status_antrean).toLowerCase()">
                  {{ labelStatus(item.status_antrean) }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</template>

<script setup>
const props = defineProps({
  antrean: {
    type: Array,
    default: () => []
  },
  sedangMemuat: {
    type: Boolean,
    default: false
  },
  pesanError: {
    type: String,
    default: ''
  }
})

defineEmits(['buka-antrean', 'refresh'])

const ringkasanStatus = [
  { status: 'total', label: 'TOTAL PENDAFTARAN', icon: '▤' },
  { status: 'menunggu', label: 'MENUNGGU', icon: '◷' },
  { status: 'dipanggil', label: 'DIPANGGIL', icon: '↗' },
  { status: 'selesai', label: 'SELESAI', icon: '✓' },
  { status: 'batal', label: 'DIBATALKAN', icon: '×' }
]

function hitungStatus(status) {
  if (status === 'total') return props.antrean.length

  return props.antrean.filter(
    item => String(item.status_antrean).toLowerCase() === status
  ).length
}

function labelStatus(status) {
  return {
    menunggu: 'Menunggu',
    dipanggil: 'Dipanggil',
    selesai: 'Selesai',
    batal: 'Dibatalkan'
  }[String(status).toLowerCase()] || status
}

function formatTanggal(tanggal) {
  if (!tanggal) return '-'
  const bagian = String(tanggal).substring(0, 10).split('-')
  return bagian.length === 3 ? `${bagian[2]}-${bagian[1]}-${bagian[0]}` : tanggal
}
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

.summary-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.summary-card,
.guide-card,
.queue-table-card {
  padding: 24px;
  border: 1px solid rgba(201, 166, 91, .55);
  border-radius: 10px;
  background: rgba(9, 20, 38, .94);
}

.summary-card {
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
  margin: 0;
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 1px;
  font-weight: bold;
}

.summary-card h3 {
  margin: 10px 0 0;
  color: #f0d796;
  font-size: 25px;
}

.queue-table-card {
  margin-top: 24px;
}

.queue-table-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 18px;
}

.queue-table-heading h3 {
  margin: 0 0 7px;
  color: #f0d796;
}

.queue-table-heading p {
  margin: 0;
  color: #cbd3df;
  font-size: 12px;
}

.refresh-button {
  padding: 9px 13px;
  border: 1px solid #e5c77f;
  border-radius: 6px;
  background: transparent;
  color: #f0d796;
  font-weight: bold;
  cursor: pointer;
}

.table-wrap {
  overflow-x: auto;
}

table {
  width: 100%;
  min-width: 600px;
  border-collapse: collapse;
}

th,
td {
  padding: 13px;
  border-bottom: 1px solid rgba(255, 255, 255, .08);
  color: #dce3ed;
  font-size: 12px;
  text-align: left;
}

th {
  color: #e5c77f;
  font-weight: bold;
}

.queue-number {
  color: #f0d796;
  font-weight: bold;
}

.status-badge {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 20px;
  background: rgba(230, 176, 65, .15);
  color: #f1c66c;
  font-size: 11px;
}

.status-badge.dipanggil {
  background: rgba(73, 155, 220, .15);
  color: #80c4f4;
}

.status-badge.selesai {
  background: rgba(70, 175, 120, .15);
  color: #83d6a6;
}

.status-badge.batal {
  background: rgba(220, 85, 85, .15);
  color: #f49b9b;
}

.empty-state {
  padding: 28px 12px;
  color: #cbd3df;
  text-align: center;
}

.queue-error {
  color: #ffb7b7;
  font-size: 13px;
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
  .summary-grid, .steps {
    grid-template-columns: 1fr;
  }

  .queue-table-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .banner-decoration {
    display: none;
  }

  .queue-banner {
    padding: 25px;
  }
}
</style>
