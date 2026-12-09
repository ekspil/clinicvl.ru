<script setup lang="ts">
import { clinic } from '~/data/clinic'
import { drips, minDripPrice, rub } from '~/data/drips'

useClinicSeo(
  'Цены Clean Clinic на Горшкова, Владивосток',
  `Приём терапевта 91 ₽ вместо 2 000 ₽ до 19 декабря 2026. Ведение нутрициолога от 20 000 ₽. Капельницы от ${rub(minDripPrice)}, курс из 10 процедур — 10-я в подарок. Clean Clinic, улица Адмирала Горшкова, 8.`,
  '/ceny',
)

const visits = [
  { name: 'Приём терапевта', price: 2000, promo: true },
  { name: 'Приём нутрициолога', price: 2000, promo: false },
]

const plans = [
  { months: 1, label: '1 месяц', price: 20000 },
  { months: 3, label: '3 месяца', price: 45000 },
  { months: 6, label: '6 месяцев', price: 65000 },
  { months: 9, label: '9 месяцев', price: 90000 },
].map(plan => ({
  ...plan,
  perMonth: Math.round(plan.price / plan.months / 10) * 10,
  best: plan.months === 9,
}))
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
          <PriceOffer note="до 19 декабря 2026" />
          <p class="t-body">В честь открытия клиники во Владивостоке. Обычная цена — 2 000 ₽. По предварительной записи.</p>
          <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться</span></a>
        </article>
        <article class="member-card">
          <div class="member-top">
            <span class="icon-dot"><UiIcon name="droplet" :size="22" /></span>
          </div>
          <h2 class="t-title">Капельницы</h2>
          <p class="t-price">от {{ rub(minDripPrice) }}</p>
          <p class="t-body">Цена зависит от состава. Курсом выгоднее: при оплате 9 процедур 10-я — в подарок.</p>
          <a class="link-arrow" href="#drips-prices">Полный прайс ниже <UiIcon name="arrow" :size="18" /></a>
        </article>
        <article class="member-card">
          <div class="member-top">
            <span class="icon-dot"><UiIcon name="flask" :size="22" /></span>
          </div>
          <h2 class="t-title">Анализы</h2>
          <p class="t-price price-text">по назначению</p>
          <p class="t-body">Анализы крови и исследование любых биоматериалов. Список и стоимость называют заранее.</p>
          <NuxtLink class="link-arrow" to="/chek-apy">Об анализах <UiIcon name="arrow" :size="18" /></NuxtLink>
        </article>
      </div>

      <div id="visits" class="price-block">
        <div class="price-block-head">
          <h2 class="t-h2">Приёмы и ведение</h2>
          <p class="t-body">Врач-терапевт и нутрициолог — по предварительной записи.</p>
        </div>
        <ul class="price-rows">
          <li v-for="item in visits" :key="item.name">
            <span class="price-name">{{ item.name }}</span>
            <span v-if="item.promo" class="price-promo">
              <s>{{ rub(item.price) }}</s>
              <span class="price-sum">91 ₽</span>
              <span class="price-note">до 19 декабря</span>
            </span>
            <span v-else class="price-sum">{{ rub(item.price) }}</span>
          </li>
        </ul>

        <h3 class="t-title plan-title">Ведение нутрициолога</h3>
        <div class="plan-grid">
          <article v-for="plan in plans" :key="plan.months" class="plan-card" :class="{ 'plan-card--best': plan.best }">
            <span v-if="plan.best" class="price-badge">Выгоднее всего</span>
            <p class="plan-term">{{ plan.label }}</p>
            <p class="t-price plan-price">{{ rub(plan.price) }}</p>
            <p class="t-small">{{ plan.months === 1 ? 'сопровождение в течение месяца' : `≈ ${rub(plan.perMonth)} в месяц` }}</p>
          </article>
        </div>
      </div>

      <div id="drips-prices" class="price-block">
        <div class="price-block-head">
          <h2 class="t-h2">Прайс на капельницы</h2>
          <p class="t-body">Курсом выгоднее: 5 процедур со скидкой, а при оплате 9 процедур 10-я — в подарок.</p>
        </div>
        <div class="drip-table-wrap">
          <table class="drip-table">
            <thead>
              <tr>
                <th scope="col">Капельница</th>
                <th scope="col">1 процедура</th>
                <th scope="col">5 процедур</th>
                <th scope="col" class="drip-table-gift">9 процедур <span>10-я в подарок</span></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in drips" :key="item.name">
                <th scope="row">{{ item.name }}</th>
                <td data-label="1 процедура">{{ rub(item.price) }}</td>
                <td data-label="5 процедур">{{ rub(item.course5) }}</td>
                <td data-label="9 + 1 в подарок" class="drip-table-gift">{{ rub(item.course10) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <p class="t-fine">{{ clinic.disclaimer }} Описание составов — на странице <NuxtLink to="/iv-terapiya">«Капельницы»</NuxtLink>.</p>
      </div>
    </div>
  </section>

  <LeadSection goal="lead_ceny" page="Цены" />
</template>
