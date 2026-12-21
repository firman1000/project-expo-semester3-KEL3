<template>
  <div class="notification-page">
    <div class="page-heading">
      <div>
        <span class="eyebrow">KOMUNIKASI PENGGUNA</span>
        <h2>Notifikasi</h2>
        <p>Buat dan kelola pesan yang tersimpan di pusat notifikasi aplikasi.</p>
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
        <button type="button" class="primary-button" @click="formTerbuka = !formTerbuka">
          {{ formTerbuka ? 'Tutup Formulir' : '+ Buat Notifikasi' }}
        </button>
      </div>
    </div>

    <p v-if="pesanError" class="message error-message" role="alert">
      {{ pesanError }}
    </p>
    <p v-if="pesanSukses" class="message success-message" role="status">
      {{ pesanSukses }}
    </p>

    <div class="notice-banner">
      <span class="notice-icon" aria-hidden="true">i</span>
      <p>
        Notifikasi disimpan untuk ditampilkan di aplikasi. Pengiriman email
        atau SMS memerlukan integrasi layanan terpisah.
      </p>
    </div>

    <div class="summary-grid">
      <article class="summary-card">
        <span class="summary-icon">♧</span>
        <div><p>Total Notifikasi</p><strong>{{ daftarNotifikasi.length }}</strong></div>
      </article>
      <article class="summary-card">
        <span class="summary-icon">◷</span>
        <div><p>Belum Dibaca</p><strong>{{ jumlahBelumDibaca }}</strong></div>
      </article>
      <article class="summary-card">
        <span class="summary-icon">✓</span>
        <div><p>Sudah Dibaca</p><strong>{{ jumlahDibaca }}</strong></div>
      </article>
    </div>

    <section v-if="formTerbuka" class="form-card">
      <div class="form-heading">
        <div>
          <span class="eyebrow">PESAN BARU</span>
          <h3>Buat Notifikasi Pengguna</h3>
        </div>
        <span class="heading-icon" aria-hidden="true">✉</span>
      </div>

      <form @submit.prevent="simpanNotifikasi">
        <div class="form-grid">
          <label class="form-field">
            <span>Penerima</span>
            <select v-model="form.id_user" required>
              <option value="" disabled>Pilih pengguna</option>
              <option
                v-for="pengguna in daftarPengguna"
                :key="pengguna.id_user"
                :value="String(pengguna.id_user)"
              >
                {{ pengguna.nama_lengkap }} — {{ pengguna.email }}
              </option>
            </select>
          </label>

          <label class="form-field">
            <span>Kanal (label)</span>
            <select v-model="form.kanal">
              <option value="push">Dalam aplikasi</option>
              <option value="email">Email (belum dikirim)</option>
              <option value="sms">SMS (belum dikirim)</option>
            </select>
          </label>

          <label class="form-field full-width">
            <span>Judul</span>
            <input
              v-model.trim="form.judul"
              type="text"
              maxlength="150"
              placeholder="Contoh: Jadwal sidang diperbarui"
              required
            />
          </label>

          <label class="form-field full-width">
            <span>Isi Pesan</span>
            <textarea
              v-model.trim="form.pesan"
              rows="4"
              placeholder="Tulis informasi yang ingin disampaikan..."
              required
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
            @click="resetForm"
          >
            Batal
          </button>
          <button
            type="submit"
            class="primary-button"
            :disabled="sedangMenyimpan || daftarPengguna.length === 0"
          >
            {{ sedangMenyimpan ? 'Menyimpan...' : 'Simpan Notifikasi' }}
          </button>
        </div>
      </form>
    </section>

    <section class="table-card">
      <div class="table-heading">
        <div>
          <h3>Riwayat Notifikasi</h3>
          <p>Pesan yang telah dibuat untuk pengguna.</p>
        </div>

        <div class="filters">
          <label class="search-field">
            <span aria-hidden="true">⌕</span>
            <input
              v-model.trim="kataKunci"
              type="search"
              placeholder="Cari judul atau pengguna..."
              aria-label="Cari notifikasi"
            />
          </label>
          <select v-model="filterStatus" aria-label="Filter status notifikasi">
            <option value="semua">Semua status</option>
            <option value="belum_dibaca">Belum dibaca</option>
            <option value="dibaca">Sudah dibaca</option>
          </select>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Pesan</th>
              <th>Penerima</th>
              <th>Kanal</th>
              <th>Status</th>
              <th>Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sedangMemuat">
              <td colspan="6" class="empty-cell">Memuat notifikasi...</td>
            </tr>
            <tr v-else-if="notifikasiTerfilter.length === 0">
              <td colspan="6" class="empty-cell">
                {{ kataKunci || filterStatus !== 'semua'
                  ? 'Notifikasi tidak ditemukan.'
                  : 'Belum ada notifikasi yang dibuat.' }}
              </td>
            </tr>
            <tr v-for="item in notifikasiTerfilter" :key="item.id_notifikasi">
              <td class="message-cell">
                <strong>{{ item.judul }}</strong>
                <small>{{ item.pesan }}</small>
              </td>
              <td>
                <strong>{{ item.nama_lengkap }}</strong>
                <small>{{ item.email }}</small>
              </td>
              <td><span class="channel-badge">{{ labelKanal(item.kanal) }}</span></td>
              <td>
                <span class="status-badge" :class="item.status">
                  {{ item.status === 'dibaca' ? 'Sudah dibaca' : 'Belum dibaca' }}
                </span>
              </td>
              <td>{{ formatTanggal(item.created_at) }}</td>
              <td>
                <button
                  type="button"
                  class="delete-button"
                  :disabled="idSedangDihapus === item.id_notifikasi"
                  @click="hapusNotifikasi(item)"
                >
                  {{ idSedangDihapus === item.id_notifikasi ? 'Menghapus...' : 'Hapus' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <p class="table-footer">
        Menampilkan {{ notifikasiTerfilter.length }} dari {{ daftarNotifikasi.length }} notifikasi
      </p>
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { apiRequest } from '../../services/api'

const daftarNotifikasi = ref([])
const daftarPengguna = ref([])
const sedangMemuat = ref(false)
const sedangMenyimpan = ref(false)
const idSedangDihapus = ref(null)
const formTerbuka = ref(false)
const kataKunci = ref('')
const filterStatus = ref('semua')
const pesanError = ref('')
const pesanSukses = ref('')
const pesanForm = ref('')
const form = reactive(formAwal())

function formAwal() {
  return {
    id_user: '',
    judul: '',
    pesan: '',
    kanal: 'push'
  }
}

const jumlahBelumDibaca = computed(() =>
  daftarNotifikasi.value.filter(item => item.status === 'belum_dibaca').length
)

const jumlahDibaca = computed(() =>
  daftarNotifikasi.value.filter(item => item.status === 'dibaca').length
)

const notifikasiTerfilter = computed(() => {
  const keyword = kataKunci.value.toLocaleLowerCase('id-ID')

  return daftarNotifikasi.value.filter(item => {
    const cocokKata = [
      item.judul,
      item.pesan,
      item.nama_lengkap,
      item.email
    ].some(nilai =>
      String(nilai || '').toLocaleLowerCase('id-ID').includes(keyword)
    )

    return cocokKata &&
      (filterStatus.value === 'semua' || item.status === filterStatus.value)
  })
})

async function muatData() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const [hasilNotifikasi, hasilPengguna] = await Promise.all([
      apiRequest('notifikasi.php'),
      apiRequest('users.php')
    ])

    if (
      hasilNotifikasi.status !== 'success' ||
      hasilPengguna.status !== 'success'
    ) {
      throw new Error(
        hasilNotifikasi.pesan || hasilPengguna.pesan || 'Data gagal dimuat.'
      )
    }

    daftarNotifikasi.value = Array.isArray(hasilNotifikasi.data)
      ? hasilNotifikasi.data
      : []
    daftarPengguna.value = Array.isArray(hasilPengguna.data)
      ? hasilPengguna.data.filter(user => user.role === 'pengguna')
      : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat notifikasi.'
  } finally {
    sedangMemuat.value = false
  }
}

