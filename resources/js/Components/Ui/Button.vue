<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

// The one button. href makes it an Inertia link, external a plain <a>, tag any other element (like a label for a file input).
const props = defineProps({
	variant: { type: String, default: 'primary' },
	size: { type: String, default: 'md' },
	href: { type: String, default: null },
	external: { type: Boolean, default: false },
	tag: { type: String, default: null },
	type: { type: String, default: 'button' },
	square: { type: Boolean, default: false },
	block: { type: Boolean, default: false },
});

const classes = computed(() => ['cta', `cta-${props.variant}`, { 'cta-sm': props.size === 'sm', 'cta-square': props.square, 'w-full': props.block }]);
</script>

<template>
	<component :is="tag" v-if="tag" :class="classes"><slot /></component>
	<a v-else-if="href && external" :href="href" :class="classes"><slot /></a>
	<Link v-else-if="href" :href="href" :class="classes"><slot /></Link>
	<button v-else :type="type" :class="classes"><slot /></button>
</template>
