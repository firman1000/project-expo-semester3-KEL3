<template>
  <div class="perkara-container">

    <!-- HEADING -->
    <div class="perkara-heading">
      <div>
        <h2>Daftar Data Perkara</h2>
        <p>Informasi perkara yang terdaftar dalam sistem PANTAU-HUKUM.</p>
      </div>

      <div class="heading-actions">
        <button type="button" class="add-button" @click="bukaForm">
          + Tambah Perkara
        </button>

        <button
          type="button"
          class="refresh-button"
          @click="muatPerkara"
          :disabled="sedangMemuat"
        >
          {{ sedangMemuat ? 'Memuat...' : '↻ Refresh' }}
        </button>
      </div>
    </div>

    <!-- FORM TAMBAH PERKARA -->
    <div v-if="formTambahTerbuka" class="form-card">
      <div class="form-heading">
        <div>
          <h3>Tambah Data Perkara</h3>
          <p>Masukkan informasi perkara pengguna.</p>
        </div>
        <button type="button" class="close-button" @click="tutupForm">×</button>
      </div>

      <form @submit.prevent="simpanPerkara">
        <div class="form-grid">

          <div class="form-group">
            <label>Pilih Pengguna</label>
            <select v-model="form.id_user" required>
              <option value="">-- Pilih Pengguna --</option>
              <option
                v-for="user in daftarPengguna"
                :key="user.id_user"
                :value="String(user.id_user)"
              >
                {{ user.nama_lengkap }} - {{ user.email }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Nomor Perkara</label>
            <input
              v-model.trim="form.nomor_perkara"
              type="text"
              placeholder="Contoh: 001/PDT/2026"
              required
            />
          </div>

          <div class="form-group">
            <label>Nama Perkara</label>
            <input
              v-model.trim="form.nama_perkara"
              type="text"
              placeholder="Masukkan nama perkara"
              required
            />
          </div>

          <div class="form-group">
            <label>Jenis Perkara</label>
            <input
              v-model.trim="form.jenis_perkara"
              type="text"
              placeholder="Contoh: Perdata atau Pidana"
            />
          </div>

          <div class="form-group">
            <label>Status Perkara</label>
            <select v-model="form.status_perkara" required>
              <option
                v-for="status in daftarStatusPerkara"
                :key="status"
                :value="status"
              >
                {{ status }}
              </option>
            </select>
          </div>

        </div>

        <p v-if="pesanForm" class="form-error">{{ pesanForm }}</p>

        <div class="form-actions">
          <button type="button" class="cancel-button" @click="tutupForm">
            Batal
          </button>
          <button type="submit" class="save-button" :disabled="sedangMenyimpan">
            {{ sedangMenyimpan ? 'Menyimpan...' : 'Simpan Perkara' }}
          </button>
        </div>
      </form>
    </div>

    <!-- FORM EDIT STATUS -->
    <div v-if="formEditTerbuka" class="form-card">
      <div class="form-heading">
        <div>
          <h3>Edit Status Perkara</h3>
          <p>Nomor Perkara: {{ perkaraDipilih?.nomor_perkara }}</p>
        </div>
        <button type="button" class="close-button" @click="tutupEditStatus">×</button>
      </div>

      <form @submit.prevent="simpanEditStatus">
        <div class="form-grid status-edit-grid">
          <div class="form-group">
            <label>Kelompok Tahap</label>
            <select
              v-model="kelompokDipilih"
              required
              @change="saatKelompokDipilih"
            >
              <option value="" disabled>Pilih kelompok tahap</option>
              <option
                v-for="kelompok in kelompokStatusPerkara"
                :key="kelompok.nama"
                :value="kelompok.nama"
                :disabled="!kelompokBisaDipilih(kelompok)"
              >
                {{ kelompok.nama }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Status Perkara</label>
            <select v-model="statusBaru" :disabled="!kelompokDipilih" required>
              <option value="" disabled>Pilih status</option>
              <option
                v-for="status in statusDalamKelompok"
                :key="status"
                :value="status"
                :disabled="!statusBisaDipilih(status)"
              >
                {{ status }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Deskripsi untuk Pengguna</label>
            <textarea
              v-model.trim="deskripsiStatus"
              rows="3"
              maxlength="2000"
              placeholder="Jelaskan perkembangan atau informasi penting (opsional)"
            ></textarea>
          </div>
        </div>

        <p class="timestamp-note">
          Tanggal dan waktu perubahan akan dicatat otomatis saat disimpan.
        </p>
        <p v-if="pesanEdit" class="form-error">{{ pesanEdit }}</p>

        <div class="form-actions">
          <button type="button" class="cancel-button" @click="tutupEditStatus">
            Batal
          </button>
          <button type="submit" class="save-button" :disabled="sedangMengedit">
            {{ sedangMengedit ? 'Menyimpan...' : 'Simpan Perubahan' }}
          </button>
        </div>
      </form>
    </div>

    <!-- STATISTIK -->
    <div class="perkara-stats">
      <div class="perkara-stat-card">
        <span>Total Perkara</span>
        <strong>{{ daftarPerkara.length }}</strong>
      </div>

      <div class="perkara-stat-card">
        <span>Terdaftar</span>
        <strong>{{ jumlahTerdaftar }}</strong>
      </div>

      <div class="perkara-stat-card">
        <span>Panggilan Sidang</span>
        <strong>{{ jumlahPanggilanSidang }}</strong>
      </div>

      <div class="perkara-stat-card">
        <span>Selesai</span>
        <strong>{{ jumlahSelesai }}</strong>
      </div>
    </div>

    <!-- PESAN -->
    <div v-if="pesanSukses" class="perkara-success">
      {{ pesanSukses }}
    </div>

    <div v-if="pesanError" class="perkara-error">
      {{ pesanError }}
    </div>

    <!-- TABEL -->
    <div v-if="sedangMemuat" class="perkara-empty">
      Memuat data perkara...
    </div>

    <div v-else class="perkara-table-wrapper">
      <table class="perkara-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nomor Perkara</th>
            <th>Nama Pengguna</th>
            <th>Nama Perkara</th>
            <th>Jenis Perkara</th>
            <th>Status</th>
            <th>Tanggal Pendaftaran</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="(perkara, index) in daftarPerkara"
            :key="perkara.id_perkara"
          >
            <td>{{ index + 1 }}</td>
            <td>{{ perkara.nomor_perkara }}</td>
            <td>{{ perkara.nama_lengkap || '-' }}</td>
            <td>{{ perkara.nama_perkara }}</td>
            <td>{{ perkara.jenis_perkara || '-' }}</td>

            <td>
              <span
                class="status-badge"
                :class="kelasStatus(perkara.status_perkara)"
              >
                {{ perkara.status_perkara }}
              </span>
            </td>

            <td>{{ formatTanggal(perkara.created_at) }}</td>

            <td>
              <button
                type="button"
                class="edit-button"
                @click="bukaEditStatus(perkara)"
              >
                Edit Status
              </button>
            </td>
          </tr>

          <tr v-if="daftarPerkara.length === 0">
            <td colspan="8" class="empty-table">
              Belum ada data perkara yang terdaftar.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { apiRequest } from '../../services/api'

// DATA
const daftarPerkara = ref([])
const daftarPengguna = ref([])
const daftarPermohonanSidang = ref([])
const daftarJadwalSidang = ref([])
const kelompokStatusPerkara = [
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
    status: [
      'Dalam Proses',
      'Menunggu Pendaftaran Jadwal Sidang',
      'Menunggu Penetapan Jadwal Sidang'
    ]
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
const daftarStatusPerkara = kelompokStatusPerkara.flatMap(
  kelompok => kelompok.status
)

// LOADING
const sedangMemuat = ref(false)
const sedangMenyimpan = ref(false)
const sedangMengedit = ref(false)

// FORM TAMBAH
const formTambahTerbuka = ref(false)
const pesanForm = ref('')

// FORM EDIT
const formEditTerbuka = ref(false)
const perkaraDipilih = ref(null)
const statusBaru = ref('')
const kelompokDipilih = ref('')
const deskripsiStatus = ref('')
const pesanEdit = ref('')
const statusDalamKelompok = computed(() =>
  kelompokStatusPerkara.find(
    kelompok => kelompok.nama === kelompokDipilih.value
  )?.status ?? []
)

// PESAN
const pesanError = ref('')
const pesanSukses = ref('')

// FORM AWAL
function formAwal() {
  return {
    id_user: '',
    nomor_perkara: '',
    nama_perkara: '',
    jenis_perkara: '',
    status_perkara: 'Pengajuan Perkara'
  }
}

const form = ref(formAwal())

// STATISTIK
const jumlahTerdaftar = computed(() =>
  daftarPerkara.value.filter(p =>
    String(p.status_perkara || '').toLowerCase() === 'terdaftar'
  ).length
)

const jumlahPanggilanSidang = computed(() =>
  daftarPerkara.value.filter(p =>
    String(p.status_perkara || '').toLowerCase() === 'panggilan sidang'
  ).length
)

const jumlahSelesai = computed(() =>
  daftarPerkara.value.filter(p =>
    String(p.status_perkara || '').toLowerCase() === 'selesai'
  ).length
)

// MEMUAT PERKARA
async function muatPerkara() {
  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const [hasil, hasilPermohonan, hasilJadwal] = await Promise.all([
      apiRequest('perkara.php'),
      apiRequest('daftar-sidang.php'),
      apiRequest('jadwal-sidang.php')
    ])

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Data perkara gagal dimuat.')
    }

    daftarPerkara.value = Array.isArray(hasil.data) ? hasil.data : []
    daftarPermohonanSidang.value =
      hasilPermohonan.status === 'success' && Array.isArray(hasilPermohonan.data)
        ? hasilPermohonan.data
        : []
    daftarJadwalSidang.value =
      hasilJadwal.status === 'success' && Array.isArray(hasilJadwal.data)
        ? hasilJadwal.data
        : []
  } catch (error) {
    pesanError.value = error.message || 'Terjadi kesalahan.'
  } finally {
    sedangMemuat.value = false
  }
}

// MEMUAT PENGGUNA
async function muatPengguna() {
  try {
    const hasil = await apiRequest('users.php')

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Data pengguna gagal dimuat.')
    }

    daftarPengguna.value = Array.isArray(hasil.data)
      ? hasil.data.filter(user => user.role === 'pengguna')
      : []
  } catch (error) {
    pesanError.value = error.message || 'Data pengguna gagal dimuat.'
  }
}

// BUKA FORM TAMBAH
function bukaForm() {
  pesanError.value = ''
  pesanSukses.value = ''
  pesanForm.value = ''
  formEditTerbuka.value = false
  form.value = formAwal()
  formTambahTerbuka.value = true
}

// TUTUP FORM TAMBAH
function tutupForm() {
  if (sedangMenyimpan.value) return

  formTambahTerbuka.value = false
  form.value = formAwal()
  pesanForm.value = ''
}

// SIMPAN PERKARA
async function simpanPerkara() {
  pesanForm.value = ''
  pesanError.value = ''
  pesanSukses.value = ''

  if (!form.value.id_user) {
    pesanForm.value = 'Silakan pilih pengguna terlebih dahulu.'
    return
  }

  sedangMenyimpan.value = true

  try {
    const hasil = await apiRequest('perkara.php', {
      method: 'POST',
      body: JSON.stringify({
        id_user: Number(form.value.id_user),
        nomor_perkara: form.value.nomor_perkara,
        nama_perkara: form.value.nama_perkara,
        jenis_perkara: form.value.jenis_perkara,
        status_perkara: form.value.status_perkara
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Gagal menyimpan perkara.')
    }

    formTambahTerbuka.value = false
    form.value = formAwal()
    pesanSukses.value = 'Data perkara berhasil ditambahkan.'

    await muatPerkara()
  } catch (error) {
    pesanForm.value = error.message || 'Terjadi kesalahan.'
  } finally {
    sedangMenyimpan.value = false
  }
}

// BUKA EDIT STATUS
function bukaEditStatus(perkara) {
  pesanError.value = ''
  pesanSukses.value = ''
  formTambahTerbuka.value = false
  perkaraDipilih.value = perkara
  statusBaru.value = statusNormal(perkara.status_perkara)
  kelompokDipilih.value = kelompokStatusPerkara.find(
    kelompok => kelompok.status.includes(statusBaru.value)
  )?.nama || ''
  deskripsiStatus.value = ''
  pesanEdit.value = ''
  formEditTerbuka.value = true
}

function statusNormal(status) {
  return status === 'Menunggu Jadwal Sidang'
    ? 'Menunggu Pendaftaran Jadwal Sidang'
    : status
}

const indeksStatusSekarang = computed(() =>
  daftarStatusPerkara.indexOf(statusNormal(perkaraDipilih.value?.status_perkara))
)

function indeksKelompok(namaKelompok) {
  const kelompok = kelompokStatusPerkara.find(item => item.nama === namaKelompok)
  if (!kelompok) return -1

  return daftarStatusPerkara.indexOf(kelompok.status[0])
}

function statusBisaDipilih(status) {
  const indeksStatus = daftarStatusPerkara.indexOf(status)
  const indeksSekarang = indeksStatusSekarang.value

  if (indeksSekarang >= 13 &&
      indeksSekarang <= 15 &&
      indeksStatus === 16) {
    return true
  }

  if (status === 'Sidang Dilanjutkan') {
    if (statusNormal(perkaraDipilih.value?.status_perkara) !== 'Sidang Ditunda') {
      return false
    }

    if (
      perkaraDipilih.value?.boleh_sidang_dilanjutkan !== 1 &&
      perkaraDipilih.value?.boleh_sidang_dilanjutkan !== '1' &&
      perkaraDipilih.value?.boleh_sidang_dilanjutkan !== true
    ) {
      return false
    }
  }

  if (indeksStatus >= 10 && indeksStatus <= 15 &&
      indeksSekarang >= 10 && indeksSekarang <= 15) {
    return true
  }

  if (indeksSekarang >= 0 && indeksStatus >= 0 &&
      indeksStatus !== indeksSekarang &&
      indeksStatus !== indeksSekarang + 1) {
    return false
  }

  if ([
    'Jadwal Sidang Ditetapkan',
    'Panggilan Sidang',
    'Menunggu Hari Sidang'
  ].includes(status)) {
    const sudahAdaJadwal = daftarJadwalSidang.value.some(
      jadwal =>
        String(jadwal.id_perkara) ===
        String(perkaraDipilih.value?.id_perkara)
    )
    if (!sudahAdaJadwal) return false
  }

  if (statusNormal(perkaraDipilih.value?.status_perkara) ===
      'Menunggu Pendaftaran Jadwal Sidang' &&
      status !== 'Menunggu Pendaftaran Jadwal Sidang') {
    const sudahDidaftarkan = daftarPermohonanSidang.value.some(
      permohonan =>
        String(permohonan.id_perkara) ===
        String(perkaraDipilih.value?.id_perkara)
    )
    if (!sudahDidaftarkan) return false
  }

  if (statusDariTahapEmpatAtauLima(indeksStatusSekarang.value) &&
      statusDariTahapEmpatAtauLima(indeksStatus)) {
    return true
  }

  return indeksStatus >= 0 && (
    indeksStatusSekarang.value < 0 ||
    indeksStatus >= indeksStatusSekarang.value
  )
}

function statusDariTahapEmpatAtauLima(indeksStatus) {
  return indeksStatus >= 10 && indeksStatus <= 15
}

function kelompokBisaDipilih(kelompok) {
  if (statusDariTahapEmpatAtauLima(indeksStatusSekarang.value) &&
      kelompok.status.some(status =>
        statusDariTahapEmpatAtauLima(daftarStatusPerkara.indexOf(status))
      )) {
    return true
  }

  if (indeksStatusSekarang.value >= 13 &&
      indeksStatusSekarang.value <= 15 &&
      kelompok.nama === 'Tahap 6 – Penyelesaian') {
    return true
  }

  const indeksKelompokDipilih = indeksKelompok(kelompok.nama)
  return indeksKelompokDipilih >= indeksStatusSekarang.value &&
    indeksKelompokDipilih <= indeksStatusSekarang.value + 1
}

function saatKelompokDipilih() {
  if (kelompokDipilih.value === 'Tahap 6 – Penyelesaian' &&
      indeksStatusSekarang.value >= 13 &&
      indeksStatusSekarang.value <= 15) {
    statusBaru.value = 'Menunggu Putusan'
    return
  }

  const statusYangDiizinkan = statusDalamKelompok.value.find(statusBisaDipilih)
  if (!statusYangDiizinkan || !statusDalamKelompok.value.includes(statusBaru.value)) {
    statusBaru.value = statusYangDiizinkan || ''
  }
}

// TUTUP EDIT STATUS
function tutupEditStatus() {
  if (sedangMengedit.value) return

  formEditTerbuka.value = false
  perkaraDipilih.value = null
  statusBaru.value = ''
  kelompokDipilih.value = ''
  deskripsiStatus.value = ''
  pesanEdit.value = ''
}

// SIMPAN EDIT STATUS
async function simpanEditStatus() {
  pesanEdit.value = ''
  pesanError.value = ''
  pesanSukses.value = ''

  if (!perkaraDipilih.value) {
    pesanEdit.value = 'Data perkara tidak ditemukan.'
    return
  }

  if (!statusDalamKelompok.value.includes(statusBaru.value)) {
    pesanEdit.value = 'Pilih kelompok dan status perkara yang sesuai.'
    return
  }

  if (!statusBisaDipilih(statusBaru.value)) {
    pesanEdit.value = 'Status hanya dapat diperbarui ke tahap yang lebih maju.'
    return
  }

  sedangMengedit.value = true

  try {
    const hasil = await apiRequest('perkara.php', {
      method: 'PUT',
      body: JSON.stringify({
        id_perkara: Number(perkaraDipilih.value.id_perkara),
        status_perkara: statusBaru.value,
        keterangan: deskripsiStatus.value
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Status perkara gagal diperbarui.')
    }

    formEditTerbuka.value = false
    perkaraDipilih.value = null
    statusBaru.value = ''
    kelompokDipilih.value = ''
    deskripsiStatus.value = ''
    pesanSukses.value = 'Status perkara berhasil diperbarui.'

    await muatPerkara()
  } catch (error) {
    pesanEdit.value = error.message || 'Terjadi kesalahan.'
  } finally {
    sedangMengedit.value = false
  }
}

// FORMAT TANGGAL
function formatTanggal(tanggal) {
  if (!tanggal) return '-'

  const bagian = String(tanggal).split(' ')[0].split('-')

  if (bagian.length !== 3) return tanggal

  return `${bagian[2]}-${bagian[1]}-${bagian[0]}`
}

// KELAS STATUS
function kelasStatus(status) {
  const nilai = String(status || '').toLowerCase()

  if (nilai === 'selesai') return 'status-selesai'
  if (nilai === 'terdaftar') return 'status-terdaftar'
  if (nilai === 'panggilan sidang') return 'status-panggilan'

  return 'status-lain'
}

onMounted(() => {
  muatPerkara()
  muatPengguna()
})
</script>

<style scoped>
.perkara-container {
  padding: 10px 0 25px;
  color: #f4f1e9;
}

.perkara-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  margin-bottom: 24px;
}

.perkara-heading h2 {
  color: #e5c36b;
  margin: 0 0 7px;
  font-size: 22px;
}

.perkara-heading p,
.form-heading p {
  color: #b9c1cf;
  margin: 0;
  font-size: 13px;
}

.heading-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.add-button,
.refresh-button,
.save-button {
  background: linear-gradient(135deg, #c99a3c, #93651f);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 11px 17px;
  font-weight: 600;
  cursor: pointer;
}

.refresh-button:disabled,
.save-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-card {
  background: #17263c;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 12px;
  padding: 23px;
  margin-bottom: 25px;
}

.form-heading {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 22px;
}

.form-heading h3 {
  color: #e5c36b;
  margin: 0 0 7px;
  font-size: 19px;
}

.close-button {
  background: transparent;
  color: #e5c36b;
  border: none;
  font-size: 27px;
  cursor: pointer;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 18px;
}

.status-edit-grid {
  grid-template-columns: repeat(3, minmax(0, 1fr));
  align-items: start;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  color: #e5c36b;
  font-size: 13px;
  font-weight: 600;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  box-sizing: border-box;
  background: #101d30;
  color: #f4f1e9;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 7px;
  padding: 12px;
  outline: none;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  border-color: #e5c36b;
}

.form-group input::placeholder {
  color: #8995a7;
}

.form-group select option {
  background: #17263c;
  color: white;
}

.form-group textarea {
  min-height: 92px;
  resize: vertical;
  font: inherit;
}

.form-group textarea::placeholder {
  color: #8995a7;
}

.timestamp-note {
  margin-top: 14px;
  color: #b9c1cf;
  font-size: 12px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 23px;
}

.cancel-button {
  background: #34445a;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 11px 18px;
  cursor: pointer;
}

.cancel-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-error {
  color: #ffb7b7;
  font-size: 13px;
  margin-top: 15px;
}

.perkara-success {
  background: rgba(60, 160, 100, 0.15);
  color: #a8e6bd;
  border: 1px solid rgba(60, 160, 100, 0.3);
  border-radius: 8px;
  padding: 13px 16px;
  margin-bottom: 18px;
}

.perkara-stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 25px;
}

.perkara-stat-card {
  background: #17263c;
  border: 1px solid rgba(201, 154, 60, 0.3);
  border-radius: 12px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.perkara-stat-card span {
  color: #c4cbd6;
  font-size: 13px;
}

.perkara-stat-card strong {
  color: #e5c36b;
  font-size: 27px;
}

.perkara-table-wrapper {
  width: 100%;
  overflow-x: auto;
  background: #17263c;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
}

.perkara-table {
  width: 100%;
  min-width: 1050px;
  border-collapse: collapse;
}

.perkara-table th,
.perkara-table td {
  padding: 15px 13px;
  text-align: left;
  border-bottom: 1px solid rgba(255, 255, 255, 0.09);
  font-size: 13px;
}

.perkara-table th {
  color: #e5c36b;
  background: #20334e;
}

.perkara-table td {
  color: #e3e7ed;
}

.status-badge {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.status-terdaftar {
  color: #f5d98b;
  background: rgba(201, 154, 60, 0.17);
}

.status-selesai {
  color: #a8e6bd;
  background: rgba(60, 160, 100, 0.17);
}

.status-panggilan {
  color: #ffd7a0;
  background: rgba(220, 130, 45, 0.2);
}

.status-lain {
  color: #d6e3f5;
  background: rgba(120, 150, 190, 0.18);
}

.edit-button {
  background: linear-gradient(135deg, #c99a3c, #93651f);
  color: white;
  border: none;
  border-radius: 7px;
  padding: 8px 12px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

.edit-button:hover,
.add-button:hover,
.refresh-button:hover,
.save-button:hover {
  opacity: 0.85;
}

.perkara-empty,
.empty-table {
  text-align: center;
  color: #bdc6d4;
  padding: 35px 15px !important;
}

.perkara-error {
  background: rgba(180, 55, 55, 0.15);
  color: #ffb7b7;
  border: 1px solid rgba(255, 100, 100, 0.3);
  border-radius: 8px;
  padding: 13px 16px;
  margin-bottom: 18px;
}

@media (max-width: 900px) {
  .perkara-stats {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 700px) {
  .perkara-stats,
  .form-grid {
    grid-template-columns: 1fr;
  }

  .perkara-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .heading-actions {
    width: 100%;
  }
}
</style>
