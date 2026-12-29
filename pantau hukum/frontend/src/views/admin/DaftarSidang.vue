<template>
  <section class="hearing-admin">
    <header class="page-heading">
      <div>
        <span class="eyebrow">PENGELOLAAN PERSIDANGAN</span>
        <h2>Permohonan Daftar Sidang</h2>
        <p>Tinjau permohonan pengguna dan tetapkan jadwal sidangnya.</p>
      </div>
      <button type="button" class="refresh-button" :disabled="sedangMemuat" @click="muatPermohonan">
        {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
      </button>
    </header>

    <p v-if="pesanError" class="error-message" role="alert">{{ pesanError }}</p>
    <p v-if="pesanSukses" class="success-message" role="status">{{ pesanSukses }}</p>

    <div class="request-panel">
      <div class="panel-heading">
        <div>
          <h3>Daftar Permohonan</h3>
          <p>Permohonan menunggu jadwal ditampilkan terlebih dahulu.</p>
        </div>
        <span class="total-pill">{{ permohonan.length }} Data</span>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Pengguna</th>
              <th>Perkara</th>
              <th>Catatan</th>
              <th>Status</th>
              <th>Jadwal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sedangMemuat">
              <td colspan="6" class="empty-cell">Memuat permohonan...</td>
            </tr>
            <tr v-else-if="permohonan.length === 0">
              <td colspan="6" class="empty-cell">Belum ada permohonan daftar sidang.</td>
            </tr>
            <tr v-for="item in permohonan" v-else :key="item.id_permohonan">
              <td>{{ item.nama_lengkap }}</td>
              <td>
                <strong>{{ item.nomor_perkara }}</strong>
                <small>{{ item.nama_perkara }}</small>
              </td>
              <td>{{ item.keterangan_permohonan || '—' }}</td>
              <td>
                <span class="status-pill" :class="item.status">
                  {{ labelStatus(item.status) }}
                </span>
              </td>
              <td>
                <template v-if="item.tanggal_sidang">
                  {{ formatTanggal(item.tanggal_sidang) }} · {{ String(item.waktu_sidang).slice(0, 5) }}
                  <small>{{ item.lokasi || 'Lokasi belum ditentukan' }}</small>
                </template>
                <template v-else>Belum ditetapkan</template>
              </td>
              <td>
                <button type="button" class="action-button" @click="bukaForm(item)">
                  {{ item.status === 'terkonfirmasi' ? 'Ubah Jadwal' : 'Tetapkan Jadwal' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="permohonanDipilih" class="modal-overlay" @click.self="tutupForm">
      <form class="schedule-form" @submit.prevent="simpanJadwal">
        <button type="button" class="close-button" aria-label="Tutup" @click="tutupForm">×</button>
        <span class="eyebrow">TETAPKAN JADWAL</span>
        <h3>{{ permohonanDipilih.nomor_perkara }} · {{ permohonanDipilih.nama_perkara }}</h3>
        <p>Pengguna: {{ permohonanDipilih.nama_lengkap }}</p>
        <label>
          Tanggal Sidang
          <input v-model="form.tanggal_sidang" type="date" :min="tanggalHariIni()" required />
        </label>
        <label>
          Waktu Sidang
          <div class="time-picker">
            <select v-model="jamSidang" aria-label="Jam sidang" required>
              <option value="" disabled>Jam</option>
              <option v-for="jam in daftarJam" :key="jam" :value="jam">{{ jam }}</option>
            </select>
            <span>:</span>
            <select v-model="menitSidang" aria-label="Menit sidang" required>
              <option value="" disabled>Menit</option>
              <option v-for="menit in daftarMenit" :key="menit" :value="menit">{{ menit }}</option>
            </select>
            <select v-model="zonaSidang" aria-label="Zona waktu sidang" required>
              <option value="WIB">WIB</option>
              <option value="WITA">WITA</option>
              <option value="WIT">WIT</option>
            </select>
          </div>
        </label>
        <label>
          Lokasi
          <input v-model.trim="form.lokasi" type="text" maxlength="150" placeholder="Ruang atau lokasi sidang" />
        </label>
        <label>
          Catatan Jadwal (opsional)
          <textarea v-model.trim="form.keterangan_jadwal" rows="3" maxlength="2000"></textarea>
        </label>
        <div class="form-actions">
          <button type="button" class="cancel-button" :disabled="sedangMenyimpan" @click="tutupForm">Batal</button>
          <button type="submit" class="save-button" :disabled="sedangMenyimpan">
            {{ sedangMenyimpan ? 'Menyimpan...' : 'Simpan Jadwal' }}
          </button>
        </div>
      </form>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { apiRequest } from '../../services/api'

const permohonan = ref([])
const permohonanDipilih = ref(null)
const sedangMemuat = ref(false)
const sedangMenyimpan = ref(false)
const pesanError = ref('')
const pesanSukses = ref('')
const jamSidang = ref('')
const menitSidang = ref('')
const zonaSidang = ref('WIB')
const daftarJam = Array.from({ length: 24 }, (_, index) =>
  String(index).padStart(2, '0')
)
const daftarMenit = Array.from({ length: 60 }, (_, index) =>
  String(index).padStart(2, '0')
)
const form = ref({
  tanggal_sidang: '',
  waktu_sidang: '',
  zona_waktu: 'WIB',
  lokasi: '',
  keterangan_jadwal: ''
})

async function muatPermohonan() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('daftar-sidang.php')
    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Permohonan daftar sidang gagal dimuat.')
    }
    permohonan.value = Array.isArray(hasil.data) ? hasil.data : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat permohonan daftar sidang.'
  } finally {
    sedangMemuat.value = false
  }
}

