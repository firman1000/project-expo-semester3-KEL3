<template>
  <div class="status-page">
    <div class="page-heading">
      <div>
        <span class="eyebrow">PANTAU-HUKUM / PEMANTAUAN</span>
        <h2>Status Antrean Saya</h2>
        <p>Pantau nomor antrean dan perkembangan layanan Anda.</p>
      </div>

      <button type="button" class="refresh-button" @click="$emit('refresh')">
        ↻ Perbarui Data
      </button>
    </div>

    <div class="summary-grid">
      <div class="summary-card">
        <div class="summary-icon">▤</div>
        <div>
          <p>Total Antrean</p>
          <h3>{{ antrean.length }}</h3>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon">◷</div>
        <div>
          <p>Menunggu</p>
          <h3>{{ hitungStatus('menunggu') }}</h3>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon">✓</div>
        <div>
          <p>Selesai</p>
          <h3>{{ hitungStatus('selesai') }}</h3>
        </div>
      </div>
    </div>

    <div class="status-panel">
      <div class="panel-heading">
        <div>
          <h3>Daftar Antrean Anda</h3>
          <p>Informasi antrean yang terdaftar pada akun Anda.</p>
        </div>
        <span class="total-pill">{{ antrean.length }} Data</span>
      </div>

      <div v-if="antrean.length === 0" class="empty-state">
        <div class="empty-icon">▤</div>
        <h3>Belum Ada Antrean</h3>
        <p>Anda belum memiliki antrean layanan hukum.</p>
      </div>

      <div v-else class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No.</th>
              <th>Nomor Antrean</th>
              <th>Nama Layanan</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="(item, index) in antrean"
              :key="item.id_antrean"
            >
              <td>{{ index + 1 }}</td>
              <td class="queue-number">
                A-{{ String(item.nomor_antrean).padStart(3, '0') }}
              </td>
              <td>{{ item.nama_layanan }}</td>
              <td>{{ formatTanggal(item.tanggal_antrean) }}</td>
              <td>
                <span
                  class="status-badge"
                  :class="String(item.status_antrean).toLowerCase()"
                >
                  {{ labelStatus(item.status_antrean) }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  antrean: {
    type: Array,
    default: () => []
  }
})

defineEmits(['refresh'])

function hitungStatus(status) {
  return props.antrean.filter(
    item => String(item.status_antrean).toLowerCase() === status
  ).length
}

function labelStatus(status) {
  const daftarStatus = {
    menunggu: 'Menunggu',
    dipanggil: 'Dipanggil',
    selesai: 'Selesai',
    batal: 'Dibatalkan'
  }

  return daftarStatus[String(status).toLowerCase()] || status
}

function formatTanggal(tanggal) {
  if (!tanggal) return '-'

  const bagian = String(tanggal).split('-')

  if (bagian.length !== 3) return tanggal

  return `${bagian[2]}-${bagian[1]}-${bagian[0]}`
}
</script>

<style scoped>
.status-page {
  width: 100%;
  color: #f4f0e7;
}

.page-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 28px;
}

.eyebrow {
  color: #c99a3c;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
}

.page-heading h2 {
  margin: 10px 0 7px;
  font-size: 27px;
  color: #fff;
}

.page-heading p,
.panel-heading p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
}

.refresh-button {
  border: 1px solid #b78a37;
  border-radius: 8px;
  padding: 11px 17px;
  background: transparent;
  color: #e5c36b;
  font-weight: 600;
  cursor: pointer;
}

.refresh-button:hover {
  background: #b78a37;
  color: #101c30;
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 18px;
  margin-bottom: 25px;
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 22px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.summary-icon {
  display: grid;
  place-items: center;
  width: 46px;
  height: 46px;
  border-radius: 10px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
  font-size: 23px;
}

.summary-card p {
  margin: 0 0 7px;
  color: #aeb7c5;
  font-size: 12px;
}

.summary-card h3 {
  margin: 0;
  color: #f1d58a;
  font-size: 25px;
}

.status-panel {
  overflow: hidden;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: #14243a;
}

.panel-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  padding: 23px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.panel-heading h3 {
  margin: 0 0 7px;
  color: #f1d58a;
  font-size: 17px;
}

.total-pill {
  padding: 7px 12px;
  border-radius: 20px;
  background: rgba(201, 154, 60, 0.15);
  color: #e5c36b;
  font-size: 12px;
  white-space: nowrap;
}

.table-wrap {
  width: 100%;
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  min-width: 650px;
}

th,
td {
  padding: 16px 18px;
  text-align: left;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
  font-size: 13px;
}

th {
  color: #e5c36b;
  background: rgba(255, 255, 255, 0.025);
  font-weight: 600;
}

td {
  color: #e0e5ed;
}

.queue-number {
  color: #f1d58a;
  font-weight: 700;
}

.status-badge {
  display: inline-block;
  padding: 6px 11px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.status-badge.menunggu {
  background: rgba(230, 176, 65, 0.15);
  color: #f1c66c;
}

.status-badge.dipanggil {
  background: rgba(73, 155, 220, 0.15);
  color: #80c4f4;
}

.status-badge.selesai {
  background: rgba(70, 175, 120, 0.15);
  color: #83d6a6;
}

.status-badge.batal {
  background: rgba(220, 85, 85, 0.15);
  color: #f49b9b;
}

.empty-state {
  padding: 55px 20px;
  text-align: center;
}

.empty-icon {
  margin-bottom: 15px;
  color: #c99a3c;
  font-size: 38px;
}

.empty-state h3 {
  margin: 0 0 8px;
  color: #f1d58a;
}

.empty-state p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
}

@media (max-width: 760px) {
  .page-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .summary-grid {
    grid-template-columns: 1fr;
  }

  .panel-heading {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>
