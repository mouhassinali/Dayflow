<template>
  <AdminLayout :admin="admin" active="utilisateurs">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-[32px]">Utilisateurs</h1>
        <p class="mt-1.5 text-sm text-df-ink/55">Gère les comptes de la plateforme et envoie des alertes.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <button type="button" @click="ouvrirAlerte"
          class="inline-flex items-center gap-2 rounded-xl border border-violet-200 bg-white px-5 py-3 text-sm font-semibold text-df-deep transition hover:bg-violet-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/></svg>
          Envoyer une alerte
        </button>
        <button type="button" @click="ouvrirAjout"
          class="inline-flex items-center gap-2 rounded-xl bg-df-deep px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-df-deep focus-visible:ring-offset-2">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
          Ajouter un utilisateur
        </button>
      </div>
    </div>

    <!-- Chiffres clés -->
    <section class="mt-8 grid grid-cols-2 gap-4 xl:grid-cols-4" aria-label="Résumé">
      <div v-for="c in cartes" :key="c.lib" class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm shadow-violet-500/5">
        <p class="text-[13px] font-medium text-df-ink/55">{{ c.lib }}</p>
        <p class="mt-2 text-[30px] font-extrabold leading-none">{{ c.val }}</p>
      </div>
    </section>

    <!-- Filtres -->
    <form @submit.prevent="filtrer" class="mt-8 grid gap-3 sm:grid-cols-[1fr_auto_auto_auto]" role="search">
      <input type="search" v-model="searchQuery" placeholder="Rechercher par nom ou e-mail" aria-label="Rechercher un utilisateur" :class="champ">
      <select v-model="filterStatut" aria-label="Statut du compte" :class="champ">
        <option value="">Tous les statuts</option>
        <option value="actif">Actifs</option>
        <option value="inactif">Inactifs</option>
      </select>
      <select v-model="filterMode" aria-label="Mode de notification" :class="champ">
        <option value="">Tous les modes</option>
        <option value="message">Message</option>
        <option value="email">E-mail</option>
      </select>
      <div class="flex gap-2">
        <button type="submit" class="flex-1 rounded-xl bg-df-deep px-5 py-3 text-sm font-semibold text-white transition hover:bg-df-primary">Filtrer</button>
        <button v-if="filtreActif" type="button" @click="effacerFiltres" class="rounded-xl px-4 py-3 text-sm font-semibold text-df-ink/60 transition hover:bg-violet-50">Effacer</button>
      </div>
    </form>

    <!-- Liste -->
    <section class="mt-6" aria-label="Liste des utilisateurs">
      <div class="mb-3 flex items-center justify-between px-1">
        <p class="text-sm font-bold text-df-ink/70">{{ libelleNombre }}{{ filtreActif ? ' (filtre actif)' : '' }}</p>
        <label v-if="utilisateurs.length" class="flex cursor-pointer items-center gap-2 text-sm font-medium text-df-ink/65">
          <input type="checkbox" :checked="tousCoches" @change="basculerTout" class="h-4 w-4 rounded accent-df-primary"> Tout sélectionner
        </label>
      </div>

      <div v-if="utilisateurs.length === 0" class="rounded-2xl border border-dashed border-violet-200 bg-white px-6 py-14 text-center">
        <p class="text-base font-bold">{{ filtreActif ? 'Aucun utilisateur ne correspond au filtre' : 'Aucun utilisateur pour le moment' }}</p>
        <p class="mx-auto mt-1.5 max-w-sm text-sm text-df-ink/55">{{ filtreActif ? 'Modifie ou efface le filtre.' : "Clique sur « Ajouter un utilisateur » pour créer le premier compte." }}</p>
      </div>

      <ul v-else class="divide-y divide-violet-50 overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm shadow-violet-500/5">
        <li v-for="u in utilisateurs" :key="u.id" class="flex flex-wrap items-center gap-x-4 gap-y-3 px-5 py-4 sm:px-6">
          <input type="checkbox" :value="u.id" v-model="selection" class="h-4 w-4 shrink-0 rounded accent-df-primary" :aria-label="'Sélectionner ' + u.nom">

          <img v-if="u.photo" :src="'/uploads/' + u.photo" alt="" class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-violet-100">
          <span v-else class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-violet-100 text-base font-bold text-df-deep">{{ initiale(u.nom) }}</span>

          <div class="min-w-0 flex-1 basis-48">
            <p class="truncate text-[15px] font-semibold">{{ u.nom }}</p>
            <p class="truncate text-sm text-df-ink/55">{{ u.email }}<template v-if="u.telephone"> · {{ u.telephone }}</template></p>
            <p class="mt-1 text-xs text-df-ink/45">Inscrit le {{ formatDate(u.date_inscription) }} · {{ u.nb_taches || 0 }} tâche{{ (u.nb_taches || 0) > 1 ? 's' : '' }}</p>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
              :class="u.statut === 'actif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ u.statut === 'actif' ? 'Actif' : 'Inactif' }}</span>
            <span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-df-deep">{{ u.mode_notification === 'email' ? 'E-mail' : 'Message' }}</span>
          </div>

          <button type="button" @click="supprimer(u)" title="Supprimer" :aria-label="'Supprimer ' + u.nom"
            class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/45 transition hover:bg-rose-50 hover:text-rose-600">
            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
          </button>
        </li>
      </ul>
    </section>

    <!-- MODALE : AJOUTER UN UTILISATEUR -->
    <div v-if="showAdd" @click.self="showAdd = false" class="fixed inset-0 z-50 flex items-center justify-center bg-df-ink/40 p-4">
      <form @submit.prevent="ajouter" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-7" autocomplete="off" novalidate>
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-extrabold">Nouvel utilisateur</h2>
          <button type="button" @click="showAdd = false" aria-label="Fermer" class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/50 hover:bg-violet-50">✕</button>
        </div>
        <p class="mt-1 text-sm text-df-ink/55">Le compte est actif immédiatement, sans paiement.</p>

        <div v-if="Object.keys(errors).length" role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
          <p v-for="(msg, key) in errors" :key="key">{{ msg }}</p>
        </div>

        <div class="mt-5 space-y-4">
          <div>
            <label for="a-nom" class="block text-sm font-semibold">Nom complet</label>
            <input id="a-nom" v-model="newUser.nom" type="text" required maxlength="100" :class="['mt-2', champ]">
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label for="a-sexe" class="block text-sm font-semibold">Sexe</label>
              <select id="a-sexe" v-model="newUser.sexe" required :class="['mt-2', champ]">
                <option value="homme">Homme</option>
                <option value="femme">Femme</option>
              </select>
            </div>
            <div>
              <label for="a-age" class="block text-sm font-semibold">Âge</label>
              <input id="a-age" v-model="newUser.age" type="number" required min="1" max="120" :class="['mt-2', champ]">
            </div>
          </div>
          <div>
            <label for="a-email" class="block text-sm font-semibold">Adresse e-mail</label>
            <input id="a-email" v-model="newUser.email" type="email" required :class="['mt-2', champ]">
          </div>
          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="a-tel" class="block text-sm font-semibold">Téléphone <span class="font-normal text-df-ink/50">(facultatif)</span></label>
              <input id="a-tel" v-model="newUser.telephone" type="tel" maxlength="20" :class="['mt-2', champ]">
            </div>
            <div>
              <label for="a-mode" class="block text-sm font-semibold">Notifications par</label>
              <select id="a-mode" v-model="newUser.mode_notification" :class="['mt-2', champ]">
                <option value="message">Message</option>
                <option value="email">E-mail</option>
              </select>
            </div>
          </div>
          <div>
            <label for="a-mdp" class="block text-sm font-semibold">Mot de passe provisoire</label>
            <input id="a-mdp" v-model="newUser.password" type="password" required minlength="8" autocomplete="new-password" placeholder="8 caractères minimum" :class="['mt-2', champ]">
          </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
          <button type="button" @click="showAdd = false" class="rounded-xl px-5 py-3 text-sm font-semibold text-df-ink/60 transition hover:bg-violet-50">Annuler</button>
          <button type="submit" :disabled="adding" class="rounded-xl bg-df-deep px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary disabled:opacity-60">Créer le compte</button>
        </div>
      </form>
    </div>

    <!-- MODALE : ENVOYER UNE ALERTE -->
    <div v-if="showAlert" @click.self="showAlert = false" class="fixed inset-0 z-50 flex items-center justify-center bg-df-ink/40 p-4">
      <form @submit.prevent="envoyerAlerte" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-7" novalidate>
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-extrabold">Envoyer une alerte</h2>
          <button type="button" @click="showAlert = false" aria-label="Fermer" class="grid h-9 w-9 place-items-center rounded-lg text-df-ink/50 hover:bg-violet-50">✕</button>
        </div>
        <p class="mt-1 text-sm text-df-ink/55">Chaque utilisateur reçoit l'alerte par le mode qu'il a choisi (message ou e-mail).</p>

        <div v-if="Object.keys(errors).length" role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
          <p v-for="(msg, key) in errors" :key="key">{{ msg }}</p>
        </div>

        <fieldset class="mt-5 space-y-2">
          <legend class="sr-only">Destinataires</legend>
          <label class="flex cursor-pointer items-center gap-3 rounded-xl border p-3 text-sm"
            :class="[alertCible === 'selection' ? 'border-df-primary bg-violet-50' : 'border-violet-100', selection.length === 0 ? 'opacity-50' : '']">
            <input type="radio" v-model="alertCible" value="selection" :disabled="selection.length === 0" class="accent-df-primary">
            <span>Les utilisateurs sélectionnés (<b>{{ selection.length }}</b>)</span>
          </label>
          <label class="flex cursor-pointer items-center gap-3 rounded-xl border p-3 text-sm"
            :class="alertCible === 'affiches' ? 'border-df-primary bg-violet-50' : 'border-violet-100'">
            <input type="radio" v-model="alertCible" value="affiches" class="accent-df-primary">
            <span>Tous les utilisateurs affichés{{ filtreActif ? ' (selon le filtre)' : '' }} (<b>{{ utilisateurs.length }}</b>)</span>
          </label>
        </fieldset>

        <div class="mt-4">
          <label for="alerte-msg" class="block text-sm font-semibold">Message</label>
          <textarea id="alerte-msg" v-model="alertMessage" rows="4" required maxlength="500" placeholder="Ex : Maintenance de la plateforme ce soir à 22 h." :class="['mt-2', champ]"></textarea>
          <p class="mt-1 text-right text-xs text-df-ink/45">{{ alertMessage.length }}/500</p>
        </div>

        <div class="mt-4 flex justify-end gap-3">
          <button type="button" @click="showAlert = false" class="rounded-xl px-5 py-3 text-sm font-semibold text-df-ink/60 transition hover:bg-violet-50">Annuler</button>
          <button type="submit" :disabled="sendingAlert" class="rounded-xl bg-df-deep px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary disabled:opacity-60">Envoyer</button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
  admin: Object,
  stats: Object,
  utilisateurs: Array,
  q: String,
  statut: String,
  mode: String,
  filtreActif: Boolean,
  csrf: String,
})