function bukaForm(item) {
  permohonanDipilih.value = item
  const waktu = item.waktu_sidang ? String(item.waktu_sidang).slice(0, 5) : ''
  const [jam = '', menit = ''] = waktu.split(':')
  jamSidang.value = jam
  menitSidang.value = menit
  zonaSidang.value = item.zona_waktu || 'WIB'
  Object.assign(form.value, {
    tanggal_sidang: item.tanggal_sidang || '',
    waktu_sidang: waktu,
    lokasi: item.lokasi || '',
    keterangan_jadwal: item.keterangan_jadwal || ''
  })
  pesanError.value = ''
  pesanSukses.value = ''
}

function tutupForm() {
  if (sedangMenyimpan.value) return
  permohonanDipilih.value = null
}

async function simpanJadwal() {
  if (!permohonanDipilih.value || sedangMenyimpan.value) return
  if (!jamSidang.value || !menitSidang.value) {
    pesanError.value = 'Pilih jam dan menit sidang.'
    return
  }
  form.value.waktu_sidang = `${jamSidang.value}:${menitSidang.value}`
  form.value.zona_waktu = zonaSidang.value

  sedangMenyimpan.value = true
  pesanError.value = ''
  pesanSukses.value = ''

  try {
    const hasil = await apiRequest(
      `daftar-sidang.php?id=${permohonanDipilih.value.id_permohonan}`,
      {
        method: 'PUT',
        body: JSON.stringify(form.value)
      }
    )

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Jadwal sidang gagal disimpan.')
    }

    pesanSukses.value = hasil.pesan
    permohonanDipilih.value = null
    await muatPermohonan()
  } catch (error) {
    pesanError.value = error.message || 'Gagal menyimpan jadwal sidang.'
  } finally {
    sedangMenyimpan.value = false
  }
}

function labelStatus(status) {
  return status === 'terkonfirmasi' ? 'Terkonfirmasi' : 'Menunggu Jadwal'
}

function formatTanggal(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(`${String(tanggal).slice(0, 10)}T00:00:00`)
  if (Number.isNaN(date.getTime())) return tanggal
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}

function tanggalHariIni() {
  const sekarang = new Date()
  const offset = sekarang.getTimezoneOffset() * 60000
  return new Date(sekarang.getTime() - offset).toISOString().slice(0, 10)
}

onMounted(muatPermohonan)
</script>

<style scoped>
.hearing-admin {
  color: #f4f0e7;
}

