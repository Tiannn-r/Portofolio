<template>
  <div class="relative w-full flex flex-col items-center justify-center select-none py-3">
    <!-- Orbit Canvas Stage -->
    <div
      class="orbit-stage relative w-[290px] h-[290px] sm:w-[340px] sm:h-[340px] flex items-center justify-center overflow-visible"
      :class="{ 'is-paused': !!hoveredSkill }"
    >
      <!-- Background Ambient Glow -->
      <div class="absolute inset-0 rounded-full bg-forest-900/40 blur-2xl pointer-events-none"></div>

      <!-- Outer Orbit Track (Dashed Ring Line) -->
      <div
        class="absolute rounded-full border border-dashed border-forest-700/60 pointer-events-none transition-colors duration-500"
        :style="{
          width: `${outerRadius * 2}px`,
          height: `${outerRadius * 2}px`,
        }"
      ></div>

      <!-- Inner Orbit Track (Dashed Ring Line) -->
      <div
        class="absolute rounded-full border border-dashed border-forest-700/80 pointer-events-none transition-colors duration-500"
        :style="{
          width: `${innerRadius * 2}px`,
          height: `${innerRadius * 2}px`,
        }"
      ></div>

      <!-- Center Core: Natural Clean Photo Frame (NO ping/radar AI slop) -->
      <div
        class="relative z-20 w-14 h-14 sm:w-16 sm:h-16 rounded-full border-2 border-warm-400/90 shadow-[0_0_18px_rgba(212,165,116,0.2)] overflow-hidden bg-forest-950 p-1"
        :title="profile?.name || 'Muhamad Ibnhu'"
      >
        <img
          v-if="centerLogoUrl && !logoFailed"
          :src="centerLogoUrl"
          :alt="profile?.name || 'Foto'"
          class="w-full h-full object-cover rounded-full"
          @error="logoFailed = true"
        />
        <div v-else class="w-full h-full flex items-center justify-center font-bold text-warm-400 font-mono text-sm">
          <span>MI</span>
        </div>
      </div>

      <!-- Inner Orbit Items: Natural clean logos (NO circular bubble containers), with direct hover tooltip -->
      <div
        v-for="(skill, idx) in innerSkills"
        :key="skill.id || skill.name || idx"
        class="orbit-item orbit-inner-item"
        :style="{
          '--angle': `${(idx * (360 / Math.max(innerSkills.length, 1)))}deg`,
          '--radius': `${innerRadius}px`,
          '--duration': '28s',
        }"
      >
        <div
          class="group/item relative w-6 h-6 sm:w-7 sm:h-7 flex items-center justify-center cursor-pointer pointer-events-auto transition-transform duration-300 hover:scale-125"
          @mouseenter="hoveredSkill = skill"
          @mouseleave="hoveredSkill = null"
        >
          <!-- SVG Icon -->
          <div
            v-if="skill.icon && skill.icon.trim().startsWith('<svg')"
            class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain"
            v-html="skill.icon"
          ></div>
          <!-- Image Icon -->
          <img
            v-else
            :src="getSkillIcon(skill)"
            :alt="skill.name"
            class="w-full h-full object-contain filter drop-shadow-sm"
            loading="lazy"
            @error="onSkillIconError($event, skill)"
          />

          <!-- Direct Floating Tooltip (Shows directly on the skill when hovering) -->
          <transition name="fade-tip">
            <div
              v-if="hoveredSkill === skill"
              class="absolute bottom-[calc(100%+6px)] left-1/2 -translate-x-1/2 px-2.5 py-1 rounded-md bg-forest-950 border border-forest-700 text-xs font-semibold text-mint-100 whitespace-nowrap shadow-xl pointer-events-none z-50 flex items-center"
            >
              {{ skill.name }}
            </div>
          </transition>
        </div>
      </div>

      <!-- Outer Orbit Items: Natural clean logos (NO circular bubble containers), with direct hover tooltip -->
      <div
        v-for="(skill, idx) in outerSkills"
        :key="skill.id || skill.name || idx"
        class="orbit-item orbit-outer-item"
        :style="{
          '--angle': `${(idx * (360 / Math.max(outerSkills.length, 1)))}deg`,
          '--radius': `${outerRadius}px`,
          '--duration': '38s',
        }"
      >
        <div
          class="group/item relative w-6 h-6 sm:w-7 sm:h-7 flex items-center justify-center cursor-pointer pointer-events-auto transition-transform duration-300 hover:scale-125"
          @mouseenter="hoveredSkill = skill"
          @mouseleave="hoveredSkill = null"
        >
          <!-- SVG Icon -->
          <div
            v-if="skill.icon && skill.icon.trim().startsWith('<svg')"
            class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain"
            v-html="skill.icon"
          ></div>
          <!-- Image Icon -->
          <img
            v-else
            :src="getSkillIcon(skill)"
            :alt="skill.name"
            class="w-full h-full object-contain filter drop-shadow-sm"
            loading="lazy"
            @error="onSkillIconError($event, skill)"
          />

          <!-- Direct Floating Tooltip (Shows directly on the skill when hovering) -->
          <transition name="fade-tip">
            <div
              v-if="hoveredSkill === skill"
              class="absolute bottom-[calc(100%+6px)] left-1/2 -translate-x-1/2 px-2.5 py-1 rounded-md bg-forest-950 border border-forest-700 text-xs font-semibold text-mint-100 whitespace-nowrap shadow-xl pointer-events-none z-50 flex items-center"
            >
              {{ skill.name }}
            </div>
          </transition>
        </div>
      </div>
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
const logoFailed = ref(false);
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
const innerRadius = computed(() => (isMobile.value ? 75 : 92));
const outerRadius = computed(() => (isMobile.value ? 122 : 148));

