
<template>
  <div class="register-page">
    <div class="register-card">

      <!-- LOGO -->
      <div class="logo">
        <h1>PANTAU<span>-HUKUM</span></h1>
        <p>PORTAL LAYANAN HUKUM</p>
      </div>

      <div class="gold-line"></div>

      <!-- JUDUL -->
      <h2>Pendaftaran Akun</h2>
      <p class="subtitle">
        Buat akun untuk mengakses layanan hukum digital.
      </p>

      <!-- FORM REGISTER -->
      <form @submit.prevent="register">

        <div class="form-group">
          <label for="nama">Nama Lengkap</label>
          <input
            id="nama"
            v-model="nama"
            type="text"
            placeholder="Masukkan nama lengkap"
            required
          >
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input
            id="email"
            v-model="email"
            type="email"
            placeholder="Masukkan email"
            required
          >
        </div>

        <div class="form-group">
          <label for="telepon">Nomor Telepon</label>
          <input
            id="telepon"
            v-model="telepon"
            type="tel"
            placeholder="Masukkan nomor telepon"
            required
          >
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            id="password"
            v-model="password"
            type="password"
            placeholder="Buat password minimal 8 karakter"
            minlength="8"
            required
          >
        </div>

        <!-- PESAN ERROR -->
        <p v-if="pesanError" class="pesan-error">
          {{ pesanError }}
        </p>

        <!-- PESAN BERHASIL -->
        <p v-if="pesanSukses" class="pesan-sukses">
          {{ pesanSukses }}
        </p>

        <!-- TOMBOL DAFTAR -->
        <button
          type="submit"
          class="register-button"
          :disabled="sedangDaftar"
        >
          {{ sedangDaftar ? 'SEDANG MEMPROSES...' : 'DAFTAR AKUN' }}
        </button>

      </form>

      <!-- LINK LOGIN -->
      <p class="login-link">
        Sudah punya akun?
        <a href="#" @click.prevent="emit('go-login')">
          Masuk di sini
        </a>
      </p>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { apiRequest } from '../services/api'

const emit = defineEmits(['go-login'])

const nama = ref('')
const email = ref('')
const telepon = ref('')
const password = ref('')

const pesanError = ref('')
const pesanSukses = ref('')
const sedangDaftar = ref(false)

async function register() {
  pesanError.value = ''
  pesanSukses.value = ''

  sedangDaftar.value = true

  try {
    const hasil = await apiRequest('register.php', {
      method: 'POST',
      body: JSON.stringify({
        nama_lengkap: nama.value,
        email: email.value,
        nomor_telepon: telepon.value,
        password: password.value
      })
    })

    // Notifikasi registrasi berhasil
    window.alert('REGISTRASI BERHASIL! Silakan login menggunakan akun Anda.')

    // Bersihkan formulir
    nama.value = ''
    email.value = ''
    telepon.value = ''
    password.value = ''

    // Arahkan ke tampilan LOGIN
    emit('go-login')

  } catch (error) {
    pesanError.value = error.message

  } finally {
    sedangDaftar.value = false
  }
}
</script>

<style scoped>
/* BACKGROUND REGISTER */
.register-page {
  min-height: 100vh;
  box-sizing: border-box;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 35px 20px;

  background:
    linear-gradient(
      rgba(5, 13, 28, 0.78),
      rgba(5, 13, 28, 0.88)
    ),
    url('/image/background-tengah.jpg');

  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

/* KARTU REGISTER */
.register-card {
  position: relative;
  width: 100%;
  max-width: 470px;
  box-sizing: border-box;
  padding: 38px;

  border: 1px solid #a8894c;
  border-radius: 12px;

  background: #101c30;
  color: white;

  box-shadow: 0 15px 50px rgba(0, 0, 0, 0.45);
}

/* LOGO */
.logo {
  text-align: center;
}

.logo h1 {
  color: #ffffff;
  font-size: 27px;
  letter-spacing: 1px;
  margin: 0;
}

.logo h1 span {
  color: #c9a65b;
}

.logo p {
  color: #c9a65b;
  font-size: 10px;
  letter-spacing: 3px;
  margin-top: 7px;
}

/* GARIS EMAS */
.gold-line {
  width: 75px;
  height: 2px;
  margin: 23px auto;

  background: linear-gradient(
    90deg,
    #8c6a2d,
    #f5dc91,
    #9b783b
  );
}

/* JUDUL */
.register-card h2 {
  text-align: center;
  color: #d8bd7b;
  font-size: 23px;
  margin-bottom: 8px;
}

.subtitle {
  text-align: center;
  color: #c0c7d2;
  font-size: 14px;
  margin-bottom: 27px;
}

/* FORM */
.form-group {
  margin-bottom: 19px;
}

.form-group label {
  display: block;
  color: #d8bd7b;
  font-weight: 600;
  margin-bottom: 8px;
  font-size: 14px;
}

.form-group input {
  box-sizing: border-box;
  width: 100%;
  padding: 13px;

  border: 1px solid #526078;
  border-radius: 6px;

  background: #182740;
  color: white;

  outline: none;
  font-size: 14px;
}

.form-group input:focus {
  border-color: #c9a65b;
  box-shadow: 0 0 0 2px rgba(201, 166, 91, 0.12);
}

.form-group input::placeholder {
  color: #9aa5b5;
}

/* PESAN ERROR */
.pesan-error {
  color: #ff7777;
  text-align: center;
  font-size: 13px;
  margin: 12px 0;
}

/* PESAN BERHASIL */
.pesan-sukses {
  color: #d8bd7b;
  text-align: center;
  font-size: 14px;
  margin: 12px 0;
}

/* TOMBOL DAFTAR */
.register-button {
  width: 100%;
  padding: 14px;
  margin-top: 8px;

  border: 1px solid #e1c477;
  border-radius: 6px;

  background: linear-gradient(
    135deg,
    #927039,
    #e2c77f,
    #a17d3c
  );

  color: #101827;
  font-weight: bold;
  letter-spacing: 1px;
  cursor: pointer;

  transition: 0.3s;
}

.register-button:hover:not(:disabled) {
  filter: brightness(1.1);
  transform: translateY(-1px);
}

.register-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* LINK LOGIN */
.login-link {
  text-align: center;
  margin-top: 24px;
  color: #c0c7d2;
  font-size: 14px;
}

.login-link a {
  color: #d8bd7b;
  font-weight: bold;
  text-decoration: none;
}

.login-link a:hover {
  text-decoration: underline;
}

/* RESPONSIVE */
@media (max-width: 500px) {
  .register-card {
    padding: 30px 22px;
  }

  .logo h1 {
    font-size: 23px;
  }

  .register-page {
    background-attachment: scroll;
  }
}
</style>
