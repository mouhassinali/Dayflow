<template>
  <div class="min-h-screen bg-[#FBFAFF] font-sans text-df-ink antialiased">
    <!-- ============ SIDEBAR (ordinateur) ============ -->
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-[260px] flex-col border-r border-violet-100 bg-white px-4 py-6 lg:flex">
      <Link href="/dashboard" class="flex items-center gap-2.5 px-2">
        <img :src="'/logo.png'" alt="" width="44" height="44" class="h-11 w-11 object-contain mix-blend-multiply">
        <span class="text-[28px] font-extrabold leading-none tracking-tight"><span class="text-df-ink">Day</span><span class="text-df-primary">Flow</span></span>
      </Link>

      <nav class="mt-9 flex-1 space-y-1.5 text-[15px] font-medium" aria-label="Navigation principale">
        <Link v-for="item in menu" :key="item.cle" :href="item.href"
          class="flex items-center gap-3.5 rounded-xl px-4 py-3"
          :class="active === item.cle ? 'bg-violet-100/80 font-semibold text-df-deep' : 'text-df-ink/65 transition hover:bg-violet-50 hover:text-df-deep'">
          <svg class="h-5 w-5" viewBox="0 0 24 24" :fill="item.cle === 'index' ? 'currentColor' : 'none'"
            :stroke="item.cle === 'index' ? 'none' : 'currentColor'" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" v-html="item.icone"></svg>
          {{ item.libelle }}
        </Link>
      </nav>

      <div class="border-t border-violet-100 px-2 pt-6">
        <svg class="h-5 w-5 text-df-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/></svg>
        <p class="mt-3 text-[13px] leading-relaxed text-df-ink/60">Chaque petite tâche<br>te rapproche de tes grands<br>objectifs.</p>
        <span class="mt-3 block h-0.5 w-6 rounded-full bg-df-primary"></span>
        <Link href="/logout" method="post" as="button"
          class="mt-5 flex items-center gap-2 text-[13px] font-medium text-df-ink/50 transition hover:text-df-deep">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="M15 8l4 4-4 4M19 12H9"/></svg>
          Se déconnecter
        </Link>
      </div>
    </aside>

    <!-- ============ CONTENU ============ -->
    <div class="lg:pl-[260px]">
      <!-- Barre du haut -->
      <header class="sticky top-0 z-20 flex h-[68px] items-center justify-between gap-4 border-b border-violet-100 bg-white/90 px-5 backdrop-blur sm:px-8 lg:h-[76px] lg:px-10">
        <Link href="/dashboard" class="flex items-center gap-2 lg:hidden">
          <img :src="'/logo.png'" alt="DayFlow" class="h-9 w-auto mix-blend-multiply">
          <span class="text-xl font-extrabold tracking-tight">Day<span class="text-df-primary">Flow</span></span>
        </Link>

        <form v-if="active === 'index' || active === 'taches'" role="search" @submit.prevent class="relative hidden w-full max-w-[520px] md:block">
          <svg class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-df-ink/45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input id="recherche" v-model="searchQuery" type="search" placeholder="Rechercher une tâche, une date..." aria-label="Rechercher une tâche"
            class="h-11 w-full rounded-xl border border-violet-100 bg-[#FAF8FF] pl-11 pr-20 text-sm text-df-ink placeholder:text-df-ink/45 outline-none transition focus:border-df-primary focus:bg-white focus:ring-4 focus:ring-violet-100">
          <kbd class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-df-ink/40">Ctrl + K</kbd>
        </form>

        <div class="ml-auto flex items-center gap-3 sm:gap-5">
          <!-- Cloche de notifications -->
          <div class="relative" id="notif-wrap">
            <button type="button" @click.stop="toggleNotifs" :aria-expanded="notifOpen" aria-label="Notifications" aria-haspopup="true"
              class="relative grid h-10 w-10 place-items-center rounded-full text-df-deep transition hover:bg-violet-50">
              <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/></svg>
              <span v-if="nonLues > 0" class="absolute -right-0.5 -top-0.5 min-w-[18px] rounded-full bg-df-primary px-1 text-center text-[11px] font-bold leading-[18px] text-white ring-2 ring-white">{{ nonLues > 9 ? '9+' : nonLues }}</span>
            </button>

            <div v-if="notifOpen" @click.stop role="dialog" aria-label="Notifications"
              class="absolute right-0 top-12 z-40 w-[340px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-xl shadow-violet-500/10">
              <div class="flex items-center justify-between border-b border-violet-100 px-4 py-3">
                <p class="text-sm font-bold">Notifications</p>
                <button type="button" @click="marquerToutesLues" :disabled="nonLues === 0"
                  class="text-xs font-semibold text-df-deep hover:underline disabled:opacity-40">Tout marquer comme lu</button>
              </div>
              <ul v-if="notifItems.length" class="max-h-[360px] divide-y divide-violet-50 overflow-y-auto text-sm">
                <li v-for="n in notifItems" :key="n.id" class="flex gap-3 px-4 py-3" :class="n.lue ? '' : 'bg-violet-50/60'">
                  <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full text-xs font-bold"
                    :class="n.type === 'rappel' ? 'bg-amber-100 text-amber-700' : 'bg-violet-100 text-df-deep'">
                    {{ n.type === 'rappel' ? '⏰' : '!' }}
                  </span>
                  <div class="min-w-0">
                    <p class="break-words text-[13px] leading-snug">{{ n.texte }}</p>
                    <p class="mt-1 text-[11px] text-df-ink/45">
                      {{ n.type === 'rappel' ? 'Rappel' : 'Alerte' }} · {{ n.canal === 'email' ? 'E-mail' : 'Message' }} · {{ quand(n.date) }}<template v-if="n.canal === 'email' && n.envoi === 'echouee'"> · envoi e-mail échoué</template>
                    </p>
                  </div>
                </li>
              </ul>
              <p v-else class="px-4 py-8 text-center text-sm text-df-ink/50">Aucune notification pour le moment.</p>
              <Link href="/profil" class="block border-t border-violet-100 px-4 py-3 text-center text-xs font-semibold text-df-deep hover:bg-violet-50">Choisir le mode de notification</Link>
            </div>
          </div>

          <Link href="/profil" class="flex items-center gap-3">
            <img v-if="photoUrl" :src="photoUrl" :alt="'Photo de profil de ' + user.nom" class="h-11 w-11 rounded-full object-cover ring-2 ring-violet-100">
            <span v-else :title="user.nom" class="grid h-11 w-11 place-items-center rounded-full bg-violet-100 text-base font-bold text-df-deep ring-2 ring-violet-100">{{ initiale }}</span>
            <span class="hidden text-sm font-semibold sm:block">{{ user.nom }}</span>
            <svg class="hidden h-4 w-4 text-df-ink/60 sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </Link>
        </div>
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
    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-violet-100 bg-white/95 px-2 py-2 backdrop-blur lg:hidden" aria-label="Navigation principale">
      <Link v-for="item in menuMobile" :key="item.cle" :href="item.href"
        class="flex flex-col items-center gap-1 rounded-xl py-1.5 text-[11px]"
        :class="active === item.cle ? 'font-semibold text-df-deep' : 'font-medium text-df-ink/50'">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" v-html="item.iconeMobile"></svg>
        {{ item.court }}
      </Link>
    </nav>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, provide, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
  user: { type: Object, required: true },
  active: { type: String, default: 'index' },
})

