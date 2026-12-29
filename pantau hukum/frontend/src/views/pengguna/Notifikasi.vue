<template>
  <section class="menu-page">
    <header class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Notifikasi</h2>
        <p>Pemberitahuan terbaru terkait layanan dan perkara Anda.</p>
      </div>
      <div class="heading-actions">
        <button
          v-if="daftarNotifikasi.length > 0"
          type="button"
          class="delete-all-button"
          :disabled="sedangMenghapusSemua"
          @click="hapusSemua"
        >
          {{ sedangMenghapusSemua ? 'Menghapus...' : 'Hapus Semua' }}
        </button>
        <button
          type="button"
          class="refresh-button"
          :disabled="sedangMemuat"
          @click="muatNotifikasi"
        >
          {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
        </button>
      </div>
    </header>

    <p v-if="pesanError" class="message error-message" role="alert">
      {{ pesanError }}
    </p>

    <div v-if="sedangMemuat" class="state-card">
      Memuat notifikasi...
    </div>

    <div v-else-if="daftarNotifikasi.length === 0" class="information-card">
      <span class="card-icon" aria-hidden="true">♧</span>
      <div>
        <h3>Belum Ada Notifikasi</h3>
        <p>Notifikasi dari petugas akan ditampilkan di halaman ini.</p>
      </div>
    </div>

    <div v-else class="notification-list">
      <article
        v-for="item in daftarNotifikasi"
        :key="item.id_notifikasi"
        class="notification-card"
        :class="{ unread: item.status === 'belum_dibaca' }"
      >
        <span class="notification-icon" aria-hidden="true">
          {{ item.status === 'dibaca' ? '✓' : '♧' }}
        </span>
        <div class="notification-content">
          <div class="notification-heading">
            <h3>{{ item.judul }}</h3>
            <span class="notification-date">{{ formatTanggal(item.created_at) }}</span>
          </div>
          <p>{{ item.pesan }}</p>
          <div class="notification-meta">
            <span>{{ labelKanal(item.kanal) }}</span>
            <span>{{ item.status === 'dibaca' ? 'Sudah dibaca' : 'Belum dibaca' }}</span>
          </div>
        </div>
        <div class="notification-actions">
          <button
            v-if="item.status === 'belum_dibaca'"
            type="button"
            class="read-button"
            :disabled="idSedangDibaca === item.id_notifikasi"
            @click="tandaiDibaca(item)"
          >
            {{ idSedangDibaca === item.id_notifikasi ? 'Menyimpan...' : 'Tandai dibaca' }}
          </button>
          <button
            type="button"
            class="delete-button"
            :disabled="idSedangDihapus === item.id_notifikasi"
            @click="hapusNotifikasi(item)"
          >
            {{ idSedangDihapus === item.id_notifikasi ? 'Menghapus...' : 'Hapus' }}
          </button>
        </div>
      </article>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { apiRequest, formatTanggalWaktuIndonesia } from '../../services/api'

const daftarNotifikasi = ref([])
const sedangMemuat = ref(false)
const idSedangDibaca = ref(null)
const idSedangDihapus = ref(null)
const sedangMenghapusSemua = ref(false)
const pesanError = ref('')

async function muatNotifikasi() {
  if (sedangMemuat.value) return

  sedangMemuat.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest('notifikasi.php')

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Notifikasi gagal dimuat.')
    }

    daftarNotifikasi.value = Array.isArray(hasil.data) ? hasil.data : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat notifikasi.'
  } finally {
    sedangMemuat.value = false
  }
}

async function tandaiDibaca(item) {
  if (idSedangDibaca.value !== null) return

  idSedangDibaca.value = item.id_notifikasi
  pesanError.value = ''

  try {
    const hasil = await apiRequest('notifikasi.php', {
      method: 'PUT',
      body: JSON.stringify({ id_notifikasi: item.id_notifikasi })
    })

    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Status notifikasi gagal diperbarui.')
    }

    item.status = 'dibaca'
  } catch (error) {
    pesanError.value = error.message || 'Gagal memperbarui notifikasi.'
  } finally {
    idSedangDibaca.value = null
  }
}

async function hapusNotifikasi(item) {
  if (idSedangDihapus.value !== null) return

  idSedangDihapus.value = item.id_notifikasi
  pesanError.value = ''

  try {
    const hasil = await apiRequest(
      `notifikasi.php?id=${item.id_notifikasi}`,
      { method: 'DELETE' }
    )
    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Notifikasi gagal dihapus.')
    }

    daftarNotifikasi.value = daftarNotifikasi.value.filter(
      notifikasi => notifikasi.id_notifikasi !== item.id_notifikasi
    )
  } catch (error) {
    pesanError.value = error.message || 'Gagal menghapus notifikasi.'
  } finally {
    idSedangDihapus.value = null
  }
}

