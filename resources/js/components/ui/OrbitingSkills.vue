<template>
  <div class="relative w-full flex flex-col items-center justify-center select-none py-2">
    <!-- Orbit Canvas Stage -->
    <div
      class="orbit-stage relative w-[290px] h-[290px] sm:w-[350px] sm:h-[350px] flex items-center justify-center overflow-visible"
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
          v-if="centerLogoUrl && !logoFailed"
          :src="centerLogoUrl"
          :alt="profile?.name || 'Logo'"
          class="w-full h-full object-cover rounded-full"
          @error="logoFailed = true"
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
          '--duration': '26s',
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
            v-else
            :src="getSkillIcon(skill)"
            :alt="skill.name"
            class="w-full h-full object-contain"
            loading="lazy"
            @error="onSkillIconError($event, skill)"
          />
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
          '--duration': '36s',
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
            v-else
            :src="getSkillIcon(skill)"
            :alt="skill.name"
            class="w-full h-full object-contain"
            loading="lazy"
            @error="onSkillIconError($event, skill)"
          />
        </div>
      </div>
    </div>

    <!-- Active / Hovered Skill Highlight Pill Indicator -->
    <div class="mt-3 flex flex-col items-center justify-center h-8">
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
const innerRadius = computed(() => (isMobile.value ? 72 : 92));
const outerRadius = computed(() => (isMobile.value ? 120 : 150));

const centerLogoUrl = computed(() => {
  return props.profile?.hero_image_url ||
         props.profile?.avatar_url ||
         props.profile?.hero_image ||
         props.profile?.about_image_url ||
         '/storage/profile/vBfVcc3JaeCdZUCrq0THNsz7xsvdZuvxhR1Sh5bO.jpg';
});

// Official Devicon map for guaranteed 100% reliable icon resolution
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
  animation: orbit-clockwise var(--duration, 26s) linear infinite;
}

.orbit-outer-item {
  animation: orbit-counter-clockwise var(--duration, 36s) linear infinite;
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
