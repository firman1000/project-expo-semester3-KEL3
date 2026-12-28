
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
                  <option value="menunggu">Menunggu</option>
                  <option value="dipanggil">Dipanggil</option>
                  <option value="selesai">Selesai</option>
                  <option value="batal">Batal</option>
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

// PENCARIAN
const kataKunci = ref('')

// PESAN ERROR
const pesanError = ref('')

// STATISTIK
const statistik = computed(() => {
  return {
    total: daftarAntrean.value.length,

    menunggu: daftarAntrean.value.filter(
      item => item.status_antrean === 'menunggu'
    ).length,

    dipanggil: daftarAntrean.value.filter(
      item => item.status_antrean === 'dipanggil'
    ).length,

    selesai: daftarAntrean.value.filter(
      item => item.status_antrean === 'selesai'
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
    menunggu: 'Menunggu',
    dipanggil: 'Dipanggil',
    selesai: 'Selesai',
    batal: 'Batal'
  }

  return daftarLabel[status] || status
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

.status-menunggu {
  background: rgba(230, 173, 61, 0.15);
  color: #e5c36b;
}

.status-dipanggil {
  background: rgba(68, 145, 220, 0.15);
  color: #78baff;
}

.status-selesai {
  background: rgba(60, 170, 110, 0.15);
  color: #75dba0;
}

.status-batal {
  background: rgba(220, 75, 75, 0.15);
  color: #ff8e8e;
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

  .antrean-card {
    padding: 15px;
  }
}
</style>
