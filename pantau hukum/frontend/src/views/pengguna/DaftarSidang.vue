<template>
  <section class="hearing-page">
    <header class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Daftar Sidang</h2>
        <p>Ajukan permohonan jadwal sidang untuk perkara Anda.</p>
      </div>
      <button type="button" class="refresh-button" :disabled="sedangMemuat" @click="muatData">
        {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
      </button>
    </header>

    <p v-if="pesanError" class="error-message" role="alert">{{ pesanError }}</p>
    <p v-if="pesanSukses" class="success-message" role="status">{{ pesanSukses }}</p>

    <form class="request-form" @submit.prevent="kirimPermohonan">
      <div>
        <span class="eyebrow">PERMOHONAN BARU</span>
        <h3>Ajukan Jadwal Sidang</h3>
        <p>Pilih perkara. Admin akan menetapkan tanggal, jam, dan lokasi sidang.</p>
      </div>
      <label>
        Perkara
        <select v-model="idPerkara" required :disabled="sedangMengirim || perkaraTersedia.length === 0">
          <option value="" disabled>-- Pilih perkara --</option>
          <option v-for="perkara in perkaraTersedia" :key="perkara.id_perkara" :value="String(perkara.id_perkara)">
            {{ perkara.nomor_perkara }} · {{ perkara.nama_perkara }}
          </option>
        </select>
      </label>
      <label>
        Catatan (opsional)
        <textarea v-model.trim="keterangan" rows="3" maxlength="2000" placeholder="Catatan untuk petugas"></textarea>
      </label>
      <p v-if="perkaraSaya.length === 0 && !sedangMemuat" class="muted">
        Belum ada perkara pada akun Anda. Perkara perlu didaftarkan terlebih dahulu.
      </p>
      <p v-else-if="perkaraTersedia.length === 0 && !sedangMemuat" class="muted">
        Semua perkara Anda sudah pernah atau sedang terdaftar pada daftar sidang.
      </p>
      <button class="submit-button" type="submit" :disabled="sedangMengirim || !idPerkara">
        {{ sedangMengirim ? 'Mengirim...' : 'Kirim Permohonan' }}
      </button>
    </form>

    <section class="request-list">
      <div class="list-heading">
        <div>
          <h3>Permohonan Saya</h3>
          <p>Status berubah menjadi terkonfirmasi setelah admin menetapkan jadwal.</p>
        </div>
        <span class="total-pill">{{ permohonan.length }} Permohonan</span>
      </div>

      <div v-if="sedangMemuat" class="empty-state">Memuat permohonan sidang...</div>
      <div v-else-if="permohonan.length === 0" class="empty-state">
        Belum ada permohonan jadwal sidang.
      </div>
      <div v-else class="request-cards">
        <article v-for="item in permohonan" :key="item.id_permohonan" class="request-card">
          <div class="request-heading">
            <div>
              <span class="case-number">{{ item.nomor_perkara }}</span>
              <h4>{{ item.nama_perkara }}</h4>
            </div>
            <span class="status-pill" :class="item.status">
              {{ labelStatus(item.status) }}
            </span>
          </div>
          <span
            v-if="String(item.status_perkara || '').trim() === 'Selesai'"
            class="completed-hearing-badge"
          >
            ✓ Sidang telah selesai
          </span>
          <p v-if="item.keterangan_permohonan" class="request-note">
            Catatan: {{ item.keterangan_permohonan }}
          </p>
          <div v-if="item.status === 'terkonfirmasi' && item.tanggal_sidang" class="schedule-details">
            <strong>
              {{ item.nomor_sidang ? `Sidang Ke-${item.nomor_sidang} — Jadwal sidang` : 'Jadwal sidang' }}
            </strong>
            <span>{{ formatTanggal(item.tanggal_sidang) }} · {{ String(item.waktu_sidang).slice(0, 5) }} {{ item.zona_waktu || 'WIB' }}</span>
            <span>{{ item.lokasi || 'Lokasi belum diinformasikan' }}</span>
            <span v-if="item.keterangan_jadwal">{{ item.keterangan_jadwal }}</span>
            <small>Rincian jadwal juga tersedia di menu Lacak Perkara.</small>
            <small v-if="String(item.status_perkara || '').trim() === 'Selesai'" class="retention-estimate">
              {{ estimasiRetensi(item) }}
            </small>
          </div>
        </article>
      </div>
    </section>
  </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { apiRequest } from '../../services/api'

const perkaraSaya = ref([])
const permohonan = ref([])
const idPerkara = ref('')
const keterangan = ref('')
const sedangMemuat = ref(false)
const sedangMengirim = ref(false)
const pesanError = ref('')
const pesanSukses = ref('')

const perkaraTersedia = computed(() => {
  const sudahTerdaftar = new Set(
    permohonan.value
      .map(item => String(item.id_perkara))
  )

  return perkaraSaya.value.filter(
    item => !sudahTerdaftar.has(String(item.id_perkara))
  )
})

async function muatData() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const [hasilPermohonan, hasilPerkara] = await Promise.all([
      apiRequest('daftar-sidang.php'),
      apiRequest('perkara.php')
    ])

    if (hasilPermohonan.status !== 'success' || hasilPerkara.status !== 'success') {
      throw new Error(
        hasilPermohonan.pesan || hasilPerkara.pesan || 'Data daftar sidang gagal dimuat.'
      )
    }

    permohonan.value = Array.isArray(hasilPermohonan.data)
      ? hasilPermohonan.data.filter(item => masihDalamEstimasi(item))
      : []
    perkaraSaya.value = Array.isArray(hasilPerkara.data) ? hasilPerkara.data : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat data daftar sidang.'
  } finally {
    sedangMemuat.value = false
  }
}

