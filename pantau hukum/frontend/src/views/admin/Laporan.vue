<template>
  <div class="report-page">
    <div class="page-heading">
      <div>
        <span class="eyebrow">ANALISIS ADMINISTRASI</span>
        <h2>Laporan</h2>
        <p>Ringkasan data operasional berdasarkan periode yang dipilih.</p>
      </div>
      <div class="heading-actions">
        <button
          type="button"
          class="secondary-button"
          :disabled="sedangMemuat"
          @click="muatLaporan"
        >
          {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui Data' }}
        </button>
        <button
          type="button"
          class="primary-button"
          :disabled="sedangMemuat || totalRekaman === 0"
          @click="unduhCsv"
        >
          ↓ Unduh CSV
        </button>
      </div>
    </div>

    <p v-if="pesanError" class="message error-message" role="alert">
      {{ pesanError }}
    </p>

    <section class="filter-card">
      <div>
        <h3>Periode Laporan</h3>
        <p>Pilih rentang tanggal untuk menyaring data operasional.</p>
      </div>
      <div class="date-filters">
        <label>
          <span>Dari</span>
          <input v-model="tanggalMulai" type="date" :max="tanggalSelesai" />
        </label>
        <label>
          <span>Sampai</span>
          <input v-model="tanggalSelesai" type="date" :min="tanggalMulai" />
        </label>
      </div>
    </section>

    <div class="report-grid">
      <article
        v-for="item in ringkasan"
        :key="item.key"
        class="report-card"
      >
        <span class="report-icon" aria-hidden="true">{{ item.icon }}</span>
        <div>
          <p>{{ item.label }}</p>
          <strong>{{ item.total }}</strong>
        </div>
      </article>
    </div>

    <section class="table-card">
      <div class="table-heading">
        <div>
          <h3>Ringkasan Data</h3>
          <p>{{ labelPeriode }}</p>
        </div>
        <span class="total-pill">{{ totalRekaman }} rekaman</span>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kategori</th>
              <th>Jumlah</th>
              <th>Catatan</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sedangMemuat">
              <td colspan="3" class="empty-cell">Mengumpulkan data laporan...</td>
            </tr>
            <tr v-else v-for="item in ringkasan" :key="item.key">
              <td class="category-cell">
                <span class="category-icon" aria-hidden="true">{{ item.icon }}</span>
                {{ item.label }}
              </td>
              <td class="count-cell">{{ item.total }}</td>
              <td>{{ item.description }}</td>
            </tr>
            <tr v-if="!sedangMemuat && totalRekaman === 0">
              <td colspan="3" class="empty-cell">
                Tidak ada data pada periode yang dipilih.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <p class="report-note">
      File CSV berisi data dalam rentang tanggal terpilih. Data diekspor dari
      daftar yang tersedia dan tidak mengubah data di sistem.
    </p>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { apiRequest } from '../../services/api'

const pengguna = ref([])
const layanan = ref([])
const antrean = ref([])
const perkara = ref([])
const jadwal = ref([])
const sedangMemuat = ref(false)
const pesanError = ref('')
const tanggalMulai = ref(tanggalAwalBulan())
const tanggalSelesai = ref(tanggalHariIni())

function tanggalHariIni() {
  const date = new Date()
  return date.toISOString().slice(0, 10)
}

function tanggalAwalBulan() {
  const date = new Date()
  date.setDate(1)
  return date.toISOString().slice(0, 10)
}

function tanggalRekaman(item) {
  return String(item.tanggal_sidang || item.created_at || '').slice(0, 10)
}

function dalamPeriode(item) {
  const tanggal = tanggalRekaman(item)

  return tanggal &&
    (!tanggalMulai.value || tanggal >= tanggalMulai.value) &&
    (!tanggalSelesai.value || tanggal <= tanggalSelesai.value)
}

const dataTerfilter = computed(() => ({
  pengguna: pengguna.value.filter(dalamPeriode),
  layanan: layanan.value.filter(dalamPeriode),
  antrean: antrean.value.filter(dalamPeriode),
  perkara: perkara.value.filter(dalamPeriode),
  jadwal: jadwal.value.filter(dalamPeriode)
}))

const ringkasan = computed(() => [
  {
    key: 'pengguna',
    label: 'Pengguna',
    icon: '♙',
    total: dataTerfilter.value.pengguna.length,
    description: 'Akun yang terdaftar pada periode ini.'
  },
  {
    key: 'layanan',
    label: 'Layanan',
    icon: '⚖',
    total: dataTerfilter.value.layanan.length,
    description: 'Data layanan yang dibuat pada periode ini.'
  },
  {
    key: 'antrean',
    label: 'Antrean',
    icon: '▤',
    total: dataTerfilter.value.antrean.length,
    description: 'Pendaftaran antrean yang dibuat pada periode ini.'
  },
  {
    key: 'perkara',
    label: 'Perkara',
    icon: '▣',
    total: dataTerfilter.value.perkara.length,
    description: 'Perkara yang didaftarkan pada periode ini.'
  },
  {
    key: 'jadwal',
    label: 'Jadwal Sidang',
    icon: '▦',
    total: dataTerfilter.value.jadwal.length,
    description: 'Sidang dengan tanggal pada periode ini.'
  }
])

const totalRekaman = computed(() =>
  ringkasan.value.reduce((total, item) => total + item.total, 0)
)

const labelPeriode = computed(() => {
  if (!tanggalMulai.value && !tanggalSelesai.value) {
    return 'Semua tanggal'
  }

  return `${formatTanggal(tanggalMulai.value)} — ${formatTanggal(tanggalSelesai.value)}`
})

async function muatLaporan() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await Promise.all([
      apiRequest('users.php'),
      apiRequest('layanan.php'),
      apiRequest('antrean.php'),
      apiRequest('perkara.php'),
      apiRequest('jadwal-sidang.php')
    ])

    const gagal = hasil.find(item => item.status !== 'success')
    if (gagal) {
      throw new Error(gagal.pesan || 'Sebagian data laporan gagal dimuat.')
    }

    pengguna.value = Array.isArray(hasil[0].data) ? hasil[0].data : []
    layanan.value = Array.isArray(hasil[1].data) ? hasil[1].data : []
    antrean.value = Array.isArray(hasil[2].data) ? hasil[2].data : []
    perkara.value = Array.isArray(hasil[3].data) ? hasil[3].data : []
    jadwal.value = Array.isArray(hasil[4].data) ? hasil[4].data : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat data laporan.'
  } finally {
    sedangMemuat.value = false
  }
}

