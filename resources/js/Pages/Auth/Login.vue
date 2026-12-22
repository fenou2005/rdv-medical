<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import Logo from '@/Components/Logo.vue'
import Vague from '@/Components/Vague.vue'
import '../../../css/variables.css'

defineProps({ canResetPassword: Boolean, status: String })
const form = useForm({ email: '', password: '', remember: false })
const voir = ref(false)
const envoyer = () => form.post('/login', { onFinish: () => form.reset('password') })
</script>

<template>
  <Head title="Connexion" />
  <div class="flex min-h-screen items-center justify-center p-3" style="background: var(--fond)">
    <div class="w-full max-w-sm overflow-hidden rounded-3xl bg-white shadow-xl">
      <div class="relative flex h-44 items-center justify-center" style="background: linear-gradient(180deg, #bcd7f5, #eaf3fd)">
        <img src="/images/hopital.jpg" alt="" class="absolute inset-0 h-full w-full object-cover" @error="$event.target.style.display = 'none'" />
        <span class="text-7xl opacity-60">🏥</span>
        <div class="absolute bottom-4 rounded-full bg-white/90 p-3 shadow"><Logo :size="52" /></div>
      </div>
      <div class="-mt-4 rounded-t-3xl bg-white px-6 pb-4 pt-5 text-center">
        <h1 class="text-3xl font-bold text-[var(--marine)]">MediCare</h1>
        <p class="text-sm text-slate-500">Santé pour tous</p>
        <h2 class="mt-3 text-xl font-bold text-[var(--marine)]">Se connecter</h2>
        <p class="text-sm text-slate-500">Accédez à votre espace personnel</p>
        <p v-if="status" class="mt-2 text-[var(--vert-fonce)]">{{ status }}</p>
        <form class="mt-4 grid gap-3 text-left" @submit.prevent="envoyer">
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">✉</span><input v-model="form.email" type="email" required autofocus placeholder="Adresse e-mail" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /></div>
          <div class="relative"><span class="absolute left-3 top-3 text-slate-400">🔒</span><input v-model="form.password" :type="voir ? 'text' : 'password'" required placeholder="Mot de passe" class="w-full rounded-xl border border-slate-200 bg-white p-3 pl-10 text-sm" /><button type="button" class="absolute right-3 top-2.5" @click="voir = !voir">👁</button></div>
          <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2"><input v-model="form.remember" type="checkbox" /> Se souvenir de moi</label>
            <Link v-if="canResetPassword" href="/forgot-password" class="text-[var(--bleu)]">Mot de passe oublié ?</Link>
          </div>
          <p v-for="(e, c) in form.errors" :key="c" class="text-sm text-red-600">{{ e }}</p>
          <button :disabled="form.processing" class="rounded-xl bg-[var(--bleu)] p-3 font-semibold text-white">→ Se connecter</button>
        </form>
        <p class="my-3 text-xs text-slate-500">Ou se connecter avec</p>
        <div class="flex justify-center gap-3">
          <button disabled title="Bientôt disponible" class="h-11 w-11 rounded-full border bg-white font-bold text-red-500">G</button>
          <button disabled title="Bientôt disponible" class="h-11 w-11 rounded-full border bg-white font-bold text-[var(--bleu)]">f</button>
          <button disabled title="Bientôt disponible" class="h-11 w-11 rounded-full border bg-white">🍎</button>
        </div>
        <div class="mt-4 rounded-xl bg-[var(--tint-info)] p-3 text-xs">Pas encore de compte ?<br /><Link href="/register" class="font-semibold text-[var(--bleu)] underline">Créer un compte</Link></div>
      </div>
      <Vague />
    </div>
  </div>
</template>
