<script setup>
import { reactive, ref, computed, watch } from 'vue'
import LikertQuestion from '../components/LikertQuestion.vue'
import Footer from '../components/Footer.vue'
import { api } from '../lib/api'
import { useRouter } from 'vue-router'
import { useAuth } from '@/composables/useAuth'

const router = useRouter()
const { getCurrentUser, getUserToken } = useAuth()
const loading = ref(false)
const errorMsg = ref('')
const step = ref(1)
const slideDirection = ref('slide-left')
const showCelebration = ref(false)
const currentTag = ref('')
const skillTags = ref([])

const currentUser = computed(() => getCurrentUser())

const progressPercentage = computed(() => {
  if (step.value > totalPages) return 100
  return Math.round((step.value / totalPages) * 100)
})

function handleAnswerChange(index, value) {
  answers[index] = value
}

function goToInterests() {
  showCelebration.value = true
  setTimeout(() => {
    showCelebration.value = false
  }, 2000)
  slideDirection.value = 'slide-left'
  step.value = totalPages + 1
}

function backToQuestions() {
  slideDirection.value = 'slide-right'
  step.value = totalPages
}

function addTag() {
  const tag = currentTag.value.trim()
  if (tag && !skillTags.value.includes(tag)) {
    skillTags.value.push(tag)
    currentTag.value = ''
  }
}

function removeTag(index) {
  skillTags.value.splice(index, 1)
}

watch(step, (newVal, oldVal) => {
  if (newVal > oldVal) {
    slideDirection.value = 'slide-left'
  } else {
    slideDirection.value = 'slide-right'
  }
})

const QUESTIONS = [
  // O: Openness (4) — 1,6,11,16 (item 6 dan 16 dibalik)
  { k: 'O', text: 'Saya suka mencoba ide/aktivitas baru.', rev: false },
  { k: 'O', text: 'Saya lebih suka hal yang itu-itu saja.', rev: true },
  { k: 'O', text: 'Saya tertarik mempelajari banyak topik berbeda.', rev: false },
  { k: 'O', text: 'Saya jarang penasaran pada hal baru.', rev: true },

  // C: Conscientiousness (4) — 2,7,12,17 (7 dibalik)
  { k: 'C', text: 'Saya merencanakan pekerjaan dengan rapi.', rev: false },
  { k: 'C', text: 'Saya sering menunda pekerjaan.', rev: true },
  { k: 'C', text: 'Saya berusaha menyelesaikan tugas tepat waktu.', rev: false },
  { k: 'C', text: 'Saya mudah berantakan dalam bekerja.', rev: true },

  // E: Extraversion (4) — 3,8,13,18 (8 dibalik)
  { k: 'E', text: 'Saya bersemangat saat bertemu banyak orang.', rev: false },
  { k: 'E', text: 'Saya merasa lelah saat harus bersosial.', rev: true },
  { k: 'E', text: 'Saya mudah memulai percakapan dengan orang baru.', rev: false },
  { k: 'E', text: 'Saya lebih nyaman menyendiri.', rev: true },

  // A: Agreeableness (4) — 4,9,14,19 (tidak dibalik)
  { k: 'A', text: 'Saya berusaha memahami sudut pandang orang lain.', rev: false },
  { k: 'A', text: 'Saya mudah bekerja sama dengan orang lain.', rev: false },
  { k: 'A', text: 'Saya mudah memaafkan kesalahan orang lain.', rev: false },
  { k: 'A', text: 'Saya peduli terhadap perasaan orang lain.', rev: false },

  // N: Neuroticism (4) — 5,10,15,20 (semua positif ke “mudah cemas” → skor dibalik)
  { k: 'N', text: 'Saya mudah merasa cemas.', rev: true },
  { k: 'N', text: 'Saya sering khawatir berlebihan.', rev: true },
  { k: 'N', text: 'Saya mudah panik saat ada masalah.', rev: true },
  { k: 'N', text: 'Perasaan saya mudah naik turun.', rev: true },
]

