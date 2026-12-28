<template>
  <section class="menu-page">
    <header class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Lacak Perkara</h2>
        <p>Pantau perkembangan perkara hukum Anda.</p>
      </div>
      <button
        type="button"
        class="refresh-button"
        :disabled="sedangMemuat"
        @click="muatPerkara"
      >
        {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
      </button>
    </header>

    <p v-if="pesanError" class="message error-message" role="alert">
      {{ pesanError }}
    </p>

    <div v-if="sedangMemuat" class="state-card" role="status">
      Memuat data perkara...
    </div>

    <div
      v-else-if="!pesanError && daftarPerkara.length === 0"
      class="information-card"
    >
      <span class="card-icon" aria-hidden="true">⚖</span>
      <div>
        <h3>Belum Ada Perkara</h3>
        <p>
          Minta admin menambahkan perkara melalui menu Data Perkara dan memilih
          akun Anda pada kolom Pilih Pengguna.
        </p>
      </div>
    </div>

    <div v-else-if="daftarPerkara.length > 0" class="case-list">
      <article
        v-for="perkara in daftarPerkara"
        :key="perkara.id_perkara"
        class="case-card"
      >
        <button
          type="button"
          class="case-summary"
          :aria-expanded="alurTerbuka(perkara)"
          :aria-controls="`alur-perkara-${perkara.id_perkara}`"
          @click="toggleAlur(perkara)"
        >
          <span class="summary-copy">
            <span class="summary-case">
              {{ perkara.nomor_perkara }} · {{ perkara.nama_perkara }}
            </span>
            <strong class="summary-status">
              {{ statusTerkini(perkara) || 'Belum ada status' }}
            </strong>
            <span class="summary-description">
              {{ ringkasanPerkara(perkara) }}
            </span>
          </span>
          <span class="summary-chevron" aria-hidden="true">
            {{ alurTerbuka(perkara) ? '⌄' : '›' }}
          </span>
        </button>

        <div
          v-if="alurTerbuka(perkara)"
          :id="`alur-perkara-${perkara.id_perkara}`"
          class="case-expanded"
        >
          <div class="case-details">
            <div class="case-heading">
              <div>
                <span class="case-label">NOMOR PERKARA</span>
                <h3>{{ perkara.nomor_perkara }}</h3>
              </div>
              <span class="case-type">{{ perkara.jenis_perkara || 'Perkara hukum' }}</span>
            </div>
            <p class="case-name">{{ perkara.nama_perkara }}</p>
            <p class="registration-date">
              Terdaftar sejak {{ formatTanggal(perkara.created_at) }}
            </p>
            <div v-if="perkara.jadwal_sidang?.length" class="case-hearing-list">
              <h4>Jadwal Sidang</h4>
              <article
                v-for="jadwal in perkara.jadwal_sidang"
                :key="jadwal.id_jadwal"
                class="case-hearing"
              >
                <strong>{{ formatTanggal(jadwal.tanggal_sidang) }} · {{ String(jadwal.waktu_sidang).slice(0, 5) }}</strong>
                <span>{{ jadwal.lokasi || 'Lokasi belum diinformasikan' }}</span>
                <span v-if="jadwal.keterangan">{{ jadwal.keterangan }}</span>
              </article>
            </div>
          </div>

          <div class="timeline-section">
            <h4>Perjalanan Perkara</h4>
            <div class="stage-groups">
              <section
                v-for="(kelompok, kelompokIndex) in kelompokTahapan"
                :key="kelompok.nama"
                class="stage-group"
                :class="kelasKelompok(perkara, kelompokIndex)"
              >
                <div class="stage-heading">
                  <strong>{{ kelompok.nama }}</strong>
                  <span class="stage-progress">
                    {{ labelKelompok(perkara, kelompokIndex) }}
                  </span>
                </div>
                <ol class="timeline">
                  <li
                    v-for="status in kelompok.status"
                    :key="status"
                    class="timeline-item"
                    :class="kelasTahap(perkara, status)"
                  >
                    <time
                      v-if="riwayatUntukStatus(perkara, status)"
                      class="timeline-time"
                    >
                      {{ formatTanggalWaktu(riwayatUntukStatus(perkara, status).waktu_perubahan) }}
                    </time>
                    <div class="timeline-rail" aria-hidden="true">
                      <span class="timeline-marker"></span>
                    </div>
                    <div class="timeline-copy">
                      <div class="timeline-title">
                        <strong>{{ status }}</strong>
                        <span
                          v-if="status === statusTerkini(perkara) && indeksTahap(perkara) >= 0"
                          class="current-label"
                        >
                          Posisi saat ini
                        </span>
                      </div>
                      <p
                        v-if="riwayatUntukStatus(perkara, status)?.keterangan"
                        class="timeline-description"
                      >
                        {{ riwayatUntukStatus(perkara, status).keterangan }}
                      </p>
                    </div>
                  </li>
                </ol>
              </section>
            </div>
            <p v-if="indeksTahap(perkara) === -1" class="unknown-status">
              Tahapan untuk status ini belum tersedia.
            </p>
          </div>
        </div>
      </article>
    </div>
  </section>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'
import { apiRequest } from '../../services/api'

const kelompokTahapan = [
  {
    nama: 'Tahap 1 – Pendaftaran',
    status: ['Pengajuan Perkara', 'Terdaftar']
  },
  {
    nama: 'Tahap 2 – Verifikasi Dokumen',
    status: [
      'Menunggu Verifikasi',
      'Dalam Verifikasi',
      'Perlu Perbaikan Dokumen',
      'Dokumen Dilengkapi',
      'Terverifikasi'
    ]
  },
  {
    nama: 'Tahap 3 – Pemrosesan Perkara',
    status: ['Dalam Proses', 'Menunggu Penetapan Jadwal Sidang']
  },
  {
    nama: 'Tahap 4 – Penjadwalan dan Pemanggilan',
    status: [
      'Jadwal Sidang Ditetapkan',
      'Panggilan Sidang',
      'Menunggu Hari Sidang'
    ]
  },
  {
    nama: 'Tahap 5 – Persidangan',
    status: ['Dalam Persidangan', 'Sidang Ditunda', 'Sidang Dilanjutkan']
  },
  {
    nama: 'Tahap 6 – Penyelesaian',
    status: [
      'Menunggu Putusan',
      'Putusan Ditetapkan',
      'Menunggu Penyelesaian Administrasi',
      'Selesai'
    ]
  }
]
const semuaTahapan = kelompokTahapan.flatMap(kelompok => kelompok.status)
const statusLama = {
  'Menunggu Jadwal Sidang': 'Menunggu Penetapan Jadwal Sidang'
}

const daftarPerkara = ref([])
const sedangMemuat = ref(false)
const pesanError = ref('')
const alurTerbukaPerkara = ref({})
let intervalPembaruan

function alurTerbuka(perkara) {
  return Boolean(alurTerbukaPerkara.value[perkara.id_perkara])
}

function toggleAlur(perkara) {
  const idPerkara = perkara.id_perkara
  alurTerbukaPerkara.value[idPerkara] =
    !alurTerbukaPerkara.value[idPerkara]
}

async function muatPerkara() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('perkara.php')

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Data perkara gagal dimuat.')
    }

    daftarPerkara.value = Array.isArray(hasil.data) ? hasil.data : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat data perkara.'
  } finally {
    sedangMemuat.value = false
  }
}

