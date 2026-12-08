export default defineEventHandler((event) => {
  setResponseStatus(event, 501)
  return {
    ok: false,
    error: 'Локально письмо не отправляется. На хостинге с PHP заявка уйдёт на welcome@clean-clinic.ru.',
  }
})
