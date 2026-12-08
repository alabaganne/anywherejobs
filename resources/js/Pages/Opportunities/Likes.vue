<script setup>
import { ArrowRight, Bookmark } from '@lucide/vue';
import { computed, h } from 'vue';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import RoleCard from '@/Components/Opportunity/RoleCard.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import { useText } from '@/composables/useText';

const { fr, text } = useText();

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'saved' }, () => page),
});

const props = defineProps({
	likes: { type: Object, default: () => ({ data: [], meta: {} }) },
});

const total = computed(() => props.likes.meta?.total || 0);

const icons = {
	arrow: ArrowRight,
	bookmark: Bookmark,
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('Saved roles', 'Offres sauvegardées')" :description="text(`${total} ${total === 1 ? 'role' : 'roles'} saved for later. Apply before they close.`, `${total} ${total > 1 ? 'offres sauvegardées' : 'offre sauvegardée'} pour plus tard. Postulez avant leur clôture.`)">
			<template #actions>
				<Button variant="secondary" :href="route('app.opportunities.index')">
				{{ text('Find more roles', 'Trouver d’autres offres') }} <component :is="icons.arrow" class="action-icon" aria-hidden="true" />
				</Button>
			</template>
		</PageHeader>

		<section v-if="likes.data?.length" class="@container" :aria-label="text('Saved roles', 'Offres sauvegardées')">
			<div class="grid grid-cols-1 @3xl:grid-cols-2 gap-5">
				<RoleCard v-for="opportunity in likes.data" :key="opportunity.id" :opportunity="{ ...opportunity, liked: true }" />
			</div>
			<Pagination :meta="likes.meta" />
		</section>

		<!-- empty state -->
		<div v-else class="flex flex-col items-center text-center py-[70px] px-5">
			<div class="w-12 h-12 rounded-sheet bg-ice text-brand grid place-items-center mb-5 [&_svg]:w-6 [&_svg]:h-6"><component :is="icons.bookmark" aria-hidden="true" /></div>
			<h3 class="mb-2 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('No saved roles yet', 'Aucune offre sauvegardée pour le moment') }}</h3>
			<p class="text-ink-deep/70 text-[15px] max-w-[340px] mb-[22px]">{{ text('Tap the bookmark on any internship or job to save it here and apply when you’re ready.', 'Touchez le signet sur un stage ou un emploi pour le sauvegarder ici et postuler quand vous serez prêt.') }}</p>
			<Button :href="route('app.opportunities.index')">{{ text('Browse roles', 'Parcourir les offres') }}</Button>
		</div>
	</div>
</template>
