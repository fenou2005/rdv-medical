<script setup>
import Shell from '@/Components/Shell.vue'
import { useForm, router, Link } from '@inertiajs/vue3'
import { computed, reactive, ref } from 'vue'
const props = defineProps({ medecins: Array, occupes: Array, services: Array, heures: Array, mesRdv: Array, isAdmin: Boolean })
const form = useForm({ service_id: '', medecin_id: '', motif: '', date: '', heure: '' })
const travaille = (h) => {
  const m = props.medecins.find((x) => x.id === form.medecin_id)
  if (!m || !form.date || m.conges.some((c) => c.date.slice(0, 10) === form.date)) return false
  const jour = new Date(form.date + 'T12:00').getDay() || 7
  return m.jours.split(',').includes(String(jour)) && h >= m.debut && h <= m.fin
}
const payer = (id) => confirm('Simuler le paiement ?') && router.patch(`/rdv/${id}/payer`)
const noter = (r) => router.patch(`/rdv/${r.id}/avis`, { note: r.note, avis: r.avis }, { preserveScroll: true })
const passe = (r) => r.date.slice(0, 10) <= new Date().toLocaleDateString('en-CA')
const specialite = ref('')
const trouves = computed(() => props.medecins.filter((m) => m.specialite.toLowerCase().includes(specialite.value.toLowerCase())))
const toutVu = () => router.patch('/notifications', {}, { preserveScroll: true })
const attendre = (h) => router.post('/attentes', { medecin_id: form.medecin_id, date: form.date, heure: h }, {
  preserveScroll: true, onSuccess: () => alert('Ajouté à la liste d’attente.'),
})
const lang = ref('fr')
const textes = { fr: { titre: 'Prendre un rendez-vous médical', reserver: 'Réserver', mes: 'Mes rendez-vous' }, ar: { titre: 'حجز موعد طبي', reserver: 'احجز', mes: 'مواعيدي' } }
const t = computed(() => textes[lang.value])
const libres = computed(() => props.heures.filter((h) => travaille(h) && !props.occupes.some((o) =>
  o.medecin_id === form.medecin_id && o.date.slice(0, 10) === form.date && o.heure === h)))
const report = reactive({ id: null, date: '', heure: '', erreur: '' })
const deplacer = () => router.patch(`/rdv/${report.id}/deplacer`, { date: report.date, heure: report.heure }, {
  onSuccess: () => { report.id = null; report.erreur = '' },
  onError: (e) => { report.erreur = Object.values(e)[0] },
})
const reserver = () => form.post('/rdv', { onSuccess: () => form.reset() })
const annuler = (id) => confirm('Annuler ce rendez-vous ?') && router.patch(`/rdv/${id}/annuler`)
</script>

<template>
  <Shell role="patient" title="Prendre un rendez-vous" subtitle="Choisissez votre médecin et votre créneau">
  <div :dir="lang === 'ar' ? 'rtl' : 'ltr'" class="mx-auto w-full max-w-5xl space-y-6 p-4">
        <button class="underline" @click="lang = lang === 'fr' ? 'ar' : 'fr'">{{ lang === 'fr' ? 'العربية' : 'Français' }}</button>
        <Link v-if="isAdmin" href="/admin" class="underline">Espace admin</Link>
    <div v-if="mesRdv.some((r) => !r.vu)" class="rounded border border-[var(--bleu)] p-3">
      <p v-for="r in mesRdv.filter((x) => !x.vu)" :key="r.id">Votre rendez-vous du {{ r.date.slice(0, 10) }} est {{ r.statut }}.</p>
      <button class="underline" @click="toutVu">J’ai vu</button>
    </div>
    <input v-model="specialite" placeholder="Rechercher une spécialité" class="w-full rounded border bg-background p-2" @input="form.medecin_id = ''" />
    <form class="grid gap-3" @submit.prevent="reserver">
      <select v-model="form.service_id" required class="rounded border bg-background p-2">
        <option value="" disabled>Choisir une consultation</option>
        <option v-for="s in services" :key="s.id" :value="s.id">{{ s.nom }} ({{ s.duree }} min, {{ s.prix }} DH)</option>
      </select>
      <select v-model="form.medecin_id" required class="rounded border bg-background p-2">
        <option value="" disabled>Choisir un médecin</option>
        <option v-for="m in trouves" :key="m.id" :value="m.id">{{ m.nom }}, {{ m.specialite }}</option>
      </select>
      <input v-model="form.motif" maxlength="255" placeholder="Motif (facultatif)" class="rounded border bg-background p-2" />
      <input v-model="form.date" type="date" required class="rounded border bg-background p-2" />
      <select v-model="form.heure" required class="rounded border bg-background p-2">
        <option value="" disabled>Choisir une heure</option>
        <option v-for="h in libres" :key="h">{{ h }}</option>
      </select>
      <p v-for="(erreur, champ) in form.errors" :key="champ" class="text-red-600">{{ erreur }}</p>
      <button :disabled="form.processing" class="rounded bg-[var(--bleu)] p-2 text-white">{{ t.reserver }}</button>
      <p v-for="h in heures.filter((x) => travaille(x) && !libres.includes(x))" :key="h">{{ h }} est pris. <button type="button" class="underline" @click="attendre(h)">Liste d’attente</button></p>
    </form>
    <h2 class="text-xl font-semibold">{{ t.mes }}</h2>
    <p v-if="!mesRdv.length">Aucun rendez-vous pour le moment.</p>
    <div v-for="r in mesRdv" :key="r.id" class="flex flex-wrap justify-between gap-2 border-b py-2">
      <span>{{ r.service.nom }} ({{ r.medecin?.nom }}), le {{ r.date.slice(0, 10) }} à {{ r.heure }} : {{ r.statut }}<em v-if="r.notes" class="block">Note du médecin : {{ r.notes }}</em></span>
      <button v-if="['en attente', 'acceptée'].includes(r.statut)" class="text-red-600" @click="annuler(r.id)">Annuler</button>
      <button v-if="['en attente', 'acceptée'].includes(r.statut)" @click="report.id = r.id">Déplacer</button>
      <button v-if="r.statut === 'acceptée' && !r.paye" @click="payer(r.id)">Payer</button>
      <span v-if="r.paye">Payé (simulation)</span>
      <Link v-if="r.paye" :href="`/rdv/${r.id}/recu`" class="underline">Reçu</Link>
      <Link :href="`/rdv/${r.id}/echanges`" class="underline">Messages</Link>
      <Link v-if="r.ordonnance" :href="`/rdv/${r.id}/ordonnance`" class="underline">Ordonnance</Link>
      <form v-if="r.statut === 'acceptée' && passe(r)" class="flex w-full gap-2" @submit.prevent="noter(r)">
        <select v-model="r.note" required class="rounded border bg-background"><option v-for="n in 5" :key="n" :value="n">{{ n }}/5</option></select>
        <input v-model="r.avis" placeholder="Votre avis" class="flex-1 rounded border bg-background p-1" />
        <button class="underline">Envoyer</button>
      </form>
    </div>
    <form v-if="report.id" class="grid gap-2" @submit.prevent="deplacer">
      <h2 class="font-semibold">Nouvelle date</h2>
      <input v-model="report.date" type="date" required class="rounded border bg-background p-2" />
      <select v-model="report.heure" required class="rounded border bg-background p-2">
        <option v-for="h in heures" :key="h">{{ h }}</option>
      </select>
      <p class="text-red-600">{{ report.erreur }}</p>
      <button class="rounded bg-[var(--bleu)] p-2 text-white">Confirmer</button>
    </form>
  </div>
  </Shell>
</template>
