<template>
  <div>
    <!-- Page d'inscription réutilisant le design Tailwind depuis dayflow/inscription.php -->
    <div class="relative min-h-screen overflow-hidden bg-linear-to-br from-white via-df-light to-violet-100">
      <!-- Vague violette en bas à gauche -->
      <svg class="pointer-events-none absolute bottom-0 left-0 hidden lg:block w-[58%] h-[220px]" viewBox="0 0 800 220" preserveAspectRatio="none" aria-hidden="true">
        <defs><linearGradient id="wave" x1="0" y1="1" x2="1" y2="0">
          <stop offset="0" stop-color="#6D28D9"/><stop offset=".6" stop-color="#8B5CF6"/><stop offset="1" stop-color="#D946EF" stop-opacity=".4"/>
        </linearGradient></defs>
        <path d="M0 60 C 100 90, 220 140, 360 150 C 470 158, 560 190, 650 220 L0 220 Z" fill="url(#wave)"/>
      </svg>

      <div class="relative mx-auto grid max-w-[1400px] lg:grid-cols-[1.15fr_1fr] gap-8 px-6 sm:px-10 lg:px-14 py-8 min-h-screen">
        <!-- Colonne gauche (identique à inscription.php) -->
        <section class="hidden lg:flex flex-col">
          <a href="/" class="flex items-center gap-3 w-fit">
            <img :src="'/logo.png'" alt="DayFlow" class="h-14 w-auto mix-blend-multiply">
            <span class="text-4xl font-extrabold tracking-tight"><span class="text-df-ink">Day</span><span class="text-df-pink">Flow</span></span>
          </a>
          <div class="mt-12 max-w-[520px]">
            <p class="text-xs font-semibold tracking-[.2em] text-df-deep/80">ORGANISE • SUIVI • PROGRESSION</p>
            <h1 class="mt-4 text-5xl font-extrabold leading-[1.1] tracking-tight">
              Ta journée,<br><span class="text-df-primary">mieux organisée.</span>
            </h1>
            <p class="mt-5 text-[15px] leading-relaxed text-df-ink/70 max-w-[440px]">
              DayFlow est votre compagnon quotidien pour gérer vos tâches, suivre vos activités et garder un historique complet de votre journée. Simple, rapide et efficace !
            </p>
          </div>
          <div class="mt-8 flex-1 pb-40 grid gap-8 xl:grid-cols-[260px_minmax(0,1fr)] xl:gap-6 items-start content-start">
            <div>
              <ul class="space-y-6">
                <li class="flex gap-4">
                  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-100 text-df-deep">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                  </span>
                  <div><h3 class="font-bold text-sm">Crée ton compte</h3><p class="text-xs text-df-ink/60 mt-1">Inscris-toi en quelques secondes et accède à ton espace personnel.</p></div>
                </li>
                <li class="flex gap-4">
                  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-100 text-df-deep">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4M16 3v4M9 14l2 2 4-4"/></svg>
                  </span>
                  <div><h3 class="font-bold text-sm">Ajoute tes tâches</h3><p class="text-xs text-df-ink/60 mt-1">Enregistre facilement ce que tu as fait aujourd'hui, avec des détails si besoin.</p></div>
                </li>
                <li class="flex gap-4">
                  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-100 text-df-deep">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                  </span>
                  <div><h3 class="font-bold text-sm">Consulte ton historique</h3><p class="text-xs text-df-ink/60 mt-1">Retrouve toutes tes journées et analyse ta progression au fil du temps.</p></div>
                </li>
              </ul>
              <div class="mt-10 flex gap-3 text-sm">
                <svg class="h-5 w-5 shrink-0 text-df-primary mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.8 5.2L19 9l-5.2 1.8L12 16l-1.8-5.2L5 9l5.2-1.8zM19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9z"/></svg>
                <p><b class="text-df-deep">Plus qu'une to-do list,</b><br><span class="text-df-deep/80">DayFlow t'aide à devenir la meilleure version de toi-même.</span></p>
              </div>
            </div>
          </div>
        </section>

        <!-- Colonne droite : formulaire d'inscription -->
        <section class="flex flex-col">
          <div class="flex justify-center lg:justify-end items-center gap-2 text-sm italic font-medium text-df-deep lg:pt-1">
            Chaque tâche compte
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.600-7 10-7 10z"/></svg>
          </div>

          <div class="flex flex-1 items-center justify-center py-8">
            <div class="w-full max-w-[540px] rounded-3xl bg-white p-8 sm:p-10 shadow-[0_20px_60px_-15px_rgba(109,40,217,.18)] ring-1 ring-violet-100">
              <div class="flex items-center gap-3">
                <img :src="'/logo.png'" alt="DayFlow" class="h-12 w-auto mix-blend-multiply">
                <span class="text-3xl font-extrabold tracking-tight"><span class="text-df-ink">Day</span><span class="text-df-pink">Flow</span></span>
              </div>
              <h2 class="mt-7 text-3xl font-extrabold tracking-tight">Créer un compte</h2>
              <p class="mt-2 text-[15px] text-df-ink/60">Rejoins DayFlow et commence dès aujourd'hui à mieux gérer tes journées.</p>

              <!-- Messages d'erreur -->
              <div v-if="Object.keys(form.errors).length" class="mt-6 space-y-2">
                <div v-for="(message, key) in form.errors" :key="key" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                  {{ message }}
                </div>
              </div>

              <!-- Formulaire -->
              <form @submit.prevent="register" enctype="multipart/form-data" class="mt-6 space-y-4" novalidate>
                <div>
                  <label for="nom" class="block text-sm font-semibold">Nom complet</label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    <input type="text" id="nom" v-model="form.nom" required autocomplete="name" placeholder="Ex: Mouhassin ALI"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-4 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                  </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label for="sexe" class="block text-sm font-semibold">Sexe</label>
                    <div class="relative mt-2">
                      <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="15" r="5"/><path d="M13 11l7-7M15 4h5v5"/></svg>
                      <select id="sexe" v-model="form.sexe" required
                        class="w-full appearance-none rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-10 text-sm text-df-ink invalid:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                        <option value="" selected disabled>Choisis</option>
                        <option value="homme">Homme</option>
                        <option value="femme">Femme</option>
                      </select>
                      <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                  </div>
                  <div>
                    <label for="age" class="block text-sm font-semibold">Âge</label>
                    <div class="relative mt-2">
                      <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                      <input type="number" id="age" v-model="form.age" required min="1" max="120" placeholder="Ex: 25"
                        class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-4 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                    </div>
                  </div>
                </div>

                <div>
                  <label for="photo" class="block text-sm font-semibold">Photo de profil</label>
                  <div class="mt-2 flex items-center gap-4 rounded-xl border border-dashed border-violet-200 bg-df-light/60 p-3">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-violet-100 text-df-deep">
                      <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8a2 2 0 0 1 2-2h1.5l1.2-1.6A1 1 0 0 1 9.5 4h5a1 1 0 0 1 .8.4L16.5 6H18a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/><circle cx="12" cy="12.5" r="3.5"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                      <input type="file" id="photo" @change="onPhotoChange" accept="image/png,image/jpeg,image/webp"
                        class="block w-full text-xs text-df-ink/60 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-df-primary file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-df-deep">
                      <p class="mt-1.5 text-xs text-df-ink/50">JPG, PNG ou WebP.</p>
                    </div>
                  </div>
                </div>

                <div>
                  <label for="email" class="block text-sm font-semibold">Adresse e-mail</label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <input type="email" id="email" v-model="form.email" required autocomplete="email" placeholder="exemple@email.com"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-4 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                  </div>
                </div>

                <div>
                  <label for="telephone" class="block text-sm font-semibold">Téléphone <span class="font-normal text-df-ink/50">(facultatif)</span></label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M11 18.5h2"/></svg>
                    <input type="tel" id="telephone" v-model="form.telephone" inputmode="tel" autocomplete="tel" maxlength="20" placeholder="Ex: 01 97 00 00 00"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-4 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                  </div>
                </div>

                <div>
                  <label for="password" class="block text-sm font-semibold">Mot de passe</label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input type="password" id="password" v-model="form.password" required minlength="8" autocomplete="new-password" placeholder="Crée un mot de passe"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-12 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                    <button type="button" @click="togglePassword('password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-df-ink/50 hover:text-df-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary rounded">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>

                <div>
                  <label for="password_confirm" class="block text-sm font-semibold">Confirmer le mot de passe</label>
                  <div class="relative mt-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-df-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input type="password" id="password_confirm" v-model="form.password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Confirme ton mot de passe"
                      class="w-full rounded-xl border border-violet-100 bg-white py-3.5 pl-12 pr-12 text-sm placeholder:text-df-ink/40 focus:border-df-primary focus:outline-none focus:ring-2 focus:ring-df-primary/30">
                    <button type="button" @click="togglePassword('password_confirm')" class="absolute right-4 top-1/2 -translate-y-1/2 text-df-ink/50 hover:text-df-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-df-primary rounded">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>

                <button type="submit" :disabled="form.processing" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-linear-to-r from-df-primary to-df-pink py-3.5 font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-df-deep focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-7 7-7s7 3 7 7M19 8v6M16 11h6"/></svg>
                  S'inscrire
                </button>
              </form>

              <p class="mt-7 text-center text-sm text-df-ink/70">
                Déjà un compte ?<Link href="/connexion" class="font-semibold text-df-deep hover:text-df-primary hover:underline"> Se connecter</Link>
              </p>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  nom: '',
  sexe: '',
  age: '',
  email: '',
  telephone: '',
  password: '',
  password_confirmation: '',
  photo: null,
})

const onPhotoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.photo = file
  }
}

const togglePassword = (fieldId) => {
  const input = document.getElementById(fieldId)
  if (input) {
    const isPassword = input.type === 'password'
    input.type = isPassword ? 'text' : 'password'
  }
}

const register = () => {
  form.post('/inscription', {
    onSuccess: () => {
      // Redirection gérée par le contrôleur
    },
  })
}
</script>

<style>
.font-hand {
  font-family: 'Caveat', cursive;
}
</style>
