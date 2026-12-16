<template>
  <div>
    <!-- Page de connexion réutilisant le design Tailwind depuis dayflow/connexion.php -->
    <div class="relative min-h-screen overflow-hidden bg-linear-to-br from-white via-df-light to-violet-100">
      <!-- Vague violette en bas à gauche -->
      <svg class="pointer-events-none absolute bottom-0 left-0 hidden lg:block w-[58%] h-[260px]" viewBox="0 0 800 260" preserveAspectRatio="none" aria-hidden="true">
        <defs><linearGradient id="wave" x1="0" y1="1" x2="1" y2="0">
          <stop offset="0" stop-color="#6D28D9"/><stop offset=".6" stop-color="#8B5CF6"/><stop offset="1" stop-color="#D946EF" stop-opacity=".5"/>
        </linearGradient></defs>
        <path d="M0 120 C 120 70, 260 170, 380 190 C 480 205, 560 235, 640 260 L0 260 Z" fill="url(#wave)"/>
      </svg>

      <div class="relative mx-auto grid max-w-[1400px] lg:grid-cols-[1.15fr_1fr] gap-8 px-6 sm:px-10 lg:px-14 py-8 min-h-screen">
        <!-- Colonne gauche (identique à connexion.php) -->
        <section class="hidden lg:flex flex-col">
          <a href="/" class="flex items-center gap-3 w-fit">
            <img :src="'/logo.png'" alt="DayFlow" class="h-14 w-auto mix-blend-multiply">
            <div class="leading-none">
              <span class="text-4xl font-extrabold tracking-tight"><span class="text-df-ink">Day</span><span class="text-df-pink">Flow</span></span>
              <p class="mt-1 text-sm text-df-ink/70">Ta journée, mieux organisée.</p>
            </div>
          </a>
          <div class="mt-14 max-w-[560px]">
            <span class="inline-flex items-center gap-2 rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-df-deep">
              <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
              Se connecter
            </span>
            <h1 class="mt-5 text-5xl font-extrabold leading-[1.1] tracking-tight">
              Reprends le contrôle<br><span class="text-df-primary">de ta journée</span>
            </h1>
            <p class="mt-5 text-[15px] leading-relaxed text-df-ink/70 max-w-[480px]">
              Connecte-toi à ton compte DayFlow et accède à toutes tes tâches, ton historique et tes statistiques personnelles. Reste organisé, avance chaque jour.
            </p>
          </div>
          <div class="mt-8 flex-1 pb-40 grid gap-8 xl:grid-cols-[260px_minmax(0,1fr)] xl:gap-6 items-start content-start">
            <div>
              <ul class="space-y-6">
                <li class="flex gap-4">
                  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-100 text-df-deep">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4M16 3v4M9 14l2 2 4-4"/></svg>
                  </span>
                  <div><h3 class="font-bold text-sm">Tes tâches à portée de main</h3><p class="text-xs text-df-ink/60 mt-1">Consulte et gère toutes tes tâches depuis ton espace personnel.</p></div>
                </li>
                <li class="flex gap-4">
                  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-100 text-df-deep">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                  </span>
                  <div><h3 class="font-bold text-sm">Un historique complet</h3><p class="text-xs text-df-ink/60 mt-1">Revois ce que tu as fait, quand tu l'as fait.</p></div>
                </li>
                <li class="flex gap-4">
                  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-100 text-df-deep">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="13" width="4" height="7" rx="1"/><rect x="10" y="8" width="4" height="12" rx="1"/><rect x="16" y="4" width="4" height="16" rx="1"/></svg>
                  </span>
                  <div><h3 class="font-bold text-sm">Suis ta progression</h3><p class="text-xs text-df-ink/60 mt-1">Visualise tes statistiques et vois tes efforts porter leurs fruits.</p></div>
                </li>
              </ul>
              <p class="mt-10 -rotate-3 font-hand text-2xl text-df-deep leading-tight">
                De petites actions<br>font de grands résultats.
              </p>
            </div>
          </div>
        </section>

        <!-- Colonne droite : formulaire de connexion -->
        <section class="flex flex-col">
          <div class="flex justify-center lg:justify-end items-center gap-2 text-sm text-df-ink/70 lg:pt-1">
            <span>Pas encore de compte ?</span>
                        <Link href="/inscription" class="inline-flex items-center gap-1 font-semibold text-df-deep hover:text-df-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary rounded">
              S'inscrire
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </Link>
          </div>

          <div class="flex flex-1 items-center justify-center py-8">
            <div class="w-full max-w-[540px] rounded-3xl bg-white p-8 sm:p-10 shadow-[0_20px_60px_-15px_rgba(109,40,217,.18)] ring-1 ring-violet-100">
              <div class="flex items-center gap-3">
                <img :src="'/logo.png'" alt="DayFlow" class="h-12 w-auto mix-blend-multiply">
                <div class="leading-none">
                  <span class="text-3xl font-extrabold tracking-tight"><span class="text-df-ink">Day</span><span class="text-df-pink">Flow</span></span>
                  <p class="mt-1 text-xs text-df-ink/70">Ta journée, mieux organisée.</p>
                </div>
              </div>
              <h2 class="mt-8 text-3xl font-extrabold tracking-tight">Bon retour !</h2>
              <p class="mt-2 text-[15px] text-df-ink/60">Connecte-toi à ton compte pour continuer à gérer tes tâches et ton historique.</p>

              <!-- Message de succès -->
              <div v-if="success" role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ success }}
              </div>

              <!-- Messages d'erreur -->
              <div v-if="errors && Object.keys(errors).length" class="mt-6 space-y-2">
                <div v-for="(message, key) in errors" :key="key" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                  {{ message }}
                </div>
              </div>

              <!-- Formulaire -->
              <form @submit.prevent="login" class="mt-7 space-y-5" novalidate>
                <div>
                  <label for="email" class="block text-sm font-semibold">Adresse e-mail</label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <input type="email" id="email" v-model="form.email" required autocomplete="email" placeholder="exemple@email.com"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-4 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                  </div>
                </div>
                <div>
                  <label for="password" class="block text-sm font-semibold">Mot de passe</label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input type="password" id="password" v-model="form.password" required autocomplete="current-password" placeholder="Entre ton mot de passe"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-12 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                    <button type="button" @click="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-df-ink/50 hover:text-df-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary rounded">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                  <label class="flex cursor-pointer items-center gap-2.5">
                    <input type="checkbox" v-model="form.remember" class="h-5 w-5 rounded-md border-violet-200 accent-df-primary">
                    <span>Se souvenir de moi</span>
                  </label>
                  <a href="#" class="font-medium text-df-deep hover:text-df-primary">Mot de passe oublié ?</a>
                </div>
                                <button type="submit" :disabled="form.processing" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-linear-to-r from-df-primary to-df-pink py-3.5 text-base font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-df-deep focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                  Se connecter
                </button>
              </form>
              <p class="mt-8 text-center text-xs leading-relaxed text-df-ink/60">
                En te connectant, tu acceptes nos <a href="#" class="font-medium text-df-deep hover:underline">Conditions d'utilisation</a><br>
                et notre <a href="#" class="font-medium text-df-deep hover:underline">Politique de confidentialité</a>.
              </p>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const page = usePage()
const errors = computed(() => page.props.errors ?? {})
const success = computed(() => page.props.success ?? page.props.flash?.success ?? null)
const loading = ref(false)

const togglePassword = () => {
  const input = document.getElementById('password')
  const isPassword = input.type === 'password'
  input.type = isPassword ? 'text' : 'password'
}

const login = async () => {
  loading.value = true
  try {
    await form.post('/connexion')
  } catch (e) {
    // Inertia gère les erreurs automatiquement
  } finally {
    loading.value = false
  }
}
</script>

<style>
.font-hand {
  font-family: 'Caveat', cursive;
}
</style>
