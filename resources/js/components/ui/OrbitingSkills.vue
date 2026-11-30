<template>
  <div class="relative w-full flex flex-col items-center justify-center select-none py-2">
    <!-- Orbit Canvas Stage -->
    <div
      class="orbit-stage relative w-[310px] h-[310px] sm:w-[370px] sm:h-[370px] flex items-center justify-center overflow-visible"
    >
      <!-- Background Ambient Glow -->
      <div class="absolute inset-0 rounded-full bg-forest-900/40 blur-2xl pointer-events-none"></div>

      <!-- Outer Orbit Track (Dashed Ring) -->
      <div
        class="absolute rounded-full border border-dashed border-forest-700/50 pointer-events-none transition-colors duration-500"
        :style="{
          width: `${outerRadius * 2}px`,
          height: `${outerRadius * 2}px`,
        }"
      ></div>

      <!-- Inner Orbit Track (Dashed Ring) -->
      <div
        class="absolute rounded-full border border-dashed border-forest-700/70 pointer-events-none transition-colors duration-500"
        :style="{
          width: `${innerRadius * 2}px`,
          height: `${innerRadius * 2}px`,
        }"
      ></div>

      <!-- Center Logo / Monogram Core -->
      <div
        class="relative z-30 w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-forest-950 border-2 border-warm-400 shadow-[0_0_25px_rgba(212,165,116,0.35)] flex items-center justify-center overflow-hidden p-1.5 transition-transform duration-500 hover:scale-110 cursor-pointer"
        :title="profile?.name || 'Muhamad Ibnhu'"
      >
        <img
          v-if="centerLogoUrl"
          :src="centerLogoUrl"
          :alt="profile?.name || 'Logo'"
          class="w-full h-full object-cover rounded-full"
        />
        <div v-else class="w-full h-full flex flex-col items-center justify-center font-bold text-warm-400 font-mono text-base tracking-tighter">
          <span>MI</span>
        </div>

        <!-- Glowing Central Pulse Ring -->
        <div class="absolute inset-0 rounded-full border border-warm-400/40 animate-ping pointer-events-none opacity-40"></div>
      </div>

      <!-- Inner Orbit Items (Primary Skills - Clockwise) -->
      <div
        v-for="(skill, idx) in innerSkills"
        :key="skill.id || skill.name || idx"
        class="orbit-item orbit-inner-item group/item"
        :style="{
          '--angle': `${(idx * (360 / Math.max(innerSkills.length, 1)))}deg`,
          '--radius': `${innerRadius}px`,
          '--duration': '28s',
        }"
        @mouseenter="hoveredSkill = skill"
        @mouseleave="hoveredSkill = null"
      >
        <div
          class="relative w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-forest-900/95 border border-forest-700/90 group-hover/item:border-warm-400 flex items-center justify-center p-2 shadow-lg transition-all duration-300 group-hover/item:scale-125 group-hover/item:shadow-[0_0_16px_rgba(212,165,116,0.45)] cursor-pointer bg-clip-padding backdrop-blur-sm"
        >
          <!-- SVG Icon -->
          <div
            v-if="skill.icon && skill.icon.trim().startsWith('<svg')"
            class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain"
            v-html="skill.icon"
          ></div>
          <!-- Image Icon -->
          <img
            v-else-if="skill.icon_url || skill.icon"
            :src="skill.icon_url || skill.icon"
            :alt="skill.name"
            class="w-full h-full object-contain"
            loading="lazy"
          />
          <!-- Fallback -->
          <span v-else class="text-[10px] font-bold text-mint-100">
            {{ skill.name.slice(0, 2) }}
          </span>
        </div>
      </div>

      <!-- Outer Orbit Items (Secondary Skills - Counter-Clockwise) -->
      <div
        v-for="(skill, idx) in outerSkills"
        :key="skill.id || skill.name || idx"
        class="orbit-item orbit-outer-item group/item"
        :style="{
          '--angle': `${(idx * (360 / Math.max(outerSkills.length, 1)))}deg`,
          '--radius': `${outerRadius}px`,
          '--duration': '38s',
        }"
        @mouseenter="hoveredSkill = skill"
        @mouseleave="hoveredSkill = null"
      >
        <div
          class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-forest-900/95 border border-forest-700/80 group-hover/item:border-sage-400 flex items-center justify-center p-2 shadow-md transition-all duration-300 group-hover/item:scale-125 group-hover/item:shadow-[0_0_16px_rgba(142,182,155,0.4)] cursor-pointer bg-clip-padding backdrop-blur-sm"
        >
          <!-- SVG Icon -->
          <div
            v-if="skill.icon && skill.icon.trim().startsWith('<svg')"
            class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain"
            v-html="skill.icon"
          ></div>
          <!-- Image Icon -->
          <img
            v-else-if="skill.icon_url || skill.icon"
            :src="skill.icon_url || skill.icon"
            :alt="skill.name"
            class="w-full h-full object-contain"
            loading="lazy"
          />
          <!-- Fallback -->
          <span v-else class="text-[9px] font-bold text-mint-100">
            {{ skill.name.slice(0, 2) }}
          </span>
        </div>
      </div>
    </div>

    <!-- Active / Hovered Skill Highlight Pill Indicator -->
    <div class="mt-4 flex flex-col items-center justify-center h-8">
      <transition name="fade-badge" mode="out-in">
        <div
          v-if="hoveredSkill"
          :key="hoveredSkill.name"
          class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-forest-900/90 border border-warm-400/80 shadow-md text-xs font-semibold text-mint-100 tracking-wide font-mono animate-fade-in"
        >
          <span class="w-1.5 h-1.5 rounded-full bg-warm-400 animate-pulse"></span>
          <span>{{ hoveredSkill.name }}</span>
        </div>
        <div
          v-else
          class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] text-sage-400/75 font-mono"
        >
          <span>Arahkan kursor untuk melihat keahlian</span>
        </div>
      </transition>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  skills: {
    type: Array,
    default: () => [],
  },
  profile: {
    type: Object,
    default: () => ({}),
  },
});

