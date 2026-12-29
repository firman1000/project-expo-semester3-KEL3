<template>
  <section class="menu-page">
    <header class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Riwayat Layanan</h2>
        <p>Riwayat perkara dan pelayanan yang telah selesai beserta perkembangannya.</p>
      </div>
      <button type="button" class="refresh-button" :disabled="sedangMemuat" @click="muatRiwayat">
        {{ sedangMemuat ? 'Memuat...' : '↻ Perbarui' }}
      </button>
    </header>

    <p v-if="pesanError" class="message error-message" role="alert">{{ pesanError }}</p>

    <div v-if="sedangMemuat" class="information-card">
      <span class="card-icon" aria-hidden="true">▧</span>
      <div><h3>Memuat Riwayat</h3><p>Data perkara yang telah selesai sedang dimuat.</p></div>
    </div>

    <div v-else>
      <section v-if="daftarLayananRiwayat.length > 0" class="service-history-section">
        <div class="history-section-heading">
          <h3>Riwayat Layanan Hukum</h3>
          <p>Riwayat pendaftaran dan perkembangan seluruh layanan Anda.</p>
        </div>
        <div class="service-history-list">
          <article
            v-for="layanan in daftarLayananRiwayat"
            :key="layanan.id_antrean"
            class="service-history-card"
          >
            <button
              type="button"
              class="service-history-summary"
              :aria-expanded="alurLayananTerbuka(layanan)"
              @click="toggleAlurLayanan(layanan)"
            >
              <div class="service-history-heading">
                <div>
                  <strong>A-{{ String(layanan.nomor_antrean).padStart(3, '0') }}</strong>
                  <h4>{{ layanan.nama_layanan }}</h4>
                </div>
                <span class="completed-badge" :class="statusKelasLayanan(layanan.status_antrean)">
                  {{ labelStatusLayanan(layanan.status_antrean) }}
                </span>
              </div>
              <p>Tanggal pendaftaran: {{ formatTanggal(layanan.tanggal_antrean) }}</p>
              <p v-if="layanan.tanggal_pelayanan">
                Jadwal selesai: {{ formatTanggal(layanan.tanggal_pelayanan) }}
                · {{ String(layanan.jam_pelayanan || '').slice(0, 5) }}
                · {{ layanan.ruangan || 'Ruangan belum ditentukan' }}
              </p>
              <span class="service-summary-chevron" aria-hidden="true">
                {{ alurLayananTerbuka(layanan) ? '⌄' : '›' }}
              </span>
            </button>

            <div v-if="alurLayananTerbuka(layanan)" class="service-history-expanded">
              <h4>Perjalanan Layanan</h4>
              <ol class="service-timeline">
                <li
                  v-for="(tahap, index) in tahapanLayanan"
                  :key="tahap.status"
                  class="service-timeline-item"
                  :class="kelasTahapLayanan(layanan, index)"
                >
                  <div class="service-timeline-rail" aria-hidden="true">
                    <span class="service-timeline-marker"></span>
                  </div>
                  <div class="service-timeline-copy">
                    <div class="service-timeline-title">
                      <strong>{{ tahap.label }}</strong>
                      <span
                        v-if="indeksStatusLayanan(layanan) === index"
                        class="service-current-label"
                      >
                        Posisi saat ini
                      </span>
                    </div>
                    <p>{{ tahap.keterangan }}</p>
                  </div>
                </li>
              </ol>
              <p
                v-if="layanan.status_antrean === 'dibatalkan' || layanan.status_antrean === 'batal'"
                class="service-cancelled"
              >
                Pendaftaran ini dibatalkan.
              </p>
            </div>
          </article>
        </div>
      </section>

      <section v-if="daftarSelesai.length === 0 && daftarLayananRiwayat.length === 0" class="information-card">
        <span class="card-icon" aria-hidden="true">▧</span>
        <div><h3>Belum Ada Riwayat</h3><p>Belum ada riwayat perkara atau pendaftaran layanan.</p></div>
      </section>

      <section v-if="daftarSelesai.length > 0" class="case-history-section">
        <div class="history-section-heading">
          <h3>Riwayat Perkara</h3>
          <p>Perkara selesai beserta seluruh alurnya.</p>
        </div>
        <div class="history-list">
      <article v-for="perkara in daftarSelesai" :key="perkara.id_perkara" class="history-card">
        <button
          type="button"
          class="history-summary"
          :aria-expanded="alurTerbuka(perkara)"
          @click="toggleAlur(perkara)"
        >
          <span class="summary-copy">
            <span class="summary-heading">
              <strong class="summary-title">Perkara #{{ perkara.nomor_perkara }}</strong>
              <span class="completed-badge">Selesai</span>
            </span>
            <span class="summary-detail">Jenis perkara: {{ perkara.jenis_perkara || 'Perkara hukum' }}</span>
            <span class="summary-detail">Nama perkara: {{ perkara.nama_perkara }}</span>
            <span class="summary-detail">Tanggal pendaftaran: {{ formatTanggal(perkara.created_at) }}</span>
            <span class="summary-detail">Status terkini: Selesai.</span>
          </span>
          <span class="summary-chevron" aria-hidden="true">{{ alurTerbuka(perkara) ? '⌄' : '›' }}</span>
        </button>

        <div v-if="alurTerbuka(perkara)" class="history-expanded">
          <div v-if="perkara.jadwal_sidang?.length" class="hearing-list">
            <h3>Jadwal Sidang</h3>
            <article v-for="jadwal in perkara.jadwal_sidang" :key="jadwal.id_jadwal" class="hearing-item">
              <strong>
                {{ jadwal.nomor_sidang ? `Sidang Ke-${jadwal.nomor_sidang} — ` : '' }}
                {{ formatTanggal(jadwal.tanggal_sidang) }} · {{ String(jadwal.waktu_sidang).slice(0, 5) }} {{ jadwal.zona_waktu || 'WIB' }}
              </strong>
              <span>{{ jadwal.lokasi || 'Lokasi belum diinformasikan' }}</span>
              <span v-if="jadwal.keterangan">{{ jadwal.keterangan }}</span>
            </article>
          </div>

          <div class="timeline-section">
            <h3>Alur Perjalanan Perkara</h3>
            <section
              v-for="kelompok in kelompokTahapan"
              :key="kelompok.nama"
              class="stage-group"
              :class="{ 'is-current': kelompok.nama === kelompokTerakhir(perkara) }"
            >
              <div class="stage-heading">
                <strong>{{ kelompok.nama }}</strong>
                <span>Selesai</span>
              </div>
              <ol class="timeline">
                <li
                  v-for="(statusTampil, statusIndex) in statusTimelineKelompok(perkara, kelompok)"
                  :key="`${kelompok.nama}-${statusTampil.status}-${statusIndex}`"
                  class="timeline-item"
                  :class="kelasTahap(perkara, statusTampil.status)"
                >
                  <time v-if="statusTampil.riwayat" class="timeline-time">
                    {{ formatTanggalWaktu(statusTampil.riwayat.waktu_perubahan) }}
                  </time>
                  <div class="timeline-rail" aria-hidden="true"><span class="timeline-marker"></span></div>
                  <div class="timeline-copy">
                    <strong>{{ statusTampil.label || statusTampil.status }}</strong>
                    <p v-if="statusTampil.riwayat?.keterangan || deskripsiTahap(perkara, statusTampil.status)" class="timeline-description">
                      {{ statusTampil.riwayat?.keterangan || deskripsiTahap(perkara, statusTampil.status) }}
                    </p>
                  </div>
                </li>
              </ol>
            </section>
          </div>
        </div>
      </article>
        </div>
      </section>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { apiRequest, formatTanggalWaktuIndonesia } from '../../services/api'

