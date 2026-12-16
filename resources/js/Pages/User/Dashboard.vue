<template>
  <UserLayout :user="user" active="index">
    <!-- Salutation -->
    <section>
      <h1 class="text-2xl font-extrabold tracking-tight sm:text-[32px]">Bonjour, {{ prenom }}</h1>
      <p class="mt-1.5 text-base text-df-ink/55">Voici un aperçu de ta journée d'aujourd'hui.</p>
    </section>

    <!-- Cartes statistiques -->
    <section class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-5" aria-label="Résumé du jour">
      <article class="rounded-2xl border border-violet-100/80 bg-white p-6 shadow-[0_1px_2px_rgba(109,40,217,.04)]">
        <span class="grid h-[54px] w-[54px] place-items-center rounded-full bg-violet-100 text-df-primary">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.1V12a9 9 0 1 1-5.3-8.2"/><path d="m8.5 11.5 3.5 3.5L21 6"/></svg>
        </span>
        <p class="mt-5 text-sm font-semibold">Tâches terminées</p>
        <p class="mt-2 text-[34px] font-extrabold leading-none">{{ stats.nbTerminees }}</p>
        <p class="mt-3 text-[13px] text-df-ink/50">sur {{ stats.nbTotalJour }} aujourd'hui</p>
      </article>

      <article class="rounded-2xl border border-violet-100/80 bg-white p-6 shadow-[0_1px_2px_rgba(109,40,217,.04)]">
        <span class="grid h-[54px] w-[54px] place-items-center rounded-full bg-violet-100 text-df-primary">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </span>
        <p class="mt-5 text-sm font-semibold">Tâches en cours</p>
        <p class="mt-2 text-[34px] font-extrabold leading-none">{{ stats.nbEnCours }}</p>
        <p class="mt-3 text-[13px] text-df-ink/50">en cours</p>
      </article>

      <article class="rounded-2xl border border-violet-100/80 bg-white p-6 shadow-[0_1px_2px_rgba(109,40,217,.04)]">
        <span class="grid h-[54px] w-[54px] place-items-center rounded-full bg-violet-100 text-df-primary">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="16" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17M9.5 15.5l2 2 3.5-3.5"/></svg>
        </span>
        <p class="mt-5 text-sm font-semibold">Tâches prévues</p>
        <p class="mt-2 text-[34px] font-extrabold leading-none">{{ stats.nbPrevues }}</p>
        <p class="mt-3 text-[13px] text-df-ink/50">aujourd'hui</p>
      </article>

      <article class="rounded-2xl border border-violet-100/80 bg-white p-6 shadow-[0_1px_2px_rgba(109,40,217,.04)]">
        <span class="grid h-[54px] w-[54px] place-items-center rounded-full bg-violet-100 text-df-primary">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="14" width="4" height="6" rx="1"/><rect x="10" y="9" width="4" height="11" rx="1"/><rect x="16" y="4" width="4" height="16" rx="1"/></svg>
        </span>
        <p class="mt-5 text-sm font-semibold">Productivité</p>
        <p class="mt-2 text-[34px] font-extrabold leading-none">{{ stats.productivite }}%</p>
        <p class="mt-3 text-[13px] text-df-ink/50">de ta journée</p>
      </article>
    </section>

    <!-- Tâches d'aujourd'hui -->
    <section class="mt-8 rounded-2xl border border-violet-100/80 bg-white shadow-[0_1px_2px_rgba(109,40,217,.04)]" aria-labelledby="titre-taches">
      <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 sm:px-7">
        <h2 id="titre-taches" class="text-lg font-bold">Mes tâches d'aujourd'hui</h2>
        <Link href="/taches?ajouter=1"
          class="inline-flex items-center gap-2 rounded-xl bg-df-deep px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
          Ajouter une tâche
        </Link>
      </div>

      <!-- État vide -->
      <div v-if="tachesDuJour.length === 0" class="flex flex-col items-center px-6 pb-16 pt-10 text-center sm:pb-20">
        <svg class="h-36 w-36" viewBox="0 0 160 160" fill="none" aria-hidden="true">
          <circle cx="80" cy="84" r="52" fill="#F3EEFF"/>
          <rect x="50" y="38" width="60" height="82" rx="6" fill="#fff" stroke="#A78BFA" stroke-width="3"/>
          <rect x="68" y="30" width="24" height="14" rx="5" fill="#C4B5FD" stroke="#A78BFA" stroke-width="3"/>
          <circle cx="80" cy="33" r="3" fill="#fff"/>
          <path d="m66 82 10 10 18-20" stroke="#A78BFA" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
          <g stroke="#C4B5FD" stroke-width="3" stroke-linecap="round"><path d="M122 46l5-6M129 62h8M30 98l-8-1M36 112l-5 5"/></g>
        </svg>
        <p class="mt-4 text-base font-bold">Aucune tâche pour le moment</p>
        <p class="mt-2 max-w-sm text-sm leading-relaxed text-df-ink/55">Clique sur le bouton ci-dessus pour ajouter ta première tâche de la journée.</p>
      </div>

      <!-- Liste des tâches -->
      <ul v-else class="divide-y divide-violet-50 px-5 pb-4 sm:px-6">
        <li v-for="t in tachesDuJour" :key="t.id" class="flex items-start gap-4 py-4">
          <button type="button" @click="changerStatut(t, fini(t) ? 'prevue' : 'terminee')"
            :aria-label="fini(t) ? 'Marquer comme non terminée' : 'Marquer comme terminée'"
            class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full border-2 transition"
            :class="fini(t) ? 'border-df-primary bg-df-primary text-white' : 'border-violet-200 text-transparent hover:border-df-primary hover:text-df-primary/40'">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
          </button>

          <div class="min-w-0 flex-1">
            <p class="text-[15px] font-semibold" :class="fini(t) ? 'text-df-ink/40 line-through' : ''">{{ t.nom }}</p>
            <p v-if="t.description" class="mt-1 line-clamp-2 whitespace-pre-line text-sm text-df-ink/55">{{ t.description }}</p>
            <div v-if="heure5(t) !== '00:00' || t.statut === 'en_cours'" class="mt-2.5 flex flex-wrap items-center gap-2 text-xs font-semibold">
              <span v-if="heure5(t) !== '00:00'" class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2.5 py-1 text-df-deep">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ heure5(t) }}
              </span>
              <span v-if="t.statut === 'en_cours'" class="rounded-full bg-violet-100 px-2.5 py-1 text-df-deep">En cours</span>
            </div>
          </div>

          <div class="flex shrink-0 items-center gap-1">
            <button v-if="t.statut === 'prevue'" type="button" @click="changerStatut(t, 'en_cours')" title="Démarrer" aria-label="Démarrer la tâche"
              class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-violet-50 hover:text-df-deep">
              <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 0 0 1.5.9l10.5-6.5a1 1 0 0 0 0-1.8L9.5 4.6A1 1 0 0 0 8 5.5Z"/></svg>
            </button>
            <Link :href="'/taches?modifier=' + t.id" title="Modifier" aria-label="Modifier la tâche"
              class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-violet-50 hover:text-df-deep">
              <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17l-1 3Z"/><path d="m14.5 7.5 3 3"/></svg>
            </Link>
            <button type="button" @click="supprimer(t)" title="Supprimer" aria-label="Supprimer la tâche"
              class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-rose-50 hover:text-rose-600">
              <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
            </button>
          </div>
        </li>
      </ul>
    </section>
  </UserLayout>
</template>

<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'
import UserLayout from '@/Layouts/UserLayout.vue'

const props = defineProps({
  user: Object,
  tachesDuJour: Array,
  stats: Object,
  notifications: Array,
  nonLues: Number,
})

const prenom = computed(() => (props.user?.nom || 'Utilisateur').trim().split(' ')[0])

const fini = (t) => t.statut === 'terminee'
const heure5 = (t) => (t.heure || '00:00').slice(0, 5)

const changerStatut = (t, statut) => {
  router.put(`/taches/${t.id}`, { action: 'statut', statut, page: 'index' }, { preserveScroll: true })
}

const supprimer = (t) => {
  if (confirm('Supprimer cette tâche ?')) {
    router.delete(`/taches/${t.id}`, { data: { page: 'index' }, preserveScroll: true })
  }
}
</script>
