<template>
  <section class="menu-page">
    <header class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Jadwal Sidang</h2>
        <p>Jadwal sidang yang telah ditetapkan admin untuk perkara Anda.</p>
      </div>
      <button
        type="button"
        class="refresh-button"
        :disabled="sedangMemuat"
        @click="muatJadwal"
      >
        {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
      </button>
    </header>

    <p v-if="pesanError" class="message error-message" role="alert">
      {{ pesanError }}
    </p>

    <div v-if="sedangMemuat" class="state-card">
      Memuat jadwal sidang...
    </div>

    <div v-else-if="daftarJadwal.length === 0" class="information-card">
      <span class="card-icon" aria-hidden="true">▦</span>
      <div>
        <h3>Belum Ada Jadwal Sidang</h3>
        <p>
          Setelah admin menetapkan tanggal, waktu, dan lokasi sidang, rinciannya
          akan ditampilkan di halaman ini.
        </p>
      </div>
    </div>

    <div v-else class="schedule-list">
      <article
        v-for="jadwal in daftarJadwal"
        :key="jadwal.id_jadwal"
        class="schedule-card"
      >
        <div class="date-block">
          <strong>{{ hari(jadwal.tanggal_sidang) }}</strong>
          <span>{{ tanggalSingkat(jadwal.tanggal_sidang) }}</span>
        </div>

        <div class="schedule-content">
          <div class="schedule-title">
            <div>
              <span class="eyebrow">NOMOR PERKARA {{ jadwal.nomor_perkara }}</span>
              <h3>{{ jadwal.nama_perkara }}</h3>
              <strong v-if="jadwal.nomor_sidang" class="hearing-number">
                Sidang Ke-{{ jadwal.nomor_sidang }}
              </strong>
            </div>
            <span class="time-badge">◷ {{ String(jadwal.waktu_sidang).slice(0, 5) }} {{ jadwal.zona_waktu || 'WIB' }}</span>
          </div>

          <span
            v-if="String(jadwal.status_perkara || '').trim() === 'Selesai'"
            class="completed-hearing-badge"
          >
            ✓ Sidang telah selesai
          </span>

          <p class="location">
            <span aria-hidden="true">⌖</span>
            {{ jadwal.lokasi || 'Lokasi akan diinformasikan' }}
          </p>
          <p v-if="jadwal.keterangan" class="note">{{ jadwal.keterangan }}</p>
          <p v-if="String(jadwal.status_perkara || '').trim() === 'Selesai'" class="retention-estimate">
            {{ estimasiRetensi(jadwal) }}
          </p>
        </div>
      </article>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { apiRequest } from '../../services/api'

const daftarJadwal = ref([])
const sedangMemuat = ref(false)
const pesanError = ref('')

async function muatJadwal() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('jadwal-sidang.php')

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Jadwal sidang gagal dimuat.')
    }

    daftarJadwal.value = Array.isArray(hasil.data)
      ? [...hasil.data]
        .filter(jadwal => masihDalamEstimasi(jadwal))
        .sort((a, b) => urutanJadwalTerbaru(a, b))
      : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat jadwal sidang.'
  } finally {
    sedangMemuat.value = false
  }
}

function hari(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(`${tanggal}T00:00:00`)

  if (Number.isNaN(date.getTime())) return '—'

  return date.toLocaleDateString('id-ID', { weekday: 'long' })
}

function tanggalSingkat(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(`${tanggal}T00:00:00`)

  if (Number.isNaN(date.getTime())) return tanggal

  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}

function batasRetensi(jadwal) {
  const tanggalMulai = jadwal.waktu_selesai ||
    (jadwal.tanggal_sidang ? `${String(jadwal.tanggal_sidang).slice(0, 10)}T00:00:00` : null)
  if (!tanggalMulai) return null

  const mulai = new Date(
    String(tanggalMulai).includes('T')
      ? String(tanggalMulai)
      : String(tanggalMulai).replace(' ', 'T')
  )
  if (Number.isNaN(mulai.getTime())) return null

  const batas = new Date(mulai)
  batas.setDate(batas.getDate() + 30)
  return batas
}

