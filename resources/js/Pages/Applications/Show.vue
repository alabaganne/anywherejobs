<script setup>
import { ArrowRight, ArrowUpRight, CalendarCheck, Check, ChevronRight, Circle, Clock3, Download, Mail, MapPin, Phone, UserRound } from '@lucide/vue';
import { computed, h, ref } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import { appPath } from '@/utils/url';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import Field from '@/Components/Ui/Field.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { siteName } from '@/brand';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'applications' }, () => page),
});

const props = defineProps({
	application: { type: Object, required: true },
});

const icons = {
	chevron: ChevronRight,
	calendarCheck: CalendarCheck,
	pin: MapPin,
	clock: Clock3,
	external: ArrowUpRight,
	check: Check,
	dot: Circle,
	download: Download,
	arrow: ArrowRight,
	mail: Mail,
	person: UserRound,
	phone: Phone,
};

const { text } = useText();
const page = usePage();
const user = computed(() => page.props.auth?.user);
// Admins are candidates too, so this is about whose application it is.
const isCandidate = computed(() => user.value?.userable_type === 'candidate' && user.value?.userable_id === props.application.candidate?.id);
const isExternal = computed(() => props.application.channel === 'external');
// Legacy boolean statuses map onto the enum introduced with the redesign.
const normalizedStatus = computed(() => {
	const status = props.application.status;
	if (status === true || status === 'accepted') return 'offer';
	if (status === false || status === 'rejected') return 'closed';
	return status || 'submitted';
});

const open = computed(() => !['offer', 'closed'].includes(normalizedStatus.value));

const canReply = computed(
	() => !isExternal.value && !isCandidate.value && (user.value?.userable_type === 'company' || user.value?.is_admin) && open.value
);

const STAGES = computed(() => ({
	submitted: { label: text('Submitted', 'Envoyée'), tone: 'warning', title: text('Application submitted', 'Candidature envoyée') },
	viewed: { label: text('Viewed', 'Consultée'), tone: 'info', title: text('Viewed by the company', 'Consultée par l’entreprise') },
	review: { label: text('In review', 'En cours d’examen'), tone: 'warning', title: text('Application in review', 'Candidature en cours d’examen') },
	interview: { label: text('Interview', 'Entretien'), tone: 'success', title: text('Interview stage', 'Étape de l’entretien') },
	offer: { label: text('Offer', 'Proposition'), tone: 'brand', title: text('Offer extended', 'Proposition faite') },
	closed: { label: text('Not selected', 'Non retenue'), tone: 'neutral', title: text('Not selected', 'Non retenue') },
}));

const toneClasses = {
	warning: { tile: 'bg-amber-50 text-amber-800', dot: 'bg-amber-600' },
	info: { tile: 'bg-blue-100 text-blue-800', dot: 'bg-blue-600' },
	success: { tile: 'bg-green-50 text-green-800', dot: 'bg-green-600' },
	brand: { tile: 'bg-ice text-brand', dot: 'bg-brand' },
	neutral: { tile: 'bg-ice text-ink-deep/70', dot: 'bg-ink-deep/45' },
};

const stage = computed(() => {
	const base = STAGES.value[normalizedStatus.value] || STAGES.value.submitted;
	const company = props.application.company.name;
	if (isExternal.value) {
		const label = normalizedStatus.value === 'submitted' ? text('Applied', 'Postulé') : normalizedStatus.value === 'closed' ? text('Closed', 'Clôturée') : base.label;
		return { ...base, ...toneClasses[base.tone], title: `${text('Your update', 'Votre mise à jour')} : ${label}`, note: text(`Candidate-reported status. ${siteName()} has not submitted or verified this application.`, `Statut déclaré par le candidat. ${siteName()} n’a ni envoyé ni vérifié cette candidature.`) };
	}
	const notes = {
		submitted: text('Waiting for the company to review this application.', 'En attente de l’examen de cette candidature par l’entreprise.'),
		viewed: text(`${company} has viewed this application.`, `${company} a consulté cette candidature.`),
		interview: text('This application is at the interview stage.', 'Cette candidature en est à l’étape de l’entretien.'),
		offer: text(`${company} wants to move forward with this application.`, `${company} souhaite donner suite à cette candidature.`),
		closed: text('This application was closed.', 'Cette candidature a été clôturée.'),
	};
	return { ...base, ...toneClasses[base.tone], note: notes[normalizedStatus.value] || text(`${company} is reviewing this application.`, `${company} examine cette candidature.`) };
});

