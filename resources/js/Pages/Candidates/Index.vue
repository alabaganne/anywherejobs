<script setup>
import { computed, h } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import PublicReview from '@/Components/Candidate/PublicReview.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'candidates' }, () => page),
});

const props = defineProps({
	candidates: { type: Object, required: true },
	filter: { type: String, default: null },
	pending_count: { type: Number, default: 0 },
});

const { text } = useText();
const filters = computed(() => [
	{ key: null, label: text('All', 'Tous') },
	{ key: 'pending', label: text('Waiting for review', 'En attente de validation') + (props.pending_count ? ` (${props.pending_count})` : '') },
	{ key: 'approved', label: text('Public', 'Public') },
]);

const initialsFor = (name) =>
	(name || '')
		.split(/\s+/)
		.map((word) => word[0])
		.filter(Boolean)
		.slice(0, 2)
		.join('')
		.toUpperCase();

const meta = computed(() => props.candidates.meta ?? props.candidates);
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('Candidates', 'Candidats')" :description="text(`Every candidate profile on ${appName}. Approve the ones that asked to be shown on the public site.`, `Tous les profils de candidats sur ${appName}. Approuvez ceux qui ont demandé à apparaître sur le site public.`)">
			<template #actions>
				<Button :href="route('candidates.create')">{{ text('Add candidate', 'Ajouter un candidat') }}</Button>
			</template>
		</PageHeader>

		<nav class="flex flex-wrap gap-2 mb-5" :aria-label="text('Filter candidates', 'Filtrer les candidats')">
			<Link
				v-for="item in filters"
				:key="item.key || 'all'"
				class="chip"
				:class="{ 'is-active': filter === item.key }"
				:href="route('candidates.index', item.key ? { public: item.key } : {})"
				:aria-current="filter === item.key ? 'page' : undefined"
				preserve-scroll
			>{{ item.label }}</Link>
		</nav>

		<div class="grid grid-cols-3 gap-[18px] max-[1180px]:grid-cols-2 max-[760px]:grid-cols-1">
			<Card
				v-for="candidate in candidates.data"
				:key="candidate.id"
				tag="article"
				padding="none"
				class="flex flex-col"
			>
				<div class="px-6 py-8 flex flex-col items-center text-center">
					<div class="w-[72px] h-[72px] rounded-sheet bg-brand grid place-items-center text-white font-semibold text-[26px]">{{ initialsFor(candidate.name) }}</div>
					<h3 class="mt-4 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ candidate.name }}</h3>
					<span class="text-[13px] text-ink-deep/60 mt-1">{{ candidate.headline || candidate.field?.name || text('Candidate', 'Candidat') }}</span>
				</div>
				<div v-if="candidate.public_status" class="px-6 pb-4">
					<PublicReview :candidate="candidate" compact />
				</div>
				<div class="flex gap-2.5 px-6 pb-6 mt-auto">
					<Button class="flex-1" :href="route('candidates.show', candidate.id)">{{ text('Profile', 'Profil') }}</Button>
				</div>
			</Card>
		</div>

		<div v-if="!candidates.data.length" class="text-center py-[60px] text-ink-deep/60">{{ filter === 'pending' ? text('No profiles are waiting for review.', 'Aucun profil n’attend de validation.') : filter === 'approved' ? text('No public profiles yet.', 'Aucun profil public pour le moment.') : text('No candidates found.', 'Aucun candidat trouvé.') }}</div>

		<Pagination :meta="meta" />
	</div>
</template>
