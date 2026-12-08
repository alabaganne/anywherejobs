<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { ArrowRight, Briefcase, FileText, GraduationCap, MapPin } from '@lucide/vue';
import Card from '@/Components/Ui/Card.vue';
import Tag from '@/Components/Ui/Tag.vue';

const props = defineProps({ candidate: { type: Object, required: true } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const text = (en, french) => fr.value ? french : en;
const SKILLS = 6;
const initials = computed(() => (props.candidate.name || '').split(/\s+/).map((word) => word[0]).filter(Boolean).slice(0, 2).join('').toUpperCase());
const years = computed(() => {
	const count = props.candidate.experience_years;
	if (count === null || count === undefined) return null;
	return fr.value ? `${count} ${count > 1 ? 'ans' : 'an'} d’expérience` : `${count} ${count === 1 ? 'year' : 'years'} of experience`;
});
</script>

<template>
	<Card :href="candidate.url" padding="none" class="group !flex min-w-0 flex-col p-6 max-[480px]:p-5">
		<div class="flex items-start gap-3.5">
			<span class="grid size-12 shrink-0 place-items-center rounded-sheet bg-brand text-[17px] font-semibold text-white" aria-hidden="true">{{ initials }}</span>
			<div class="min-w-0 flex-1">
				<h2 class="text-[18px] leading-[1.35] font-semibold break-words text-ink-deep transition-colors duration-180 group-hover:text-brand">{{ candidate.name }}</h2>
				<p class="mt-1 line-clamp-2 text-[14px] leading-snug text-ink-deep/70">{{ candidate.headline || candidate.field || text('Candidate', 'Candidat') }}</p>
			</div>
			<Tag v-if="candidate.has_resume" tone="success" class="shrink-0"><FileText aria-hidden="true" />{{ text('Resume', 'CV') }}</Tag>
		</div>

		<ul v-if="(candidate.field && candidate.headline) || candidate.location || years" class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-[13.5px] text-ink-deep/60 [&_li]:inline-flex [&_li]:min-w-0 [&_li]:items-center [&_li]:gap-1.5 [&_svg]:shrink-0 [&_svg]:text-ink-deep/45">
			<li v-if="candidate.field && candidate.headline"><GraduationCap :size="15" aria-hidden="true" />{{ candidate.field }}</li>
			<li v-if="candidate.location"><MapPin :size="15" aria-hidden="true" />{{ candidate.location }}</li>
			<li v-if="years" class="tabular-nums"><Briefcase :size="15" aria-hidden="true" />{{ years }}</li>
		</ul>
		<p v-if="candidate.summary" class="mt-4 line-clamp-3 text-[15px] leading-[1.7] text-ink-deep/70" dir="auto">{{ candidate.summary }}</p>
		<ul v-if="candidate.skills.length" class="mt-4 flex flex-wrap gap-1.5" :aria-label="text('Skills', 'Compétences')">
			<li v-for="skill in candidate.skills.slice(0, SKILLS)" :key="skill"><Tag>{{ skill }}</Tag></li>
			<li v-if="candidate.skills_count > SKILLS"><Tag class="tabular-nums">+{{ candidate.skills_count - SKILLS }}</Tag></li>
		</ul>

		<p class="mt-auto flex items-center justify-between gap-3 pt-5 text-[13px] font-semibold text-brand">
			{{ text('View profile', 'Voir le profil') }}<ArrowRight :size="16" class="card-arrow" aria-hidden="true" />
		</p>
	</Card>
</template>
