<template>
  <div class="schedule-page">
    <div class="page-heading">
      <div>
        <span class="eyebrow">PENGELOLAAN PERSIDANGAN</span>
        <h2>Jadwal Sidang</h2>
        <p>Tinjau jadwal dari menu Daftar Sidang dan koreksi jika diperlukan.</p>
      </div>

      <div class="heading-actions">
        <button
          type="button"
          class="secondary-button"
          :disabled="sedangMemuat"
          @click="muatData"
        >
          {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
        </button>
      </div>
    </div>

    <p v-if="pesanError" class="message error-message" role="alert">
      {{ pesanError }}
    </p>
    <p v-if="pesanSukses" class="message success-message" role="status">
      {{ pesanSukses }}
    </p>

    <div class="summary-grid">
      <article class="summary-card">
        <span class="summary-icon">▦</span>
        <div><p>Total Jadwal</p><strong>{{ statistik.total }}</strong></div>
      </article>
      <article class="summary-card">
        <span class="summary-icon">◷</span>
        <div><p>Hari Ini</p><strong>{{ statistik.hariIni }}</strong></div>
      </article>
      <article class="summary-card">
        <span class="summary-icon">↗</span>
        <div><p>Akan Datang</p><strong>{{ statistik.mendatang }}</strong></div>
      </article>
    </div>

    <section v-if="formTerbuka" class="form-card">
      <div class="form-heading">
        <div>
          <span class="eyebrow">{{ idEdit ? 'UBAH JADWAL' : 'JADWAL LANJUTAN' }}</span>
          <h3>{{ idEdit ? 'Edit Jadwal Sidang' : 'Tambah Jadwal Sidang Lanjutan' }}</h3>
        </div>
        <button
          type="button"
          class="icon-button"
          aria-label="Tutup formulir"
          :disabled="sedangMenyimpan"
          @click="tutupForm"
        >
          ×
        </button>
      </div>

      <form @submit.prevent="simpanJadwal">
        <div class="form-grid">
          <label class="form-field">
            <span>Perkara</span>
            <select v-model="form.id_perkara" required>
              <option value="" disabled>Pilih perkara</option>
              <option
                v-for="perkara in daftarPerkara"
                :key="perkara.id_perkara"
                :value="String(perkara.id_perkara)"
              >
                {{ perkara.nomor_perkara }} — {{ perkara.nama_perkara }}
              </option>
            </select>
          </label>

          <label class="form-field">
            <span>Tanggal Sidang</span>
            <input v-model="form.tanggal_sidang" type="date" required />
          </label>

          <label class="form-field">
            <span>Waktu Sidang</span>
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

          <label class="form-field">
            <span>Lokasi</span>
            <input
              v-model.trim="form.lokasi"
              type="text"
              maxlength="150"
              placeholder="Contoh: Ruang Sidang Utama"
            />
          </label>

          <label class="form-field full-width">
            <span>Keterangan</span>
            <textarea
              v-model.trim="form.keterangan"
              rows="3"
              placeholder="Catatan tambahan untuk jadwal ini"
            ></textarea>
          </label>
        </div>

        <p v-if="pesanForm" class="message error-message" role="alert">
          {{ pesanForm }}
        </p>

        <div class="form-actions">
          <button
            type="button"
            class="secondary-button"
            :disabled="sedangMenyimpan"
            @click="tutupForm"
          >
            Batal
          </button>
          <button
            type="submit"
            class="primary-button"
            :disabled="sedangMenyimpan"
          >
            {{ sedangMenyimpan ? 'Menyimpan...' : 'Simpan Jadwal' }}
          </button>
        </div>
      </form>
    </section>

    <section class="table-card">
      <div class="table-heading">
        <div>
          <h3>Daftar Jadwal</h3>
          <p>Jadwal terhubung dengan perkara dan pengguna terkait.</p>
        </div>
        <div class="filters">
          <label class="search-field">
            <span aria-hidden="true">⌕</span>
            <input
              v-model.trim="kataKunci"
              type="search"
              placeholder="Cari perkara, pengguna, lokasi..."
              aria-label="Cari jadwal sidang"
            />
          </label>
          <select v-model="filterTanggal" aria-label="Filter jadwal">
            <option value="semua">Semua jadwal</option>
            <option value="mendatang">Akan datang</option>
            <option value="lampau">Sudah lewat</option>
          </select>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Tanggal &amp; Waktu</th>
              <th>Nomor Perkara</th>
              <th>Nama Perkara</th>
              <th>Pengguna</th>
              <th>Lokasi</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sedangMemuat">
              <td colspan="7" class="empty-cell">Memuat jadwal sidang...</td>
            </tr>
            <tr v-else-if="jadwalTerfilter.length === 0">
              <td colspan="7" class="empty-cell">
                {{ kataKunci || filterTanggal !== 'semua'
                  ? 'Tidak ada jadwal yang cocok dengan filter.'
                  : 'Belum ada jadwal sidang yang ditetapkan.' }}
              </td>
            </tr>
            <tr v-for="item in jadwalTerfilter" :key="item.id_jadwal">
              <td>
                <strong>{{ formatTanggal(item.tanggal_sidang) }}</strong>
                <small>{{ String(item.waktu_sidang || '').slice(0, 5) || '—' }}</small>
              </td>
              <td class="case-number">{{ item.nomor_perkara }}</td>
              <td>{{ item.nama_perkara }}</td>
              <td>{{ item.nama_lengkap }}</td>
              <td>{{ item.lokasi || 'Belum ditentukan' }}</td>
              <td>
                <span class="date-badge" :class="kelasTanggal(item.tanggal_sidang)">
                  {{ labelTanggal(item.tanggal_sidang) }}
                </span>
              </td>
              <td>
                <div class="row-actions">
                  <button type="button" class="text-button" @click="editJadwal(item)">
                    Edit
                  </button>
                  <button type="button" class="text-button" @click="tambahJadwalLanjutan(item)">
                    Lanjutan
                  </button>
                  <button
                    type="button"
                    class="delete-button"
                    :disabled="idSedangDihapus === item.id_jadwal"
                    @click="hapusJadwal(item)"
                  >
                    {{ idSedangDihapus === item.id_jadwal ? 'Menghapus...' : 'Hapus' }}
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <p class="table-footer">
        Menampilkan {{ jadwalTerfilter.length }} dari {{ daftarJadwal.length }} jadwal
      </p>
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { apiRequest } from '../../services/api'

const daftarJadwal = ref([])
const daftarPerkara = ref([])
const sedangMemuat = ref(false)
const sedangMenyimpan = ref(false)
const idSedangDihapus = ref(null)
const formTerbuka = ref(false)
const idEdit = ref(null)
const kataKunci = ref('')
const filterTanggal = ref('semua')
const pesanError = ref('')
const pesanSukses = ref('')
const pesanForm = ref('')
const jamSidang = ref('')
const menitSidang = ref('')
const zonaSidang = ref('WIB')
const daftarJam = Array.from({ length: 24 }, (_, index) =>
  String(index).padStart(2, '0')
)
const daftarMenit = Array.from({ length: 60 }, (_, index) =>
  String(index).padStart(2, '0')
)

const form = reactive(formAwal())

function formAwal() {
  return {
    id_perkara: '',
    tanggal_sidang: '',
    waktu_sidang: '',
    zona_waktu: 'WIB',
    lokasi: '',
    keterangan: ''
  }
}

function tanggalHariIni() {
  const sekarang = new Date()
  const bulan = String(sekarang.getMonth() + 1).padStart(2, '0')
  const hari = String(sekarang.getDate()).padStart(2, '0')
  return `${sekarang.getFullYear()}-${bulan}-${hari}`
}

const statistik = computed(() => ({
  total: daftarJadwal.value.length,
  hariIni: daftarJadwal.value.filter(
    item => item.tanggal_sidang === tanggalHariIni()
  ).length,
  mendatang: daftarJadwal.value.filter(
    item => item.tanggal_sidang >= tanggalHariIni()
  ).length
}))

const jadwalTerfilter = computed(() => {
  const keyword = kataKunci.value.toLocaleLowerCase('id-ID')
  const hariIni = tanggalHariIni()

  return daftarJadwal.value.filter(item => {
    const cocokKata = [
      item.nomor_perkara,
      item.nama_perkara,
      item.nama_lengkap,
      item.lokasi
    ].some(nilai =>
      String(nilai || '').toLocaleLowerCase('id-ID').includes(keyword)
    )

    const cocokTanggal =
      filterTanggal.value === 'semua' ||
      (filterTanggal.value === 'mendatang' && item.tanggal_sidang >= hariIni) ||
      (filterTanggal.value === 'lampau' && item.tanggal_sidang < hariIni)

    return cocokKata && cocokTanggal
  })
})

async function muatData() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const [hasilJadwal, hasilPerkara] = await Promise.all([
      apiRequest('jadwal-sidang.php'),
      apiRequest('perkara.php')
    ])

    if (hasilJadwal.status !== 'success' || hasilPerkara.status !== 'success') {
      throw new Error(
        hasilJadwal.pesan || hasilPerkara.pesan || 'Data jadwal gagal dimuat.'
      )
    }

    daftarJadwal.value = Array.isArray(hasilJadwal.data) ? hasilJadwal.data : []
    daftarPerkara.value = Array.isArray(hasilPerkara.data) ? hasilPerkara.data : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat data jadwal sidang.'
  } finally {
    sedangMemuat.value = false
  }
}