// jawaban 1..5 (default 3)
const answers = reactive(QUESTIONS.map(() => 3))

const pageSize = 5
const totalPages = Math.ceil(QUESTIONS.length / pageSize)
const pageItems = computed(() => {
  const start = (step.value - 1) * pageSize
  return QUESTIONS.slice(start, start + pageSize).map((q, idx) => ({
    ...q,
    num: start + idx + 1,
    model: answers[start + idx],
    modelIndex: start + idx
  }))
})

const interests = ref('')

function next(){ 
  if(step.value < totalPages) {
    slideDirection.value = 'slide-left'
    step.value++
  }
}
function back(){ 
  if(step.value > 1) {
    slideDirection.value = 'slide-right'
    step.value--
  }
}

function to100scale(avg5){
  // rata-rata 1..5 -> 0..100
  return Math.round(((avg5 - 1) / 4) * 100)
}
function reverse(val){ return 6 - val } // 1<->5, 2<->4, 3 tetap

function computeOCEAN(){
  const ks = { O: [], C: [], E: [], A: [], N: [] }
  QUESTIONS.forEach((q, i) => {
    const raw = answers[i] || 3
    const scored = q.rev ? reverse(raw) : raw
    ks[q.k].push(scored)
  })
  const O = to100scale(ks.O.reduce((a,b)=>a+b,0)/ks.O.length)
  const C = to100scale(ks.C.reduce((a,b)=>a+b,0)/ks.C.length)
  const E = to100scale(ks.E.reduce((a,b)=>a+b,0)/ks.E.length)
  const A = to100scale(ks.A.reduce((a,b)=>a+b,0)/ks.A.length)
  const N = to100scale(ks.N.reduce((a,b)=>a+b,0)/ks.N.length)
  return { O,C,E,A,N }
}

async function submit(){
  // validasi sederhana: semua terjawab
  if(answers.some(v => !v)) {
    errorMsg.value = 'Masih ada pertanyaan belum terisi.'
    return
  }
  loading.value = true
  errorMsg.value = ''
  try{
    const ocean = computeOCEAN()
    const payload = {
      ocean,
      interests: interests.value,
      free_text: skillTags.value.join(', '),
      user_id: currentUser.value?.id // Add user_id for authenticated users
    }
    
    // Add authorization header if user is authenticated
    const config = {}
    const token = getUserToken()
    if (token) {
      config.headers = {
        'Authorization': `Bearer ${token}`
      }
    }
    
    const { data } = await api.post('/profile/build', payload, config)
    const id = data?.profile?.id
    if(id) router.push({ path: '/dashboard/results', query: { profile: id } })
    else throw new Error('Gagal membuat profil')
  }catch(e){
    errorMsg.value = e?.response?.data?.message || e.message
  }finally{
    loading.value = false
  }
}
</script>

