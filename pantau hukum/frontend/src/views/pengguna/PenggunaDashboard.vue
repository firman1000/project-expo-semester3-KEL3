<template>
  <div class="dashboard">
    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="brand">
        <h2>PANTAU<span>-HUKUM</span></h2>
        <p>PORTAL LAYANAN HUKUM</p>
      </div>

      <div class="sidebar-line"></div>

      <nav class="navigation">
        <button type="button" :class="{ active: halamanAktif === 'dashboard' }" @click="pindahHalaman('dashboard')"><span>⌂</span> Dashboard</button>
        <button type="button" :class="{ active: halamanAktif === 'layanan' }" @click="pindahHalaman('layanan')"><span>⚖</span> Layanan Hukum</button>
        <button type="button" :class="{ active: halamanAktif === 'antrean' }" @click="pindahHalaman('antrean')"><span>▤</span> Daftar Layanan</button>
        <button type="button" :class="{ active: halamanAktif === 'perkara' }" @click="pindahHalaman('perkara')"><span>▣</span> Lacak Perkara</button>
        <button type="button" :class="{ active: halamanAktif === 'daftar-sidang' }" @click="pindahHalaman('daftar-sidang')"><span>▧</span> Daftar Sidang</button>
        <button type="button" :class="{ active: halamanAktif === 'jadwal' }" @click="pindahHalaman('jadwal')"><span>▦</span> Jadwal Sidang</button>
        <button type="button" :class="{ active: halamanAktif === 'notifikasi' }" @click="pindahHalaman('notifikasi')"><span>♧</span> Notifikasi</button>
        <button type="button" :class="{ active: halamanAktif === 'riwayat' }" @click="pindahHalaman('riwayat')"><span>▧</span> Riwayat Layanan</button>
      </nav>

      <div class="sidebar-bottom">
        <button class="logout-button" @click="$emit('logout')">
          <span>↪</span> Keluar
        </button>
      </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content" id="dashboard">
      <!-- HEADER -->
      <header class="topbar">
        <div>
          <p class="breadcrumb">PANTAU-HUKUM / PENGGUNA</p>
          <h1>{{ judulHalaman }}</h1>
          <p class="welcome-user">
            Selamat datang, <strong>{{ namaPengguna }}</strong>!
          </p>
        </div>

        <!-- MENU PROFIL -->
        <div class="profile-menu-wrapper">
          <button
            type="button"
            class="user-profile"
            @click="menuProfilTerbuka = !menuProfilTerbuka"
          >
            <div class="profile-icon">
              <img
                v-if="fotoTersimpan"
                :src="fotoTersimpan"
                alt="Foto profil"
                @error="fotoTersimpan = ''"
              />
              <span v-else>
                {{ namaPengguna.charAt(0).toUpperCase() }}
              </span>
            </div>

            <div class="profile-information">
              <strong>{{ namaPengguna }}</strong>
              <small>Pengguna</small>
            </div>

            <span class="profile-arrow">
              {{ menuProfilTerbuka ? '⌃' : '⌄' }}
            </span>
          </button>

          <div v-if="menuProfilTerbuka" class="profile-dropdown">
            <button type="button" @click="bukaPengaturan">
              <span>⚙</span> Setting
            </button>

            <button
              type="button"
              class="dropdown-logout"
              @click="$emit('logout')"
            >
              <span>↪</span> Log Out
            </button>
          </div>
        </div>
      </header>

      <!-- PESAN ERROR -->
      <div v-if="pesanError" class="error-message">
        {{ pesanError }}
      </div>

      <!-- MODAL PENGATURAN -->
      <div
        v-if="pengaturanTerbuka"
        class="setting-overlay"
        @click.self="tutupPengaturan"
      >
        <div class="setting-card">
          <button
            type="button"
            class="setting-close"
            @click="tutupPengaturan"
          >×</button>

          <span class="setting-label">PENGATURAN AKUN</span>

          <h2>
            {{ modeEdit ? 'Edit Profil' : 'Pengaturan Profil' }}
          </h2>

          <!-- FOTO PROFIL -->
          <div class="setting-avatar">
            <img
              v-if="fotoPreview"
              :src="fotoPreview"
              alt="Foto profil"
              @error="fotoPreview = ''"
            />
            <span v-else>
              {{ namaPengguna.charAt(0).toUpperCase() }}
            </span>
          </div>

          <!-- MODE BACA -->
          <div v-if="!modeEdit">
            <div class="setting-information">
              <label>Nama Lengkap</label>
              <div>{{ namaPengguna }}</div>

              <label>Email</label>
              <div>{{ emailPengguna || 'Belum tersedia' }}</div>

              <label>Nomor Telepon</label>
              <div>{{ nomorTelepon || 'Belum tersedia' }}</div>
            </div>

            <p class="setting-note">
              Informasi profil Anda ditampilkan dalam mode baca.
              Tekan Edit Profil jika ingin mengubah informasi akun.
            </p>

            <button
              type="button"
              class="edit-profile-button"
              @click="mulaiEditProfil"
            >
              ✎ Edit Profil
            </button>
          </div>

          <!-- MODE EDIT PROFIL -->
          <form v-else @submit.prevent="simpanEditProfil">
            <div class="edit-form-group">
              <label>Nama Lengkap</label>
              <input
                v-model="formProfil.nama_lengkap"
                type="text"
                required
                placeholder="Masukkan nama lengkap"
              />
            </div>

            <div class="edit-form-group">
              <label>Email</label>
              <input
                v-model="formProfil.email"
                type="email"
                required
                placeholder="Masukkan email"
              />
            </div>

            <div class="edit-form-group">
              <label>Nomor Telepon</label>
              <input
                v-model="formProfil.nomor_telepon"
                type="tel"
                placeholder="Masukkan nomor telepon"
              />
            </div>

            <div class="edit-form-group">
              <label>Foto Profil</label>
              <input
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @change="pilihFoto"
              />
              <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </div>

            <p v-if="pesanEdit" class="edit-message">
              {{ pesanEdit }}
            </p>

            <div class="edit-actions">
              <button
                type="button"
                class="cancel-edit-button"
                @click="batalEditProfil"
              >
                Batal
              </button>

              <button
                type="submit"
                class="save-edit-button"
                :disabled="sedangMenyimpan"
              >
                {{ sedangMenyimpan ? 'Menyimpan...' : 'Simpan Perubahan' }}
              </button>
            </div>
          </form>

          <!-- UBAH PASSWORD -->
          <div class="password-section">
            <div class="password-heading">
              <h3>Keamanan Akun</h3>
              <p>
                Ubah password untuk menjaga keamanan akun Anda.
              </p>
            </div>

            <form class="password-form" @submit.prevent="ubahPassword">
              <div class="edit-form-group">
                <label>Password Lama</label>
                <input
                  v-model="formPassword.password_lama"
                  type="password"
                  placeholder="Masukkan password lama"
                  autocomplete="current-password"
                  required
                />
              </div>

              <div class="edit-form-group">
                <label>Password Baru</label>
                <input
                  v-model="formPassword.password_baru"
                  type="password"
                  placeholder="Minimal 8 karakter"
                  autocomplete="new-password"
                  minlength="8"
                  required
                />
              </div>

              <div class="edit-form-group">
                <label>Konfirmasi Password Baru</label>
                <input
                  v-model="formPassword.konfirmasi_password"
                  type="password"
                  placeholder="Ulangi password baru"
                  autocomplete="new-password"
                  minlength="8"
                  required
                />
              </div>

              <p v-if="pesanPassword" class="password-message">
                {{ pesanPassword }}
              </p>

              <button
                type="submit"
                class="save-password-button"
                :disabled="sedangUbahPassword"
              >
                {{
                  sedangUbahPassword
                    ? 'Memperbarui Password...'
                    : 'Ubah Password'
                }}
              </button>
            </form>
          </div>
        </div>
      </div>

