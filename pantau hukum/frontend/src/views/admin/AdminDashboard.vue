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
        <a
          href="#dashboard"
          :class="{ active: halamanAktif === 'dashboard' }"
          @click.prevent="halamanAktif = 'dashboard'"
        >
          <span>⌂</span> Dashboard
        </a>

        <a
          href="#pengguna"
          :class="{ active: halamanAktif === 'pengguna' }"
          @click.prevent="halamanAktif = 'pengguna'"
        >
          <span>♙</span> Data Pengguna
        </a>

        <a
          href="#layanan"
          :class="{ active: halamanAktif === 'layanan' }"
          @click.prevent="halamanAktif = 'layanan'"
        >
          <span>⚖</span> Data Layanan
        </a>

        <a
          href="#perkara"
          :class="{ active: halamanAktif === 'perkara' }"
          @click.prevent="halamanAktif = 'perkara'"
        >
          <span>▣</span> Data Perkara
        </a>

        <a
          href="#antrean"
          :class="{ active: halamanAktif === 'antrean' }"
          @click.prevent="halamanAktif = 'antrean'"
        >
          <span>▦</span> Daftar Layanan
        </a>

        <a
          href="#daftar-sidang"
          :class="{ active: halamanAktif === 'daftar-sidang' }"
          @click.prevent="halamanAktif = 'daftar-sidang'"
        >
          <span>▧</span> Daftar Sidang
        </a>


        <a
          href="#jadwal"
          :class="{ active: halamanAktif === 'jadwal' }"
          @click.prevent="halamanAktif = 'jadwal'"
        >
          <span>▦</span> Jadwal Sidang
        </a>

        <a
          href="#notifikasi"
          :class="{ active: halamanAktif === 'notifikasi' }"
          @click.prevent="halamanAktif = 'notifikasi'"
        >
          <span>♧</span> Notifikasi
        </a>

        <a
          href="#laporan"
          :class="{ active: halamanAktif === 'laporan' }"
          @click.prevent="halamanAktif = 'laporan'"
        >
          <span>▧</span> Laporan
        </a>
      </nav>

      <div class="sidebar-bottom">
        <button class="logout-button" @click="$emit('logout')">
          <span>↪</span> Keluar
        </button>
      </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content" id="dashboard">

      <!-- DASHBOARD ADMIN -->
      <template v-if="halamanAktif === 'dashboard'">

        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Dashboard Admin</h1>
            <p class="welcome-user">
              Selamat datang,
              <strong>{{ namaAdmin }}</strong>!
            </p>
          </div>

          <!-- TOMBOL REFRESH DASHBOARD -->
        <button
          type="button"
          class="refresh-dashboard-button"
          @click="muatDashboard"
          :disabled="sedangMemuatDashboard"
        >
          <span>{{ sedangMemuatDashboard ? '⟳' : '↻' }}</span>
          {{ sedangMemuatDashboard ? 'Memuat...' : 'Refresh Dashboard' }}
        </button>


          <!-- MENU PROFIL -->
          <div class="profile-menu-wrapper">
            <button
              type="button"
              class="user-profile"
              @click="menuProfilTerbuka = !menuProfilTerbuka"
            >
              <div class="profile-icon">
                <img
                  v-if="fotoProfil"
                  :src="fotoProfil"
                  alt="Foto profil Admin"
                  @error="fotoProfil = ''"
                />
                <span v-else>{{ inisialAdmin }}</span>
              </div>

              <div class="profile-information">
                <strong>{{ namaAdmin }}</strong>
                <small>Administrator</small>
              </div>

              <span class="profile-arrow">
                {{ menuProfilTerbuka ? '⌃' : '⌄' }}
              </span>
            </button>

            <div
              v-if="menuProfilTerbuka"
              class="profile-dropdown"
            >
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

        <!-- WELCOME BANNER -->
        <section class="welcome-banner">
          <div class="banner-content">
            <span class="banner-label">
              PORTAL LAYANAN HUKUM DIGITAL
            </span>

            <h2>Selamat Datang di PANTAU-HUKUM</h2>

            <p>
              Kelola layanan hukum, data pengguna, antrean,
              perkara, dan jadwal sidang melalui satu aplikasi
              yang terintegrasi.
            </p>
          </div>

          <div class="banner-decoration">⚖</div>
        </section>

        <!-- STATISTIK -->
        <section class="section">
          <div class="section-heading">
            <h2>Ringkasan Aktivitas</h2>
            <p>Informasi keseluruhan aktivitas layanan hukum.</p>
          </div>

          <div class="stats">
            <div class="stat-card">
              <div class="stat-icon">♙</div>
              <div>
                <p>Total Pengguna</p>
                <h3>{{ statistik.total_pengguna }}</h3>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-icon">▤</div>
              <div>
                <p>Antrean Hari Ini</p>
                <h3>{{ statistik.antrean_hari_ini }}</h3>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-icon">⚖</div>
              <div>
                <p>Perkara Aktif</p>
                <h3>{{ statistik.perkara_aktif }}</h3>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-icon">▦</div>
              <div>
                <p>Jadwal Sidang</p>
                <h3>{{ statistik.jadwal_sidang }}</h3>
              </div>
            </div>
          </div>
        </section>

        <!-- LAYANAN UTAMA -->
        <section class="section">
          <div class="section-heading">
            <h2>Menu Pengelolaan</h2>
            <p>Pilih bagian administrasi yang ingin dikelola.</p>
          </div>

          <div class="services">
            <div class="service-card">
              <div class="service-icon">♙</div>
              <h3>Data Pengguna</h3>
              <p>
                Informasi dan pengelolaan akun pengguna
                yang terdaftar di dalam sistem.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'pengguna'"
              >
                Kelola Pengguna
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">⚖</div>
              <h3>Data Layanan</h3>
              <p>
                Kelola informasi layanan hukum yang
                tersedia untuk masyarakat.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'layanan'"
              >
                Kelola Layanan
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">▤</div>
              <h3>Daftar Layanan</h3>
              <p>
                Pantau antrean dan aktivitas pendaftaran
                layanan hukum.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'antrean'"
              >
                Kelola Daftar Layanan
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">▣</div>
              <h3>Data Perkara</h3>
              <p>
                Pantau perkembangan dan pembaruan
                status perkara pengguna.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'perkara'"
              >
                Kelola Perkara
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">▧</div>
              <h3>Daftar Sidang</h3>
              <p>
                Tinjau permohonan jadwal sidang dari pengguna
                dan tetapkan jadwalnya.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'daftar-sidang'"
              >
                Kelola Permohonan
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">▦</div>
              <h3>Jadwal Sidang</h3>
              <p>
                Atur dan perbarui informasi jadwal
                persidangan.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'jadwal'"
              >
                Kelola Jadwal
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">♧</div>
              <h3>Notifikasi</h3>
              <p>
                Informasikan pembaruan layanan dan
                jadwal kepada pengguna.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'notifikasi'"
              >
                Kelola Notifikasi
              </button>
            </div>

            <div class="service-card">
              <div class="service-icon">▧</div>
              <h3>Laporan</h3>
              <p>
                Tinjau ringkasan operasional dan unduh data sesuai periode.
              </p>
              <button
                type="button"
                @click="halamanAktif = 'laporan'"
              >
                Lihat Laporan
              </button>
            </div>
          </div>
        </section>

        <!-- INFORMASI ADMIN -->
        <section class="history-section">
          <div>
            <h2>Pusat Administrasi</h2>
            <p>
              Gunakan panel Admin untuk memantau dan
              mengelola aktivitas layanan hukum PANTAU-HUKUM.
            </p>
          </div>

          <span class="history-icon">⚖</span>
        </section>
      </template>

      <!-- HALAMAN LAYANAN -->
      <template v-else-if="halamanAktif === 'layanan'">
        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Data Layanan</h1>
            <p class="welcome-user">
              Kelola informasi layanan hukum.
            </p>
          </div>

          <button
            type="button"
            class="back-button"
            @click="halamanAktif = 'dashboard'"
          >
            ← Dashboard
          </button>
        </header>

        <DataLayanan />
      </template>

            <!-- HALAMAN DATA PENGGUNA -->
      <template v-else-if="halamanAktif === 'pengguna'">
        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Data Pengguna</h1>
            <p class="welcome-user">
              Lihat dan pantau akun pengguna yang terdaftar.
            </p>
          </div>

          <button
            type="button"
            class="back-button"
            @click="halamanAktif = 'dashboard'"
          >
            ← Dashboard
          </button>
        </header>

        <DataPengguna />
      </template>


    <!-- HALAMAN DATA PERKARA -->
    <template v-else-if="halamanAktif === 'perkara'">
      <header class="topbar">
        <div>
          <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
          <h1>Data Perkara</h1>
          <p class="welcome-user">
            Kelola dan pantau data perkara pengguna.
          </p>
        </div>

        <button
          type="button"
          class="back-button"
          @click="halamanAktif = 'dashboard'"
        >
          ← Dashboard
        </button>
      </header>

      <DataPerkara />
    </template>

      <!-- HALAMAN DAFTAR LAYANAN -->
      <template v-else-if="halamanAktif === 'antrean'">
    <header class="topbar">
      <div>
        <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
        <h1>Daftar Layanan</h1>
        <p class="welcome-user">
          Kelola pendaftaran layanan dan status antrean pengguna.
        </p>
      </div>
      <button
        type="button"
        class="back-button"
        @click="halamanAktif = 'dashboard'"
      >
        ← Dashboard
      </button>
    </header>

    <DaftarLayanan />
  </template>

      <!-- HALAMAN DAFTAR SIDANG -->
      <template v-else-if="halamanAktif === 'daftar-sidang'">
        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Daftar Sidang</h1>
            <p class="welcome-user">Tinjau permohonan dan tetapkan jadwal sidang.</p>
          </div>
          <button
            type="button"
            class="back-button"
            @click="halamanAktif = 'dashboard'"
          >
            ← Dashboard
          </button>
        </header>
        <DaftarSidang />
      </template>

      <!-- HALAMAN JADWAL SIDANG -->
      <template v-else-if="halamanAktif === 'jadwal'">
        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Jadwal Sidang</h1>
            <p class="welcome-user">Atur jadwal persidangan perkara.</p>
          </div>
          <button
            type="button"
            class="back-button"
            @click="halamanAktif = 'dashboard'"
          >
            ← Dashboard
          </button>
        </header>
        <JadwalSidang />
      </template>

      <!-- HALAMAN NOTIFIKASI -->
      <template v-else-if="halamanAktif === 'notifikasi'">
        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Notifikasi</h1>
            <p class="welcome-user">Kelola pesan untuk pengguna.</p>
          </div>
          <button
            type="button"
            class="back-button"
            @click="halamanAktif = 'dashboard'"
          >
            ← Dashboard
          </button>
        </header>
        <Notifikasi />
      </template>

      <!-- HALAMAN LAPORAN -->
      <template v-else-if="halamanAktif === 'laporan'">
        <header class="topbar">
          <div>
            <p class="breadcrumb">PANTAU-HUKUM / ADMIN</p>
            <h1>Laporan</h1>
            <p class="welcome-user">Tinjau dan ekspor ringkasan operasional.</p>
          </div>
          <button
            type="button"
            class="back-button"
            @click="halamanAktif = 'dashboard'"
          >
            ← Dashboard
          </button>
        </header>
        <Laporan />
      </template>

      <!-- MODAL PENGATURAN AKUN -->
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
          >
            ×
          </button>

          <span class="setting-label">PENGATURAN AKUN</span>
          <h2>
            {{ modeEdit ? 'Edit Profil Admin' : 'Pengaturan Profil Admin' }}
          </h2>

          <!-- FOTO PROFIL -->
          <div class="setting-avatar">
            <img
              v-if="fotoPreview || fotoProfil"
              :src="fotoPreview || fotoProfil"
              alt="Foto profil Admin"
            />
            <span v-else>{{ inisialAdmin }}</span>
          </div>

          <!-- MODE BACA -->
          <div v-if="!modeEdit">
            <div class="setting-information">
              <label>Nama Lengkap</label>
              <div>{{ profil.nama_lengkap || namaAdmin }}</div>

              <label>Email</label>
              <div>{{ profil.email || 'Belum tersedia' }}</div>

              <label>Nomor Telepon</label>
              <div>
                {{ profil.nomor_telepon || 'Belum tersedia' }}
              </div>
            </div>

            <p class="setting-note">
              Informasi profil Admin ditampilkan dalam mode baca.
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

          <!-- MODE EDIT -->
          <form v-else @submit.prevent="simpanProfil">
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
              <small>
                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
              </small>
            </div>

            <p
              v-if="pesanProfil"
              :class="['form-message', statusProfil]"
            >
              {{ pesanProfil }}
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
                :disabled="sedangSimpanProfil"
              >
                {{
                  sedangSimpanProfil
                    ? 'Menyimpan...'
                    : 'Simpan Perubahan'
                }}
              </button>
            </div>
          </form>

          <!-- KEAMANAN AKUN -->
          <div class="password-section">
            <div class="password-heading">
              <h3>Keamanan Akun</h3>
              <p>
                Ubah password untuk menjaga keamanan akun Admin.
              </p>
            </div>

            <form
              class="password-form"
              @submit.prevent="simpanPassword"
            >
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

              <p
                v-if="pesanPassword"
                :class="['form-message', statusPassword]"
              >
                {{ pesanPassword }}
              </p>

              <button
                type="submit"
                class="save-password-button"
                :disabled="sedangSimpanPassword"
              >
                {{
                  sedangSimpanPassword
                    ? 'Memperbarui Password...'
                    : 'Ubah Password'
                }}
              </button>
            </form>
          </div>
        </div>
      </div>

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
import {
  ref,
  computed,
  onMounted,
  onBeforeUnmount
} from 'vue'

