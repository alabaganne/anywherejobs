<script setup>
import { ArrowRight, ChevronRight } from '@lucide/vue';
import { computed, h, ref, watch } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { appPath } from '@/utils/url';
import { useText } from '@/composables/useText';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Field from '@/Components/Ui/Field.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';

defineOptions({ layout: (_h, page) => h(AppShell, { active: 'opportunities' }, () => page) });
const props = defineProps({ fields: Array, cities: { type: Array, default: () => [] }, skills: { type: Array, default: () => [] }, opportunity: { type: Object, default: null }, aiReview: { type: Boolean, default: false } });
const { text } = useText();
const MAX_SKILLS = 12;
const editing = computed(() => !!props.opportunity);
const role = computed(() => props.opportunity || {});
// People who are not a company share a role at another company, applied to on the employer's site.
const page = usePage();
const sharing = computed(() => editing.value ? role.value.application_mode === 'external' : page.props.auth?.user?.userable_type !== 'company');
const formData = (role) => ({
	company_name: '', company_website: '', application_url: role.application_url || '',
	title: role.title || '', description: role.description || '', kind: role.kind || 'internship',
	field_id: role.field_id || null, city_id: role.city_id || null, country_code: role.id ? role.country_code || '' : 'TN', location: role.location || '',
	closing_at: role.closing_at ? String(role.closing_at).slice(0, 10) : '', work_type: role.work_type || 'onsite',
	duration_weeks: role.duration_weeks || null, term: role.term || '', program_type: role.program_type || '',
	start_date: role.start_date ? String(role.start_date).slice(0, 10) : '', employment_types: role.employment_types || [],
	seniority: role.seniority || '', language: role.language || '',
	pay_min: role.pay_min == null ? null : Math.round(Number(role.pay_min)), pay_max: role.pay_max == null ? null : Math.round(Number(role.pay_max)), pay_currency: role.pay_currency || '', pay_unit: role.pay_unit || '',
	compensation_status: role.compensation_status || 'unspecified', remote_scope: role.remote_scope || '',
	applicant_scope: role.applicant_scope || 'unknown', relocation: role.relocation || 'unknown', visa_sponsorship: role.visa_sponsorship || 'unknown',
	eligible_countries: role.eligible_countries || [], excluded_countries: role.excluded_countries || [],
	status: role.status || 'open', publication_status: role.publication_status || 'published', attachment_files: [],
	remove_attachments: false, skills: (role.skills || []).map((skill) => skill.id),
});
const form = useForm(formData(role.value));
const eligibleCountries = ref(form.eligible_countries.join(', '));
const excludedCountries = ref(form.excluded_countries.join(', '));
watch(() => role.value.id, () => {
	form.defaults(formData(role.value));
	form.reset();
	eligibleCountries.value = form.eligible_countries.join(', ');
	excludedCountries.value = form.excluded_countries.join(', ');
});
const countries = (value) => [...new Set(value.split(',').map((part) => part.trim().toUpperCase()).filter(Boolean))];
const skillSearch = ref('');
// Picked skills first, then the most used ones; a search looks through all of them.
const shownSkills = computed(() => {
	const term = skillSearch.value.trim().toLowerCase();
	const picked = props.skills.filter((skill) => form.skills.includes(skill.id));
	const rest = props.skills.filter((skill) => !form.skills.includes(skill.id) && (!term || skill.name.toLowerCase().includes(term)));
	return [...picked, ...(term ? rest : rest.slice(0, 30))];
});
// File uploads drop empty arrays, so an empty string clears every skill.
const payload = (data) => ({ ...data, skills: data.skills.length ? data.skills : '' });
const submit = () => {
	form.eligible_countries = countries(eligibleCountries.value);
	form.excluded_countries = countries(excludedCountries.value);
	if (form.kind === 'job') { form.duration_weeks = null; form.term = ''; form.program_type = ''; }
	const options = { onSuccess: () => form.reset('remove_attachments') };
	if (editing.value) form.transform((data) => ({ ...payload(data), _method: 'put' })).post(route('opportunities.update', role.value.id), options);
	else form.transform(payload).post(route('opportunities.store'), options);
};
const heading = computed(() => editing.value ? text('Edit role', 'Modifier l’offre') : sharing.value ? text('Share a role', 'Partager une offre') : text('Post a role', 'Publier une offre'));
const employmentTypes = computed(() => ({
	FULL_TIME: text('Full-time', 'Temps plein'), PART_TIME: text('Part-time', 'Temps partiel'), CONTRACTOR: text('Contract / freelance', 'Contrat / freelance'),
	TEMPORARY: text('Temporary', 'Temporaire'), INTERN: text('Internship', 'Stage'), VOLUNTEER: text('Volunteer', 'Bénévolat'), OTHER: text('Other', 'Autre'),
}));
const levelLabels = computed(() => ({
	entry: text('entry', 'débutant'), graduate: text('graduate', 'jeune diplômé'), mid: text('mid', 'confirmé'), senior: text('senior', 'senior'), lead: text('lead', 'responsable technique'), executive: text('executive', 'direction'),
}));
const unitLabels = computed(() => ({ hour: text('hour', 'heure'), day: text('day', 'jour'), week: text('week', 'semaine'), month: text('month', 'mois'), year: text('year', 'an') }));
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1080px] mx-auto">
		<div class="flex items-center gap-2 text-sm text-ink-deep/70 mb-6"><Link :href="route('app.opportunities.index')">{{ text('Roles', 'Offres') }}</Link><ChevronRight :size="14" /><span>{{ heading }}</span></div>
		<PageHeader :title="heading" :description="sharing ? text('Share a job or an internship in Tunisia, or a remote role open to people living here. It goes online right away, and people apply on the employer’s site.', 'Partagez un emploi ou un stage en Tunisie, ou une offre à distance ouverte aux personnes qui y vivent. Elle est en ligne tout de suite, et on postule sur le site de l’employeur.') : text('A job or an internship in Tunisia, or a remote role open to people living here. Describe the work, what you ask for, the pay and where people can work.', 'Un emploi ou un stage en Tunisie, ou une offre à distance ouverte aux personnes qui y vivent. Décrivez les missions, les exigences, la rémunération et les lieux de travail possibles.')" />
		<Card tag="form" padding="none" @submit.prevent="submit">
			<div class="px-8 max-[560px]:px-5 py-7 space-y-5">
				<div v-if="Object.keys(form.errors).length" class="rounded-sheet bg-red-50 text-red-700 p-4" role="alert"><p v-for="(error, key) in form.errors" :key="key" class="text-sm">{{ error }}</p></div>
				<div v-if="sharing" class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<template v-if="!editing">
						<Field v-model="form.company_name" :label="text('Company', 'Entreprise')" required maxlength="255" autocomplete="organization" :placeholder="text('Who is hiring', 'Qui recrute')" />
						<Field v-model="form.company_website" :label="text('Company website, optional', 'Site de l’entreprise (facultatif)')" type="url" maxlength="255" placeholder="https://" />
					</template>
					<Field v-model="form.application_url" :label="text('Link to apply', 'Lien pour postuler')" :hint="text('The employer’s page for this role, where people apply.', 'La page de l’employeur pour cette offre, où l’on postule.')" class="col-span-full" type="url" required maxlength="2048" placeholder="https://" />
				</div>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field v-model="form.kind" as="select" :label="text('Role type', 'Type d’offre')"><option value="internship">{{ text('Internship', 'Stage') }}</option><option value="job">{{ text('Job', 'Emploi') }}</option></Field>
					<Field v-model="form.title" :label="text('Title', 'Titre')" required maxlength="255" :placeholder="text('e.g. Software engineer', 'ex. Ingénieur logiciel')" />
					<Field v-model="form.field_id" as="select" :label="text('Field', 'Domaine')"><option :value="null">{{ text('Not specified', 'Non précisé') }}</option><option v-for="field in fields" :key="field.id" :value="field.id">{{ field.name }}</option></Field>
					<Field v-model="form.seniority" as="select" :label="text('Experience level', 'Niveau d’expérience')"><option value="">{{ text('Not specified', 'Non précisé') }}</option><option v-for="level in ['entry', 'graduate', 'mid', 'senior', 'lead', 'executive']" :key="level" :value="level">{{ levelLabels[level] }}</option></Field>
				</div>
				<fieldset><legend class="text-[14px] font-semibold text-ink-deep mb-2">{{ text('Employment type', 'Type de contrat') }}</legend><div class="flex flex-wrap gap-x-6 gap-y-3"><label v-for="(label, value) in employmentTypes" :key="value" class="text-sm flex gap-2 items-center"><Checkbox v-model="form.employment_types" :value="value" /> {{ label }}</label></div></fieldset>
				<fieldset v-if="skills.length">
					<legend class="text-[14px] font-semibold text-ink-deep">{{ text('Skills', 'Compétences') }}</legend>
					<p class="text-[13px] text-ink-deep/60 mt-1 mb-3">{{ text(`Pick up to ${MAX_SKILLS} skills candidates should have. ${form.skills.length} of ${MAX_SKILLS} picked.`, `Choisissez jusqu’à ${MAX_SKILLS} compétences que les candidats doivent avoir. ${form.skills.length} sur ${MAX_SKILLS} choisies.`) }}<template v-if="aiReview"> {{ text('After you save, AI reads the description and adds matching skills and any details you left empty, like experience or who can apply. You can change them anytime.', 'Après l’enregistrement, l’IA lit la description et ajoute les compétences correspondantes ainsi que les informations laissées vides, comme l’expérience ou qui peut postuler. Vous pouvez les modifier à tout moment.') }}</template></p>
					<input v-model="skillSearch" class="fld mb-3 max-w-sm" type="search" :placeholder="text(`Search ${skills.length} skills`, `Rechercher parmi ${skills.length} compétences`)" :aria-label="text('Search skills', 'Rechercher des compétences')">
					<div class="flex flex-wrap gap-2 max-h-[232px] overflow-y-auto">
						<label
							v-for="skill in shownSkills"
							:key="skill.id"
							class="inline-flex items-center text-[13px] font-medium px-3 py-[7px] rounded-sheet border cursor-pointer select-none transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-blue-500 has-[:disabled]:opacity-50 has-[:disabled]:cursor-not-allowed"
							:class="form.skills.includes(skill.id) ? 'bg-ice border-brand text-brand' : 'bg-white border-rule text-ink-deep/80 hover:border-brand'"
						><input v-model="form.skills" type="checkbox" class="sr-only" :value="skill.id" :disabled="!form.skills.includes(skill.id) && form.skills.length >= MAX_SKILLS">{{ skill.name }}</label>
						<p v-if="!shownSkills.length" class="text-sm text-ink-deep/70">{{ text('No skills match.', 'Aucune compétence ne correspond.') }}</p>
					</div>
				</fieldset>
				<h2 class="pt-3 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Location and work arrangement', 'Lieu et organisation du travail') }}</h2>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field v-model="form.work_type" as="select" :label="text('Work arrangement', 'Mode de travail')"><option value="onsite">{{ text('On-site', 'Sur site') }}</option><option value="hybrid">{{ text('Hybrid', 'Hybride') }}</option><option value="remote">{{ text('Fully remote', '100 % à distance') }}</option></Field>
					<Field v-model="form.country_code" :label="text('Country code', 'Code pays')" maxlength="2" placeholder="TN" />
					<Field v-model="form.location" :label="text('Location', 'Lieu')" maxlength="255" :placeholder="text('City, region, or office location', 'Ville, région ou lieu du bureau')" />
					<Field v-model="form.city_id" as="select" :label="text('City, optional', 'Ville (facultatif)')"><option :value="null">{{ text('Not specified', 'Non précisé') }}</option><option v-for="city in cities" :key="city.id" :value="city.id">{{ city.name }}</option></Field>
					<Field v-model="eligibleCountries" :label="text('Eligible applicant countries', 'Pays des candidats admis')" :hint="text('Country codes separated by commas. Leave empty if unspecified.', 'Codes pays séparés par des virgules. Laissez vide si non précisé.')" placeholder="FR, DE, US" />
					<Field v-model="excludedCountries" :label="text('Excluded applicant countries', 'Pays des candidats exclus')" :placeholder="text('Country codes, if any', 'Codes pays, le cas échéant')" />
					<Field v-if="form.work_type === 'remote'" v-model="form.remote_scope" :label="text('Remote scope', 'Périmètre du télétravail')" maxlength="255" :placeholder="text('e.g. Tunisia, Africa or worldwide', 'ex. Tunisie, Afrique ou monde entier')" />
					<Field v-model="form.applicant_scope" as="select" :label="text('Who can apply?', 'Qui peut postuler ?')"><option value="unknown">{{ text('Not specified', 'Non précisé') }}</option><option value="anywhere">{{ text('Anyone, from any country', 'Tout le monde, de tous les pays') }}</option><option value="listed">{{ text('Only people in the eligible countries', 'Seulement les personnes des pays admis') }}</option><option value="local">{{ text('Only people already allowed to work there', 'Seulement les personnes déjà autorisées à y travailler') }}</option></Field>
					<Field v-model="form.relocation" as="select" :label="text('Relocation assistance', 'Aide au déménagement')"><option value="unknown">{{ text('Not specified', 'Non précisé') }}</option><option value="yes">{{ text('Provided', 'Proposée') }}</option><option value="no">{{ text('Not provided', 'Non proposée') }}</option></Field>
					<Field v-model="form.visa_sponsorship" as="select" :label="text('Visa sponsorship', 'Parrainage de visa')"><option value="unknown">{{ text('Not specified', 'Non précisé') }}</option><option value="yes">{{ text('Provided', 'Proposé') }}</option><option value="no">{{ text('Not provided', 'Non proposé') }}</option></Field>
				</div>
				<p class="text-sm text-ink-deep/70">{{ sharing ? text('Only fill in what the listing says. Roles abroad go on the site only when people living in Tunisia can take them.', 'Ne remplissez que ce que dit l’offre. Une offre à l’étranger n’est publiée que si les personnes vivant en Tunisie peuvent la prendre.') : text('Only confirm who can apply, relocation, or sponsorship that your team can provide.', 'Ne confirmez que ce que votre équipe peut offrir : qui peut postuler, déménagement ou parrainage.') }}</p>
				<h2 class="pt-3 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Timing', 'Calendrier') }}</h2>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field v-model="form.closing_at" :label="text('Application deadline, optional', 'Date limite de candidature (facultatif)')" type="date" />
					<Field v-model="form.start_date" :label="text('Start date, optional', 'Date de début (facultatif)')" type="date" />
					<template v-if="form.kind === 'internship'">
						<Field v-model="form.program_type" as="select" :label="text('Programme', 'Programme')"><option value="">{{ text('Not specified', 'Non précisé') }}</option><option value="pfe">PFE</option><option value="summer">{{ text('Summer internship', 'Stage d’été') }}</option><option value="apprenticeship">{{ text('Apprenticeship', 'Alternance') }}</option><option value="graduate">{{ text('Graduate programme', 'Programme jeunes diplômés') }}</option><option value="other">{{ text('Other internship', 'Autre stage') }}</option></Field>
						<Field v-model.number="form.duration_weeks" :label="text('Duration in weeks', 'Durée en semaines')" type="number" min="1" max="104" />
						<Field v-model="form.term" :label="text('Term', 'Période')" maxlength="255" :placeholder="text('e.g. Summer 2027', 'ex. Été 2027')" />
					</template>
				</div>
				<h2 class="pt-3 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Compensation', 'Rémunération') }}</h2>
				<p v-if="role.pay_amount != null && role.pay_min == null" class="text-sm text-ink-deep/70">{{ text(`Legacy amount: ${Math.round(Number(role.pay_amount))} per ${role.pay_unit || 'unspecified period'}. Currency was not recorded. Enter a confirmed range and currency to update it.`, `Ancien montant : ${Math.round(Number(role.pay_amount))} par ${unitLabels[role.pay_unit] || role.pay_unit || 'période non précisée'}. La devise n’a pas été enregistrée. Saisissez une fourchette et une devise confirmées pour le mettre à jour.`) }}</p>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field v-model="form.compensation_status" as="select" :label="text('Compensation status', 'Statut de la rémunération')"><option value="unspecified">{{ text('Not specified', 'Non précisé') }}</option><option value="paid">{{ text('Paid', 'Rémunéré') }}</option><option value="unpaid">{{ text('Unpaid', 'Non rémunéré') }}</option></Field>
					<Field v-model="form.pay_currency" :label="text('Currency code', 'Code devise')" maxlength="3" placeholder="TND, EUR, USD" />
					<Field v-model.number="form.pay_min" :label="text('Minimum', 'Minimum')" type="number" min="0" step="1" />
					<Field v-model.number="form.pay_max" :label="text('Maximum', 'Maximum')" type="number" min="0" step="1" />
					<Field v-model="form.pay_unit" as="select" :label="text('Pay period', 'Période de paie')"><option value="">{{ text('Not specified', 'Non précisé') }}</option><option v-for="unit in ['hour','day','week','month','year']" :key="unit" :value="unit">{{ unitLabels[unit] }}</option></Field>
				</div>
				<Field v-model="form.description" as="textarea" label="Description" rows="12" required :placeholder="text('Responsibilities, requirements, benefits, and application instructions', 'Missions, exigences, avantages et marche à suivre pour postuler')" />
				<Field v-model="form.language" :label="text('Description language code', 'Code de langue de la description')" class="max-w-xs" maxlength="10" placeholder="en, fr, ar..." />
				<label class="block text-[14px] font-semibold text-ink-deep">{{ text('Attachments', 'Pièces jointes') }}<input class="fld mt-2" type="file" multiple accept=".pdf,.doc,.docx,.txt" @change="form.attachment_files = Array.from($event.target.files || [])"><span class="text-[13px] font-normal text-ink-deep/60">{{ text('Public role documents. Up to 10 files, 10 MB each.', 'Documents publics de l’offre. 10 fichiers au plus, 10 Mo chacun.') }}</span></label>
				<div v-if="role.attachments?.length" class="rounded-sheet border border-rule bg-ice p-4">
					<p class="text-[13px] font-semibold text-ink-deep/60 mb-2">{{ text('Current files', 'Fichiers actuels') }}</p>
					<ul class="text-sm space-y-1"><li v-for="file in role.attachments" :key="file.url"><Button variant="quiet" size="sm" :href="file.url" external target="_blank" rel="noopener">{{ file.name }}</Button></li></ul>
					<label class="mt-3 text-sm flex gap-2 items-center"><Checkbox v-model="form.remove_attachments" /> {{ text('Remove current files', 'Supprimer les fichiers actuels') }}</label>
					<p class="text-[13px] text-ink-deep/60 mt-1">{{ text('New files replace the current ones.', 'Les nouveaux fichiers remplacent les actuels.') }}</p>
				</div>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field v-model="form.publication_status" as="select" :label="text('Publication', 'Publication')"><option value="published">{{ text('Published', 'Publiée') }}</option><option value="draft">{{ text('Draft', 'Brouillon') }}</option></Field>
					<Field v-model="form.status" as="select" :label="text('Availability', 'Disponibilité')"><option value="open">{{ text('Open', 'Ouverte') }}</option><option value="closed">{{ text('Closed', 'Fermée') }}</option></Field>
				</div>
			</div>
			<div class="px-8 max-[560px]:px-5 py-4 border-t border-rule flex justify-end gap-3"><Button variant="secondary" :href="editing && role.publication_status === 'published' ? appPath(role.public_url) || route('app.opportunities.show', role.id) : route('dashboard')">{{ text('Cancel', 'Annuler') }}</Button><Button type="submit" :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : form.publication_status === 'draft' ? text('Save draft', 'Enregistrer le brouillon') : sharing ? text('Share role', 'Partager l’offre') : text('Publish role', 'Publier l’offre') }} <ArrowRight class="action-icon" /></Button></div>
		</Card>
	</div>
</template>
