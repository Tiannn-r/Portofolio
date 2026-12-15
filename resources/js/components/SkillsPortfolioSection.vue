<template>
  <div id="portfolio" class="relative py-12 z-10">
    <!-- My Portfolio Grid (3x2) -->
    <SectionContainer
      id="portfolio-grid"
      badge="Karya Pilihan"
      title="Portofolio & Proyek Pilihan"
      description="Kumpulan aplikasi web, mobile (Android), desktop, dan sistem perangkat lunak yang pernah saya bangun."
    >
      <!-- Category Filter Tabs (Sliding Glass Glider Radio Group) -->
      <div class="flex items-center justify-center mb-10 px-4" v-reveal="{ type: 'fade-up', delay: 40, duration: 600 }">
        <GlassRadioGroup
          v-model="selectedCategory"
          :options="categories"
          name="portfolio-category-filter"
          variant="warm"
        />
      </div>

      <!-- 3x2 Grid Display (6 Projects per page) with Smooth Hover.dev Glow & Relaxed Stagger Transition -->
      <transition name="portfolio-fade" mode="out-in">
        <div
          :key="`${selectedCategory}-${currentPage}`"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <div
            v-for="(project, idx) in paginatedProjects"
            :key="project.id || project.slug || project.title"
            class="group relative w-full overflow-hidden rounded-2xl bg-forest-800/80 p-[1.5px] transition-all duration-700 hover:scale-[1.01] hover:bg-forest-800/40 hover:shadow-2xl flex flex-col card-stagger-enter"
            :style="{
              '--stagger-delay': `${idx * 120}ms`
            }"
          >
          <!-- Rotating Conic Shimmer Beam on Hover (Hover.dev Shimmer Border Card) -->
          <div
            class="card-shimmer-beam z-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"
          ></div>

          <!-- Inner Card Container (100% Solid Background, No Center Bleed) -->
          <div class="relative z-10 w-full h-full flex flex-col justify-between overflow-hidden rounded-[14.5px] bg-[#0C201E] transition-colors duration-500 group-hover:bg-[#0C201E] flex-1">