const kelompokTahapan = [
  { nama: 'Tahap 1 – Pendaftaran', status: ['Pengajuan Perkara', 'Terdaftar'] },
  { nama: 'Tahap 2 – Verifikasi Dokumen', status: ['Menunggu Verifikasi', 'Dalam Verifikasi', 'Perlu Perbaikan Dokumen', 'Dokumen Dilengkapi', 'Terverifikasi'] },
  { nama: 'Tahap 3 – Pemrosesan Perkara', status: ['Dalam Proses', 'Menunggu Pendaftaran Jadwal Sidang', 'Menunggu Penetapan Jadwal Sidang'] },
  { nama: 'Tahap 4 – Penjadwalan dan Pemanggilan', status: ['Jadwal Sidang Ditetapkan', 'Panggilan Sidang', 'Menunggu Hari Sidang'] },
  { nama: 'Tahap 5 – Persidangan', status: ['Dalam Persidangan', 'Sidang Ditunda', 'Sidang Dilanjutkan'] },
  { nama: 'Tahap 6 – Penyelesaian', status: ['Menunggu Putusan', 'Putusan Ditetapkan', 'Menunggu Penyelesaian Administrasi', 'Selesai'] }
]
const semuaTahapan = kelompokTahapan.flatMap(kelompok => kelompok.status)

