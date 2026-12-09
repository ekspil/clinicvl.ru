<script setup lang="ts">
import { clinic, nav } from '~/data/clinic'

const route = useRoute()
const bookTo = useBookingLink()

function isCurrent(to: string) {
  const hashAt = to.indexOf('#')
  if (hashAt !== -1) {
    const path = to.slice(0, hashAt) || '/'
    return route.path === path && route.hash === to.slice(hashAt)
  }
  return route.path === to
}

const menuOpen = ref(false)

watch(() => route.fullPath, () => {
  menuOpen.value = false
})

function onKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape') menuOpen.value = false
}

onMounted(() => window.addEventListener('keydown', onKeydown))
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown))
</script>

<template>
  <a class="skip" href="#main">К содержанию</a>
  <header class="topbar">
    <div class="contact-bar">
      <a class="contact-item" :href="clinic.map" target="_blank" rel="noopener">
        <svg viewBox="0 0 14 14" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M7 1.1a4.1 4.1 0 0 0-4.1 4.1c0 3.1 4.1 7.7 4.1 7.7s4.1-4.6 4.1-7.7A4.1 4.1 0 0 0 7 1.1Zm0 5.6a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/></svg>
        <span>г. {{ clinic.city }}, {{ clinic.address }}</span>
      </a>
      <div class="contact-bar-right">
        <a class="contact-item" :href="clinic.phoneHref">
          <svg viewBox="2.25 2.25 19.5 19.5" width="13" height="13" aria-hidden="true"><path fill="currentColor" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
          <span>{{ clinic.phone }}</span>
        </a>
        <NuxtLink class="contact-callback" :to="bookTo">Заказать звонок</NuxtLink>
        <a class="contact-social" :href="clinic.instagram" target="_blank" rel="noopener" aria-label="Instagram">
          <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M8 3h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8a5 5 0 0 1 5-5Zm8 1.8H8A3.2 3.2 0 0 0 4.8 8v8A3.2 3.2 0 0 0 8 19.2h8a3.2 3.2 0 0 0 3.2-3.2V8A3.2 3.2 0 0 0 16 4.8ZM12 8.2A3.8 3.8 0 1 1 8.2 12 3.8 3.8 0 0 1 12 8.2Zm0 1.6A2.2 2.2 0 1 0 14.2 12 2.2 2.2 0 0 0 12 9.8Zm4.3-2.9a.9.9 0 1 1-.9.9.9.9 0 0 1 .9-.9Z"/></svg>
        </a>
      </div>
    </div>
    <div class="topbar-row">
      <NuxtLink class="wordmark" to="/" aria-label="Clean Clinic">
        <img :src="clinic.logo" alt="Clean Clinic" width="440" height="104">
      </NuxtLink>
      <nav class="desk-nav" aria-label="Разделы сайта">
        <NuxtLink
          v-for="item in nav"
          :key="item.to"
          class="t-navLink"
          :class="{ 'is-current': isCurrent(item.to) }"
          :to="item.to"
          :aria-current="isCurrent(item.to) ? 'page' : undefined"
        >
          {{ item.label }}
        </NuxtLink>
      </nav>
      <div class="topbar-tools">
        <a class="top-phone" :href="clinic.phoneHref">{{ clinic.phone }}</a>
        <NuxtLink class="ln-btn ln-btn--primary top-book" :to="bookTo"><span class="t-btn">Записаться</span></NuxtLink>
        <a class="mob-icon-btn mob-call" :href="clinic.phoneHref" :aria-label="`Позвонить: ${clinic.phone}`">
          <UiIcon name="phone" :size="20" />
        </a>
        <button
          class="mob-icon-btn mob-burger"
          :class="{ 'is-open': menuOpen }"
          type="button"
          :aria-expanded="menuOpen"
          aria-controls="mob-menu"
          :aria-label="menuOpen ? 'Закрыть меню' : 'Открыть меню'"
          @click="menuOpen = !menuOpen"
        >
          <span /><span /><span />
        </button>
      </div>
    </div>
    <div id="mob-menu" class="mob-menu" :class="{ 'is-open': menuOpen }">
      <nav class="mob-nav" aria-label="Разделы сайта">
        <NuxtLink
          v-for="item in nav"
          :key="item.to"
          class="t-navLink"
          :class="{ 'is-current': isCurrent(item.to) }"
          :to="item.to"
          :aria-current="isCurrent(item.to) ? 'page' : undefined"
        >{{ item.label }}</NuxtLink>
      </nav>
      <div class="mob-menu-contacts">
        <a class="mob-menu-item" :href="clinic.phoneHref">
          <UiIcon name="phone" :size="18" />
          <span>{{ clinic.phone }}</span>
        </a>
        <a class="mob-menu-item" :href="clinic.map" target="_blank" rel="noopener">
          <UiIcon name="pin" :size="18" />
          <span>г. {{ clinic.city }}, {{ clinic.address }}</span>
        </a>
        <a class="mob-menu-item" :href="clinic.instagram" target="_blank" rel="noopener">
          <UiIcon name="instagram" :size="18" />
          <span>{{ clinic.instagramLabel }}</span>
        </a>
      </div>
      <div class="mob-menu-ctas">
        <NuxtLink class="ln-btn ln-btn--primary" :to="bookTo" @click="menuOpen = false"><span class="t-btn">Записаться</span></NuxtLink>
        <NuxtLink class="ln-btn ln-btn--ghost" :to="bookTo" @click="menuOpen = false"><span class="t-btnPlum">Заказать звонок</span></NuxtLink>
      </div>
    </div>
  </header>
</template>