import { apiRequest } from '../../services/api'

import DataLayanan from './DataLayanan.vue'
import DataPengguna from './DataPengguna.vue'
import DataPerkara from './DataPerkara.vue'
import DaftarLayanan from './DaftarLayanan.vue'
import DaftarSidang from './DaftarSidang.vue'
import JadwalSidang from './JadwalSidang.vue'
import Notifikasi from './Notifikasi.vue'
import Laporan from './Laporan.vue'

defineEmits(['logout'])

// HALAMAN
const halamanAktif = ref('dashboard')

// DATA ADMIN
const namaAdmin = ref('Admin')
const pesanError = ref('')

// STATUS REFRESH DASHBOARD
const sedangMemuatDashboard = ref(false)

const profil = ref({
  id_user: null,
  nama_lengkap: '',
  email: '',
  nomor_telepon: '',
  foto_profil: ''
})

// STATISTIK
const statistik = ref({
  total_pengguna: 0,
  antrean_hari_ini: 0,
  perkara_aktif: 0,
  jadwal_sidang: 0
})

// MENU PROFIL DAN PENGATURAN
const menuProfilTerbuka = ref(false)
const pengaturanTerbuka = ref(false)
const modeEdit = ref(false)

// FORM PROFIL
const formProfil = ref({
  nama_lengkap: '',
  email: '',
  nomor_telepon: ''
})