<!-- MODAL PENDAFTARAN ANTREAN -->
<div
  v-if="modalAntreanTerbuka"
  class="queue-overlay"
  @click.self="tutupFormAntrean"
>
  <div class="queue-modal">

    <button
      type="button"
      class="queue-close"
      @click="tutupFormAntrean"
    >
      ×
    </button>

    <div class="queue-modal-header">
      <span class="queue-label">PANTAU-HUKUM</span>
      <h2>Formulir Daftar Layanan</h2>
      <p class="queue-description">
        Pilih layanan dan tentukan tanggal kunjungan Anda.
      </p>
    </div>

    <div class="queue-progress" aria-label="Langkah formulir">
      <div class="queue-progress-step" :class="{ active: true, complete: idLayananDipilih }">
        <span>1</span>
        <div>
          <strong>Pilih Layanan</strong>
          <small>{{ idLayananDipilih ? 'Sudah dipilih' : 'Langkah pertama' }}</small>
        </div>
      </div>
      <div class="queue-progress-line" :class="{ complete: idLayananDipilih }"></div>
      <div class="queue-progress-step" :class="{ active: idLayananDipilih, complete: tanggalAntrean }">
        <span>2</span>
        <div>
          <strong>Tanggal Kunjungan</strong>
          <small>{{ tanggalAntrean ? 'Tanggal ditentukan' : 'Langkah kedua' }}</small>
        </div>
      </div>
    </div>

    <form @submit.prevent="daftarAntrean">

      <section class="queue-form-card">
        <div class="queue-form-card-heading">
          <span class="queue-form-card-icon" aria-hidden="true">01</span>
          <div>
            <strong>Pilih Layanan</strong>
            <small>Pilih layanan hukum yang Anda butuhkan.</small>
          </div>
        </div>

        <div class="queue-form-group">
          <label for="layanan-daftar">Jenis Layanan</label>

          <select
            id="layanan-daftar"
            v-model="idLayananDipilih"
            required
          >
            <option value="" disabled>
              -- Pilih Layanan --
            </option>

            <option
              v-for="layanan in daftarLayananAktif"
              :key="layanan.id_layanan"
              :value="layanan.id_layanan"
            >
              {{ layanan.nama_layanan }}
            </option>
          </select>

          <small v-if="daftarLayananAktif.length === 0">
            Belum ada layanan aktif yang tersedia.
          </small>
        </div>

        <div
          v-if="idLayananDipilih"
          class="selected-service"
        >
          <strong>Deskripsi Layanan</strong>
          <p>
            {{
              daftarLayananAktif.find(
                item => Number(item.id_layanan) === Number(idLayananDipilih)
              )?.deskripsi || 'Tidak ada deskripsi layanan.'
            }}
          </p>
        </div>
      </section>

      <section class="queue-form-card">
        <div class="queue-form-card-heading">
          <span class="queue-form-card-icon" aria-hidden="true">02</span>
          <div>
            <strong>Tentukan Jadwal</strong>
            <small>Pilih tanggal kunjungan mulai hari ini.</small>
          </div>
        </div>

        <div class="queue-form-group">
          <label for="tanggal-daftar">Tanggal Antrean</label>
          <input
            id="tanggal-daftar"
            v-model="tanggalAntrean"
            type="date"
            :min="tanggalHariIni()"
            required
          />
        </div>
      </section>

      <div v-if="idLayananDipilih && tanggalAntrean" class="queue-review">
        <span>Ringkasan Pendaftaran</span>
        <strong>
          {{ daftarLayananAktif.find(item => Number(item.id_layanan) === Number(idLayananDipilih))?.nama_layanan }}
        </strong>
        <small>{{ formatTanggalForm(tanggalAntrean) }}</small>
      </div>

      <p v-if="errorAntrean" class="queue-error">
        {{ errorAntrean }}
      </p>

      <div class="queue-actions">
        <button
          type="button"
          class="queue-cancel"
          @click="tutupFormAntrean"
        >
          Batal
        </button>

        <button
          type="submit"
          class="queue-submit"
          :disabled="
            sedangDaftarAntrean ||
            daftarLayananAktif.length === 0
          "
        >
          {{
            sedangDaftarAntrean
              ? 'Memproses...'
              : 'Daftar Layanan'
          }}
        </button>
      </div>

    </form>
  </div>
</div>

      <!-- HALAMAN DASHBOARD -->
          <Dashboard
            v-if="halamanAktif === 'dashboard'"
            :statistik="statistik"
            @pindah-halaman="pindahHalaman"
            @buka-antrean="bukaFormAntrean"
            />
      <!-- HALAMAN LAYANAN HUKUM -->
          <LayananHukum
            v-else-if="halamanAktif === 'layanan'"
            :layanan="daftarLayananAktif"
            @daftar-antrean="bukaFormAntrean($event.id_layanan)"
            />

      <!-- HALAMAN DAFTAR LAYANAN -->
          <DaftarLayanan
            v-else-if="halamanAktif === 'antrean'"
            :antrean="daftarAntreanSaya"
            :sedang-memuat="sedangMemuatAntrean"
            :pesan-error="errorAntrean"
            @buka-antrean="bukaFormAntrean"
            @refresh="muatAntreanSaya"
            />

      <!-- HALAMAN LACAK PERKARA -->
              <LacakPerkara v-else-if="halamanAktif === 'perkara'" />

      <!-- HALAMAN DAFTAR SIDANG -->
              <DaftarSidang v-else-if="halamanAktif === 'daftar-sidang'" />

      <!-- HALAMAN JADWAL SIDANG -->
              <JadwalSidang v-else-if="halamanAktif === 'jadwal'" />

      <!-- HALAMAN NOTIFIKASI -->
              <Notifikasi v-else-if="halamanAktif === 'notifikasi'" />

      <!-- HALAMAN RIWAYAT -->
              <RiwayatLayanan v-else-if="halamanAktif === 'riwayat'" />

      <!-- FOOTER -->
      <footer class="footer">
        <p>
          © 2026 PANTAU-HUKUM. Portal Layanan Hukum Digital.
        </p>
      </footer>
    </main>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount } from 'vue'
