<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
import { ChevronLeft, ChevronRight } from '@lucide/vue';

const props = defineProps({
	meta: { type: Object, required: true },
});

// Laravel's meta.links: [{url, label, active}] with «/» on the ends.
const links = computed(() =>
	(props.meta?.links || []).map((link, index, all) => ({
		...link,
		label: index === 0 ? (fr.value ? 'Page précédente' : 'Previous page') : index === all.length - 1 ? (fr.value ? 'Page suivante' : 'Next page') : link.label,
		icon: index === 0 ? ChevronLeft : index === all.length - 1 ? ChevronRight : null,
	}))
);
</script>

<template>
	<div v-if="meta && meta.last_page > 1" class="flex flex-wrap justify-center items-center gap-2 mt-[30px] [&_a]:min-w-11 [&_a]:h-11 [&_a]:px-2.5 [&_a]:rounded-sheet [&_a]:border [&_a]:border-rule [&_a]:grid [&_a]:place-items-center [&_a]:font-semibold [&_a]:text-sm [&_a]:text-ink-deep [&_a]:transition-colors [&_a:hover]:border-brand [&_a:hover]:text-brand [&_a]:bg-white [&_span]:min-w-11 [&_span]:h-11 [&_span]:px-2.5 [&_span]:rounded-sheet [&_span]:border [&_span]:border-rule [&_span]:grid [&_span]:place-items-center [&_span]:font-medium [&_span]:text-sm [&_span]:text-ink-deep/45 [&_span]:bg-white">
		<template v-for="(link, index) in links" :key="index">
			<Link
				v-if="link.url"
				:href="link.url"
				:class="{ '!bg-brand !text-white !border-brand': link.active }"
				:aria-label="link.icon ? link.label : `Page ${link.label}`"
				:aria-current="link.active ? 'page' : undefined"
			><component v-if="link.icon" :is="link.icon" :size="18" aria-hidden="true" /><template v-else>{{ link.label }}</template></Link>
			<span v-else :aria-label="link.icon ? link.label : undefined" aria-disabled="true"><component v-if="link.icon" :is="link.icon" :size="18" aria-hidden="true" /><template v-else>{{ link.label }}</template></span>
		</template>
	</div>
</template>