function tutupForm() {
  if (sedangMenyimpan.value) return
  formTerbuka.value = false
  idEdit.value = null
  pesanForm.value = ''
  Object.assign(form, formAwal())
}

function editJadwal(item) {
  pesanForm.value = ''
  pesanSukses.value = ''
  idEdit.value = item.id_jadwal
  const waktu = String(item.waktu_sidang || '').slice(0, 5)
  const [jam = '', menit = ''] = waktu.split(':')
  jamSidang.value = jam
  menitSidang.value = menit
  zonaSidang.value = item.zona_waktu || 'WIB'
  Object.assign(form, {
    id_perkara: String(item.id_perkara),
    tanggal_sidang: item.tanggal_sidang,
    waktu_sidang: String(item.waktu_sidang || '').slice(0, 5),
    lokasi: item.lokasi || '',
    keterangan: item.keterangan || ''
  })
  formTerbuka.value = true
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function tambahJadwalLanjutan(item) {
  pesanForm.value = ''
  pesanSukses.value = ''
  idEdit.value = null
  jamSidang.value = ''
  menitSidang.value = ''
  zonaSidang.value = 'WIB'
  Object.assign(form, {
    id_perkara: String(item.id_perkara),
    tanggal_sidang: '',
    waktu_sidang: '',
    lokasi: item.lokasi || '',
    keterangan: 'Jadwal lanjutan sidang'
  })
  formTerbuka.value = true
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

async function simpanJadwal() {
  if (sedangMenyimpan.value) return
  if (!jamSidang.value || !menitSidang.value) {
    pesanForm.value = 'Pilih jam dan menit sidang.'
    return
  }
  form.waktu_sidang = `${jamSidang.value}:${menitSidang.value}`
  form.zona_waktu = zonaSidang.value

  pesanForm.value = ''
  pesanError.value = ''
  pesanSukses.value = ''
  sedangMenyimpan.value = true

  try {
    const data = {
      id_perkara: Number(form.id_perkara),
      tanggal_sidang: form.tanggal_sidang,
      waktu_sidang: form.waktu_sidang,
      zona_waktu: form.zona_waktu,
      lokasi: form.lokasi,
      keterangan: form.keterangan
    }
    const hasil = idEdit.value
      ? await apiRequest(`jadwal-sidang.php?id=${idEdit.value}`, {
        method: 'PUT',
        body: JSON.stringify(data)
      })
      : await apiRequest('jadwal-sidang.php', {
        method: 'POST',
        body: JSON.stringify(data)
      })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Jadwal sidang gagal disimpan.')
    }

    pesanSukses.value = hasil.pesan || 'Jadwal sidang berhasil disimpan.'
    formTerbuka.value = false
    idEdit.value = null
    Object.assign(form, formAwal())
    await muatData()
  } catch (error) {
    pesanForm.value = error.message || 'Gagal menyimpan jadwal sidang.'
  } finally {
    sedangMenyimpan.value = false
  }
}

async function hapusJadwal(item) {
  if (!window.confirm(`Hapus jadwal untuk perkara ${item.nomor_perkara}?`)) {
    return
  }

  idSedangDihapus.value = item.id_jadwal
  pesanError.value = ''
  pesanSukses.value = ''

  try {
    const hasil = await apiRequest(`jadwal-sidang.php?id=${item.id_jadwal}`, {
      method: 'DELETE'
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Jadwal sidang gagal dihapus.')
    }

    pesanSukses.value = hasil.pesan || 'Jadwal sidang berhasil dihapus.'
    await muatData()
  } catch (error) {
    pesanError.value = error.message || 'Gagal menghapus jadwal sidang.'
  } finally {
    idSedangDihapus.value = null
  }
}

function formatTanggal(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(`${tanggal}T00:00:00`)

  if (Number.isNaN(date.getTime())) return tanggal

  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}

function labelTanggal(tanggal) {
  if (tanggal === tanggalHariIni()) return 'Hari ini'
  return tanggal > tanggalHariIni() ? 'Akan datang' : 'Selesai'
}

function kelasTanggal(tanggal) {
  if (tanggal === tanggalHariIni()) return 'today'
  return tanggal > tanggalHariIni() ? 'upcoming' : 'past'
}

onMounted(muatData)
</script>

<style scoped>
.schedule-page {
  color: #f4f0e7;
}

.page-heading,
.form-heading,
.table-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 18px;
}

.page-heading {
  margin-bottom: 24px;
}

.eyebrow {
  color: #c99a3c;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.8px;
}

.page-heading h2 {
  margin: 8px 0 6px;
  color: #f1d58a;
  font-size: 25px;
}

.page-heading p,
.table-heading p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
}

