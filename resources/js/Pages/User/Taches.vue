<template>
  <UserLayout :user="user" active="taches">
    <!-- Titre + bouton -->
    <section class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-[32px]">Mes tâches</h1>
        <p class="mt-1.5 text-base text-df-ink/55">Organise, suis et termine tout ce que tu as à faire.</p>
      </div>
      <button type="button" @click="ouvrirAjout"
        class="inline-flex items-center gap-2 rounded-xl bg-df-deep px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Ajouter une tâche
      </button>
    </section>

    <!-- Filtres -->
    <nav class="mt-8 flex gap-2 overflow-x-auto pb-1" aria-label="Filtrer les tâches">
      <button v-for="(lib, cle) in filtres" :key="cle" type="button" @click="setFiltre(cle)"
        class="inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition"
        :class="filtre === cle ? 'bg-df-deep text-white shadow-md shadow-violet-600/20' : 'bg-white text-df-ink/65 ring-1 ring-violet-100 hover:bg-violet-50 hover:text-df-deep'">
        {{ lib }}
        <span class="rounded-full px-2 py-0.5 text-xs" :class="filtre === cle ? 'bg-white/20' : 'bg-violet-100 text-df-deep'">{{ compte[cle] || 0 }}</span>
      </button>
    </nav>

    <!-- Liste -->
    <section class="mt-6 space-y-8" aria-label="Liste des tâches">
      <div v-if="Object.keys(groupesFiltres).length === 0" class="rounded-2xl border border-violet-100/80 bg-white px-6 pb-16 pt-12 text-center shadow-[0_1px_2px_rgba(109,40,217,.04)]">
        <svg class="mx-auto h-32 w-32" viewBox="0 0 160 160" fill="none" aria-hidden="true">
          <circle cx="80" cy="84" r="52" fill="#F3EEFF"/>
          <rect x="50" y="38" width="60" height="82" rx="6" fill="#fff" stroke="#A78BFA" stroke-width="3"/>
          <rect x="68" y="30" width="24" height="14" rx="5" fill="#C4B5FD" stroke="#A78BFA" stroke-width="3"/>
          <path d="m66 82 10 10 18-20" stroke="#A78BFA" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <p class="mt-4 text-base font-bold">{{ rechercheActive ? 'Aucune tâche ne correspond à ta recherche.' : (filtre === 'toutes' ? 'Aucune tâche pour le moment' : 'Aucune tâche dans cette catégorie') }}</p>
        <p class="mt-2 text-sm text-df-ink/55">{{ rechercheActive ? 'Essaie un autre mot-clé.' : (filtre === 'toutes' ? 'Clique sur « Ajouter une tâche » pour créer la première.' : 'Change de filtre ou ajoute une nouvelle tâche.') }}</p>
      </div>

      <div v-for="(liste, date) in groupesFiltres" :key="date">
        <h2 class="mb-3 px-1 text-sm font-bold text-df-ink/70">{{ libelleDate(date) }}</h2>
        <ul class="divide-y divide-violet-50 overflow-hidden rounded-2xl border border-violet-100/80 bg-white shadow-[0_1px_2px_rgba(109,40,217,.04)]">
          <li v-for="t in liste" :key="t.id" class="flex items-start gap-4 px-5 py-4 sm:px-6">
            <button type="button" @click="changerStatut(t, fini(t) ? 'prevue' : 'terminee')"
              :aria-label="fini(t) ? 'Marquer comme non terminée' : 'Marquer comme terminée'"
              class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full border-2 transition"
              :class="fini(t) ? 'border-df-primary bg-df-primary text-white' : 'border-violet-200 text-transparent hover:border-df-primary hover:text-df-primary/40'">
              <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
            </button>

            <div class="min-w-0 flex-1">
              <p class="text-[15px] font-semibold" :class="fini(t) ? 'text-df-ink/40 line-through' : ''">{{ t.nom }}</p>
              <p v-if="t.description" class="mt-1 line-clamp-2 whitespace-pre-line text-sm text-df-ink/55">{{ t.description }}</p>
              <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs font-semibold">
                <span v-if="heure5(t) !== '00:00'" class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2.5 py-1 text-df-deep">
                  <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ heure5(t) }}
                </span>
                <span v-if="t.statut === 'en_cours'" class="rounded-full bg-violet-100 px-2.5 py-1 text-df-deep">En cours</span>
                <span v-if="enRetard(t)" class="rounded-full bg-rose-50 px-2.5 py-1 text-rose-600 ring-1 ring-rose-100">En retard</span>
              </div>
            </div>

            <div class="flex shrink-0 items-center gap-1">
              <button v-if="t.statut === 'prevue'" type="button" @click="changerStatut(t, 'en_cours')" title="Démarrer" aria-label="Démarrer la tâche"
                class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-violet-50 hover:text-df-deep">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 0 0 1.5.9l10.5-6.5a1 1 0 0 0 0-1.8L9.5 4.6A1 1 0 0 0 8 5.5Z"/></svg>
              </button>
              <button type="button" @click="ouvrirEdition(t)" title="Modifier" aria-label="Modifier la tâche"
                class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-violet-50 hover:text-df-deep">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17l-1 3Z"/><path d="m14.5 7.5 3 3"/></svg>
              </button>
              <button type="button" @click="supprimer(t)" title="Supprimer" aria-label="Supprimer la tâche"
                class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-rose-50 hover:text-rose-600">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
              </button>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- Modale ajout / modification -->
    <div v-if="showModal" @click.self="fermerModal" class="fixed inset-0 z-50 flex items-center justify-center bg-df-ink/40 p-4 backdrop-blur-sm">
      <form @submit.prevent="enregistrer" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-7" autocomplete="off">
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-extrabold">{{ editingId ? 'Modifier la tâche' : 'Nouvelle tâche' }}</h2>
          <button type="button" @click="fermerModal" aria-label="Fermer" class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/50 hover:bg-violet-50">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
          </button>
        </div>

        <div v-if="Object.keys(errors).length" role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
          <p v-for="(msg, key) in errors" :key="key">{{ msg }}</p>
        </div>

        <div class="mt-5 space-y-4">
          <div>
            <label for="f-titre" class="mb-1.5 block text-sm font-semibold">Titre</label>
            <input id="f-titre" v-model="form.titre" type="text" required maxlength="150" placeholder="Ex : Préparer l'exposé"
              class="h-11 w-full rounded-xl border border-violet-100 bg-[#FAF8FF] px-4 text-sm outline-none transition placeholder:text-df-ink/40 focus:border-df-primary focus:bg-white focus:ring-4 focus:ring-violet-100">
          </div>
          <div>
            <label for="f-description" class="mb-1.5 block text-sm font-semibold">Description <span class="font-normal text-df-ink/45">(facultatif)</span></label>
            <textarea id="f-description" v-model="form.description" rows="3" maxlength="255" placeholder="Détails, notes…"
              class="w-full rounded-xl border border-violet-100 bg-[#FAF8FF] px-4 py-3 text-sm outline-none transition placeholder:text-df-ink/40 focus:border-df-primary focus:bg-white focus:ring-4 focus:ring-violet-100"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label for="f-date" class="mb-1.5 block text-sm font-semibold">Date</label>
              <input id="f-date" v-model="form.date_tache" type="date" required
                class="h-11 w-full rounded-xl border border-violet-100 bg-[#FAF8FF] px-4 text-sm outline-none transition focus:border-df-primary focus:bg-white focus:ring-4 focus:ring-violet-100">
            </div>
            <div>
              <label for="f-heure" class="mb-1.5 block text-sm font-semibold">Heure <span class="font-normal text-df-ink/45">(facultatif)</span></label>
              <input id="f-heure" v-model="form.heure" type="time"
                class="h-11 w-full rounded-xl border border-violet-100 bg-[#FAF8FF] px-4 text-sm outline-none transition focus:border-df-primary focus:bg-white focus:ring-4 focus:ring-violet-100">
            </div>
          </div>
        </div>

        <div class="mt-7 flex justify-end gap-3">
          <button type="button" @click="fermerModal" class="rounded-xl px-5 py-3 text-sm font-semibold text-df-ink/60 transition hover:bg-violet-50">Annuler</button>
          <button type="submit" :disabled="form.processing"
            class="rounded-xl bg-df-deep px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:opacity-60">
            {{ editingId ? 'Enregistrer' : 'Ajouter' }}
          </button>
        </div>
      </form>
    </div>
  </UserLayout>
