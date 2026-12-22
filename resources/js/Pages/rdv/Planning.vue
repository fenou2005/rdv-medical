<script setup>
import Shell from '@/Components/Shell.vue'
import { router, Link } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
const props = defineProps({ rdvs: Array })
const mois = ref(new Date().toLocaleDateString('en-CA').slice(0, 7))
const cases = computed(() => {
  const [a, m] = mois.value.split('-').map(Number)
  const vides = (new Date(a, m - 1, 1).getDay() + 6) % 7
  const jours = Array.from({ length: new Date(a, m, 0).getDate() }, (_, i) => {
    const date = `${mois.value}-${String(i + 1).padStart(2, '0')}`
    return { n: i + 1, total: props.rdvs.filter((r) => r.date.startsWith(date)).length }
  })
  return [...Array(vides).fill(null), ...jours]
})
const noter = (r) => router.patch(`/planning/${r.id}`, { notes: r.notes, ordonnance: r.ordonnance }, { preserveScroll: true })
</script>

<template>
  <Shell role="medecin" title="Mon planning" subtitle="Vos rendez-vous acceptés">
  <div class="mx-auto w-full max-w-5xl space-y-4 p-4">
            <input v-model="mois" type="month" required class="rounded border bg-background p-2" />
    <div class="grid grid-cols-7 gap-1 text-center text-sm">
      <b v-for="(j, i) in ['L', 'M', 'M', 'J', 'V', 'S', 'D']" :key="i">{{ j }}</b>
      <div v-for="(c, i) in cases" :key="i" class="min-h-12 rounded border p-1" :class="{ 'bg-[var(--bleu)] text-white': c?.total }">
        {{ c?.n }}<div v-if="c?.total">{{ c.total }} rdv</div>
      </div>
    </div>
    <p v-if="!rdvs.length">Aucun rendez-vous accepté.</p>
    <form v-for="r in rdvs" :key="r.id" class="grid gap-2 border-b py-3" @submit.prevent="noter(r)">
      <b>{{ r.date.slice(0, 10) }} à {{ r.heure }} : {{ r.user.name }}</b>
      <span>{{ r.service.nom }}. Tél. : {{ r.user.telephone ?? 'non renseigné' }}</span>
      <span>Allergies : {{ r.user.allergies ?? 'non renseignées' }}. Antécédents : {{ r.user.antecedents ?? 'non renseignés' }}</span>
      <Link :href="`/rdv/${r.id}/echanges`" class="underline">Messages et documents</Link>
      <textarea v-model="r.notes" placeholder="Note de consultation" class="rounded border bg-background p-2"></textarea>
      <textarea v-model="r.ordonnance" placeholder="Ordonnance" class="rounded border bg-background p-2"></textarea>
      <p v-if="r.note">Avis du patient : {{ r.note }}/5 {{ r.avis }}</p>
      <button class="rounded bg-[var(--bleu)] p-2 text-white">Enregistrer</button>
    </form>
  </div>
  </Shell>
</template>