async function kirimPermohonan() {
  if (sedangMengirim.value || !idPerkara.value) return

  sedangMengirim.value = true
  pesanError.value = ''
  pesanSukses.value = ''

  try {
    const hasil = await apiRequest('daftar-sidang.php', {
      method: 'POST',
      body: JSON.stringify({
        id_perkara: Number(idPerkara.value),
        keterangan: keterangan.value
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Permohonan jadwal sidang gagal dikirim.')
    }

    pesanSukses.value = hasil.pesan
    idPerkara.value = ''
    keterangan.value = ''
    await muatData()
  } catch (error) {
    pesanError.value = error.message || 'Gagal mengirim permohonan jadwal sidang.'
  } finally {
    sedangMengirim.value = false
  }
}

function labelStatus(status) {
  return status === 'terkonfirmasi' ? 'Terkonfirmasi' : 'Menunggu Jadwal'
}

function batasRetensi(item) {
  const tanggalMulai = item.waktu_selesai ||
    (item.tanggal_sidang ? `${String(item.tanggal_sidang).slice(0, 10)}T00:00:00` : null)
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

function masihDalamEstimasi(item) {
  if (String(item.status_perkara || '').trim() !== 'Selesai') return true

  const batas = batasRetensi(item)
  return batas ? new Date() <= batas : true
}

function estimasiRetensi(item) {
  const batas = batasRetensi(item)
  if (!batas) return 'Estimasi tersimpan 30 hari setelah sidang selesai.'

  const sisa = Math.ceil((batas.getTime() - Date.now()) / 86400000)
  return sisa > 0
    ? `Estimasi tersimpan ${sisa} hari lagi.`
    : 'Data akan segera hilang dari daftar aktif.'
}

function formatTanggal(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(`${String(tanggal).slice(0, 10)}T00:00:00`)
  if (Number.isNaN(date.getTime())) return tanggal
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric'
  })
}

onMounted(muatData)
</script>

<style scoped>
.hearing-page {
  color: #f4f0e7;
}

.page-heading,
.list-heading,
.request-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
}

.page-heading {
  margin-bottom: 24px;
}

.eyebrow,
.case-number {
  color: #c99a3c;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
}

.page-heading h2 {
  margin: 9px 0 7px;
  color: #fff;
  font-size: 27px;
}

.page-heading p,
.request-form p,
.list-heading p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
  line-height: 1.6;
}

.refresh-button,
.submit-button {
  padding: 10px 15px;
  border: 1px solid #c99a3c;
  border-radius: 8px;
  background: rgba(201, 154, 60, .12);
  color: #f1d58a;
  font-weight: 700;
  cursor: pointer;
}

.request-form,
.request-list {
  padding: 22px;
  border: 1px solid rgba(201, 154, 60, .28);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.request-form {
  display: grid;
  gap: 16px;
  margin-bottom: 22px;
}

.request-form h3,
.list-heading h3 {
  margin: 6px 0;
  color: #f1d58a;
}

.request-form label {
  display: grid;
  gap: 7px;
  color: #dce3ed;
  font-size: 13px;
}

.request-form select,
.request-form textarea {
  width: 100%;
  padding: 11px 12px;
  border: 1px solid rgba(201, 154, 60, .35);
  border-radius: 7px;
  background: #0b1729;
  color: #f4f0e7;
  font: inherit;
}

.request-form textarea {
  resize: vertical;
}

.submit-button {
  justify-self: start;
  background: #e5c36b;
  color: #101c30;
}

.submit-button:disabled,
.refresh-button:disabled {
  cursor: wait;
  opacity: .6;
}

.list-heading {
  margin-bottom: 18px;
}

.list-heading h3 {
  margin-top: 0;
}

.list-heading p {
  margin: 0;
}

.total-pill,
.status-pill {
  padding: 7px 11px;
  border-radius: 20px;
  background: rgba(201, 154, 60, .15);
  color: #e5c36b;
  font-size: 12px;
  white-space: nowrap;
}

.request-cards {
  display: grid;
  gap: 13px;
}

.request-card {
  padding: 18px;
  border: 1px solid rgba(255, 255, 255, .08);
  border-radius: 9px;
  background: rgba(9, 20, 38, .7);
}

.request-heading h4 {
  margin: 6px 0 0;
  color: #fff;
}

.status-pill.terkonfirmasi {
  background: rgba(70, 175, 120, .16);
  color: #83d6a6;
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

.request-note {
  margin: 12px 0 0;
  color: #c4cbd6;
  font-size: 13px;
}

.schedule-details {
  display: grid;
  gap: 6px;
  margin-top: 14px;
  padding: 13px;
  border-left: 3px solid #e5c36b;
  background: rgba(201, 154, 60, .08);
  color: #dce3ed;
  font-size: 13px;
}

.schedule-details strong {
  color: #f1d58a;
}

.schedule-details small,
.muted {
  color: #aeb7c5;
}

.schedule-details .retention-estimate {
  color: #e5c36b;
  font-weight: 700;
}

.empty-state {
  padding: 28px 12px;
  color: #c4cbd6;
  text-align: center;
}

.error-message,
.success-message {
  margin: 0 0 14px;
  padding: 12px;
  border-radius: 8px;
  font-size: 13px;
}

.error-message {
  background: rgba(180, 55, 55, .15);
  color: #ffb7b7;
}

.success-message {
  background: rgba(70, 175, 120, .15);
  color: #83d6a6;
}

@media (max-width: 650px) {
  .page-heading,
  .list-heading,
  .request-heading {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>
