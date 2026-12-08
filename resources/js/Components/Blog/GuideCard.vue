<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Briefcase, Building2, Compass, GraduationCap } from '@lucide/vue';
import Tag from '@/Components/Ui/Tag.vue';
import { guideImage } from './guideImages';
const props = defineProps({
	post: { type: Object, required: true },
	row: { type: Boolean, default: false },
	excerpt: { type: Boolean, default: true },
	headingTag: { type: String, default: 'h3' },
});
const fr = computed(() => props.post.locale === 'fr');
const image = computed(() => guideImage(props.post));
const icon = computed(() => ({ students: GraduationCap, professionals: Briefcase, companies: Building2 }[props.post.audience] || Compass));
const date = computed(() => props.post.published_at ? new Date(props.post.published_at).toLocaleDateString(fr.value ? 'fr-FR' : 'en-GB', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'UTC' }) : '');
</script>
<template>
	<Link :href="post.path" class="sheet pinned group focus-ring flex min-w-0 border border-rule p-3 transition-[translate,border-color] duration-200 ease-out-expo hover:-translate-y-0.5 hover:border-brand motion-reduce:transition-none" :class="row ? 'flex-row gap-7 max-[768px]:flex-col max-[768px]:gap-0' : 'flex-col'" :lang="post.locale">
		<div v-if="image" class="relative overflow-hidden rounded-sheet bg-ice" :class="row ? 'min-h-[180px] flex-[0_0_40%] max-[768px]:aspect-[12/7] max-[768px]:min-h-0' : 'aspect-[12/7]'">
			<img :src="image.src" alt="" :width="image.width" :height="image.height" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-500 ease-out-expo group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100" />
			<Tag v-if="post.category" tone="marker" class="absolute top-4 left-4">{{ post.category }}<template v-if="post.draft"> · {{ fr ? 'Brouillon' : 'Draft' }}</template></Tag>
		</div>
		<div class="flex flex-1 flex-col px-2 pb-2" :class="row ? 'py-3 max-[768px]:pt-6' : 'pt-6'">
			<template v-if="!image">
				<span class="icon-tile mb-5"><component :is="icon" class="size-[22px]" aria-hidden="true" /></span>
				<p v-if="post.category" class="guide-category mb-2">{{ post.category }}<template v-if="post.draft"> · {{ fr ? 'Brouillon' : 'Draft' }}</template></p>
			</template>
			<component :is="headingTag" class="text-[20px] leading-[1.35] font-semibold text-ink-deep"><span class="marker-draw">{{ post.title }}</span></component>
			<p v-if="excerpt && post.excerpt" class="mt-3 line-clamp-2 text-[15.5px] leading-[1.65] text-ink-deep/70">{{ post.excerpt }}</p>
			<p class="mt-auto flex items-center gap-2 pt-5 text-[14px] font-semibold text-brand">{{ fr ? 'Lire le guide' : 'Read the guide' }}<span class="font-normal text-ink-deep/55 tabular-nums">· <time v-if="date" :datetime="post.published_at">{{ date }} · </time>{{ post.read_time }} {{ fr ? 'min de lecture' : 'min read' }}</span><ArrowRight class="card-arrow size-4" aria-hidden="true" /></p>
		</div>
	</Link>
</template>
