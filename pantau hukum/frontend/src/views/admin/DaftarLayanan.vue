<template>
  <div class="antrean-container">

    <!-- HEADING -->
    <div class="antrean-heading">
      <div>
        <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
        <h2>Daftar Layanan</h2>
        <p>Kelola pendaftaran layanan dan status antrean pengguna.</p>
      </div>

      <button
        type="button"
        class="refresh-button"
        @click="muatAntrean"
        :disabled="sedangMemuat"
      >
        {{ sedangMemuat ? '⟳ Memuat...' : '↻ Refresh' }}
      </button>
    </div>

    <!-- PESAN ERROR -->
    <div v-if="pesanError" class="error-message">
      {{ pesanError }}
    </div>

    <!-- STATISTIK -->
    <div class="statistik-grid">
      <div class="statistik-card">
        <div class="statistik-icon">▤</div>
        <div>
          <p>Total Antrean</p>
          <h3>{{ statistik.total }}</h3>
        </div>
      </div>

      <div class="statistik-card">
        <div class="statistik-icon">◷</div>
        <div>
          <p>Menunggu</p>
          <h3>{{ statistik.menunggu }}</h3>
        </div>
      </div>

      <div class="statistik-card">
        <div class="statistik-icon">♧</div>
        <div>
          <p>Dipanggil</p>
          <h3>{{ statistik.dipanggil }}</h3>
        </div>
      </div>

      <div class="statistik-card">
        <div class="statistik-icon">✓</div>
        <div>
          <p>Selesai</p>
          <h3>{{ statistik.selesai }}</h3>
        </div>
      </div>
    </div>

    <section class="status-guide" aria-label="Pilihan status layanan">
      <div class="status-guide-heading">
        <h3>1. Pilihan Status Layanan</h3>
        <p>Keterangan alur status yang digunakan admin dan pengguna.</p>
      </div>
      <div class="status-guide-table">
        <div class="status-guide-row status-guide-header">
          <strong>Status</strong>
          <strong>Keterangan</strong>
        </div>
        <div
          v-for="status in daftarStatus"
          :key="status.value"
          class="status-guide-row"
        >
          <span class="status-badge" :class="`status-${status.value}`">
            {{ status.label }}
          </span>
          <span>{{ status.keterangan }}</span>
        </div>
      </div>
    </section>

    <!-- TABEL ANTREAN -->
    <div class="antrean-card">

      <div class="table-heading">
        <div>
          <h3>Pendaftaran Layanan Pengguna</h3>
          <p>Informasi antrean yang terdaftar dalam sistem.</p>
        </div>

        <div class="search-box">
          <span>⌕</span>
          <input
            type="text"
            v-model="kataKunci"
            placeholder="Cari nama atau nomor antrean..."
          />
        </div>
      </div>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>No.</th>
              <th>ID Antrean</th>
              <th>Nomor Antrean</th>
              <th>ID Pengguna</th>
              <th>Nama Pengguna</th>
              <th>Nama Layanan</th>
              <th>Tanggal Antrean</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="sedangMemuat">
              <td colspan="9" class="empty-message">
                Memuat data antrean...
              </td>
            </tr>

            <tr
              v-else-if="antreanTerfilter.length === 0"
            >
              <td colspan="9" class="empty-message">
                {{ kataKunci
                  ? 'Data antrean tidak ditemukan.'
                  : 'Belum ada data antrean.' }}
              </td>
            </tr>

            <tr
              v-for="(item, index) in antreanTerfilter"
              :key="item.id_antrean"
            >
              <td>{{ index + 1 }}</td>

              <td>{{ item.id_antrean }}</td>

              <td class="nomor-antrean">
                {{ item.nomor_antrean }}
              </td>

              <td>{{ item.id_user }}</td>

              <td class="nama-pengguna">
                {{ item.nama_lengkap }}
              </td>

              <td>{{ item.nama_layanan }}</td>

              <td>{{ formatTanggal(item.tanggal_antrean) }}</td>

              <td>
                <span
                  class="status-badge"
                  :class="`status-${item.status_antrean}`"
                >
                  {{ labelStatus(item.status_antrean) }}
                </span>
              </td>

              <td>
                <select
                  class="status-select"
                  :value="item.status_antrean"
                  :disabled="idSedangDiubah === item.id_antrean"
                  @change="ubahStatus(item, $event.target.value)"
                >
                  <option
                    v-for="status in daftarStatus"
                    :key="status.value"
                    :value="status.value"
                  >
                    {{ status.label }}
                  </option>
                </select>

                <span
                  v-if="idSedangDiubah === item.id_antrean"
                  class="loading-status"
                >
                  Menyimpan...
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="table-footer">
        Menampilkan {{ antreanTerfilter.length }} dari
        {{ daftarAntrean.length }} data antrean
      </div>

    </div>

    <div
      v-if="modalJadwalTerbuka"
      class="schedule-overlay"
      @click.self="tutupModalJadwal"
    >
      <form class="schedule-modal" @submit.prevent="simpanJadwal">
        <h2>Pengaturan Jadwal Layanan</h2>

        <label>
          Tanggal Pelayanan
          <input
            v-model="formJadwal.tanggal"
            type="date"
            :min="tanggalHariIni"
            required
          />
        </label>

        <label>
          Jam Pelayanan
          <div class="schedule-time-picker">
            <select v-model="jamPelayanan" aria-label="Jam pelayanan" required>
              <option value="" disabled>Jam</option>
              <option v-for="jam in daftarJam" :key="jam" :value="jam">
                {{ jam }}
              </option>
            </select>
            <span>:</span>
            <select v-model="menitPelayanan" aria-label="Menit pelayanan" required>
              <option value="" disabled>Menit</option>
              <option v-for="menit in daftarMenit" :key="menit" :value="menit">
                {{ menit }}
              </option>
            </select>
          </div>
        </label>

        <label>
          Ruangan
          <select v-model="formJadwal.ruangan" required>
            <option value="" disabled>Pilih ruangan</option>
            <option v-for="nomor in 10" :key="nomor" :value="`Ruang ${String(nomor).padStart(2, '0')}`">
              Ruang {{ String(nomor).padStart(2, '0') }}
            </option>
          </select>
        </label>

        <label>
          Catatan (opsional)
          <textarea
            v-model="formJadwal.catatan"
            rows="4"
            placeholder="Masukkan informasi tambahan..."
          ></textarea>
        </label>

        <p v-if="pesanJadwalError" class="schedule-error" role="alert">
          {{ pesanJadwalError }}
        </p>

        <div class="schedule-actions">
          <button type="button" class="schedule-cancel" @click="tutupModalJadwal">
            Batal
          </button>
          <button type="submit" class="schedule-submit" :disabled="sedangMenyimpanJadwal">
            {{ sedangMenyimpanJadwal ? 'Menyimpan...' : 'Simpan Jadwal' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { apiRequest } from '../../services/api'

// DATA ANTREAN
const daftarAntrean = ref([])

// STATUS LOADING
const sedangMemuat = ref(false)
const idSedangDiubah = ref(null)

const modalJadwalTerbuka = ref(false)
const sedangMenyimpanJadwal = ref(false)
const pesanJadwalError = ref('')
const itemJadwal = ref(null)
const formJadwal = ref({
  tanggal: '',
  jam: '09:00',
  ruangan: '',
  catatan: ''
})
const jamPelayanan = ref('09')
const menitPelayanan = ref('00')
const daftarJam = Array.from({ length: 24 }, (_, index) =>
  String(index).padStart(2, '0')
)
const daftarMenit = Array.from({ length: 60 }, (_, index) =>
  String(index).padStart(2, '0')
)

const tanggalHariIni = new Date().toISOString().slice(0, 10)

// PENCARIAN
const kataKunci = ref('')

// PESAN ERROR
const pesanError = ref('')

const daftarStatus = [
  {
    value: 'menunggu_konfirmasi',
    label: 'Menunggu Konfirmasi',
    keterangan: 'Pendaftaran sudah masuk dan menunggu tindak lanjut admin.'
  },
  {
    value: 'jadwal_ditetapkan',
    label: 'Jadwal Ditetapkan',
    keterangan: 'Admin sudah memberikan jadwal layanan.'
  },
  {
    value: 'menunggu_pelayanan',
    label: 'Menunggu Pelayanan',
    keterangan: 'Pengguna menunggu waktu pelayanan.'
  },
  {
    value: 'sedang_dilayani',
    label: 'Sedang Dilayani',
    keterangan: 'Pelayanan sedang berlangsung.'
  },
  {
    value: 'selesai_dilayani',
    label: 'Selesai Dilayani',
    keterangan: 'Pelayanan sudah selesai.'
  },
  {
    value: 'dibatalkan',
    label: 'Dibatalkan',
    keterangan: 'Pendaftaran layanan dibatalkan.'
  }
]

// STATISTIK
const statistik = computed(() => {
  return {
    total: daftarAntrean.value.length,

    menunggu: daftarAntrean.value.filter(
      item => ['menunggu', 'menunggu_konfirmasi'].includes(item.status_antrean)
    ).length,

    dipanggil: daftarAntrean.value.filter(
      item => ['dipanggil', 'jadwal_ditetapkan', 'menunggu_pelayanan'].includes(item.status_antrean)
    ).length,

    selesai: daftarAntrean.value.filter(
      item => ['selesai', 'selesai_dilayani'].includes(item.status_antrean)
    ).length
  }
})

// PENCARIAN DATA
const antreanTerfilter = computed(() => {
  const keyword = kataKunci.value.toLowerCase().trim()

  if (!keyword) {
    return daftarAntrean.value
  }

  return daftarAntrean.value.filter(item => {
    return (
      String(item.id_antrean).includes(keyword) ||
      String(item.id_user).includes(keyword) ||
      String(item.nomor_antrean).toLowerCase().includes(keyword) ||
      String(item.nama_lengkap).toLowerCase().includes(keyword) ||
      String(item.nama_layanan).toLowerCase().includes(keyword) ||
      String(item.status_antrean).toLowerCase().includes(keyword)
    )
  })
})

// MEMUAT DATA ANTREAN
async function muatAntrean() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('antrean.php')

    if (hasil.status === 'success') {
      daftarAntrean.value = hasil.data || []
    } else {
      throw new Error(
        hasil.pesan || 'Data antrean gagal dimuat.'
      )
    }

  } catch (error) {
    pesanError.value =
      error.message || 'Gagal menghubungkan ke server.'
  } finally {
    sedangMemuat.value = false
  }
}