// FOTO
const fotoProfil = ref('')
const fotoPreview = ref('')
const fileFoto = ref(null)

// STATUS PROFIL
const pesanProfil = ref('')
const statusProfil = ref('')
const sedangSimpanProfil = ref(false)

// FORM PASSWORD
const formPassword = ref({
  password_lama: '',
  password_baru: '',
  konfirmasi_password: ''
})

const pesanPassword = ref('')
const statusPassword = ref('')
const sedangSimpanPassword = ref(false)

// INISIAL ADMIN
const inisialAdmin = computed(() => {
  const nama =
    profil.value.nama_lengkap ||
    namaAdmin.value ||
    'Admin'

  return nama.trim().charAt(0).toUpperCase()
})

// URL FOTO PROFIL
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

// MEMBERSIHKAN PREVIEW FOTO SEMENTARA
function hapusPreviewSementara() {
  if (fotoPreview.value?.startsWith('blob:')) {
    URL.revokeObjectURL(fotoPreview.value)
  }

  fotoPreview.value = ''
}

// MENGISI DATA PROFIL
function isiFormProfil(data) {
  profil.value = {
    ...profil.value,
    ...data
  }

  namaAdmin.value =
    data.nama_lengkap || namaAdmin.value

  formProfil.value = {
    nama_lengkap: data.nama_lengkap || '',
    email: data.email || '',
    nomor_telepon: data.nomor_telepon || ''
  }

  fotoProfil.value = urlFotoProfil(data.foto_profil)
}

