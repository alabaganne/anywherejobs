<script setup>
import { ChevronRight } from '@lucide/vue';
import { computed, h } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useText } from '@/composables/useText';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import StatusPill from '@/Components/Ui/StatusPill.vue';
import Pagination from '@/Components/Ui/Pagination.vue';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'applications' }, () => page),
});

const props = defineProps({
	applications: Object, // paginated resource
	counts: { type: Object, default: () => ({}) }, // totals per status across every page
	status: { type: String, default: 'all' },
});

const icons = {
	chevron: ChevronRight,
};

const { text } = useText();
const page = usePage();
const isCandidate = computed(() => page.props.auth?.user?.userable_type === 'candidate');
const description = computed(() => isCandidate.value
	? text(`Track every role you've applied to and see where you stand at a glance.`, 'Suivez chaque offre à laquelle vous avez postulé et voyez où vous en êtes d’un coup d’œil.')
	: text('Review every application to your open roles at a glance.', 'Consultez d’un coup d’œil toutes les candidatures à vos offres ouvertes.'));

const buckets = [
	{ key: 'all', label: ['All', 'Toutes'], dot: 'bg-blue-500' },
	{ key: 'review', label: ['In review', 'En cours d’examen'], dot: 'bg-amber-600' },
	{ key: 'interview', label: ['Interview', 'Entretien'], dot: 'bg-emerald-600' },
	{ key: 'offer', label: ['Offer', 'Proposition'], dot: 'bg-violet-600' },
	{ key: 'closed', label: ['Closed', 'Clôturées'], dot: 'bg-ink-deep/45' },
];

const rows = computed(() => props.applications.data);

const setFilter = (key) => {
	if (key === props.status) return;
	router.get(route('applications.index'), key === 'all' ? {} : { status: key }, { preserveScroll: true, preserveState: true });
};

const partyName = (application) => (isCandidate.value ? application.company?.name : application.candidate?.name) || '';
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('Applications', 'Candidatures')" :description="description" />

		<div class="flex gap-2 p-1 -mx-1 -mt-1 mb-4 overflow-x-auto [scrollbar-width:none]" role="group" :aria-label="text('Filter by status', 'Filtrer par statut')">
			<button
				v-for="bucket in buckets"
				:key="bucket.key"
				class="chip inline-flex items-center gap-2 h-10 px-4 rounded-full border text-sm font-medium whitespace-nowrap transition-colors"
				:class="{ 'is-active': status === bucket.key }"
				type="button"
				:aria-pressed="status === bucket.key"
				@click="setFilter(bucket.key)"
			>
				<span v-if="bucket.key !== 'all'" class="size-2 rounded-full" :class="bucket.dot"></span>
				{{ text(bucket.label[0], bucket.label[1]) }}
				<span class="text-xs opacity-70">{{ counts[bucket.key] ?? 0 }}</span>
			</button>
		</div>

		<!-- TABLE -->
		<Card padding="none" class="overflow-hidden">
			<div class="grid grid-cols-[1fr_150px_130px_40px] gap-4 px-[22px] py-3 border-b border-rule bg-ice max-[760px]:hidden [&_span]:text-[13px] [&_span]:text-ink-deep/60 [&_span]:font-semibold [&_span:last-child]:text-right">
				<span>{{ isCandidate ? text('Role', 'Offre') : text('Applicant · Role', 'Candidat · Offre') }}</span><span>{{ text('Applied', 'Postulée le') }}</span><span>{{ text('Status', 'Statut') }}</span><span></span>
			</div>
			<div>
				<Link
					v-for="(application, index) in rows"
					:key="application.id"
					class="grid grid-cols-[1fr_150px_130px_40px] gap-4 items-center px-[22px] py-4 cursor-pointer transition-colors hover:bg-ice focus-visible:-outline-offset-2 max-[760px]:grid-cols-1 max-[760px]:gap-2 max-[760px]:px-4"
					:class="{ 'border-b border-rule': index !== rows.length - 1 }"
					:href="route('applications.show', application.id)"
				>
					<div class="flex items-center gap-3.5 min-w-0">
						<CompanyLogo class="size-[46px] rounded-sheet text-[15px]" :name="partyName(application)" :src="isCandidate ? application.company?.image : null" />
						<div class="min-w-0">
							<b class="text-[15px] font-semibold block">{{ application.opportunity.title }}</b>
							<span class="text-[13px] text-ink-deep/60">{{ partyName(application) }} · {{ application.opportunity.city?.name }}</span>
						</div>
					</div>
					<div class="text-[13px] text-ink-deep/60 max-[760px]:hidden">{{ application.created_at }}</div>
					<div class="max-[760px]:pl-[60px]"><StatusPill :status="application.status" /><span v-if="application.channel === 'external'" class="block text-xs text-ink-deep/60 mt-1">{{ text('Your reported status', 'Votre statut déclaré') }}</span></div>
					<div class="size-[34px] rounded-sheet border border-rule grid place-items-center text-ink-deep/45 justify-self-end max-[760px]:hidden [&_svg]:size-4"><component :is="icons.chevron" aria-hidden="true" /></div>
				</Link>

				<div v-if="!rows.length && status !== 'all'" class="px-[22px] py-8 text-[14px] text-ink-deep/70">
					{{ text('No applications with this status.', 'Aucune candidature avec ce statut.') }}
					<Button variant="quiet" size="sm" @click="setFilter('all')">{{ text('Show all', 'Tout afficher') }}</Button>
				</div>
				<div v-else-if="!rows.length" class="px-[22px] py-8 text-[14px] text-ink-deep/70">
					{{ text('No applications here yet.', 'Aucune candidature pour le moment.') }}
					<Button v-if="isCandidate" variant="quiet" size="sm" :href="route('app.opportunities.index')">{{ text('Browse roles', 'Parcourir les offres') }}</Button>
				</div>
			</div>
		</Card>

		<Pagination :meta="applications.meta" />
	</div>
</template>
