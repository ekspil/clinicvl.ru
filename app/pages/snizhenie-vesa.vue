<script setup lang="ts">
import { clinic } from '~/data/clinic'
import { drips, rub } from '~/data/drips'

useClinicSeo(
  'Снижение веса под контролем врача во Владивостоке — Clean Clinic',
  'Программа снижения веса в Clean Clinic на Горшкова, 8: консультация терапевта, анализы и капельницы по назначению. Приём 91 ₽ до 19 декабря 2026.',
  '/snizhenie-vesa',
)

const reasons = [
  { icon: 'activity', title: 'Замедленный обмен веществ', text: 'Организм тратит меньше энергии, чем вы ожидаете.' },
  { icon: 'pill', title: 'Дефицит витаминов и микроэлементов', text: 'Мешает нормальному обмену и даёт постоянную усталость.' },
  { icon: 'heart', title: 'Гормональный фон', text: 'Влияет на аппетит, отёки и распределение жира.' },
  { icon: 'moon', title: 'Сон и стресс', text: 'Недосып и напряжение тормозят снижение веса.' },
]

const steps = [
  { icon: 'stethoscope', title: 'Консультация', text: 'Терапевт разбирает жалобы, питание, образ жизни и уже сданные анализы.' },
  { icon: 'flask', title: 'Анализы', text: 'Только нужные показатели: анализы крови и других биоматериалов.' },
  { icon: 'clipboard', title: 'Программа', text: 'Персональный план и, если нужно, курс капельниц для поддержки обмена веществ.' },
  { icon: 'trend', title: 'Контроль', text: 'Повторные визиты, отслеживание динамики и корректировка программы.' },
]

const picks = ['Экспресс-похудение', 'Очищение +', 'Поддержка печени']
  .map(name => drips.find(item => item.name === name))
  .filter(item => item !== undefined)
</script>

<template>
  <section class="page page-hero-wrap">
    <div class="ln-inner">
      <p class="crumbs"><NuxtLink to="/">Главная</NuxtLink><span>/</span><span>Снижение веса</span></p>
      <div class="page-hero">
        <div class="page-hero-copy">
          <p class="t-eyebrow">Программа снижения веса</p>
          <h1 class="t-display page-h1">Похудеть без лишних усилий — <span>под контролем врача</span></h1>
          <p class="t-lead">Не просто избавляем от лишнего, а находим медицинскую причину. Программа строится на консультации терапевта и ваших анализах.</p>
          <ul class="hero-checks">
            <li><UiIcon name="check" :size="18" /> Без жёстких ограничений в питании</li>
            <li><UiIcon name="check" :size="18" /> Индивидуальный план от врача</li>
            <li><UiIcon name="check" :size="18" /> Капельницы для поддержки обмена веществ — по назначению</li>
          </ul>
          <PriceOffer note="консультация до 19 декабря" />
          <div class="ln-ctas">
            <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться на консультацию</span></a>
            <a class="ln-btn ln-btn--ghost" :href="clinic.phoneHref"><span class="t-btnPlum">{{ clinic.phone }}</span></a>
          </div>
        </div>
        <figure class="page-hero-photo">
          <img src="/img/weight-loss.jpg" alt="Женщина измеряет талию сантиметровой лентой" width="1152" height="864" loading="eager">
        </figure>
      </div>
    </div>
  </section>

  <section class="section section-veil">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">Почему вес стоит</p>
        <h2 class="t-h2">Дело не в силе воли</h2>
        <p class="t-lead">Если вы едите немного и двигаетесь, а вес не уходит, у этого обычно есть причина. Вот самые частые.</p>
      </div>
      <div class="task-grid task-grid--4">
        <article v-for="item in reasons" :key="item.title" class="task-card">
          <span class="icon-dot icon-dot--lg"><UiIcon :name="item.icon" :size="26" /></span>
          <h3 class="t-title">{{ item.title }}</h3>
          <p class="t-small">{{ item.text }}</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-deep">
    <div class="stack">
      <div class="section-head section-head--left">
        <p class="t-eyebrowBlush">Как проходит программа</p>
        <h2 class="t-h2Cream">Четыре шага к результату</h2>
      </div>
      <div class="how-grid">
        <article v-for="(step, index) in steps" :key="step.title">
          <div class="how-top">
            <span class="icon-dot icon-dot--dark"><UiIcon :name="step.icon" :size="22" /></span>
            <span class="t-no" style="color: var(--c-blush)">№ 0{{ index + 1 }}</span>
          </div>
          <h3 class="t-titleCream">{{ step.title }}</h3>
          <p class="t-bodyCream">{{ step.text }}</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">IV-терапия</p>
        <h2 class="t-h2">Капельницы в программе снижения веса</h2>
        <p class="t-lead">Назначаются врачом после консультации. Состав и курс подбираются индивидуально.</p>
      </div>
      <div class="drip-grid">
        <article v-for="item in picks" :key="item.name" class="drip-card">
          <img :src="item.image" :alt="`Капельница «${item.name}»`" width="330" height="529" loading="lazy">
          <div class="drip-body">
            <h3 class="t-title">{{ item.name }}</h3>
            <p class="t-body">{{ item.text }}</p>
            <p class="t-price drip-price">{{ rub(item.price) }}</p>
            <p class="drip-course">Курс 9 + 1 в подарок — <b>{{ rub(item.course10) }}</b></p>
          </div>
        </article>
      </div>
      <p class="t-fine">{{ clinic.disclaimer }} Результат индивидуален.</p>
    </div>
  </section>

  <LeadSection goal="lead_ves" page="Снижение веса" title="Начните с консультации терапевта" />
</template>
