<template>
  <SectionContainer
    id="about"
    badge="Tentang"
    title="Tentang Saya & Keahlian Teknis"
    description="Ringkasan latar belakang rekayasa perangkat lunak dan keahlian teknis utama saya."
  >
    <!-- 2 Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
      <!-- Left Column: About Me Card -->
      <div class="lg:col-span-7 flex flex-col" v-reveal="{ type: 'fade-right', delay: 40, duration: 700, distance: '24px' }">
        <GlassCard
          variant="primary"
          class="h-full group p-6 sm:p-7 flex flex-col justify-between"
          content-class="h-full flex flex-col justify-between"
        >
          <!-- Top Row: Photo + Narrative -->
          <div class="flex flex-col sm:flex-row gap-5 sm:gap-6 items-center sm:items-start relative z-10">
            <!-- Modern Portrait Photo Frame -->
            <div class="relative w-36 sm:w-44 aspect-[4/5] rounded-2xl overflow-hidden shrink-0 border border-forest-700/80 group-hover:border-sage-400/70 transition-all duration-300 shadow-md bg-forest-950">
              <img
                :src="profile?.about_image_url || profile?.about_image || profile?.avatar_url || '/storage/profile/vQNDsJ2Nb1YtlQ9dV3VcI7PaMFdF0BLZq3HIhLSv.jpg'"
                :alt="profile?.name || 'Foto Tentang Saya'"
                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
              />
              <!-- Subtle gradient overlay on bottom of photo -->
              <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-forest-950/90 via-forest-950/40 to-transparent pointer-events-none"></div>

              <!-- Floating Role Badge -->
              <div class="absolute bottom-2 inset-x-2 px-2.5 py-1 rounded-lg bg-forest-950/85 backdrop-blur-md border border-forest-700/70 text-[10px] font-medium text-mint-100 text-center shadow-sm">
                <span class="truncate block">{{ primaryRole }}</span>
              </div>
            </div>

            <!-- Content -->
            <div class="flex-1 flex flex-col text-center sm:text-left">
              <div class="flex items-center justify-center sm:justify-start mb-2 text-xs text-sage-400">
                <span>{{ profile?.location || 'Bandung, Indonesia' }}</span>
              </div>
              <h3 class="text-xl sm:text-2xl font-bold text-mint-100 mb-2.5 tracking-tight">
                Tentang Saya
              </h3>
              <p class="text-xs sm:text-sm text-mint-100/85 leading-relaxed whitespace-pre-line">
                {{ profile?.about_me || 'Saya adalah seorang Full-Stack Developer yang berdedikasi dalam membangun produk digital modern, cepat, dan terukur. Berpengalaman dalam merancang arsitektur backend berbasis Laravel, relational database MySQL, serta antarmuka interaktif dengan Vue 3 dan Tailwind CSS.' }}
              </p>
            </div>
          </div>

          <!-- Bottom Row: Social Media Channels (GitHub, Instagram, Twitter/X, etc.) with Hover.dev Cards Animation -->
          <div v-if="socialMediaList.length" class="pt-4 mt-5 border-t border-forest-700/60 relative z-10">
            <div class="flex items-center justify-between mb-2.5 px-0.5">
              <span class="text-[11px] font-semibold text-sage-400 uppercase tracking-wider">
                Media Sosial & Jejaring
              </span>
              <span class="text-[10px] text-sage-400/70">
                {{ socialMediaList.length }} Kanal Aktif
              </span>
            </div>

            <div :class="socialMediaList.length === 3 ? 'grid grid-cols-1 sm:grid-cols-3 gap-2.5' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5'">
              <a
                v-for="(item, idx) in socialMediaList"
                v-reveal="{ type: 'fade-up', delay: 200 + (idx * 70), duration: 500 }"
                :key="idx"
                :href="item.url"
                target="_blank"
                rel="noopener noreferrer"
                :title="item.name"
                class="group/social relative overflow-hidden flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl bg-forest-950/80 border border-forest-700/70 hover:border-sage-400/90 hover:-translate-y-0.5 transition-all duration-300 shadow-sm cursor-pointer"
              >
                <!-- Hover.dev Sliding Background Layer -->
                <div class="absolute inset-0 z-0 bg-gradient-to-r from-forest-800 to-forest-700/90 translate-y-full group-hover/social:translate-y-0 transition-transform duration-300 ease-out pointer-events-none"></div>

                <!-- Hover.dev Giant Watermark Icon in Top-Right -->
                <div class="absolute z-10 -top-4 -right-4 text-forest-700/20 group-hover/social:text-sage-400/20 group-hover/social:rotate-12 group-hover/social:scale-110 transition-all duration-300 pointer-events-none select-none">
                  <!-- Custom Uploaded or Linked Logo -->
                  <img
                    v-if="item.logo_file_url || (item.logo_source === 'url' && item.logo_url)"
                    :src="item.logo_file_url || item.logo_url"
                    :alt="item.name"
                    class="w-16 h-16 object-contain opacity-25 filter grayscale invert"
                  />
                  <!-- Preset GitHub -->
                  <svg v-else-if="(item.platform || '').toLowerCase().includes('github')" class="w-16 h-16 fill-current" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                  </svg>
                  <!-- Preset TikTok -->
                  <svg v-else-if="(item.platform || '').toLowerCase().includes('tiktok')" class="w-16 h-16 fill-current" viewBox="0 0 24 24">
                    <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.99v9.18c-.01 1.74-.53 3.48-1.57 4.88-1.49 2.04-3.9 3.25-6.42 3.21-2.07-.02-4.08-.85-5.58-2.27-1.74-1.64-2.64-3.98-2.48-6.38.16-2.58 1.57-4.94 3.79-6.24 1.71-1 3.76-1.33 5.72-.94v4.14c-1.11-.32-2.34-.23-3.39.27-.99.47-1.72 1.39-1.95 2.46-.31 1.45.24 3.03 1.41 3.92 1.09.84 2.58.98 3.81.38 1.11-.53 1.79-1.68 1.81-2.92V.02h-2.64z"/>
                  </svg>
                  <!-- Preset YouTube -->
                  <svg v-else-if="(item.platform || '').toLowerCase().includes('youtube')" class="w-16 h-16 fill-current" viewBox="0 0 24 24">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                  </svg>
                  <!-- Preset Instagram -->
                  <svg v-else-if="(item.platform || '').toLowerCase().includes('instagram')" class="w-16 h-16 fill-current" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                  </svg>
                  <!-- Preset Twitter / X -->
                  <svg v-else-if="(item.platform || '').toLowerCase().includes('twitter') || (item.platform || '').toLowerCase().includes('x')" class="w-16 h-16 fill-current" viewBox="0 0 24 24">
                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                  </svg>
                  <!-- Default Link Icon -->
                  <svg v-else class="w-16 h-16 text-sage-400 fill-none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                  </svg>
                </div>

                <!-- Foreground Content (z-20) -->
                <div class="relative z-20 flex items-center gap-2.5 min-w-0">
                  <!-- Logo / Icon Frame -->
                  <div class="w-8 h-8 rounded-lg bg-forest-900 border border-forest-700/80 flex items-center justify-center text-sage-400 group-hover/social:text-mint-100 group-hover/social:border-sage-400/60 shrink-0 transition-colors p-1.5 overflow-hidden">
                    <!-- Custom Uploaded or Linked Logo -->
                    <img
                      v-if="item.logo_file_url || (item.logo_source === 'url' && item.logo_url)"
                      :src="item.logo_file_url || item.logo_url"
                      :alt="item.name"
                      class="w-full h-full object-contain"
                    />

                    <!-- Preset GitHub -->
                    <svg v-else-if="(item.platform || '').toLowerCase().includes('github')" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                    </svg>

                    <!-- Preset TikTok -->
                    <svg v-else-if="(item.platform || '').toLowerCase().includes('tiktok')" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.99v9.18c-.01 1.74-.53 3.48-1.57 4.88-1.49 2.04-3.9 3.25-6.42 3.21-2.07-.02-4.08-.85-5.58-2.27-1.74-1.64-2.64-3.98-2.48-6.38.16-2.58 1.57-4.94 3.79-6.24 1.71-1 3.76-1.33 5.72-.94v4.14c-1.11-.32-2.34-.23-3.39.27-.99.47-1.72 1.39-1.95 2.46-.31 1.45.24 3.03 1.41 3.92 1.09.84 2.58.98 3.81.38 1.11-.53 1.79-1.68 1.81-2.92V.02h-2.64z"/>
                    </svg>

                    <!-- Preset YouTube -->
                    <svg v-else-if="(item.platform || '').toLowerCase().includes('youtube')" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>

                    <!-- Preset Instagram -->
                    <svg v-else-if="(item.platform || '').toLowerCase().includes('instagram')" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>

                    <!-- Preset Twitter / X -->
                    <svg v-else-if="(item.platform || '').toLowerCase().includes('twitter') || (item.platform || '').toLowerCase().includes('x')" class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                      <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>

                    <!-- Default Link Icon -->
                    <svg v-else class="w-3.5 h-3.5 text-sage-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                  </div>

                  <!-- Text -->
                  <div class="min-w-0">
                    <span class="block text-xs font-semibold text-mint-100 truncate group-hover/social:text-warm-400 transition-colors">
                      {{ item.name }}
                    </span>
                    <span class="block text-[10px] text-sage-400/80 group-hover/social:text-mint-100/90 transition-colors truncate">
                      {{ formatHandle(item.url, item.subtext) }}
                    </span>
                  </div>
                </div>

                <!-- External Arrow (z-20) -->
                <svg class="relative z-20 w-3.5 h-3.5 text-sage-400/60 group-hover/social:text-warm-400 group-hover/social:translate-x-1 transition-all duration-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
              </a>
            </div>
          </div>
        </GlassCard>
      </div>

      <!-- Right Column: Technical Skills Grid -->
      <div class="lg:col-span-5 flex flex-col" v-reveal="{ type: 'fade-left', delay: 120, duration: 700, distance: '24px' }">
        <GlassCard
          variant="secondary"
          class="h-full flex flex-col justify-between p-6 sm:p-7"
        >
          <div>
            <div class="mb-4">
              <h3 class="text-lg sm:text-xl font-bold text-mint-100 tracking-tight">
                Keahlian Teknis
              </h3>
            </div>

            <!-- Square Small Cards Grid with Rotating Shimmer Border Beam -->
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-3 gap-2.5">
              <div
                v-for="(skill, idx) in technicalSkills"
                v-reveal="{ type: 'scale-up', delay: 180 + (idx * 35), duration: 450, distance: '10px' }"
                :key="skill.id || skill.name"
                class="group relative overflow-hidden rounded-xl p-[1.5px] bg-forest-800/60 hover:shadow-lg transition-all duration-300"
              >
                <!-- Rotating Shimmer Border Beam (Muter secara aktif di border) -->
                <div
                  class="card-shimmer-beam z-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                ></div>

                <!-- Inner Skill Card Container -->
                <div class="relative z-10 w-full h-full bg-forest-900/95 rounded-[10.5px] p-2.5 flex flex-col items-center justify-center gap-2 transition-colors duration-200 group-hover:bg-forest-800/90 cursor-default">
                  <!-- Logo / Icon -->
                  <div class="w-9 h-9 rounded-lg bg-forest-950/90 p-1.5 flex items-center justify-center border border-forest-700/60">
                    <!-- Inline SVG support -->
                    <div
                      v-if="skill.icon && skill.icon.trim().startsWith('<svg')"
                      class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain"
                      v-html="skill.icon"
                    ></div>
                    <!-- Image URL / Uploaded File -->
                    <img
                      v-else-if="(skill.icon_url || skill.icon) && !brokenSkillIcons[skill.id || skill.name]"
                      :src="skill.icon_url || skill.icon"
                      :alt="skill.name"
                      class="w-full h-full object-contain"
                      loading="lazy"
                      @error="brokenSkillIcons[skill.id || skill.name] = true"
                    />
                    <!-- Fallback Tech Icon -->
                    <svg v-else class="w-4 h-4 text-sage-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                  </div>

                  <!-- Skill Name -->
                  <span class="text-[11px] font-medium text-mint-100 text-center line-clamp-1">
                    {{ skill.name }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </GlassCard>
      </div>
    </div>
  </SectionContainer>
</template>

<script setup>
import { ref, computed } from 'vue';
import SectionContainer from './ui/SectionContainer.vue';
import GlassCard from './ui/GlassCard.vue';

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
  skills: {
    type: Object,
    default: () => ({
      technical_grid: [],
      progress_bars: [],
    }),
  },
});