<template>
  <div class="assessment-page">
    <div class="assessment-container">
      <!-- Header -->
      <div class="assessment-header">
        <h1 class="assessment-title">Kuisioner Kepribadian OCEAN</h1>
        <p class="assessment-subtitle">Jawab dengan jujur sesuai kondisi Anda saat ini</p>
      </div>

      <!-- Progress Bar -->
      <div class="progress-container">
        <div class="progress-bar">
          <div class="progress-fill" :style="{width: progressPercentage + '%'}"></div>
        </div>
        <div class="progress-text">{{ progressPercentage }}% Selesai</div>
      </div>

      <!-- Questions Card -->
      <transition :name="slideDirection" mode="out-in">
        <div v-if="step <= totalPages" :key="step" class="questions-card">
          <div class="questions-list">
            <div v-for="it in pageItems" :key="it.num" class="question-item">
              <LikertQuestion
                :number="it.num"
                :text="it.text"
                :model-value="answers[it.modelIndex]"
                @update:modelValue="v => handleAnswerChange(it.modelIndex, v)"
              />
            </div>
          </div>

          <div class="navigation-buttons">
            <button 
              class="btn btn-secondary" 
              :disabled="step===1" 
              @click="back"
            >
              <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
              Kembali
            </button>
            <button 
              v-if="step<totalPages" 
              class="btn btn-primary" 
              @click="next"
            >
              Berikutnya
              <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
            <button 
              v-else 
              class="btn btn-primary" 
              @click="goToInterests"
            >
              Lanjut ke Minat
              <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Interests Form -->
        <div v-else :key="'interests'" class="interests-card">
          <!-- Celebration Animation -->
          <div v-if="showCelebration" class="celebration">
            <div class="celebration-icon">🎉</div>
            <p class="celebration-text">Bagus! Sekarang ceritakan minat Anda</p>
          </div>

          <h2 class="interests-title">Minat & Keahlian</h2>
          
          <div class="form-group">
            <label class="form-label">
              <svg class="label-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
              Minat Anda
            </label>
            <textarea 
              v-model="interests" 
              rows="4"
              class="form-textarea"
              placeholder="Contoh: data analysis, bisnis, desain grafis, teknologi..."
            ></textarea>
            <p class="form-hint">Ceritakan bidang atau topik yang Anda minati</p>
          </div>

          <div class="form-group">
            <label class="form-label">
              <svg class="label-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
              </svg>
              Keahlian (Opsional)
            </label>
            <div class="tags-input-container">
              <div class="tags-list">
                <span v-for="(tag, index) in skillTags" :key="index" class="tag">
                  {{ tag }}
                  <button @click="removeTag(index)" class="tag-remove">×</button>
                </span>
                <input 
                  v-model="currentTag"
                  @keydown.enter.prevent="addTag"
                  @keydown.comma.prevent="addTag"
                  class="tag-input"
                  placeholder="Ketik skill dan tekan Enter..."
                />
              </div>
            </div>
            <p class="form-hint">Contoh: SQL, Python, Power BI, Photoshop (tekan Enter untuk menambah)</p>
          </div>

          <div class="navigation-buttons">
            <button 
              class="btn btn-secondary" 
              @click="backToQuestions"
            >
              <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
              Kembali
            </button>
            <button 
              class="btn btn-primary btn-submit" 
              @click="submit"
              :disabled="loading"
            >
              <span v-if="loading" class="loading-spinner"></span>
              <span v-else>
                Selesai & Lihat Hasil
                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </span>
            </button>
          </div>

          <p v-if="errorMsg" class="error-message">
            <svg class="error-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ errorMsg }}
          </p>
        </div>
      </transition>
    </div>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<style scoped>
.assessment-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem 1rem;
}

.assessment-container {
  max-width: 900px;
  margin: 0 auto;
}

.assessment-header {
  text-align: center;
  color: white;
  margin-bottom: 2rem;
}

.assessment-title {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  animation: fadeInDown 0.6s ease-out;
}

.assessment-subtitle {
  font-size: 1.125rem;
  opacity: 0.95;
  animation: fadeInDown 0.6s ease-out 0.2s both;
}

@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Progress Bar */
.progress-container {
  margin-bottom: 2rem;
  animation: fadeIn 0.6s ease-out 0.4s both;
}

.progress-bar {
  height: 12px;
  background: rgba(255, 255, 255, 0.3);
  border-radius: 99px;
  overflow: hidden;
  margin-bottom: 0.5rem;
}

