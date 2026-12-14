
<template>
  <div class="login-page">
    <div class="login-card">
      <h1>PANTAU-HUKUM</h1>
      <p class="subtitle">
        Platform Antrean & Tau Status Layanan Hukum
      </p>

      <h2>Masuk ke Akun</h2>
      <p class="description">
        Silakan masuk untuk mengakses layanan.
      </p>

      <form @submit.prevent="login">
        <div class="form-group">
          <label for="email">Email</label>
          <input
            id="email"
            type="email"
            v-model="email"
            placeholder="Masukkan email"
            required
          />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            id="password"
            type="password"
            v-model="password"
            placeholder="Masukkan password"
            required
          />
        </div>

        <p v-if="pesanError" class="error">
          {{ pesanError }}
        </p>

        <button type="submit" :disabled="sedangLogin">
          {{ sedangLogin ? 'Memproses...' : 'Masuk' }}
        </button>
      </form>

      <p class="register">
        Belum punya akun?
        <a href="#" @click.prevent="$emit('go-register')">
          Daftar sekarang
        </a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { apiRequest } from '../services/api'

const emit = defineEmits(['go-register', 'login-success'])

const email = ref('')
const password = ref('')
const pesanError = ref('')
const sedangLogin = ref(false)

async function login() {
  pesanError.value = ''
  sedangLogin.value = true

  try {
    const hasil = await apiRequest('login.php', {
      method: 'POST',
      body: JSON.stringify({
        email: email.value,
        password: password.value
      })
    })

    emit('login-success', hasil.data)

  } catch (error) {
    pesanError.value = error.message

  } finally {
    sedangLogin.value = false
  }
}
</script>

<style scoped>
.login-page {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #eef2f7;
  padding: 20px;
}

.login-card {
  width: 100%;
  max-width: 430px;
  background: white;
  padding: 35px;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}

.login-card h1 {
  color: #17365d;
  text-align: center;
  margin-bottom: 8px;
}

.subtitle,
.description {
  color: #64748b;
  text-align: center;
  font-size: 14px;
}

.login-card h2 {
  margin-top: 30px;
  color: #17365d;
}

.form-group {
  margin: 18px 0;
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

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  color: #dc2626;
  font-size: 14px;
  margin-bottom: 12px;
}

.register {
  text-align: center;
  margin-top: 22px;
  font-size: 14px;
}

.register a {
  color: #17365d;
  font-weight: bold;
}
</style>
