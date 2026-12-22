<script setup>
import Shell from '@/Components/Shell.vue'
import { useForm, router, Link } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
const props = defineProps({ services: Array, demandes: Array, candidats: Array, patients: Array, medecins: Array, parJour: Array, stats: Object })
const recherche = ref('')
const filtre = ref('')
const filtrees = computed(() => props.demandes.filter((r) =>
  r.user.name.toLowerCase().includes(recherche.value.toLowerCase()) && (!filtre.value || r.statut === filtre.value)))
const med = useForm({ nom: '', specialite: '' })
const ajouterMed = () => med.post('/admin/medecins', { onSuccess: () => med.reset() })
const horaires = (m) => router.put(`/admin/medecins/${m.id}`, { jours: m.jours, debut: m.debut, fin: m.fin, email: m.email }, {
  preserveScroll: true, onError: (e) => alert(Object.values(e)[0]),
})
const conge = (m) => router.post(`/admin/medecins/${m.id}/conges`, { date: m.nouveauConge }, {
  preserveScroll: true, onError: (e) => alert(Object.values(e)[0]),
})
const supprimerMed = (id) => confirm('Supprimer ce médecin et ses rendez-vous ?') && router.delete(`/admin/medecins/${id}`)
const form = useForm({ nom: '', duree: 30, prix: 150 })
const edition = ref(null)
const fin = () => { edition.value = null; form.reset() }
const enregistrer = () => edition.value
  ? form.put(`/admin/services/${edition.value}`, { onSuccess: fin })
  : form.post('/admin/services', { onSuccess: fin })
const modifier = (s) => { edition.value = s.id; form.nom = s.nom; form.duree = s.duree; form.prix = s.prix }
const supprimer = (id) => confirm('Supprimer ce service et ses rendez-vous ?') && router.delete(`/admin/services/${id}`)
const decider = (id, statut) => router.patch(`/admin/rdv/${id}`, { statut })
</script>

