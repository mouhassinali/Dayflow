<template>
  <UserLayout :user="user" active="historique">
    <div>
      <h1 class="text-2xl font-extrabold tracking-tight sm:text-[32px]">Historique</h1>
      <p class="mt-1.5 text-sm text-df-ink/55">Retrouve tes actions passées et les tâches des jours précédents.</p>
    </div>

    <!-- Choix de la vue -->
    <nav class="mt-8 flex gap-2" aria-label="Type d'historique">
      <button type="button" @click="switchVue('actions')"
        class="rounded-full px-4 py-2 text-sm font-semibold transition"
        :class="vue === 'actions' ? 'bg-df-deep text-white shadow-md shadow-violet-600/20' : 'bg-white text-df-ink/65 ring-1 ring-violet-100 hover:bg-violet-50'">
        Mes actions
      </button>
      <button type="button" @click="switchVue('taches')"
        class="rounded-full px-4 py-2 text-sm font-semibold transition"
        :class="vue === 'taches' ? 'bg-df-deep text-white shadow-md shadow-violet-600/20' : 'bg-white text-df-ink/65 ring-1 ring-violet-100 hover:bg-violet-50'">
        Tâches passées
      </button>
    </nav>

    <!-- Filtres pour actions -->
    <nav v-if="vue === 'actions' && filtres" class="mt-4 flex gap-2 overflow-x-auto pb-1" aria-label="Filtrer les actions">
      <button v-for="(lib, cle) in filtres" :key="cle" type="button" @click="setFiltre(cle)"
        class="inline-flex shrink-0 rounded-full px-3.5 py-1.5 text-[13px] font-semibold transition"
        :class="filtre === cle ? 'bg-violet-100 text-df-deep' : 'text-df-ink/55 hover:bg-violet-50'">
        {{ lib }}
      </button>
    </nav>

    <section class="mt-6" aria-label="Liste de l'historique">
      <div v-if="Object.keys(groupes || {}).length === 0" class="rounded-2xl border border-dashed border-violet-200 bg-white px-6 py-14 text-center">
        <p class="text-base font-bold">{{ vue === 'taches' ? 'Aucune tâche passée' : 'Aucune action enregistrée' }}</p>
        <p class="mx-auto mt-1.5 max-w-sm text-sm text-df-ink/55">
          {{ vue === 'taches' ? 'Les tâches dont la date est dépassée apparaîtront ici.' : 'Tes ajouts, modifications et suppressions de tâches apparaîtront ici.' }}
        </p>
      </div>

      <div v-for="(liste, jour) in groupes" :key="jour" class="mb-7">
        <h2 class="mb-3 px-1 text-sm font-bold text-df-ink/70">{{ libelleJour(jour) }}</h2>
        <ul class="divide-y divide-violet-50 overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm shadow-violet-500/5">
          <template v-if="vue === 'taches'">
            <li v-for="t in liste" :key="t.id" class="flex items-start gap-4 px-5 py-4 sm:px-6">
              <span class="mt-0.5 shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold" :class="badgesStatut[t.statut] || ''">{{ libelleStatut(t.statut) }}</span>
              <div class="min-w-0">
                <p class="text-[15px] font-semibold" :class="t.statut === 'terminee' ? 'text-df-ink/50 line-through' : ''">{{ t.nom }}</p>
                <p v-if="t.description" class="mt-1 line-clamp-2 text-sm text-df-ink/55">{{ t.description }}</p>
                <p v-if="(t.heure || '00:00').slice(0, 5) !== '00:00'" class="mt-1.5 text-xs text-df-ink/45">{{ t.heure.slice(0, 5) }}</p>
              </div>
            </li>
          </template>

          <template v-else>
            <li v-for="a in liste" :key="a.id" class="flex items-start gap-4 px-5 py-4 sm:px-6">
              <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full" :class="styleAction(a.action).classe" :title="styleAction(a.action).libelle">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" v-html="styleAction(a.action).icone"></svg>
              </span>
              <div class="min-w-0 flex-1">
                <p class="text-[15px] font-semibold">{{ a.tache_nom }}</p>
                <p class="mt-0.5 text-sm text-df-ink/55">{{ styleAction(a.action).libelle }}<template v-if="a.details"> · {{ a.details }}</template></p>
              </div>
              <time class="shrink-0 pt-0.5 text-xs text-df-ink/45">{{ heure(a.date_action) }}</time>
            </li>
          </template>
        </ul>
      </div>
    </section>
  </UserLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import UserLayout from '@/Layouts/UserLayout.vue'

const props = defineProps({
  user: Object,
  vue: String,
  actions: Array,
  passees: Array,
  groupes: Object,
  filtres: Object,
  filtre: String,
})

const switchVue = (v) => {
  router.get('/historique', v === 'taches' ? { vue: 'taches' } : {}, { preserveScroll: true, replace: true })
}

const setFiltre = (f) => {
  router.get('/historique', f === 'toutes' ? { vue: 'actions' } : { vue: 'actions', filtre: f }, { preserveScroll: true, replace: true })
}

const jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi']
const mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre']

const dateStr = (d) => {
  const now = new Date()
  const hier = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1)
  const pad = (n) => String(n).padStart(2, '0')
  const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`
  const hierStr = `${hier.getFullYear()}-${pad(hier.getMonth() + 1)}-${pad(hier.getDate())}`
  return { d, today, hier: hierStr }
}

const libelleJour = (d) => {
  const dt = new Date(d + 'T00:00:00')
  if (isNaN(dt.getTime())) return d
  const { today, hier } = dateStr(d)
  const annee = dt.getFullYear() !== new Date().getFullYear() ? ' ' + dt.getFullYear() : ''
  const long = `${jours[dt.getDay()]} ${dt.getDate()} ${mois[dt.getMonth()]}${annee}`
  if (d === today) return "Aujourd'hui · " + long
  if (d === hier) return 'Hier · ' + long
  return long.charAt(0).toUpperCase() + long.slice(1)
}

const heure = (datetime) => {
  if (!datetime) return ''
  const d = new Date(datetime)
  if (isNaN(d.getTime())) return ''
  return d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })
}

const badgesStatut = {
  prevue: 'bg-violet-100 text-df-deep',
  en_cours: 'bg-amber-100 text-amber-700',
  terminee: 'bg-emerald-100 text-emerald-700',
}

const libelleStatut = (s) => ({ prevue: 'Prévue', en_cours: 'En cours', terminee: 'Terminée' }[s] || s)

const styleAction = (action) => ({
  ajout: { libelle: 'Ajoutée', classe: 'bg-emerald-100 text-emerald-700', icone: '<path d="M12 5v14M5 12h14"/>' },
  modification: { libelle: 'Modifiée', classe: 'bg-sky-100 text-sky-700', icone: '<path d="M4 20h4L19 9l-4-4L4 16v4Z"/>' },
  statut: { libelle: 'Statut', classe: 'bg-violet-100 text-df-deep', icone: '<path d="m5 12 4.5 4.5L19 7"/>' },
  suppression: { libelle: 'Supprimée', classe: 'bg-rose-100 text-rose-700', icone: '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>' },
}[action] || { libelle: action, classe: 'bg-violet-100 text-df-deep', icone: '<circle cx="12" cy="12" r="9"/>' })
</script>