const daftarSelesai = ref([])
const daftarLayananRiwayat = ref([])
const sedangMemuat = ref(false)
const pesanError = ref('')
const alurTerbukaPerkara = ref({})
const alurTerbukaLayanan = ref([])

const tahapanLayanan = [
  { status: 'menunggu_konfirmasi', label: 'Menunggu Konfirmasi', keterangan: 'Pendaftaran sudah masuk dan menunggu tindak lanjut admin.' },
  { status: 'jadwal_ditetapkan', label: 'Jadwal Ditetapkan', keterangan: 'Admin sudah memberikan jadwal pelayanan.' },
  { status: 'menunggu_pelayanan', label: 'Menunggu Pelayanan', keterangan: 'Pengguna menunggu waktu pelayanan.' },
  { status: 'sedang_dilayani', label: 'Sedang Dilayani', keterangan: 'Pelayanan sedang berlangsung.' },
  { status: 'selesai_dilayani', label: 'Selesai Dilayani', keterangan: 'Pelayanan sudah selesai.' }
]

async function muatRiwayat() {
  if (sedangMemuat.value) return
  sedangMemuat.value = true
  pesanError.value = ''
  try {
    const [hasilPerkara, hasilAntrean] = await Promise.all([
      apiRequest('perkara.php'),
      apiRequest('antrean.php')
    ])
    if (hasilPerkara.status !== 'success') throw new Error(hasilPerkara.pesan || 'Riwayat perkara gagal dimuat.')
    daftarSelesai.value = Array.isArray(hasilPerkara.data)
      ? hasilPerkara.data.filter(perkara => String(perkara.status_perkara || '').trim() === 'Selesai')
      : []

    daftarLayananRiwayat.value = hasilAntrean.status === 'success' && Array.isArray(hasilAntrean.data)
      ? hasilAntrean.data
      : []
  } catch (error) {
    pesanError.value = error.message || 'Gagal memuat riwayat perkara.'
  } finally {
    sedangMemuat.value = false
  }
}

function alurTerbuka(perkara) {
  return Boolean(alurTerbukaPerkara.value[perkara.id_perkara])
}

function toggleAlur(perkara) {
  const id = perkara.id_perkara
  alurTerbukaPerkara.value[id] = !alurTerbukaPerkara.value[id]
}

function alurLayananTerbuka(layanan) {
  return alurTerbukaLayanan.value.includes(layanan.id_antrean)
}

function toggleAlurLayanan(layanan) {
  if (alurLayananTerbuka(layanan)) {
    alurTerbukaLayanan.value = alurTerbukaLayanan.value.filter(id => id !== layanan.id_antrean)
  } else {
    alurTerbukaLayanan.value = [...alurTerbukaLayanan.value, layanan.id_antrean]
  }
}

function riwayatUntukStatus(perkara, status) {
  return (perkara.riwayat_status || []).find(item => item.status_baru === status)
}

function statusTimelineKelompok(perkara, kelompok) {
  if (kelompok.nama !== 'Tahap 5 – Persidangan') {
    return kelompok.status.map(status => ({
      status,
      label: status,
      riwayat: riwayatUntukStatus(perkara, status) || null
    }))
  }

  const statusPersidangan = new Set(kelompok.status)
  const riwayatBerulang = (perkara.riwayat_status || [])
    .filter(item => statusPersidangan.has(item.status_baru))
    .sort((a, b) =>
      String(a.waktu_perubahan || '').localeCompare(
        String(b.waktu_perubahan || '')
      )
    )

  if (riwayatBerulang.length === 0) {
    return kelompok.status.map(status => ({
      status,
      label: status,
      riwayat: null
    }))
  }

  let nomorSidang = 1
  return riwayatBerulang.map(riwayat => {
    const status = riwayat.status_baru
    const nomorDariDeskripsi = String(riwayat.keterangan || '')
      .match(/Sidang Ke-(\d+)/)?.[1]

    if (status === 'Sidang Dilanjutkan') {
      nomorSidang = nomorDariDeskripsi
        ? Number(nomorDariDeskripsi)
        : nomorSidang + 1
    } else if (status === 'Dalam Persidangan' && nomorDariDeskripsi) {
      nomorSidang = Number(nomorDariDeskripsi)
    }

    return {
      status,
      riwayat,
      label: `Sidang Ke-${nomorSidang} — ${status}`
    }
  })
}