.heading-actions,
.form-actions,
.row-actions,
.filters {
  display: flex;
  align-items: center;
  gap: 10px;
}

.primary-button,
.secondary-button,
.delete-button {
  border: 1px solid transparent;
  border-radius: 7px;
  padding: 10px 15px;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
}

.primary-button {
  background: linear-gradient(135deg, #c99a3c, #e5c36b);
  color: #101c30;
}

.secondary-button {
  border-color: #45566f;
  background: #17263c;
  color: #e4c979;
}

.primary-button:disabled,
.secondary-button:disabled,
.delete-button:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 22px;
}

.summary-card,
.form-card,
.table-card {
  border: 1px solid rgba(201, 154, 60, 0.24);
  border-radius: 11px;
  background: linear-gradient(135deg, #17263c, #101c30);
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 18px;
}

.summary-icon {
  display: grid;
  place-items: center;
  width: 42px;
  height: 42px;
  border-radius: 9px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
  font-size: 20px;
}

.summary-card p {
  margin: 0 0 5px;
  color: #aeb7c5;
  font-size: 12px;
}

.summary-card strong {
  color: #f1d58a;
  font-size: 23px;
}

.form-card,
.table-card {
  padding: 22px;
  margin-bottom: 22px;
}

.form-heading {
  margin-bottom: 20px;
}

.form-heading h3,
.table-heading h3 {
  margin: 6px 0 0;
  color: #f1d58a;
  font-size: 18px;
}

.icon-button {
  width: 36px;
  height: 36px;
  border: 1px solid #45566f;
  border-radius: 8px;
  background: transparent;
  color: #e4c979;
  font-size: 23px;
  cursor: pointer;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.form-field {
  display: flex;
  flex-direction: column;
  gap: 7px;
  color: #e4c979;
  font-size: 13px;
  font-weight: 600;
}

.full-width {
  grid-column: 1 / -1;
}

.form-field input,
.form-field select,
.form-field textarea,
.filters select,
.search-field {
  box-sizing: border-box;
  min-width: 0;
  border: 1px solid #394a62;
  border-radius: 7px;
  background: #0d192b;
  color: #f4f0e7;
  font: inherit;
}

.form-field input,
.form-field select,
.form-field textarea,
.filters select {
  padding: 11px 12px;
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

.form-field textarea {
  resize: vertical;
}

.form-field input:focus,
.form-field select:focus,
.form-field textarea:focus,
.filters select:focus,
.search-field:focus-within {
  outline: 2px solid rgba(229, 195, 107, 0.35);
  border-color: #c99a3c;
}

.form-field option {
  background: #0d192b;
}

.form-actions {
  justify-content: flex-end;
  margin-top: 18px;
}

.table-heading {
  margin-bottom: 18px;
}

.filters {
  flex-wrap: wrap;
}

.search-field {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 0 10px;
}

.search-field span {
  color: #e5c36b;
  font-size: 20px;
}

.search-field input {
  width: 220px;
  padding: 10px 0;
  border: 0;
  outline: 0;
  background: transparent;
  color: inherit;
  font: inherit;
}

.search-field input::placeholder {
  color: #8995a7;
}

.table-wrap {
  overflow-x: auto;
}

table {
  width: 100%;
  min-width: 940px;
  border-collapse: collapse;
}

thead {
  background: #20334e;
}

th,
td {
  padding: 13px 12px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  text-align: left;
  font-size: 12px;
}

th {
  color: #e5c36b;
  white-space: nowrap;
}

td {
  color: #e3e7ed;
}

td small {
  display: block;
  margin-top: 4px;
  color: #9eabbd;
}

.case-number {
  color: #f1d58a;
  font-weight: 700;
}

.date-badge {
  display: inline-block;
  padding: 5px 9px;
  border-radius: 99px;
  font-size: 11px;
  font-weight: 700;
}

.date-badge.upcoming {
  background: rgba(57, 159, 111, 0.16);
  color: #8fe0b0;
}

.date-badge.today {
  background: rgba(201, 154, 60, 0.18);
  color: #f1d58a;
}

.date-badge.past {
  background: rgba(154, 166, 183, 0.14);
  color: #bac4d2;
}

.row-actions {
  gap: 12px;
}

.text-button,
.delete-button {
  padding: 5px 0;
  border: 0;
  background: transparent;
  font-weight: 700;
  cursor: pointer;
}

.text-button {
  color: #e5c36b;
}

.delete-button {
  color: #ff9a9a;
}

.empty-cell {
  padding: 36px 15px;
  color: #aeb7c5;
  text-align: center;
}

.table-footer {
  margin: 14px 0 0;
  color: #9eabbd;
  font-size: 12px;
}

.message {
  padding: 12px 15px;
  border-radius: 7px;
  font-size: 13px;
}

.error-message {
  border: 1px solid rgba(255, 100, 100, 0.35);
  background: rgba(180, 55, 55, 0.15);
  color: #ffb7b7;
}

.success-message {
  border: 1px solid rgba(100, 210, 145, 0.35);
  background: rgba(40, 130, 80, 0.15);
  color: #9be0b0;
}

@media (max-width: 850px) {
  .page-heading,
  .table-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .summary-grid {
    grid-template-columns: 1fr;
  }

  .filters,
  .search-field {
    width: 100%;
  }

  .search-field input {
    width: 100%;
  }
}

@media (max-width: 600px) {
  .form-grid {
    grid-template-columns: 1fr;
  }

  .full-width {
    grid-column: auto;
  }

  .heading-actions {
    width: 100%;
    flex-wrap: wrap;
  }
}
</style>
