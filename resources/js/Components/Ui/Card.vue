<script setup>
import { Link } from '@inertiajs/vue3';

// The one white surface. href makes it a linked card that lifts on hover.
defineProps({
	href: { type: String, default: null },
	tag: { type: String, default: 'div' },
	padding: { type: String, default: 'md' },
});
</script>

<template>
	<Link v-if="href" :href="href" class="lift-card block" :class="{ 'p-7 max-[680px]:p-5': padding === 'md', 'p-5': padding === 'sm' }"><slot /></Link>
	<component :is="tag" v-else class="rounded-sheet bg-white" :class="{ 'p-7 max-[680px]:p-5': padding === 'md', 'p-5': padding === 'sm' }"><slot /></component>
</template>
