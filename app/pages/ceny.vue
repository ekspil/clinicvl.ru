<script setup lang="ts">
import { clinic } from '~/data/clinic'
import { drips } from '~/data/drips'

useClinicSeo(
  'Цены Clean Clinic на Горшкова, Владивосток',
  'Приём терапевта 91 ₽ вместо 2 000 ₽ до 31 декабря 2026. Капельницы от 3 500 ₽. Clean Clinic, улица Адмирала Горшкова, 8.',
  '/ceny',
)

const priceValue = (price: string) => Number(price.replace(/\D/g, ''))
const list = [...drips].sort((a, b) => priceValue(a.price) - priceValue(b.price) || a.name.localeCompare(b.name, 'ru'))
</script>

<template>
  <section class="page">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Цены</span></p>
      <div class="section-head section-head--left">
        <p class="t-eyebrow">Прайс</p>
        <h1 class="t-display page-h1">Цены на услуги</h1>
        <p class="t-lead">Состав капельницы и итоговую стоимость врач называет до начала процедуры.</p>
      </div>

      <div class="member-grid">
        <article class="member-card member-card--accent">
          <div class="member-top">
            <span class="icon-dot"><UiIcon name="stethoscope" :size="22" /></span>
            <span class="price-badge">Акция</span>
          </div>
          <h2 class="t-title">Приём врача-терапевта</h2>
          <PriceOffer note="до 31 декабря 2026" />
          <p class="t-body">В честь открытия клиники во Владивостоке. Обычная цена — 2 000 ₽. По предварительной записи.</p>
          <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться</span></a>
        </article>
        <article class="member-card">
          <div class="member-top">
            <span class="icon-dot"><UiIcon name="droplet" :size="22" /></span>
          </div>
          <h2 class="t-title">Капельницы</h2>
          <p class="t-price">от 3 500 ₽</p>
          <p class="t-body">Цена зависит от состава. Курс назначает врач после консультации.</p>
          <a class="link-arrow" href="#prices">Полный прайс ниже <UiIcon name="arrow" :size="18" /></a>
        </article>
        <article class="member-card">
          <div class="member-top">
            <span class="icon-dot"><UiIcon name="flask" :size="22" /></span>
          </div>
          <h2 class="t-title">Анализы крови</h2>
          <p class="t-price price-text">по назначению</p>
          <p class="t-body">Общий, клинический и биохимический. Список и стоимость называют до взятия крови.</p>
          <NuxtLink class="link-arrow" to="/chek-apy">Об анализах <UiIcon name="arrow" :size="18" /></NuxtLink>
        </article>
      </div>

      <div id="prices" class="price-table">
        <h2 class="t-h2">Капельницы</h2>
        <ul>
          <li v-for="item in list" :key="item.name">
            <span class="price-name">{{ item.name }}</span>
            <span class="price-dots" aria-hidden="true" />
            <span class="price-sum">{{ item.price }}</span>
          </li>
        </ul>
        <p class="t-fine">{{ clinic.disclaimer }} Описание составов — на странице <NuxtLink to="/iv-terapiya">«Капельницы»</NuxtLink>.</p>
      </div>
    </div>
  </section>

  <LeadSection goal="lead_ceny" page="Цены" />
</template>
