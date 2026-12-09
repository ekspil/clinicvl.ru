<script setup lang="ts">
import { clinic, doctor } from '~/data/clinic'

useClinicSeo(
  `${doctor.name} — терапевт Clean Clinic во Владивостоке`,
  'Фургал Анна Валерьевна, врач-терапевт и нутрициолог. Приём в Clean Clinic на улице Адмирала Горшкова, 8. Запись: +7 (924) 720-30-20.',
  '/vrachi',
)

const services = [
  { icon: 'stethoscope', text: 'Консультация терапевта: жалобы, осмотр, образ жизни' },
  { icon: 'flask', text: 'Назначение и расшифровка анализов' },
  { icon: 'scale', text: 'Программа снижения веса без жёстких диет' },
  { icon: 'droplet', text: 'Подбор капельниц, состав и дозировка' },
]
</script>

<template>
  <section class="page">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Врач</span></p>
      <div class="doctor-row">
        <img class="doctor-photo" :src="doctor.photo" :alt="doctor.name" width="336" height="420">
        <div class="doctor-copy">
          <p class="t-eyebrow">Ваш врач</p>
          <h1 class="t-h2">{{ doctor.name }}</h1>
          <p class="doctor-role">{{ doctor.role }}</p>
          <ul class="doctor-tags">
            <li><UiIcon name="stethoscope" :size="18" /> Терапевт</li>
            <li><UiIcon name="leaf" :size="18" /> Нутрициолог</li>
            <li><UiIcon name="shield" :size="18" /> Превентивная медицина</li>
          </ul>
          <p class="t-body">{{ doctor.text }}</p>
          <ul class="benefit-list">
            <li v-for="item in services" :key="item.text">
              <span class="icon-dot"><UiIcon :name="item.icon" :size="20" /></span>
              <span class="t-body">{{ item.text }}</span>
            </li>
          </ul>
          <PriceOffer note="первичный приём до 19 декабря" />
          <div class="ln-ctas">
            <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться к врачу</span></a>
            <a class="ln-btn ln-btn--ghost" :href="clinic.phoneHref"><span class="t-btnPlum">{{ clinic.phone }}</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <LeadSection goal="lead_vrach" page="Врач" title="Запишитесь к Анне Валерьевне" text="Администратор перезвонит и согласует удобные дату и время приёма." />
</template>
