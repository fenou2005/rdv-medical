<script setup>
defineProps({ size: { type: Number, default: 48 } })
</script>

<template>
  <img src="/images/logo.png" alt="MediCare" :width="size" :height="size" style="object-fit: contain" />
</template>
