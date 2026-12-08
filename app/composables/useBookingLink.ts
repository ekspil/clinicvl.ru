const pagesWithoutForm = ['/politika']

export function useBookingLink() {
  const route = useRoute()
  return computed(() => {
    if (pagesWithoutForm.includes(route.path) || route.name === undefined) {
      return '/kontakty#zapis'
    }
    return { path: route.path, hash: '#zapis' }
  })
}