<!-- Thumbnail Image -->
          <div class="relative h-48 overflow-hidden border-b border-forest-700/80 bg-forest-950">
            <img
              :src="project.thumbnail_url || project.thumbnail || 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80'"
              :alt="project.title"
              class="w-full h-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-forest-950/90 via-transparent to-transparent"></div>
            <!-- Category Tag -->
            <span class="absolute top-3 left-3 px-2.5 py-0.5 text-[10px] font-semibold tracking-wider uppercase bg-forest-950/90 text-sage-400 border border-forest-700 rounded-md backdrop-blur-md">
              {{ project.category }}
            </span>
          </div>

          <!-- Project Body -->
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-bold text-mint-100 group-hover:text-sage-400 transition-colors mb-2 line-clamp-1 tracking-tight">
                {{ project.title }}
              </h3>
              <p class="text-xs text-mint-100/75 leading-relaxed line-clamp-2 mb-4">
                {{ project.description }}
              </p>

              <!-- Tech Stack Badges -->
              <div class="flex flex-wrap gap-1.5 mb-5">
                <span
                  v-for="(tag, idx) in project.tech_stack"
                  :key="idx"
                  class="bg-forest-800 text-sage-400 text-[11px] px-2.5 py-0.5 rounded-md font-medium border border-forest-700/60"
                >
                  {{ tag }}
                </span>
              </div>
            </div>

            <!-- Card Bottom Actions -->
            <div class="flex items-center justify-between pt-3 border-t border-forest-700/50">
              <button
                @click="openModal(project)"
                type="button"
                class="text-xs text-warm-400 font-semibold hover:text-warm-500 inline-flex items-center gap-1 group/btn transition-colors cursor-pointer"
              >
                <span>Lihat Detail</span>
                <svg class="w-3 h-3 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>

              <div class="flex items-center gap-2">
                <!-- Repository GitHub Button -->
                <a
                  v-if="project.url_repo"
                  :href="project.url_repo"
                  target="_blank"
                  title="Source Code / Repository"
                  class="w-8 h-8 rounded-full bg-forest-800 text-sage-400 hover:text-mint-100 hover:bg-forest-700 flex items-center justify-center transition-all active:scale-90 border border-forest-700 hover:border-sage-400/50"
                >
                  <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                  </svg>
                </a>

                <!-- Demo / App Link Button -->
                <a
                  v-if="project.url_demo"
                  :href="project.url_demo"
                  target="_blank"
                  :title="getDemoButtonTitle(project)"
                  class="w-8 h-8 rounded-full bg-forest-800 text-sage-400 hover:text-mint-100 hover:bg-forest-700 flex items-center justify-center transition-all active:scale-90 border border-forest-700 hover:border-sage-400/50"
                >
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
          </div>
          </div>
        </div>
      </transition>

      <!-- Bounded Pagination (e.g. < Sebelumnya  1  2  3  ...  5  Selanjutnya >) -->
      <nav
        v-if="totalPages > 1"
        aria-label="Navigasi halaman portofolio"
        class="mt-10 flex items-center justify-center gap-1.5 sm:gap-2 select-none"
      >
        <!-- Previous Button -->
        <button
          type="button"
          :disabled="currentPage === 1"
          @click="goToPage(currentPage - 1)"
          class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-colors duration-200"
          :class="currentPage === 1 ? 'text-sage-400/35 cursor-not-allowed' : 'text-mint-100/80 hover:text-warm-400 cursor-pointer'"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
          <span class="hidden sm:inline">Sebelumnya</span>
        </button>

        <!-- Page Numbers & Ellipsis -->
        <div class="flex items-center gap-1 sm:gap-1.5">
          <template v-for="(item, index) in visiblePages" :key="`page-${index}-${item}`">
            <span
              v-if="item === '...'"
              class="w-7 sm:w-8 h-9 flex items-center justify-center text-sm text-sage-400/60 tracking-widest"
              aria-hidden="true"
            >
              ...
            </span>
            <button
              v-else
              type="button"
              @click="goToPage(item)"
              :aria-current="item === currentPage ? 'page' : undefined"
              class="w-9 h-9 rounded-full flex items-center justify-center text-xs sm:text-sm transition-all duration-300 cursor-pointer"
              :class="item === currentPage
                ? 'bg-warm-400 text-forest-950 font-bold shadow-[0_0_16px_rgba(212,165,116,0.3)]'
                : 'text-mint-100/80 font-medium hover:bg-forest-800/80 hover:text-warm-400'"
            >
              {{ item }}
            </button>
          </template>
        </div>

        <!-- Next Button -->
        <button
          type="button"
          :disabled="currentPage === totalPages"
          @click="goToPage(currentPage + 1)"
          class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-colors duration-200"
          :class="currentPage === totalPages ? 'text-sage-400/35 cursor-not-allowed' : 'text-mint-100/80 hover:text-warm-400 cursor-pointer'"
        >
          <span class="hidden sm:inline">Selanjutnya</span>
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </nav>
    </SectionContainer>

    <!-- Detail Modal using AdminModal -->
    <AdminModal
      :show="!!activeModalProject"
      :title="activeModalProject?.title || 'Detail Proyek'"
      max-width="2xl"
      @close="activeModalProject = null"
    >
      <div v-if="activeModalProject" class="space-y-4">
        <span class="inline-block px-2.5 py-0.5 text-xs uppercase tracking-wider text-sage-400 font-semibold font-mono bg-forest-800 rounded border border-forest-700">
          {{ activeModalProject.category }}
        </span>

        <div>
          <div
            class="relative rounded-xl overflow-hidden border border-forest-700 h-60 sm:h-72 bg-forest-950 ring-1 ring-sage-400/20 select-none"
            :class="modalImages.length > 1 ? 'cursor-grab active:cursor-grabbing touch-pan-y' : ''"
            @pointerdown="onSliderPointerDown"
            @pointerup="onSliderPointerUp"
            @pointercancel="sliderPointerStartX = null"
          >
            <!-- Horizontal Slide Track -->
            <div
              class="flex w-full h-full transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]"
              :style="{ transform: `translateX(-${activeImageIndex * 100}%)` }"
            >
              <div
                v-for="(imgUrl, imgIdx) in modalImages"
                :key="`${imgIdx}-${imgUrl}`"
                class="w-full h-full shrink-0 flex items-center justify-center"
              >
                <img
                  :src="imgUrl"
                  :alt="`${activeModalProject.title} (${imgIdx + 1})`"
                  class="w-full h-full object-cover object-center pointer-events-none"
                  draggable="false"
                />
              </div>
            </div>

            <!-- Left / Right Slide Arrows (Only shown when > 1 image) -->
            <template v-if="modalImages.length > 1">
              <button
                type="button"
                @click.stop="prevImage"
                aria-label="Foto sebelumnya"
                class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-forest-950/75 hover:bg-forest-900 border border-forest-700/80 text-mint-100 hover:text-warm-400 backdrop-blur-md flex items-center justify-center transition-all duration-200 shadow-lg cursor-pointer"
              >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
              </button>

              <button
                type="button"
                @click.stop="nextImage"
                aria-label="Foto selanjutnya"
                class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-forest-950/75 hover:bg-forest-900 border border-forest-700/80 text-mint-100 hover:text-warm-400 backdrop-blur-md flex items-center justify-center transition-all duration-200 shadow-lg cursor-pointer"
              >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </template>
          </div>

          <!-- Image Pagination Dots (Only shown when > 1 image) -->
          <div
            v-if="modalImages.length > 1"
            class="mt-2.5 flex items-center justify-center gap-1.5"
          >
            <button
              v-for="(_, dotIdx) in modalImages"
              :key="`img-dot-${dotIdx}`"
              type="button"
              @click="activeImageIndex = dotIdx"
              :aria-label="`Lihat foto ${dotIdx + 1}`"
              class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
              :class="activeImageIndex === dotIdx
                ? 'w-6 bg-warm-400'
                : 'w-2 bg-forest-700 hover:bg-sage-400/70'"
            ></button>
          </div>
        </div>

        <p class="text-sm text-mint-100/90 leading-relaxed whitespace-pre-line">
          {{ activeModalProject.description }}
        </p>

        <div>
          <span class="text-xs uppercase text-sage-400 font-semibold block mb-2 font-mono">Teknologi:</span>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="(tech, i) in activeModalProject.tech_stack"
              :key="i"
              class="px-3 py-1 rounded-md text-xs font-mono bg-forest-800 text-mint-100 border border-forest-700"
            >
              {{ tech }}
            </span>
          </div>
        </div>
      </div>

      <template #footer>
        <div v-if="activeModalProject" class="w-full flex items-center justify-between gap-3">
          <div class="flex items-center gap-2 flex-wrap">
            <BaseButton
              v-if="activeModalProject.url_demo"
              variant="primary"
              size="sm"
              as="a"
              :href="activeModalProject.url_demo"
              target="_blank"
            >
              <span>{{ getDemoButtonLabel(activeModalProject) }}</span>
              <template #icon-right>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
              </template>
            </BaseButton>

            <BaseButton
              v-if="activeModalProject.url_repo"
              variant="secondary"
              size="sm"
              as="a"
              :href="activeModalProject.url_repo"
              target="_blank"
            >
              <span>Lihat Repository</span>
              <template #icon-right>
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                </svg>
              </template>
            </BaseButton>
          </div>

          <BaseButton
            variant="ghost"
            size="sm"
            @click="activeModalProject = null"
          >
            <span>Tutup</span>
          </BaseButton>
        </div>
      </template>
    </AdminModal>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import SectionContainer from './ui/SectionContainer.vue';
