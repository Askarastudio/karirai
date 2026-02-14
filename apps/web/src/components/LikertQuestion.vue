<script setup>
const props = defineProps({
  number: Number,
  text: String,
  modelValue: { type: Number, default: 3 },
})
const emit = defineEmits(['update:modelValue'])

const labels = [
  'Sangat Tidak Setuju',
  'Tidak Setuju',
  'Netral',
  'Setuju',
  'Sangat Setuju'
]
</script>

<template>
  <div class="likert-question">
    <div class="question-text">
      <span class="question-number">{{ number }}.</span>
      <span class="question-content">{{ text }}</span>
    </div>
    
    <div class="scale-container">
      <label 
        v-for="n in 5" 
        :key="n" 
        class="scale-option"
        :class="{ 'is-selected': modelValue === n }"
      >
        <input 
          type="radio" 
          :name="'q'+number" 
          :value="n"
          :checked="modelValue === n"
          @change="$emit('update:modelValue', n)"
          class="scale-input"
        />
        <div class="scale-button">
          <div class="scale-number">{{ n }}</div>
          <div class="scale-label">{{ labels[n-1] }}</div>
        </div>
      </label>
    </div>
  </div>
</template>

<style scoped>
.likert-question {
  width: 100%;
}

.question-text {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1.5rem;
  font-size: 1.125rem;
  line-height: 1.6;
  color: #1e293b;
}

.question-number {
  font-weight: 700;
  color: #667eea;
  flex-shrink: 0;
  font-size: 1.25rem;
}

.question-content {
  font-weight: 600;
}

.scale-container {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 0.75rem;
}

.scale-option {
  position: relative;
  cursor: pointer;
}

.scale-input {
  position: absolute;
  opacity: 0;
  width: 0;
  height: 0;
}

.scale-button {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 1.25rem 0.75rem;
  background: white;
  border: 2px solid #e2e8f0;
  border-radius: 0.75rem;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  min-height: 110px;
}

.scale-button:hover {
  border-color: #667eea;
  background: #f8f9ff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
}

.scale-option.is-selected .scale-button {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-color: #667eea;
  color: white;
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

.scale-number {
  font-size: 2.25rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  transition: transform 0.3s ease;
}

.scale-option.is-selected .scale-number {
  transform: scale(1.1);
}

.scale-label {
  font-size: 0.8125rem;
  font-weight: 600;
  text-align: center;
  line-height: 1.3;
  opacity: 0.9;
}

/* Responsive Design */
@media (max-width: 768px) {
  .scale-container {
    gap: 0.5rem;
  }

  .scale-button {
    padding: 0.875rem 0.375rem;
    min-height: 95px;
  }

  .scale-number {
    font-size: 1.75rem;
    margin-bottom: 0.375rem;
  }

  .scale-label {
    font-size: 0.6875rem;
  }

  .question-text {
    font-size: 1rem;
  }

  .question-number {
    font-size: 1.125rem;
  }
}

@media (max-width: 480px) {
  .scale-container {
    gap: 0.375rem;
  }

  .scale-button {
    padding: 0.75rem 0.25rem;
    min-height: 85px;
  }

  .scale-number {
    font-size: 1.5rem;
  }

  .scale-label {
    font-size: 0.625rem;
  }

  .question-text {
    font-size: 0.9375rem;
  }

  .question-number {
    font-size: 1rem;
  }
}

/* Animation for selection */
@keyframes pulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
}

.scale-option.is-selected .scale-button {
  animation: pulse 0.4s ease-out;
}
</style>
