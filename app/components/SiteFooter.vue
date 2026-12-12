<script setup lang="ts">
import { clinic, doctor, documents, nav } from '~/data/clinic'

const bookTo = useBookingLink()
</script>

<template>
  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-cols">
        <div class="footer-brand">
          <NuxtLink class="wordmark" to="/" aria-label="Clean Clinic">
            <img :src="clinic.logoWhite" alt="Clean Clinic" width="440" height="104">
          </NuxtLink>
          <p>Клиника международной сети здоровья Clean Clinic во Владивостоке. Снижение веса под контролем врача, приём терапевта, анализы и капельницы по назначению.</p>
          <p>Медицинская помощь в амбулаторных условиях. Принимает {{ doctor.name }}, {{ doctor.role.toLowerCase() }}.</p>
          <NuxtLink class="ln-btn ln-btn--light" :to="bookTo"><span class="t-btnDark">Записаться на приём</span></NuxtLink>
        </div>

        <nav class="footer-col" aria-label="Разделы сайта в подвале">
          <p class="footer-title">Разделы</p>
          <NuxtLink to="/">Главная</NuxtLink>
          <NuxtLink v-for="item in nav" :key="item.to" :to="item.to">{{ item.label }}</NuxtLink>
        </nav>

        <nav class="footer-col" aria-label="Документы">
          <p class="footer-title">Документы</p>
          <template v-for="item in documents" :key="item.label">
            <a v-if="item.href" :href="item.href" target="_blank" rel="noopener">{{ item.label }}</a>
            <NuxtLink v-else :to="item.to">{{ item.label }}</NuxtLink>
          </template>
        </nav>

        <div class="footer-col">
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
              <UiIcon name="clock" :size="18" />
              <span>Приём по предварительной записи</span>
            </li>
            <li>
              <UiIcon name="mail" :size="18" />
              <a :href="`mailto:${clinic.email}`">{{ clinic.email }}</a>
            </li>
            <li>
              <UiIcon name="instagram" :size="18" />
              <a :href="clinic.instagram" target="_blank" rel="noopener">{{ clinic.instagramLabel }}</a>
            </li>
          </ul>
        </div>
      </div>

      <p class="footer-warning">{{ clinic.disclaimer }}</p>

      <div class="legal">
        <p>© 2026 Clean Clinic, Владивосток. Все права защищены.</p>
        <p>Информация на сайте носит ознакомительный характер и не является публичной офертой.</p>
      </div>
    </div>
  </footer>
</template>