const page = usePage()
const errors = computed(() => page.props.errors ?? {})

const champ = 'w-full rounded-xl border border-violet-100 bg-white px-4 py-3 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30'

const cartes = computed(() => [
  { lib: 'Utilisateurs', val: props.stats.total },
  { lib: 'Comptes actifs', val: props.stats.actifs },
  { lib: 'Notifiés par message', val: props.stats.message },
  { lib: 'Notifiés par e-mail', val: props.stats.email },
])

const libelleNombre = computed(() => {
  const n = props.utilisateurs.length
  return `${n} utilisateur${n > 1 ? 's' : ''}`
})

const initiale = (nom) => (nom || '?').trim().charAt(0).toUpperCase()

const formatDate = (dateStr) => {
  if (!dateStr) return '—'
  const d = new Date(dateStr)
  if (isNaN(d.getTime())) return '—'
  return d.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' })
}

/* Filtres */
const searchQuery = ref(props.q || '')
const filterStatut = ref(props.statut || '')
const filterMode = ref(props.mode || '')

const filtrer = () => {
  router.get('/admin', {
    q: searchQuery.value,
    statut: filterStatut.value,
    mode: filterMode.value,
  }, { preserveState: true, preserveScroll: true, replace: true })
}

const effacerFiltres = () => {
  searchQuery.value = ''
  filterStatut.value = ''
  filterMode.value = ''
  router.get('/admin', {}, { preserveScroll: true, replace: true })
}