</template>

<script setup>
import { computed, inject, onMounted, ref } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import UserLayout from '@/Layouts/UserLayout.vue'

const props = defineProps({
  user: Object,
  taches: Array,
  compte: Object,
  filtres: Object,
  filtre: String,
  groupes: Object,
  today: String,
  demain: String,
  hier: String,
})

const page = usePage()
const searchQuery = inject('searchQuery', ref(''))
const errors = computed(() => page.props.errors ?? {})

const showModal = ref(false)
const editingId = ref(null)

const form = useForm({
  titre: '',
  description: '',
  date_tache: '',
  heure: '',
  action: 'ajouter',
  page: 'taches',
  filtre: 'toutes',
})

const fini = (t) => t.statut === 'terminee'
const heure5 = (t) => (t.heure || '00:00').slice(0, 5)
const enRetard = (t) => t.statut !== 'terminee' && (t.date || '').slice(0, 10) < props.today
const rechercheActive = computed(() => searchQuery.value.trim() !== '')

/* Regroupement par date, filtré par la recherche instantanée */
const groupesFiltres = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  const res = {}
  for (const [date, liste] of Object.entries(props.groupes || {})) {
    const filtrees = liste.filter((t) => {
      if (!q) return true
      const texte = `${t.nom} ${t.description || ''} ${date}`.toLowerCase()
      return texte.includes(q)
    })
    if (filtrees.length) res[date] = filtrees
  }
  return res
})

const jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi']
const mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre']

const libelleDate = (d) => {
  const dt = new Date(d + 'T00:00:00')
  if (isNaN(dt.getTime())) return d
  const annee = dt.getFullYear() !== new Date().getFullYear() ? ' ' + dt.getFullYear() : ''
  const long = `${jours[dt.getDay()]} ${dt.getDate()} ${mois[dt.getMonth()]}${annee}`
  if (d === props.today) return "Aujourd'hui · " + long
  if (d === props.demain) return 'Demain · ' + long
  if (d === props.hier) return 'Hier · ' + long
  return long.charAt(0).toUpperCase() + long.slice(1)
}

const setFiltre = (f) => {
  router.get('/taches', f === 'toutes' ? {} : { filtre: f }, { preserveScroll: true, replace: true })
}

const ouvrirAjout = () => {
  editingId.value = null
  form.reset()
  form.clearErrors()
  form.action = 'ajouter'
  form.filtre = props.filtre || 'toutes'
  form.date_tache = props.today
  form.heure = ''
  showModal.value = true
}

const ouvrirEdition = (t) => {
  editingId.value = t.id
  form.clearErrors()
  form.action = 'modifier'
  form.filtre = props.filtre || 'toutes'
  form.titre = t.nom
  form.description = t.description || ''
  form.date_tache = (t.date || '').slice(0, 10)
  const h = heure5(t)
  form.heure = h === '00:00' ? '' : h
  showModal.value = true
}

const fermerModal = () => { showModal.value = false }

const enregistrer = () => {
  form.filtre = props.filtre || 'toutes'
  if (editingId.value) {
    form.action = 'modifier'
    form.put(`/taches/${editingId.value}`, {
      preserveScroll: true,
      onSuccess: () => { showModal.value = false },
    })
  } else {
    form.action = 'ajouter'
    form.post('/taches', {
      preserveScroll: true,
      onSuccess: () => { showModal.value = false; form.reset() },
    })
  }
}

const changerStatut = (t, statut) => {
  router.put(`/taches/${t.id}`, { action: 'statut', statut, page: 'taches', filtre: props.filtre || 'toutes' }, { preserveScroll: true })
}

const supprimer = (t) => {
  if (confirm('Supprimer cette tâche ?')) {
    router.delete(`/taches/${t.id}`, { data: { page: 'taches', filtre: props.filtre || 'toutes' }, preserveScroll: true })
  }
}

onMounted(() => {
  const params = new URLSearchParams(window.location.search)
  if (params.has('ajouter')) {
    ouvrirAjout()
  } else if (params.has('modifier')) {
    const id = Number(params.get('modifier'))
    const t = (props.taches || []).find((x) => Number(x.id) === id)
    if (t) ouvrirEdition(t)
  }
})
</script>
