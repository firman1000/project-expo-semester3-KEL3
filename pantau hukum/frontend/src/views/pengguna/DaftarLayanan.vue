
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
      <div v-else class="service-status-list">
        <nav class="service-tabs" aria-label="Filter status layanan">
          <button
            v-for="tab in tabStatus"
            :key="tab.key"
            type="button"
            :class="{ active: tabAktif === tab.key }"
            @click="tabAktif = tab.key"
          >
            {{ tab.label }}
          </button>
        </nav>

        <div v-if="antreanFiltered.length === 0" class="empty-state">
          Tidak ada layanan pada kategori status ini.
        </div>

        <article
          v-for="item in antreanFiltered"
          :key="item.id_antrean"
          class="service-card"
        >
          <button
            type="button"
            class="service-summary"
            :aria-expanded="alurTerbuka(item)"
            @click="toggleAlur(item)"
          >
            <span class="summary-copy">
              <span class="summary-heading">
                <strong>Antrean #A-{{ String(item.nomor_antrean).padStart(3, '0') }}</strong>
                <span class="status-badge" :class="statusKelas(item.status_antrean)">
                  {{ labelStatus(item.status_antrean) }}
                </span>
              </span>
              <span class="summary-detail">Layanan: {{ item.nama_layanan }}</span>
              <span class="summary-detail">Tanggal pendaftaran: {{ formatTanggal(item.tanggal_antrean) }}</span>
              <span class="summary-detail">Status terkini: {{ labelStatus(item.status_antrean) }}.</span>
              <span
                v-if="layananSelesai(item)"
                class="summary-retention"
              >
                {{ estimasiRetentionLayanan(item) }}
              </span>
            </span>
            <span class="summary-chevron" aria-hidden="true">
              {{ alurTerbuka(item) ? '⌄' : '›' }}
            </span>
          </button>

          <div v-if="alurTerbuka(item)" class="service-expanded">
            <div class="service-details">
              <div class="service-heading">
                <div>
                  <span class="service-label">NOMOR ANTREAN</span>
                  <h3>A-{{ String(item.nomor_antrean).padStart(3, '0') }}</h3>
                </div>
                <span class="service-type">{{ item.nama_layanan }}</span>
              </div>
              <p class="registration-date">
                Terdaftar pada {{ formatTanggal(item.tanggal_antrean) }}
              </p>
              <div
                v-if="item.status_antrean === 'jadwal_ditetapkan' && item.tanggal_pelayanan"
                class="service-schedule"
              >
                <h4>Jadwal Pelayanan</h4>
                <strong>{{ formatTanggal(item.tanggal_pelayanan) }} · {{ String(item.jam_pelayanan).slice(0, 5) }}</strong>
                <span>{{ item.ruangan || 'Ruangan belum ditentukan' }}</span>
                <span v-if="item.catatan_pelayanan">{{ item.catatan_pelayanan }}</span>
              </div>
            </div>

            <div class="timeline-section">
              <h4>Perjalanan Layanan</h4>
              <ol class="timeline">
                <li
                  v-for="(tahap, index) in tahapanLayanan"
                  :key="tahap.status"
                  class="timeline-item"
                  :class="kelasTahap(item, index)"
                >
                  <div class="timeline-rail" aria-hidden="true">
                    <span class="timeline-marker"></span>
                  </div>
                  <div class="timeline-copy">
                    <div class="timeline-title">
                      <strong>{{ tahap.label }}</strong>
                      <span
                        v-if="indeksStatus(item) === index"
                        class="current-label"
                      >
                        Posisi saat ini
                      </span>
                    </div>
                    <p class="timeline-description">{{ tahap.keterangan }}</p>
                  </div>
                </li>
              </ol>
            </div>
          </div>
        </article>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'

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

const tabAktif = ref('semua')
const idTerbuka = ref([])
const tabStatus = [
  { key: 'semua', label: 'Semua' },
  { key: 'aktif', label: 'Aktif' },
  { key: 'selesai', label: 'Selesai' },
  { key: 'batal', label: 'Dibatalkan' }
]

const tahapanLayanan = [
  { status: 'menunggu_konfirmasi', label: 'Menunggu Konfirmasi', keterangan: 'Pendaftaran sudah masuk dan menunggu tindak lanjut admin.' },
  { status: 'jadwal_ditetapkan', label: 'Jadwal Ditetapkan', keterangan: 'Admin sudah memberikan jadwal pelayanan.' },
  { status: 'menunggu_pelayanan', label: 'Menunggu Pelayanan', keterangan: 'Pengguna menunggu waktu pelayanan.' },
  { status: 'sedang_dilayani', label: 'Sedang Dilayani', keterangan: 'Pelayanan sedang berlangsung.' },
  { status: 'selesai_dilayani', label: 'Selesai Dilayani', keterangan: 'Pelayanan sudah selesai.' }
]