.page-heading,
.panel-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

.page-heading {
  margin-bottom: 22px;
}

.eyebrow {
  color: #c99a3c;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
}

.page-heading h2 {
  margin: 8px 0;
  color: #fff;
  font-size: 25px;
}

.page-heading p,
.panel-heading p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
}

.refresh-button,
.action-button {
  padding: 9px 13px;
  border: 1px solid rgba(201, 154, 60, .6);
  border-radius: 7px;
  background: rgba(201, 154, 60, .12);
  color: #f1d58a;
  font-weight: 700;
  cursor: pointer;
}

.request-panel {
  overflow: hidden;
  border: 1px solid rgba(201, 154, 60, .25);
  border-radius: 12px;
  background: #14243a;
}

.panel-heading {
  padding: 20px;
  border-bottom: 1px solid rgba(255, 255, 255, .08);
}

.panel-heading h3 {
  margin: 0 0 7px;
  color: #f1d58a;
}

.total-pill,
.status-pill {
  padding: 7px 11px;
  border-radius: 20px;
  background: rgba(201, 154, 60, .15);
  color: #e5c36b;
  font-size: 11px;
  white-space: nowrap;
}

.status-pill.terkonfirmasi {
  background: rgba(70, 175, 120, .16);
  color: #83d6a6;
}

.table-wrap {
  overflow-x: auto;
}

table {
  width: 100%;
  min-width: 850px;
  border-collapse: collapse;
}

th,
td {
  padding: 14px;
  border-bottom: 1px solid rgba(255, 255, 255, .07);
  color: #e0e5ed;
  font-size: 12px;
  text-align: left;
  vertical-align: top;
}

th {
  color: #e5c36b;
  font-weight: 600;
}

td strong,
td small {
  display: block;
}

td small {
  margin-top: 5px;
  color: #aeb7c5;
}

.empty-cell {
  padding: 35px;
  color: #aeb7c5;
  text-align: center;
}

.modal-overlay {
  position: fixed;
  z-index: 1000;
  inset: 0;
  display: grid;
  place-items: center;
  padding: 20px;
  background: rgba(3, 8, 18, .78);
}

.schedule-form {
  position: relative;
  display: grid;
  gap: 15px;
  width: min(520px, 100%);
  max-height: 90vh;
  overflow-y: auto;
  padding: 26px;
  border: 1px solid rgba(201, 154, 60, .45);
  border-radius: 12px;
  background: #14243a;
}

.schedule-form h3 {
  margin: 0;
  color: #f1d58a;
}

.schedule-form p {
  margin: 0;
  color: #aeb7c5;
}

.schedule-form label {
  display: grid;
  gap: 7px;
  color: #dce3ed;
  font-size: 13px;
}

.schedule-form input,
.schedule-form textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid rgba(201, 154, 60, .35);
  border-radius: 7px;
  background: #0b1729;
  color: #f4f0e7;
  font: inherit;
}

.schedule-form textarea {
  resize: vertical;
}

.time-picker {
  display: grid;
  grid-template-columns: minmax(70px, 1fr) auto minmax(70px, 1fr) minmax(82px, 0.9fr);
  align-items: center;
  gap: 8px;
}

.time-picker span {
  color: #f1d58a;
  font-weight: 700;
}

.time-picker select {
  width: 100%;
  min-width: 0;
}

.close-button {
  position: absolute;
  top: 12px;
  right: 14px;
  border: 0;
  background: transparent;
  color: #c4cbd6;
  font-size: 24px;
  cursor: pointer;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.cancel-button,
.save-button {
  padding: 10px 14px;
  border: 1px solid rgba(201, 154, 60, .5);
  border-radius: 7px;
  cursor: pointer;
}

.cancel-button {
  background: transparent;
  color: #dce3ed;
}

.save-button {
  background: #e5c36b;
  color: #101c30;
  font-weight: 700;
}

.cancel-button:disabled,
.save-button:disabled,
.refresh-button:disabled {
  cursor: wait;
  opacity: .6;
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
  .panel-heading {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>
