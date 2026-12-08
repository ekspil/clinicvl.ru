<script setup lang="ts">
import { clinic, nav } from '~/data/clinic'
</script>

<template>
  <footer class="site-footer">
    <div class="stack">
      <div class="footer-cols">
        <div>
          <NuxtLink class="wordmark" to="/" aria-label="Clean Clinic">
            <img :src="clinic.logo" alt="Clean Clinic" width="440" height="104">
          </NuxtLink>
          <p class="t-small">Клиника инфузионной терапии на улице Адмирала Горшкова, 8. Приём терапевта и капельницы по назначению врача.</p>
        </div>
        <div class="footer-links">
          <p class="t-bodyStrong">Меню</p>
          <NuxtLink v-for="item in nav" :key="item.to" class="t-body" :to="item.to">{{ item.label }}</NuxtLink>
        </div>
        <div>
          <p class="t-bodyStrong">Контакты</p>
          <ul class="contact-list">
            <li>
              <svg viewBox="0 0 14 14" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="M3.1 1.3h1.8l.7 1.8-1.1.7a6.4 6.4 0 0 0 3.7 3.7l.7-1.1 1.8.7v1.8A1.1 1.1 0 0 1 9.6 10 8.4 8.4 0 0 1 2 2.4a1.1 1.1 0 0 1 1.1-1.1Z"/></svg>
              <a :href="clinic.phoneHref">{{ clinic.phone }}</a>
            </li>
            <li>
              <svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="M8 3h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8a5 5 0 0 1 5-5Zm8 1.8H8A3.2 3.2 0 0 0 4.8 8v8A3.2 3.2 0 0 0 8 19.2h8a3.2 3.2 0 0 0 3.2-3.2V8A3.2 3.2 0 0 0 16 4.8ZM12 8.2A3.8 3.8 0 1 1 8.2 12 3.8 3.8 0 0 1 12 8.2Zm0 1.6A2.2 2.2 0 1 0 14.2 12 2.2 2.2 0 0 0 12 9.8Zm4.3-2.9a.9.9 0 1 1-.9.9.9.9 0 0 1 .9-.9Z"/></svg>
              <a :href="clinic.instagram" target="_blank" rel="noopener">{{ clinic.instagramLabel }}</a>
            </li>
            <li>
              <svg viewBox="0 0 14 14" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="M7 1.1a4.1 4.1 0 0 0-4.1 4.1c0 3.1 4.1 7.7 4.1 7.7s4.1-4.6 4.1-7.7A4.1 4.1 0 0 0 7 1.1Zm0 5.6a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/></svg>
              <a :href="clinic.map" target="_blank" rel="noopener">г. {{ clinic.city }}, {{ clinic.address }}</a>
            </li>
            <li>
              <svg viewBox="0 0 14 14" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="M1.2 2.4h11.6v9.2H1.2V2.4Zm1.2 1.2v.4l4.6 2.8 4.6-2.8v-.4H2.4Zm9.2 6.8V6.2L7 9 2.4 6.2v4.2h9.2Z"/></svg>
              <a :href="`mailto:${clinic.email}`">{{ clinic.email }}</a>
            </li>
          </ul>
        </div>
      </div>
      <p class="t-fine legal">{{ clinic.disclaimer }} Медицинская помощь амбулаторно: приём врача-терапевта и инфузии в процедурном кабинете. Стационар не оказывается.</p>
    </div>
  </footer>
</template>
