
<template>
  <div class="register-page">
    <div class="register-card">
      <h1>PANTAU-HUKUM</h1>
      <p class="subtitle">Pendaftaran Akun Pengguna</p>

      <form @submit.prevent="register">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input v-model="nama" type="text" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input v-model="email" type="email" placeholder="Masukkan email" required>
        </div>

        <div class="form-group">
          <label>Nomor Telepon</label>
          <input v-model="telepon" type="tel" placeholder="Masukkan nomor telepon" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input v-model="password" type="password" placeholder="Buat password" required>
        </div>

        <button type="submit">Daftar Akun</button>
      </form>

      <p class="login-link">
        Sudah punya akun?
        <a href="#" @click.prevent="$emit('go-login')">Masuk di sini</a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

defineEmits(['go-login'])

const nama = ref('')
const email = ref('')
const telepon = ref('')
const password = ref('')

function register() {
  alert('Pendaftaran akan dihubungkan ke backend PHP.')
}
</script>

<style scoped>
.register-page {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #eef2f7;
  padding: 20px;
}

.register-card {
  width: 100%;
  max-width: 430px;
  background: white;
  padding: 35px;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,.08);
}

h1 {
  text-align: center;
  color: #17365d;
}

.subtitle {
  text-align: center;
  color: #64748b;
  margin-bottom: 25px;
}

.form-group {
  margin-bottom: 18px;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: bold;
}

input {
  width: 100%;
  padding: 12px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
}

button {
  width: 100%;
  padding: 13px;
  background: #17365d;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.login-link {
  text-align: center;
  margin-top: 22px;
  font-size: 14px;
}

.login-link a {
  color: #17365d;
  font-weight: bold;
}
</style>