import { apiRequest } from '../../services/api'
import Dashboard from './Dashboard.vue'
import LayananHukum from './LayananHukum.vue'
import DaftarLayanan from './DaftarLayanan.vue'
import LacakPerkara from './LacakPerkara.vue'
import DaftarSidang from './DaftarSidang.vue'
import JadwalSidang from './JadwalSidang.vue'
import Notifikasi from './Notifikasi.vue'
import RiwayatLayanan from './RiwayatLayanan.vue'

defineEmits(['logout'])

// NAVIGASI HALAMAN PENGGUNA
const halamanPenggunaValid = new Set([
  'dashboard',
  'layanan',
  'antrean',
  'perkara',
  'daftar-sidang',
  'jadwal',
  'notifikasi',
  'riwayat'
])

function halamanPenggunaDariHash() {
  const halaman = window.location.hash.match(/^#\/pengguna\/([^/?#]+)/)?.[1]

  if (halaman === 'status-antrean') return 'antrean'
  return halamanPenggunaValid.has(halaman) ? halaman : 'dashboard'
}

const halamanAktif = ref(halamanPenggunaDariHash())
const judulHalaman = computed(() => ({
  dashboard: 'Dashboard Pengguna',
  layanan: 'Layanan Hukum',
  antrean: 'Daftar Layanan',
  perkara: 'Lacak Perkara',
  'daftar-sidang': 'Daftar Sidang',
  jadwal: 'Jadwal Sidang',
  notifikasi: 'Notifikasi',
  riwayat: 'Riwayat Layanan'
}[halamanAktif.value] || 'Dashboard Pengguna'))

function pindahHalaman(halaman) {
  if (!halamanPenggunaValid.has(halaman)) {
    throw new Error(`Halaman pengguna tidak dikenal: ${halaman}`)
  }

  halamanAktif.value = halaman
  const hash = `#/pengguna/${halaman}`

  if (window.location.hash !== hash) {
    window.location.hash = hash
  }

  menuProfilTerbuka.value = false
  if (halaman === 'layanan') muatLayananAktif()
  if (halaman === 'antrean') muatAntreanSaya()
}

function sinkronkanHalamanDenganHash() {
  const halaman = halamanPenggunaDariHash()

  halamanAktif.value = halaman
  menuProfilTerbuka.value = false
}

// DATA PENGGUNA
const namaPengguna = ref('Pengguna')
const emailPengguna = ref('')
const nomorTelepon = ref('')
const pesanError = ref('')

// MENU
const menuProfilTerbuka = ref(false)
const pengaturanTerbuka = ref(false)
const modeEdit = ref(false)

// FOTO PROFIL
const fotoPreview = ref('')
const fotoTersimpan = ref('')
const fileFoto = ref(null)

// STATUS EDIT PROFIL
const pesanEdit = ref('')
const sedangMenyimpan = ref(false)

// STATISTIK
const statistik = ref({
  total_antrean: 0,
  total_perkara: 0
})

// DATA PENDAFTARAN ANTREAN
const modalAntreanTerbuka = ref(false)
const daftarLayananAktif = ref([])
const daftarAntreanSaya = ref([])
const sedangMemuatAntrean = ref(false)

const idLayananDipilih = ref('')
const tanggalAntrean = ref('')
const sedangDaftarAntrean = ref(false)
const pesanAntrean = ref('')
const errorAntrean = ref('')

// Tanggal hari ini dalam format YYYY-MM-DD
function tanggalHariIni() {
  const sekarang = new Date()
  const tahun = sekarang.getFullYear()
  const bulan = String(sekarang.getMonth() + 1).padStart(2, '0')
  const hari = String(sekarang.getDate()).padStart(2, '0')
  return `${tahun}-${bulan}-${hari}`
}

function formatTanggalForm(tanggal) {
  if (!tanggal) return '-'
  const date = new Date(`${String(tanggal).slice(0, 10)}T00:00:00`)
  if (Number.isNaN(date.getTime())) return tanggal
  return date.toLocaleDateString('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
}
// FORM PROFIL
const formProfil = reactive({
  nama_lengkap: '',
  email: '',
  nomor_telepon: ''
})

// FORM UBAH PASSWORD
const formPassword = reactive({
  password_lama: '',
  password_baru: '',
  konfirmasi_password: ''
})

const pesanPassword = ref('')
const sedangUbahPassword = ref(false)

// MEMBUAT URL FOTO
function urlFotoProfil(path) {
  if (!path) return ''

  const foto = String(path).trim()

  if (!foto) return ''

  if (
    foto.startsWith('http://') ||
    foto.startsWith('https://') ||
    foto.startsWith('blob:') ||
    foto.startsWith('data:')
  ) {
    return foto
  }

  const pathBersih = foto
    .replace(/\\/g, '/')
    .replace(/^\/+/, '')

  return `http://localhost/pantau-backend/${pathBersih}`
}

// MEMBERSIHKAN FOTO PREVIEW SEMENTARA
function hapusPreviewSementara() {
  if (fotoPreview.value && fotoPreview.value.startsWith('blob:')) {
    URL.revokeObjectURL(fotoPreview.value)
  }
}

// MEMBUKA PENGATURAN
function bukaPengaturan() {
  menuProfilTerbuka.value = false
  pengaturanTerbuka.value = true
  modeEdit.value = false
  pesanEdit.value = ''
  pesanPassword.value = ''
  fotoPreview.value = fotoTersimpan.value
}

// MEMULAI EDIT PROFIL
function mulaiEditProfil() {
  formProfil.nama_lengkap = namaPengguna.value
  formProfil.email = emailPengguna.value
  formProfil.nomor_telepon = nomorTelepon.value

  fileFoto.value = null
  fotoPreview.value = fotoTersimpan.value

  modeEdit.value = true
  pesanEdit.value = ''
}

// MEMILIH FOTO
function pilihFoto(event) {
  const file = event.target.files?.[0]

  if (!file) return

  const formatDiizinkan = [
    'image/jpeg',
    'image/png',
    'image/webp'
  ]

  if (!formatDiizinkan.includes(file.type)) {
    pesanEdit.value = 'Format foto harus JPG, PNG, atau WEBP.'
    event.target.value = ''
    return
  }

  if (file.size > 2 * 1024 * 1024) {
    pesanEdit.value = 'Ukuran foto maksimal 2 MB.'
    event.target.value = ''
    return
  }

  hapusPreviewSementara()

  fileFoto.value = file
  fotoPreview.value = URL.createObjectURL(file)
  pesanEdit.value = ''
}

// MEMBATALKAN EDIT PROFIL
function batalEditProfil() {
  hapusPreviewSementara()

  fileFoto.value = null
  fotoPreview.value = fotoTersimpan.value
  modeEdit.value = false
  pesanEdit.value = ''
}

// MENUTUP PENGATURAN
function tutupPengaturan() {
  hapusPreviewSementara()

  pengaturanTerbuka.value = false
  modeEdit.value = false
  fileFoto.value = null
  fotoPreview.value = fotoTersimpan.value
  pesanEdit.value = ''
  pesanPassword.value = ''

  formPassword.password_lama = ''
  formPassword.password_baru = ''
  formPassword.konfirmasi_password = ''
}

// MENYIMPAN PROFIL KE DATABASE
async function simpanEditProfil() {
  if (sedangMenyimpan.value) return

  pesanEdit.value = ''
  sedangMenyimpan.value = true

  try {
    const dataForm = new FormData()

    dataForm.append(
      'nama_lengkap',
      formProfil.nama_lengkap.trim()
    )

    dataForm.append(
      'email',
      formProfil.email.trim()
    )

    dataForm.append(
      'nomor_telepon',
      formProfil.nomor_telepon.trim()
    )

    if (fileFoto.value) {
      dataForm.append('foto_profil', fileFoto.value)
    }

    const hasil = await apiRequest('update-profile.php', {
      method: 'POST',
      body: dataForm
    })

    if (hasil.status !== 'success' || !hasil.data) {
      throw new Error(hasil.pesan || 'Profil gagal diperbarui.')
    }

    // Perbarui data pengguna dari respons server
    namaPengguna.value = hasil.data.nama_lengkap || 'Pengguna'
    emailPengguna.value = hasil.data.email || ''
    nomorTelepon.value = hasil.data.nomor_telepon || ''

    // Gunakan data foto dari respons update-profile.php
    const pathFoto = hasil.data.foto_profil || ''

    // Hapus preview sementara sebelum memakai URL permanen
    hapusPreviewSementara()

    fotoTersimpan.value = urlFotoProfil(pathFoto)
    fotoPreview.value = fotoTersimpan.value

    fileFoto.value = null
    modeEdit.value = false

    alert('Profil berhasil diperbarui dan disimpan ke database.')

  } catch (error) {
    pesanEdit.value =
      error.message || 'Terjadi kesalahan saat menyimpan profil.'

  } finally {
    sedangMenyimpan.value = false
  }
}

// MENGUBAH PASSWORD
async function ubahPassword() {
  pesanPassword.value = ''

  if (sedangUbahPassword.value) return

  if (formPassword.password_baru.length < 8) {
    pesanPassword.value = 'Password baru minimal 8 karakter.'
    return
  }

  if (
    formPassword.password_baru !==
    formPassword.konfirmasi_password
  ) {
    pesanPassword.value = 'Konfirmasi password baru tidak cocok.'
    return
  }

  if (
    formPassword.password_lama ===
    formPassword.password_baru
  ) {
    pesanPassword.value =
      'Password baru harus berbeda dari password lama.'
    return
  }

  sedangUbahPassword.value = true

  try {
    const hasil = await apiRequest('change-password.php', {
      method: 'POST',
      body: JSON.stringify(formPassword)
    })

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Password gagal diperbarui.'
      )
    }

    pesanPassword.value =
      hasil.pesan || 'Password berhasil diperbarui.'

    formPassword.password_lama = ''
    formPassword.password_baru = ''
    formPassword.konfirmasi_password = ''

  } catch (error) {
    pesanPassword.value =
      error.message || 'Terjadi kesalahan saat mengubah password.'

  } finally {
    sedangUbahPassword.value = false
  }
}

