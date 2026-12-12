<script setup lang="ts">
import { clinic, doctor } from '~/data/clinic'

useClinicSeo(
  'Контакты Clean Clinic, улица Адмирала Горшкова, 8, Владивосток',
  'Адрес: г. Владивосток, ул. Адмирала Горшкова, 8. Телефон +7 (924) 720-30-20. Приём терапевта по предварительной записи.',
  '/kontakty',
)

const authorities = [
  {
    title: 'Министерство здравоохранения Приморского края',
    lines: ['690007, г. Владивосток, ул. 1-я Морская, д. 2', 'Телефон: (423) 241-35-14'],
  },
  {
    title: 'Территориальный орган Росздравнадзора по Приморскому краю',
    lines: ['690091, г. Владивосток, ул. Мордовцева, д. 3, 9-й этаж, офис 907', 'Телефон: (423) 222-42-46'],
  },
  {
    title: 'Управление Роспотребнадзора по Приморскому краю',
    lines: ['690095, г. Владивосток, ул. Сельская, д. 3'],
  },
]
</script>

<template>
  <section class="page">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Контакты</span></p>
      <div class="section-head section-head--left">
        <p class="t-eyebrow">Контакты</p>
        <h1 class="t-display page-h1">Clean Clinic <span>на Горшкова</span></h1>
        <p class="t-lead">Приём врача-терапевта и капельницы по назначению. Запись предварительная — по телефону или через форму.</p>
      </div>
      <div class="contact-cards">
        <a class="contact-card" :href="clinic.phoneHref">
          <span class="icon-dot icon-dot--lg"><UiIcon name="phone" :size="24" /></span>
          <span class="t-small">Телефон для записи</span>
          <span class="t-title">{{ clinic.phone }}</span>
        </a>
        <a class="contact-card" :href="clinic.map" target="_blank" rel="noopener">
          <span class="icon-dot icon-dot--lg"><UiIcon name="pin" :size="24" /></span>
          <span class="t-small">Адрес · {{ clinic.postal }}</span>
          <span class="t-title">г. {{ clinic.city }}, {{ clinic.address }}</span>
        </a>
        <a class="contact-card" :href="clinic.instagram" target="_blank" rel="noopener">
          <span class="icon-dot icon-dot--lg"><UiIcon name="instagram" :size="24" /></span>
          <span class="t-small">Instagram</span>
          <span class="t-title">{{ clinic.instagramLabel }}</span>
        </a>
        <a class="contact-card" :href="`mailto:${clinic.email}`">
          <span class="icon-dot icon-dot--lg"><UiIcon name="mail" :size="24" /></span>
          <span class="t-small">Почта</span>
          <span class="t-title">{{ clinic.email }}</span>
        </a>
      </div>
    </div>
  </section>

  <LeadSection goal="lead_kontakty" page="Контакты" />

  <section id="info" class="section">
    <div class="stack">
      <div class="section-head section-head--left">
        <p class="t-eyebrow">Документы</p>
        <h2 class="t-h2">Информация для пациентов</h2>
      </div>
      <div class="info-grid">
        <article class="info-card">
          <h3 class="t-title">Виды медицинской помощи</h3>
          <p class="t-body">Медицинская помощь в амбулаторных условиях: приём врача-терапевта и инфузионные процедуры в процедурном кабинете по назначению врача — в пределах лицензии. Госпитализация, помощь в условиях дневного и круглосуточного стационара не оказываются.</p>
          <h3 class="t-title">Лицензия</h3>
          <p class="t-body">Лицензия на медицинскую деятельность Л041-01023-25/07925912 от 30.10.2026. Выдана Министерством здравоохранения Приморского края, статус — действует. <a href="/docs/vypiska-reestr-licenziy.pdf" target="_blank" rel="noopener">Лицензия</a>.</p>
          <h3 class="t-title">Медицинские работники</h3>
          <p class="t-body">{{ doctor.name }} — врач-терапевт.</p>
          <h3 class="t-title">Бесплатная медицинская помощь</h3>
          <p class="t-body">Оказывается в рамках Программы государственных гарантий на 2026 год и на плановый период 2027 и 2028 годов (постановление Правительства РФ от 29.12.2025 № 2188) и территориальной программы госгарантий Приморского края на 2026 год.</p>
        </article>
        <article class="info-card">
          <h3 class="t-title">Контролирующие органы</h3>
          <div v-for="item in authorities" :key="item.title" class="info-item">
            <p class="t-bodyStrong">{{ item.title }}</p>
            <p v-for="line in item.lines" :key="line" class="t-small">{{ line }}</p>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>