function perbaruiSaatHalamanAktif() {
  if (document.visibilityState === 'visible') {
    muatPerkara()
  }
}

function indeksTahap(perkara) {
  return semuaTahapan.indexOf(statusTerkini(perkara))
}

function statusTerkini(perkara) {
  return namaStatus(perkara.status_perkara)
}

function namaStatus(status) {
  return statusLama[status] || status
}

function kelompokUntukStatus(status) {
  const statusNormal = namaStatus(status)
  return kelompokTahapan.find(kelompok =>
    kelompok.status.includes(statusNormal)
  )?.nama || 'Tahap perkara'
}

function riwayatUntukStatus(perkara, status) {
  return (perkara.riwayat_status || []).find(
    riwayat => namaStatus(riwayat.status_baru) === status
  )
}

function ringkasanPerkara(perkara) {
  const riwayat = riwayatUntukStatus(perkara, statusTerkini(perkara))
  return riwayat?.keterangan || kelompokUntukStatus(perkara.status_perkara)
}

function indeksKelompok(kelompokIndex) {
  return kelompokTahapan
    .slice(0, kelompokIndex)
    .reduce((jumlah, kelompok) => jumlah + kelompok.status.length, 0)
}

function kelasKelompok(perkara, kelompokIndex) {
  const aktif = indeksTahap(perkara)
  const mulai = indeksKelompok(kelompokIndex)
  const akhir = mulai + kelompokTahapan[kelompokIndex].status.length - 1

  return {
    'is-complete': aktif >= 0 && aktif > akhir,
    'is-current': aktif >= mulai && aktif <= akhir
  }
}

function labelKelompok(perkara, kelompokIndex) {
  const { 'is-complete': selesai, 'is-current': berlangsung } =
    kelasKelompok(perkara, kelompokIndex)

  if (selesai) return 'Selesai'
  if (berlangsung) return 'Berlangsung'
  return 'Berikutnya'
}

function kelasTahap(perkara, status) {
  const aktif = indeksTahap(perkara)
  const indeks = semuaTahapan.indexOf(status)

  return {
    'is-complete': aktif >= 0 && indeks < aktif,
    'is-current': indeks === aktif
  }
}