import GlassCard from './ui/GlassCard.vue';
import BaseButton from './ui/BaseButton.vue';
import AdminModal from './ui/AdminModal.vue';
import GlassRadioGroup from './ui/GlassRadioGroup.vue';

const props = defineProps({
  projects: {
    type: Array,
    default: () => [],
  },
});

const selectedCategory = ref('Semua');
const currentPage = ref(1);
const perPage = 6;
const activeModalProject = ref(null);
const activeImageIndex = ref(0);
const sliderPointerStartX = ref(null);

const modalImages = computed(() => {
  if (!activeModalProject.value) return [];
  const imgs = [];
  const cover = activeModalProject.value.thumbnail_url || activeModalProject.value.thumbnail;
  if (cover) imgs.push(cover);
  const gallery = activeModalProject.value.gallery_urls || activeModalProject.value.gallery || [];
  if (Array.isArray(gallery)) {
    gallery.forEach((img) => {
      if (img && !imgs.includes(img)) {
        imgs.push(img);
      }
    });
  }
  return imgs;
});

const prevImage = () => {
  if (modalImages.value.length <= 1) return;
  activeImageIndex.value =
    (activeImageIndex.value - 1 + modalImages.value.length) % modalImages.value.length;
};

const nextImage = () => {
  if (modalImages.value.length <= 1) return;
  activeImageIndex.value = (activeImageIndex.value + 1) % modalImages.value.length;
};

const onSliderPointerDown = (e) => {
  if (modalImages.value.length <= 1) return;
  if (e.target.closest('button')) return;
  sliderPointerStartX.value = e.clientX;
};

