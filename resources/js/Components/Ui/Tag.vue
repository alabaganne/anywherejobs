<script setup>
// The one tag, badge or status.
defineProps({
	tone: { type: String, default: 'neutral' },
	dot: { type: Boolean, default: false },
});
const tones = {
	neutral: 'bg-ice text-ink-deep/80',
	info: 'bg-blue-100 text-blue-800',
	brand: 'bg-brand text-white',
	success: 'bg-green-50 text-green-800',
	warning: 'bg-amber-50 text-amber-800',
	danger: 'bg-red-50 text-red-700',
	marker: 'bg-marker text-ink-deep',
	dark: 'bg-ink-deep text-white',
	light: 'bg-white text-ink-deep',
};
</script>

<template>
	<span class="inline-flex items-center gap-1.5 rounded-sheet px-2 py-[3px] text-[12.5px] leading-5 font-semibold whitespace-nowrap [&_svg]:size-3.5 [&_svg]:shrink-0" :class="tones[tone] || tones.neutral">
		<span v-if="dot" class="size-1.5 rounded-full bg-current opacity-70" aria-hidden="true"></span>
		<slot />
	</span>
</template>
