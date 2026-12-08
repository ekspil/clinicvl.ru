<script setup lang="ts">
import { clinic } from '~/data/clinic'

useClinicSeo(
  'Анализы перед капельницей — Clean Clinic Владивосток',
  'Перед курсом капельниц в Clean Clinic на Горшкова терапевт назначает анализы индивидуально: общий, клинический и биохимический.',
  '/chek-apy',
)
</script>

<template>
  <section class="page">
    <div class="ln-inner prose">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Анализы</span></p>
      <p class="t-eyebrow">Лаборатория</p>
      <h1 class="t-h2">Анализы перед курсом</h1>
      <p class="t-lead">На филиале указаны общий, клинический и биохимический анализ крови. Назначает их терапевт, под задачу, а не одним пакетом для всех.</p>
      <ul class="tick">
        <li>Список называют до взятия крови</li>
        <li>Старые бланки приносите с собой</li>
        <li>Капельницу без приёма не ставят</li>
      </ul>
      <a class="ln-btn ln-btn--primary" :href="clinic.phoneHref"><span class="t-btn">Записаться</span></a>
      <LeadForm goal="lead_analizy" page="Анализы" />
    </div>
  </section>
</template>
