<script setup lang="ts">
import { clinic, nav } from '~/data/clinic'

const bookTo = useBookingLink()
</script>

<template>
  <footer class="site-footer">
    <div class="stack">
      <div class="footer-cols">
        <div class="footer-brand">
          <NuxtLink class="wordmark" to="/" aria-label="Clean Clinic">
            <img :src="clinic.logo" alt="Clean Clinic" width="440" height="104">
          </NuxtLink>
          <p class="t-small">Клиника международной сети здоровья во Владивостоке. Снижение веса, приём терапевта, анализы и капельницы по назначению врача.</p>
          <NuxtLink class="ln-btn ln-btn--primary" :to="bookTo"><span class="t-btn">Записаться на приём</span></NuxtLink>
        </div>
        <div class="footer-links">
          <p class="footer-title">Разделы</p>
          <NuxtLink v-for="item in nav" :key="item.to" :to="item.to">{{ item.label }}</NuxtLink>
          <NuxtLink to="/politika">Политика конфиденциальности</NuxtLink>
        </div>
        <div>
          <p class="footer-title">Контакты</p>
          <ul class="contact-list">
            <li>
              <UiIcon name="phone" :size="18" />
              <a :href="clinic.phoneHref">{{ clinic.phone }}</a>
            </li>
            <li>
              <UiIcon name="pin" :size="18" />
              <a :href="clinic.map" target="_blank" rel="noopener">{{ clinic.postal }}, г. {{ clinic.city }}, {{ clinic.address }}</a>
            </li>
            <li>
              <UiIcon name="instagram" :size="18" />
              <a :href="clinic.instagram" target="_blank" rel="noopener">{{ clinic.instagramLabel }}</a>
            </li>
            <li>
              <UiIcon name="mail" :size="18" />
              <a :href="`mailto:${clinic.email}`">{{ clinic.email }}</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="legal">
        <p class="t-fine">© 2026 Clean Clinic, Владивосток</p>
        <p class="t-fine legal-warning">{{ clinic.disclaimer }}</p>
      </div>
    </div>
  </footer>
</template>
