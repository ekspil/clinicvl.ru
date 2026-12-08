<script setup lang="ts">
import { clinic, doctor } from '~/data/clinic'

const config = useRuntimeConfig()
const url = config.public.siteUrl.replace(/\/$/, '')

useHead({
  script: [
    {
      type: 'application/ld+json',
      innerHTML: JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'MedicalClinic',
        name: `${clinic.name} на Горшкова`,
        url,
        telephone: '+79247203020',
        medicalSpecialty: 'PrimaryCare',
        address: {
          '@type': 'PostalAddress',
          streetAddress: clinic.address,
          addressLocality: clinic.city,
          postalCode: clinic.postal,
          addressCountry: 'RU',
        },
        employee: {
          '@type': 'Physician',
          name: doctor.name,
          medicalSpecialty: 'Терапевт',
        },
      }),
    },
  ],
})
</script>

<template>
  <div>
    <SiteHeader />
    <main id="main">
      <slot />
    </main>
    <SiteFooter />
  </div>
</template>
