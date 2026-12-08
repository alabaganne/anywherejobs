<script setup>
import { computed, h, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { EyeOff, Mail, Plus, Upload } from '@lucide/vue';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Field from '@/Components/Ui/Field.vue';
import Tag from '@/Components/Ui/Tag.vue';
import LeadCard from '@/Components/Leads/LeadCard.vue';
import { useText } from '@/composables/useText';

defineOptions({ layout: (_h, page) => h(AppShell, { active: 'leads' }, () => page) });
const props = defineProps({
	filters: Object, day: String, leads: Object, skips: Object, hidden: Array,
	counts: Object, reasons: Object, statuses: Array, canSuggest: Boolean, gmail: Object,
});

const { text, dateLocale } = useText();
const statusLabels = computed(() => ({
	to_apply: text('To apply', 'À postuler'),
	opened: text('Opened', 'Ouverte'),
	applied: text('Applied', 'Candidature envoyée'),
	interviewing: text('Interviewing', 'En entretien'),
	offer: text('Offer', 'Proposition'),
	rejected: text('Rejected', 'Refusée'),
	skipped: text('Skipped', 'Passée'),
}));
const reasonLabels = computed(() => ({
	repost: text('Repost', 'Republication'),
	ineligible: text('Not open to Tunisia', 'Fermée à la Tunisie'),
	seniority: text('Level', 'Niveau'),
	years: text('Too many years', 'Trop d’années'),
	duplicate: text('Same job', 'Même offre'),
	applied: text('Already applied', 'Déjà postulé'),
	cooldown: text('Applied there lately', 'Candidature récente là-bas'),
	low_score: text('Low score', 'Score faible'),
	cap: text('Over the daily limit', 'Limite quotidienne dépassée'),
}));
const total = computed(() => Object.values(props.counts || {}).reduce((sum, n) => sum + Number(n), 0));
const skipped = computed(() => Object.values(props.reasons || {}).reduce((sum, n) => sum + Number(n), 0));
const dayLabel = computed(() => props.day ? new Date(`${props.day}T12:00:00`).toLocaleDateString(dateLocale.value, { weekday: 'long', day: 'numeric', month: 'long' }) : null);
const tabs = computed(() => [
	{ key: 'today', label: text('Today', 'Aujourd’hui'), count: props.filters.tab === 'today' ? props.leads?.data.length : null },
	{ key: 'all', label: text('All leads', 'Toutes les pistes'), count: total.value },
	{ key: 'skipped', label: text('Left out', 'Écartées'), count: skipped.value },
]);

const search = ref(props.filters.q || '');
const visit = (changes) => router.get(route('leads.index'), { ...props.filters, page: undefined, ...changes }, { preserveScroll: true, preserveState: true });
const select = (key, value) => visit({ [key]: value || undefined });

const adding = ref(false);
const form = useForm({ company: '', title: '', url: '', status: 'applied', applied_at: new Date().toISOString().slice(0, 10), notes: '' });
const add = () => form.post(route('leads.store'), { preserveScroll: true, onSuccess: () => { form.reset(); adding.value = false; } });

const gmailRead = computed(() => props.gmail?.synced_at ? text('Last read ', 'Dernière lecture : ') + `${new Date(props.gmail.synced_at).toLocaleString(dateLocale.value, { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })}.` : text('Not read yet.', 'Pas encore lu.'));
const readGmail = () => router.post(route('leads.gmail.sync'), {}, { preserveScroll: true });
const disconnectGmail = () => { if (confirm(text('Disconnect Gmail? Leads already added stay.', 'Déconnecter Gmail ? Les pistes déjà ajoutées restent.'))) router.delete(route('leads.gmail.disconnect'), { preserveScroll: true }); };

const upload = useForm({ file: null });
const importFile = (event) => {
	upload.file = event.target.files[0];
	if (upload.file) upload.post(route('leads.import'), { preserveScroll: true, forceFormData: true, onFinish: () => { event.target.value = ''; } });
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('Job leads', 'Pistes d’emploi')" :description="text('New software roles you can take from Tunisia, picked every morning at 07:00. A job never shows twice, and roles at companies you applied to stay hidden for 60 days.', 'De nouvelles offres de développement logiciel que vous pouvez occuper depuis la Tunisie, choisies chaque matin à 07:00. Une offre n’apparaît jamais deux fois, et les offres des entreprises où vous avez postulé restent masquées pendant 60 jours.')">
			<template #actions>
				<Button tag="label" variant="secondary" :class="{ 'opacity-60': upload.processing }">
					<Upload aria-hidden="true" />{{ upload.processing ? text('Importing…', 'Import en cours…') : text('Import', 'Importer') }}
					<input type="file" accept=".json,.csv,.txt" class="sr-only" :disabled="upload.processing" @change="importFile">
				</Button>
				<Button :aria-expanded="adding" @click="adding = !adding"><Plus aria-hidden="true" />{{ text('Add a job', 'Ajouter une offre') }}</Button>
			</template>
		</PageHeader>
		<p v-if="upload.errors.file" class="-mt-4 mb-5 text-[13.5px] text-red-700" role="alert">{{ upload.errors.file }}</p>
		<p class="-mt-4 text-[13px] text-ink-deep/60">{{ text('Import takes jobs.json from your old tracker, a Tsenta or LinkedIn export (Job Applications.csv), or any CSV or JSON with company and role columns.', 'L’import accepte le fichier jobs.json de votre ancien suivi, un export Tsenta ou LinkedIn (Job Applications.csv), ou tout fichier CSV ou JSON avec des colonnes entreprise et poste.') }}</p>
		<div class="mt-2 mb-6 flex items-start gap-2 text-[13px]">
			<Mail class="size-4 mt-0.5 shrink-0 text-ink-deep/45" aria-hidden="true" />
			<div class="flex flex-wrap gap-x-3 gap-y-1">
			<template v-if="gmail.connected">
				<span class="text-ink-deep/70">{{ text(`Gmail connected, read only (${gmail.email}).`, `Gmail connecté, en lecture seule (${gmail.email}).`) }} {{ gmailRead }}</span>
				<Button variant="quiet" size="sm" @click="readGmail">{{ text('Read now', 'Lire maintenant') }}</Button>
				<Button variant="quiet" size="sm" @click="disconnectGmail">{{ text('Disconnect', 'Déconnecter') }}</Button>
			</template>
			<template v-else-if="gmail.ready">
				<span class="text-ink-deep/60">{{ text(`Connect Gmail to add applications from confirmation emails. ${appName} only reads them.`, `Connectez Gmail pour ajouter des candidatures à partir des e-mails de confirmation. ${appName} ne fait que les lire.`) }}</span>
				<Button :href="route('leads.gmail.connect')" external variant="quiet" size="sm">{{ text('Connect Gmail', 'Connecter Gmail') }}</Button>
			</template>
			<span v-else class="text-ink-deep/60">{{ text('Gmail can add applications from confirmation emails once GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET are set.', 'Gmail pourra ajouter des candidatures à partir des e-mails de confirmation une fois GOOGLE_CLIENT_ID et GOOGLE_CLIENT_SECRET définis.') }}</span>
			</div>
		</div>

		<Card v-if="adding" tag="form" padding="sm" class="mb-6 grid gap-3 sm:grid-cols-2" @submit.prevent="add">
			<Field v-model="form.company" :label="text('Company', 'Entreprise')" required maxlength="191" />
			<Field v-model="form.title" :label="text('Role', 'Poste')" required maxlength="255" />
			<Field v-model="form.url" :label="text('Link to the posting', 'Lien vers l’offre')" type="url" placeholder="https://" class="sm:col-span-2" />
			<Field v-model="form.status" :label="text('Status', 'Statut')" as="select"><option v-for="status in statuses" :key="status" :value="status">{{ statusLabels[status] }}</option></Field>
			<Field v-model="form.applied_at" :label="text('Applied on', 'Postulé le')" type="date" />
			<Field v-model="form.notes" :label="text('Notes', 'Notes')" as="textarea" rows="2" class="sm:col-span-2" />
			<p v-if="Object.keys(form.errors).length" class="sm:col-span-2 text-[13px] text-red-700">{{ Object.values(form.errors)[0] }}</p>
			<div class="sm:col-span-2 flex gap-2"><Button type="submit" :disabled="form.processing">{{ text('Save', 'Enregistrer') }}</Button><Button variant="secondary" @click="adding = false">{{ text('Cancel', 'Annuler') }}</Button></div>
		</Card>

		<nav class="flex flex-wrap gap-2 mb-4" :aria-label="text('Job lead lists', 'Listes de pistes d’emploi')">
			<button v-for="tab in tabs" :key="tab.key" type="button" class="rounded-sheet px-3.5 py-2 text-[14px] font-medium transition-colors"
				:class="filters.tab === tab.key ? 'bg-ink-deep text-white' : 'bg-white text-ink-deep/70 hover:bg-ice'"
				:aria-current="filters.tab === tab.key ? 'page' : undefined" @click="visit({ tab: tab.key, status: undefined, reason: undefined })">
				{{ tab.label }}<span v-if="tab.count !== null && tab.count !== undefined" class="ml-1.5 opacity-70">{{ tab.count }}</span>
			</button>
		</nav>

		<form class="flex flex-wrap gap-2.5 mb-5" role="search" @submit.prevent="visit({ q: search || undefined })">
			<input v-model="search" type="search" class="fld !w-auto grow min-w-[200px] !py-2.5" :placeholder="text('Search company, role or notes', 'Rechercher une entreprise, un poste ou des notes')" :aria-label="text('Search job leads', 'Rechercher des pistes d’emploi')">
			<template v-if="filters.tab !== 'skipped'">
				<select class="fld !w-auto !py-2.5" :value="filters.eligibility || ''" :aria-label="text('Eligibility', 'Admissibilité')" @change="select('eligibility', $event.target.value)">
					<option value="">{{ text('Any eligibility', 'Toute admissibilité') }}</option><option value="remote">{{ text('Remote from Tunisia', 'À distance depuis la Tunisie') }}</option><option value="visa">{{ text('Visa or relocation', 'Visa ou relocalisation') }}</option><option value="unclear">{{ text('Check eligibility', 'À vérifier') }}</option><option value="excluded">{{ text('Not open to Tunisia', 'Fermée à la Tunisie') }}</option>
				</select>
				<select class="fld !w-auto !py-2.5" :value="filters.stage || ''" :aria-label="text('Company stage', 'Type d’entreprise')" @change="select('stage', $event.target.value)">
					<option value="">{{ text('Startups and established', 'Start-ups et entreprises établies') }}</option><option value="startup">{{ text('Startups', 'Start-ups') }}</option><option value="established">{{ text('Established companies', 'Entreprises établies') }}</option>
				</select>
				<select class="fld !w-auto !py-2.5" :value="filters.status || ''" :aria-label="text('Status', 'Statut')" @change="select('status', $event.target.value)">
					<option value="">{{ text('Any status', 'Tout statut') }}</option><option v-for="status in statuses" :key="status" :value="status">{{ statusLabels[status] }} ({{ counts[status] || 0 }})</option>
				</select>
			</template>
			<select v-else class="fld !w-auto !py-2.5" :value="filters.reason || ''" :aria-label="text('Reason', 'Motif')" @change="select('reason', $event.target.value)">
				<option value="">{{ text('Any reason', 'Tout motif') }}</option><option v-for="(label, key) in reasonLabels" :key="key" :value="key">{{ label }} ({{ reasons[key] || 0 }})</option>
			</select>
			<Button type="submit" variant="secondary">{{ text('Search', 'Rechercher') }}</Button>
		</form>

		<template v-if="filters.tab !== 'skipped'">
			<p v-if="filters.tab === 'today' && dayLabel" class="mb-3 text-[13.5px] text-ink-deep/60">{{ text('Picked on', 'Choisies le') }} {{ dayLabel }}</p>
			<div class="grid gap-4">
				<LeadCard v-for="lead in leads.data" :key="lead.id" :lead="lead" :statuses="statuses" :can-suggest="canSuggest" />
			</div>
			<Card v-if="!leads.data.length" class="text-center text-[15px] text-ink-deep/70">
				{{ filters.tab === 'today' ? text('No leads yet. The daily run picks new roles every morning at 07:00 Tunis time.', 'Aucune piste pour le moment. L’exécution quotidienne choisit de nouvelles offres chaque matin à 07:00, heure de Tunis.') : text('No leads match.', 'Aucune piste ne correspond.') }}
			</Card>
			<Pagination v-if="filters.tab === 'all'" :meta="leads" />

			<section v-if="filters.tab === 'today' && hidden.length" class="mt-8" aria-labelledby="hidden-title">
				<h2 id="hidden-title" class="flex items-center gap-2 text-[20px] leading-[1.3] font-bold text-ink-deep"><EyeOff class="size-4.5 text-ink-deep/45" aria-hidden="true" />{{ text('Hidden today', 'Masquées aujourd’hui') }}</h2>
				<p class="text-[14px] text-ink-deep/60 mt-1 mb-3">{{ text('New roles at companies you already applied to.', 'Nouvelles offres d’entreprises où vous avez déjà postulé.') }}</p>
				<Card tag="ul" padding="none" class="divide-y divide-rule overflow-hidden">
					<li v-for="skip in hidden" :key="skip.id" class="flex flex-wrap items-center gap-x-3 gap-y-1 px-5 py-3 text-[14px]">
						<Tag tone="warning">{{ text('Already applied', 'Déjà postulé') }}</Tag>
						<span class="font-semibold">{{ skip.company_name }}</span>
						<a v-if="skip.url" :href="skip.url" target="_blank" rel="noopener noreferrer" class="text-ink-deep/70 hover:text-brand">{{ skip.title }}</a>
						<span v-else class="text-ink-deep/70">{{ skip.title }}</span>
						<span class="text-[13px] text-ink-deep/60 basis-full">{{ skip.detail }}</span>
					</li>
				</Card>
			</section>
		</template>

		<template v-else>
			<Card tag="ul" padding="none" class="divide-y divide-rule overflow-hidden">
				<li v-for="skip in skips.data" :key="skip.id" class="px-5 py-3.5 text-[14px]">
					<div class="flex flex-wrap items-center gap-x-3 gap-y-1">
						<Tag>{{ reasonLabels[skip.reason] || skip.reason }}</Tag>
						<span class="font-semibold">{{ skip.company_name }}</span>
						<a v-if="skip.url" :href="skip.url" target="_blank" rel="noopener noreferrer" class="text-ink-deep/70 hover:text-brand">{{ skip.title }}</a>
						<span v-else class="text-ink-deep/70">{{ skip.title }}</span>
						<span class="ml-auto text-[13px] text-ink-deep/60">{{ skip.run_date }}</span>
					</div>
					<p v-if="skip.detail" class="mt-1 text-[13px] text-ink-deep/60" dir="auto">{{ skip.detail }}</p>
				</li>
				<li v-if="!skips.data.length" class="px-5 py-8 text-[14px] text-ink-deep/60">{{ text('Nothing was left out yet.', 'Rien n’a encore été écarté.') }}</li>
			</Card>
			<Pagination :meta="skips" />
		</template>
	</div>
</template>
