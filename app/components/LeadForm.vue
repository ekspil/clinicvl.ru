<script setup lang="ts">
import { clinic } from '~/data/clinic'
import { formatPhone, nationalDigits } from '~/utils/phone'

const props = defineProps<{
  goal: string
  page: string
}>()

const name = ref('')
const phone = ref('')
const comment = ref('')
const company = ref('')
let started = Date.now()
const pending = ref(false)
const done = ref(false)
const error = ref('')

function onPhone(event: Event) {
  const input = event.target as HTMLInputElement
  const formatted = formatPhone(input.value)
  phone.value = formatted
  nextTick(() => {
    const end = formatted.length
    input.setSelectionRange(end, end)
  })
}

async function submit() {
  if (nationalDigits(phone.value).length !== 10) {
    error.value = 'Проверьте номер телефона'
    return
  }
  phone.value = formatPhone(phone.value)
  pending.value = true
  error.value = ''
  done.value = false
  try {
    const response = await fetch('/lead.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({
        name: name.value,
        phone: phone.value,
        comment: comment.value,
        page: props.page,
        company: company.value,
        started,
      }),
    })
    const data = await response.json().catch(() => null) as { ok?: boolean, skipped?: boolean, error?: string } | null
    if (!response.ok || !data?.ok) {
      if (response.status === 422 && data?.error === 'Отправьте заявку ещё раз.') {
        started = Date.now() - 5000
      }
      error.value = data?.error || 'Заявка не ушла. Позвоните, пожалуйста.'
      return
    }
    if (!data.skipped) {
      window.ym?.(114847709, 'reachGoal', props.goal)
    }
    done.value = true
    name.value = ''
    phone.value = ''
    comment.value = ''
  } catch {
    error.value = 'Заявка не ушла. Позвоните, пожалуйста.'
  } finally {
    pending.value = false
  }
}
</script>

<template>
  <form class="form" @submit.prevent="submit">
    <p class="t-title">Заявка на приём</p>
    <label>Имя<input v-model="name" name="name" autocomplete="name" placeholder="Как к вам обращаться" required></label>
    <label>Телефон<input :value="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" maxlength="18" required @input="onPhone"></label>
    <label>Комментарий<textarea v-model="comment" name="comment" placeholder="Удобное время для звонка" /></label>
    <label class="hp">Компания<input v-model="company" name="company" tabindex="-1" autocomplete="off"></label>
    <button class="ln-btn ln-btn--primary" type="submit" :disabled="pending">
      <span class="t-btn">{{ pending ? 'Отправляем' : 'Оставить заявку' }}</span>
    </button>
    <p v-if="done" class="form-status form-status--ok" role="status">Спасибо, заявка отправлена. Администратор перезвонит.</p>
    <p v-if="error" class="form-status form-status--error" role="alert">{{ error }} Можно позвонить: {{ clinic.phone }}.</p>
    <p class="t-fine">Нажимая кнопку, вы соглашаетесь с <NuxtLink to="/politika">политикой конфиденциальности</NuxtLink>. Диагнозы и результаты анализов в заявке писать не нужно.</p>
  </form>
</template>
