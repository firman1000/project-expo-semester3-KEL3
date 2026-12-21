<template>
  <section class="menu-page">
    <header class="page-heading">
      <div>
        <span class="eyebrow">LAYANAN PENGGUNA</span>
        <h2>Lacak Perkara</h2>
        <p>Pantau perkembangan perkara hukum Anda.</p>
      </div>
      <span class="heading-icon" aria-hidden="true">⚖</span>
    </header>

    <div class="information-card">
      <span class="card-icon" aria-hidden="true">⚖</span>
      <div>
        <h3>Informasi Perkara</h3>
        <p>
          Data perkara yang terhubung dengan akun Anda akan ditampilkan
          setelah fitur pelacakan perkara terhubung dengan API.
        </p>
      </div>
    </div>
  </section>
</template>

<style scoped>
.menu-page {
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
  color: #fff;
  font-size: 27px;
}

.page-heading p,
.information-card p {
  margin: 0;
  color: #aeb7c5;
  font-size: 13px;
  line-height: 1.7;
}

.heading-icon,
.card-icon {
  display: grid;
  flex: 0 0 auto;
  place-items: center;
  width: 48px;
  height: 48px;
  border: 1px solid rgba(201, 154, 60, 0.45);
  border-radius: 10px;
  background: rgba(201, 154, 60, 0.14);
  color: #e5c36b;
  font-size: 23px;
}

.information-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 28px;
  border: 1px solid rgba(201, 154, 60, 0.25);
  border-radius: 12px;
  background: linear-gradient(135deg, #182b45, #101c30);
}

.information-card h3 {
  margin: 0 0 8px;
  color: #f1d58a;
}
</style>
