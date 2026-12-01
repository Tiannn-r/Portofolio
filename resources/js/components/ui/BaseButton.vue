<template>
  <component
    :is="componentTag"
    :to="to"
    :href="href"
    :type="isButton ? type : null"
    :disabled="disabled || loading"
    class="inline-flex items-center justify-center gap-2 font-semibold tracking-wide rounded-full select-none disabled:opacity-50 disabled:cursor-not-allowed group relative overflow-hidden"
    :class="[
      variantClasses,
      sizeClasses,
      interactiveClasses,
    ]"
  >
    <!-- Loading Spinner -->
    <svg
      v-if="loading"
      class="animate-spin -ml-1 mr-1.5 h-4 w-4 text-current relative z-10"
      fill="none"
      viewBox="0 0 24 24"
    >
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
    </svg>

    <!-- Left Icon Slot -->
    <span v-if="$slots['icon-left']" class="inline-flex items-center relative z-10">
      <slot name="icon-left" />
    </span>

    <!-- Button Text -->
    <span class="relative z-10"><slot /></span>

    <!-- Right Icon Slot -->
    <span v-if="$slots['icon-right']" class="inline-flex items-center relative z-10">
      <slot name="icon-right" />
    </span>
  </component>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  variant: {
    type: String,
    default: 'primary', // 'primary', 'secondary', 'glass', 'gradient', 'danger', 'ghost'
  },
  size: {
    type: String,
    default: 'md', // 'sm', 'md', 'lg'
  },
  type: {
    type: String,
    default: 'button',
  },
  to: {
    type: [String, Object],
    default: null,
  },
  href: {
    type: String,
    default: null,
  },
  loading: {
    type: Boolean,
    default: false,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
});

const componentTag = computed(() => {
  if (props.to) return 'router-link';
  if (props.href) return 'a';
  return 'button';
});

const isButton = computed(() => !props.to && !props.href);

const variantClasses = computed(() => {
  switch (props.variant) {
    case 'primary':
      return 'btn-rounded-slide bg-[#0C201E] text-warm-400 font-semibold border border-warm-400 shadow-md';
    case 'secondary':
      return 'btn-sweep btn-sweep-secondary bg-forest-900/90 border border-forest-700 text-mint-100 hover:border-sage-400';
    case 'glass':
      return 'btn-sweep btn-sweep-glass bg-forest-800/80 border border-forest-700 text-sage-400 hover:border-sage-400';
    case 'gradient':
      return 'btn-rounded-slide bg-[#0C201E] text-warm-400 font-semibold border border-warm-400 shadow-md';
    case 'danger':
      return 'btn-sweep btn-sweep-danger bg-forest-950 text-red-400 border border-red-500/40 hover:border-red-400';
    case 'ghost':
      return 'btn-sweep btn-sweep-ghost bg-transparent border border-transparent text-sage-400 hover:border-forest-700';
    default:
      return 'btn-rounded-slide bg-[#0C201E] text-warm-400 font-semibold border border-warm-400 shadow-md';
  }
});

const sizeClasses = computed(() => {
  switch (props.size) {
    case 'sm':
      return 'px-4 py-1.5 text-xs';
    case 'lg':
      return 'px-8 py-3.5 text-sm sm:text-base';
    case 'md':
    default:
      return 'px-6 py-2.5 text-xs sm:text-sm';
  }
});

const interactiveClasses = computed(() => {
  if (props.disabled || props.loading) return '';
  if (props.variant === 'primary' || props.variant === 'gradient') return '';
  return 'hover:-translate-y-0.5 active:scale-95';
});
</script>
