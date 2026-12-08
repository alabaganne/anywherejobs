<script setup>
import { computed, h } from 'vue';
import { Link } from '@inertiajs/vue3';
import { FileUser } from '@lucide/vue';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { useText } from '@/composables/useText';

defineOptions({ layout: (_h, page) => h(AppShell, { active: 'kits' }, () => page) });
defineProps({ kits: { type: Array, default: () => [] } });
const { text } = useText();
const status = computed(() => ({ queued: text('Being written', 'En cours de rédaction'), ready: text('Ready', 'Prêt'), failed: text('Failed', 'Échec') }));
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('CV & letters', 'CV et lettres')" :description="text('The CVs and cover letters written for the roles you picked. Open one to edit it, download it or use it to apply.', 'Les CV et lettres de motivation rédigés pour les offres que vous avez choisies. Ouvrez-en un pour le modifier, le télécharger ou l’utiliser pour postuler.')">
			<template #actions><Button :href="route('app.opportunities.index')" variant="secondary">{{ text('Browse roles', 'Parcourir les offres') }}</Button></template>
		</PageHeader>
		<Card v-if="!kits.length" class="text-center">
			<FileUser class="w-9 h-9 text-ink-deep/45 mx-auto" aria-hidden="true" />
			<p class="text-[20px] leading-[1.3] font-bold mt-3">{{ text('Nothing here yet', 'Rien ici pour le moment') }}</p>
			<p class="text-[14px] text-ink-deep/70 mt-1 max-w-md mx-auto">{{ text('Open any listing and press “Write my CV” or “Write my cover letter”. Add your resume on your profile page first for the best result.', 'Ouvrez une offre et appuyez sur « Rédiger mon CV » ou « Rédiger ma lettre de motivation ». Pour un meilleur résultat, ajoutez d’abord votre CV sur votre page de profil.') }}</p>
		</Card>
		<Card v-else tag="ul" padding="none" class="divide-y divide-rule overflow-hidden">
			<li v-for="kit in kits" :key="kit.id">
				<Link :href="route('kits.show', kit.id)" class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-6 py-4 max-[680px]:px-4 hover:bg-ice transition-colors">
					<div class="min-w-0 grow basis-[220px]">
						<b class="block font-semibold truncate">{{ kit.role?.title || text('Role removed', 'Offre supprimée') }}</b>
						<span class="text-[14px] text-ink-deep/60">{{ [kit.role?.company, kit.language, kit.updated_label].filter(Boolean).join(' · ') }}</span>
					</div>
					<span class="flex shrink-0 flex-wrap items-center gap-1.5">
						<Tag v-if="kit.has_cv">CV</Tag>
						<Tag v-if="kit.has_letter">{{ text('Letter', 'Lettre') }}</Tag>
						<Tag v-if="kit.status !== 'ready'" :tone="kit.status === 'failed' ? 'danger' : 'warning'">{{ status[kit.status] }}</Tag>
					</span>
				</Link>
			</li>
		</Card>
	</div>
</template>
