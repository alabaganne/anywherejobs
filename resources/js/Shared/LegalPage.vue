<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { ChevronDown } from '@lucide/vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';

const props = defineProps({
	title: String,
	lead: String,
	updated: String,
	tocLabel: String,
	sections: Array,
});
// [[text]] marks a detail the owner must fill in before launch.
const body = 'text-[16px] leading-[1.8] text-pretty text-ink-deep/70';
const fill = 'rounded-[4px] border border-dashed border-amber-600 bg-amber-100 px-1.5 py-px font-medium text-amber-900 box-decoration-clone';
const parts = (line) => line.split(/\[\[(.+?)\]\]/).map((text, index) => ({ text, fill: index % 2 === 1 }));

// Marks the section being read in the list on the left.
const current = ref('');
let watcher = null;
onMounted(() => {
	if (!('IntersectionObserver' in window)) return;
	watcher = new IntersectionObserver((entries) => {
		for (const entry of entries) if (entry.isIntersecting) current.value = entry.target.id;
	}, { rootMargin: '-110px 0px -65% 0px' });
	props.sections.forEach((section) => { const el = document.getElementById(section.id); if (el) watcher.observe(el); });
});
onBeforeUnmount(() => watcher?.disconnect());
const tocLink = (id) => ['focus-ring block rounded-sheet px-3 py-2 text-[14px] leading-[1.5] transition-colors duration-150 hover:bg-white hover:text-brand', current.value === id ? 'bg-white text-ink-deep' : 'text-ink-deep/70'];
</script>

<template>
	<div class="landing">
		<PageHeader variant="board" title-id="legal-title" :description="lead">
			<template #title>{{ title }}</template>
			<template #actions><p class="text-[14.5px] text-mist-2 tabular-nums">{{ updated }}</p></template>
		</PageHeader>

		<div class="public-container grid grid-cols-[260px_minmax(0,1fr)] gap-16 py-section max-[1024px]:gap-10 max-[900px]:grid-cols-1 max-[900px]:gap-8">
			<nav :aria-label="tocLabel" class="sticky top-[104px] self-start rounded-sheet bg-ice p-5 max-[900px]:hidden">
				<p class="px-3 text-[14px] font-medium text-ink-deep" aria-hidden="true">{{ tocLabel }}</p>
				<ol class="mt-3 grid gap-0.5">
					<li v-for="section in sections" :key="section.id"><a :href="`#${section.id}`" :class="tocLink(section.id)" :aria-current="current === section.id ? 'location' : undefined">{{ section.title }}</a></li>
				</ol>
			</nav>
			<details class="group hidden rounded-sheet bg-ice max-[900px]:block">
				<summary class="focus-ring flex min-h-[52px] cursor-pointer list-none items-center justify-between gap-4 rounded-sheet px-5 text-[15px] font-medium text-ink-deep [&::-webkit-details-marker]:hidden">{{ tocLabel }}<ChevronDown class="size-[18px] shrink-0 text-brand transition-transform duration-200 ease-out-expo group-open:rotate-180 motion-reduce:transition-none" aria-hidden="true" /></summary>
				<ol class="grid gap-0.5 px-2 pb-3">
					<li v-for="section in sections" :key="section.id"><a :href="`#${section.id}`" class="focus-ring flex min-h-11 items-center rounded-sheet px-3 py-2 text-[15px] leading-[1.5] text-ink-deep/70 hover:bg-white hover:text-brand">{{ section.title }}</a></li>
				</ol>
			</details>
			<div class="max-w-[640px]">
				<section v-for="(section, sectionIndex) in sections" :id="section.id" :key="section.id" class="scroll-mt-[104px]" :class="{ 'mt-12 border-t border-rule pt-12 max-[768px]:mt-10 max-[768px]:pt-10': sectionIndex > 0 }" :aria-labelledby="`${section.id}-title`">
					<h2 :id="`${section.id}-title`" class="text-[length:clamp(24px,2.4vw,30px)] leading-[1.3] text-balance text-ink-deep">{{ section.title }}</h2>
					<template v-for="(block, index) in section.body" :key="index">
						<ul v-if="Array.isArray(block)" class="mt-4 grid list-disc gap-2.5 pl-5 marker:text-brand">
							<li v-for="item in block" :key="item" class="pl-1" :class="body"><template v-for="(part, i) in parts(item)" :key="i"><mark v-if="part.fill" :class="fill">{{ part.text }}</mark><template v-else>{{ part.text }}</template></template></li>
						</ul>
						<p v-else class="mt-4" :class="body"><template v-for="(part, i) in parts(block)" :key="i"><mark v-if="part.fill" :class="fill">{{ part.text }}</mark><template v-else>{{ part.text }}</template></template></p>
					</template>
				</section>
				<slot />
			</div>
		</div>
	</div>
</template>
