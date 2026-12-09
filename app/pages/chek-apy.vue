<script setup lang="ts">
import { clinic } from '~/data/clinic'

useClinicSeo(
  'Анализы крови во Владивостоке — Clean Clinic на Горшкова',
  'Анализы крови и исследование любых биоматериалов в Clean Clinic на Горшкова, 8. Анализы назначает терапевт индивидуально, расшифровка на приёме.',
  '/chek-apy',
)

const tests = [
  { icon: 'tube', title: 'Общий анализ крови', text: 'Базовая оценка здоровья: признаки воспаления, анемии и других отклонений.' },
  { icon: 'flask', title: 'Исследование любых биоматериалов', text: 'Моча, мазки, соскобы и другие материалы — проведём лабораторное исследование того, что назначил врач.' },
  { icon: 'activity', title: 'Биохимический анализ крови', text: 'Работа печени и почек, обмен веществ, показатели, важные при снижении веса.' },
]

const rules = [
  { icon: 'clipboard', text: 'Анализы назначает терапевт под вашу задачу — без лишних показателей' },
  { icon: 'tag', text: 'Список и стоимость вы знаете до взятия крови' },
  { icon: 'stethoscope', text: 'Расшифровка результатов — на приёме у врача' },
  { icon: 'calendar', text: 'Берите с собой анализы, сданные ранее: врач их учтёт' },
]
</script>

<template>
  <section class="page page-hero-wrap">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Анализы</span></p>
      <div class="page-hero">
        <div class="page-hero-copy">
          <p class="t-eyebrow">Лабораторная диагностика</p>
          <h1 class="t-display page-h1">Анализы, <span>которые действительно нужны</span></h1>
          <p class="t-lead">Перед программой снижения веса или курсом капельниц врач назначает обследование индивидуально — по вашим жалобам и целям.</p>
          <ul class="hero-checks">
            <li v-for="item in rules" :key="item.text"><UiIcon :name="item.icon" :size="18" /> {{ item.text }}</li>
          </ul>
          <div class="ln-ctas">
            <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться к терапевту</span></a>
            <a class="ln-btn ln-btn--ghost" :href="clinic.phoneHref"><span class="t-btnPlum">{{ clinic.phone }}</span></a>
          </div>
        </div>
        <figure class="page-hero-photo">
          <img src="/img/program-labs.jpg" alt="Пробирки с кровью для лабораторных анализов" width="1152" height="864" loading="eager">
        </figure>
      </div>
    </div>
  </section>

  <section class="section section-veil">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">Что сдаём</p>
        <h2 class="t-h2">Исследования в клинике</h2>
      </div>
      <div class="task-grid task-grid--3">
        <article v-for="item in tests" :key="item.title" class="task-card">
          <span class="icon-dot icon-dot--lg"><UiIcon :name="item.icon" :size="26" /></span>
          <h3 class="t-title">{{ item.title }}</h3>
          <p class="t-small">{{ item.text }}</p>
        </article>
      </div>
      <p class="t-body">Как подготовиться к сдаче крови, администратор подскажет при записи.</p>
    </div>
  </section>

  <LeadSection goal="lead_analizy" page="Анализы" title="Запишитесь к терапевту" text="Врач посмотрит жалобы и уже имеющиеся результаты и назначит только нужные анализы." />
</template>