/* Sélection */
const selection = ref([])
const tousCoches = computed(() => props.utilisateurs.length > 0 && selection.value.length === props.utilisateurs.length)
const basculerTout = (e) => {
  selection.value = e.target.checked ? props.utilisateurs.map((u) => u.id) : []
}

/* Suppression */
const supprimer = (u) => {
  if (confirm(`Supprimer définitivement le compte de ${u.nom} et toutes ses données ?`)) {
    router.delete(`/admin/utilisateurs/${u.id}`, {
      preserveScroll: true,
      onSuccess: () => {
        selection.value = selection.value.filter((id) => id !== u.id)
      },
    })
  }
}

/* Ajout utilisateur */
const showAdd = ref(false)
const adding = ref(false)
const newUser = reactive({
  nom: '', sexe: 'homme', age: '', email: '', telephone: '',
  mode_notification: 'message', password: '',
})

const ouvrirAjout = () => { showAdd.value = true }

const ajouter = () => {
  adding.value = true
  router.post('/admin/utilisateurs', { ...newUser }, {
    preserveScroll: true,
    onSuccess: () => {
      showAdd.value = false
      Object.assign(newUser, {
        nom: '', sexe: 'homme', age: '', email: '', telephone: '',
        mode_notification: 'message', password: '',
      })
    },
    onFinish: () => { adding.value = false },
  })
}

/* Envoi d'alerte */
const showAlert = ref(false)
const sendingAlert = ref(false)
const alertCible = ref('affiches')
const alertMessage = ref('')

const ouvrirAlerte = () => {
  alertCible.value = selection.value.length > 0 ? 'selection' : 'affiches'
  showAlert.value = true
}

const envoyerAlerte = () => {
  if (!alertMessage.value.trim()) { alert('Écris un message.'); return }
  const ids = alertCible.value === 'selection'
    ? [...selection.value]
    : props.utilisateurs.map((u) => u.id)
  if (ids.length === 0) { alert('Aucun destinataire.'); return }
  sendingAlert.value = true
  router.post('/admin/alertes', { message: alertMessage.value, ids }, {
    preserveScroll: true,
    onSuccess: () => {
      showAlert.value = false
      alertMessage.value = ''
      selection.value = []
    },
    onFinish: () => { sendingAlert.value = false },
  })
}
</script>
