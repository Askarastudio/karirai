<script setup>
import { onMounted, onBeforeUnmount, ref, watch, computed } from 'vue'
import {
  Chart,
  RadialLinearScale,
  PointElement,
  LineElement,
  Filler,
  Tooltip,
  Legend,
  RadarController,
} from 'chart.js'

// WAJIB: register controller & komponen radar
Chart.register(RadialLinearScale, PointElement, LineElement, Filler, Tooltip, Legend, RadarController)

// ✅ defineProps agar "props" terdefinisi
const props = defineProps({
  scores: {
    type: Object,
    default: () => ({ O: 0, C: 0, E: 0, A: 0, N: 0 }),
  },
  title: { type: String, default: 'OCEAN Profile' },
  max: { type: Number, default: 100 },
})

// Normalisasi nilai & jaga null/undefined
const safeScores = computed(() => ({
  O: Number(props.scores?.O ?? 0),
  C: Number(props.scores?.C ?? 0),
  E: Number(props.scores?.E ?? 0),
  A: Number(props.scores?.A ?? 0),
  N: Number(props.scores?.N ?? 0),
}))

const canvasRef = ref(null)
let chart = null

function buildData () {
  return {
    labels: ['Openness (O)','Conscientiousness (C)','Extraversion (E)','Agreeableness (A)','Neuroticism (N)'],
    datasets: [{
      label: props.title,
      data: [safeScores.value.O, safeScores.value.C, safeScores.value.E, safeScores.value.A, safeScores.value.N],
      fill: true,
      pointRadius: 3,
      borderWidth: 2,
    }],
  }
}

function buildOptions () {
  return {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      r: {
        suggestedMin: 0,
        suggestedMax: props.max,
        ticks: { stepSize: Math.max(1, Math.ceil(props.max / 5)) },
        pointLabels: { font: { size: 12 } },
      },
    },
    plugins: {
      legend: { display: false },
      tooltip: { enabled: true },
      title: { display: !!props.title, text: props.title },
    },
    animation: { duration: 350 },
  }
}

function renderChart () {
  if (!canvasRef.value) return
  if (chart) { chart.destroy(); chart = null }
  chart = new Chart(canvasRef.value, { type: 'radar', data: buildData(), options: buildOptions() })
}

onMounted(renderChart)
onBeforeUnmount(() => { if (chart) { chart.destroy(); chart = null } })

// ✅ re-render saat skor/title/max berubah (tanpa mengakses props langsung di getter)
watch([safeScores, () => props.max, () => props.title], renderChart)
</script>

<template>
  <div class="w-full h-80 relative">
    <canvas ref="canvasRef" aria-label="OCEAN Radar Chart"></canvas>
  </div>
</template>
