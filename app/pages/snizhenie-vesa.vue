<script setup lang="ts">
import { clinic } from '~/data/clinic'

useClinicSeo(
  'Капельницы при снижении веса — Clean Clinic Владивосток',
  'Составы вроде «Экспресс похудение» в Clean Clinic на Горшкова назначает терапевт после приёма. Отдельной программы с обещанием килограммов нет.',
  '/snizhenie-vesa',
)
</script>

<template>
  <section class="page">
    <div class="ln-inner prose">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Снижение веса</span></p>
      <p class="t-eyebrow">По назначению</p>
      <h1 class="t-h2">Если задача — вес</h1>
      <p class="t-lead">На филиале есть состав «Экспресс похудение». Его не ставят с улицы и не обещают число килограммов: сначала приём терапевта.</p>
      <p class="t-body">Врач смотрит, уместна ли инфузия, какие анализы нужны и чего от процедуры ждать не стоит. Отказ от капельницы — нормальный итог консультации.</p>
      <a class="ln-btn ln-btn--primary" :href="clinic.phoneHref"><span class="t-btn">Записаться на приём</span></a>
      <LeadForm goal="lead_ves" page="Снижение веса" />
    </div>
  </section>
</template>