// MEMBUKA FORM PENDAFTARAN ANTREAN
async function bukaFormAntrean(idLayanan = '') {
  modalAntreanTerbuka.value = true
  pesanAntrean.value = ''
  errorAntrean.value = ''

  tanggalAntrean.value = tanggalHariIni()
  idLayananDipilih.value = idLayanan || ''

  await muatLayananAktif()
}

// MENUTUP FORM ANTREAN
function tutupFormAntrean() {
  modalAntreanTerbuka.value = false
  pesanAntrean.value = ''
  errorAntrean.value = ''
}

// MENGAMBIL LAYANAN AKTIF
async function muatLayananAktif() {
  try {
    const hasil = await apiRequest('layanan.php')

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Gagal mengambil daftar layanan.'
      )
    }

    daftarLayananAktif.value = (hasil.data || []).filter(
      layanan =>
        String(layanan.status).toLowerCase() === 'aktif'
    )

  } catch (error) {
    errorAntrean.value = error.message
  }
}

// MENGAMBIL ANTREAN MILIK PENGGUNA
async function muatAntreanSaya() {
  if (sedangMemuatAntrean.value) return

  sedangMemuatAntrean.value = true
  errorAntrean.value = ''

  try {
    const hasil = await apiRequest('antrean.php')

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Gagal mengambil data antrean.'
      )
    }

    daftarAntreanSaya.value = hasil.data || []

    statistik.value.total_antrean =
      daftarAntreanSaya.value.length
  } catch (error) {
    errorAntrean.value = error.message
  } finally {
    sedangMemuatAntrean.value = false
  }
}

