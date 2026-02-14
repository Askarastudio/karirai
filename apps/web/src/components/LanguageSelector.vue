<template>
  <div class="language-selector">
    <button 
      @click="toggleDropdown" 
      class="language-button"
      :title="'Language: ' + currentLanguage.name"
      aria-label="Select language"
    >
      <span class="language-flag">{{ currentLanguage.flag }}</span>
      <span class="language-code">{{ currentLanguage.code.toUpperCase() }}</span>
      <svg class="dropdown-icon" :class="{ open: isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </button>

    <transition name="dropdown">
      <div v-if="isOpen" class="language-dropdown">
        <button 
          v-for="lang in languages" 
          :key="lang.code"
          @click="selectLanguage(lang.code)"
          class="language-option"
          :class="{ active: locale === lang.code }"
        >
          <span class="language-flag">{{ lang.flag }}</span>
          <span class="language-name">{{ lang.name }}</span>
          <svg v-if="locale === lang.code" class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </button>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useI18n } from 'vue-i18n'

const { locale } = useI18n()
const isOpen = ref(false)

const languages = [
  { code: 'id', name: 'Bahasa Indonesia', flag: '🇮🇩' },
  { code: 'en', name: 'English', flag: '🇬🇧' }
]

const currentLanguage = computed(() => {
  return languages.find(lang => lang.code === locale.value) || languages[0]
})

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
}

const selectLanguage = (code) => {
  locale.value = code
  localStorage.setItem('locale', code)
  isOpen.value = false
}

const closeDropdown = (e) => {
  if (!e.target.closest('.language-selector')) {
    isOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', closeDropdown)
})

onUnmounted(() => {
  document.removeEventListener('click', closeDropdown)
})
</script>

<style scoped>
.language-selector {
  position: relative;
}

.language-button {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 0.75rem;
  background: rgba(255, 255, 255, 0.1);
  border: none;
  border-radius: 0.5rem;
  color: white;
  cursor: pointer;
  transition: all 0.3s ease;
}

.language-button:hover {
  background: rgba(255, 255, 255, 0.2);
}

.language-flag {
  font-size: 1.25rem;
}

.language-code {
  font-weight: 600;
  font-size: 0.875rem;
}

.dropdown-icon {
  width: 16px;
  height: 16px;
  transition: transform 0.3s ease;
}

.dropdown-icon.open {
  transform: rotate(180deg);
}

.language-dropdown {
  position: absolute;
  top: calc(100% + 0.5rem);
  right: 0;
  min-width: 200px;
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  overflow: hidden;
  z-index: 100;
}

.language-option {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  width: 100%;
  padding: 0.75rem 1rem;
  background: white;
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
  text-align: left;
}

.language-option:hover {
  background: #f8fafc;
}

.language-option.active {
  background: #f1f5f9;
}

.language-name {
  flex: 1;
  color: #1e293b;
  font-weight: 500;
}

.check-icon {
  width: 20px;
  height: 20px;
  color: #667eea;
}

.dropdown-enter-active,
.dropdown-leave-active {
  transition: all 0.3s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* Dark mode */
:global(.dark) .language-button {
  background: rgba(0, 0, 0, 0.2);
}

:global(.dark) .language-button:hover {
  background: rgba(0, 0, 0, 0.3);
}

:global(.dark) .language-dropdown {
  background: #1e293b;
}

:global(.dark) .language-option {
  background: #1e293b;
  color: white;
}

:global(.dark) .language-option:hover {
  background: #334155;
}

:global(.dark) .language-option.active {
  background: #475569;
}

:global(.dark) .language-name {
  color: white;
}
</style>
