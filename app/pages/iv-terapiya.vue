<script setup lang="ts">
import { clinic } from '~/data/clinic'
import { drips, rub } from '~/data/drips'

useClinicSeo(
  'Капельницы во Владивостоке — Clean Clinic на Горшкова',
  'Каталог капельниц Clean Clinic на улице Адмирала Горшкова, 8: состав, описание и цена. Назначение только после приёма терапевта.',
  '/iv-terapiya',
)

const facts = [
  { icon: 'droplet', title: 'Большой выбор капельниц', text: 'из 35 видов компонентов' },
  { icon: 'shield', title: 'Проверенные препараты', text: 'зарегистрированы в РФ' },
  { icon: 'stethoscope', title: 'По назначению врача', text: 'с точной дозировкой' },
  { icon: 'clock', title: 'Без очередей', text: 'по предварительной записи' },
]
</script>

<template>
  <section class="page page-hero-wrap">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Капельницы</span></p>
      <div class="page-hero">
        <div class="page-hero-copy">
          <p class="t-eyebrow">IV-терапия</p>
          <h1 class="t-display page-h1">Капельницы <span>для здоровья и красоты</span></h1>
          <p class="t-lead">Инфузионная терапия — прямое введение в кровоток витаминов, микроэлементов и лекарственных препаратов. Так нужные вещества начинают работать быстрее.</p>
          <ul class="hero-checks">
            <li><UiIcon name="check" :size="18" /> С точной дозировкой</li>
            <li><UiIcon name="check" :size="18" /> Под контролем медперсонала</li>
            <li><UiIcon name="check" :size="18" /> В комфортных условиях</li>
          </ul>
          <div class="ln-ctas">
            <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться на консультацию</span></a>
            <a class="ln-btn ln-btn--ghost" :href="clinic.phoneHref"><span class="t-btnPlum">{{ clinic.phone }}</span></a>
          </div>
        </div>
        <figure class="page-hero-photo">
          <img src="/img/program-iv.jpg" alt="Кресло для инфузионной терапии и капельница" width="1152" height="864" loading="eager">
        </figure>
      </div>
    </div>
  </section>

  <section class="band">
    <div class="trust">
      <article v-for="item in facts" :key="item.title">
        <span class="icon-dot"><UiIcon :name="item.icon" :size="22" /></span>
        <div>
          <p class="t-bodyStrong">{{ item.title }}</p>
          <p class="t-small">{{ item.text }}</p>
        </div>
      </article>
    </div>
  </section>

  <section class="section section-veil">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">Каталог</p>
        <h2 class="t-h2">Капельницы и цены</h2>
        <p class="t-lead">Перед курсом врач проводит консультацию, при необходимости назначает анализы и готовит индивидуальную программу.</p>
      </div>
      <div class="drip-grid">
        <article v-for="item in drips" :key="item.name" class="drip-card">
          <img :src="item.image" :alt="`Капельница «${item.name}»`" width="330" height="529" loading="lazy">
          <div class="drip-body">
            <h2 class="t-title">{{ item.name }}</h2>
            <p class="t-body">{{ item.text }}</p>
            <p class="t-price drip-price">{{ rub(item.price) }}</p>
            <p class="drip-course">Курс 9 + 1 в подарок — <b>{{ rub(item.course10) }}</b></p>
          </div>
        </article>
      </div>
      <p class="t-fine">{{ clinic.disclaimer }}</p>
    </div>
  </section>

  <LeadSection goal="lead_kapelnicy" page="Капельницы" title="Подберём капельницу на консультации" text="Терапевт оценит состояние и назначит подходящий состав. Без консультации капельницы не ставятся." />
</template>