// MENDAFTARKAN ANTREAN
async function daftarAntrean() {
  pesanAntrean.value = ''
  errorAntrean.value = ''

  if (!idLayananDipilih.value) {
    errorAntrean.value = 'Silakan pilih layanan terlebih dahulu.'
    return
  }

  if (!tanggalAntrean.value) {
    errorAntrean.value = 'Silakan pilih tanggal antrean.'
    return
  }

  sedangDaftarAntrean.value = true

  try {
    const hasil = await apiRequest('antrean.php', {
      method: 'POST',
      body: JSON.stringify({
        id_layanan: Number(idLayananDipilih.value),
        tanggal_antrean: tanggalAntrean.value
      })
    })

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Pendaftaran antrean gagal.'
      )
    }

    pesanAntrean.value = hasil.pesan

    await muatAntreanSaya()

    // Tutup formulir setelah berhasil
    modalAntreanTerbuka.value = false

    alert(
      `${hasil.pesan}\nNomor antrean Anda: ${hasil.data.nomor_antrean}`
    )

  } catch (error) {
    errorAntrean.value = error.message

  } finally {
    sedangDaftarAntrean.value = false
  }
}

// MENGAMBIL DATA PROFIL DAN STATISTIK
onMounted(async () => {
  window.addEventListener('hashchange', sinkronkanHalamanDenganHash)

  const hashHalaman = `#/pengguna/${halamanAktif.value}`
  if (window.location.hash.startsWith('#/pengguna/') && window.location.hash !== hashHalaman) {
    window.location.hash = hashHalaman
  }

  try {
    const hasilProfil = await apiRequest('profile.php')

    if (hasilProfil.status !== 'success' || !hasilProfil.data) {
      throw new Error(
        hasilProfil.pesan || 'Data profil tidak ditemukan.'
      )
    }

    namaPengguna.value =
      hasilProfil.data.nama_lengkap || 'Pengguna'

    emailPengguna.value =
      hasilProfil.data.email || ''

    nomorTelepon.value =
      hasilProfil.data.nomor_telepon || ''

    // Ambil foto profil terbaru dari database
    fotoTersimpan.value = urlFotoProfil(
      hasilProfil.data.foto_profil
    )

    fotoPreview.value = fotoTersimpan.value

    const hasilStatistik =
      await apiRequest('pengguna-dashboard.php')

    if (
      hasilStatistik.status === 'success' &&
      hasilStatistik.data
    ) {
      statistik.value = {
        total_antrean:
          hasilStatistik.data.total_antrean ?? 0,

        total_perkara:
          hasilStatistik.data.total_perkara ?? 0
      }
    }

    // Muat data antrean dan layanan saat dashboard pertama dibuka.
    await Promise.all([muatAntreanSaya(), muatLayananAktif()])

  } catch (error) {
    pesanError.value =
      error.message || 'Gagal mengambil data dashboard.'
  }
})

// MEMBERSIHKAN OBJECT URL KETIKA KOMPONEN DITUTUP
onBeforeUnmount(() => {
  window.removeEventListener('hashchange', sinkronkanHalamanDenganHash)
  hapusPreviewSementara()
})
</script>

<style scoped>
/* BACKGROUND UTAMA */
.dashboard {
  min-height: 100vh;
  display: flex;
  background:
    linear-gradient(rgba(5, 13, 28, 0.78), rgba(5, 13, 28, 0.88)),
    url('/image/background-tengah.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
  color: #fff;
  font-family: Arial, sans-serif;
}

/* SIDEBAR */
.sidebar {
  width: 260px;
  min-height: 100vh;
  box-sizing: border-box;
  padding: 28px 18px;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  background: rgba(9, 20, 38, 0.97);
  color: white;
  border-right: 1px solid #a8894c;
}

.brand {
  text-align: center;
}

.brand h2 {
  font-size: 20px;
  letter-spacing: 1px;
  margin: 0;
  color: white;
}

.brand h2 span {
  color: #d5b66f;
}

.brand p {
  color: #c9a65b;
  font-size: 9px;
  letter-spacing: 2px;
  margin-top: 8px;
}

.sidebar-line {
  width: 75px;
  height: 2px;
  margin: 25px auto;
  background: linear-gradient(90deg, #8c6a2d, #f5dc91, #9b783b);
}

/* NAVIGASI */
.navigation {
  display: flex;
  flex-direction: column;
  gap: 7px;
}

.navigation a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 13px 12px;
  border-radius: 6px;
  color: #dce3ed;
  text-decoration: none;
  font-size: 13px;
  transition: 0.3s;
}

.navigation a span {
  width: 20px;
  color: #d5b66f;
  font-size: 17px;
  text-align: center;
}

.navigation a:hover,
.navigation a.active {
  color: #e8ce8e;
  background: rgba(201, 166, 91, 0.14);
  border-left: 3px solid #c9a65b;
}

/* LOGOUT */
.sidebar-bottom {
  margin-top: auto;
  padding-top: 30px;
}

.logout-button {
  width: 100%;
  padding: 13px;
  border: 1px solid #a8894c;
  border-radius: 6px;
  background: transparent;
  color: #e5c77f;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.logout-button span {
  margin-right: 8px;
  font-size: 17px;
}

.logout-button:hover {
  background: #c9a65b;
  color: #091426;
}

/* KONTEN */
.main-content {
  flex: 1;
  min-width: 0;
  padding: 32px;
}

/* HEADER */
.topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 30px;
}

.breadcrumb {
  color: #e5c77f;
  font-size: 10px;
  font-weight: bold;
  letter-spacing: 2px;
}

.topbar h1 {
  color: #fff;
  font-size: 27px;
  margin: 8px 0;
}

.welcome-user {
  color: #e1e5ed;
  font-size: 14px;
}

.welcome-user strong {
  color: #e5c77f;
}

/* PROFIL */
.profile-menu-wrapper {
  position: relative;
}

.user-profile {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 8px 12px;
  border: 1px solid transparent;
  border-radius: 8px;
  background: rgba(9, 20, 38, 0.8);
  color: white;
  cursor: pointer;
  text-align: left;
}

.user-profile:hover {
  border-color: #c9a65b;
}

.profile-icon {
  width: 43px;
  height: 43px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border-radius: 50%;
  background: #10243e;
  color: #e5c77f;
  border: 1px solid #c9a65b;
  font-weight: bold;
}

.profile-icon img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.profile-information strong,
.profile-information small {
  display: block;
}

.profile-information strong {
  color: white;
  font-size: 13px;
}

.profile-information small {
  color: #e5c77f;
  margin-top: 4px;
}

.profile-arrow {
  color: #e5c77f;
  font-size: 18px;
}

/* DROPDOWN */
.profile-dropdown {
  position: absolute;
  top: calc(100% + 10px);
  right: 0;
  width: 190px;
  padding: 8px;
  background: #091426;
  border: 1px solid #c9a65b;
  border-radius: 8px;
  z-index: 20;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
}

.profile-dropdown button {
  display: block;
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 5px;
  background: transparent;
  color: white;
  text-align: left;
  cursor: pointer;
}

