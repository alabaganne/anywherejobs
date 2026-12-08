<script setup>
import { computed } from 'vue';
import Card from '@/Components/Ui/Card.vue';

const props = defineProps({
	name: { type: String, required: true },
	headline: { type: String, default: null },
	// [{ icon, label }]; empty labels are skipped.
	items: { type: Array, default: () => [] },
	tag: { type: String, default: 'h1' },
	// Sits straight on a dark page header instead of drawing its own card.
	flat: Boolean,
});

const initials = computed(() =>
	(props.name || '')
		.split(/\s+/)
		.map((word) => word[0])
		.filter(Boolean)
		.slice(0, 2)
		.join('')
		.toUpperCase()
);
const shown = computed(() => props.items.filter((item) => item.label));
</script>

<template>
	<component :is="flat ? 'div' : Card" class="relative">
		<!-- The name keeps at least 200px; when the buttons no longer fit beside it they take the next row, left-aligned. -->
		<div class="relative z-[1] flex flex-wrap items-center gap-x-5 gap-y-4">
				<div class="shrink-0 self-start overflow-hidden rounded-sheet" :class="flat && 'border border-white/30'">
				<slot name="avatar">
					<div class="grid size-[78px] place-items-center bg-brand text-[28px] font-semibold text-white max-[560px]:size-14 max-[560px]:text-[20px]" aria-hidden="true">{{ initials }}</div>
				</slot>
			</div>
			<div class="min-w-0 flex-[999_1_200px]">
				<div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
					<component :is="tag" class="break-words" :class="flat ? 'display text-white text-[length:clamp(30px,3.6vw,50px)] leading-[1.06]' : 'text-[30px] leading-[1.15] font-bold text-ink-deep max-[680px]:text-[25px]'" dir="auto">{{ name }}</component>
					<slot name="badge" />
				</div>
				<p v-if="headline" class="mt-2 max-w-[60ch] text-[16px] text-pretty" :class="flat ? 'text-mist' : 'text-ink-deep/70'" dir="auto">{{ headline }}</p>
				<ul v-if="shown.length" class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[14px] tabular-nums" :class="flat ? 'text-mist' : 'text-ink-deep/60'">
					<li v-for="item in shown" :key="item.label" class="inline-flex min-w-0 items-center gap-1.5"><component :is="item.icon" :size="15" class="size-[15px] shrink-0" aria-hidden="true" /><span class="min-w-0 break-words">{{ item.label }}</span></li>
				</ul>
			</div>
			<div v-if="$slots.default" class="flex flex-[1_1_auto] flex-wrap gap-2">
				<slot />
			</div>
		</div>
	</component>
</template>