const ringkasanStatus = [
  { status: 'total', label: 'TOTAL PENDAFTARAN', icon: '▤' },
  { status: 'menunggu_konfirmasi', label: 'MENUNGGU KONFIRMASI', icon: '◷' },
  { status: 'jadwal_ditetapkan', label: 'JADWAL DITETAPKAN', icon: '▦' },
  { status: 'menunggu_pelayanan', label: 'MENUNGGU PELAYANAN', icon: '↗' },
  { status: 'sedang_dilayani', label: 'SEDANG DILAYANI', icon: '◉' },
  { status: 'selesai_dilayani', label: 'SELESAI', icon: '✓' }
]

function hitungStatus(status) {
  if (status === 'total') return props.antrean.length
  return props.antrean.filter(item => {
    const nilai = String(item.status_antrean).toLowerCase()
    if (status === 'menunggu_konfirmasi') return ['menunggu', 'menunggu_konfirmasi'].includes(nilai)
    if (status === 'menunggu_pelayanan') return ['dipanggil', 'menunggu_pelayanan'].includes(nilai)
    if (status === 'selesai_dilayani') return ['selesai', 'selesai_dilayani'].includes(nilai)
    return nilai === status
  }).length
}

function labelStatus(status) {
  return {
    menunggu: 'Menunggu Konfirmasi',
    dipanggil: 'Menunggu Pelayanan',
    selesai: 'Selesai Dilayani',
    batal: 'Dibatalkan',
    menunggu_konfirmasi: 'Menunggu Konfirmasi',
    jadwal_ditetapkan: 'Jadwal Ditetapkan',
    menunggu_pelayanan: 'Menunggu Pelayanan',
    sedang_dilayani: 'Sedang Dilayani',
    selesai_dilayani: 'Selesai Dilayani',
    dibatalkan: 'Dibatalkan'
  }[String(status).toLowerCase()] || status
}

function statusNormal(status) {
  const nilai = String(status || '').toLowerCase()
  if (nilai === 'menunggu') return 'menunggu_konfirmasi'
  if (nilai === 'dipanggil') return 'menunggu_pelayanan'
  if (nilai === 'selesai') return 'selesai_dilayani'
  if (nilai === 'batal') return 'dibatalkan'
  return nilai
}

function indeksStatus(item) {
  return tahapanLayanan.findIndex(tahap => tahap.status === statusNormal(item.status_antrean))
}

function kelasTahap(item, index) {
  const posisi = indeksStatus(item)
  if (posisi < 0) return ''
  if (index < posisi) return 'completed'
  if (index === posisi) return 'current'
  return 'pending'
}

function statusKelas(status) {
  return statusNormal(status)
}

function layananSelesai(item) {
  return ['selesai', 'selesai_dilayani'].includes(
    String(item.status_antrean || '').toLowerCase()
  )
}

function estimasiRetentionLayanan(layanan) {
  const tanggalMulai = layanan.waktu_selesai ||
    (layanan.tanggal_pelayanan
      ? `${String(layanan.tanggal_pelayanan).slice(0, 10)}T00:00:00`
      : null)

  if (!tanggalMulai) {
    return 'Estimasi tersimpan sementara di daftar layanan selama 30 hari.'
  }

  const mulai = new Date(
    String(tanggalMulai).includes('T')
      ? String(tanggalMulai)
      : String(tanggalMulai).replace(' ', 'T')
  )
  if (Number.isNaN(mulai.getTime())) {
    return 'Estimasi tersimpan sementara di daftar layanan selama 30 hari.'
  }

  const batas = new Date(mulai)
  batas.setDate(batas.getDate() + 30)
  const sisa = Math.ceil((batas.getTime() - Date.now()) / 86400000)

  return sisa > 0
    ? `Estimasi tersimpan sementara di daftar layanan ${sisa} hari lagi.`
    : 'Batas estimasi 30 hari layanan ini telah berakhir.'
}

function alurTerbuka(item) {
  return idTerbuka.value.includes(item.id_antrean)
}

function toggleAlur(item) {
  if (alurTerbuka(item)) {
    idTerbuka.value = idTerbuka.value.filter(id => id !== item.id_antrean)
  } else {
    idTerbuka.value = [...idTerbuka.value, item.id_antrean]
  }
}

const antreanFiltered = computed(() => {
  return props.antrean.filter(item => {
    const status = statusNormal(item.status_antrean)
    if (tabAktif.value === 'aktif') {
      return status !== 'selesai_dilayani' && status !== 'dibatalkan'
    }
    if (tabAktif.value === 'selesai') return status === 'selesai_dilayani'
    if (tabAktif.value === 'batal') return status === 'dibatalkan'
    return true
  })
})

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

.status-badge {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 20px;
  background: rgba(230, 176, 65, .15);
  color: #f1c66c;
  font-size: 11px;
}

.status-badge.dipanggil,
.status-badge.jadwal_ditetapkan,
.status-badge.menunggu_pelayanan {
  background: rgba(73, 155, 220, .15);
  color: #80c4f4;
}

