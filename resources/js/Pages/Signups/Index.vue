<script setup>
import { computed, h } from 'vue';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Card from '@/Components/Ui/Card.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'signups' }, () => page),
});

defineProps({
	rows: { type: Array, required: true },
});

const { text } = useText();
const columns = computed(() => [
	{ key: 'last_7', label: text('7 days', '7 jours') },
	{ key: 'last_30', label: text('30 days', '30 jours') },
	{ key: 'total', label: text('All time', 'Total') },
	{ key: 'candidates', label: text('Candidates', 'Candidats') },
	{ key: 'with_alerts', label: text('With an alert', 'Avec une alerte') },
]);
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1080px] mx-auto">
		<PageHeader :title="text('Sign-up sources', 'Sources d’inscription')" :description="text('New accounts by the ref tag in the link they first opened, like ?ref=reddit-tunisia. With an alert counts candidates who turned on a saved-search email.', 'Les nouveaux comptes selon l’étiquette ref du lien qu’ils ont ouvert en premier, comme ?ref=reddit-tunisia. « Avec une alerte » compte les candidats qui ont activé l’e-mail d’une recherche enregistrée.')" />

		<Card padding="none" class="overflow-x-auto">
			<table class="w-full min-w-[640px] text-left">
				<thead class="bg-ice">
					<tr class="[&_th]:whitespace-nowrap [&_th]:px-[22px] [&_th]:py-3 [&_th]:text-[13px] [&_th]:font-semibold [&_th]:text-ink-deep/60">
						<th scope="col">Ref</th>
						<th v-for="column in columns" :key="column.key" scope="col" class="text-right">{{ column.label }}</th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="(row, index) in rows" :key="row.ref ?? 'none'" class="hover:bg-ice" :class="{ 'border-b border-rule': index !== rows.length - 1 }">
						<th scope="row" class="px-[22px] py-4 text-[15px]" :class="row.ref ? 'font-semibold' : 'font-normal text-ink-deep/60'">{{ row.ref ?? text('No ref tag', 'Sans étiquette ref') }}</th>
						<td v-for="column in columns" :key="column.key" class="px-[22px] py-4 text-right text-[14px] tabular-nums">{{ row[column.key] }}</td>
					</tr>
					<tr v-if="!rows.length">
						<td :colspan="columns.length + 1" class="px-[22px] py-8 text-[14px] text-ink-deep/60">{{ text('No sign-ups yet.', 'Aucune inscription pour le moment.') }}</td>
					</tr>
				</tbody>
			</table>
		</Card>
	</div>
</template>
