<script setup>
import { computed, ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { ExternalLink, MapPin, Search, Trash2, UserRound } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import Field from '@/Components/Ui/Field.vue';
import Tag from '@/Components/Ui/Tag.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import { useText } from '@/composables/useText';

const props = defineProps({
	lead: { type: Object, required: true },
	statuses: { type: Array, required: true },
	canSuggest: Boolean,
});

const { text } = useText();
const statusLabels = computed(() => ({
	to_apply: text('To apply', 'À postuler'),
	opened: text('Opened', 'Ouverte'),
	applied: text('Applied', 'Candidature envoyée'),
	interviewing: text('Interviewing', 'En entretien'),
	offer: text('Offer', 'Proposition'),
	rejected: text('Rejected', 'Refusée'),
	skipped: text('Skipped', 'Passée'),
}));
// Third item is the English text the server also sends as a reason, so it is not shown twice.
const eligibility = computed(() => ({
	remote: [text('Remote from Tunisia', 'À distance depuis la Tunisie'), 'success', 'Remote from Tunisia'],
	visa: [text('Visa or relocation', 'Visa ou relocalisation'), 'info', 'Visa or relocation'],
	unclear: [text('Check eligibility', 'À vérifier'), 'warning', 'Check eligibility'],
	excluded: [text('Not open to Tunisia', 'Fermée à la Tunisie'), 'danger', 'Not open to Tunisia'],
}));

const save = (data) => router.put(route('leads.update', props.lead.id), data, { preserveScroll: true, preserveState: true });
const notes = ref(props.lead.notes || '');
// The open link marks the lead opened on the server; the list catches up a moment later.
const refreshSoon = () => setTimeout(() => router.reload({ only: ['leads', 'counts'] }), 1500);
const appliedAt = ref(props.lead.applied_at || '');

const adding = ref(false);
const contact = useForm({ name: '', title: '', profile_url: '', source_url: '', note: '', mutual: '', source: 'manual' });
const addContact = () => contact.post(route('leads.contacts.store', props.lead.id), { preserveScroll: true, onSuccess: () => { contact.reset(); adding.value = false; } });
const toggleContacted = (person) => router.put(route('leads.contacts.update', person.id), { contacted: !person.contacted_at }, { preserveScroll: true, preserveState: true });
const removeContact = (person) => confirm(text(`Remove ${person.name}?`, `Retirer ${person.name} ?`)) && router.delete(route('leads.contacts.destroy', person.id), { preserveScroll: true, preserveState: true });

const suggesting = ref(false);
const suggestion = ref(null);
const suggestMessage = ref('');
const suggest = async () => {
	suggesting.value = true;
	suggestMessage.value = '';
	suggestion.value = null;
	try {
		const { data } = await axios.post(route('leads.contacts.suggest', props.lead.id));
		suggestion.value = data.contact || null;
		suggestMessage.value = data.message || '';
	} catch (error) {
		suggestMessage.value = error.response?.data?.message || text('The search did not work this time. Try again later.', 'La recherche n’a pas fonctionné cette fois. Réessayez plus tard.');
	} finally {
		suggesting.value = false;
	}
};
const keepSuggestion = () => {
	Object.assign(contact, { ...suggestion.value, mutual: '', source: 'ai' });
	addContact();
	suggestion.value = null;
};
</script>

<template>
	<Card tag="article" padding="sm" class="min-w-0">
		<div class="flex flex-wrap items-start gap-4">
			<CompanyLogo class="size-11 rounded-sheet text-base shrink-0" :name="lead.company_name" :src="lead.company?.logo" />
			<div class="min-w-0 flex-1">
				<div class="flex flex-wrap items-center gap-1.5 text-[14px] font-semibold text-ink-deep">
					<Link v-if="lead.company?.url" :href="lead.company.url" class="hover:text-brand">{{ lead.company_name }}</Link>
					<span v-else>{{ lead.company_name }}</span>
					<VerifiedBadge v-if="lead.company?.verified" compact />
					<Tag v-if="lead.company?.stage">{{ lead.company.stage === 'startup' ? text('Startup', 'Start-up') : text('Established', 'Établie') }}</Tag>
				</div>
				<h3 class="mt-0.5 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ lead.title }}</h3>
				<p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-ink-deep/60">
					<span v-if="lead.posted">{{ lead.posted }}</span>
					<span v-if="lead.extra?.location" class="inline-flex items-center gap-1"><MapPin class="size-3.5" aria-hidden="true" />{{ lead.extra.location }}</span>
					<span v-if="lead.extra?.pay">{{ lead.extra.pay }}</span>
					<span v-if="lead.external_ref">{{ text('Tracker', 'Suivi') }} #{{ lead.external_ref }}</span>
				</p>
			</div>
			<Button v-if="lead.url" :href="lead.open_url" external target="_blank" rel="noopener noreferrer" class="shrink-0 max-sm:w-full max-sm:justify-center" @click="refreshSoon">
				{{ text('Open posting', 'Ouvrir l’offre') }} <ExternalLink aria-hidden="true" />
			</Button>
		</div>

		<div class="mt-4 flex flex-wrap items-center gap-2">
			<Tag v-if="lead.eligibility" :tone="eligibility[lead.eligibility][1]">{{ eligibility[lead.eligibility][0] }}</Tag>
			<Tag v-if="lead.score">{{ text('Score', 'Score') }} {{ lead.score }}</Tag>
			<Tag v-for="reason in lead.reasons.filter((reason) => reason !== eligibility[lead.eligibility]?.[2])" :key="reason">{{ reason }}</Tag>
		</div>
		<p v-if="lead.eligibility_quote" class="mt-2 text-[13px] text-ink-deep/60 leading-relaxed" dir="auto">“{{ lead.eligibility_quote }}”</p>

		<div class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,170px)_minmax(0,170px)_1fr]">
			<Field :label="text('Status', 'Statut')" as="select" :model-value="lead.status" @change="save({ status: $event.target.value })">
				<option v-for="status in statuses" :key="status" :value="status">{{ statusLabels[status] }}</option>
			</Field>
			<Field v-model="appliedAt" :label="text('Applied on', 'Postulé le')" type="date" @change="save({ applied_at: appliedAt || null })" />
			<Field v-model="notes" :label="text('Notes', 'Notes')" as="textarea" rows="1" :placeholder="text('Anything to remember', 'Tout ce qu’il faut retenir')" @blur="notes !== (lead.notes || '') && save({ notes })" />
		</div>

		<details v-if="lead.urls?.length" class="mt-3">
			<summary class="text-[13px] font-semibold text-brand cursor-pointer">{{ text('Other links', 'Autres liens') }} ({{ lead.urls.length }})</summary>
			<ul class="mt-2 space-y-1 text-[13px]">
				<li v-for="url in lead.urls" :key="url" class="truncate"><a :href="url" target="_blank" rel="noopener noreferrer" class="text-ink-deep/70 hover:text-brand">{{ url }}</a></li>
			</ul>
		</details>

		<section class="mt-4 rounded-sheet bg-ice p-4" :aria-label="text(`People at ${lead.company_name}`, `Personnes chez ${lead.company_name}`)">
			<div class="flex flex-wrap items-center justify-between gap-2">
				<h4 class="text-[13px] font-semibold text-ink-deep/70">{{ text('People to reach out to', 'Personnes à contacter') }}</h4>
				<div class="flex gap-2">
					<Button v-if="canSuggest" variant="quiet" size="sm" :disabled="suggesting" @click="suggest">
						<Search aria-hidden="true" />{{ suggesting ? text('Searching…', 'Recherche en cours…') : text('Suggest a contact', 'Suggérer un contact') }}
					</Button>
					<Button variant="quiet" size="sm" :aria-expanded="adding" @click="adding = !adding">{{ adding ? text('Cancel', 'Annuler') : text('Add a contact', 'Ajouter un contact') }}</Button>
				</div>
			</div>
			<ul v-if="lead.contacts.length" class="mt-3 space-y-2.5">
				<li v-for="person in lead.contacts" :key="person.id" class="flex flex-wrap items-start gap-3 rounded-sheet bg-white p-3">
					<UserRound class="size-4 mt-0.5 text-ink-deep/45 shrink-0" aria-hidden="true" />
					<div class="min-w-0 flex-1 text-[13.5px]">
						<p class="font-semibold">{{ person.name }}<span v-if="person.title" class="font-normal text-ink-deep/60"> · {{ person.title }}</span></p>
						<p v-if="person.note || person.mutual" class="text-ink-deep/60 text-[13px] mt-0.5">{{ person.note }}<template v-if="person.mutual"> · {{ text('Mutual:', 'Contact commun :') }} {{ person.mutual }}</template></p>
						<p class="mt-1 flex flex-wrap gap-3 text-[13px]">
							<a v-if="person.profile_url" :href="person.profile_url" target="_blank" rel="noopener noreferrer nofollow" class="font-semibold text-brand">{{ text('Profile', 'Profil') }}</a>
							<a v-if="person.source_url" :href="person.source_url" target="_blank" rel="noopener noreferrer nofollow" class="text-ink-deep/70 hover:text-brand">{{ text('Where we found them', 'Où nous l’avons trouvé') }}</a>
							<span v-if="person.source === 'ai'" class="text-ink-deep/60">{{ text('Suggested by AI', 'Suggéré par l’IA') }}</span>
						</p>
					</div>
					<label class="inline-flex items-center gap-2 text-[14px] font-semibold text-ink-deep">
						<Checkbox :model-value="!!person.contacted_at" @change="toggleContacted(person)" />
						{{ person.contacted_at ? text(`Contacted ${person.contacted_at}`, `Contacté ${person.contacted_at}`) : text('Contacted', 'Contacté') }}
					</label>
					<Button variant="quiet" size="sm" square :aria-label="text(`Remove ${person.name}`, `Retirer ${person.name}`)" @click="removeContact(person)"><Trash2 aria-hidden="true" /></Button>
				</li>
			</ul>
			<p v-else-if="!adding && !suggestion" class="mt-2 text-[13px] text-ink-deep/60">{{ text('No one yet. Someone on the team can make your application stand out.', 'Personne pour le moment. Quelqu’un de l’équipe peut faire ressortir votre candidature.') }}</p>

			<div v-if="suggestion" class="mt-3 rounded-sheet bg-white p-3 text-[13.5px]">
				<p class="font-semibold">{{ suggestion.name }}<span v-if="suggestion.title" class="font-normal text-ink-deep/60"> · {{ suggestion.title }}</span></p>
				<p v-if="suggestion.note" class="text-ink-deep/60 mt-0.5">{{ suggestion.note }}</p>
				<p class="mt-1 flex flex-wrap gap-3 text-[13px]">
					<a v-if="suggestion.profile_url" :href="suggestion.profile_url" target="_blank" rel="noopener noreferrer nofollow" class="font-semibold text-brand">{{ text('Profile', 'Profil') }}</a>
					<a v-if="suggestion.source_url" :href="suggestion.source_url" target="_blank" rel="noopener noreferrer nofollow" class="text-ink-deep/70 hover:text-brand">{{ text('Source', 'Source') }}</a>
				</p>
				<p class="mt-2 text-[13px] text-ink-deep/60">{{ text('Check the page before you keep this person.', 'Vérifiez la page avant de garder cette personne.') }}</p>
				<div class="mt-2 flex gap-2">
					<Button size="sm" @click="keepSuggestion">{{ text('Keep contact', 'Garder le contact') }}</Button>
					<Button variant="secondary" size="sm" @click="suggestion = null">{{ text('Dismiss', 'Écarter') }}</Button>
				</div>
			</div>
			<p v-if="suggestMessage" class="mt-2 text-[13px] text-ink-deep/60" role="status">{{ suggestMessage }}</p>

			<form v-if="adding" class="mt-3 grid gap-2.5 sm:grid-cols-2" @submit.prevent="addContact">
				<Field v-model="contact.name" :label="text('Name', 'Nom')" required maxlength="191" />
				<Field v-model="contact.title" :label="text('Job title', 'Poste')" maxlength="191" />
				<Field v-model="contact.profile_url" :label="text('Profile link', 'Lien du profil')" type="url" placeholder="https://" />
				<Field v-model="contact.mutual" :label="text('Mutual connection', 'Contact en commun')" maxlength="191" />
				<Field v-model="contact.note" :label="text('Note', 'Note')" maxlength="2000" class="sm:col-span-2" />
				<p v-if="Object.keys(contact.errors).length" class="sm:col-span-2 text-[13px] text-red-700">{{ Object.values(contact.errors)[0] }}</p>
				<div class="sm:col-span-2"><Button type="submit" :disabled="contact.processing">{{ text('Save contact', 'Enregistrer le contact') }}</Button></div>
			</form>
		</section>
	</Card>
</template>