// MENGAMBIL PROFIL
async function muatProfil() {
  const hasil = await apiRequest('profile.php')

  if (hasil.status !== 'success' || !hasil.data) {
    throw new Error(
      hasil.pesan || 'Data profil Admin gagal dimuat.'
    )
  }

  isiFormProfil(hasil.data)
}

// MEMUAT DASHBOARD DAN STATISTIK
async function muatDashboard() {
  if (sedangMemuatDashboard.value) return

  sedangMemuatDashboard.value = true
  pesanError.value = ''

  try {
    // MEMUAT DATA ADMIN
    const hasilAdmin = await apiRequest('admin.php')

    if (
      hasilAdmin.status === 'success' &&
      hasilAdmin.data?.nama_lengkap
    ) {
      namaAdmin.value = hasilAdmin.data.nama_lengkap
    }

    // MEMUAT STATISTIK DASHBOARD
    const hasilStatistik = await apiRequest('dashboard.php')

    if (
      hasilStatistik.status === 'success' &&
      hasilStatistik.data
    ) {
      statistik.value = {
        total_pengguna:
          hasilStatistik.data.total_pengguna ?? 0,

        antrean_hari_ini:
          hasilStatistik.data.antrean_hari_ini ?? 0,

        perkara_aktif:
          hasilStatistik.data.perkara_aktif ?? 0,

        jadwal_sidang:
          hasilStatistik.data.jadwal_sidang ?? 0
      }
    } else {
      throw new Error(
        hasilStatistik.pesan ||
        'Data statistik dashboard gagal dimuat.'
      )
    }

  } catch (error) {
    pesanError.value =
      error.message || 'Gagal memperbarui dashboard.'

  } finally {
    sedangMemuatDashboard.value = false
  }
}

