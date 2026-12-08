export function useClinicSeo(title: string, description: string, path: string) {
  const config = useRuntimeConfig()
  const url = `${config.public.siteUrl.replace(/\/$/, '')}${path}`

  useSeoMeta({
    title,
    description,
    ogTitle: title,
    ogDescription: description,
    ogType: 'website',
    ogLocale: 'ru_RU',
    ogUrl: url,
  })

  useHead({
    link: [{ rel: 'canonical', href: url }],
  })
}