function formatTanggal(tanggal) {
  if (!tanggal) return '—'

  const date = new Date(`${String(tanggal).slice(0, 10)}T00:00:00`)

  if (Number.isNaN(date.getTime())) return '—'

  return date.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
}

function formatTanggalWaktu(tanggal) {
  if (!tanggal) return '—'

  const date = new Date(`${String(tanggal).replace(' ', 'T')}Z`)

  if (Number.isNaN(date.getTime())) return '—'

  const now = new Date()
  const hariIni =
    date.getFullYear() === now.getFullYear() &&
    date.getMonth() === now.getMonth() &&
    date.getDate() === now.getDate()
  const opsiTanggal = {
    day: 'numeric',
    month: 'short'
  }

  if (!hariIni && date.getFullYear() !== now.getFullYear()) {
    opsiTanggal.year = 'numeric'
  }

  const tanggalFormat = hariIni
    ? 'Hari ini'
    : date.toLocaleDateString('id-ID', opsiTanggal)
  const waktuFormat = date.toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  })

  return `${tanggalFormat}\n${waktuFormat}`
}

onMounted(() => {
  muatPerkara()
  intervalPembaruan = window.setInterval(perbaruiSaatHalamanAktif, 30000)
  document.addEventListener('visibilitychange', perbaruiSaatHalamanAktif)
})

onBeforeUnmount(() => {
  window.clearInterval(intervalPembaruan)
  document.removeEventListener('visibilitychange', perbaruiSaatHalamanAktif)
})
</script>

<style scoped>
.menu-page {
  color: #f4f0e7;
}

.page-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 28px;
}

.eyebrow,
.case-label {
  color: #c99a3c;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
}

.page-heading h2 {
  margin: 10px 0 7px;
  color: #fff;
  font-size: 27px;
}

.page-heading p,
.information-card p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
  line-height: 1.7;
}

.refresh-button {
  padding: 10px 15px;
  border: 1px solid rgba(241, 213, 138, 0.7);
  border-radius: 8px;
  background: rgba(241, 213, 138, 0.12);
  color: #f1d58a;
  font-weight: 700;
  cursor: pointer;
}

.refresh-button:disabled {
  opacity: 0.6;
  cursor: wait;
}

.case-list {
  display: grid;
  gap: 18px;
}

.case-card {
  overflow: hidden;
  border-radius: 12px;
}

