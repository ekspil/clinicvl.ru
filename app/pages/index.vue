<script setup lang="ts">
import { clinic, doctor } from '~/data/clinic'
import { drips } from '~/data/drips'

useClinicSeo(
  'Clean Clinic на Горшкова — снижение веса, терапевт и капельницы во Владивостоке',
  'Clean Clinic на улице Адмирала Горшкова, 8 во Владивостоке. Приём врача-терапевта Анны Валерьевны Фургал, анализы и капельницы по назначению. Телефон +7 (924) 720-30-20.',
  '/',
)

const trust = [
  { icon: 'tag', title: 'Приём терапевта 91 ₽', text: 'вместо 2 000 ₽ до 31 декабря' },
  { icon: 'droplet', title: 'Более 250 капельниц', text: 'из 35 видов компонентов' },
  { icon: 'shield', title: 'Проверенные препараты', text: 'зарегистрированы в РФ' },
  { icon: 'flask', title: 'Анализы по назначению', text: 'без лишних обследований' },
]

const pains = [
  { icon: 'utensils', text: 'Ем мало, а вес всё равно растёт' },
  { icon: 'dumbbell', text: 'Хожу в спортзал, но вес стоит' },
  { icon: 'shirt', text: 'Не нравится отражение в зеркале и одежда' },
  { icon: 'moon', text: 'Плохо сплю и не высыпаюсь' },
]

const programs = [
  {
    n: '01',
    title: 'Приём терапевта',
    image: '/img/program-consult.jpg',
    alt: 'Врач разбирает результаты анализов на консультации',
    text: 'Врач выслушает жалобы, посмотрит анализы и составит план: какие обследования нужны и нужна ли капельница.',
    points: ['Разбор жалоб и образа жизни', 'Расшифровка уже сданных анализов', 'Персональный план'],
    promo: true,
    price: '',
    to: '/vrachi',
  },
  {
    n: '02',
    title: 'Капельницы',
    image: '/img/program-iv.jpg',
    alt: 'Кресло для инфузионной терапии и капельница',
    text: 'Состав подбирает врач под задачу: снижение веса, энергия, иммунитет, восстановление.',
    points: ['Точная дозировка', 'Под контролем медперсонала', 'В комфортных условиях'],
    promo: false,
    price: 'от 3 500 ₽',
    to: '/iv-terapiya',
  },
  {
    n: '03',
    title: 'Анализы',
    image: '/img/program-labs.jpg',
    alt: 'Пробирки с кровью для лабораторных анализов',
    text: 'Общий, клинический и биохимический анализ крови. Назначаются индивидуально, а не пакетом для всех.',
    points: ['Только нужные показатели', 'Расшифровка на приёме', 'Стоимость известна заранее'],
    promo: false,
    price: 'по назначению',
    to: '/chek-apy',
  },
]

const tasks = [
  { icon: 'scale', title: 'Снижение веса', text: 'Ищем причину лишнего веса и подбираем программу' },
  { icon: 'activity', title: 'Обмен веществ', text: 'Поддержка метаболизма и нормального уровня сахара' },
  { icon: 'zap', title: 'Энергия и тонус', text: 'При усталости, упадке сил и выгорании' },
  { icon: 'shield', title: 'Иммунитет', text: 'В сезон простуд и после болезни' },
  { icon: 'refresh', title: 'Восстановление', text: 'После нагрузок, перелётов и стресса' },
  { icon: 'sparkles', title: 'Кожа и молодость', text: 'Антиоксиданты и витамины изнутри' },
]

const steps = [
  { icon: 'stethoscope', title: 'Диагностика', text: 'Консультация терапевта и анализы: жалобы, обмен веществ, образ жизни.' },
  { icon: 'clipboard', title: 'Персональный план', text: 'Врач составляет программу под ваши особенности и цели.' },
  { icon: 'droplet', title: 'IV-терапия', text: 'Капельницы по назначению: восполнение дефицитов, детокс, поддержка обмена веществ.' },
  { icon: 'trend', title: 'Контроль результата', text: 'Отслеживаем динамику и корректируем программу вместе с вами.' },
]