function masihDalamEstimasi(jadwal) {
  if (String(jadwal.status_perkara || '').trim() !== 'Selesai') return true

  const batas = batasRetensi(jadwal)
  return batas ? new Date() <= batas : true
}

function urutanJadwalTerbaru(a, b) {
  const waktuA = new Date(
    `${String(a.tanggal_sidang || '').slice(0, 10)}T${String(a.waktu_sidang || '00:00').slice(0, 5)}:00`
  )
  const waktuB = new Date(
    `${String(b.tanggal_sidang || '').slice(0, 10)}T${String(b.waktu_sidang || '00:00').slice(0, 5)}:00`
  )

  const selisihWaktu = waktuB.getTime() - waktuA.getTime()
  if (selisihWaktu !== 0) return selisihWaktu

  return Number(b.id_jadwal || 0) - Number(a.id_jadwal || 0)
}

function estimasiRetensi(jadwal) {
  const batas = batasRetensi(jadwal)
  if (!batas) return 'Estimasi tersimpan 30 hari setelah sidang selesai.'

  const sisa = Math.ceil((batas.getTime() - Date.now()) / 86400000)
  return sisa > 0
    ? `Estimasi tersimpan ${sisa} hari lagi.`
    : 'Data akan segera hilang dari daftar aktif.'
}

onMounted(muatJadwal)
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

.eyebrow {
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

.refresh-button {
  padding: 10px 15px;
  border: 1px solid rgba(201, 154, 60, 0.55);
  border-radius: 8px;
  background: rgba(201, 154, 60, 0.1);
  color: #e5c36b;
  font-weight: 700;
  cursor: pointer;
}

.refresh-button:disabled {
  opacity: 0.6;
  cursor: wait;
}

.information-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 28px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.information-card h3 {
  margin: 0 0 8px;
  color: #f1d58a;
}

.schedule-list {
  display: grid;
  gap: 14px;
}

.schedule-card {
  display: flex;
  align-items: flex-start;
  gap: 18px;
  padding: 20px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.date-block {
  display: flex;
  flex: 0 0 82px;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 74px;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 9px;
  background: rgba(201, 154, 60, 0.1);
  color: #f1d58a;
  text-align: center;
}

.date-block strong {
  font-size: 13px;
  text-transform: capitalize;
}

.date-block span {
  margin-top: 5px;
  color: #c4cbd6;
  font-size: 11px;
}

.schedule-content {
  flex: 1;
  min-width: 0;
}

.schedule-title {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 14px;
}

.schedule-title h3 {
  margin: 6px 0 8px;
  color: #f1d58a;
  font-size: 17px;
}

.hearing-number {
  display: inline-block;
  margin-bottom: 8px;
  color: #75b8ff;
  font-size: 12px;
}

.time-badge {
  padding: 6px 9px;
  border-radius: 99px;
  background: rgba(57, 159, 111, 0.16);
  color: #8fe0b0;
  font-size: 12px;
  white-space: nowrap;
}

.completed-hearing-badge {
  display: inline-flex;
  width: fit-content;
  margin-top: 10px;
  padding: 6px 10px;
  border: 1px solid rgba(80, 190, 130, 0.35);
  border-radius: 99px;
  background: rgba(60, 160, 100, 0.17);
  color: #a8e6bd;
  font-size: 12px;
  font-weight: 700;
}

.location,
.note {
  margin: 6px 0 0;
  color: #c4cbd6;
  font-size: 13px;
  line-height: 1.6;
}

.retention-estimate {
  margin: 10px 0 0;
  color: #e5c36b;
  font-size: 12px;
  font-weight: 700;
}

.location span {
  margin-right: 5px;
  color: #e5c36b;
}

.state-card {
  padding: 28px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
  color: #c4cbd6;
  text-align: center;
}

.message {
  padding: 12px 15px;
  border-radius: 8px;
  font-size: 13px;
}

.error-message {
  border: 1px solid rgba(255, 100, 100, 0.35);
  background: rgba(180, 55, 55, 0.15);
  color: #ffb7b7;
}

@media (max-width: 600px) {
  .page-heading,
  .schedule-title {
    align-items: flex-start;
    flex-direction: column;
  }

  .schedule-card {
    gap: 12px;
    padding: 15px;
  }

  .date-block {
    flex-basis: 68px;
  }
}
</style>
