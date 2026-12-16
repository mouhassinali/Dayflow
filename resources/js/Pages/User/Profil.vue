<template>
  <UserLayout :user="user" active="profil">
    <div>
      <h1 class="text-2xl font-extrabold tracking-tight sm:text-[32px]">Paramètres</h1>
      <p class="mt-1.5 text-sm text-df-ink/55">Gère ton profil et choisis comment DayFlow te prévient.</p>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">

      <!-- Informations + mode de notification -->
      <form @submit.prevent="enregistrerInfos" class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm shadow-violet-500/5 sm:p-7 lg:col-span-2" novalidate>
        <h2 class="text-lg font-bold">Mon profil</h2>

        <div v-if="Object.keys(errors).length && infosSubmitted" role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
          <p v-for="(msg, key) in errors" :key="key">{{ msg }}</p>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2">
          <div>
            <label for="nom" class="block text-sm font-semibold">Nom complet</label>
            <input id="nom" v-model="infos.nom" type="text" required maxlength="100" :class="['mt-2', champ]">
          </div>
          <div>
            <label for="age" class="block text-sm font-semibold">Âge</label>
            <input id="age" v-model="infos.age" type="number" required min="1" max="120" :class="['mt-2', champ]">
          </div>
          <div>
            <label for="email" class="block text-sm font-semibold">Adresse e-mail</label>
            <input id="email" :value="user.email" type="email" disabled :class="['mt-2 bg-violet-50/50 text-df-ink/60', champ]">
            <p class="mt-1.5 text-xs text-df-ink/45">C'est ton identifiant de connexion ; il ne peut pas être modifié ici.</p>
          </div>
          <div>
            <label for="telephone" class="block text-sm font-semibold">Téléphone</label>
            <input id="telephone" v-model="infos.telephone" type="tel" inputmode="tel" autocomplete="tel" maxlength="20" placeholder="Ex : 01 97 00 00 00" :class="['mt-2', champ]">
            <p class="mt-1.5 text-xs text-df-ink/45">Facultatif. Utilisé pour les notifications par message.</p>
          </div>
        </div>

        <h2 class="mt-8 text-lg font-bold">Mode de notification</h2>
        <p class="mt-1 text-sm text-df-ink/55">Alertes de l'administrateur et rappels de tâches (30 min avant l'heure d'une tâche) arrivent par le canal choisi.</p>

        <fieldset class="mt-4 grid gap-3 sm:grid-cols-2">
          <legend class="sr-only">Mode de notification</legend>
          <label v-for="opt in modes" :key="opt.val"
            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition hover:bg-violet-50/50"
            :class="infos.mode_notification === opt.val ? 'border-df-primary bg-violet-50 ring-2 ring-df-primary/20' : 'border-violet-100'">
            <input type="radio" v-model="infos.mode_notification" :value="opt.val" class="mt-1 h-4 w-4 accent-df-primary">
            <span>
              <span class="block text-sm font-bold">{{ opt.lib }}</span>
              <span class="mt-0.5 block text-[13px] leading-snug text-df-ink/55">{{ opt.aide }}</span>
            </span>
          </label>
        </fieldset>

        <div class="mt-6 flex flex-wrap justify-end gap-3">
          <button type="submit" :disabled="infos.processing"
            class="rounded-xl bg-df-deep px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-df-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-df-deep focus-visible:ring-offset-2 disabled:opacity-60">Enregistrer</button>
        </div>
      </form>

      <!-- Notification de test -->
      <div class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm shadow-violet-500/5 sm:p-7">
        <h2 class="text-lg font-bold">Tester mes notifications</h2>
        <p class="mt-1 text-sm text-df-ink/55">Envoie-toi une notification de test par le mode actuellement enregistré, pour vérifier que tout fonctionne.</p>
        <button type="button" @click="testerNotification" :disabled="testing"
          class="mt-5 rounded-xl border border-violet-200 px-5 py-3 text-sm font-semibold text-df-deep transition hover:bg-violet-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary disabled:opacity-60">Envoyer une notification de test</button>
      </div>

      <!-- Mot de passe -->
      <form @submit.prevent="changerMotDePasse" class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm shadow-violet-500/5 sm:p-7" autocomplete="off" novalidate>
        <h2 class="text-lg font-bold">Mot de passe</h2>
        <div v-if="Object.keys(errors).length && passSubmitted" role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
          <p v-for="(msg, key) in errors" :key="key">{{ msg }}</p>
        </div>
        <div class="mt-4 space-y-3">
          <input v-model="passwords.mdp_actuel" type="password" required autocomplete="current-password" placeholder="Mot de passe actuel" aria-label="Mot de passe actuel" :class="champ">
          <input v-model="passwords.mdp_nouveau" type="password" required minlength="8" autocomplete="new-password" placeholder="Nouveau mot de passe (8 caractères min.)" aria-label="Nouveau mot de passe" :class="champ">
          <input v-model="passwords.mdp_nouveau_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Confirmer le nouveau mot de passe" aria-label="Confirmer le nouveau mot de passe" :class="champ">
        </div>
        <button type="submit" :disabled="passwords.processing"
          class="mt-5 rounded-xl border border-violet-200 px-5 py-3 text-sm font-semibold text-df-deep transition hover:bg-violet-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary disabled:opacity-60">Changer le mot de passe</button>
      </form>

    </div>
  </UserLayout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import UserLayout from '@/Layouts/UserLayout.vue'

const props = defineProps({
  user: Object,
  csrf: String,
})

const page = usePage()
const errors = computed(() => page.props.errors ?? {})

const champ = 'w-full rounded-xl border border-violet-100 bg-white px-4 py-3 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30'

const modes = [
  { val: 'message', lib: 'Message', aide: "Notification dans l'application (cloche), au numéro de téléphone renseigné." },
  { val: 'email', lib: 'E-mail', aide: "Un e-mail est envoyé à ton adresse, en plus de la cloche." },
]

const infosSubmitted = ref(false)
const passSubmitted = ref(false)
const testing = ref(false)

const infos = useForm({
  nom: props.user.nom || '',
  age: props.user.age || '',
  telephone: props.user.telephone || '',
  mode_notification: props.user.mode_notification || 'message',
})

const passwords = useForm({
  mdp_actuel: '',
  mdp_nouveau: '',
  mdp_nouveau_confirmation: '',
})

const enregistrerInfos = () => {
  infosSubmitted.value = true
  infos.post('/profil', {
    preserveScroll: true,
    onSuccess: () => { infosSubmitted.value = false },
  })
}

const changerMotDePasse = () => {
  passSubmitted.value = true
  passwords.post('/profil/mot-de-passe', {
    preserveScroll: true,
    onSuccess: () => {
      passSubmitted.value = false
      passwords.reset()
    },
  })
}

const testerNotification = () => {
  testing.value = true
  router.post('/profil/test-notification', {}, {
    preserveScroll: true,
    onFinish: () => { testing.value = false },
  })
}
</script>
