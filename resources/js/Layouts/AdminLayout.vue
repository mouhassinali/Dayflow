<template>
  <div class="min-h-screen bg-[#FBFAFF] font-sans text-df-ink antialiased">
    <!-- ============ SIDEBAR (ordinateur) ============ -->
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-[260px] flex-col border-r border-violet-100 bg-white px-4 py-6 lg:flex">
      <Link href="/admin" class="flex items-center gap-2.5 px-2">
        <img :src="'/logo.png'" alt="" width="44" height="44" class="h-11 w-11 object-contain mix-blend-multiply">
        <span class="text-[28px] font-extrabold leading-none tracking-tight"><span class="text-df-ink">Day</span><span class="text-df-primary">Flow</span></span>
      </Link>
      <span class="mt-3 ml-2 inline-flex w-fit rounded-full bg-df-deep px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white">Administration</span>

      <nav class="mt-7 flex-1 space-y-1.5 text-[15px] font-medium" aria-label="Navigation principale">
        <Link v-for="item in menu" :key="item.cle" :href="item.href"
          class="flex items-center gap-3.5 rounded-xl px-4 py-3"
          :class="active === item.cle ? 'bg-violet-100/80 font-semibold text-df-deep' : 'text-df-ink/65 transition hover:bg-violet-50 hover:text-df-deep'">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" v-html="item.icone"></svg>
          {{ item.libelle }}
        </Link>
      </nav>

      <div class="border-t border-violet-100 px-2 pt-6">
        <p class="truncate text-sm font-semibold">{{ admin.nom }}</p>
        <p class="truncate text-xs text-df-ink/50">{{ admin.email }}</p>
        <Link href="/logout" method="post" as="button"
          class="mt-4 flex items-center gap-2 text-[13px] font-medium text-df-ink/50 transition hover:text-df-deep">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="M15 8l4 4-4 4M19 12H9"/></svg>
          Se déconnecter
        </Link>
      </div>
    </aside>

    <!-- ============ CONTENU ============ -->
    <div class="lg:pl-[260px]">
      <header class="sticky top-0 z-20 flex h-[68px] items-center justify-between gap-4 border-b border-violet-100 bg-white/90 px-5 backdrop-blur sm:px-8 lg:hidden">
        <Link href="/admin" class="flex items-center gap-2">
          <img :src="'/logo.png'" alt="DayFlow" class="h-9 w-auto mix-blend-multiply">
          <span class="text-xl font-extrabold tracking-tight">Day<span class="text-df-primary">Flow</span> <span class="rounded-full bg-df-deep px-2 py-0.5 align-middle text-[10px] font-bold uppercase text-white">Admin</span></span>
        </Link>
        <Link href="/logout" method="post" as="button" class="text-sm font-semibold text-df-deep">Quitter</Link>
      </header>

      <main class="px-5 pb-28 pt-8 sm:px-8 lg:px-10 lg:pb-12 lg:pt-12">
        <div class="mx-auto max-w-[1180px]">
          <div v-if="flash.success" role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ flash.success }}
          </div>
          <div v-if="flash.error" role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ flash.error }}
          </div>
          <slot />
        </div>
      </main>
    </div>

    <!-- ============ NAVIGATION (mobile) ============ -->
    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-2 border-t border-violet-100 bg-white/95 px-2 py-2 backdrop-blur lg:hidden" aria-label="Navigation principale">
      <Link v-for="item in menu" :key="item.cle" :href="item.href"
        class="flex flex-col items-center gap-1 rounded-xl py-1.5 text-[11px]"
        :class="active === item.cle ? 'font-semibold text-df-deep' : 'font-medium text-df-ink/50'">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" v-html="item.icone"></svg>
        {{ item.court }}
      </Link>
    </nav>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

defineProps({
  admin: { type: Object, required: true },
  active: { type: String, default: 'utilisateurs' },
})

const page = usePage()
const flash = computed(() => page.props.flash ?? {})

const menu = [
  { cle: 'utilisateurs', href: '/admin', libelle: 'Utilisateurs', court: 'Utilisateurs', icone: '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 4.8a3.2 3.2 0 0 1 0 6.4M18 14.4c1.8.7 3 2.1 3 4.1"/>' },
  { cle: 'alertes', href: '/admin/alertes', libelle: 'Alertes', court: 'Alertes', icone: '<path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/>' },
]
</script>
