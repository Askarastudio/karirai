<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/lib/api'

const route = useRoute()
const matchId = computed(() => route.query.match || '')
const loading = ref(false)
const errorMsg = ref('')
const rec = ref(null)

const generate = async () => {
  if (!matchId.value) {
    errorMsg.value = 'Match ID kosong.'
    return
  }
  loading.value = true
  errorMsg.value = ''
  rec.value = null
  try {
    const { data } = await api.post(`/v1/recommendation/${matchId.value}`)
    rec.value = data?.recommendation || null
  } catch (e) {
    errorMsg.value = e?.response?.data?.message || e.message
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (matchId.value) generate()
})
</script>

<template>
  <div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Rencana Belajar</h1>
    <div class="text-sm mb-4 opacity-70">Match: <b>{{ matchId }}</b></div>

    <div class="mb-4 flex gap-3">
      <button class="border rounded px-4 py-2" :disabled="loading" @click="generate">
        {{ loading ? 'Menyusun...' : 'Susun Rencana 4 Minggu' }}
      </button>
      <span v-if="errorMsg" class="text-red-600 text-sm">{{ errorMsg }}</span>
    </div>

    <div v-if="rec" class="border rounded p-4">
      <p class="mb-3">{{ rec.summary }}</p>
      <div class="space-y-3">
        <div v-for="(w,i) in rec.study_plan" :key="i" class="border rounded p-3">
          <div class="font-semibold">Minggu {{ w.week }} — {{ w.focus }}</div>
          <ul class="list-disc ml-6 mt-2">
            <li v-for="(t,idx) in w.tasks" :key="idx">{{ t }}</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>
