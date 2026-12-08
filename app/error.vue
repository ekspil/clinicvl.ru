<script setup lang="ts">
useSeoMeta({
  title: 'Страница не найдена — Clean Clinic',
  robots: 'noindex',
})
</script>

<template>
  <div>
    <SiteHeader />
    <main id="main">
      <section class="page">
        <div class="ln-inner">
          <p class="t-eyebrow">404</p>
          <h1 class="t-h2">Страница не найдена</h1>
          <p class="t-lead">Ссылка устарела или в адресе опечатка.</p>
          <div class="ln-ctas">
            <NuxtLink class="ln-btn ln-btn--primary" to="/"><span class="t-btn">На главную</span></NuxtLink>
            <NuxtLink class="ln-btn ln-btn--ghost" to="/kontakty"><span class="t-btnPlum">Контакты</span></NuxtLink>
          </div>
        </div>
      </section>
    </main>
    <SiteFooter />
  </div>
</template>
