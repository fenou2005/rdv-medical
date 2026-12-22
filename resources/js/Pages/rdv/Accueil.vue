<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import Shell from '@/Components/Shell.vue'
import Logo from '@/Components/Logo.vue'

const props = defineProps({ stats: Object, prochain: Object, services: Array })
const prenom = usePage().props.auth.user.name.split(' ')[0]
const icones = ['🩺', '👶', '❤️']
const jour = (d) => new Date(d.slice(0, 10) + 'T12:00').toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' })
const cartes = [
  ['📅', 'bg-[var(--tint-bleu)]', 'Rendez-vous', props.stats.rdv],
  ['💳', 'bg-[var(--tint-vert)]', 'Paiement effectué', props.stats.payes],
  ['📄', 'bg-[var(--tint-violet)]', 'Demande en cours', props.stats.demandes],
  ['🔔', 'bg-[var(--tint-orange)]', 'Notifications', props.stats.notifs],
]
</script>

<template>
  <Shell role="patient" title="Espace Client" subtitle="Bienvenue sur votre espace" :notifs="stats.notifs">
    <div class="mx-auto grid max-w-5xl gap-4">
      <div class="flex items-center justify-between rounded-2xl p-6 text-white" style="background: linear-gradient(120deg, var(--marine), var(--bleu))">
        <div><h2 class="text-2xl font-bold">Bonjour {{ prenom }} 👋</h2><p class="text-sm opacity-90">Prenez soin de votre santé !</p></div>
        <div class="rounded-full bg-white/90 p-2"><Logo :size="56" /></div>
      </div>
      <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div v-for="c in cartes" :key="c[2]" class="rounded-2xl p-4" :class="c[1]">
          <span class="text-2xl">{{ c[0] }}</span><b class="ml-2 text-2xl text-[var(--marine)]">{{ c[3] }}</b>
          <p class="text-xs text-slate-600">{{ c[2] }}</p>
        </div>
      </div>
      <div class="carte">
        <div class="mb-3 flex justify-between"><b>📅 Prochains rendez-vous</b><Link href="/rdv/gestion" class="text-sm text-[var(--bleu)]">Voir tout ›</Link></div>
        <p v-if="!prochain" class="text-sm text-slate-500">Aucun rendez-vous à venir.</p>
        <div v-else class="flex items-center gap-3">
          <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[var(--tint-bleu)] text-2xl">🩺</span>
          <div class="flex-1">
            <b>{{ prochain.medecin?.nom }}</b>
            <p class="text-sm text-slate-500">{{ prochain.service.nom }}</p>
            <p class="text-sm text-[var(--bleu)]">📅 {{ jour(prochain.date) }} à {{ prochain.heure.replace(':', 'h') }}</p>
          </div>
          <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="prochain.statut === 'acceptée' ? 'bg-[var(--tint-vert)] text-[var(--vert-fonce)]' : 'bg-[var(--tint-orange)] text-[var(--orange-fonce)]'">{{ prochain.statut === 'acceptée' ? 'Confirmé' : 'En attente' }}</span>
        </div>
      </div>
      <div class="carte">
        <div class="mb-3 flex justify-between"><b>🩺 Nos services populaires</b><Link href="/rdv/gestion" class="text-sm text-[var(--bleu)]">Voir tout ›</Link></div>
        <div class="grid grid-cols-3 gap-3 text-center text-xs">
          <Link v-for="(s, i) in services" :key="s.id" href="/rdv/gestion" class="rounded-xl bg-[var(--tint-info)] p-3"><span class="text-2xl">{{ icones[i] }}</span><br />{{ s.nom }}</Link>
        </div>
      </div>
      <div class="flex items-center justify-between rounded-2xl p-5 text-white" style="background: linear-gradient(120deg, var(--marine-clair), var(--cyan))">
        <div><b class="text-lg">Votre santé, notre priorité !</b><p class="text-sm opacity-90">Avec MediCare, prenez rendez-vous en quelques clics.</p></div>
        <Link href="/rdv/gestion" class="rounded-full bg-[var(--vert)] px-4 py-2 text-sm font-semibold text-white">Prendre rendez-vous →</Link>
      </div>
    </div>
  </Shell>
</template>
