const METRIKA_ID = 114847709

export default defineNuxtPlugin(() => {
  const router = useRouter()
  let first = true

  router.afterEach((to) => {
    if (first) {
      first = false
      return
    }
    nextTick(() => {
      window.ym?.(METRIKA_ID, 'hit', `${window.location.origin}${to.fullPath}`, {
        title: document.title,
        referer: document.referrer,
      })
    })
  })
})