// MENGUBAH STATUS ANTREAN
async function ubahStatus(item, statusBaru) {
  const statusLama = item.status_antrean

  if (statusBaru === statusLama) return

  if (statusBaru === 'jadwal_ditetapkan') {
    itemJadwal.value = item
    const waktu = String(item.jam_pelayanan || '09:00').slice(0, 5)
    const [jam = '09', menit = '00'] = waktu.split(':')
    formJadwal.value = {
      tanggal: item.tanggal_pelayanan || item.tanggal_antrean || tanggalHariIni,
      jam: waktu,
      ruangan: item.ruangan || '',
      catatan: item.catatan_pelayanan || ''
    }
    jamPelayanan.value = jam
    menitPelayanan.value = menit
    pesanJadwalError.value = ''
    modalJadwalTerbuka.value = true
    return
  }

  const konfirmasi = window.confirm(
    `Apakah kamu yakin ingin mengubah status antrean ${item.nomor_antrean} menjadi "${labelStatus(statusBaru)}"?`
  )

  if (!konfirmasi) {
    return
  }

  idSedangDiubah.value = item.id_antrean
  pesanError.value = ''

  try {
    const hasil = await apiRequest('antrean.php', {
      method: 'PUT',
      body: JSON.stringify({
        id_antrean: item.id_antrean,
        status_antrean: statusBaru
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Status antrean gagal diperbarui.'
      )
    }

    item.status_antrean = statusBaru

    window.alert('Status antrean berhasil diperbarui.')

  } catch (error) {
    pesanError.value =
      error.message || 'Gagal memperbarui status antrean.'

    await muatAntrean()
  } finally {
    idSedangDiubah.value = null
  }
}

// LABEL STATUS
function labelStatus(status) {
  const daftarLabel = {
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
  }

  return daftarLabel[status] || status
}

function tutupModalJadwal() {
  modalJadwalTerbuka.value = false
  itemJadwal.value = null
  pesanJadwalError.value = ''
  muatAntrean()
}

async function simpanJadwal() {
  if (!itemJadwal.value || sedangMenyimpanJadwal.value) return

  if (!jamPelayanan.value || !menitPelayanan.value) {
    pesanJadwalError.value = 'Jam dan menit pelayanan wajib dipilih.'
    return
  }

  formJadwal.value.jam = `${jamPelayanan.value}:${menitPelayanan.value}`
  sedangMenyimpanJadwal.value = true
  pesanJadwalError.value = ''

  try {
    const hasil = await apiRequest('antrean.php', {
      method: 'PUT',
      body: JSON.stringify({
        id_antrean: itemJadwal.value.id_antrean,
        status_antrean: 'jadwal_ditetapkan',
        tanggal_pelayanan: formJadwal.value.tanggal,
        jam_pelayanan: formJadwal.value.jam,
        ruangan: formJadwal.value.ruangan,
        catatan_pelayanan: formJadwal.value.catatan
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Jadwal layanan gagal disimpan.')
    }

    Object.assign(itemJadwal.value, hasil.data)
    modalJadwalTerbuka.value = false
    itemJadwal.value = null
    await muatAntrean()
  } catch (error) {
    pesanJadwalError.value = error.message || 'Jadwal layanan gagal disimpan.'
  } finally {
    sedangMenyimpanJadwal.value = false
  }
}

// FORMAT TANGGAL
function formatTanggal(tanggal) {
  if (!tanggal) return '-'

  const hasil = new Date(tanggal + 'T00:00:00')

  if (Number.isNaN(hasil.getTime())) {
    return tanggal
  }

  return hasil.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric'
  })
}

// OTOMATIS MEMUAT DATA SAAT HALAMAN DIBUKA
onMounted(() => {
  muatAntrean()
})
</script>

<style scoped>
.antrean-container {
  width: 100%;
  color: #f4f4f4;
}

/* HEADING */
.antrean-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 25px;
}

.breadcrumb {
  color: #c99a3c;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
  margin-bottom: 8px;
}

.antrean-heading h2 {
  font-size: 25px;
  margin: 0 0 7px;
  color: #fff;
}

.antrean-heading p:last-child {
  color: #b8c0cd;
  font-size: 13px;
  margin: 0;
}

/* TOMBOL REFRESH */
.refresh-button {
  padding: 11px 18px;
  border: 1px solid #c99a3c;
  border-radius: 7px;
  background: linear-gradient(135deg, #c99a3c, #93651f);
  color: white;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.3s;
  white-space: nowrap;
}

.refresh-button:hover:not(:disabled) {
  background: linear-gradient(135deg, #e5c36b, #c99a3c);
  color: #101c30;
  transform: translateY(-2px);
}

.refresh-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* ERROR */
.error-message {
  background: rgba(180, 55, 55, 0.15);
  border: 1px solid #b94d4d;
  color: #ffaaaa;
  padding: 12px 15px;
  border-radius: 7px;
  margin-bottom: 18px;
  font-size: 13px;
}

/* STATISTIK */
.statistik-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 25px;
}

.statistik-card {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 20px;
  border: 1px solid rgba(201, 154, 60, 0.2);
  border-radius: 10px;
  background: linear-gradient(135deg, #17263c, #101c30);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
}

.statistik-icon {
  width: 43px;
  height: 43px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border-radius: 9px;
  background: rgba(201, 154, 60, 0.15);
  color: #e5c36b;
  font-size: 22px;
}

.statistik-card p {
  color: #bdc5d2;
  font-size: 12px;
  margin: 0 0 7px;
}

.statistik-card h3 {
  color: #e5c36b;
  font-size: 25px;
  margin: 0;
}

/* KARTU TABEL */
.antrean-card {
  background: #142239;
  border: 1px solid rgba(201, 154, 60, 0.2);
  border-radius: 10px;
  padding: 22px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
}

.table-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  margin-bottom: 20px;
}

.table-heading h3 {
  color: #e5c36b;
  font-size: 17px;
  margin: 0 0 6px;
}

.table-heading p {
  color: #aeb9c9;
  font-size: 12px;
  margin: 0;
}

/* PENCARIAN */
.search-box {
  display: flex;
  align-items: center;
  gap: 9px;
  width: 280px;
  padding: 0 12px;
  border: 1px solid #394a62;
  border-radius: 7px;
  background: #0d192b;
  color: #e5c36b;
}

.search-box span {
  font-size: 20px;
}

.search-box input {
  width: 100%;
  padding: 11px 0;
  border: none;
  outline: none;
  background: transparent;
  color: white;
  font-size: 12px;
}

.search-box input::placeholder {
  color: #8995a7;
}

/* TABEL */
.table-responsive {
  width: 100%;
  overflow-x: auto;
}

table {
  width: 100%;
  min-width: 1050px;
  border-collapse: collapse;
}

thead {
  background: #0d192b;
}

th {
  color: #e5c36b;
  font-size: 11px;
  text-align: left;
  padding: 15px 12px;
  white-space: nowrap;
  border-bottom: 1px solid #34445b;
}

td {
  color: #e1e6ed;
  font-size: 12px;
  padding: 15px 12px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
  white-space: nowrap;
}

tbody tr:hover {
  background: rgba(201, 154, 60, 0.06);
}

.nomor-antrean {
  color: #e5c36b;
  font-weight: 700;
}

.nama-pengguna {
  font-weight: 600;
  color: #fff;
}

.empty-message {
  text-align: center;
  padding: 35px;
  color: #aeb9c9;
}

/* STATUS */
.status-badge {
  display: inline-block;
  padding: 6px 10px;
  border-radius: 20px;
  font-size: 10px;
  font-weight: 700;
}

.status-menunggu,
.status-menunggu_konfirmasi {
  background: rgba(230, 173, 61, 0.15);
  color: #e5c36b;
}

.status-dipanggil,
.status-jadwal_ditetapkan,
.status-menunggu_pelayanan {
  background: rgba(68, 145, 220, 0.15);
  color: #78baff;
}

.status-sedang_dilayani {
  background: rgba(170, 115, 220, 0.15);
  color: #c89af4;
}

.status-selesai,
.status-selesai_dilayani {
  background: rgba(60, 170, 110, 0.15);
  color: #75dba0;
}

.status-batal,
.status-dibatalkan {
  background: rgba(220, 75, 75, 0.15);
  color: #ff8e8e;
}

.status-guide {
  margin-bottom: 25px;
  padding: 20px;
  border: 1px solid rgba(201, 154, 60, 0.2);
  border-radius: 10px;
  background: linear-gradient(135deg, #17263c, #101c30);
}

.status-guide-heading {
  margin-bottom: 14px;
}

.status-guide-heading h3 {
  margin: 0 0 6px;
  color: #f1d58a;
  font-size: 16px;
}

.status-guide-heading p {
  margin: 0;
  color: #aeb9c9;
  font-size: 12px;
}

.status-guide-table {
  overflow: hidden;
  border: 1px solid rgba(201, 154, 60, 0.18);
  border-radius: 8px;
}

.status-guide-row {
  display: grid;
  grid-template-columns: 220px 1fr;
  align-items: center;
  gap: 16px;
  padding: 11px 14px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
  color: #dce3ed;
  font-size: 12px;
}

.status-guide-row:last-child {
  border-bottom: none;
}

.status-guide-header {
  background: #0d192b;
  color: #e5c36b;
  font-size: 12px;
}

/* SELECT STATUS */
.status-select {
  padding: 8px 9px;
  border: 1px solid #9b793a;
  border-radius: 6px;
  outline: none;
  background: #0d192b;
  color: #e5c36b;
  font-size: 11px;
  cursor: pointer;
}

.status-select:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.status-select option {
  background: #142239;
  color: white;
}

.loading-status {
  display: block;
  color: #e5c36b;
  font-size: 10px;
  margin-top: 5px;
}

/* FOOTER TABEL */
.table-footer {
  padding-top: 17px;
  color: #aeb9c9;
  font-size: 11px;
}

.schedule-overlay {
  position: fixed;
  z-index: 1000;
  inset: 0;
  display: grid;
  place-items: center;
  padding: 20px;
  background: rgba(3, 9, 18, 0.82);
  backdrop-filter: blur(4px);
}

.schedule-modal {
  width: min(520px, 100%);
  display: grid;
  gap: 16px;
  padding: 26px;
  border: 1px solid #a8894c;
  border-radius: 12px;
  background: #091426;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
}

.schedule-modal h2 {
  margin: 0 0 4px;
  color: #f1d58a;
  font-size: 21px;
}

.schedule-modal label {
  display: grid;
  gap: 8px;
  color: #f4f0e7;
  font-size: 13px;
  font-weight: 600;
}

.schedule-modal input,
.schedule-modal select,
.schedule-modal textarea {
  width: 100%;
  box-sizing: border-box;
  padding: 12px 14px;
  border: 1px solid #394a62;
  border-radius: 7px;
  outline: none;
  background: #142239;
  color: #fff;
  font: inherit;
}

.schedule-modal textarea {
  resize: vertical;
  min-height: 96px;
}

.schedule-modal input:focus,
.schedule-modal select:focus,
.schedule-modal textarea:focus {
  border-color: #e5c36b;
}

.schedule-modal select option {
  background: #142239;
  color: #fff;
}

.schedule-time-picker {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
  align-items: center;
  gap: 8px;
}

.schedule-time-picker span {
  color: #e5c36b;
  font-size: 18px;
  font-weight: 800;
}

.schedule-error {
  margin: 0;
  color: #ffaaaa;
  font-size: 12px;
}

.schedule-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 4px;
}

.schedule-actions button {
  padding: 11px 16px;
  border-radius: 7px;
  font-weight: 700;
  cursor: pointer;
}

.schedule-cancel {
  border: 1px solid #394a62;
  background: transparent;
  color: #dce3ed;
}

.schedule-submit {
  border: 1px solid #c99a3c;
  background: linear-gradient(135deg, #c99a3c, #93651f);
  color: #091426;
}

.schedule-submit:disabled {
  opacity: 0.6;
  cursor: wait;
}

/* RESPONSIVE */
@media (max-width: 1000px) {
  .statistik-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 650px) {
  .antrean-heading,
  .table-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .statistik-grid {
    grid-template-columns: 1fr;
  }

  .search-box {
    width: 100%;
  }

  .status-guide-row {
    grid-template-columns: 1fr;
  }

  .antrean-card {
    padding: 15px;
  }
}
</style>