.profile-dropdown button span {
  margin-right: 10px;
  color: #e5c77f;
}

.profile-dropdown button:hover {
  background: rgba(201, 166, 91, 0.15);
}

.profile-dropdown .dropdown-logout {
  color: #ffaaaa;
}

/* ERROR */
.error-message {
  padding: 13px;
  margin-bottom: 20px;
  border-radius: 6px;
  background: #fff0f0;
  border: 1px solid #efb2b2;
  color: #b42318;
  font-size: 13px;
}

/* MODAL PENGATURAN */
.setting-overlay {
  position: fixed;
  inset: 0;
  z-index: 100;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
  background: rgba(0, 0, 0, 0.75);
  overflow-y: auto;
}

.setting-card {
  position: relative;
  width: 100%;
  max-width: 450px;
  max-height: 90vh;
  overflow-y: auto;
  padding: 35px;
  box-sizing: border-box;
  border: 1px solid #c9a65b;
  border-radius: 12px;
  background: #091426;
  color: white;
  box-shadow: 0 15px 45px rgba(0, 0, 0, 0.4);
}

.setting-close {
  position: absolute;
  top: 12px;
  right: 16px;
  border: none;
  background: transparent;
  color: #e5c77f;
  font-size: 27px;
  cursor: pointer;
}

.setting-label {
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 2px;
}

.setting-card h2 {
  color: #e5c77f;
  margin: 12px 0 25px;
}

/* FOTO PROFIL */
.setting-avatar {
  width: 85px;
  height: 85px;
  margin: 0 auto 25px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border: 2px solid #c9a65b;
  border-radius: 50%;
  background: #10243e;
  color: #e5c77f;
  font-size: 32px;
  font-weight: bold;
}

.setting-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

/* INFORMASI PROFIL */
.setting-information label {
  display: block;
  margin-bottom: 8px;
  color: #e5c77f;
  font-size: 13px;
}

.setting-information div {
  padding: 13px;
  margin-bottom: 18px;
  border: 1px solid #526078;
  border-radius: 6px;
  color: white;
  background: rgba(255, 255, 255, 0.04);
  overflow-wrap: anywhere;
}

.setting-note {
  color: #cbd3df;
  font-size: 12px;
  line-height: 1.7;
}

/* TOMBOL EDIT PROFIL */
.edit-profile-button {
  width: 100%;
  padding: 13px;
  margin-top: 15px;
  border: 1px solid #c9a65b;
  border-radius: 6px;
  background: #10243e;
  color: #e5c77f;
  font-weight: bold;
  opacity: 1;
  cursor: pointer;
  transition: 0.3s;
}

.edit-profile-button:hover {
  background: #c9a65b;
  color: #091426;
}

/* FORM EDIT PROFIL */
.edit-form-group {
  margin-bottom: 17px;
}

.edit-form-group label {
  display: block;
  margin-bottom: 8px;
  color: #e5c77f;
  font-size: 13px;
}

.edit-form-group input {
  width: 100%;
  box-sizing: border-box;
  padding: 12px;
  border: 1px solid #526078;
  border-radius: 6px;
  outline: none;
  background: #10243e;
  color: white;
  font-size: 13px;
}

.edit-form-group input:focus {
  border-color: #e5c77f;
}

.edit-form-group input[type="file"] {
  padding: 9px;
}

.edit-form-group small {
  display: block;
  margin-top: 7px;
  color: #cbd3df;
  font-size: 11px;
}

.edit-message {
  color: #ffb4b4;
  font-size: 12px;
}

.edit-actions {
  display: flex;
  gap: 12px;
  margin-top: 22px;
}

.edit-actions button {
  flex: 1;
  padding: 13px 10px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}

.cancel-edit-button {
  border: 1px solid #a8894c;
  background: transparent;
  color: #e5c77f;
}

.save-edit-button {
  border: 1px solid #c9a65b;
  background: #c9a65b;
  color: #091426;
}

.save-edit-button:hover {
  background: #e5c77f;
}

.save-edit-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.cancel-edit-button:hover {
  background: rgba(201, 166, 91, 0.15);
}

/* KEAMANAN AKUN DAN UBAH PASSWORD */
.password-section {
  margin-top: 28px;
  padding-top: 23px;
  border-top: 1px solid rgba(201, 166, 91, 0.4);
}

.password-heading h3 {
  color: #e5c77f;
  font-size: 17px;
  margin: 0 0 8px;
}

.password-heading p {
  color: #cbd3df;
  font-size: 12px;
  line-height: 1.7;
  margin: 0 0 20px;
}

.password-form {
  display: flex;
  flex-direction: column;
}

.password-form .edit-form-group {
  margin-bottom: 16px;
}

.password-form .edit-form-group input {
  width: 100%;
  box-sizing: border-box;
  padding: 12px;
  border: 1px solid #526078;
  border-radius: 6px;
  outline: none;
  background: #10243e;
  color: white;
  font-size: 13px;
}

.password-form .edit-form-group input:focus {
  border-color: #e5c77f;
}

.password-message {
  color: #e5c77f;
  font-size: 12px;
  line-height: 1.6;
  margin: 5px 0 12px;
}

.save-password-button {
  width: 100%;
  padding: 13px;
  border: 1px solid #c9a65b;
  border-radius: 6px;
  background: #c9a65b;
  color: #091426;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.save-password-button:hover {
  background: #e5c77f;
}

.save-password-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* WELCOME BANNER */
.welcome-banner {
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 35px;
  margin-bottom: 32px;
  border: 1px solid #a8894c;
  border-radius: 10px;
  background: rgba(9, 20, 38, 0.88);
  color: white;
}

.banner-content {
  position: relative;
  z-index: 1;
  max-width: 650px;
}

.banner-label {
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 2px;
  font-weight: bold;
}

.banner-content h2 {
  color: #e5c77f;
  font-size: 25px;
  margin: 15px 0;
}

.banner-content p {
  color: #e0e5ed;
  font-size: 14px;
  line-height: 1.8;
}

.banner-decoration {
  color: rgba(213, 182, 111, 0.35);
  font-size: 115px;
  padding: 0 20px;
}

/* BAGIAN */
.section {
  margin-bottom: 32px;
}

.section-heading {
  margin-bottom: 18px;
}

.section-heading h2,
.history-section h2 {
  color: #f0d796;
  font-size: 19px;
  margin: 0 0 7px;
}

.section-heading p,
.history-section p {
  color: #e0e5ed;
  font-size: 13px;
  margin: 0;
}

