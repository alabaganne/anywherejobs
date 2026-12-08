<script setup>
// The one checkbox. v-model takes a boolean, or an array with value.
defineProps({ value: { default: null } });
const model = defineModel({ type: [Array, Boolean], default: false });
</script>

<template>
	<input v-model="model" type="checkbox" :value="value" class="ck" />
</template>