<template>
  <Shell role="admin" title="Espace administrateur" subtitle="Gérez efficacement votre plateforme">
  <div class="mx-auto w-full max-w-5xl space-y-6 p-4">
            <h2 class="text-xl font-semibold">Médecins à valider</h2>
    <p v-if="!candidats.length">Aucune demande.</p>
    <div v-for="c in candidats" :key="c.id" class="space-y-1 rounded border p-3">
      <b>{{ c.nom }}, {{ c.specialite }}</b>
      <p>{{ c.email }}</p>
      <a v-for="d in c.documents" :key="d.id" :href="`/documents/${d.id}`" class="block underline">{{ d.nom }}</a>
      <div class="flex gap-4">
        <button class="text-[var(--bleu)]" @click="router.patch(`/admin/validation/${c.id}`, { statut: 'valide' })">Valider</button>
        <button class="text-red-600" @click="router.patch(`/admin/validation/${c.id}`, { statut: 'refusé' })">Refuser</button>
      </div>
    </div>
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
      <div class="rounded-2xl bg-[var(--tint-bleu)] p-4"><b class="text-3xl text-[var(--bleu)]">{{ stats['en attente'] ?? 0 }}</b><br />En attente</div>
      <div class="rounded-2xl bg-[var(--tint-vert)] p-4"><b class="text-3xl text-[var(--vert-fonce)]">{{ stats['acceptée'] ?? 0 }}</b><br />Acceptés</div>
      <div class="rounded-2xl bg-[var(--tint-violet)] p-4"><b class="text-3xl text-purple-700">{{ medecins.length }}</b><br />Médecins actifs</div>
      <div class="rounded-2xl bg-[var(--tint-orange)] p-4"><b class="text-3xl text-[var(--orange-fonce)]">{{ patients.length }}</b><br />Patients</div>
    </div>
    <h2 class="text-xl font-semibold">Prochains jours réservés</h2>
    <div v-for="j in parJour" :key="j.date" class="flex items-center gap-2">
      <span class="w-28">{{ j.date.slice(0, 10) }}</span>
      <div class="h-4 rounded bg-[var(--bleu)]" :style="{ width: Math.min(j.total * 24, 200) + 'px' }"></div>{{ j.total }}
    </div>
    <a href="/admin/export" class="underline">Exporter en CSV</a>
    <h2 id="medecins" class="text-xl font-semibold">Médecins</h2>
    <form class="grid gap-2" @submit.prevent="ajouterMed">
      <input v-model="med.nom" required placeholder="Nom" class="rounded border bg-background p-2" />
      <input v-model="med.specialite" required placeholder="Spécialité" class="rounded border bg-background p-2" />
      <button class="rounded bg-[var(--bleu)] p-2 text-white">Ajouter le médecin</button>
    </form>
    <div v-for="m in medecins" :key="m.id" class="flex flex-wrap justify-between border-b py-2">
      <span>{{ m.nom }}, {{ m.specialite }}</span><button class="text-red-600" @click="supprimerMed(m.id)">Supprimer</button>
      <form class="grid w-full gap-2" @submit.prevent="horaires(m)">
        <label>Jours (1 = lundi) <input v-model="m.jours" class="w-full rounded border bg-background p-2" /></label>
        <label>Début <input v-model="m.debut" type="time" class="rounded border bg-background p-2" /></label>
        <label>Fin <input v-model="m.fin" type="time" class="rounded border bg-background p-2" /></label>
        <input v-model="m.email" type="email" placeholder="E-mail du compte médecin" class="rounded border bg-background p-2" />
        <button class="underline">Enregistrer les horaires</button>
      </form>
      <form class="flex w-full flex-wrap gap-2" @submit.prevent="conge(m)">
        <input v-model="m.nouveauConge" type="date" required class="rounded border bg-background p-2" />
        <button class="underline">Ajouter un congé</button>
        <span v-for="c in m.conges" :key="c.id">{{ c.date.slice(0, 10) }}</span>
      </form>
    </div>
    <h2 id="services" class="text-xl font-semibold">Services</h2>
    <form class="grid gap-2" @submit.prevent="enregistrer">
      <label>Nom <input v-model="form.nom" required class="w-full rounded border bg-background p-2" /></label>
      <label>Durée (min) <input v-model="form.duree" type="number" min="5" required class="w-full rounded border bg-background p-2" /></label>
      <label>Prix (DH) <input v-model="form.prix" type="number" min="0" required class="w-full rounded border bg-background p-2" /></label>
      <button class="rounded bg-[var(--bleu)] p-2 text-white">{{ edition ? 'Enregistrer' : 'Ajouter le service' }}</button>
    </form>
    <div v-for="s in services" :key="s.id" class="flex gap-3 border-b py-2">
      <span class="flex-1">{{ s.nom }} ({{ s.duree }} min, {{ s.prix }} DH)</span>
      <button @click="modifier(s)">Modifier</button>
      <button class="text-red-600" @click="supprimer(s.id)">Supprimer</button>
    </div>
    <h2 id="demandes" class="text-xl font-semibold">Demandes</h2>
    <input v-model="recherche" placeholder="Rechercher un patient" class="w-full rounded border bg-background p-2" />
    <select v-model="filtre" class="w-full rounded border bg-background p-2">
      <option value="">Tous les statuts</option>
      <option v-for="s in ['en attente', 'acceptée', 'refusée', 'annulée']" :key="s">{{ s }}</option>
    </select>
    <div v-for="r in filtrees" :key="r.id" class="flex flex-wrap gap-3 border-b py-2">
      <span class="flex-1">{{ r.user.name }} : {{ r.service.nom }} ({{ r.medecin?.nom }}, {{ r.motif }}), {{ r.date.slice(0, 10) }} à {{ r.heure }} ({{ r.statut }})</span>
      <template v-if="r.statut === 'en attente'">
        <button class="text-[var(--bleu)]" @click="decider(r.id, 'acceptée')">Accepter</button>
        <button class="text-red-600" @click="decider(r.id, 'refusée')">Refuser</button>
      </template>
    </div>
    <h2 id="comptes" class="text-xl font-semibold">Comptes</h2>
    <div v-for="p in patients" :key="p.id" class="flex justify-between gap-2 border-b py-2">
      <span>{{ p.name }} ({{ p.email }})</span>
      <button class="underline" @click="router.patch(`/admin/patients/${p.id}`)">{{ p.bloque ? 'Débloquer' : 'Bloquer' }}</button>
    </div>
  </div>
  </Shell>
</template>
