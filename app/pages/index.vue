<script setup lang="ts">
import { clinic, doctor } from '~/data/clinic'
import { drips } from '~/data/drips'

useClinicSeo(
  'Clean Clinic на Горшкова — терапевт и капельницы во Владивостоке',
  'Clean Clinic на улице Адмирала Горшкова, 8 во Владивостоке. Приём врача-терапевта Анны Валерьевны Фургал и инфузионная терапия по назначению. Телефон +7 (924) 720-30-20.',
  '/',
)

const photo = clinic.photo

const programs = [
  {
    n: '01',
    title: 'Приём терапевта',
    kicker: 'С него начинается всё',
    text: 'Анна Валерьевна Фургал смотрит жалобы, анализы и решает, нужна ли капельница. Можно уйти только с планом обследования.',
    points: ['Консультация по записи', 'Разбор уже сданных анализов', 'С 1 по 31 декабря 2026'],
    price: '91 ₽',
    oldPrice: '2 000 ₽',
    unit: 'до 31 декабря',
    pos: 'center',
    to: '/vrachi',
  },
  {
    n: '02',
    title: 'Капельницы',
    kicker: 'Только по назначению',
    text: 'Более 250 составов и 35 компонентов. Препараты зарегистрированы и разрешены в РФ. Курс собирают после анализов.',
    points: ['Точная дозировка', 'Контроль медперсонала', 'Процедурный кабинет, без очереди'],
    price: 'от 3 500 ₽',
    oldPrice: '',
    unit: '',
    pos: '30% center',
    to: '/iv-terapiya',
  },
  {
    n: '03',
    title: 'Анализы',
    kicker: 'Перед курсом, не вместо врача',
    text: 'Общий, клинический и биохимический анализ крови назначают индивидуально. Список и стоимость называют до взятия крови.',
    points: ['Под задачу, не «всё сразу»', 'Расшифровка на приёме', 'Старые бланки тоже смотрим'],
    price: 'на приёме',
    oldPrice: '',
    unit: '',
    pos: '70% center',
    to: '/chek-apy',
  },
]

const steps = [
  { n: '01', title: 'Запись', text: 'Звонок или заявка. Администратор называет день и время. Приём только по записи.' },
  { n: '02', title: 'Консультация', text: 'Терапевт разбирает жалобы, лекарства и анализы, которые уже есть.' },
  { n: '03', title: 'Назначение', text: 'Капельницу ставят, если она уместна. Состав и цена известны до начала.' },
  { n: '04', title: 'Контроль', text: 'Повторный визит, если курс этого требует. От процедуры можно отказаться.' },
]
</script>

