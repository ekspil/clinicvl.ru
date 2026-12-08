<script setup lang="ts">
import { clinic, doctor } from '~/data/clinic'

useClinicSeo(
  `${doctor.name} — терапевт Clean Clinic во Владивостоке`,
  'Фургал Анна Валерьевна, врач-терапевт и нутрициолог. Приём в Clean Clinic на улице Адмирала Горшкова, 8. Запись: +7 (924) 720-30-20.',
  '/vrachi',
)
</script>

<template>
  <section class="page">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Врач</span></p>
      <div class="doctor-row">
        <img class="doctor-photo" :src="doctor.photo" :alt="doctor.name" width="336" height="420">
        <div class="prose">
          <p class="t-eyebrow">{{ doctor.role }}</p>
          <h1 class="t-h2">{{ doctor.name }}</h1>
          <p class="t-lead">{{ doctor.focus }}. Приём в Clean Clinic на улице Адмирала Горшкова, 8.</p>
          <PriceOffer note="до 31 декабря 2026" />
          <p class="t-body">Первичный приём: обычно 2 000 ₽, до 31 декабря 2026 года — 91 ₽. Разберём жалобы и анализы, проведём осмотр и решим, нужна ли капельница.</p>
          <p class="t-body">{{ doctor.text }}</p>
          <div class="ln-ctas">
            <a class="ln-btn ln-btn--primary" :href="clinic.phoneHref"><span class="t-btn">Позвонить</span></a>
            <NuxtLink class="ln-btn ln-btn--ghost" to="/kontakty"><span class="t-btnPlum">Оставить заявку</span></NuxtLink>
          </div>
          <p class="t-small">{{ clinic.city }}, {{ clinic.address }}. Запись заранее.</p>
          <LeadForm goal="lead_vrach" page="Врач" />
        </div>
      </div>
    </div>
  </section>
</template>
