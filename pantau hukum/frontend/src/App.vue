<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'

import { apiRequest } from './services/api'
import Home from './views/Home.vue'
import LoginView from './views/Login.vue'
import RegisterView from './views/Register.vue'
import AdminDashboard from './views/admin/AdminDashboard.vue'
import PenggunaDashboard from './views/pengguna/PenggunaDashboard.vue'

function halamanDariHash() {
  const halaman = window.location.hash.replace(/^#\/?/, '')

  if (halaman === 'admin') return 'admin'
  if (halaman.startsWith('pengguna/')) return 'pengguna'
  if (halaman === 'login' || halaman === 'register') return halaman

  return 'home'
}

const halamanAktif = ref(halamanDariHash())
const userLogin = ref(null)

function navigasiKe(halaman) {
  halamanAktif.value = halaman

  const hash = halaman === 'pengguna'
    ? '#/pengguna/dashboard'
    : `#/${halaman}`

  if (window.location.hash !== hash) {
    window.location.hash = hash
  }
}

function sinkronkanHalamanDenganHash() {
  halamanAktif.value = halamanDariHash()
}

function berhasilLogin(user) {
  userLogin.value = user

  if (user.role === 'admin') {
    navigasiKe('admin')
  } else {
    navigasiKe('pengguna')
  }
}

onMounted(() => {
  window.addEventListener('hashchange', sinkronkanHalamanDenganHash)
})

onBeforeUnmount(() => {
  window.removeEventListener('hashchange', sinkronkanHalamanDenganHash)
})

async function logout() {
  try {
    await apiRequest('logout.php', {
      method: 'POST'
    })

    userLogin.value = null
    navigasiKe('home')

  } catch (error) {
    alert(error.message)
  }
}
</script>

<template>
  <Home
    v-if="halamanAktif === 'home' || halamanAktif === 'login'"
    @go-login="navigasiKe('login')"
    @go-register="navigasiKe('register')"
  />

  <LoginView
    v-if="halamanAktif === 'login'"
    @go-home="navigasiKe('home')"
    @go-register="navigasiKe('register')"
    @login-success="berhasilLogin"
  />

  <RegisterView
    v-else-if="halamanAktif === 'register'"
    @go-login="navigasiKe('login')"
  />

  <AdminDashboard
    v-else-if="halamanAktif === 'admin'"
    @logout="logout"
  />

  <PenggunaDashboard
    v-else-if="halamanAktif === 'pengguna'"
    @logout="logout"
  />
</template>