async function hapusSemua() {
  if (sedangMenghapusSemua.value) return
  if (!window.confirm('Hapus semua notifikasi Anda?')) return

  sedangMenghapusSemua.value = true
  pesanError.value = ''

  try {
    const hasil = await apiRequest(
      'notifikasi.php?semua=true',
      { method: 'DELETE' }
    )
    if (hasil.status !== 'success') {
      throw new Error(hasil.pesan || 'Notifikasi gagal dihapus.')
    }

    daftarNotifikasi.value = []
  } catch (error) {
    pesanError.value = error.message || 'Gagal menghapus semua notifikasi.'
  } finally {
    sedangMenghapusSemua.value = false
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
  return formatTanggalWaktuIndonesia(tanggal).replace('\n', ' · ')
}

onMounted(muatNotifikasi)
</script>

<style scoped>
.menu-page {
  color: #f4f0e7;
}

.page-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 28px;
}

.eyebrow {
  color: #c99a3c;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
}

.page-heading h2 {
  margin: 10px 0 7px;
  color: #fff;
  font-size: 27px;
}

.page-heading p,
.information-card p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
  line-height: 1.7;
}

.card-icon {
  display: grid;
  flex: 0 0 auto;
  place-items: center;
  width: 48px;
  height: 48px;
  border: 1px solid rgba(201, 154, 60, 0.45);
  border-radius: 10px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
  font-size: 23px;
}

.refresh-button {
  padding: 10px 15px;
  border: 1px solid rgba(201, 154, 60, 0.55);
  border-radius: 8px;
  background: rgba(201, 154, 60, 0.1);
  color: #e5c36b;
  font-weight: 700;
  cursor: pointer;
}

.refresh-button:disabled {
  opacity: 0.6;
  cursor: wait;
}

.heading-actions,
.notification-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

.delete-all-button,
.delete-button {
  border: 1px solid rgba(255, 120, 120, 0.45);
  border-radius: 7px;
  background: rgba(180, 55, 55, 0.12);
  color: #ffb7b7;
  cursor: pointer;
  font-size: 12px;
  font-weight: 700;
}

.delete-all-button {
  padding: 10px 12px;
}

.delete-button {
  padding: 8px 11px;
}

.delete-all-button:disabled,
.delete-button:disabled {
  opacity: 0.6;
  cursor: wait;
}

.information-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 28px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.information-card h3 {
  margin: 0 0 8px;
  color: #f1d58a;
}

.notification-list {
  display: grid;
  gap: 12px;
}

.notification-card {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  padding: 19px;
  border: 1px solid rgba(201, 154, 60, 0.2);
  border-radius: 11px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.notification-card.unread {
  border-color: rgba(201, 154, 60, 0.55);
  background: linear-gradient(135deg, #1d304b, #101c30);
}

.notification-icon {
  display: grid;
  flex: 0 0 auto;
  place-items: center;
  width: 40px;
  height: 40px;
  border-radius: 9px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
}

.notification-content {
  flex: 1;
  min-width: 0;
}

.notification-heading {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
}

.notification-heading h3 {
  margin: 0;
  color: #f1d58a;
  font-size: 16px;
}

.notification-date {
  color: #9eabbd;
  font-size: 11px;
  white-space: nowrap;
}

.notification-content > p {
  margin: 8px 0;
  color: #c4cbd6;
  font-size: 13px;
  line-height: 1.7;
  white-space: pre-wrap;
}

.notification-meta {
  display: flex;
  gap: 12px;
  color: #9eabbd;
  font-size: 11px;
}

.read-button {
  padding: 8px 11px;
  border: 1px solid rgba(201, 154, 60, 0.45);
  border-radius: 7px;
  background: transparent;
  color: #e5c36b;
  font-size: 12px;
  cursor: pointer;
  white-space: nowrap;
}

.read-button:disabled {
  opacity: 0.6;
  cursor: wait;
}

.state-card {
  padding: 28px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
  color: #c4cbd6;
  text-align: center;
}

.message {
  padding: 12px 15px;
  border-radius: 8px;
  font-size: 13px;
}

.error-message {
  border: 1px solid rgba(255, 100, 100, 0.35);
  background: rgba(180, 55, 55, 0.15);
  color: #ffb7b7;
}

@media (max-width: 750px) {
  .page-heading,
  .notification-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .notification-card {
    flex-wrap: wrap;
  }

  .read-button {
    margin-left: 55px;
  }
}
</style>
