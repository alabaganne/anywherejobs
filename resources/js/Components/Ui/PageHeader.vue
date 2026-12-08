<script setup>
import { onMounted, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import PinnedNotes from '@/Components/Landing/PinnedNotes.vue';

// The one page title. "page" sits in the workspace; "board" is the cobalt band that opens public inner pages.
const props = defineProps({
	title: { type: String, default: '' },
	description: { type: String, default: '' },
	// Browser tab title when it should differ from the heading (workspace only; public pages set their own).
	documentTitle: { type: String, default: '' },
	variant: { type: String, default: 'page' },
	titleId: { type: String, default: null },
	// Board only: leaves room for a card the page pulls up over the bottom edge (.hero-overlap).
	overlap: { type: Boolean, default: false },
});

// Added after mount so it comes after the app-wide PageHead and its title wins.
const mounted = ref(false);
onMounted(() => { mounted.value = true; });
</script>

<template>
	<section v-if="variant === 'board'" :aria-labelledby="titleId" class="hero-dark">
		<div class="public-container relative z-[1] flex items-start justify-between gap-12" :class="overlap ? 'pt-14 pb-[136px] max-[768px]:pt-10 max-[768px]:pb-[112px]' : 'pt-14 pb-16 max-[768px]:pt-10 max-[768px]:pb-12'">
			<div class="min-w-0 max-w-[760px]">
				<h1 :id="titleId" class="hero-title hero-enter text-white"><slot name="title">{{ title }}</slot></h1>
				<p v-if="description" class="hero-lead hero-enter text-white/75" style="--i: 1">{{ description }}</p>
				<div v-if="$slots.actions" class="hero-buttons hero-enter" style="--i: 2"><slot name="actions" /></div>
				<slot name="below" />
			</div>
			<PinnedNotes />
		</div>
	</section>
	<header v-else class="mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
		<Head v-if="mounted && title" :title="`${documentTitle || title} | ${appName}`" />
		<div class="min-w-0">
			<slot name="before" />
			<h1 :id="titleId" class="display text-[length:clamp(28px,2.8vw,40px)] leading-[1.08] text-ink-deep text-balance"><slot name="title">{{ title }}</slot></h1>
			<p v-if="description || $slots.description" class="mt-3 max-w-[680px] text-[16px] leading-[1.6] text-ink-deep/70 text-pretty">
				<slot name="description">{{ description }}</slot>
			</p>
		</div>
		<div v-if="$slots.actions" class="flex flex-wrap items-center gap-2.5">
			<slot name="actions" />
		</div>
	</header>
</template>
