<script setup>
import Shell from '@/Components/Shell.vue'
import { useForm, Link } from '@inertiajs/vue3'
const props = defineProps({ rdvId: Number, estPatient: Boolean, messages: Array, documents: Array })
const msg = useForm({ texte: '' })
const doc = useForm({ fichier: null })
const envoyer = () => msg.post(`/rdv/${props.rdvId}/messages`, { onSuccess: () => msg.reset() })
</script>

<template>
  <Shell :role="estPatient ? 'patient' : 'medecin'" title="Messages et documents" subtitle="Échangez avec votre interlocuteur">
  <div class="mx-auto w-full max-w-xl space-y-4 p-4">
            <p v-for="m in messages" :key="m.id"><b>{{ m.user.name }} :</b> {{ m.texte }}</p>
    <form class="flex gap-2" @submit.prevent="envoyer">
      <input v-model="msg.texte" required class="flex-1 rounded border bg-background p-2" />
      <button class="rounded bg-[var(--bleu)] p-2 text-white">Envoyer</button>
    </form>
    <h2 class="text-xl font-semibold">Documents du patient</h2>
    <a v-for="d in documents" :key="d.id" :href="`/documents/${d.id}`" class="block underline">{{ d.nom }}</a>
    <form v-if="estPatient" class="grid gap-2" @submit.prevent="doc.post('/documents')">
      <input type="file" accept=".pdf,.jpg,.jpeg,.png" required @change="doc.fichier = $event.target.files[0]" />
      <p class="text-red-600">{{ doc.errors.fichier }}</p>
      <button class="underline">Ajouter le document (1 Mo maximum)</button>
    </form>
  </div>
  </Shell>
</template>
