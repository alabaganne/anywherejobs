<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Card from '@/Components/Ui/Card.vue';
import Tag from '@/Components/Ui/Tag.vue';

// What the company hires for right now: counts, work modes, fields, places and the skills its roles ask for.
// Shows nothing when there are no open roles; the page says so once, in its roles section.
const props = defineProps({ hiring: { type: Object, required: true } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const text = (en, french) => fr.value ? french : en;
const open = computed(() => props.hiring.open || 0);
const jobs = computed(() => props.hiring.jobs || 0);
const internships = computed(() => props.hiring.internships || 0);
// Jobs and internships get their own tiles only when the company has both.
const stats = computed(() => jobs.value && internships.value ? [
	{ label: text('Open roles', 'Offres'), value: open.value },
	{ label: text('Jobs', 'Emplois'), value: jobs.value },
	{ label: text('Internships', 'Stages'), value: internships.value },
] : []);
const one = computed(() => open.value === 1);
const single = computed(() => internships.value
	? text(one.value ? 'open internship' : 'open internships', one.value ? 'stage ouvert' : 'stages ouverts')
	: jobs.value
		? text(one.value ? 'open job' : 'open jobs', one.value ? 'emploi ouvert' : 'emplois ouverts')
		: text(one.value ? 'open role' : 'open roles', one.value ? 'offre ouverte' : 'offres ouvertes'));
const modes = computed(() => [
	{ key: 'remote', label: text('Remote', 'À distance') },
	{ key: 'hybrid', label: text('Hybrid', 'Hybride') },
	{ key: 'onsite', label: text('On-site', 'Sur site') },
].map((mode) => ({ ...mode, count: props.hiring.work_types?.[mode.key] || 0 })).filter((mode) => mode.count));
const groups = computed(() => [
	{ key: 'modes', title: text('Work modes', 'Modes de travail'), items: modes.value.map((mode) => ({ name: mode.label, count: mode.count })) },
	{ key: 'fields', title: text('Fields', 'Domaines'), items: props.hiring.fields || [] },
	{ key: 'countries', title: text('Countries', 'Pays'), items: props.hiring.countries || [] },
].filter((group) => group.items.length));
const skills = computed(() => props.hiring.skills || []);
const groupTitle = 'text-[13px] font-semibold text-ink-deep/60';
</script>

<template>
	<Card v-if="open" tag="section" aria-labelledby="company-hiring-title">
		<h2 id="company-hiring-title" class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text(`Hiring on ${appName}`, `Recrute sur ${appName}`) }}</h2>
		<dl v-if="stats.length" class="mt-4 grid grid-cols-3 gap-2">
			<div v-for="stat in stats" :key="stat.label" class="flex flex-col-reverse rounded-sheet bg-ice px-2 py-3.5 text-center">
				<dt class="mt-2 text-[13px] leading-tight text-ink-deep/70">{{ stat.label }}</dt>
				<dd class="text-[26px] font-semibold leading-none text-ink-deep tabular-nums">{{ stat.value }}</dd>
			</div>
		</dl>
		<p v-else class="mt-4 flex items-baseline gap-2.5 rounded-sheet bg-ice px-4 py-3.5 text-[15px] text-ink-deep/70">
			<strong class="text-[26px] font-semibold leading-none text-ink-deep tabular-nums">{{ open }}</strong>{{ single }}
		</p>
		<div v-for="group in groups" :key="group.key" class="mt-5">
			<h3 :class="groupTitle">{{ group.title }}</h3>
			<ul class="mt-2 flex flex-wrap gap-2">
				<li v-for="item in group.items" :key="item.name"><Tag>{{ item.name }} <span class="tabular-nums opacity-70">{{ item.count }}</span></Tag></li>
			</ul>
		</div>
		<div v-if="skills.length" class="mt-5">
			<h3 :class="groupTitle">{{ text('Skills they ask for', 'Compétences demandées') }}</h3>
			<ul class="mt-2 flex flex-wrap gap-2">
				<li v-for="(skill, index) in skills" :key="skill.name"><Tag :tone="index < 4 ? 'brand' : 'info'">{{ skill.name }}</Tag></li>
			</ul>
		</div>
	</Card>
</template>