const counterpart = computed(() =>
	isCandidate.value
		? { ...props.application.company, role: 'Company', roleLabel: text('Company', 'Entreprise') }
		: { ...props.application.candidate, role: 'Applicant', roleLabel: text('Applicant', 'Candidat') }
);

const reviewForm = useForm({
	status: ['viewed', 'review', 'interview'].includes(normalizedStatus.value) ? normalizedStatus.value : '',
});
const confirmingDisqualify = ref(false);
const reply = (status) => {
	if (reviewForm.processing || !status) return;
	reviewForm.status = status;
	reviewForm.post(route('applications.reply', props.application.id), { preserveScroll: true });
};
const withdraw = () => {
	if (confirm(isExternal.value ? text('Remove this private tracking record? This does not withdraw your application from the employer.', 'Supprimer ce suivi privé ? Cela ne retire pas votre candidature auprès de l’employeur.') : text('Withdraw this application? This cannot be undone.', 'Retirer cette candidature ? Cette action est irréversible.'))) {
		router.delete(route('applications.destroy', props.application.id));
	}
};
const trackingForm = useForm({
	status: props.application.status || 'submitted',
	applied_at: props.application.applied_at || '',
	candidate_notes: props.application.candidate_notes || '',
});
const saveTracking = () => trackingForm.patch(route('applications.tracking.update', props.application.id), { preserveScroll: true });
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<div class="flex items-center gap-2 text-[13.5px] text-ink-deep/60 font-medium mb-[22px] [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
			<Link class="hover:text-brand" :href="route('applications.index')">{{ text('Applications', 'Candidatures') }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<span class="text-ink-deep/70 font-medium">{{ application.opportunity.title }}</span>
		</div>

		<!-- STATUS BANNER -->
		<Card padding="sm" class="flex items-center gap-4 mb-[22px]">
			<div class="size-11 rounded-sheet grid place-items-center shrink-0 [&_svg]:size-[22px]" :class="stage.tile"><component :is="icons.calendarCheck" aria-hidden="true" /></div>
			<div>
				<b class="text-[16px] font-semibold block">{{ stage.title }}</b>
				<span class="text-[13.5px] text-ink-deep/70">{{ stage.note }}</span>
			</div>
			<div class="ml-auto text-right text-[13px] text-ink-deep/60 max-[680px]:hidden">
				<b class="text-[13.5px] text-ink-deep/70 font-semibold">{{ text('Updated', 'Mise à jour') }} {{ application.updated_at }}</b><br>
				{{ text('Applied', 'Postulée le') }} {{ application.applied_at || application.created_at }}
			</div>
		</Card>

		<div class="grid grid-cols-[1fr_350px] gap-6 items-start max-[1080px]:grid-cols-1">
			<!-- LEFT -->
			<div class="flex flex-col gap-4">
				<Card tag="section" class="overflow-hidden">
					<div class="flex items-start gap-[18px] max-[560px]:flex-col max-[560px]:gap-4">
						<CompanyLogo class="size-[62px] rounded-sheet text-[22px] shrink-0 max-[560px]:size-12 max-[560px]:text-base" :name="application.company.name" :src="application.company.image" />
						<div class="min-w-0">
							<h1 class="text-[length:clamp(24px,2.6vw,36px)] font-bold leading-[1.15] text-ink-deep break-words">{{ application.opportunity.title }}</h1>
							<p class="text-[15px] text-ink-deep/70 mt-1.5"><b class="text-ink-deep font-semibold">{{ application.company.name }}</b> · {{ application.opportunity.field.name }}</p>
						</div>
					</div>
					<div class="flex flex-wrap items-center gap-2.5 mt-[22px]">
						<Tag><component :is="icons.pin" aria-hidden="true" />{{ application.opportunity.city.name }}</Tag>
						<Tag><component :is="icons.clock" aria-hidden="true" />{{ application.opportunity.closing_at ? text(`Closes ${application.opportunity.closing_at}`, `Date limite : ${application.opportunity.closing_at}`) : text('No deadline listed', 'Pas de date limite indiquée') }}</Tag>
						<Button variant="quiet" size="sm" :href="appPath(application.opportunity.public_url) || route('app.opportunities.show', application.opportunity.id)"><component :is="icons.external" aria-hidden="true" />{{ text('View role', 'Voir l’offre') }}</Button>
					</div>
				</Card>

				<!-- TIMELINE -->
				<Card v-if="!isExternal" tag="section">
					<h2 class="mb-1.5 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Application progress', 'Avancement de la candidature') }}</h2>
					<p class="text-[13.5px] text-ink-deep/70 mb-[18px]">{{ text('Submission date and current application stage.', 'Date d’envoi et étape actuelle de la candidature.') }}</p>
					<div class="relative pl-[34px] before:content-[''] before:absolute before:left-[11px] before:top-1.5 before:bottom-2.5 before:w-0.5 before:bg-rule">
						<div class="relative pb-[26px]">
							<span class="absolute -left-[34px] top-0 size-6 rounded-full bg-brand text-white grid place-items-center [&_svg]:size-[13px]"><component :is="icons.check" aria-hidden="true" /></span>
							<b class="text-[15px] font-semibold block">{{ text('Application submitted', 'Candidature envoyée') }}</b>
							<div class="text-[15px] text-ink-deep/70 mt-1">{{ application.created_at }}</div>
						</div>
						<div v-if="normalizedStatus !== 'submitted'" class="relative">
							<span class="absolute -left-[34px] top-0 size-6 rounded-full text-white grid place-items-center [&_svg]:size-[13px]" :class="stage.dot"><component :is="icons.dot" aria-hidden="true" /></span>
							<b class="text-[15px] font-semibold block">{{ stage.title }}</b>
							<div class="text-[15px] text-ink-deep/70 mt-1">{{ text('Updated', 'Mise à jour') }} {{ application.updated_at }}</div>
						</div>
						<div v-else class="relative">
							<span class="absolute -left-[34px] top-0 size-6 rounded-full bg-white border-2 border-rule grid place-items-center"></span>
							<b class="text-[15px] font-semibold block text-ink-deep/45">{{ text('Awaiting review', 'En attente d’examen') }}</b>
							<div class="text-[15px] text-ink-deep/70 mt-1">{{ text(`Pending review by ${application.company.name}`, `En attente d’examen par ${application.company.name}`) }}</div>
						</div>
					</div>
				</Card>

				<!-- SUBMITTED APPLICATION -->
				<Card v-if="!isExternal" tag="section">
					<h2 class="mb-1.5 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ isCandidate ? text('Your submitted application', 'Votre candidature envoyée') : text('Submitted application', 'Candidature envoyée') }}</h2>
					<p class="text-[13.5px] text-ink-deep/70 mb-[18px]">{{ text(`The current application details shared with ${application.company.name}.`, `Les informations actuelles de la candidature partagées avec ${application.company.name}.`) }}</p>

					<div v-if="application.cover_letter" class="py-4">
						<div class="text-[13px] text-ink-deep/60 font-semibold mb-2">{{ text('Cover note', 'Mot d’accompagnement') }}</div>
						<p class="text-[15px] leading-[1.7] text-ink-deep/70 whitespace-pre-line">{{ application.cover_letter }}</p>
					</div>

					<div v-if="application.message" class="py-4 border-t border-rule">
						<div class="text-[13px] text-ink-deep/60 font-semibold mb-2">{{ text('Message to the company', 'Message à l’entreprise') }}</div>
						<p class="text-[15px] leading-[1.7] text-ink-deep/70 whitespace-pre-line">{{ application.message }}</p>
					</div>

					<div v-if="application.attachments.length" class="py-4 border-t border-rule">
						<div class="text-[13px] text-ink-deep/60 font-semibold mb-2">{{ text('Attachments', 'Pièces jointes') }}</div>
						<div class="flex flex-wrap gap-3 mt-1">
							<a
								v-for="attachment in application.attachments"
								:key="attachment.url || attachment.name"
								class="flex items-center gap-[11px] bg-ice border border-rule rounded-sheet px-[15px] py-3 no-underline hover:border-brand transition-colors"
								:href="attachment.url"
								target="_blank"
								rel="noopener"
							>
								<span class="size-[38px] rounded-sheet bg-red-50 text-red-700 grid place-items-center shrink-0 text-[10px] font-bold">{{ (attachment.name || '').split('.').pop().slice(0, 3).toUpperCase() || 'DOC' }}</span>
								<span><b class="text-[13.5px] text-ink-deep block font-semibold">{{ attachment.name }}</b><span v-if="attachment.resume || attachment.size" class="text-xs text-ink-deep/60">{{ [attachment.resume && text('Resume', 'CV'), attachment.size && `${Math.round(attachment.size / 1024)} ${text('KB', 'Ko')}`].filter(Boolean).join(' · ') }}</span></span>
								<span class="ml-1.5 text-ink-deep/45 [&_svg]:size-[17px]"><component :is="icons.download" aria-hidden="true" /></span>
							</a>
						</div>
					</div>
				</Card>
				<Card v-if="isExternal && isCandidate" tag="form" @submit.prevent="saveTracking">
					<h2 class="mb-2 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Your private application tracker', 'Votre suivi privé de candidature') }}</h2>
					<p class="text-sm text-ink-deep/70 mb-5">{{ text(`Record what happened on the employer's website. Notes and updates here are never sent to the employer.`, 'Notez ce qui s’est passé sur le site de l’employeur. Les notes et mises à jour ici ne sont jamais envoyées à l’employeur.') }}</p>
					<p v-for="(error, key) in trackingForm.errors" :key="key" class="text-sm text-red-600 mb-2" role="alert">{{ error }}</p>
					<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
						<Field v-model="trackingForm.status" as="select" :label="text('Your status', 'Votre statut')"><option value="submitted">{{ text('Applied', 'Postulé') }}</option><option value="review">{{ text('In review', 'En cours d’examen') }}</option><option value="interview">{{ text('Interview', 'Entretien') }}</option><option value="offer">{{ text('Offer', 'Proposition') }}</option><option value="closed">{{ text('Closed', 'Clôturée') }}</option></Field>
						<Field v-model="trackingForm.applied_at" type="date" :label="text('Date applied', 'Date de candidature')" required />
					</div>
					<Field v-model="trackingForm.candidate_notes" as="textarea" :label="text('Private notes', 'Notes privées')" maxlength="10000" class="mt-5" />
					<Button type="submit" class="mt-4" :disabled="trackingForm.processing">{{ text('Save your update', 'Enregistrer votre mise à jour') }}</Button>
					<Button variant="danger" class="ml-2 mt-4" @click="withdraw">{{ text('Remove tracking record', 'Supprimer le suivi') }}</Button>
				</Card>
			</div>

			<!-- RIGHT -->
			<div class="flex flex-col gap-4 sticky top-[94px]">
				<Card v-if="canReply" tag="section" padding="sm">
					<h3 class="mb-4 text-[16px] font-semibold text-ink-deep">{{ text('Review', 'Examen') }}</h3>
					<form class="mb-5 pb-5 border-b border-rule" @submit.prevent="reply(reviewForm.status)">
						<Field id="review-stage" v-model="reviewForm.status" as="select" :label="text('Application stage', 'Étape de la candidature')" :disabled="reviewForm.processing" :error="reviewForm.errors.status">
							<option value="" disabled>{{ text('Select a stage', 'Choisir une étape') }}</option>
							<option value="viewed">{{ text('Viewed', 'Consultée') }}</option>
							<option value="review">{{ text('In review', 'En cours d’examen') }}</option>
							<option value="interview">{{ text('Interview', 'Entretien') }}</option>
						</Field>
						<Button type="submit" variant="secondary" block class="mt-2.5" :disabled="reviewForm.processing || !reviewForm.status || reviewForm.status === normalizedStatus">{{ reviewForm.processing ? text('Updating…', 'Mise à jour…') : text('Update stage', 'Mettre à jour l’étape') }}</Button>
					</form>
					<Button block :disabled="reviewForm.processing" @click="reply('offer')">
						{{ text('Advance to offer', 'Passer à la proposition') }} <component :is="icons.arrow" aria-hidden="true" />
					</Button>
					<Button variant="secondary" block class="mt-2.5" :disabled="reviewForm.processing" :aria-expanded="confirmingDisqualify" @click="confirmingDisqualify = true">
						{{ text('Disqualify', 'Écarter') }}
					</Button>
					<div v-if="confirmingDisqualify" class="mt-2.5 rounded-sheet border border-red-200 bg-red-50 p-4">
						<p class="text-[13.5px] text-red-900" role="alert">{{ text(`Mark this application as not selected? We'll let the applicant know. This can't be undone.`, 'Marquer cette candidature comme non retenue ? Nous en informerons le candidat. Cette action est irréversible.') }}</p>
						<div class="flex gap-2.5 mt-3">
							<Button variant="secondary" size="sm" class="flex-1" @click="confirmingDisqualify = false">{{ text('Cancel', 'Annuler') }}</Button>
							<Button variant="danger" size="sm" class="flex-1" :disabled="reviewForm.processing" @click="reply('closed')">{{ text('Yes, disqualify', 'Oui, écarter') }}</Button>
						</div>
					</div>
				</Card>

				<Card tag="section" padding="sm">
					<h3 class="mb-4 text-[16px] font-semibold text-ink-deep">{{ text('Application details', 'Détails de la candidature') }}</h3>
					<div class="flex items-center justify-between py-[11px] text-sm"><span class="text-ink-deep/60">{{ text('Application ID', 'N° de candidature') }}</span><span class="font-semibold text-ink-deep">#{{ application.id }}</span></div>
					<div class="flex items-center justify-between py-[11px] text-sm border-t border-rule"><span class="text-ink-deep/60">{{ text('Submitted', 'Envoyée le') }}</span><span class="font-semibold text-ink-deep">{{ application.created_at }}</span></div>
					<div class="flex items-center justify-between py-[11px] text-sm border-t border-rule"><span class="text-ink-deep/60">{{ text('Last update', 'Dernière mise à jour') }}</span><span class="font-semibold text-ink-deep">{{ application.updated_at }}</span></div>
					<div class="flex items-center justify-between py-[11px] text-sm border-t border-rule"><span class="text-ink-deep/60">{{ text('Stage', 'Étape') }}</span><Tag :tone="stage.tone">{{ stage.label }}</Tag></div>
				</Card>

				<Card tag="section" padding="sm">
					<h3 class="mb-4 text-[16px] font-semibold text-ink-deep">{{ isCandidate ? text('Company', 'Entreprise') : text('Applicant', 'Candidat') }}</h3>
					<div class="flex items-center gap-[13px] mb-4">
						<CompanyLogo class="size-[46px] rounded-sheet text-base" :name="counterpart.name" :src="counterpart.role === 'Company' ? counterpart.image : null" />
						<div><b class="text-[16px] font-semibold block">{{ counterpart.name }}</b><span class="text-[13px] text-ink-deep/60">{{ counterpart.roleLabel }}</span></div>
					</div>
					<div v-if="counterpart.email" class="flex items-center gap-3 py-[9px] text-sm text-ink-deep/70 [&_svg]:size-[17px] [&_svg]:text-ink-deep/45 [&_svg]:shrink-0"><component :is="icons.mail" aria-hidden="true" />{{ counterpart.email }}</div>
					<div v-if="counterpart.phone_number" class="flex items-center gap-3 py-[9px] text-sm text-ink-deep/70 [&_svg]:size-[17px] [&_svg]:text-ink-deep/45 [&_svg]:shrink-0"><component :is="icons.phone" aria-hidden="true" />{{ counterpart.phone_number }}</div>
					<div v-if="counterpart.city?.name" class="flex items-center gap-3 py-[9px] text-sm text-ink-deep/70 [&_svg]:size-[17px] [&_svg]:text-ink-deep/45 [&_svg]:shrink-0"><component :is="icons.pin" aria-hidden="true" />{{ counterpart.city.name }}</div>
					<Button v-if="!isCandidate && !isExternal" variant="secondary" block class="mt-[14px]" :href="route('candidates.show', application.candidate.id)">{{ text('View profile', 'Voir le profil') }}</Button>
					<Button v-if="!isExternal && counterpart.user_id" block class="mt-[14px]" :href="route('messages.show', counterpart.user_id)">
						{{ isCandidate ? text('Message recruiter', 'Écrire au recruteur') : text('Message applicant', 'Écrire au candidat') }} <component :is="icons.arrow" aria-hidden="true" />
					</Button>
				</Card>

				<template v-if="isCandidate && open && !isExternal">
					<Button variant="secondary" block :href="route('applications.edit', application.id)">{{ text('Edit application', 'Modifier la candidature') }}</Button>
					<Button variant="danger" block @click="withdraw">{{ text('Withdraw application', 'Retirer la candidature') }}</Button>
				</template>
			</div>
		</div>
	</div>
</template>
