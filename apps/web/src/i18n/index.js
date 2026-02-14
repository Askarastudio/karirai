import { createI18n } from 'vue-i18n'
import en from './locales/en.json'
import id from './locales/id.json'

const messages = {
  en,
  id
}

const getBrowserLocale = () => {
  const browserLocale = navigator.language || navigator.userLanguage
  if (browserLocale.startsWith('id')) return 'id'
  return 'en'
}

const savedLocale = localStorage.getItem('locale')
const defaultLocale = savedLocale || getBrowserLocale()

const i18n = createI18n({
  legacy: false,
  locale: defaultLocale,
  fallbackLocale: 'en',
  messages
})

export default i18n