function resetForm() {
  if (sedangMenyimpan.value) return
  Object.assign(form, formAwal())
  pesanForm.value = ''
  formTerbuka.value = false
}

async function simpanNotifikasi() {
  if (sedangMenyimpan.value) return

  pesanForm.value = ''
  pesanError.value = ''
  pesanSukses.value = ''
  sedangMenyimpan.value = true

  try {
    const hasil = await apiRequest('notifikasi.php', {
      method: 'POST',
      body: JSON.stringify({
        ...form,
        id_user: Number(form.id_user)
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Notifikasi gagal disimpan.')
    }

    pesanSukses.value = hasil.pesan || 'Notifikasi berhasil disimpan.'
    Object.assign(form, formAwal())
    formTerbuka.value = false
    await muatData()
  } catch (error) {
    pesanForm.value = error.message || 'Gagal menyimpan notifikasi.'
  } finally {
    sedangMenyimpan.value = false
  }
}

async function hapusNotifikasi(item) {
  if (!window.confirm(`Hapus notifikasi "${item.judul}" untuk ${item.nama_lengkap}?`)) {
    return
  }

  idSedangDihapus.value = item.id_notifikasi
  pesanError.value = ''
  pesanSukses.value = ''

  try {
    const hasil = await apiRequest(`notifikasi.php?id=${item.id_notifikasi}`, {
      method: 'DELETE'
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Notifikasi gagal dihapus.')
    }

    pesanSukses.value = hasil.pesan || 'Notifikasi berhasil dihapus.'
    await muatData()
  } catch (error) {
    pesanError.value = error.message || 'Gagal menghapus notifikasi.'
  } finally {
    idSedangDihapus.value = null
  }
}

function labelKanal(kanal) {
  return {
    push: 'Dalam aplikasi',
    email: 'Email',
    sms: 'SMS'
  }[kanal] || kanal
}

function formatTanggal(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(String(tanggal).replace(' ', 'T'))

  if (Number.isNaN(date.getTime())) return tanggal

  return date.toLocaleString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(muatData)
</script>

<style scoped>
.notification-page {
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
  margin-bottom: 20px;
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

.notice-banner {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 20px;
  padding: 13px 15px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 8px;
  background: rgba(201, 154, 60, 0.08);
}

.notice-icon {
  display: grid;
  flex: 0 0 auto;
  place-items: center;
  width: 22px;
  height: 22px;
  border: 1px solid #c99a3c;
  border-radius: 50%;
  color: #e5c36b;
  font-size: 13px;
  font-weight: 700;
}

.notice-banner p {
  margin: 1px 0 0;
  color: #c4cbd6;
  font-size: 12px;
  line-height: 1.6;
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

.summary-icon,
.heading-icon {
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
  width: 210px;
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
  min-width: 900px;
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
  vertical-align: top;
  font-size: 12px;
}

th {
  color: #e5c36b;
  white-space: nowrap;
}

td {
  color: #e3e7ed;
}

.message-cell {
  max-width: 320px;
}

td strong,
td small {
  display: block;
}

td small {
  margin-top: 4px;
  color: #9eabbd;
  line-height: 1.5;
}

.channel-badge,
.status-badge {
  display: inline-block;
  padding: 5px 9px;
  border-radius: 99px;
  font-size: 11px;
  font-weight: 700;
  white-space: nowrap;
}

.channel-badge {
  background: rgba(201, 154, 60, 0.14);
  color: #f1d58a;
}

.status-badge.belum_dibaca {
  background: rgba(74, 144, 226, 0.16);
  color: #9dcaff;
}

.status-badge.dibaca {
  background: rgba(57, 159, 111, 0.16);
  color: #8fe0b0;
}

.delete-button {
  padding: 5px 0;
  background: transparent;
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