// MEMBUKA PENGATURAN
function bukaPengaturan() {
  menuProfilTerbuka.value = false
  pengaturanTerbuka.value = true
  modeEdit.value = false

  pesanProfil.value = ''
  statusProfil.value = ''
  pesanPassword.value = ''
  statusPassword.value = ''

  fotoPreview.value = fotoProfil.value
}

// MULAI EDIT PROFIL
function mulaiEditProfil() {
  formProfil.value = {
    nama_lengkap: profil.value.nama_lengkap || '',
    email: profil.value.email || '',
    nomor_telepon: profil.value.nomor_telepon || ''
  }

  fileFoto.value = null
  fotoPreview.value = fotoProfil.value

  modeEdit.value = true
  pesanProfil.value = ''
  statusProfil.value = ''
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
    pesanProfil.value =
      'Format foto harus JPG, PNG, atau WEBP.'

    statusProfil.value = 'error'
    event.target.value = ''
    return
  }

  if (file.size > 2 * 1024 * 1024) {
    pesanProfil.value =
      'Ukuran foto maksimal 2 MB.'

    statusProfil.value = 'error'
    event.target.value = ''
    return
  }

  hapusPreviewSementara()

  fileFoto.value = file
  fotoPreview.value = URL.createObjectURL(file)

  pesanProfil.value = ''
  statusProfil.value = ''
}

// MEMBATALKAN EDIT
function batalEditProfil() {
  hapusPreviewSementara()

  fileFoto.value = null
  fotoPreview.value = fotoProfil.value
  modeEdit.value = false

  pesanProfil.value = ''
  statusProfil.value = ''
}

