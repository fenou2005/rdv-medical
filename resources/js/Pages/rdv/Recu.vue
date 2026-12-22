<script setup>
defineProps({ rdv: Object })
const imprimer = () => window.print()
</script>

<template>
  <main class="mx-auto w-full max-w-xl space-y-3 p-6">
    <h1 class="text-2xl font-bold">Reçu (paiement simulé)</h1>
    <p>Patient : {{ rdv.user.name }}</p>
    <p>{{ rdv.service.nom }}, le {{ rdv.date.slice(0, 10) }} à {{ rdv.heure }}</p>
    <p>Montant : {{ rdv.service.prix }} DH</p>
    <button class="rounded bg-teal-700 p-2 text-white print:hidden" @click="imprimer">Imprimer</button>
  </main>
</template>
