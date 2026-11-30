<template>
  <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
    <!-- Deep Gradient Base -->
    <div class="absolute inset-0 bg-gradient-to-b from-forest-950 via-forest-900 to-forest-950"></div>

    <!-- Soft Ambient Atmospheric Lighting Blobs -->
    <div class="absolute -top-40 -left-40 w-[42rem] h-[42rem] rounded-full bg-forest-700/25 blur-[150px]"></div>
    <div class="absolute top-1/3 -right-40 w-[36rem] h-[36rem] rounded-full bg-sage-400/10 blur-[160px]"></div>
    <div class="absolute bottom-10 left-1/4 w-[34rem] h-[34rem] rounded-full bg-warm-400/10 blur-[160px]"></div>

    <!-- Mode 1: Topographic Contour Lines with Traveling Luminous Beams (Adapted to Current Background) -->
    <svg
      v-if="bgMode === 'topography' || bgMode === 'hybrid'"
      class="absolute inset-0 w-full h-full object-cover pointer-events-none transition-opacity duration-700"
      :class="bgMode === 'hybrid' ? 'opacity-70' : 'opacity-100'"
      viewBox="0 0 1440 900"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      preserveAspectRatio="xMidYMid slice"
    >
      <defs>
        <!-- Beam Gradients with Fading Tail & Luminous Head -->
        <linearGradient id="beam-grad-sage" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#8EB69B" stop-opacity="0" />
          <stop offset="50%" stop-color="#8EB69B" stop-opacity="0.5" />
          <stop offset="90%" stop-color="#DAF1DE" stop-opacity="0.95" />
          <stop offset="100%" stop-color="#FFFFFF" stop-opacity="1" />
        </linearGradient>

        <linearGradient id="beam-grad-amber" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#D4A574" stop-opacity="0" />
          <stop offset="50%" stop-color="#D4A574" stop-opacity="0.5" />
          <stop offset="90%" stop-color="#FCE7D0" stop-opacity="0.95" />
          <stop offset="100%" stop-color="#FFFFFF" stop-opacity="1" />
        </linearGradient>

        <!-- Filters for Soft Organic Glow (No harsh AI-slop neon) -->
        <filter id="glow-sage" x="-30%" y="-30%" width="160%" height="160%">
          <feGaussianBlur stdDeviation="2.5" result="blur" />
          <feMerge>
            <feMergeNode in="blur" />
            <feMergeNode in="SourceGraphic" />
          </feMerge>
        </filter>

        <filter id="glow-amber" x="-30%" y="-30%" width="160%" height="160%">
          <feGaussianBlur stdDeviation="2.5" result="blur" />
          <feMerge>
            <feMergeNode in="blur" />
            <feMergeNode in="SourceGraphic" />
          </feMerge>
        </filter>
      </defs>

      <!-- Static Base Topographic Contour Curves -->
      <g stroke="#8EB69B" stroke-width="1.2" opacity="0.065" stroke-linecap="round">
        <path d="M -100 160 C 220 230, 480 110, 800 180 C 1120 250, 1300 130, 1600 200" />
        <path d="M -80 300 C 240 380, 520 240, 840 320 C 1140 400, 1320 260, 1620 340" />
        <path d="M -120 450 C 200 540, 500 360, 820 460 C 1120 560, 1310 410, 1640 490" />
        <path d="M -90 610 C 250 690, 540 510, 850 600 C 1150 690, 1340 550, 1650 630" />
        <path d="M -110 760 C 220 830, 510 680, 820 780 C 1110 880, 1320 730, 1630 810" />

        <!-- Elevation Ridge Islands -->
        <path d="M 460 260 C 570 190, 710 220, 750 290 C 790 360, 680 420, 560 400 C 440 380, 390 310, 460 260 Z" />
        <path d="M 500 285 C 580 240, 670 260, 700 305 C 730 350, 650 385, 570 375 C 490 365, 460 320, 500 285 Z" />
        <path d="M 960 570 C 1070 500, 1200 530, 1240 610 C 1280 690, 1180 750, 1070 740 C 960 720, 910 640, 960 570 Z" />
      </g>

      <!-- Animated Traveling Luminous Beams (Fluid Light Pulses) -->
      <g stroke-linecap="round">
        <!-- Beam 1: Emerald Sage flowing along Upper Slope -->
        <path
          d="M -100 160 C 220 230, 480 110, 800 180 C 1120 250, 1300 130, 1600 200"
          stroke="url(#beam-grad-sage)"
          stroke-width="2.2"
          filter="url(#glow-sage)"
          class="topo-beam topo-beam-1"
        />

        <!-- Beam 2: Warm Amber flowing along Center Valley -->
        <path
          d="M -120 450 C 200 540, 500 360, 820 460 C 1120 560, 1310 410, 1640 490"
          stroke="url(#beam-grad-amber)"
          stroke-width="2.2"
          filter="url(#glow-amber)"
          class="topo-beam topo-beam-2"
        />

        <!-- Beam 3: Soft Mint flowing along Lower Terrain -->
        <path
          d="M -90 610 C 250 690, 540 510, 850 600 C 1150 690, 1340 550, 1650 630"
          stroke="url(#beam-grad-sage)"
          stroke-width="2"
          filter="url(#glow-sage)"
          class="topo-beam topo-beam-3"
        />

        <!-- Beam 4: Pulsing orbit around Ridge 1 -->
        <path
          d="M 460 260 C 570 190, 710 220, 750 290 C 790 360, 680 420, 560 400 C 440 380, 390 310, 460 260 Z"
          stroke="url(#beam-grad-sage)"
          stroke-width="2"
          filter="url(#glow-sage)"
          class="topo-beam topo-beam-orbit-1"
        />

        <!-- Beam 5: Pulsing orbit around Ridge 2 (Warm Amber) -->
        <path
          d="M 960 570 C 1070 500, 1200 530, 1240 610 C 1280 690, 1180 750, 1070 740 C 960 720, 910 640, 960 570 Z"
          stroke="url(#beam-grad-amber)"
          stroke-width="2"
          filter="url(#glow-amber)"
          class="topo-beam topo-beam-orbit-2"
        />
      </g>
    </svg>

    <!-- Mode 2: Dark Architectural Grid with Laser Grid Beams (Like the Video, Aligned with Theme) -->
    <div
      v-if="bgMode === 'grid' || bgMode === 'hybrid'"
      class="absolute inset-0 pointer-events-none transition-opacity duration-700"
      :class="bgMode === 'hybrid' ? 'opacity-40' : 'opacity-100'"
    >
      <!-- Base Grid Lines -->
      <div
        class="absolute inset-0 opacity-[0.06] bg-[linear-gradient(to_right,#8EB69B_1px,transparent_1px),linear-gradient(to_bottom,#8EB69B_1px,transparent_1px)] bg-[size:4.5rem_4.5rem] [mask-image:radial-gradient(ellipse_70%_60%_at_50%_40%,#000_60%,transparent_100%)]"
      ></div>

      <!-- Traveling Grid Beams (SVG Overlay with Vertical & Horizontal Laser Pulses) -->
      <svg
        class="absolute inset-0 w-full h-full pointer-events-none [mask-image:radial-gradient(ellipse_75%_65%_at_50%_40%,#000_50%,transparent_100%)]"
        viewBox="0 0 1440 900"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        preserveAspectRatio="xMidYMid slice"
      >
        <defs>
          <linearGradient id="grid-beam-v-sage" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#8EB69B" stop-opacity="0" />
            <stop offset="70%" stop-color="#8EB69B" stop-opacity="0.8" />
            <stop offset="100%" stop-color="#DAF1DE" stop-opacity="1" />
          </linearGradient>
          <linearGradient id="grid-beam-v-amber" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#D4A574" stop-opacity="0" />
            <stop offset="70%" stop-color="#D4A574" stop-opacity="0.8" />
            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="1" />
          </linearGradient>
          <linearGradient id="grid-beam-h-sage" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#8EB69B" stop-opacity="0" />
            <stop offset="70%" stop-color="#8EB69B" stop-opacity="0.8" />
            <stop offset="100%" stop-color="#DAF1DE" stop-opacity="1" />
          </linearGradient>
        </defs>

        <!-- Vertical Traveling Beams -->
        <line x1="288" y1="0" x2="288" y2="900" stroke="url(#grid-beam-v-sage)" stroke-width="2" class="grid-beam-v grid-beam-v1" />
        <line x1="720" y1="0" x2="720" y2="900" stroke="url(#grid-beam-v-amber)" stroke-width="2.2" class="grid-beam-v grid-beam-v2" />
        <line x1="1152" y1="0" x2="1152" y2="900" stroke="url(#grid-beam-v-sage)" stroke-width="2" class="grid-beam-v grid-beam-v3" />

        <!-- Horizontal Traveling Beams -->
        <line x1="0" y1="216" x2="1440" y2="216" stroke="url(#grid-beam-h-sage)" stroke-width="2" class="grid-beam-h grid-beam-h1" />
        <line x1="0" y1="576" x2="1440" y2="576" stroke="url(#grid-beam-h-sage)" stroke-width="2" class="grid-beam-h grid-beam-h2" />
      </svg>
    </div>

    <!-- Interactive Background Mode Switcher (Discreet Floating Control) -->
    <div class="fixed bottom-4 right-4 z-50 pointer-events-auto">
      <div class="bg-forest-900/90 border border-forest-700/80 rounded-full p-1 shadow-elevated backdrop-blur-md flex items-center gap-1 text-[11px] font-mono">
        <button
          v-for="mode in modes"
          :key="mode.id"
          type="button"
          @click="setMode(mode.id)"
          class="px-2.5 py-1 rounded-full transition-all duration-200"
          :class="bgMode === mode.id ? 'bg-warm-400 text-forest-950 font-bold shadow-sm' : 'text-sage-400/80 hover:text-mint-100'"
          :title="mode.desc"
        >
          {{ mode.label }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const bgMode = ref('topography');

const modes = [
  { id: 'topography', label: 'Topografi Beam', desc: 'Garis kontur topografi organik dengan kilau cahaya mengalir (Sesuai background Anda saat ini)' },
  { id: 'grid', label: 'Grid Beam', desc: 'Grid arsitektural presisi dengan laser beam mengalir (Sesuai video Hover.dev)' },
  { id: 'hybrid', label: 'Hybrid', desc: 'Kombinasi Grid halus + Topografi berkilau' },
];

onMounted(() => {
  const saved = localStorage.getItem('portfolio_bg_beam_mode');
  if (saved && ['topography', 'grid', 'hybrid'].includes(saved)) {
    bgMode.value = saved;
  }
});

const setMode = (mode) => {
  bgMode.value = mode;
  localStorage.setItem('portfolio_bg_beam_mode', mode);
};
</script>

<style scoped>
/* Topographic Contour Beams (Traveling Luminous Pulses) */
.topo-beam {
  stroke-dasharray: 140 2400;
  stroke-dashoffset: 2540;
}

.topo-beam-1 {
  animation: travel-topo-1 8s ease-in-out infinite;
}

.topo-beam-2 {
  stroke-dasharray: 160 2400;
  animation: travel-topo-2 11s ease-in-out infinite 2s;
}

.topo-beam-3 {
  stroke-dasharray: 130 2400;
  animation: travel-topo-3 14s ease-in-out infinite 4.5s;
}

.topo-beam-orbit-1 {
  stroke-dasharray: 100 1200;
  stroke-dashoffset: 1300;
  animation: travel-orbit-1 7s linear infinite 1s;
}

.topo-beam-orbit-2 {
  stroke-dasharray: 110 1200;
  stroke-dashoffset: 1300;
  animation: travel-orbit-2 9s linear infinite 3s;
}

@keyframes travel-topo-1 {
  0% { stroke-dashoffset: 2540; opacity: 0; }
  10% { opacity: 0.9; }
  85% { opacity: 0.9; }
  100% { stroke-dashoffset: 0; opacity: 0; }
}

@keyframes travel-topo-2 {
  0% { stroke-dashoffset: 0; opacity: 0; }
  12% { opacity: 0.95; }
  88% { opacity: 0.95; }
  100% { stroke-dashoffset: 2560; opacity: 0; }
}

@keyframes travel-topo-3 {
  0% { stroke-dashoffset: 2530; opacity: 0; }
  15% { opacity: 0.85; }
  85% { opacity: 0.85; }
  100% { stroke-dashoffset: 0; opacity: 0; }
}

@keyframes travel-orbit-1 {
  0% { stroke-dashoffset: 1300; opacity: 0; }
  15% { opacity: 0.85; }
  85% { opacity: 0.85; }
  100% { stroke-dashoffset: 0; opacity: 0; }
}

@keyframes travel-orbit-2 {
  0% { stroke-dashoffset: 1300; opacity: 0; }
  15% { opacity: 0.85; }
  85% { opacity: 0.85; }
  100% { stroke-dashoffset: 0; opacity: 0; }
}

/* Grid Beams (Laser pulses traveling along straight grid lines) */
.grid-beam-v {
  stroke-dasharray: 120 1800;
  stroke-dashoffset: 1920;
}

.grid-beam-v1 {
  animation: travel-grid-v 6.5s ease-in-out infinite 0.5s;
}

.grid-beam-v2 {
  stroke-dasharray: 160 1800;
  animation: travel-grid-v 8.5s ease-in-out infinite 3s;
}

.grid-beam-v3 {
  animation: travel-grid-v 7.5s ease-in-out infinite 5s;
}

.grid-beam-h {
  stroke-dasharray: 140 2400;
  stroke-dashoffset: 2540;
}

.grid-beam-h1 {
  animation: travel-grid-h 8s ease-in-out infinite 1.5s;
}

.grid-beam-h2 {
  animation: travel-grid-h 10s ease-in-out infinite 4s;
}

@keyframes travel-grid-v {
  0% { stroke-dashoffset: 1920; opacity: 0; }
  15% { opacity: 0.95; }
  85% { opacity: 0.95; }
  100% { stroke-dashoffset: 0; opacity: 0; }
}

@keyframes travel-grid-h {
  0% { stroke-dashoffset: 2540; opacity: 0; }
  15% { opacity: 0.9; }
  85% { opacity: 0.9; }
  100% { stroke-dashoffset: 0; opacity: 0; }
}
</style>
