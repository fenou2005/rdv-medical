<script setup>
import Shell from '@/Components/Shell.vue'
import { useForm, Link } from '@inertiajs/vue3'
const props = defineProps({ profil: Object })
const form = useForm({ telephone: props.profil.telephone ?? '', date_naissance: props.profil.date_naissance?.slice(0, 10) ?? '', allergies: props.profil.allergies ?? '', antecedents: props.profil.antecedents ?? '' })
</script>

<template>
  <Shell role="patient" title="Mon profil" subtitle="Vos informations et votre dossier médical">
  <div class="mx-auto w-full max-w-3xl space-y-4 p-4">
            <form class="grid gap-3" @submit.prevent="form.put('/profil')">
      <label>Téléphone <input v-model="form.telephone" class="w-full rounded border bg-background p-2" /></label>
      <label>Date de naissance <input v-model="form.date_naissance" type="date" class="w-full rounded border bg-background p-2" /></label>
      <label>Allergies <textarea v-model="form.allergies" class="w-full rounded border bg-background p-2"></textarea></label>
      <label>Antécédents <textarea v-model="form.antecedents" class="w-full rounded border bg-background p-2"></textarea></label>
      <p v-for="(e, c) in form.errors" :key="c" class="text-red-600">{{ e }}</p>
      <p v-if="form.recentlySuccessful">Profil enregistré.</p>
      <button class="rounded bg-[var(--bleu)] p-2 text-white">Enregistrer</button>
    </form>
  </div>
  </Shell>
</template>