<template>
  <section id="hero">
    <div class="ln-inner">
      <div class="ln-plates">
        <figure class="ln-plate ln-plate--tall">
          <img src="/img/hero-person.jpg" alt="Пациентка в мягком свете" width="1000" height="1503" loading="eager" fetchpriority="high" style="object-position: 68% 30%">
        </figure>
        <figure class="ln-plate ln-plate--short">
          <img src="/img/hero-right.jpg" alt="Девушка после программы, руки на поясе" width="1106" height="1382" loading="eager" style="object-position: center 22%">
        </figure>
      </div>
      <div class="ln-copy">
        <p class="t-eyebrow">Терапевт · Владивосток · Горшкова, 8</p>
        <h1 class="t-display ln-h1">Поможем похудеть<br>без <span>ограничений</span>,<br>без <span>диет</span> и без <span>спорта</span></h1>
        <p class="t-lead ln-lead">Не просто уберём лишнее, а найдём медицинскую причину. Приём Анны Валерьевны Фургал, капельница — если врач её назначит.</p>
        <div class="ln-ctas">
          <a class="ln-btn ln-btn--primary" :href="clinic.phoneHref"><span class="t-btn">Позвонить</span></a>
          <a class="ln-btn ln-btn--ghost" href="#how"><span class="t-btnPlum">Как проходит приём</span></a>
        </div>
        <dl class="ln-terms">
          <div>
            <dt>Консультация</dt>
            <dd>По записи. Обычная цена 2 000 ₽, до 31 декабря 2026 года — 91 ₽.</dd>
          </div>
          <div>
            <dt>Назначение</dt>
            <dd>Капельницу проводят после приёма врача, с дозировкой и под контролем персонала.</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

  <section id="trust" class="band">
    <div class="trust">
      <article>
        <p class="t-eyebrow">Врач</p>
        <p class="t-bodyStrong">{{ doctor.name }}</p>
      </article>
      <article>
        <p class="t-eyebrow">Препараты</p>
        <p class="t-bodyStrong">Зарегистрированы и разрешены в РФ</p>
      </article>
      <article>
        <p class="t-eyebrow">Капельницы</p>
        <p class="t-bodyStrong">Более 250 составов</p>
      </article>
      <article>
        <p class="t-eyebrow">Телефон</p>
        <p class="t-bodyStrong">{{ clinic.phone }}</p>
      </article>
    </div>
  </section>

  <section id="programs" class="section">
    <div class="stack center">
      <div class="stack center" style="gap: 14px">
        <p class="t-eyebrow">С чего начать</p>
        <h2 class="t-h2">Три входа в клинику</h2>
        <p class="t-lead">Любой визит начинается с записи. Дальше остаётся то, что врач считает нужным.</p>
      </div>
      <div class="program-grid">
        <article v-for="item in programs" :key="item.n" class="program-card">
          <div class="shot" role="img" :aria-label="item.title" :style="{ backgroundImage: `url('${photo}')`, backgroundPosition: item.pos }" />
          <div class="program-body">
            <div class="title-row">
              <h3 class="t-title">{{ item.title }}</h3>
              <p class="t-no">№ {{ item.n }}</p>
            </div>
            <p class="t-small" style="color: var(--c-blushDeep)">{{ item.kicker }}</p>
            <p class="t-body">{{ item.text }}</p>
            <div class="feat">
              <div v-for="point in item.points" :key="point">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3.2 8.4 6.6 11.8 12.8 4.6" stroke="#5465BD" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                <p class="t-small">{{ point }}</p>
              </div>
            </div>
            <PriceOffer v-if="item.oldPrice" :note="item.unit" />
            <div v-else class="price-row">
              <p class="t-price">{{ item.price }}</p>
              <p v-if="item.unit" class="t-small">{{ item.unit }}</p>
            </div>
            <NuxtLink class="t-btnPlum" :to="item.to">Подробнее</NuxtLink>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section id="how" class="section section-deep">
    <div class="stack stack-start">
      <div>
        <p class="t-eyebrowBlush">Как это устроено</p>
        <h2 class="t-h2Cream">Четыре шага, без очереди</h2>
      </div>
      <div class="how-grid">
        <article v-for="step in steps" :key="step.n">
          <p class="t-no" style="color: var(--c-blush)">№ {{ step.n }}</p>
          <h3 class="t-titleCream">{{ step.title }}</h3>
          <p class="t-bodyCream">{{ step.text }}</p>
        </article>
      </div>
    </div>
  </section>

  <section id="results" class="section">
    <div class="stack center">
      <div class="stack center" style="gap: 14px">
        <p class="t-eyebrow">Филиал</p>
        <h2 class="t-h2">Клиника на Горшкова</h2>
        <p class="t-lead">Кадр филиала с сайта сети. Остальные фото и видео клиники — в Instagram.</p>
      </div>
      <div class="result-grid">
        <article class="result-card">
          <div class="result-pair">
            <div class="result-shot" :style="{ backgroundImage: `url('${photo}')` }">
              <span class="result-tag"><span class="t-smallCream" style="font-size: 12px">Клиника</span></span>
            </div>
            <div class="result-shot" :style="{ backgroundImage: `url('${photo}')`, backgroundPosition: '70% center' }">
              <span class="result-tag"><span class="t-smallCream" style="font-size: 12px">Филиал</span></span>
            </div>
          </div>
          <p class="t-small">Clean Clinic, ул. Адмирала Горшкова, 8</p>
        </article>
        <article class="result-card">
          <div class="result-pair">
            <div class="result-shot" :style="{ backgroundImage: `url('${photo}')`, backgroundPosition: '20% center' }">
              <span class="result-tag"><span class="t-smallCream" style="font-size: 12px">Приём</span></span>
            </div>
            <div class="result-shot" :style="{ backgroundImage: `url('${photo}')`, backgroundPosition: '80% center' }">
              <span class="result-tag"><span class="t-smallCream" style="font-size: 12px">Кабинет</span></span>
            </div>
          </div>
          <p class="t-small">Ещё кадры и видео — в Instagram {{ clinic.instagramLabel }}</p>
        </article>
      </div>
      <a class="ln-btn ln-btn--ghost" :href="clinic.instagram" target="_blank" rel="noopener"><span class="t-btnPlum">Смотреть Instagram</span></a>
    </div>
  </section>

  <section id="prices" class="section section-veil">
    <div class="stack center">
      <div class="stack center" style="gap: 14px">
        <p class="t-eyebrow">Стоимость</p>
        <h2 class="t-h2">Цены, которые уже опубликованы</h2>
        <p class="t-lead">Приём до конца декабря и несколько капельниц с сайта сети. Полный список — на странице цен.</p>
      </div>
      <div class="member-grid">
        <article class="member-card">
          <div class="member-top">
            <h3 class="t-title">Приём терапевта</h3>
          </div>
          <PriceOffer note="до 31 декабря 2026" />
          <p class="t-body">Вместо 2 000 ₽. Владивосток, ул. Адмирала Горшкова, 8. По предварительной записи.</p>
          <a class="t-btnPlum" :href="clinic.phoneHref">Записаться по телефону</a>
        </article>
        <article class="member-card">
          <div class="member-top">
            <h3 class="t-title">Капельницы</h3>
          </div>
          <p class="t-price">от 3 500 ₽</p>
          <p class="t-body">Цена зависит от состава. Курс назначают после консультации и нужных анализов.</p>
          <NuxtLink class="t-btnPlum" to="/ceny">Смотреть составы</NuxtLink>
        </article>
      </div>
    </div>
  </section>

  <section id="doctor" class="section">
    <div class="stack stack-start">
      <div>
        <p class="t-eyebrow">Врач</p>
        <h2 class="t-h2">Один врач на филиале</h2>
      </div>
      <article class="doctor-row">
        <img class="doctor-photo" :src="doctor.photo" :alt="doctor.name" width="336" height="420">
        <div class="doctor-copy">
          <h3 class="t-title">{{ doctor.name }}</h3>
          <p class="t-small" style="color: var(--c-blushDeep)">{{ doctor.role }} · {{ doctor.focus }}</p>
          <p class="t-body">{{ doctor.text }}</p>
          <NuxtLink class="t-btnPlum" to="/vrachi">Страница врача</NuxtLink>
        </div>
      </article>
    </div>
  </section>

  <section class="section section-veil">
    <div class="stack center">
      <div class="stack center" style="gap: 14px">
        <p class="t-eyebrow">Как устроена клиника</p>
        <h2 class="t-h2">То, что филиал пишет о себе</h2>
      </div>
      <div class="review-grid">
        <article class="review-card">
          <p class="t-quote">Врачи-терапевты с практикой в медицине более 20 лет.</p>
          <p class="t-small">Clean Clinic, Горшкова</p>
        </article>
        <article class="review-card">
          <p class="t-quote">Препараты в составе капельниц имеют регистрационные удостоверения и разрешены в РФ.</p>
          <p class="t-small">Clean Clinic, Горшкова</p>
        </article>
        <article class="review-card">
          <p class="t-quote">Лабораторные исследования назначают индивидуально, в комфортных условиях.</p>
          <p class="t-small">Clean Clinic, Горшкова</p>
        </article>
        <article class="review-card">
          <p class="t-quote">Инфузию проводят после приёма врача: дозировка, контроль персонала, без госпитализации.</p>
          <p class="t-small">Памятка для пациентов</p>
        </article>
      </div>
    </div>
  </section>

  <section id="faq" class="section">
    <div class="faq-split">
      <div class="faq-copy">
        <p class="t-eyebrow">Вопросы</p>
        <h2 class="t-h2">Коротко перед звонком</h2>
        <p class="t-body">Если ответа нет, проще позвонить. Администратор подберёт время.</p>
        <a class="t-btnPlum" :href="clinic.phoneHref">Позвонить {{ clinic.phone }}</a>
      </div>
      <div class="faq-list">
        <article>
          <h3>Можно прийти сразу на капельницу?</h3>
          <p class="t-body">Нет. Сначала приём терапевта. Инфузию делают по его назначению.</p>
        </article>
        <article>
          <h3>Сколько стоит консультация?</h3>
          <p class="t-body">Обычная цена приёма 2 000 ₽. С 1 по 31 декабря 2026 года — 91 ₽. Запись предварительная.</p>
        </article>
        <article>
          <h3>Кто принимает?</h3>
          <p class="t-body">{{ doctor.name }}, врач-терапевт и нутрициолог, превентивная медицина.</p>
        </article>
        <article>
          <h3>Есть ли стационар?</h3>
          <p class="t-body">Нет. Помощь амбулаторная: кабинет врача и процедурный кабинет.</p>
        </article>
        <article>
          <h3>Куда ехать?</h3>
          <p class="t-body">{{ clinic.postal }}, {{ clinic.city }}, {{ clinic.address }}. Телефон {{ clinic.phone }}.</p>
        </article>
      </div>
    </div>
  </section>

  <section id="drips" class="section section-veil">
    <div class="stack center">
      <div class="stack center" style="gap: 14px">
        <p class="t-eyebrow">Составы</p>
        <h2 class="t-h2">Несколько капельниц из прайса</h2>
      </div>
      <div class="drip-grid">
        <article v-for="item in drips.slice(0, 3)" :key="item.name" class="drip-card">
          <img v-if="item.image" :src="item.image" :alt="item.name" width="330" height="529" loading="lazy">
          <div class="drip-body">
            <h3 class="t-title">{{ item.name }}</h3>
            <p class="t-price">{{ item.price }}</p>
            <p class="t-body">{{ item.text }}</p>
          </div>
        </article>
      </div>
      <NuxtLink class="ln-btn ln-btn--primary" to="/iv-terapiya"><span class="t-btn">Все капельницы и цены</span></NuxtLink>
    </div>
  </section>

  <section class="section section-deep">
    <div class="stack cta">
      <h2 class="t-h2Cream">Можно записаться сейчас.</h2>
      <p class="t-leadCream">Администратор согласует дату и время. В сообщение не кладите диагнозы и файлы анализов — это для кабинета.</p>
      <div class="ln-ctas" style="justify-content: center">
        <a class="ln-btn ln-btn--light" :href="clinic.phoneHref"><span class="t-btnDark">Позвонить {{ clinic.phone }}</span></a>
      </div>
      <LeadForm goal="lead_glavnaya" page="Главная" />
      <div class="cta-info">
        <div>
          <p class="t-eyebrowBlush">Адрес</p>
          <p class="t-smallCream">{{ clinic.city }}, {{ clinic.address }}</p>
        </div>
        <div>
          <p class="t-eyebrowBlush">Запись</p>
          <p class="t-smallCream">По телефону, заранее</p>
        </div>
        <div>
          <p class="t-eyebrowBlush">Instagram</p>
          <p class="t-smallCream">{{ clinic.instagramLabel }}</p>
        </div>
      </div>
    </div>
  </section>
</template>
