<script setup lang="ts">
withDefaults(defineProps<{
  note?: string
}>(), {
  note: 'до 19 декабря',
})
</script>

<template>
  <p class="price-offer">
    <span class="price-old"><span class="sr">Обычная цена</span>2 000 ₽</span>
    <span class="t-price price-new"><span class="sr">Сейчас</span>91 ₽</span>
    <span v-if="note" class="price-note">{{ note }}</span>
  </p>
</template>
