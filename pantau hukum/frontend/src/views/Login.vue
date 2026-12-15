
<template>
  <div class="login-overlay" @click.self="emit('go-home')">
    <h1 style="color: white; position: absolute; top: 20px;">
    </h1>
    <div class="login-card">
      <button
        type="button"
        class="close-button"
        @click="emit('go-home')"
        aria-label="Tutup login"
      >
        &times;
      </button>

      <div class="logo">
        <h1>PANTAU<span>-HUKUM</span></h1>
        <p>PORTAL LAYANAN HUKUM</p>
      </div>

      <div class="gold-line"></div>

      <h2>Masuk ke Akun</h2>
      <p class="description">
        Silakan masuk untuk mengakses layanan hukum.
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

        <button
          type="submit"
          class="login-button"
          :disabled="sedangLogin"
        >
          {{ sedangLogin ? 'Memproses...' : 'MASUK' }}
        </button>
      </form>

      <p class="register">
        Belum punya akun?
        <a href="#" @click.prevent="emit('go-register')">
          Daftar sekarang
        </a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { apiRequest } from '../services/api'

const emit = defineEmits([
  'go-register',
  'login-success',
  'go-home'
])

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
.login-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
  background: rgba(5, 13, 28, 0.88);
  backdrop-filter: blur(7px);
}

.login-card {
  position: relative;
  width: 100%;
  max-width: 440px;
  padding: 38px;
  border: 1px solid #b99a55;
  border-radius: 12px;
  background: #101c30;
  box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
  color: #fff;
}

.close-button {
  position: absolute;
  top: 12px;
  right: 17px;
  border: none;
  background: transparent;
  color: #c9ad70;
  font-size: 30px;
  cursor: pointer;
}

.logo {
  text-align: center;
}

.logo h1 {
  color: #fff;
  font-size: 25px;
  letter-spacing: 1px;
}

.logo h1 span {
  color: #c9a65b;
}

.logo p {
  color: #c9a65b;
  font-size: 10px;
  letter-spacing: 3px;
  margin-top: 5px;
}

.gold-line {
  width: 75px;
  height: 2px;
  margin: 22px auto;
  background: linear-gradient(
    90deg,
    #8c6a2d,
    #f5dc91,
    #9b783b
  );
}

.login-card h2 {
  color: #d8bd7b;
  text-align: center;
  margin-bottom: 9px;
}

.description {
  color: #c0c7d2;
  text-align: center;
  font-size: 14px;
  margin-bottom: 25px;
}

.form-group {
  margin: 18px 0;
}

.form-group label {
  display: block;
  color: #d8bd7b;
  font-weight: 600;
  margin-bottom: 8px;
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
}

.form-group input:focus {
  border-color: #c9a65b;
}

.form-group input::placeholder {
  color: #9aa5b5;
}

.login-button {
  width: 100%;
  padding: 14px;
  margin-top: 10px;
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
}

.login-button:hover {
  filter: brightness(1.1);
}

.login-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  color: #ff8585;
  font-size: 14px;
  margin-bottom: 12px;
}

.register {
  text-align: center;
  margin-top: 23px;
  color: #c0c7d2;
  font-size: 14px;
}

.register a {
  color: #d8bd7b;
  font-weight: bold;
  text-decoration: none;
}

.register a:hover {
  text-decoration: underline;
}

@media (max-width: 480px) {
  .login-card {
    padding: 30px 22px;
  }
}
</style>
