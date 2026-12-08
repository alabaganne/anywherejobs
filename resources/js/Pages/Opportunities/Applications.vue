<script setup>
import { ChevronRight } from '@lucide/vue';
import { h } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useText } from '@/composables/useText';
import AppShell from '@/Layouts/AppShell.vue';
import Card from '@/Components/Ui/Card.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import StatusPill from '@/Components/Ui/StatusPill.vue';
import Pagination from '@/Components/Ui/Pagination.vue';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'opportunities' }, () => page),
});

defineProps({
	applications: { type: Object, required: true },
	opportunity: { type: Object, required: true },
});

const { text } = useText();

const icons = {
	chevron: ChevronRight,
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<div class="flex items-center gap-2 text-[13.5px] text-ink-deep/70 font-medium mb-[22px] [&_svg]:w-3.5 [&_svg]:h-3.5 [&_svg]:text-ink-deep/45">
			<Link class="hover:text-blue-700" :href="route('app.opportunities.index')">{{ text('Roles', 'Offres') }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<Link class="hover:text-blue-700" :href="route('app.opportunities.show', opportunity.id)">{{ opportunity.title }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<span class="text-ink-deep font-medium">{{ text('Applicants', 'Candidats') }}</span>
		</div>

		<PageHeader :title="text('Applicants', 'Candidats')" :description="`${text('Everyone who applied to', 'Toutes les personnes qui ont postulé à')} ${opportunity.title}.`" />

		<Card padding="none" class="overflow-hidden">
			<div class="grid grid-cols-[1fr_150px_130px_40px] gap-4 px-[22px] py-3 border-b border-rule bg-ice max-[760px]:hidden [&_span]:text-[13px] [&_span]:text-ink-deep/60 [&_span]:font-semibold [&_span:last-child]:text-right">
				<span>{{ text('Applicant', 'Candidat') }}</span><span>{{ text('Applied', 'Postulée le') }}</span><span>{{ text('Status', 'Statut') }}</span><span></span>
			</div>
			<Link
				v-for="(application, index) in applications.data"
				:key="application.id"
				class="grid grid-cols-[1fr_150px_130px_40px] gap-4 items-center px-[22px] py-4 cursor-pointer transition-colors hover:bg-ice max-[760px]:grid-cols-[minmax(0,1fr)_auto]"
				:class="{ 'border-b border-rule': index !== applications.data.length - 1 }"
				:href="route('applications.show', application.id)"
			>
				<div class="flex items-center gap-3.5 min-w-0">
					<CompanyLogo class="w-[46px] h-[46px] rounded-sheet text-[15px]" :name="application.candidate?.name" />
					<div>
						<b class="text-[15px] font-semibold block">{{ application.candidate?.name }}</b>
						<span class="text-[13px] text-ink-deep/60">{{ application.candidate?.email }}</span>
					</div>
				</div>
				<div class="text-[13px] text-ink-deep/60 max-[760px]:hidden">{{ application.created_at }}</div>
				<div><StatusPill :status="application.status" /></div>
				<div class="w-[34px] h-[34px] rounded-sheet border border-rule grid place-items-center text-ink-deep/45 justify-self-end max-[760px]:hidden [&_svg]:w-4 [&_svg]:h-4"><component :is="icons.chevron" aria-hidden="true" /></div>
			</Link>

			<div v-if="!applications.data.length" class="px-[22px] py-8 text-[14px] text-ink-deep/70">{{ text('No applications yet.', 'Aucune candidature pour le moment.') }}</div>
		</Card>

		<Pagination :meta="applications.meta" />
	</div>
</template>
