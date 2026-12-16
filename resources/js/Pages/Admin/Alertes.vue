<template>
  <AdminLayout :admin="admin" active="alertes">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-[32px]">Alertes envoyées</h1>
        <p class="mt-1.5 text-sm text-df-ink/55">Suivi des 100 dernières alertes et de leur état d'envoi.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <button v-if="nbEchecs > 0" type="button" @click="relancer" :disabled="relancing"
          class="rounded-xl border border-violet-200 bg-white px-5 py-3 text-sm font-semibold text-df-deep transition hover:bg-violet-50 disabled:opacity-60">
          Relancer les envois échoués ({{ nbEchecs }})
        </button>
        <Link href="/admin" class="rounded-xl bg-df-deep px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary">Nouvelle alerte</Link>
      </div>
    </div>

    <section class="mt-8" aria-label="Historique des alertes">
      <div v-if="alertes.length === 0" class="rounded-2xl border border-dashed border-violet-200 bg-white px-6 py-14 text-center">
        <p class="text-base font-bold">Aucune alerte envoyée</p>
        <p class="mx-auto mt-1.5 max-w-sm text-sm text-df-ink/55">Depuis la page Utilisateurs, sélectionne des destinataires puis clique sur « Envoyer une alerte ».</p>
      </div>

      <ul v-else class="divide-y divide-violet-50 overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm shadow-violet-500/5">
        <li v-for="a in alertes" :key="a.id" class="flex flex-wrap items-start gap-x-4 gap-y-2 px-5 py-4 sm:px-6">
          <div class="min-w-0 flex-1 basis-60">
            <p class="text-[15px] font-semibold">{{ a.nom }}</p>
            <p class="mt-0.5 break-words whitespace-pre-line text-sm text-df-ink/60">{{ a.message }}</p>
            <p class="mt-1.5 text-xs text-df-ink/45">
              {{ formatDate(a.date_envoi) }} · {{ a.lue ? 'lue' : 'non lue' }}<template v-if="a.tentatives > 1"> · {{ a.tentatives }} tentatives</template>
            </p>
          </div>
          <div class="flex items-center gap-2">
            <span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-df-deep">{{ a.canal === 'email' ? 'E-mail' : 'Message' }}</span>
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="etat(a.statut_envoi).classe">{{ etat(a.statut_envoi).libelle }}</span>
          </div>
        </li>
      </ul>
    </section>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineProps({
  admin: Object,
  alertes: Array,
  nbEchecs: Number,
})

const relancing = ref(false)

const relancer = () => {
  relancing.value = true
  router.post('/admin/alertes/relancer', {}, {
    preserveScroll: true,
    onFinish: () => { relancing.value = false },
  })
}

const formatDate = (s) => {
  if (!s) return '—'
  const d = new Date(s)
  if (isNaN(d.getTime())) return '—'
  return d.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' }) +
    ' à ' + d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })
}

const etat = (s) => ({
  envoyee: { libelle: 'Envoyée', classe: 'bg-emerald-100 text-emerald-700' },
  echouee: { libelle: 'Échec', classe: 'bg-rose-100 text-rose-700' },
  en_attente: { libelle: 'En attente', classe: 'bg-amber-100 text-amber-700' },
}[s] || { libelle: 'En attente', classe: 'bg-amber-100 text-amber-700' })
</script>