.progress-fill {
  height: 100%;
  background: white;
  border-radius: 99px;
  transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.progress-text {
  text-align: center;
  color: white;
  font-weight: 600;
  font-size: 0.875rem;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

/* Questions Card */
.questions-card,
.interests-card {
  background: white;
  border-radius: 1rem;
  padding: 2rem;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: scaleIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.questions-list {
  margin-bottom: 2rem;
}

.question-item {
  margin-bottom: 1.5rem;
  padding: 1.5rem;
  background: #f8fafc;
  border-radius: 0.75rem;
  transition: all 0.3s ease;
}

.question-item:hover {
  background: #f1f5f9;
  transform: translateX(4px);
}

/* Slide Transitions */
.slide-left-enter-active,
.slide-left-leave-active,
.slide-right-enter-active,
.slide-right-leave-active {
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-left-enter-from {
  opacity: 0;
  transform: translateX(30px);
}

.slide-left-leave-to {
  opacity: 0;
  transform: translateX(-30px);
}

.slide-right-enter-from {
  opacity: 0;
  transform: translateX(-30px);
}

.slide-right-leave-to {
  opacity: 0;
  transform: translateX(30px);
}

/* Navigation Buttons */
.navigation-buttons {
  display: flex;
  gap: 1rem;
  justify-content: space-between;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  font-size: 1rem;
  font-weight: 600;
  border: none;
  border-radius: 0.5rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-icon {
  width: 20px;
  height: 20px;
}

.btn-secondary {
  background: #f1f5f9;
  color: #475569;
}

.btn-secondary:hover:not(:disabled) {
  background: #e2e8f0;
  transform: translateY(-2px);
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.btn-primary:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-submit {
  flex: 1;
  justify-content: center;
}

/* Celebration */
.celebration {
  text-align: center;
  padding: 2rem;
  animation: bounceIn 0.6s ease-out;
}

.celebration-icon {
  font-size: 4rem;
  margin-bottom: 1rem;
  animation: bounce 1s infinite;
}

.celebration-text {
  font-size: 1.25rem;
  font-weight: 600;
  color: #667eea;
}

@keyframes bounceIn {
  0% {
    opacity: 0;
    transform: scale(0.3);
  }
  50% {
    opacity: 1;
    transform: scale(1.05);
  }
  100% {
    transform: scale(1);
  }
}

@keyframes bounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

/* Interests Form */
.interests-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 2rem;
  text-align: center;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-weight: 600;
  color: #334155;
  margin-bottom: 0.5rem;
}

.label-icon {
  width: 20px;
  height: 20px;
  color: #667eea;
}

.form-textarea {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid #e2e8f0;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-family: inherit;
  resize: vertical;
  transition: all 0.3s ease;
}

.form-textarea:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-hint {
  margin-top: 0.5rem;
  font-size: 0.875rem;
  color: #64748b;
}

/* Tags Input */
.tags-input-container {
  border: 2px solid #e2e8f0;
  border-radius: 0.5rem;
  padding: 0.5rem;
  transition: all 0.3s ease;
}

.tags-input-container:focus-within {
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.tags-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  align-items: center;
}

.tag {
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
  padding: 0.375rem 0.75rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 9999px;
  font-size: 0.875rem;
  font-weight: 500;
  animation: tagIn 0.3s ease-out;
}

@keyframes tagIn {
  from {
    opacity: 0;
    transform: scale(0.8);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.tag-remove {
  background: none;
  border: none;
  color: white;
  font-size: 1.25rem;
  line-height: 1;
  cursor: pointer;
  padding: 0;
  margin-left: 0.25rem;
  transition: transform 0.2s ease;
}

.tag-remove:hover {
  transform: scale(1.2);
}

.tag-input {
  flex: 1;
  min-width: 150px;
  border: none;
  outline: none;
  padding: 0.375rem;
  font-size: 1rem;
}

/* Loading Spinner */
.loading-spinner {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 3px solid rgba(255, 255, 255, 0.3);
  border-top-color: white;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Error Message */
.error-message {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 1rem;
  padding: 0.75rem 1rem;
  background: #fee2e2;
  color: #dc2626;
  border-radius: 0.5rem;
  font-weight: 500;
}

.error-icon {
  width: 20px;
  height: 20px;
  flex-shrink: 0;
}

/* Responsive */
@media (max-width: 768px) {
  .assessment-page {
    padding: 1rem 0.5rem;
  }

  .assessment-title {
    font-size: 1.75rem;
  }

  .assessment-subtitle {
    font-size: 1rem;
  }

  .questions-card,
  .interests-card {
    padding: 1.5rem;
  }

  .question-item {
    padding: 1rem;
  }

  .navigation-buttons {
    flex-direction: column;
  }

  .btn {
    width: 100%;
    justify-content: center;
  }
}
</style>
