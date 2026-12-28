
<script setup>
import { ref, onMounted } from 'vue'
import { apiRequest } from '../../services/api'

const daftarLayanan = ref([])
const namaLayanan = ref('')
const deskripsi = ref('')
const status = ref('aktif')

const idEdit = ref(null)
const pesan = ref('')
const pesanError = ref('')
const sedangMemuat = ref(false)
const sedangMenyimpan = ref(false)

async function muatLayanan() {
  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('layanan.php')
    daftarLayanan.value = Array.isArray(hasil.data)
      ? hasil.data
      : []
  } catch (error) {
    pesanError.value = error.message
  } finally {
    sedangMemuat.value = false
  }
}

function resetForm() {
  namaLayanan.value = ''
  deskripsi.value = ''
  status.value = 'aktif'
  idEdit.value = null
}

async function simpanLayanan() {
  pesan.value = ''
  pesanError.value = ''

  if (!namaLayanan.value.trim()) {
    pesanError.value = 'Nama layanan wajib diisi.'
    return
  }

  sedangMenyimpan.value = true

  try {
    const data = {
      nama_layanan: namaLayanan.value.trim(),
      deskripsi: deskripsi.value.trim(),
      status: status.value
    }

    let hasil

    if (idEdit.value !== null) {
      hasil = await apiRequest(`layanan.php?id=${idEdit.value}`, {
        method: 'PUT',
        body: JSON.stringify(data)
      })
    } else {
      hasil = await apiRequest('layanan.php', {
        method: 'POST',
        body: JSON.stringify(data)
      })
    }

    pesan.value = hasil.pesan || 'Data layanan berhasil disimpan.'
    resetForm()
    await muatLayanan()

  } catch (error) {
    pesanError.value = error.message
  } finally {
    sedangMenyimpan.value = false
  }
}

function editLayanan(layanan) {
  idEdit.value = layanan.id_layanan
  namaLayanan.value = layanan.nama_layanan
  deskripsi.value = layanan.deskripsi || ''
  status.value = layanan.status || 'aktif'

  pesan.value = ''
  pesanError.value = ''

  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  })
}

async function hapusLayanan(id) {
  const yakin = confirm(
    'Apakah Anda yakin ingin menghapus layanan ini?'
  )

  if (!yakin) return

  pesan.value = ''
  pesanError.value = ''

  try {
    const hasil = await apiRequest(`layanan.php?id=${id}`, {
      method: 'DELETE'
    })

    pesan.value = hasil.pesan || 'Layanan berhasil dihapus.'
    await muatLayanan()

  } catch (error) {
    pesanError.value = error.message
  }
}

onMounted(muatLayanan)
</script>

<template>
  <div class="layanan-page">

    <!-- JUDUL -->
    <div class="heading">
      <div>
        <h1>Data Layanan Hukum</h1>
        <p>Kelola daftar layanan hukum PANTAU-HUKUM.</p>
      </div>

      <button
        type="button"
        class="refresh-button"
        @click="muatLayanan"
        :disabled="sedangMemuat"
      >
        {{ sedangMemuat ? 'Memuat...' : '↻ Refresh' }}
      </button>
    </div>

    <!-- FORM -->
    <section class="form-card">
      <h2>
        {{ idEdit !== null ? 'Edit Layanan' : 'Tambah Layanan Baru' }}
      </h2>

      <form @submit.prevent="simpanLayanan">
        <div class="form-group">
          <label>Nama Layanan</label>
          <input
            v-model="namaLayanan"
            type="text"
            placeholder="Masukkan nama layanan"
            required
          />
        </div>

        <div class="form-group">
          <label>Deskripsi Layanan</label>
          <textarea
            v-model="deskripsi"
            placeholder="Masukkan deskripsi layanan"
            rows="4"
          ></textarea>
        </div>

        <div class="form-group">
          <label>Status Layanan</label>
          <select v-model="status">
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
          </select>
        </div>

        <div class="form-actions">
          <button
            type="submit"
            class="save-button"
            :disabled="sedangMenyimpan"
          >
            {{
              sedangMenyimpan
                ? 'Menyimpan...'
                : idEdit !== null
                  ? 'Simpan Perubahan'
                  : '+ Tambah Layanan'
            }}
          </button>

          <button
            v-if="idEdit !== null"
            type="button"
            class="cancel-button"
            @click="resetForm"
          >
            Batal
          </button>
        </div>
      </form>
    </section>

    <!-- PESAN -->
    <p v-if="pesan" class="success-message">
      {{ pesan }}
    </p>

    <p v-if="pesanError" class="error-message">
      {{ pesanError }}
    </p>

    <!-- TABEL -->
    <section class="table-card">
      <div class="table-heading">
        <div>
          <h2>Daftar Layanan</h2>
          <p>Informasi seluruh layanan yang tersedia.</p>
        </div>

        <span class="total">
          Total: {{ daftarLayanan.length }} layanan
        </span>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>No.</th>
              <th>Nama Layanan</th>
              <th>Deskripsi</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="sedangMemuat">
              <td colspan="5" class="empty">
                Memuat data layanan...
              </td>
            </tr>

            <tr
              v-else-if="daftarLayanan.length === 0"
            >
              <td colspan="5" class="empty">
                Belum ada data layanan.
              </td>
            </tr>

            <tr
              v-for="(layanan, index) in daftarLayanan"
              :key="layanan.id_layanan"
            >
              <td>{{ index + 1 }}</td>

              <td class="nama">
                {{ layanan.nama_layanan }}
              </td>

              <td class="deskripsi">
                {{ layanan.deskripsi || '-' }}
              </td>

              <td>
                <span
                  class="status"
                  :class="String(layanan.status).toLowerCase() === 'aktif'
                    ? 'aktif'
                    : 'nonaktif'"
                >
                  {{ layanan.status }}
                </span>
              </td>

              <td>
                <div class="action-buttons">
                  <button
                    type="button"
                    class="edit-button"
                    @click="editLayanan(layanan)"
                  >
                    Edit
                  </button>

                  <button
                    type="button"
                    class="delete-button"
                    @click="hapusLayanan(layanan.id_layanan)"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <p class="table-footer">
        Menampilkan {{ daftarLayanan.length }} data layanan.
      </p>
    </section>

  </div>