// MENUTUP PENGATURAN
function tutupPengaturan() {
  hapusPreviewSementara()

  pengaturanTerbuka.value = false
  modeEdit.value = false

  fileFoto.value = null
  fotoPreview.value = fotoProfil.value

  pesanProfil.value = ''
  statusProfil.value = ''
  pesanPassword.value = ''
  statusPassword.value = ''

  formPassword.value = {
    password_lama: '',
    password_baru: '',
    konfirmasi_password: ''
  }
}

// SIMPAN PROFIL
async function simpanProfil() {
  if (sedangSimpanProfil.value) return

  pesanProfil.value = ''
  statusProfil.value = ''

  if (
    !formProfil.value.nama_lengkap.trim() ||
    !formProfil.value.email.trim()
  ) {
    pesanProfil.value = 'Nama dan email wajib diisi.'
    statusProfil.value = 'error'
    return
  }

  sedangSimpanProfil.value = true

  try {
    const dataForm = new FormData()

    dataForm.append(
      'nama_lengkap',
      formProfil.value.nama_lengkap.trim()
    )

    dataForm.append(
      'email',
      formProfil.value.email.trim()
    )

    dataForm.append(
      'nomor_telepon',
      formProfil.value.nomor_telepon.trim()
    )

    if (fileFoto.value) {
      dataForm.append('foto_profil', fileFoto.value)
    }

    const hasil = await apiRequest('update-profile.php', {
      method: 'POST',
      body: dataForm
    })

    if (hasil.status !== 'success' || !hasil.data) {
      throw new Error(
        hasil.pesan || 'Profil gagal diperbarui.'
      )
    }

    isiFormProfil(hasil.data)

    hapusPreviewSementara()
    fileFoto.value = null

    fotoPreview.value = fotoProfil.value
    modeEdit.value = false

    pesanProfil.value =
      hasil.pesan || 'Profil berhasil diperbarui.'

    statusProfil.value = 'success'

  } catch (error) {
    pesanProfil.value =
      error.message || 'Terjadi kesalahan saat menyimpan profil.'

    statusProfil.value = 'error'

  } finally {
    sedangSimpanProfil.value = false
  }
}

// UBAH PASSWORD
async function simpanPassword() {
  if (sedangSimpanPassword.value) return

  pesanPassword.value = ''
  statusPassword.value = ''

  if (formPassword.value.password_baru.length < 8) {
    pesanPassword.value =
      'Password baru minimal 8 karakter.'

    statusPassword.value = 'error'
    return
  }

  if (
    formPassword.value.password_baru !==
    formPassword.value.konfirmasi_password
  ) {
    pesanPassword.value =
      'Konfirmasi password baru tidak cocok.'

    statusPassword.value = 'error'
    return
  }

  if (
    formPassword.value.password_lama ===
    formPassword.value.password_baru
  ) {
    pesanPassword.value =
      'Password baru harus berbeda dari password lama.'

    statusPassword.value = 'error'
    return
  }

  sedangSimpanPassword.value = true

  try {
    const hasil = await apiRequest('change-password.php', {
      method: 'POST',
      body: JSON.stringify(formPassword.value)
    })

    if (hasil.status !== 'success') {
      throw new Error(
        hasil.pesan || 'Password gagal diperbarui.'
      )
    }

    pesanPassword.value =
      hasil.pesan || 'Password berhasil diperbarui.'

    statusPassword.value = 'success'

    formPassword.value = {
      password_lama: '',
      password_baru: '',
      konfirmasi_password: ''
    }

  } catch (error) {
    pesanPassword.value =
      error.message || 'Terjadi kesalahan saat mengubah password.'

    statusPassword.value = 'error'

  } finally {
    sedangSimpanPassword.value = false
  }
}

// SAAT KOMPONEN DIMUAT
onMounted(async () => {
  await muatDashboard()

  try {
    await muatProfil()
  } catch (error) {
    pesanError.value = error.message
  }
})

