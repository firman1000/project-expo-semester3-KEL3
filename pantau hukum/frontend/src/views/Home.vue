
<template>
  <div class="home-page">
    <!-- HERO DAN BACKGROUND -->
    <main id="beranda" class="hero">
      <div
        class="hero-background"
        :style="{ backgroundImage: `url('${heroImages[currentImage]}')` }"
      ></div>
      <div class="hero-overlay"></div>

      <!-- NAVBAR DI ATAS BACKGROUND -->
      <header class="navbar">
        <a href="#beranda" class="logo">
          PANTAU<span>-HUKUM</span>
          <small>PORTAL LAYANAN HUKUM</small>
        </a>

        <nav>
          <a href="#beranda">BERANDA</a>
          <a href="#tentang">TENTANG</a>
          <a href="#layanan">LAYANAN</a>
        </nav>

        <div class="nav-actions">
          <button class="btn-login" @click="openModal('login')">
            LOGIN
          </button>
          <button class="btn-register" @click="openModal('register')">
            DAFTAR
          </button>
        </div>
      </header>

      <!-- HERO CONTENT -->
      <div class="hero-content">
        <span class="hero-label">PORTAL LAYANAN HUKUM DIGITAL</span>

        <h1>PANTAU<span>-HUKUM</span></h1>

        <div class="gold-line"></div>

        <h2>
          Layanan Hukum yang Lebih Mudah,
          Transparan, dan Terpercaya
        </h2>

        <p>
          Akses informasi perkara, pantau perkembangan proses hukum,
          kelola antrean layanan, dan dapatkan informasi jadwal
          persidangan dalam satu platform.
        </p>

        <div class="hero-buttons">
          <button class="btn-gold" @click="openModal('login')">
            MULAI SEKARANG
          </button>
          <a href="#tentang" class="btn-outline">
            SELENGKAPNYA
          </a>
        </div>
      </div>

      <!-- INDIKATOR SLIDESHOW -->
      <div class="slide-indicators">
        <button
          v-for="(image, index) in heroImages"
          :key="image"
          :class="{ active: currentImage === index }"
          @click="currentImage = index"
          :aria-label="`Tampilkan gambar ${index + 1}`"
        ></button>
      </div>

      <div class="hero-number">
        0{{ currentImage + 1 }}
        <span>/ 03</span>
      </div>
    </main>

    <!-- TENTANG DAN LAYANAN -->
    <section class="information-section">
      <div id="tentang" class="info-card about-card">
        <span class="section-label">TENTANG KAMI</span>
        <h2>Mengenal <span>PANTAU-HUKUM</span></h2>
        <div class="small-gold-line"></div>

        <p>
          PANTAU-HUKUM merupakan portal layanan hukum digital
          yang dirancang untuk mempermudah masyarakat memperoleh
          informasi dan memantau proses layanan hukum secara
          praktis, transparan, dan terintegrasi.
        </p>
      </div>

      <div id="layanan" class="info-card services-card">
        <span class="section-label">LAYANAN KAMI</span>
        <h2>Layanan <span>Digital</span></h2>
        <div class="small-gold-line"></div>

        <div class="service-list">
          <div class="service-item">
            <span class="service-number">01</span>
            <div>
              <h3>Informasi Perkara</h3>
              <p>Memantau perkembangan dan status perkara.</p>
            </div>
          </div>

          <div class="service-item">
            <span class="service-number">02</span>
            <div>
              <h3>Antrean Layanan</h3>
              <p>Melakukan pendaftaran antrean layanan.</p>
            </div>
          </div>

          <div class="service-item">
            <span class="service-number">03</span>
            <div>
              <h3>Jadwal Persidangan</h3>
              <p>Memperoleh informasi jadwal persidangan.</p>
            </div>
          </div>

          <div class="service-item">
            <span class="service-number">04</span>
            <div>
              <h3>Verifikasi Dokumen</h3>
              <p>Memantau kelengkapan dan status verifikasi dokumen.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="footer-photo footer-left"></div>
      <div class="footer-overlay"></div>

      <div class="footer-content">
        <div class="footer-brand">
          PANTAU<span>-HUKUM</span>
        </div>

        <p>
          Portal layanan hukum untuk informasi yang lebih mudah,
          transparan, dan terpercaya.
        </p>

        <div class="footer-line"></div>

        <small>
          © 2026 PANTAU-HUKUM. Seluruh hak cipta dilindungi.
        </small>
      </div>

      <div class="footer-photo footer-right"></div>
    </footer>

    <!-- MODAL LOGIN / REGISTER -->
    <div
      v-if="showModal"
      class="modal-backdrop"
      @click.self="closeModal"
    >
      <div class="modal-box">
        <button class="modal-close" @click="closeModal">×</button>

        <div class="modal-logo">
          PANTAU<span>-HUKUM</span>
        </div>

        <h2>{{ modalType === 'login' ? 'Selamat Datang' : 'Buat Akun' }}</h2>

        <p class="modal-description">
          {{
            modalType === 'login'
              ? 'Silakan masuk untuk mengakses layanan.'
              : 'Silakan lengkapi data untuk mendaftar.'
          }}
        </p>

        <form @submit.prevent="showMessage">
          <label>Alamat Email</label>
          <input type="email" placeholder="Masukkan alamat email" required />

          <label>Kata Sandi</label>
          <input type="password" placeholder="Masukkan kata sandi" required />

          <button type="submit" class="btn-gold modal-submit">
            {{ modalType === 'login' ? 'MASUK' : 'DAFTAR' }}
          </button>
        </form>

        <p class="switch-modal">
          {{
            modalType === 'login'
              ? 'Belum memiliki akun?'
              : 'Sudah memiliki akun?'
          }}
          <button
            @click="openModal(modalType === 'login' ? 'register' : 'login')"
          >
            {{ modalType === 'login' ? 'Daftar' : 'Login' }}
          </button>
        </p>

        <p v-if="modalMessage" class="modal-message">
          {{ modalMessage }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const heroImages = [
  '/image/pengadilan-1.jpg',
  '/image/pengadilan-2.jpg',
  '/image/pengadilan-3.jpg'
]

const currentImage = ref(0)
const showModal = ref(false)
const modalType = ref('login')
const modalMessage = ref('')
let slideInterval = null

function nextSlide() {
  currentImage.value = (currentImage.value + 1) % heroImages.length
}

function openModal(type) {
  modalType.value = type
  modalMessage.value = ''
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  modalMessage.value = ''
}

function showMessage() {
  modalMessage.value =
    'Form tampilan sudah siap. Proses autentikasi perlu dihubungkan dengan backend.'
}

onMounted(() => {
  slideInterval = setInterval(nextSlide, 5000)
})

onUnmounted(() => {
  clearInterval(slideInterval)
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap');

* {
  box-sizing: border-box;
}

.home-page {
  min-height: 100vh;
  color: #f5f3ed;
  background: #06152b;
  font-family: 'Montserrat', sans-serif;
}

/* GOLD METALLIC */
.logo span,
.hero-content h1 span,
.info-card h2 span,
.footer-brand span,
.modal-logo span {
  background: linear-gradient(
    120deg,
    #93651f 0%,
    #c99a3c 20%,
    #fff0b3 42%,
    #e5c36b 56%,
    #a8792e 78%,
    #f8e3a0 100%
  );
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  -webkit-text-fill-color: transparent;
}

/* HERO */
.hero {
  min-height: 510px;
  height: 100vh;
  max-height: 750px;
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  padding: 110px 10% 50px;
  background: #06152b;
}

/* BACKGROUND SLIDESHOW */
.hero-background {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  transition: background-image .8s ease-in-out;
  animation: slowZoom 12s ease-in-out infinite alternate;
}

@keyframes slowZoom {
  from { transform: scale(1); }
  to { transform: scale(1.08); }
}

.hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    90deg,
    rgba(4, 15, 31, .96) 0%,
    rgba(4, 15, 31, .86) 43%,
    rgba(4, 15, 31, .35) 100%
  );
}

/* NAVBAR MENYATU DENGAN BACKGROUND */
.navbar {
  height: 85px;
  padding: 0 8%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 25px;

  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 5;

  background: rgba(6, 21, 43, .38);
  backdrop-filter: blur(3px);
  border-bottom: 1px solid rgba(212, 175, 90, .35);
}

.logo {
  color: #fff;
  font-family: 'Cormorant Garamond', serif;
  font-size: 27px;
  font-weight: 700;
  text-decoration: none;
  letter-spacing: 1px;
  white-space: nowrap;
}

.logo small {
  display: block;
  color: #c8cbd1;
  font-family: 'Montserrat', sans-serif;
  font-size: 8px;
  letter-spacing: 3px;
  margin-top: -3px;
}

.navbar nav {
  display: flex;
  align-items: center;
  gap: 32px;
}

.navbar nav a {
  color: #e4e6eb;
  text-decoration: none;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 1.5px;
  transition: .3s;
}

.navbar nav a:hover {
  color: #e5c36b;
}

.nav-actions {
  display: flex;
  gap: 10px;
}

.btn-login,
.btn-register {
  padding: 11px 20px;
  font-family: inherit;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1px;
  cursor: pointer;
  transition: .3s;
}

.btn-login {
  background: transparent;
  color: #e5c36b;
  border: 1px solid #c99a3c;
}

.btn-register {
  color: #06152b;
  border: 1px solid #e5c36b;
  background: linear-gradient(120deg, #a8792e, #f9e6a5, #c99a3c);
}

.btn-login:hover,
.btn-register:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 18px rgba(212, 175, 90, .25);
}

/* HERO CONTENT */
.hero-content {
  max-width: 650px;
  position: relative;
  z-index: 2;
}

.hero-label,
.section-label {
  color: #e5c36b;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 4px;
}

.hero-content h1 {
  color: #fff;
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(48px, 7vw, 78px);
  line-height: 1;
  margin: 17px 0 10px;
  letter-spacing: 2px;
}

.gold-line {
  width: 95px;
  height: 3px;
  margin: 20px 0;
  background: linear-gradient(90deg, #93651f, #fff0b3, #c99a3c);
  box-shadow: 0 0 12px rgba(229, 195, 107, .45);
}

.hero-content h2 {
  max-width: 570px;
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(25px, 3.5vw, 38px);
  line-height: 1.2;
  font-weight: 600;
  margin: 0 0 16px;
}

.hero-content p {
  max-width: 540px;
  color: #d0d5dd;
  font-size: 12px;
  line-height: 1.9;
  font-weight: 300;
}

.hero-buttons {
  display: flex;
  gap: 14px;
  margin-top: 28px;
}

.btn-gold {
  border: 1px solid #e5c36b;
  background: linear-gradient(120deg, #986b28, #f9e6a5, #c99a3c, #a8792e);
  color: #07162b;
  padding: 14px 25px;
  font-family: inherit;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.2px;
  cursor: pointer;
  text-decoration: none;
  transition: .3s;
}

.btn-gold:hover {
  box-shadow: 0 0 22px rgba(229, 195, 107, .4);
  transform: translateY(-2px);
}

.btn-outline {
  padding: 14px 25px;
  border: 1px solid rgba(229, 195, 107, .8);
  color: #f3dfaa;
  text-decoration: none;
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 1px;
  transition: .3s;
}

.btn-outline:hover {
  background: rgba(201, 154, 60, .15);
}

.slide-indicators {
  position: absolute;
  bottom: 30px;
  left: 10%;
  z-index: 3;
  display: flex;
  gap: 9px;
}

.slide-indicators button {
  width: 25px;
  height: 3px;
  padding: 0;
  border: none;
  background: rgba(255, 255, 255, .4);
  cursor: pointer;
}

.slide-indicators button.active {
  background: linear-gradient(90deg, #c99a3c, #fff0b3);
  width: 42px;
}

.hero-number {
  position: absolute;
  right: 8%;
  bottom: 25px;
  color: #f1d88f;
  font-family: 'Cormorant Garamond', serif;
  font-size: 25px;
  z-index: 2;
}

.hero-number span {
  color: #c2c7cf;
  font-size: 13px;
}

/* INFORMATION - BACKGROUND FOTO TENGAH */
.information-section {
  padding: 55px 8%;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 35px;
  position: relative;
  overflow: hidden;

  background:
    linear-gradient(
      rgba(6, 21, 43, 0.82),
      rgba(6, 21, 43, 0.88)
    ),
    url('/image/background-tengah.jpg');

  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

.info-card {
  padding: 28px 30px;
  border: 1px solid rgba(212, 175, 90, .25);
  background: rgba(7, 23, 44, .48);
  backdrop-filter: blur(1.5px);
  -webkit-backdrop-filter: blur(1.5px);
}

.info-card h2 {
  margin: 13px 0;
  font-family: 'Cormorant Garamond', serif;
  font-size: 32px;
  color: #fff;
}

.small-gold-line {
  height: 2px;
  width: 55px;
  margin: 15px 0 20px;
  background: linear-gradient(90deg, #9b702b, #fff0b3, #c99a3c);
}

.about-card p {
  color: #c8ced8;
  font-size: 12px;
  line-height: 2;
  font-weight: 300;
}

/* EMPAT KOTAK LAYANAN */
.service-list {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
  margin-top: 20px;
}

.service-item {
  min-height: 105px;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px 13px;
  border: 1px solid rgba(212, 175, 90, .25);
  background: rgba(6, 21, 43, .65);
  transition: .3s;
}

.service-item:hover {
  border-color: #D4AF5A;
  transform: translateY(-3px);
  box-shadow: 0 5px 18px rgba(212, 175, 90, .12);
}

.service-number,
.service-item h3 {
  background: linear-gradient(120deg, #93651f 0%, #c99a3c 20%, #fff0b3 42%, #e5c36b 56%, #a8792e 78%, #f8e3a0 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  -webkit-text-fill-color: transparent;
}

.service-number {
  font-family: 'Cormorant Garamond', serif;
  font-size: 24px;
  font-weight: 700;
}

.service-item h3 {
  margin: 3px 0 5px;
  font-size: 12px;
  font-weight: 600;
}

.service-item p {
  color: #bfc7d2;
  margin: 0;
  font-size: 10px;
  line-height: 1.7;
}

/* FOOTER */
.footer {
  min-height: 170px;
  padding: 25px 8%;
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  background: #06152b;
  border-top: 1px solid rgba(215, 180, 106, .5);
  overflow: hidden;
}

.footer-photo {
  position: absolute;
  top: 0;
  bottom: 0;
  width: 27%;
  background-size: cover;
  background-repeat: no-repeat;
  opacity: .7;
}

.footer-left {
  left: 0;
  background-image:
    linear-gradient(90deg, rgba(6, 21, 43, .08), rgba(6, 21, 43, .15) 45%, #06152b 100%),
    url('/image/footer-palu.jpg');
  background-position: center;
}

.footer-right {
  right: 0;
  background-image:
    linear-gradient(270deg, rgba(6, 21, 43, .08), rgba(6, 21, 43, .15) 45%, #06152b 100%),
    url('/image/footer-timbangan.jpg');
  background-position: center;
}

.footer-overlay {
  position: absolute;
  inset: 0;
  z-index: 1;
  background: linear-gradient(90deg, transparent, rgba(6, 21, 43, .88) 30%, rgba(6, 21, 43, .88) 70%, transparent);
  pointer-events: none;
}

.footer-content {
  position: relative;
  z-index: 2;
  max-width: 500px;
}

.footer-brand {
  color: #fff;
  font-family: 'Cormorant Garamond', serif;
  font-size: 27px;
  font-weight: 700;
  letter-spacing: 1px;
}

.footer-content p {
  color: #d0d5dd;
  font-size: 10px;
  line-height: 1.7;
}

.footer-line {
  width: 55px;
  height: 1px;
  margin: 12px auto;
  background: linear-gradient(90deg, #a8792e, #fff0b3, #a8792e);
}

.footer-content small {
  color: #b8bfca;
  font-size: 9px;
}

/* MODAL */
.modal-backdrop {
  position: fixed;
  inset: 0;
  z-index: 20;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(0, 0, 0, .75);
}

.modal-box {
  position: relative;
  width: 100%;
  max-width: 410px;
  padding: 35px;
  background: #0b203b;
  border: 1px solid rgba(212, 175, 90, .5);
  box-shadow: 0 15px 50px rgba(0, 0, 0, .4);
}

.modal-close {
  position: absolute;
  right: 15px;
  top: 10px;
  border: none;
  background: transparent;
  color: #e5c36b;
  font-size: 27px;
  cursor: pointer;
}

.modal-logo {
  color: #fff;
  font-family: 'Cormorant Garamond', serif;
  font-size: 23px;
  font-weight: 700;
  text-align: center;
}

.modal-box h2 {
  margin: 12px 0 5px;
  color: #f4e1ad;
  font-family: 'Cormorant Garamond', serif;
  font-size: 30px;
  text-align: center;
}

.modal-description {
  color: #bdc6d2;
  font-size: 11px;
  text-align: center;
  margin-bottom: 25px;
}

.modal-box form {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.modal-box label {
  color: #e5c36b;
  font-size: 10px;
  font-weight: 600;
}

.modal-box input {
  width: 100%;
  padding: 13px;
  margin-bottom: 8px;
  border: 1px solid rgba(212, 175, 90, .35);
  outline: none;
  background: #06152b;
  color: #fff;
  font-family: inherit;
  font-size: 11px;
}

.modal-box input:focus {
  border-color: #e5c36b;
}

.modal-submit {
  width: 100%;
  margin-top: 10px;
}

.switch-modal {
  color: #c5ccd6;
  font-size: 10px;
  text-align: center;
  margin-top: 22px;
}

.switch-modal button {
  border: none;
  background: none;
  color: #f0d58e;
  font-family: inherit;
  font-size: 10px;
  font-weight: 700;
  cursor: pointer;
}

.modal-message {
  color: #f0d58e;
  font-size: 10px;
  line-height: 1.6;
  text-align: center;
}

/* RESPONSIVE */
@media (max-width: 850px) {
  .navbar {
    padding: 15px 5%;
    height: auto;
    flex-wrap: wrap;
  }

  .navbar nav {
    order: 3;
    width: 100%;
    justify-content: center;
    gap: 22px;
    padding: 10px 0;
  }

  .hero {
    height: 560px;
    padding: 150px 7% 40px;
  }

  .information-section {
    padding: 35px 5%;
    gap: 18px;
  }

  .info-card {
    padding: 22px;
  }
}

@media (max-width: 600px) {
  .navbar {
    justify-content: center;
    gap: 12px;
  }

  .nav-actions {
    justify-content: center;
  }

  .navbar nav {
    gap: 15px;
  }

  .navbar nav a {
    font-size: 9px;
  }

  .hero {
    min-height: 650px;
    height: auto;
    padding: 190px 7% 70px;
  }

  .hero-content h1 {
    font-size: 48px;
  }

  .hero-content h2 {
    font-size: 27px;
  }

  .hero-content p {
    font-size: 11px;
  }

  .hero-buttons {
    flex-wrap: wrap;
  }

  .information-section {
    grid-template-columns: 1fr;
  }

  .service-list {
    grid-template-columns: repeat(2, 1fr);
  }

  .footer-photo {
    width: 25%;
    opacity: .35;
  }

  .footer-overlay {
    background: rgba(6, 21, 43, .65);
  }

  .footer-content {
    padding: 10px;
  }
}
</style>
