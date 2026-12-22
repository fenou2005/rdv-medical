<script setup>
defineProps({ rdv: Object })
const imprimer = () => window.print()
</script>

<template>
  <main class="mx-auto w-full max-w-xl space-y-4 p-6">
    <h1 class="text-2xl font-bold">Ordonnance</h1>
    <p>{{ rdv.medecin.nom }}, {{ rdv.medecin.specialite }}</p>
    <p>Patient : {{ rdv.user.name }}, le {{ rdv.date.slice(0, 10) }}</p>
    <p class="whitespace-pre-line">{{ rdv.ordonnance }}</p>
    <button class="rounded bg-teal-700 p-2 text-white print:hidden" @click="imprimer">Imprimer ou enregistrer en PDF</button>
  </main>
</template>