// MEMBERSIHKAN PREVIEW SAAT KOMPONEN DITUTUP
onBeforeUnmount(() => {
  hapusPreviewSementara()
})
</script>


<style scoped>
/* BACKGROUND UTAMA */
.dashboard {
  min-height: 100vh;
  display: flex;
  background-color: #050d1c;

  /* PERBAIKAN: FOLDER image, BUKAN images */
  background-image:
    linear-gradient(
      rgba(5, 13, 28, 0.58),
      rgba(5, 13, 28, 0.72)
    ),
    url('/image/background-admin.jpg');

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
  background: rgba(9, 20, 38, 0.94);
  color: white;
  border-right: 1px solid #a8894c;
  backdrop-filter: blur(10px);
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
  background: linear-gradient(
    90deg,
    #8c6a2d,
    #f5dc91,
    #9b783b
  );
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

.navigation a.menu-disabled {
  opacity: 0.65;
  cursor: default;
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
  background: transparent;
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
  background: rgba(9, 20, 38, 0.85);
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


/* REFRESH DASHBOARD */
.refresh-dashboard-button {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 17px;
  border: 1px solid #c9a65b;
  border-radius: 7px;
  background: linear-gradient(135deg, #c99a3c, #93651f);
  color: white;
  font-size: 12px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
  white-space: nowrap;
}

.refresh-dashboard-button span {
  font-size: 17px;
}

.refresh-dashboard-button:hover:not(:disabled) {
  background: linear-gradient(135deg, #e5c36b, #c99a3c);
  color: #091426;
  transform: translateY(-2px);
}

.refresh-dashboard-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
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

/* TOMBOL EDIT */
.edit-profile-button {
  width: 100%;
  padding: 13px;
  margin-top: 15px;
  border: 1px solid #c9a65b;
  border-radius: 6px;
  background: #10243e;
  color: #e5c77f;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.edit-profile-button:hover {
  background: #c9a65b;
  color: #091426;
}

/* FORM */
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

.form-message {
  font-size: 12px;
  line-height: 1.6;
}

.form-message.success {
  color: #69d5a0;
}

.form-message.error {
  color: #ffb4b4;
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

/* KEAMANAN AKUN */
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
  background: rgba(9, 20, 38, 0.78);
  color: white;
  backdrop-filter: blur(8px);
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
  background: rgba(9, 20, 38, 0.82);
  border: 1px solid #a8894c;
  border-bottom: 3px solid #c9a65b;
  backdrop-filter: blur(8px);
}

.stat-icon {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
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
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 20px;
}

.service-card {
  display: flex;
  flex-direction: column;
  padding: 25px;
  border: 1px solid #a8894c;
  border-radius: 9px;
  background: rgba(9, 20, 38, 0.82);
  backdrop-filter: blur(8px);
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
  flex: 1;
  min-height: 45px;
  color: #dce3ed;
  font-size: 13px;
  line-height: 1.7;
}

.service-card button {
  align-self: flex-start;
  padding: 11px 17px;
  margin-top: 10px;
  border: 1px solid #c9a65b;
  border-radius: 5px;
  background: #10243e;
  color: #e5c77f;
  font-size: 12px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.service-card button:not(:disabled):hover {
  background: #c9a65b;
  color: #091426;
}

.service-card button:disabled {
  cursor: not-allowed;
  opacity: 0.65;
}

/* INFORMASI ADMIN */
.history-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px;
  margin-bottom: 30px;
  background: rgba(9, 20, 38, 0.82);
  border: 1px solid #a8894c;
  border-left: 4px solid #c9a65b;
  border-radius: 8px;
  backdrop-filter: blur(8px);
}

.history-icon {
  font-size: 35px;
  color: #e5c77f;
}

/* TOMBOL KEMBALI */
.back-button {
  padding: 11px 17px;
  border: 1px solid #c9a65b;
  border-radius: 6px;
  background: #10243e;
  color: #e5c77f;
  cursor: pointer;
}

.back-button:hover {
  background: #c9a65b;
  color: #091426;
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
    background-position: center top;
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
</style>