function unduhCsv() {
  const baris = [
    ['Kategori', 'ID', 'Tanggal', 'Ringkasan', 'Pengguna', 'Status']
  ]

  const tambahkan = (kategori, data, kolom) => {
    data.forEach(item => {
      baris.push([
        kategori,
        item[kolom.id],
        tanggalRekaman(item),
        kolom.ringkasan.map(kunci => item[kunci] || '').join(' — '),
        item.nama_lengkap || '',
        item[kolom.status] || ''
      ])
    })
  }

  tambahkan('Pengguna', dataTerfilter.value.pengguna, {
    id: 'id_user',
    ringkasan: ['nama_lengkap', 'email'],
    status: 'role'
  })
  tambahkan('Layanan', dataTerfilter.value.layanan, {
    id: 'id_layanan',
    ringkasan: ['nama_layanan', 'deskripsi'],
    status: 'status'
  })
  tambahkan('Antrean', dataTerfilter.value.antrean, {
    id: 'id_antrean',
    ringkasan: ['nomor_antrean', 'nama_layanan'],
    status: 'status_antrean'
  })
  tambahkan('Perkara', dataTerfilter.value.perkara, {
    id: 'id_perkara',
    ringkasan: ['nomor_perkara', 'nama_perkara'],
    status: 'status_perkara'
  })
  tambahkan('Jadwal Sidang', dataTerfilter.value.jadwal, {
    id: 'id_jadwal',
    ringkasan: ['nomor_perkara', 'nama_perkara', 'waktu_sidang', 'lokasi'],
    status: 'keterangan'
  })

  const isiCsv = `\uFEFF${baris
    .map(row => row.map(nilai => `"${String(nilai ?? '').replace(/"/g, '""')}"`).join(','))
    .join('\r\n')}`
  const url = URL.createObjectURL(
    new Blob([isiCsv], { type: 'text/csv;charset=utf-8' })
  )
  const tautan = document.createElement('a')
  tautan.href = url
  tautan.download = `laporan-pantau-hukum-${tanggalMulai.value || 'awal'}-${tanggalSelesai.value || 'akhir'}.csv`
  tautan.click()
  URL.revokeObjectURL(url)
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

onMounted(muatLaporan)
</script>

<style scoped>
.report-page {
  color: #f4f0e7;
}

.page-heading,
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
.table-heading p,
.filter-card p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
}

.heading-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.primary-button,
.secondary-button {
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
.secondary-button:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.filter-card,
.table-card {
  padding: 22px;
  margin-bottom: 20px;
  border: 1px solid rgba(201, 154, 60, 0.24);
  border-radius: 11px;
  background: linear-gradient(135deg, #17263c, #101c30);
}

.filter-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
}

.filter-card h3,
.table-heading h3 {
  margin: 0 0 7px;
  color: #f1d58a;
  font-size: 17px;
}

.date-filters {
  display: flex;
  gap: 12px;
}

.date-filters label {
  display: flex;
  flex-direction: column;
  gap: 6px;
  color: #e4c979;
  font-size: 12px;
}

.date-filters input {
  padding: 10px 11px;
  border: 1px solid #394a62;
  border-radius: 7px;
  background: #0d192b;
  color: #f4f0e7;
}

.report-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 15px;
  margin-bottom: 20px;
}

.report-card {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 18px;
  border: 1px solid rgba(201, 154, 60, 0.24);
  border-radius: 11px;
  background: linear-gradient(135deg, #17263c, #101c30);
}

.report-icon,
.category-icon {
  display: grid;
  flex: 0 0 auto;
  place-items: center;
  width: 42px;
  height: 42px;
  border-radius: 9px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
  font-size: 20px;
}

.report-card p {
  margin: 0 0 5px;
  color: #aeb7c5;
  font-size: 12px;
}

.report-card strong {
  color: #f1d58a;
  font-size: 23px;
}

.table-heading {
  margin-bottom: 18px;
}

.total-pill {
  padding: 6px 10px;
  border-radius: 99px;
  background: rgba(201, 154, 60, 0.14);
  color: #f1d58a;
  font-size: 12px;
  font-weight: 700;
}

.table-wrap {
  overflow-x: auto;
}

table {
  width: 100%;
  min-width: 600px;
  border-collapse: collapse;
}

thead {
  background: #20334e;
}

th,
td {
  padding: 14px 12px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  text-align: left;
  font-size: 13px;
}

th {
  color: #e5c36b;
}

td {
  color: #cbd3df;
}

.category-cell {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #f4f0e7;
  font-weight: 600;
}

.category-icon {
  width: 32px;
  height: 32px;
  font-size: 15px;
}

.count-cell {
  color: #f1d58a;
  font-size: 16px;
  font-weight: 700;
}

.empty-cell {
  padding: 32px;
  color: #aeb7c5;
  text-align: center;
}

.report-note {
  color: #9eabbd;
  font-size: 12px;
  line-height: 1.6;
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

@media (max-width: 850px) {
  .page-heading,
  .filter-card {
    align-items: flex-start;
    flex-direction: column;
  }

  .report-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 600px) {
  .report-grid {
    grid-template-columns: 1fr;
  }

  .date-filters,
  .heading-actions {
    width: 100%;
    flex-direction: column;
    align-items: stretch;
  }
}
</style>
