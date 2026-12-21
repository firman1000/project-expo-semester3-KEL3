
<template>
  <div class="pengguna-container">

    <!-- HEADING -->
    <div class="pengguna-heading">
      <div>
        <h2>Data Pengguna</h2>
        <p>Informasi akun pengguna yang terdaftar dalam sistem PANTAU-HUKUM.</p>
      </div>

      <button
        type="button"
        class="refresh-button"
        @click="muatPengguna"
        :disabled="sedangMemuat"
      >
        {{ sedangMemuat ? 'Memuat...' : '↻ Refresh' }}
      </button>
    </div>

    <!-- STATISTIK -->
    <div class="pengguna-stats">
      <div class="stat-card">
        <span>Total Pengguna</span>
        <strong>{{ daftarPengguna.length }}</strong>
      </div>

      <div class="stat-card">
        <span>Pengguna Aktif</span>
        <strong>{{ jumlahPengguna }}</strong>
      </div>
    </div>

    <!-- PENCARIAN -->
    <div class="search-card">
      <label for="cariPengguna">Cari Pengguna</label>
      <input
        id="cariPengguna"
        v-model="kataKunci"
        type="text"
        placeholder="Cari nama, email, atau nomor telepon..."
      />
    </div>

    <!-- PESAN -->
    <div v-if="pesanError" class="error-message">
      {{ pesanError }}
    </div>

    <!-- LOADING -->
    <div v-if="sedangMemuat" class="empty-message">
      Memuat data pengguna...
    </div>

    <!-- TABEL -->
    <div v-else class="table-wrapper">
      <table class="pengguna-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Nomor Telepon</th>
            <th>Role</th>
            <th>Tanggal Registrasi</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="(user, index) in penggunaTerfilter"
            :key="user.id_user"
          >
            <td>{{ index + 1 }}</td>
            <td>{{ user.nama_lengkap }}</td>
            <td>{{ user.email }}</td>
            <td>{{ user.nomor_telepon || '-' }}</td>
            <td>
              <span class="role-badge">
                {{ user.role }}
              </span>
            </td>
            <td>{{ formatTanggal(user.created_at) }}</td>
          </tr>

          <tr v-if="penggunaTerfilter.length === 0">
            <td colspan="6" class="empty-table">
              {{
                kataKunci
                  ? 'Pengguna tidak ditemukan.'
                  : 'Belum ada data pengguna.'
              }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <p class="total-info">
      Menampilkan {{ penggunaTerfilter.length }} dari
      {{ daftarPengguna.length }} pengguna.
    </p>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { apiRequest } from '../../services/api'
// DATA
const daftarPengguna = ref([])
const kataKunci = ref('')
const sedangMemuat = ref(false)
const pesanError = ref('')

// JUMLAH PENGGUNA
const jumlahPengguna = computed(() =>
  daftarPengguna.value.filter(user =>
    user.role === 'pengguna'
  ).length
)

// PENCARIAN PENGGUNA
const penggunaTerfilter = computed(() => {
  const keyword = kataKunci.value.toLowerCase().trim()

  if (!keyword) return daftarPengguna.value

  return daftarPengguna.value.filter(user =>
    String(user.nama_lengkap || '').toLowerCase().includes(keyword) ||
    String(user.email || '').toLowerCase().includes(keyword) ||
    String(user.nomor_telepon || '').toLowerCase().includes(keyword)
  )
})

// MEMUAT DATA PENGGUNA
async function muatPengguna() {
  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('users.php')

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Data pengguna gagal dimuat.'
      )
    }

    daftarPengguna.value = Array.isArray(hasil.data)
      ? hasil.data
      : []

  } catch (error) {
    pesanError.value =
      error.message || 'Terjadi kesalahan saat memuat data pengguna.'
  } finally {
    sedangMemuat.value = false
  }
}

// FORMAT TANGGAL
function formatTanggal(tanggal) {
  if (!tanggal) return '-'

  const bagian = String(tanggal).split(' ')[0].split('-')

  if (bagian.length !== 3) return tanggal

  return `${bagian[2]}-${bagian[1]}-${bagian[0]}`
}

// SAAT HALAMAN DIBUKA
onMounted(() => {
  muatPengguna()
})
</script>

<style scoped>
.pengguna-container {
  padding: 10px 0 25px;
  color: #f4f1e9;
}

/* HEADING */
.pengguna-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  margin-bottom: 24px;
}

.pengguna-heading h2 {
  color: #e5c36b;
  margin: 0 0 7px;
  font-size: 22px;
}

.pengguna-heading p {
  color: #b9c1cf;
  margin: 0;
  font-size: 13px;
}

.refresh-button {
  background: linear-gradient(135deg, #c99a3c, #93651f);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 11px 18px;
  font-weight: 600;
  cursor: pointer;
}

.refresh-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* STATISTIK */
.pengguna-stats {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  background: #17263c;
  border: 1px solid rgba(201, 154, 60, 0.3);
  border-radius: 12px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.stat-card span {
  color: #c4cbd6;
  font-size: 13px;
}

.stat-card strong {
  color: #e5c36b;
  font-size: 27px;
}

/* SEARCH */
.search-card {
  background: #17263c;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.search-card label {
  color: #e5c36b;
  font-size: 13px;
  font-weight: 600;
}

.search-card input {
  width: 100%;
  box-sizing: border-box;
  background: #101d30;
  color: #f4f1e9;
  border: 1px solid rgba(201, 154, 60, 0.35);
  border-radius: 7px;
  padding: 12px;
  outline: none;
}

.search-card input:focus {
  border-color: #e5c36b;
}

.search-card input::placeholder {
  color: #8995a7;
}

/* TABEL */
.table-wrapper {
  width: 100%;
  overflow-x: auto;
  background: #17263c;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
}

.pengguna-table {
  width: 100%;
  min-width: 850px;
  border-collapse: collapse;
}

.pengguna-table th,
.pengguna-table td {
  padding: 15px 13px;
  text-align: left;
  border-bottom: 1px solid rgba(255, 255, 255, 0.09);
  font-size: 13px;
}

.pengguna-table th {
  color: #e5c36b;
  background: #20334e;
}

.pengguna-table td {
  color: #e3e7ed;
}

/* ROLE */
.role-badge {
  display: inline-block;
  padding: 5px 11px;
  border-radius: 20px;
  color: #f5d98b;
  background: rgba(201, 154, 60, 0.17);
  font-size: 11px;
  font-weight: 600;
  text-transform: capitalize;
}

/* PESAN */
.error-message {
  background: rgba(180, 55, 55, 0.15);
  color: #ffb7b7;
  border: 1px solid rgba(255, 100, 100, 0.3);
  border-radius: 8px;
  padding: 13px 16px;
  margin-bottom: 18px;
}

.empty-message,
.empty-table {
  text-align: center;
  color: #bdc6d4;
  padding: 35px 15px !important;
}

.total-info {
  color: #aeb9c9;
  font-size: 12px;
  margin-top: 14px;
}

/* RESPONSIVE */
@media (max-width: 700px) {
  .pengguna-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .pengguna-stats {
    grid-template-columns: 1fr;
  }
}
</style>