/* STATISTIK */
.stats {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 20px;
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 23px;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.94);
  border: 1px solid #a8894c;
  border-bottom: 3px solid #c9a65b;
}

.stat-icon {
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 9px;
  background: #10243e;
  color: #e5c77f;
  font-size: 23px;
}

.stat-card p {
  color: #dce3ed;
  font-size: 13px;
  margin: 0 0 8px;
}

.stat-card h3 {
  color: #e5c77f;
  font-size: 29px;
  margin: 0;
}

/* LAYANAN */
.services {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 20px;
}

.service-card {
  padding: 25px;
  border: 1px solid #a8894c;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.94);
  transition: 0.3s;
}

.service-card:hover {
  transform: translateY(-3px);
  border-color: #e5c77f;
}

.service-icon {
  width: 45px;
  height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  background: #10243e;
  color: #e5c77f;
  font-size: 22px;
}

.service-card h3 {
  color: #e5c77f;
  font-size: 17px;
  margin: 17px 0 10px;
}

.service-card p {
  min-height: 45px;
  color: #dce3ed;
  font-size: 13px;
  line-height: 1.7;
}

.service-card button {
  padding: 11px 17px;
  margin-top: 10px;
  border: 1px solid #c9a65b;
  border-radius: 5px;
  background: #10243e;
  color: #e5c77f;
  font-size: 12px;
  font-weight: bold;
  cursor: not-allowed;
  opacity: 0.7;
}

/* RIWAYAT */
.history-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px;
  margin-bottom: 30px;
  background: rgba(9, 20, 38, 0.94);
  border: 1px solid #a8894c;
  border-left: 4px solid #c9a65b;
  border-radius: 8px;
}

.history-icon {
  font-size: 35px;
  color: #e5c77f;
}

/* FOOTER */
.footer {
  padding: 20px 0;
  border-top: 1px solid rgba(229, 199, 127, 0.4);
  text-align: center;
}

.footer p {
  color: #dce3ed;
  font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .sidebar {
    width: 220px;
  }

  .main-content {
    padding: 23px;
  }
}