const page = usePage()
const flash = computed(() => page.props.flash ?? {})

const menu = [
  { cle: 'index', href: '/dashboard', libelle: 'Accueil', court: 'Accueil', icone: '<path d="M12 3.2 2.8 11a.8.8 0 0 0 .5 1.4H5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1v-7.6h1.7a.8.8 0 0 0 .5-1.4L12 3.2Z"/>', iconeMobile: '<path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v10h5v-6h4v6h5V10"/>' },
  { cle: 'taches', href: '/taches', libelle: 'Mes tâches', court: 'Tâches', icone: '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="m8.5 12 2.5 2.5 4.5-5"/>', iconeMobile: '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="m8.5 12 2.5 2.5 4.5-5"/>' },
  { cle: 'historique', href: '/historique', libelle: 'Historique', court: 'Historique', icone: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>', iconeMobile: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>' },
  { cle: 'profil', href: '/profil', libelle: 'Paramètres', court: 'Réglages', icone: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/>', iconeMobile: '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3"/>' },
]

const menuMobile = menu.map((m) => ({ ...m, court: m.court }))

const initiale = computed(() => (props.user?.nom || 'U').trim().charAt(0).toUpperCase())
const photoUrl = computed(() => props.user?.photo ? '/uploads/' + props.user.photo : '')

/* Recherche (utilisée par la page Mes tâches) */
const searchQuery = ref('')
provide('searchQuery', searchQuery)

/* Notifications */
const notifOpen = ref(false)
const notifItems = ref([])
const nonLues = ref(0)

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

const chargerNotifs = () => {
  fetch('/api/notifications', {
    headers: { Accept: 'application/json' },
    credentials: 'same-origin',
  })
    .then((r) => (r.ok ? r.json() : null))
    .then((d) => {
      if (d && d.items) {
        notifItems.value = d.items
        nonLues.value = d.non_lues
      }
    })
    .catch(() => {})
}

const toggleNotifs = () => {
  notifOpen.value = !notifOpen.value
  if (notifOpen.value) chargerNotifs()
}

const marquerToutesLues = () => {
  fetch('/api/notifications/lire', {
    method: 'POST',
    headers: {
      Accept: 'application/json',
      'X-CSRF-TOKEN': csrfToken(),
      'X-Requested-With': 'XMLHttpRequest',
    },
    credentials: 'same-origin',
  })
    .then((r) => (r.ok ? r.json() : null))
    .then(() => chargerNotifs())
    .catch(() => {})
}

const quand = (s) => {
  if (!s) return ''
  const d = new Date(String(s).replace(' ', 'T'))
  const diff = Math.round((Date.now() - d.getTime()) / 60000)
  if (isNaN(diff)) return ''
  if (diff < 1) return "À l'instant"
  if (diff < 60) return 'Il y a ' + diff + ' min'
  if (diff < 1440) return 'Il y a ' + Math.round(diff / 60) + ' h'
  return d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' }) + ' ' + d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })
}

const fermerNotifs = () => { notifOpen.value = false }
const onKeydown = (e) => {
  if (e.key === 'Escape') fermerNotifs()
  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
    e.preventDefault()
    document.getElementById('recherche')?.focus()
  }
}

let timer = null
onMounted(() => {
  document.addEventListener('click', fermerNotifs)
  document.addEventListener('keydown', onKeydown)
  chargerNotifs()
  timer = setInterval(() => { if (!document.hidden) chargerNotifs() }, 60000)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', fermerNotifs)
  document.removeEventListener('keydown', onKeydown)
  if (timer) clearInterval(timer)
})
</script>