.information-card,
.state-card {
  overflow: hidden;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.case-summary {
  display: flex;
  align-items: center;
  width: 100%;
  gap: 18px;
  padding: 19px 22px;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
  color: #e0e5ed;
  font: inherit;
  text-align: left;
  cursor: pointer;
  transition: background 0.2s ease, border-color 0.2s ease;
}

.case-summary:hover {
  border-color: rgba(229, 195, 107, 0.65);
  background: linear-gradient(135deg, #20334e, #14243a);
}

.case-summary:focus-visible {
  outline: 3px solid rgba(229, 195, 107, 0.5);
  outline-offset: 3px;
}

.summary-copy {
  display: grid;
  flex: 1;
  min-width: 0;
  gap: 5px;
}

.summary-case {
  overflow: hidden;
  color: #e0e5ed;
  font-size: 11px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.summary-status {
  color: #f1d58a;
  font-size: 20px;
  line-height: 1.3;
}

.summary-description {
  display: -webkit-box;
  overflow: hidden;
  color: #fff;
  font-size: 14px;
  line-height: 1.5;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
}

.summary-chevron {
  flex: 0 0 auto;
  margin-left: auto;
  color: #e5c36b;
  font-size: 34px;
  line-height: 1;
}

.case-expanded {
  overflow: hidden;
  margin-top: 9px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.case-details {
  padding: 21px 22px 18px;
  border-bottom: 1px solid rgba(201, 154, 60, 0.18);
}

.case-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 14px;
}

.case-heading h3 {
  margin: 6px 0 0;
  color: #fff;
  font-size: 17px;
  overflow-wrap: anywhere;
}

.case-type {
  padding: 6px 10px;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 99px;
  color: #e0e5ed;
  font-size: 11px;
  white-space: nowrap;
}

.case-name {
  margin: 12px 0 5px;
  color: #e4e9f0;
  font-size: 14px;
  font-weight: 600;
}

.registration-date {
  color: #e0e5ed;
  font-size: 12px;
}

.case-hearing-list {
  display: grid;
  gap: 9px;
  margin-top: 16px;
}

.case-hearing-list h4 {
  margin: 0;
  color: #f1d58a;
  font-size: 13px;
}

.case-hearing {
  display: grid;
  gap: 5px;
  padding: 11px 13px;
  border-left: 3px solid #e5c36b;
  border-radius: 4px;
  background: rgba(201, 154, 60, 0.08);
  color: #c4cbd6;
  font-size: 12px;
}

.case-hearing strong {
  color: #f1d58a;
}

.timeline-section {
  padding: 20px 22px 8px;
  border-bottom: 1px solid rgba(201, 154, 60, 0.18);
}

.timeline-section h4 {
  margin: 0 0 19px;
  color: #fff;
  font-size: 14px;
}

.stage-groups {
  display: grid;
  gap: 12px;
}

.stage-group {
  padding: 13px 14px 3px;
  border: 1px solid rgba(201, 154, 60, 0.15);
  border-radius: 9px;
  background: rgba(8, 18, 32, 0.35);
}

.stage-group.is-current {
  border-color: rgba(201, 154, 60, 0.55);
  background: rgba(201, 154, 60, 0.07);
}

.stage-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  padding-bottom: 11px;
  border-bottom: 1px solid rgba(201, 154, 60, 0.15);
  color: #f1d58a;
  font-size: 13px;
}

.is-current .stage-heading {
  color: #f1d58a;
}

.is-complete .stage-heading {
  color: #d3dddf;
}

.stage-progress {
  color: #fff;
  font-size: 10px;
  font-weight: 600;
  white-space: nowrap;
}

.stage-group.is-current .stage-progress {
  color: #fff;
}

.stage-group.is-complete .stage-progress {
  color: #8fe0b0;
}

.timeline {
  margin: 12px 0 0;
  padding: 0;
  list-style: none;
}

.timeline-item {
  display: grid;
  grid-template-columns: 72px 16px minmax(0, 1fr);
  column-gap: 8px;
  min-height: 58px;
  padding-bottom: 20px;
  color: #e0e5ed;
}

.timeline-time {
  grid-column: 1;
  grid-row: 1;
  color: #fff;
  font-size: 12px;
  line-height: 1.45;
  text-align: right;
  white-space: pre-line;
}

.timeline-rail {
  position: relative;
  grid-column: 2;
  grid-row: 1;
  display: flex;
  justify-content: center;
}

.timeline-item:not(:last-child) .timeline-rail::after {
  position: absolute;
  top: 15px;
  bottom: -20px;
  left: 50%;
  width: 1px;
  transform: translateX(-50%);
  background: #68727c;
  content: '';
}

.timeline-marker {
  z-index: 1;
  display: block;
  width: 14px;
  height: 14px;
  margin-top: 2px;
  box-sizing: border-box;
  border-radius: 50%;
  background: #aeb3b7;
}

.timeline-copy {
  grid-column: 3;
  grid-row: 1;
  min-width: 0;
  padding: 0 0 8px;
  font-size: 13px;
  text-align: left;
}

.timeline-title {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 9px;
}

.timeline-description {
  margin: 6px 0 0;
  color: #fff;
  font-size: 12px;
  font-weight: 400;
  line-height: 1.55;
  text-align: left;
  white-space: pre-wrap;
  overflow-wrap: anywhere;
}

.timeline-item.is-current .timeline-marker {
  background: #e5c36b;
}

.is-complete .timeline-copy {
  color: #e4e9f0;
}

.is-current .timeline-copy {
  color: #f1d58a;
  font-weight: 700;
}

.current-label {
  padding: 3px 7px;
  border-radius: 99px;
  background: rgba(201, 154, 60, 0.18);
  color: #fff;
  font-size: 10px;
  font-weight: 600;
}

.information-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 28px;
}

.card-icon {
  display: grid;
  flex: 0 0 auto;
  place-items: center;
  width: 48px;
  height: 48px;
  border: 1px solid rgba(201, 154, 60, 0.45);
  border-radius: 10px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
  font-size: 23px;
}

.information-card h3 {
  margin: 0 0 8px;
  color: #f1d58a;
}

.state-card {
  padding: 28px;
  color: #c4cbd6;
  text-align: center;
}

.message {
  margin-bottom: 16px;
  padding: 12px 15px;
  border-radius: 8px;
  font-size: 13px;
}

.error-message {
  border: 1px solid rgba(255, 100, 100, 0.35);
  background: rgba(180, 55, 55, 0.15);
  color: #ffb7b7;
}

.unknown-status {
  margin: 0 0 12px 41px;
  color: #fff;
  font-size: 12px;
}

@media (max-width: 600px) {
  .page-heading,
  .case-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .case-summary,
  .case-details,
  .timeline-section {
    padding-right: 16px;
    padding-left: 16px;
  }

  .stage-group {
    padding-right: 10px;
    padding-left: 10px;
  }

  .stage-heading {
    align-items: flex-start;
    flex-direction: column;
    gap: 4px;
  }

  .timeline-item {
    grid-template-columns: 58px 14px minmax(0, 1fr);
    column-gap: 6px;
  }

  .summary-status {
    font-size: 17px;
  }
}
</style>
