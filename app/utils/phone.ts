/** Десять цифр номера без кода страны. +7, 8 и номер без префикса приводятся к одному виду. */
export function nationalDigits(raw: string): string {
  const digits = raw.replace(/\D/g, '')
  if (!digits) return ''
  const dropPrefix = raw.trim().startsWith('+')
    || digits.startsWith('8')
    || digits.startsWith('7')
  const local = dropPrefix ? digits.slice(1) : digits
  return local.slice(0, 10)
}

export function formatPhone(raw: string): string {
  const digits = nationalDigits(raw)
  if (!digits) {
    const entered = raw.replace(/\D/g, '')
    if (entered === '8' || (entered === '7' && !raw.includes('('))) return '+7'
    return ''
  }
  const area = digits.slice(0, 3)
  const first = digits.slice(3, 6)
  const second = digits.slice(6, 8)
  const third = digits.slice(8, 10)
  let out = `+7 (${area}`
  if (digits.length < 3) return out
  out += ')'
  if (!first) return out
  out += ` ${first}`
  if (!second) return out
  out += `-${second}`
  if (!third) return out
  out += `-${third}`
  return out
}