const brokenSkillIcons = ref({});

const primaryRole = computed(() => {
  if (Array.isArray(props.profile?.roles) && props.profile.roles.length > 0) {
    return props.profile.roles[0];
  }
  return 'Full-Stack Developer';
});

const formatHandle = (url, subtext) => {
  if (subtext && subtext.trim()) return subtext;
  if (!url) return 'Kunjungi Profil';
  try {
    const cleanUrl = url.replace(/https?:\/\/(www\.)?/, '').replace(/\/$/, '');
    const parts = cleanUrl.split('/');
    if (parts.length > 1 && parts[1]) {
      return '@' + parts[1];
    }
    return cleanUrl;
  } catch (e) {
    return 'Kunjungi Profil';
  }
};

const socialMediaList = computed(() => {
  const list = [];

  // 1. If backend has social_channels array (new format)
  if (Array.isArray(props.profile?.social_channels) && props.profile.social_channels.length > 0) {
    const socials = props.profile.social_channels.filter(c => c.category !== 'formal');
    if (socials.length > 0) return socials;
  }

  // 2. Fallback: Parse from social_links (old KeyValue format)
  const links = props.profile?.social_links;
  if (!links) return [];

  const platforms = ['github', 'instagram', 'tiktok', 'youtube', 'twitter', 'x'];

  if (Array.isArray(links)) {
    return links.filter(item => {
      const p = (item.name || item.platform || '').toLowerCase();
      return !['linkedin', 'whatsapp', 'email', 'gmail'].includes(p);
    });
  }

  if (typeof links === 'object') {
    for (const key of platforms) {
      if (links[key]) {
        list.push({
          name: key === 'x' ? 'Twitter / X' : key.charAt(0).toUpperCase() + key.slice(1),
          platform: key,
          url: links[key],
        });
      }
    }
  }

  return list;
});

const defaultTechSkills = [
  { name: 'Laravel 11', percentage: 92, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg' },
  { name: 'Vue.js 3', percentage: 88, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg' },
  { name: 'Tailwind CSS', percentage: 95, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg' },
  { name: 'MySQL', percentage: 85, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg' },
  { name: 'PHP 8.5', percentage: 90, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg' },
  { name: 'JavaScript', percentage: 89, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg' },
  { name: 'Git & GitHub', percentage: 87, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg' },
  { name: 'Docker', percentage: 76, icon_url: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg' },
];

const technicalSkills = computed(() => {
  if (props.skills?.technical_grid && props.skills.technical_grid.length > 0) {
    return props.skills.technical_grid;
  }
  return defaultTechSkills;
});
</script>
