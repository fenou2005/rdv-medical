<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import Logo from '@/Components/Logo.vue'
import Vague from '@/Components/Vague.vue'
import '../../../css/variables.css'

const form = useForm({ role: 'patient', name: '', email: '', telephone: '', password: '', password_confirmation: '', specialite: '', documents: [] })
const voir = ref(false)
const envoyer = () => form.post('/register', { onFinish: () => form.reset('password', 'password_confirmation') })
</script>

<template>
  <Head title="Inscription" />
  <div class="flex min-h-screen items-center justify-center p-3" style="background: var(--fond)">
    <div class="w-full max-w-sm overflow-hidden rounded-3xl bg-white shadow-xl">
      <div class="relative flex h-40 items-center justify-between px-5" style="background: linear-gradient(120deg, #f4f9ff, #cfe2fa)">
        <img src="/images/medecin.jpg" alt="" class="absolute inset-0 h-full w-full object-cover object-top" @error="$event.target.style.display = 'none'" />
        <div class="relative flex flex-col items-start"><Logo :size="56" /><b class="text-xl text-[var(--marine)]">MediCare</b><span class="text-xs text-slate-500">Santé pour tous</span></div>
        <span class="relative text-8xl opacity-70">👩🏾‍⚕️</span>
      </div>
      <div class="px-6 pb-4 pt-4">
        <h2 class="text-xl font-bold text-[var(--marine)]">Créer votre compte</h2>
        <p class="text-xs text-slate-500">Rejoignez notre plateforme de santé</p>
        <form class="mt-3 grid gap-2.5" @submit.prevent="envoyer">
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">👤</span><input v-model="form.name" required placeholder="Nom complet" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /></div>
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">✉</span><input v-model="form.email" type="email" required placeholder="Adresse e-mail" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /></div>
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">📞</span><input v-model="form.telephone" placeholder="Numéro de téléphone" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /></div>
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">🔒</span><input v-model="form.password" :type="voir ? 'text' : 'password'" required placeholder="Mot de passe" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /><button type="button" class="absolute right-3 top-2.5" @click="voir = !voir">👁</button></div>
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">🔒</span><input v-model="form.password_confirmation" :type="voir ? 'text' : 'password'" required placeholder="Confirmer le mot de passe" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /></div>
          <p class="text-xs font-semibold">Vous êtes :</p>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" class="rounded-xl border p-2.5 text-sm font-semibold" :class="form.role === 'patient' ? 'bg-[var(--bleu)] text-white' : 'text-[var(--bleu)]'" @click="form.role = 'patient'">👤 Patient</button>
            <button type="button" class="rounded-xl border p-2.5 text-sm font-semibold" :class="form.role === 'medecin' ? 'bg-[var(--bleu)] text-white' : 'text-[var(--bleu)]'" @click="form.role = 'medecin'">🩺 Médecin</button>
          </div>
          <template v-if="form.role === 'medecin'">
            <input v-model="form.specialite" required placeholder="Spécialité" class="w-full rounded-xl border border-slate-200 p-3 text-sm" />
            <label class="text-xs">Diplômes et justificatifs (3 fichiers, 1 Mo chacun)
              <input type="file" multiple required accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full" @change="form.documents = Array.from($event.target.files)" />
            </label>
            <p class="text-xs text-[var(--orange-fonce)]">Votre compte sera activé après vérification par l’administrateur.</p>
          </template>
          <p v-for="(e, c) in form.errors" :key="c" class="text-sm text-red-600">{{ e }}</p>
          <button :disabled="form.processing" class="rounded-xl bg-[var(--bleu)] p-3 font-semibold text-white">→ S’inscrire</button>
        </form>
        <p class="mt-3 text-center text-xs">Déjà un compte ? <Link href="/login" class="font-semibold text-[var(--bleu)] underline">Se connecter</Link></p>
        <p class="my-2 text-center text-xs text-slate-500">Ou s’inscrire avec</p>
        <div class="flex justify-center gap-3">
          <button disabled title="Bientôt disponible" class="h-10 w-10 rounded-full border bg-white font-bold text-red-500">G</button>
          <button disabled title="Bientôt disponible" class="h-10 w-10 rounded-full border bg-white font-bold text-[var(--bleu)]">f</button>
          <button disabled title="Bientôt disponible" class="h-10 w-10 rounded-full border bg-white">🍎</button>
        </div>
      </div>
      <Vague />
    </div>
  </div>
</template>