const hoveredSkill = ref(null);
const windowWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 1024);

const updateWidth = () => {
  windowWidth.value = window.innerWidth;
};

onMounted(() => {
  window.addEventListener('resize', updateWidth);
});

onUnmounted(() => {
  window.removeEventListener('resize', updateWidth);
});

// Dynamic radii for mobile vs desktop
const isMobile = computed(() => windowWidth.value < 640);
const innerRadius = computed(() => (isMobile.value ? 75 : 98));
const outerRadius = computed(() => (isMobile.value ? 125 : 158));

const centerLogoUrl = computed(() => {
  return props.profile?.hero_image_url ||
         props.profile?.avatar_url ||
         props.profile?.hero_image ||
         '/storage/profile/vBfVcc3JaeCdZUCrq0THNsz7xsvdZuvxhR1Sh5bO.jpg';
});

// Partition skills evenly across Inner Orbit (4-5 items) and Outer Orbit (remaining items)
const innerSkills = computed(() => {
  if (!props.skills || props.skills.length === 0) return [];
  const count = Math.min(5, Math.ceil(props.skills.length / 2));
  return props.skills.slice(0, count);
});

const outerSkills = computed(() => {
  if (!props.skills || props.skills.length === 0) return [];
  const count = Math.min(5, Math.ceil(props.skills.length / 2));
  return props.skills.slice(count);
});
</script>

<style scoped>
/*
 * Magic UI Inspired Orbiting Circles
 * Continuous circular revolution with automatic counter-rotation (stays upright)
 */
.orbit-stage:hover .orbit-item {
  animation-play-state: paused;
}

.orbit-item {
  position: absolute;
  top: 50%;
  left: 50%;
  margin-top: -20px;
  margin-left: -20px;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  pointer-events: auto;
  will-change: transform;
}

@keyframes orbit-clockwise {
  0% {
    transform: rotate(calc(var(--angle) + 0deg)) translateX(var(--radius)) rotate(calc(-1 * (var(--angle) + 0deg)));
  }
  100% {
    transform: rotate(calc(var(--angle) + 360deg)) translateX(var(--radius)) rotate(calc(-1 * (var(--angle) + 360deg)));
  }
}

@keyframes orbit-counter-clockwise {
  0% {
    transform: rotate(calc(var(--angle) + 360deg)) translateX(var(--radius)) rotate(calc(-1 * (var(--angle) + 360deg)));
  }
  100% {
    transform: rotate(calc(var(--angle) + 0deg)) translateX(var(--radius)) rotate(calc(-1 * (var(--angle) + 0deg)));
  }
}

.orbit-inner-item {
  animation: orbit-clockwise var(--duration, 28s) linear infinite;
}

.orbit-outer-item {
  animation: orbit-counter-clockwise var(--duration, 38s) linear infinite;
}

.fade-badge-enter-active,
.fade-badge-leave-active {
  transition: opacity 0.25s ease, transform 0.25s ease;
}

.fade-badge-enter-from {
  opacity: 0;
  transform: translateY(4px);
}

.fade-badge-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