function deskripsiTahap(perkara, status) {
  if (kelompokTahapan.find(kelompok => kelompok.nama === 'Tahap 4 – Penjadwalan dan Pemanggilan' && kelompok.status.includes(status))) {
    const jadwal = perkara.jadwal_sidang?.[0]
    if (jadwal) {
      return `Jadwal: ${formatTanggal(jadwal.tanggal_sidang)} pukul ${String(jadwal.waktu_sidang).slice(0, 5)} · ${jadwal.lokasi || 'Lokasi belum diinformasikan'}`
    }
  }
  return riwayatUntukStatus(perkara, status)?.keterangan || ''
}

function kelasTahap(perkara, status) {
  return {
    'is-complete': Boolean(riwayatUntukStatus(perkara, status)),
    'is-current': status === 'Selesai'
  }
}

function kelompokTerakhir() {
  return 'Tahap 6 – Penyelesaian'
}

function labelStatusLayanan(status) {
  const nilai = String(status || '').toLowerCase()
  return {
    menunggu: 'Menunggu Konfirmasi',
    dipanggil: 'Menunggu Pelayanan',
    selesai: 'Selesai',
    batal: 'Dibatalkan',
    menunggu_konfirmasi: 'Menunggu Konfirmasi',
    jadwal_ditetapkan: 'Jadwal Ditetapkan',
    menunggu_pelayanan: 'Menunggu Pelayanan',
    sedang_dilayani: 'Sedang Dilayani',
    selesai_dilayani: 'Selesai',
    dibatalkan: 'Dibatalkan'
  }[nilai] || status
}

function statusKelasLayanan(status) {
  const nilai = String(status || '').toLowerCase()
  if (['selesai', 'selesai_dilayani'].includes(nilai)) return 'status-selesai'
  if (['batal', 'dibatalkan'].includes(nilai)) return 'status-batal'
  if (['jadwal_ditetapkan', 'menunggu_pelayanan', 'sedang_dilayani'].includes(nilai)) return 'status-proses'
  return 'status-menunggu'
}

function statusNormalLayanan(status) {
  const nilai = String(status || '').toLowerCase()
  if (nilai === 'menunggu') return 'menunggu_konfirmasi'
  if (nilai === 'dipanggil') return 'menunggu_pelayanan'
  if (nilai === 'selesai') return 'selesai_dilayani'
  if (nilai === 'batal') return 'dibatalkan'
  return nilai
}

function indeksStatusLayanan(layanan) {
  return tahapanLayanan.findIndex(
    tahap => tahap.status === statusNormalLayanan(layanan.status_antrean)
  )
}

function kelasTahapLayanan(layanan, index) {
  const posisi = indeksStatusLayanan(layanan)
  if (posisi < 0) return 'pending'
  if (index < posisi) return 'completed'
  if (index === posisi) return 'current'
  return 'pending'
}

function formatTanggal(tanggal) {
  if (!tanggal) return '—'
  const date = new Date(`${String(tanggal).slice(0, 10)}T00:00:00`)
  if (Number.isNaN(date.getTime())) return '—'
  return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
}

function formatTanggalWaktu(tanggal) {
  return formatTanggalWaktuIndonesia(tanggal)
}

onMounted(muatRiwayat)
</script>

