<script setup>
import { ref, onMounted } from 'vue'
import { apiRequest } from '../services/api'

const daftarLayanan = ref([])
const namaLayanan = ref('')
const deskripsi = ref('')
const pesan = ref('')
const pesanError = ref('')

async function muatLayanan() {
  try {
    const hasil = await apiRequest('layanan.php')
    daftarLayanan.value = hasil.data
  } catch (error) {
    pesanError.value = error.message
  }
}

async function tambahLayanan() {
  pesan.value = ''
  pesanError.value = ''

  try {
    const hasil = await apiRequest('layanan.php', {
      method: 'POST',
      body: JSON.stringify({
        nama_layanan: namaLayanan.value,
        deskripsi: deskripsi.value
      })
    })

    pesan.value = hasil.pesan
    namaLayanan.value = ''
    deskripsi.value = ''

    await muatLayanan()

  } catch (error) {
    pesanError.value = error.message
  }
}

async function hapusLayanan(id) {
  const yakin = confirm('Apakah Anda yakin ingin menghapus layanan ini?')

  if (!yakin) return

  pesan.value = ''
  pesanError.value = ''

  try {
    const hasil = await apiRequest(`layanan.php?id=${id}`, {
      method: 'DELETE'
    })

    pesan.value = hasil.pesan
    await muatLayanan()

  } catch (error) {
    pesanError.value = error.message
  }
}


onMounted(muatLayanan)
</script>

<template>
  <div class="layanan-page">
    <h1>Data Layanan Hukum</h1>
    <p>Kelola daftar layanan hukum PANTAU-HUKUM.</p>

    <form @submit.prevent="tambahLayanan">
      <input
        v-model="namaLayanan"
        type="text"
        placeholder="Nama layanan"
        required
      />

      <textarea
        v-model="deskripsi"
        placeholder="Deskripsi layanan"
      ></textarea>

      <button type="submit">Tambah Layanan</button>
    </form>

    <p v-if="pesan">{{ pesan }}</p>
    <p v-if="pesanError">{{ pesanError }}</p>

    <h2>Daftar Layanan</h2>

    <div v-if="daftarLayanan.length === 0">
      Belum ada layanan.
    </div>

    <ul v-else>

        <li v-for="layanan in daftarLayanan" :key="layanan.id_layanan">
            <strong>{{ layanan.nama_layanan }}</strong>
            <p>{{ layanan.deskripsi }}</p>
            <small>Status: {{ layanan.status }}</small>

            <button
                type="button"
                class="btn-hapus"
                @click="hapusLayanan(layanan.id_layanan)"
            >
                Hapus
            </button>
        </li>

    </ul>
  </div>
</template>

<style scoped>
.layanan-page {
  padding: 30px;
}

form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  max-width: 450px;
  margin: 25px 0;
}

input,
textarea {
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
}

button {
  padding: 12px;
  background: #17365d;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

li {
  margin-bottom: 15px;
}

.layanan-page h1 {
  color: #17365d;
  font-size: 28px;
  font-weight: 700;
}

.layanan-page h2 {
  color: #17365d;
}

.layanan-page p {
  color: #475569;
}

.btn-hapus {
  margin-top: 10px;
  padding: 8px 15px;
  background: #dc2626;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.btn-hapus:hover {
  background: #b91c1c;
}
</style>