@media (max-width: 650px) {
  .dashboard {
    flex-direction: column;
    background-attachment: scroll;
  }

  .sidebar {
    width: 100%;
    min-height: auto;
    padding: 20px;
  }

  .navigation {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .sidebar-bottom {
    margin-top: 15px;
    padding-top: 0;
  }

  .main-content {
    padding: 20px 15px;
  }

  .topbar {
    align-items: flex-start;
    flex-direction: column;
  }

  .profile-menu-wrapper {
    align-self: flex-end;
  }

  .stats,
  .services {
    grid-template-columns: 1fr;
  }

  .welcome-banner {
    padding: 25px;
  }

  .banner-decoration {
    display: none;
  }

  .setting-card {
    padding: 28px 22px;
  }
}

/* MODAL ANTREAN */
.queue-overlay {
  position: fixed;
  inset: 0;
  z-index: 150;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(0, 0, 0, 0.78);
}

.queue-modal {
  position: relative;
  width: 100%;
  max-width: 560px;
  max-height: calc(100vh - 40px);
  overflow-y: auto;
  padding: 32px;
  box-sizing: border-box;
  border: 1px solid #c9a65b;
  border-radius: 12px;
  background: #091426;
  color: white;
  box-shadow: 0 15px 45px rgba(0, 0, 0, 0.5);
}

.queue-close {
  position: absolute;
  top: 12px;
  right: 16px;
  border: none;
  background: transparent;
  color: #e5c77f;
  font-size: 27px;
  cursor: pointer;
}

.queue-label {
  color: #d5b66f;
  font-size: 10px;
  letter-spacing: 2px;
}

.queue-modal-header {
  padding-right: 28px;
  margin-bottom: 20px;
}

.queue-modal h2 {
  margin: 12px 0;
  color: #e5c77f;
  font-size: 21px;
}

.queue-description {
  color: #cbd3df;
  font-size: 13px;
  line-height: 1.6;
  margin-bottom: 0;
}

.queue-progress {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 42px minmax(0, 1fr);
  align-items: center;
  margin-bottom: 18px;
  padding: 14px;
  border: 1px solid rgba(201, 166, 91, 0.35);
  border-radius: 9px;
  background: rgba(16, 36, 62, 0.72);
}

.queue-progress-step {
  display: flex;
  align-items: center;
  gap: 9px;
  min-width: 0;
  color: #8390a3;
}

.queue-progress-step > span {
  width: 30px;
  height: 30px;
  flex: 0 0 30px;
  display: grid;
  place-items: center;
  border: 1px solid #526078;
  border-radius: 50%;
  font-size: 12px;
  font-weight: 800;
}

.queue-progress-step div {
  display: grid;
  gap: 2px;
  min-width: 0;
}

.queue-progress-step strong {
  color: inherit;
  font-size: 11px;
}

.queue-progress-step small {
  color: inherit;
  font-size: 9px;
}

.queue-progress-step.active,
.queue-progress-step.complete {
  color: #f1d58a;
}

.queue-progress-step.active > span,
.queue-progress-step.complete > span {
  border-color: #e5c77f;
  background: #c9a65b;
  color: #091426;
}

.queue-progress-line {
  height: 2px;
  background: #526078;
}

.queue-progress-line.complete {
  background: #c9a65b;
}

.queue-form-card {
  margin-bottom: 12px;
  padding: 16px;
  border: 1px solid rgba(201, 166, 91, 0.38);
  border-radius: 9px;
  background: rgba(16, 36, 62, 0.58);
}

.queue-form-card-heading {
  display: flex;
  align-items: center;
  gap: 11px;
  margin-bottom: 14px;
}

.queue-form-card-heading > div {
  display: grid;
  gap: 3px;
}

.queue-form-card-heading strong {
  color: #f1d58a;
  font-size: 13px;
}

.queue-form-card-heading small {
  color: #adb8c7;
  font-size: 10px;
}

.queue-form-card-icon {
  width: 38px;
  height: 38px;
  flex: 0 0 38px;
  display: grid;
  place-items: center;
  border: 1px solid #c9a65b;
  border-radius: 8px;
  background: rgba(201, 166, 91, 0.12);
  color: #e5c77f;
  font-size: 11px;
  font-weight: 800;
}

.queue-form-group {
  margin-bottom: 0;
}

.queue-form-group label {
  display: block;
  color: #e5c77f;
  margin-bottom: 9px;
  font-size: 13px;
  font-weight: bold;
}

.queue-form-group input,
.queue-form-group select {
  width: 100%;
  box-sizing: border-box;
  padding: 13px;
  border: 1px solid #526078;
  border-radius: 6px;
  outline: none;
  background: #10243e;
  color: white;
}

.queue-form-group input:focus,
.queue-form-group select:focus {
  border-color: #e5c77f;
}

.queue-form-group select option {
  background: #10243e;
}

.queue-form-group small {
  display: block;
  margin-top: 8px;
  color: #ffb4b4;
  font-size: 12px;
}

.selected-service {
  padding: 13px;
  margin-bottom: 20px;
  border: 1px solid #8c713e;
  border-radius: 6px;
  background: #10243e;
}

.selected-service strong {
  color: #e5c77f;
  font-size: 13px;
}

.selected-service p {
  color: #dce3ed;
  font-size: 12px;
  line-height: 1.6;
  margin-bottom: 0;
}

.queue-review {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 3px 14px;
  margin-top: 14px;
  padding: 13px 15px;
  border-left: 3px solid #e5c77f;
  border-radius: 6px;
  background: rgba(201, 166, 91, 0.1);
}

.queue-review span {
  grid-column: 1 / -1;
  color: #d5b66f;
  font-size: 9px;
  font-weight: 800;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.queue-review strong {
  color: #fff;
  font-size: 12px;
}

.queue-review small {
  align-self: center;
  color: #cbd3df;
  font-size: 10px;
  text-align: right;
}

.queue-error {
  color: #ffaaaa;
  background: #472323;
  padding: 11px;
  border-radius: 5px;
  font-size: 12px;
}

.queue-actions {
  display: flex;
  gap: 12px;
  margin-top: 22px;
}

.queue-actions button {
  flex: 1;
  padding: 13px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}

.queue-cancel {
  border: 1px solid #a8894c;
  background: transparent;
  color: #e5c77f;
}

.queue-submit {
  border: 1px solid #c9a65b;
  background: #c9a65b;
  color: #091426;
}

.queue-submit:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* TABEL ANTREAN */
.queue-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
}

.queue-refresh {
  padding: 10px 15px;
  border: 1px solid #c9a65b;
  border-radius: 6px;
  background: #10243e;
  color: #e5c77f;
  cursor: pointer;
}

.queue-table-card {
  padding: 20px;
  border: 1px solid #a8894c;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.94);
}

.queue-table-wrapper {
  width: 100%;
  overflow-x: auto;
}

.queue-table {
  width: 100%;
  min-width: 650px;
  border-collapse: collapse;
}

.queue-table th {
  padding: 14px;
  text-align: left;
  white-space: nowrap;
  background: #263852;
  color: #e5c77f;
}

.queue-table td {
  padding: 14px;
  border-bottom: 1px solid #34445c;
  color: #e0e5ed;
}

.queue-table tbody tr:hover {
  background: #192a43;
}

.queue-number {
  color: #e5c77f !important;
  font-weight: bold;
}

.queue-status {
  display: inline-block;
  padding: 6px 11px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: bold;
}

.queue-status.menunggu {
  background: #51421e;
  color: #f5dc91;
}

.queue-status.dipanggil {
  background: #164a64;
  color: #a8e5ff;
}

.queue-status.selesai {
  background: #174b35;
  color: #a5e9bd;
}

.queue-status.batal {
  background: #56302c;
  color: #ffc0b8;
}

.queue-empty {
  text-align: center;
  padding: 30px !important;
  color: #aeb9ca !important;
}

.queue-table-footer {
  margin-top: 16px;
  color: #aeb9ca;
  font-size: 12px;
}

/* RESPONSIVE MODAL DAN TABEL */
@media (max-width: 600px) {
  .queue-modal {
    padding: 27px 20px;
  }

  .queue-progress {
    grid-template-columns: minmax(0, 1fr) 24px minmax(0, 1fr);
    padding: 11px;
  }

  .queue-progress-step {
    gap: 6px;
  }

  .queue-progress-step > span {
    width: 26px;
    height: 26px;
    flex-basis: 26px;
  }

  .queue-progress-step strong {
    font-size: 9px;
  }

  .queue-progress-step small {
    display: none;
  }

  .queue-review {
    grid-template-columns: 1fr;
  }

  .queue-review small {
    text-align: left;
  }

  .queue-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .queue-table-card {
    padding: 12px;
  }
}



/* NAVIGASI ANTARHALAMAN */
.navigation button {
  display: flex;
  align-items: center;
  gap: 12px;
  width: 100%;
  padding: 13px 12px;
  border: 0;
  border-radius: 6px;
  background: transparent;
  color: #dce3ed;
  text-align: left;
  font-size: 13px;
  cursor: pointer;
  transition: 0.3s;
}

.navigation button span {
  width: 20px;
  color: #d5b66f;
  font-size: 17px;
  text-align: center;
}

.navigation button:hover,
.navigation button.active {
  color: #e8ce8e;
  background: rgba(201, 166, 91, 0.14);
  border-left: 3px solid #c9a65b;
}

.empty-state,
.action-panel {
  padding: 32px;
  border: 1px solid rgba(201, 166, 91, 0.55);
  border-radius: 10px;
  background: rgba(9, 20, 38, 0.88);
  color: #e7edf6;
}

.empty-state { text-align: center; }
.empty-state > span,
.action-panel-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 58px;
  height: 58px;
  margin-bottom: 15px;
  border: 1px solid #c9a65b;
  border-radius: 50%;
  color: #e5c77f;
  font-size: 27px;
}

.empty-state h3,
.action-panel h3 { color: #e5c77f; margin: 5px 0 10px; }
.empty-state p,
.action-panel p { color: #cbd3df; line-height: 1.7; }
.empty-state button,
.action-panel button {
  margin-top: 14px;
  padding: 12px 18px;
  border: 1px solid #c9a65b;
  border-radius: 6px;
  background: #c9a65b;
  color: #091426;
  font-weight: bold;
  cursor: pointer;
}
.action-panel { display: flex; align-items: center; gap: 22px; margin-bottom: 20px; }
.action-panel-icon { flex-shrink: 0; margin: 0; }
.action-panel button { margin-top: 5px; }

@media (max-width: 900px) {
  .dashboard { flex-direction: column; }
  .sidebar { width: 100%; min-height: auto; }
  .navigation { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .sidebar-bottom { margin-top: 15px; padding-top: 10px; }
}

@media (max-width: 600px) {
  .main-content { padding: 20px 14px; }
  .topbar { align-items: flex-start; flex-direction: column; }
  .navigation { grid-template-columns: 1fr; }
  .action-panel { align-items: flex-start; flex-direction: column; }
}
</style>
