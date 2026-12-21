<script setup>
import { ref } from 'vue'

import { apiRequest } from './services/api'
import Home from './views/Home.vue'
import LoginView from './views/Login.vue'
import RegisterView from './views/Register.vue'
import AdminDashboard from './views/admin/AdminDashboard.vue'
import PenggunaDashboard from './views/pengguna/PenggunaDashboard.vue'

const halamanAktif = ref('home')
const userLogin = ref(null)

function berhasilLogin(user) {
  userLogin.value = user

  if (user.role === 'admin') {
    halamanAktif.value = 'admin'
  } else {
    halamanAktif.value = 'pengguna'
  }
}

async function logout() {
  try {
    await apiRequest('logout.php', {
      method: 'POST'
    })

    userLogin.value = null
    halamanAktif.value = 'home'

  } catch (error) {
    alert(error.message)
  }
}
</script>

<template>
  <Home
    v-if="halamanAktif === 'home' || halamanAktif === 'login'"
    @go-login="halamanAktif = 'login'"
    @go-register="halamanAktif = 'register'"
  />

  <LoginView
    v-if="halamanAktif === 'login'"
    @go-home="halamanAktif = 'home'"
    @go-register="halamanAktif = 'register'"
    @login-success="berhasilLogin"
  />

  <RegisterView
    v-else-if="halamanAktif === 'register'"
    @go-login="halamanAktif = 'login'"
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

