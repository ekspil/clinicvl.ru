<script setup lang="ts">
import { clinic } from '~/data/clinic'

useClinicSeo(
  'Цены Clean Clinic на Горшкова, Владивосток',
  'Приём терапевта 91 ₽ вместо 2 000 ₽ до 31 декабря 2026. Капельницы от 3 500 ₽. Clean Clinic, улица Адмирала Горшкова, 8.',
  '/ceny',
)
</script>

<template>
  <section class="page">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Цены</span></p>
      <p class="t-eyebrow">Прайс</p>
      <h1 class="t-h2">Цены</h1>
      <p class="t-lead">Цифры с публичной страницы филиала. Состав капельницы и итоговую сумму подтверждают до процедуры.</p>
      <div class="member-grid">
        <article class="member-card">
          <h2 class="t-title">Приём терапевта</h2>
          <PriceOffer note="до 31 декабря 2026" />
          <p class="t-body">Обычная цена 2 000 ₽. По предварительной записи.</p>
        </article>
        <article class="member-card">
          <h2 class="t-title">Капельницы</h2>
          <p class="t-price">от 3 500 ₽</p>
          <p class="t-body">Дальше по составу: 4 500, 5 000, 5 500, 6 000 и 6 500 ₽.</p>
          <NuxtLink class="t-btnPlum" to="/iv-terapiya">Список составов</NuxtLink>
        </article>
      </div>
      <a class="ln-btn ln-btn--primary" :href="clinic.phoneHref"><span class="t-btn">{{ clinic.phone }}</span></a>
      <LeadForm goal="lead_ceny" page="Цены" />
    </div>
  </section>
</template>