const benefits = [
  { icon: 'stethoscope', text: 'Врачи-терапевты с практикой в медицине более 20 лет' },
  { icon: 'shield', text: 'Все препараты в составе капельниц имеют регистрационные удостоверения и разрешены в РФ' },
  { icon: 'flask', text: 'Лабораторные исследования назначаются индивидуально' },
  { icon: 'smile', text: 'Доброжелательное обслуживание и комфортные условия процедур' },
]

const featured = ['Экспресс похудение', 'Детокс экспресс', 'Энергия +']
  .map(name => drips.find(item => item.name === name))
  .filter(item => item !== undefined)

const faq = [
  { q: 'Можно прийти сразу на капельницу?', a: 'Нет. Сначала приём терапевта: врач оценит состояние, при необходимости назначит анализы и подберёт состав капельницы.' },
  { q: 'Сколько стоит консультация?', a: 'Обычная цена приёма — 2 000 ₽. С 1 по 31 декабря 2026 года — 91 ₽ в честь открытия клиники. Запись предварительная.' },
  { q: 'Можно похудеть без диет и спорта?', a: 'Лишний вес часто связан с обменом веществ, дефицитами или гормонами. Врач ищет причину и предлагает план без жёстких ограничений. Результат индивидуален.' },
  { q: 'Кто ведёт приём?', a: `${doctor.name} — ${doctor.role.toLowerCase()}, специалист превентивной медицины.` },
  { q: 'Где находится клиника?', a: `${clinic.postal}, г. ${clinic.city}, ${clinic.address}. Телефон для записи: ${clinic.phone}.` },
]
</script>

