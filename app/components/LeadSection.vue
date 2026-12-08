<script setup lang="ts">
import { clinic } from '~/data/clinic'

withDefaults(defineProps<{
  goal: string
  page: string
  title?: string
  text?: string
  dark?: boolean
}>(), {
  title: 'Запишитесь на консультацию',
  text: 'Оставьте имя и телефон — администратор перезвонит и подберёт удобное время для приёма у терапевта.',
  dark: false,
})
</script>

<template>
  <section id="zapis" class="section lead-section" :class="dark ? 'section-deep' : 'section-veil'">
    <div class="lead-wrap">
      <div class="lead-copy">
        <p :class="dark ? 't-eyebrowBlush' : 't-eyebrow'">Запись на приём</p>
        <h2 :class="dark ? 't-h2Cream' : 't-h2'">{{ title }}</h2>
        <p :class="dark ? 't-leadCream' : 't-lead'">{{ text }}</p>
        <PriceOffer class="lead-offer" :class="{ 'lead-offer--dark': dark }" note="приём до 31 декабря" />
        <ul class="lead-contacts" :class="{ 'lead-contacts--dark': dark }">
          <li>
            <span class="icon-dot"><UiIcon name="phone" :size="18" /></span>
            <a :href="clinic.phoneHref">{{ clinic.phone }}</a>
          </li>
          <li>
            <span class="icon-dot"><UiIcon name="pin" :size="18" /></span>
            <a :href="clinic.map" target="_blank" rel="noopener">г. {{ clinic.city }}, {{ clinic.address }}</a>
          </li>
          <li>
            <span class="icon-dot"><UiIcon name="instagram" :size="18" /></span>
            <a :href="clinic.instagram" target="_blank" rel="noopener">{{ clinic.instagramLabel }}</a>
          </li>
        </ul>
      </div>
      <LeadForm :goal="goal" :page="page" />
    </div>
  </section>
</template>
