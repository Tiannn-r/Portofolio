<!--
/*
From Uiverse.io by chase2k25 - https://uiverse.io/chase2k25/slimy-chipmunk-97
MIT License, Copyright (c) chase2k25 (chandu.exe)
*/
-->
<template>
  <div class="glass-radio-container">
    <div
      class="glass-radio-group"
      :style="{
        '--items-count': normalizedOptions.length || 1,
        '--active-index': activeIndex,
      }"
      role="radiogroup"
    >
      <template v-for="(opt, idx) in normalizedOptions" :key="opt.id">
        <input
          type="radio"
          :name="radioGroupName"
          :id="opt.id"
          :value="opt.value"
          :checked="modelValue === opt.value"
          class="glass-radio-input"
          @change="selectOption(opt.value)"
        />
        <label
          :for="opt.id"
          class="glass-radio-label"
          :class="{ 'is-active': modelValue === opt.value }"
          @click="selectOption(opt.value)"
        >
          {{ opt.label }}
        </label>
      </template>

      <!-- Sliding Glider (Bouncy Spring Transition, Theme Aligned, No Neon Glow) -->
      <div
        class="glass-glider"
        :class="`glider-${variant}`"
        aria-hidden="true"
      ></div>
    </div>
  </div>
</template>

<script setup>
/*
From Uiverse.io by chase2k25 - https://uiverse.io/chase2k25/slimy-chipmunk-97
MIT License, Copyright (c) chase2k25 (chandu.exe)
*/
import { computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: [String, Number],
    default: 'Semua',
  },
  options: {
    type: Array,
    default: () => ['Semua'],
  },
  name: {
    type: String,
    default: null,
  },
  variant: {
    type: String,
    default: 'warm', // 'warm' | 'mint' | 'forest'
  },
});

const emit = defineEmits(['update:modelValue', 'change']);

const radioGroupName = computed(() => {
  return props.name || 'glass-radio-' + Math.random().toString(36).substring(2, 9);
});

const normalizedOptions = computed(() => {
  return props.options.map((opt, idx) => {
    if (typeof opt === 'object' && opt !== null) {
      return {
        label: opt.label ?? opt.value ?? String(opt),
        value: opt.value ?? opt.label ?? opt,
        id: opt.id ?? `${radioGroupName.value}-${idx}`,
      };
    }
    return {
      label: String(opt),
      value: opt,
      id: `${radioGroupName.value}-${idx}`,
    };
  });
});

const activeIndex = computed(() => {
  const idx = normalizedOptions.value.findIndex(o => o.value === props.modelValue);
  return idx >= 0 ? idx : 0;
});

const selectOption = (val) => {
  emit('update:modelValue', val);
  emit('change', val);
};
</script>

<style scoped>
/*
From Uiverse.io by chase2k25 - https://uiverse.io/chase2k25/slimy-chipmunk-97
MIT License, Copyright (c) chase2k25 (chandu.exe)
*/
.glass-radio-container {
  display: flex;
  justify-content: center;
  max-width: 100%;
  overflow-x: auto;
  padding: 4px 2px;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
}
.glass-radio-container::-webkit-scrollbar {
  display: none;
}

.glass-radio-group {
  --bg: rgba(12, 32, 30, 0.75);
  --border: rgba(29, 61, 56, 0.85);
  --text-muted: #8EB69B;
  --text-hover: #DAF1DE;
  --text-active: #071615;

  display: inline-flex;
  position: relative;
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 9999px;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow:
    inset 1px 1px 2px rgba(255, 255, 255, 0.05),
    inset -1px -1px 3px rgba(0, 0, 0, 0.4),
    0 4px 14px rgba(0, 0, 0, 0.2);
  padding: 3px;
  width: fit-content;
  user-select: none;
}

.glass-radio-input {
  display: none;
}

.glass-radio-label {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 74px;
  font-size: 0.8125rem;
  padding: 0.45rem 1.15rem;
  cursor: pointer;
  font-weight: 600;
  letter-spacing: 0.3px;
  color: var(--text-muted);
  position: relative;
  z-index: 2;
  transition: color 0.25s ease-in-out;
  white-space: nowrap;
}

@media (min-width: 640px) {
  .glass-radio-label {
    min-width: 86px;
    font-size: 0.875rem;
    padding: 0.5rem 1.4rem;
  }
}

.glass-radio-label:hover {
  color: var(--text-hover);
}

.glass-radio-input:checked + .glass-radio-label,
.glass-radio-label.is-active {
  color: var(--text-active);
  font-weight: 700;
}

/* Sliding Glider - Bouncy Elastic Spring Bezier from Uiverse */
.glass-glider {
  position: absolute;
  top: 3px;
  bottom: 3px;
  left: 3px;
  width: calc((100% - 6px) / var(--items-count, 1));
  border-radius: 9999px;
  z-index: 1;
  pointer-events: none;
  transform: translateX(calc(var(--active-index, 0) * 100%));
  transition:
    transform 0.5s cubic-bezier(0.37, 1.95, 0.66, 0.56),
    background 0.3s ease-in-out;
}

/* Theme Aligned Variants (NO bright neon glow, subtle tactile depth) */
.glider-warm {
  background: linear-gradient(135deg, #D4A574 0%, #C29362 100%);
  box-shadow:
    0 2px 6px rgba(0, 0, 0, 0.25),
    inset 0 1px 0.5px rgba(255, 255, 255, 0.25);
}

.glider-mint {
  background: linear-gradient(135deg, #8EB69B 0%, #5F8E73 100%);
  box-shadow:
    0 2px 6px rgba(0, 0, 0, 0.25),
    inset 0 1px 0.5px rgba(255, 255, 255, 0.25);
}

.glider-forest {
  background: linear-gradient(135deg, #1D3D38 0%, #142E2A 100%);
  box-shadow:
    0 2px 6px rgba(0, 0, 0, 0.3),
    inset 0 1px 0.5px rgba(255, 255, 255, 0.15);
}
</style>
