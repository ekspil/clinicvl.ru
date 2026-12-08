<script setup lang="ts">
import { clinic } from '~/data/clinic'
import { drips } from '~/data/drips'

useClinicSeo(
  'Капельницы во Владивостоке — Clean Clinic на Горшкова',
  'Каталог капельниц Clean Clinic на улице Адмирала Горшкова, 8: фото, описание и цена. Назначение только после приёма терапевта.',
  '/iv-terapiya',
)
</script>

<template>
  <section class="page">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Капельницы</span></p>
      <p class="t-eyebrow">Инфузии</p>
      <h1 class="t-h2">Капельницы</h1>
      <p class="t-lead">Те же составы, что на странице филиала: картинка, название и цена. Ставят их после приёма врача и нужных анализов. Препараты зарегистрированы и разрешены в РФ.</p>
      <div class="drip-grid">
        <article v-for="item in drips" :key="item.name" class="drip-card">
          <img v-if="item.image" :src="item.image" :alt="item.name" width="330" height="529" loading="lazy">
          <div class="drip-body">
            <h2 class="t-title">{{ item.name }}</h2>
            <p v-if="item.price" class="t-price">{{ item.price }}</p>
            <p class="t-body">{{ item.text }}</p>
          </div>
        </article>
      </div>
      <a class="ln-btn ln-btn--primary" :href="clinic.phoneHref"><span class="t-btn">Записаться {{ clinic.phone }}</span></a>
      <LeadForm goal="lead_kapelnicy" page="Капельницы" />
    </div>
  </section>
</template>