const onSliderPointerUp = (e) => {
  if (sliderPointerStartX.value === null || modalImages.value.length <= 1) {
    sliderPointerStartX.value = null;
    return;
  }
  const diff = e.clientX - sliderPointerStartX.value;
  sliderPointerStartX.value = null;
  if (Math.abs(diff) < 35) return;
  if (diff < 0) {
    nextImage();
  } else {
    prevImage();
  }
};

const defaultProjects = [
  {
    title: 'Personal Portfolio & Admin CMS Engine',
    slug: 'portfolio-cms',
    category: 'Full-Stack Web',
    description: 'Sistem website portofolio interaktif yang terhubung langsung ke Content Management System (CMS) Admin dengan autentikasi Sanctum dan manajemen pesan kontak.',
    thumbnail_url: 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80',
    tech_stack: ['Laravel 11', 'Sanctum', 'Vue 3', 'Tailwind CSS', 'MySQL'],
    url_demo: 'https://portofolio.id',
    url_repo: 'https://github.com/Tiannn-r/Portofolio',
  },
];

const allProjects = computed(() => {
  if (props.projects && props.projects.length > 0) {
    return props.projects;
  }
  return defaultProjects;
});

const categories = computed(() => {
  const cats = new Set(['Semua']);
  allProjects.value.forEach(p => {
    if (p.category) cats.add(p.category);
  });
  return Array.from(cats);
});

const categoryFilteredProjects = computed(() => {
  if (selectedCategory.value === 'Semua') {
    return allProjects.value;
  }
  return allProjects.value.filter(p => p.category === selectedCategory.value);
});

const totalPages = computed(() => {
  return Math.max(1, Math.ceil(categoryFilteredProjects.value.length / perPage));
});

const paginatedProjects = computed(() => {
  const start = (currentPage.value - 1) * perPage;
  return categoryFilteredProjects.value.slice(start, start + perPage);
});

const visiblePages = computed(() => {
  const total = totalPages.value;
  const current = currentPage.value;

  if (total <= 4) {
    return Array.from({ length: total }, (_, i) => i + 1);
  }

  if (current <= 2) {
    return [1, 2, 3, '...', total];
  }

  if (current >= total - 1) {
    return [1, '...', total - 2, total - 1, total];
  }

  return [current - 1, current, current + 1, '...', total];
});

watch(selectedCategory, () => {
  currentPage.value = 1;
});

watch(totalPages, (newTotal) => {
  if (currentPage.value > newTotal) {
    currentPage.value = newTotal;
  }
});

const goToPage = (page) => {
  if (typeof page !== 'number' || page < 1 || page > totalPages.value || page === currentPage.value) {
    return;
  }
  currentPage.value = page;
  const section = document.getElementById('portfolio-grid');
  if (section) {
    const rect = section.getBoundingClientRect();
    if (rect.top < 0) {
      section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
};

const openModal = (project) => {
  activeImageIndex.value = 0;
  sliderPointerStartX.value = null;
  activeModalProject.value = project;
};

const getDemoButtonLabel = (project) => {
  const cat = (project?.category || '').toLowerCase();
  if (cat.includes('android') || cat.includes('mobile')) {
    return 'Unduh APK / Buka Aplikasi';
  }
  if (cat.includes('desktop')) {
    return 'Unduh Installer / Aplikasi';
  }
  return 'Buka Demo';
};

const getDemoButtonTitle = (project) => {
  const cat = (project?.category || '').toLowerCase();
  if (cat.includes('android') || cat.includes('mobile')) {
    return 'Demo / Link Unduh APK';
  }
  if (cat.includes('desktop')) {
    return 'Demo / Link Installer';
  }
  return 'Live Demo';
};
</script>


<style scoped>
/* Smooth Portfolio Category Filter Transition (Video 3 - Relaxed & Slow) */
@keyframes card-fade-up-enter {
  0% {
    opacity: 0;
    transform: translateY(26px) scale(0.97);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.card-stagger-enter {
  animation: card-fade-up-enter 0.85s cubic-bezier(0.16, 1, 0.3, 1) both;
  animation-delay: var(--stagger-delay, 0s);
  will-change: transform, opacity;
}

.portfolio-fade-enter-active {
  transition: opacity 0.4s ease;
}

.portfolio-fade-leave-active {
  transition: opacity 0.25s ease;
}

.portfolio-fade-enter-from,
.portfolio-fade-leave-to {
  opacity: 0;
}
</style>