const centerLogoUrl = computed(() => {
  return props.profile?.hero_image_url ||
         props.profile?.avatar_url ||
         props.profile?.hero_image ||
         props.profile?.about_image_url ||
         '/storage/profile/vBfVcc3JaeCdZUCrq0THNsz7xsvdZuvxhR1Sh5bO.jpg';
});

// Official Devicon map for clean official tech icons
const deviconMap = {
  laravel: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg',
  html: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg',
  html5: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg',
  css: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg',
  css3: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg',
  tailwind: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg',
  'tailwind css': 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg',
  vue: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg',
  'vue.js': 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg',
  javascript: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg',
  js: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg',
  php: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg',
  'visual basic': 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/visualstudio/visualstudio-plain.svg',
  vb: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/visualstudio/visualstudio-plain.svg',
  git: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg',
  'git & github': 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg',
  github: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg',
  mysql: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg',
  sqlite: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/sqlite/sqlite-original.svg',
  docker: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg',
  react: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg',
  next: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg',
  'next.js': 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg',
};

const defaultSkills = [
  { name: 'Laravel', icon_url: deviconMap.laravel },
  { name: 'HTML', icon_url: deviconMap.html },
  { name: 'CSS', icon_url: deviconMap.css },
  { name: 'Tailwind CSS', icon_url: deviconMap['tailwind css'] },
  { name: 'Vue.js', icon_url: deviconMap['vue.js'] },
  { name: 'JavaScript', icon_url: deviconMap.javascript },
  { name: 'PHP', icon_url: deviconMap.php },
  { name: 'Visual Basic', icon_url: deviconMap['visual basic'] },
  { name: 'Git & GitHub', icon_url: deviconMap['git & github'] },
  { name: 'MySQL', icon_url: deviconMap.mysql },
  { name: 'SQLite', icon_url: deviconMap.sqlite },
];

const getSkillIcon = (skill) => {
  if (skill.icon_url && skill.icon_url.startsWith('http')) {
    return skill.icon_url;
  }
  if (skill.icon && skill.icon.startsWith('http')) {
    return skill.icon;
  }
  const key = (skill.name || '').toLowerCase().trim();
  if (deviconMap[key]) {
    return deviconMap[key];
  }
  return skill.icon_url || skill.icon || deviconMap.laravel;
};

const onSkillIconError = (event, skill) => {
  const key = (skill.name || '').toLowerCase().trim();
  if (deviconMap[key] && event.target.src !== deviconMap[key]) {
    event.target.src = deviconMap[key];
  }
};

const activeSkills = computed(() => {
  if (Array.isArray(props.skills) && props.skills.length > 0) {
    return props.skills;
  }
  return defaultSkills;
});

// Partition skills evenly across Inner Orbit (5 items) and Outer Orbit (6 items)
const innerSkills = computed(() => {
  const list = activeSkills.value;
  if (!list.length) return [];
  const count = Math.min(5, Math.ceil(list.length / 2));
  return list.slice(0, count);
});

const outerSkills = computed(() => {
  const list = activeSkills.value;
  if (!list.length) return [];
  const count = Math.min(5, Math.ceil(list.length / 2));
  return list.slice(count);
});
</script>

<style scoped>
/*
 * Clean, natural circular orbit with automatic counter-rotation (stays upright)
 */
.orbit-stage.is-paused .orbit-item {
  animation-play-state: paused;
}

.orbit-item {
  position: absolute;
  top: 50%;
  left: 50%;
  margin-top: -15px;
  margin-left: -15px;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  pointer-events: none;
  will-change: transform;
  z-index: 15;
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

.fade-tip-enter-active,
.fade-tip-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-tip-enter-from {
  opacity: 0;
  transform: translateX(-50%) translateY(4px);
}

.fade-tip-leave-to {
  opacity: 0;
  transform: translateX(-50%) translateY(-2px);
}
</style>
