<script setup>
import { router } from '@inertiajs/vue3'
defineProps({ statut: String })
</script>

<template>
  <main class="mx-auto max-w-xl space-y-4 p-6">
    <h1 class="text-2xl font-bold">{{ statut === 'refusé' ? 'Demande refusée' : 'Compte en attente de validation' }}</h1>
    <p v-if="statut === 'refusé'">L’administrateur n’a pas validé vos documents.</p>
    <p v-else>L’administrateur doit vérifier vos documents. Revenez plus tard.</p>
    <button class="underline" @click="router.post('/logout')">Se déconnecter</button>
  </main>
</template>