.status-badge.sedang_dilayani {
  background: rgba(170, 115, 220, .15);
  color: #c89af4;
}

.status-badge.selesai,
.status-badge.selesai_dilayani {
  background: rgba(70, 175, 120, .15);
  color: #83d6a6;
}

.status-badge.batal,
.status-badge.dibatalkan {
  background: rgba(220, 85, 85, .15);
  color: #f49b9b;
}

.service-status-list {
  display: grid;
  gap: 14px;
}

.service-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  padding-bottom: 4px;
}

.service-tabs button {
  padding: 8px 13px;
  border: 1px solid #394a62;
  border-radius: 20px;
  background: #0d192b;
  color: #bfc7d3;
  font-size: 11px;
  font-weight: 700;
  cursor: pointer;
}

.service-tabs button.active {
  border-color: #e5c36b;
  background: rgba(201, 154, 60, .16);
  color: #f1d58a;
}

.service-card {
  overflow: hidden;
  border: 1px solid rgba(201, 154, 60, .24);
  border-radius: 9px;
  background: rgba(9, 20, 38, .72);
}

.service-summary {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 18px;
  border: none;
  background: transparent;
  color: inherit;
  text-align: left;
  cursor: pointer;
}

.service-summary:hover {
  background: rgba(201, 154, 60, .05);
}

.summary-copy {
  display: grid;
  gap: 5px;
}

.summary-heading {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 3px;
}

.summary-heading strong {
  color: #fff;
  font-size: 15px;
}

.summary-detail,
.registration-date {
  color: #b9c3d1;
  font-size: 12px;
}

.summary-retention {
  color: #e5c36b;
  font-size: 11px;
  font-weight: 700;
}

.summary-chevron {
  color: #e5c36b;
  font-size: 26px;
  line-height: 1;
}

.service-expanded {
  display: grid;
  grid-template-columns: minmax(220px, .75fr) minmax(300px, 1.25fr);
  gap: 20px;
  padding: 18px;
  border-top: 1px solid rgba(255, 255, 255, .07);
  background: rgba(13, 25, 43, .72);
}

.service-details {
  min-width: 0;
}

.service-heading {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
}

.service-label {
  color: #c99a3c;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.2px;
}

.service-heading h3 {
  margin: 7px 0 10px;
  color: #f1d58a;
  font-size: 20px;
}

.service-type {
  max-width: 180px;
  padding: 6px 9px;
  border-radius: 20px;
  background: rgba(201, 154, 60, .12);
  color: #e5c36b;
  font-size: 10px;
  text-align: right;
}

.registration-date {
  margin: 0;
}

.service-schedule {
  display: grid;
  gap: 6px;
  margin-top: 14px;
  padding: 13px;
  border-left: 3px solid #e5c36b;
  background: rgba(201, 154, 60, .08);
  color: #dce3ed;
  font-size: 12px;
}

.service-schedule h4,
.timeline-section h4 {
  margin: 0 0 5px;
  color: #f1d58a;
  font-size: 13px;
}

.timeline-section {
  min-width: 0;
}

.timeline {
  list-style: none;
  margin: 8px 0 0;
  padding: 0;
}

.timeline-item {
  display: grid;
  grid-template-columns: 24px 1fr;
  min-height: 68px;
}

.timeline-rail {
  position: relative;
  display: flex;
  justify-content: center;
}

.timeline-rail::after {
  content: '';
  position: absolute;
  top: 18px;
  bottom: -18px;
  width: 2px;
  background: #394a62;
}

.timeline-item:last-child .timeline-rail::after {
  display: none;
}

.timeline-marker {
  position: relative;
  z-index: 1;
  width: 12px;
  height: 12px;
  margin-top: 5px;
  border: 2px solid #718096;
  border-radius: 50%;
  background: #101c30;
}

.timeline-item.completed .timeline-marker,
.timeline-item.current .timeline-marker {
  border-color: #e5c36b;
  background: #e5c36b;
}

.timeline-item.completed .timeline-rail::after,
.timeline-item.current .timeline-rail::after {
  background: #c99a3c;
}

.timeline-copy {
  padding-bottom: 16px;
}

.timeline-title {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
}

.timeline-title strong {
  color: #dfe5ed;
  font-size: 12px;
}

.timeline-item.pending .timeline-title strong,
.timeline-item.pending .timeline-description {
  color: #7f8ba0;
}

.timeline-item.current .timeline-title strong {
  color: #f1d58a;
}

.current-label {
  padding: 3px 7px;
  border-radius: 20px;
  background: rgba(201, 154, 60, .16);
  color: #f1d58a;
  font-size: 9px;
  font-weight: 700;
}

.timeline-description {
  margin: 5px 0 0;
  color: #b9c3d1;
  font-size: 11px;
  line-height: 1.5;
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

  .service-expanded {
    grid-template-columns: 1fr;
  }

  .service-summary {
    align-items: flex-start;
  }

}
</style>