</template>

<style scoped>
.layanan-page {
  padding: 30px;
  color: #f8fafc;
}

.heading,
.table-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  margin-bottom: 25px;
}

.heading h1 {
  color: #e3c779;
  font-size: 27px;
  margin: 0 0 8px;
}

.heading p,
.table-heading p {
  color: #aeb9ca;
  margin: 0;
}

.form-card,
.table-card {
  background: #101e33;
  border: 1px solid #34445c;
  border-radius: 12px;
  padding: 25px;
  margin-bottom: 25px;
}

.form-card h2,
.table-heading h2 {
  color: #e3c779;
  margin: 0 0 20px;
  font-size: 20px;
}

.form-group {
  margin-bottom: 17px;
}

.form-group label {
  display: block;
  color: #e4c979;
  font-weight: 600;
  margin-bottom: 8px;
}

.form-group input,
.form-group textarea,
.form-group select {
  box-sizing: border-box;
  width: 100%;
  padding: 12px;
  border: 1px solid #45566f;
  border-radius: 6px;
  background: #192a43;
  color: white;
  outline: none;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
  border-color: #d6b65e;
}

.form-group select option {
  background: #192a43;
  color: white;
}

.form-actions,
.action-buttons {
  display: flex;
  gap: 9px;
  flex-wrap: wrap;
}

button {
  border: none;
  border-radius: 6px;
  padding: 10px 16px;
  cursor: pointer;
  font-weight: 600;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.refresh-button,
.save-button {
  background: linear-gradient(135deg, #9a7739, #e5ca7d);
  color: #172033;
}

.cancel-button {
  background: #526078;
  color: white;
}

.edit-button {
  background: #c49d4d;
  color: #172033;
  padding: 8px 12px;
}

.delete-button {
  background: #a83232;
  color: white;
  padding: 8px 12px;
}

.success-message {
  padding: 12px;
  color: #9be0b0;
  background: #153b2b;
  border-radius: 6px;
}

.error-message {
  padding: 12px;
  color: #ffaaaa;
  background: #472323;
  border-radius: 6px;
}

.total {
  color: #e3c779;
  font-weight: 600;
  white-space: nowrap;
}

.table-wrapper {
  width: 100%;
  overflow-x: auto;
}

table {
  width: 100%;
  min-width: 750px;
  border-collapse: collapse;
}

thead {
  background: #263852;
}

th {
  color: #e6cb7d;
  text-align: left;
  padding: 15px 12px;
  white-space: nowrap;
}

td {
  color: #e1e7f0;
  padding: 15px 12px;
  border-bottom: 1px solid #34445c;
  vertical-align: middle;
}

tbody tr:hover {
  background: #192a43;
}

.nama {
  font-weight: 600;
  color: #f0d68f;
}

.deskripsi {
  min-width: 230px;
  line-height: 1.5;
}

.status {
  display: inline-block;
  padding: 6px 11px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 700;
}

.status.aktif {
  background: #174b35;
  color: #a5e9bd;
}

.status.nonaktif {
  background: #56302c;
  color: #ffc0b8;
}

.empty {
  text-align: center;
  padding: 35px;
  color: #aeb9ca;
}

.table-footer {
  color: #aeb9ca;
  font-size: 13px;
  margin-top: 17px;
}

@media (max-width: 600px) {
  .layanan-page {
    padding: 18px;
  }

  .heading,
  .table-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .form-card,
  .table-card {
    padding: 17px;
  }
}
</style>
