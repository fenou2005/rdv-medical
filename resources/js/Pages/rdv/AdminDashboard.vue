<script setup>
import { Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import Shell from '@/Components/Shell.vue'

const props = defineProps({ medecinsActifs: Number, rdvMois: Number, utilisateurs: Number, recettes: Number, parMois: Array, medecins: Array, services: Array, recents: Array })
const max = computed(() => Math.max(...props.parMois.map((m) => m.total), 1))
const pts = computed(() => props.parMois.map((m, i) => [30 + i * 108, 190 - (m.total / max.value) * 150]))
const ligne = computed(() => pts.value.map((p) => p.join(',')).join(' '))
const zone = computed(() => `30,190 ${ligne.value} ${pts.value[pts.value.length - 1][0]},190`)
const cartes = computed(() => [
  ['🩺', 'bg-[var(--tint-bleu)]', props.medecinsActifs, 'Médecins actifs'],
  ['📅', 'bg-[var(--tint-vert)]', props.rdvMois, 'Rendez-vous ce mois'],
  ['👥', 'bg-[var(--tint-violet)]', props.utilisateurs, 'Utilisateurs'],
  ['👛', 'bg-[var(--tint-orange)]', props.recettes.toLocaleString('fr-FR') + ' FCFA', 'Recettes ce mois'],
])
const rapides = [['🩺', 'bg-[var(--tint-bleu)]', 'Ajouter un médecin', '#medecins'], ['⚙️', 'bg-[var(--tint-vert)]', 'Ajouter un service', '#services'], ['📅', 'bg-[var(--tint-violet)]', 'Gérer les rendez-vous', '#demandes'], ['👥', 'bg-[var(--tint-orange)]', 'Gérer les utilisateurs', '#comptes']]
const retirer = (id) => confirm('Supprimer ce médecin et ses rendez-vous ?') && router.delete(`/admin/medecins/${id}`)
const badge = (s) => (s === 'acceptée' ? ['Confirmé', 'bg-[var(--tint-vert)] text-[var(--vert-fonce)]'] : s === 'en attente' ? ['En attente', 'bg-[var(--tint-orange)] text-[var(--orange-fonce)]'] : [s, 'bg-slate-100 text-slate-600'])
</script>

<template>
  <Shell role="admin" title="Espace Administrateur" subtitle="Gérez efficacement votre plateforme">
    <div class="mx-auto grid max-w-6xl gap-4">
      <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div v-for="c in cartes" :key="c[3]" class="flex items-center gap-3 rounded-2xl p-4" :class="c[1]">
          <span class="text-3xl">{{ c[0] }}</span>
          <div><b class="text-xl text-[var(--marine)]">{{ c[2] }}</b><p class="text-xs text-slate-600">{{ c[3] }}</p></div>
        </div>
      </div>
      <div class="grid gap-4 lg:grid-cols-3">
        <div class="carte lg:col-span-2">
          <b>📊 Vue d’ensemble</b><span class="float-right text-xs text-slate-500">6 derniers mois</span>
          <svg viewBox="0 0 660 230" class="mt-2 w-full" role="img" aria-label="Rendez-vous par mois">
            <line v-for="y in [40, 90, 140, 190]" :key="y" x1="30" x2="650" :y1="y" :y2="y" stroke="#e2e8f0" />
            <polygon :points="zone" fill="var(--cyan)" opacity=".15" />
            <polyline :points="ligne" fill="none" stroke="var(--bleu)" stroke-width="3" />
            <g v-for="(p, i) in pts" :key="i"><circle :cx="p[0]" :cy="p[1]" r="5" fill="var(--bleu)" /><text :x="p[0]" y="215" text-anchor="middle" font-size="13" fill="#64748b">{{ parMois[i].mois }}</text><text :x="p[0]" :y="p[1] - 10" text-anchor="middle" font-size="12" fill="#1e3a8a">{{ parMois[i].total }}</text></g>
          </svg>
        </div>
        <div class="carte">
          <b>⚡ Gestion rapide</b>
          <div class="mt-3 grid grid-cols-2 gap-3 text-center text-sm">
            <Link v-for="r in rapides" :key="r[2]" :href="'/admin/gestion' + r[3]" class="rounded-xl p-4" :class="r[1]"><span class="text-2xl">{{ r[0] }}</span><br />{{ r[2] }}</Link>
          </div>
        </div>
      </div>
      <div class="grid gap-4 lg:grid-cols-3">
        <div class="carte">
          <div class="mb-2 flex justify-between"><b>🩺 Médecins</b><Link href="/admin/gestion#medecins" class="text-sm text-[var(--bleu)]">Voir tout ›</Link></div>
          <div v-for="m in medecins" :key="m.id" class="flex items-center gap-2 border-t py-2 text-sm">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--tint-bleu)]">🩺</span>
            <span class="flex-1"><b>{{ m.nom }}</b><br /><span class="text-xs text-slate-500">{{ m.specialite }}</span></span>
            <span class="rounded-full bg-[var(--tint-vert)] px-2 py-0.5 text-xs text-[var(--vert-fonce)]">Actif</span>
            <Link href="/admin/gestion#medecins">✏️</Link><button @click="retirer(m.id)">🗑️</button>
          </div>
          <Link href="/admin/gestion#medecins" class="mt-3 block rounded-xl bg-[var(--bleu)] p-2 text-center text-sm font-semibold text-white">+ Ajouter un médecin</Link>
        </div>
        <div class="carte">
          <div class="mb-2 flex justify-between"><b>▦ Services</b><Link href="/admin/gestion#services" class="text-sm text-[var(--bleu)]">Voir tout ›</Link></div>
          <div v-for="s in services" :key="s.id" class="flex items-center gap-2 border-t py-2 text-sm">
            <span class="flex-1"><b>{{ s.nom }}</b><br /><span class="text-xs text-slate-500">({{ s.duree }} min, {{ s.prix }} DH)</span></span>
            <Link href="/admin/gestion#services" class="rounded-lg bg-[var(--tint-info)] px-3 py-1 text-xs text-[var(--bleu)]">Modifier</Link>
          </div>
          <Link href="/admin/gestion#services" class="mt-3 block rounded-xl bg-[var(--bleu)] p-2 text-center text-sm font-semibold text-white">+ Ajouter un service</Link>
        </div>
        <div class="carte">
          <div class="mb-2 flex justify-between"><b>📅 Rendez-vous récents</b><Link href="/admin/gestion#demandes" class="text-sm text-[var(--bleu)]">Voir tout ›</Link></div>
          <table class="w-full text-left text-xs">
            <thead><tr class="text-slate-500"><th>Patient</th><th>Médecin</th><th>Date</th><th>Statut</th></tr></thead>
            <tbody><tr v-for="r in recents" :key="r.id" class="border-t"><td class="py-2">{{ r.user.name }}</td><td>{{ r.medecin?.nom }}</td><td>{{ r.date.slice(8, 10) }}/{{ r.date.slice(5, 7) }}/{{ r.date.slice(0, 4) }}</td><td><span class="rounded-full px-2 py-0.5" :class="badge(r.statut)[1]">{{ badge(r.statut)[0] }}</span></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
  </Shell>
</template>