<template>
  <section id="hero">
    <div class="ln-inner">
      <div class="ln-plates">
        <figure class="ln-plate ln-plate--tall">
          <img src="/img/hero-person.jpg" alt="Девушка в мягком утреннем свете" width="1000" height="1503" loading="eager" fetchpriority="high" style="object-position: 68% 30%">
        </figure>
        <figure class="ln-plate ln-plate--short">
          <img src="/img/hero-right.jpg" alt="Стройная девушка в спортивной одежде" width="1106" height="1382" loading="eager" style="object-position: center 22%">
        </figure>
      </div>
      <div class="ln-copy">
        <p class="t-eyebrow">Clean Clinic · Владивосток, Адмирала Горшкова, 8</p>
        <h1 class="t-display ln-h1">Поможем похудеть<br>без <span>ограничений</span>,<br>без <span>диет</span> и без <span>спорта</span></h1>
        <p class="t-lead ln-lead">Не просто уберём лишнее, а найдём медицинскую причину. Начните с консультации терапевта — она стоит 91 ₽ до конца декабря.</p>
        <div class="ln-ctas">
          <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться на приём</span></a>
          <a class="ln-btn ln-btn--ghost" :href="clinic.phoneHref"><span class="t-btnPlum">{{ clinic.phone }}</span></a>
        </div>
        <dl class="ln-terms">
          <div>
            <dt>Консультация</dt>
            <dd>Терапевт разбирает жалобы и анализы, составляет план. <s>2 000 ₽</s> <b>91 ₽</b> до 31 декабря.</dd>
          </div>
          <div>
            <dt>Программа</dt>
            <dd>Анализы и капельницы — только по назначению врача, с точной дозировкой.</dd>
          </div>
          <div>
            <dt>Без очередей</dt>
            <dd>Приём по предварительной записи, в удобное для вас время.</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

  <section id="trust" class="band">
    <div class="trust">
      <article v-for="item in trust" :key="item.title">
        <span class="icon-dot"><UiIcon :name="item.icon" :size="22" /></span>
        <div>
          <p class="t-bodyStrong">{{ item.title }}</p>
          <p class="t-small">{{ item.text }}</p>
        </div>
      </article>
    </div>
  </section>

  <section id="problem" class="section">
    <div class="pain-split">
      <figure class="pain-photo">
        <img src="/img/weight-loss.jpg" alt="Женщина измеряет талию сантиметровой лентой" width="1152" height="864" loading="lazy">
      </figure>
      <div class="pain-copy">
        <p class="t-eyebrow">Знакомо?</p>
        <h2 class="t-h2">Стараетесь, а вес не уходит?</h2>
        <div class="pain-grid">
          <div v-for="item in pains" :key="item.text" class="pain-card">
            <span class="icon-dot"><UiIcon :name="item.icon" :size="22" /></span>
            <p class="t-bodyStrong">{{ item.text }}</p>
          </div>
        </div>
        <p class="t-body">Дело не в силе воли. Часто причина — в обмене веществ, дефицитах витаминов и микроэлементов или гормональном фоне. Её находит врач.</p>
        <NuxtLink class="link-arrow" to="/snizhenie-vesa">Как мы помогаем снизить вес <UiIcon name="arrow" :size="18" /></NuxtLink>
      </div>
    </div>
  </section>

  <section id="programs" class="section section-veil">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">Услуги</p>
        <h2 class="t-h2">С чего начать</h2>
        <p class="t-lead">Любая программа начинается с консультации. План строится на ваших анализах, истории и целях.</p>
      </div>
      <div class="program-grid">
        <article v-for="item in programs" :key="item.n" class="program-card">
          <img class="shot" :src="item.image" :alt="item.alt" width="1152" height="864" loading="lazy">
          <div class="program-body">
            <div class="title-row">
              <h3 class="t-title">{{ item.title }}</h3>
              <p class="t-no">№ {{ item.n }}</p>
            </div>
            <p class="t-body">{{ item.text }}</p>
            <ul class="feat">
              <li v-for="point in item.points" :key="point">
                <UiIcon name="check" :size="16" />
                <span class="t-small">{{ point }}</span>
              </li>
            </ul>
            <div class="program-foot">
              <PriceOffer v-if="item.promo" note="до 31 декабря" />
              <p v-else class="t-price" :class="{ 'price-text': !item.price.includes('₽') }">{{ item.price }}</p>
              <NuxtLink class="link-arrow" :to="item.to">Подробнее <UiIcon name="arrow" :size="18" /></NuxtLink>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section id="tasks" class="section">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">Направления</p>
        <h2 class="t-h2">С какими задачами работаем</h2>
      </div>
      <div class="task-grid">
        <article v-for="item in tasks" :key="item.title" class="task-card">
          <span class="icon-dot icon-dot--lg"><UiIcon :name="item.icon" :size="26" /></span>
          <h3 class="t-title">{{ item.title }}</h3>
          <p class="t-small">{{ item.text }}</p>
        </article>
      </div>
    </div>
  </section>

  <section id="how" class="section section-deep">
    <div class="stack">
      <div class="section-head section-head--left">
        <p class="t-eyebrowBlush">Как мы помогаем</p>
        <h2 class="t-h2Cream">Персональный подход, шаг за шагом</h2>
        <p class="t-leadCream">Современные методы и внимание к деталям, чтобы результат был безопасным и надолго.</p>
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

  <section id="clinic" class="section">
    <div class="clinic-split">
      <figure class="clinic-photo">
        <img :src="clinic.photo" alt="Ресепшен Clean Clinic на улице Адмирала Горшкова" width="768" height="1024" loading="lazy">
        <figcaption><UiIcon name="pin" :size="16" /> {{ clinic.address }}</figcaption>
      </figure>
      <div class="clinic-copy">
        <p class="t-eyebrow">О клинике</p>
        <h2 class="t-h2">Clean Clinic на Горшкова</h2>
        <p class="t-lead">Клиника международной сети здоровья Clean Clinic во Владивостоке. Здесь принимает врач-терапевт и проводятся инфузионные процедуры по назначению.</p>
        <ul class="benefit-list">
          <li v-for="item in benefits" :key="item.text">
            <span class="icon-dot"><UiIcon :name="item.icon" :size="20" /></span>
            <span class="t-body">{{ item.text }}</span>
          </li>
        </ul>
        <div class="ln-ctas">
          <a class="ln-btn ln-btn--ghost" :href="clinic.instagram" target="_blank" rel="noopener">
            <UiIcon name="instagram" :size="18" class="btn-icon" />
            <span class="t-btnPlum">Фото и видео в Instagram</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="doctor" class="section section-veil">
    <div class="stack">
      <div class="section-head section-head--left">
        <p class="t-eyebrow">Специалист</p>
        <h2 class="t-h2">Ваш врач</h2>
      </div>
      <article class="doctor-row">
        <img class="doctor-photo" :src="doctor.photo" :alt="doctor.name" width="336" height="420" loading="lazy">
        <div class="doctor-copy">
          <h3 class="t-h3">{{ doctor.name }}</h3>
          <p class="doctor-role">{{ doctor.role }}</p>
          <ul class="doctor-tags">
            <li><UiIcon name="stethoscope" :size="18" /> Терапевт</li>
            <li><UiIcon name="leaf" :size="18" /> Нутрициолог</li>
            <li><UiIcon name="shield" :size="18" /> Превентивная медицина</li>
          </ul>
          <p class="t-body">Проводит консультации, разбирает анализы и подбирает индивидуальную программу. Если капельница нужна — назначает состав и дозировку, если нет — честно скажет об этом.</p>
          <PriceOffer note="первичный приём до 31 декабря" />
          <div class="ln-ctas">
            <a class="ln-btn ln-btn--primary" href="#zapis"><span class="t-btn">Записаться к врачу</span></a>
            <NuxtLink class="link-arrow" to="/vrachi">Подробнее о враче <UiIcon name="arrow" :size="18" /></NuxtLink>
          </div>
        </div>
      </article>
    </div>
  </section>

  <section id="drips" class="section">
    <div class="stack center">
      <div class="section-head">
        <p class="t-eyebrow">IV-терапия</p>
        <h2 class="t-h2">Капельницы для снижения веса и энергии</h2>
        <p class="t-lead">Состав и курс назначает врач после консультации. Всего в клинике более 250 капельниц.</p>
      </div>
      <div class="drip-grid">
        <article v-for="item in featured" :key="item.name" class="drip-card">
          <img :src="item.image" :alt="`Капельница «${item.name}»`" width="330" height="529" loading="lazy">
          <div class="drip-body">
            <h3 class="t-title">{{ item.name }}</h3>
            <p class="t-body">{{ item.text }}</p>
            <p class="t-price drip-price">{{ item.price }}</p>
          </div>
        </article>
      </div>
      <NuxtLink class="ln-btn ln-btn--primary" to="/iv-terapiya"><span class="t-btn">Все капельницы и цены</span></NuxtLink>
    </div>
  </section>

  <section id="faq" class="section section-veil">
    <div class="faq-split">
      <div class="faq-copy">
        <p class="t-eyebrow">Вопросы</p>
        <h2 class="t-h2">Частые вопросы</h2>
        <p class="t-body">Не нашли ответ? Позвоните — администратор подскажет и подберёт время приёма.</p>
        <a class="link-arrow" :href="clinic.phoneHref"><UiIcon name="phone" :size="18" /> {{ clinic.phone }}</a>
      </div>
      <div class="faq-list">
        <details v-for="(item, index) in faq" :key="item.q" :open="index === 0">
          <summary>
            <span>{{ item.q }}</span>
            <span class="faq-plus" aria-hidden="true" />
          </summary>
          <p class="t-body">{{ item.a }}</p>
        </details>
      </div>
    </div>
  </section>

  <LeadSection goal="lead_glavnaya" page="Главная" dark />
</template>