<style scoped>
.menu-page { color: #f4f0e7; }
.page-heading { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 28px; }
.eyebrow { color: #c99a3c; font-size: 11px; font-weight: 700; letter-spacing: 2px; }
.page-heading h2 { margin: 10px 0 7px; color: #fff; font-size: 27px; }
.page-heading p { margin: 0; color: #aeb7c5; font-size: 13px; }
.refresh-button { padding: 10px 15px; border: 1px solid rgba(241, 213, 138, 0.7); border-radius: 8px; background: rgba(241, 213, 138, 0.12); color: #f1d58a; font-weight: 700; cursor: pointer; }
.refresh-button:disabled { opacity: 0.6; cursor: wait; }
.information-card { display: flex; align-items: center; gap: 18px; padding: 28px; border: 1px solid rgba(201, 154, 60, 0.25); border-radius: 12px; background: linear-gradient(135deg, #182b45, #101c30); }
.card-icon { display: grid; flex: 0 0 auto; place-items: center; width: 48px; height: 48px; border: 1px solid rgba(201,154,60,.45); border-radius:10px; background:rgba(201,154,60,.14); color:#e5c36b; }
.information-card h3 { margin: 0 0 8px; color: #f1d58a; }
.information-card p { margin: 0; color: #aeb7c5; }
.history-list { display: grid; gap: 14px; }
.service-history-section,
.case-history-section {
  margin-bottom: 22px;
}
.history-section-heading {
  margin-bottom: 12px;
}
.history-section-heading h3 {
  margin: 0 0 5px;
  color: #f1d58a;
  font-size: 17px;
}
.history-section-heading p {
  margin: 0;
  color: #aeb7c5;
  font-size: 12px;
}
.service-history-list {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}
.service-history-card {
  overflow: hidden;
  border: 1px solid rgba(201,154,60,.35);
  border-radius: 11px;
  background: linear-gradient(135deg,#182b45,#101c30);
}
.service-history-summary {
  position: relative;
  width: 100%;
  padding: 18px;
  border: 0;
  background: transparent;
  color: inherit;
  font: inherit;
  text-align: left;
  cursor: pointer;
}
.service-history-summary:hover {
  background: rgba(32,51,78,.72);
}
.service-history-heading {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 10px;
}
.service-history-heading strong {
  color: #e5c36b;
  font-size: 13px;
}
.service-history-heading h4 {
  margin: 5px 0 0;
  color: #fff;
  font-size: 16px;
}
.service-history-card p {
  margin: 6px 0 0;
  color: #bfc8d6;
  font-size: 12px;
  line-height: 1.55;
}
.service-summary-chevron {
  position: absolute;
  right: 18px;
  bottom: 14px;
  color: #e5c36b;
  font-size: 24px;
}
.service-history-expanded {
  padding: 16px 18px 18px;
  border-top: 1px solid rgba(201,154,60,.18);
}
.service-history-expanded h4 {
  margin: 0 0 12px;
  color: #f1d58a;
  font-size: 13px;
}
.service-timeline {
  margin: 0;
  padding: 0;
  list-style: none;
}
.service-timeline-item {
  display: grid;
  grid-template-columns: 24px 1fr;
  min-height: 62px;
}
.service-timeline-rail {
  position: relative;
  display: flex;
  justify-content: center;
}
.service-timeline-rail::after {
  content: '';
  position: absolute;
  top: 17px;
  bottom: -17px;
  width: 2px;
  background: #394a62;
}
.service-timeline-item:last-child .service-timeline-rail::after {
  display: none;
}
.service-timeline-marker {
  position: relative;
  z-index: 1;
  width: 12px;
  height: 12px;
  margin-top: 5px;
  border: 2px solid #718096;
  border-radius: 50%;
  background: #101c30;
}
.service-timeline-item.completed .service-timeline-marker,
.service-timeline-item.current .service-timeline-marker {
  border-color: #e5c36b;
  background: #e5c36b;
}
.service-timeline-item.completed .service-timeline-rail::after,
.service-timeline-item.current .service-timeline-rail::after {
  background: #c99a3c;
}
.service-timeline-copy {
  padding-bottom: 14px;
}
.service-timeline-title {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
}
.service-timeline-title strong {
  color: #dfe5ed;
  font-size: 12px;
}
.service-timeline-item.pending .service-timeline-title strong,
.service-timeline-item.pending .service-timeline-copy p {
  color: #7f8ba0;
}
.service-timeline-item.current .service-timeline-title strong {
  color: #f1d58a;
}
.service-timeline-copy p {
  margin: 5px 0 0;
  color: #b9c3d1;
  font-size: 11px;
  line-height: 1.5;
}
.service-current-label {
  padding: 3px 7px;
  border-radius: 20px;
  background: rgba(201,154,60,.16);
  color: #f1d58a;
  font-size: 9px;
  font-weight: 700;
}
.service-cancelled {
  color: #f49b9b !important;
  font-weight: 700;
}
.history-card { overflow: hidden; border: 1px solid rgba(201,154,60,.35); border-radius:12px; background:linear-gradient(135deg,#182b45,#101c30); }
.history-summary { display:flex; align-items:center; width:100%; gap:18px; padding:19px 22px; border:0; background:transparent; color:#e0e5ed; font:inherit; text-align:left; cursor:pointer; }
.history-summary:hover { background: rgba(32,51,78,.72); }
.summary-copy { display:grid; flex:1; gap:5px; }
.summary-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:4px; }
.summary-title { color:#fff; font-size:20px; }
.completed-badge { padding:6px 10px; border-radius:99px; background:rgba(60,160,100,.17); color:#a8e6bd; font-size:12px; font-weight:700; }
.completed-badge.status-menunggu { background:rgba(230,176,65,.15); color:#f1c66c; }
.completed-badge.status-proses { background:rgba(73,155,220,.15); color:#80c4f4; }
.completed-badge.status-selesai { background:rgba(60,160,100,.17); color:#a8e6bd; }
.completed-badge.status-batal { background:rgba(220,85,85,.15); color:#f49b9b; }
.summary-detail { color:#bfc8d6; font-size:13px; line-height:1.55; }
.summary-chevron { color:#e5c36b; font-size:34px; }
.history-expanded { border-top:1px solid rgba(201,154,60,.18); }
.hearing-list { display:grid; gap:9px; padding:18px 22px; border-bottom:1px solid rgba(201,154,60,.18); }
.hearing-list h3, .timeline-section h3 { margin:0 0 12px; color:#fff; font-size:14px; }
.hearing-item { display:grid; gap:5px; padding:11px 13px; border-left:3px solid #e5c36b; background:rgba(201,154,60,.08); color:#c4cbd6; font-size:12px; }
.hearing-item strong { color:#f1d58a; }
.timeline-section { padding:20px 22px 8px; }
.stage-group { margin-bottom:12px; padding:13px 14px 3px; border:1px solid rgba(201,154,60,.15); border-radius:9px; background:rgba(8,18,32,.35); }
.stage-heading { display:flex; justify-content:space-between; padding-bottom:11px; border-bottom:1px solid rgba(201,154,60,.15); color:#d3dddf; font-size:13px; }
.stage-heading span { color:#8fe0b0; font-size:10px; }
.timeline { margin:12px 0 0; padding:0; list-style:none; }
.timeline-item { display:grid; grid-template-columns:72px 16px minmax(0,1fr); column-gap:8px; min-height:58px; padding-bottom:20px; }
.timeline-time { grid-column:1; color:#fff; font-size:12px; line-height:1.45; text-align:right; white-space:pre-line; }
.timeline-rail { position:relative; grid-column:2; display:flex; justify-content:center; }
.timeline-item:not(:last-child) .timeline-rail::after { position:absolute; top:15px; bottom:-20px; left:50%; width:1px; transform:translateX(-50%); background:#68727c; content:''; }
.timeline-marker { z-index:1; display:flex; align-items:center; justify-content:center; width:14px; height:14px; margin-top:2px; border-radius:50%; background:#aeb3b7; color:#102138; font-size:9px; font-weight:900; }
.timeline-marker::after { content:''; }
.timeline-item.is-complete .timeline-marker { background:#69c79a; }
.timeline-item.is-complete .timeline-marker::after { content:'✓'; }
.timeline-copy { grid-column:3; color:#e4e9f0; font-size:13px; }
.timeline-description { margin:6px 0 0; color:#fff; font-size:12px; line-height:1.55; white-space:pre-wrap; }
.timeline-item.is-current .timeline-marker { background:#e5c36b; }
.timeline-item.is-current .timeline-marker::after { content:''; }
.message { margin-bottom:16px; padding:12px 15px; border-radius:8px; }
.error-message { border:1px solid rgba(255,100,100,.35); background:rgba(180,55,55,.15); color:#ffb7b7; }
@media (max-width:700px) {
  .page-heading { align-items:flex-start; }
  .service-history-list { grid-template-columns: 1fr; }
  .history-summary { padding:16px; }
  .summary-heading { align-items:flex-start; }
  .summary-title { font-size:17px; }
}
</style>
