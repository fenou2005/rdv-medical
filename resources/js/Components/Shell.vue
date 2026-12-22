<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import Logo from '@/Components/Logo.vue'
import '../../css/variables.css'
import '../../css/mc.css'

const props = defineProps({ role: String, title: String, subtitle: String, notifs: { type: Number, default: 0 } })
const page = usePage()
const user = page.props.auth.user
const menus = {
  patient: [['🏠', 'Tableau de bord', '/rdv'], ['📅', 'Mes rendez-vous', '/rdv/gestion'], ['💳', 'Mes paiements', '/rdv/gestion'], ['📄', 'Mes demandes', '/rdv/gestion'], ['👤', 'Mon profil', '/profil'], ['🔔', 'Notifications', '/rdv/gestion'], ['🎧', 'Aide & Support', '/profil'], ['⚙️', 'Paramètres', '/profil']],
  medecin: [['📅', 'Mon planning', '/planning']],
  admin: [['🏠', 'Tableau de bord', '/admin'], ['🩺', 'Médecins', '/admin/gestion#medecins'], ['▦', 'Services', '/admin/gestion#services'], ['📅', 'Rendez-vous', '/admin/gestion#demandes'], ['👥', 'Utilisateurs', '/admin/gestion#comptes'], ['💳', 'Paiements', '/admin/gestion#demandes'], ['📊', 'Rapports', '/admin/export'], ['⚙️', 'Paramètres', '/admin/gestion']],
}
const chemin = (u) => u.split('#')[0]
const courant = page.url.split('?')[0].split('#')[0]
const actif = computed(() => (menus[props.role].find((m) => chemin(m[2]) === courant) || [])[1])
const initiales = user.name.split(' ').map((x) => x[0]).slice(0, 2).join('').toUpperCase()
const sortir = () => router.post('/logout')
</script>

<template>
  <div class="mc flex min-h-screen" style="background: var(--fond)">
    <aside class="hidden w-60 flex-col gap-1 p-4 text-white md:flex" style="background: var(--marine)">
      <div class="mb-4 flex flex-col items-center gap-1 py-3">
        <div class="rounded-xl bg-white p-1"><Logo :size="40" /></div>
        <b class="text-xl">MediCare</b>
        <span class="text-xs opacity-80">Santé pour tous</span>
      </div>
      <template v-for="m in menus[role]" :key="m[1]">
        <a v-if="m[2].endsWith('/export')" :href="m[2]" class="rounded-xl px-4 py-3 text-sm font-medium hover:bg-white/10">{{ m[0] }} {{ m[1] }}</a>
        <Link v-else :href="m[2]" class="rounded-xl px-4 py-3 text-sm font-medium" :style="actif === m[1] ? 'background:var(--bleu)' : ''">{{ m[0] }} {{ m[1] }}</Link>
      </template>
      <button class="rounded-xl px-4 py-3 text-left text-sm font-medium hover:bg-white/10" @click="sortir">⎋ Déconnexion</button>
      <div class="mt-auto rounded-2xl p-4 text-center text-sm" style="background: var(--marine-clair)">💙<br />Une meilleure santé, une vie meilleure !</div>
    </aside>
    <div class="min-w-0 flex-1">
      <nav class="flex items-center gap-1 overflow-x-auto p-2 text-white md:hidden" style="background: var(--marine)">
        <b class="px-2">MediCare</b>
        <template v-for="m in menus[role]" :key="m[1]">
          <a v-if="m[2].endsWith('/export')" :href="m[2]" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm">{{ m[1] }}</a>
          <Link v-else :href="m[2]" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm" :style="actif === m[1] ? 'background:var(--bleu)' : ''">{{ m[1] }}</Link>
        </template>
        <button class="ml-auto whitespace-nowrap px-3 py-2 text-sm" @click="sortir">Quitter</button>
      </nav>
      <header class="flex items-center justify-between gap-3 p-4 md:px-6">
        <div>
          <h1 class="text-xl font-bold text-[var(--marine)] md:text-2xl">{{ title }}</h1>
          <p class="text-sm text-slate-500">{{ subtitle }}</p>
        </div>
        <div class="flex items-center gap-3">
          <span class="relative text-xl">🔔<b v-if="notifs" class="absolute -right-2 -top-2 rounded-full bg-red-500 px-1.5 text-xs text-white">{{ notifs }}</b></span>
          <span class="flex items-center gap-2 text-sm font-semibold">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[var(--bleu)] text-white">{{ initiales }}</span>
            <span class="hidden sm:inline">{{ user.name }}</span>
          </span>
        </div>
      </header>
      <main class="px-4 pb-10 md:px-6"><slot /></main>
    </div>
  </div>
</template>
