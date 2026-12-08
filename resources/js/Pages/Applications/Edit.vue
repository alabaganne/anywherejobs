<script setup>
import { ArrowRight, Check, ChevronRight, Clock3, MapPin } from '@lucide/vue';
import { computed, h, onMounted, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { useText } from '@/composables/useText';
import { appPath } from '@/utils/url';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import Field from '@/Components/Ui/Field.vue';
import Tag from '@/Components/Ui/Tag.vue';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'applications' }, () => page),
});

const props = defineProps({
	opportunity: { type: Object, required: true },
	application: { type: Object, default: null },
	resumes: { type: Array, default: () => [] },
	kits: { type: Array, default: () => [] },
});

const { text } = useText();

const icons = {
	chevron: ChevronRight,
	pin: MapPin,
	clock: Clock3,
	arrow: ArrowRight,
	check: Check,
};

const editing = computed(() => !!props.application);

const form = useForm({
	cover_letter: props.application?.cover_letter || '',
	message: props.application?.message || '',
	attachment_files: [],
});

// The resume goes first; other files are added below.
const attachedResume = computed(() => props.application?.attachments?.find((file) => file.resume) || null);
const otherAttachments = computed(() => props.application?.attachments?.filter((file) => !file.resume) || []);
const sources = computed(() => ({
	uploaded: text('Uploaded PDF', 'PDF importé'),
	profile: text('From your profile', 'Depuis votre profil'),
	translation: text('AI translation', 'Traduction par IA'),
	copy: text('Editable copy', 'Copie modifiable'),
}));
const resumeOptions = computed(() => [
	...(attachedResume.value ? [{ value: 'keep', label: attachedResume.value.name, hint: text('Already sent with this application', 'Déjà envoyé avec cette candidature') }] : []),
	...props.kits.map((kit) => ({ value: `kit:${kit.id}`, label: text('Tailored CV for this role', 'CV adapté à cette offre'), hint: `${kit.language} · ${text('updated', 'mis à jour')} ${kit.updated_label}` })),
	...props.resumes.map((resume) => ({ value: `resume:${resume.id}`, label: resume.name, hint: [resume.is_main && text('Main resume', 'CV principal'), resume.language, sources.value[resume.source]].filter(Boolean).join(' · ') })),
	{ value: 'none', label: text('No resume', 'Pas de CV'), hint: text('Attach your files below instead', 'Joignez plutôt vos fichiers ci-dessous') },
]);
const mainResume = props.resumes.find((resume) => resume.is_main);
const choice = ref(attachedResume.value ? 'keep' : editing.value ? 'none' : mainResume ? `resume:${mainResume.id}` : 'none');

// A draft from the cover letter button on the opportunity page, and the CV picked on the kit page.
onMounted(() => {
	try {
		const key = `site.cover-letter.${props.opportunity.id}`;
		const draft = sessionStorage.getItem(key);
		sessionStorage.removeItem(key);
		if (draft && !form.cover_letter) form.cover_letter = draft;

		const kitKey = `site.kit-cv.${props.opportunity.id}`;
		const kit = Number(sessionStorage.getItem(kitKey));
		sessionStorage.removeItem(kitKey);
		if (!editing.value && props.kits.some((item) => item.id === kit)) choice.value = `kit:${kit}`;
	} catch { /* storage blocked */ }
});

const resumeData = () => {
	const [type, id] = choice.value.split(':');
	return {
		resume_id: type === 'resume' ? Number(id) : null,
		kit_id: type === 'kit' ? Number(id) : null,
		remove_resume: choice.value === 'none' && !!attachedResume.value,
	};
};

const submit = () => {
	if (editing.value) {
		form.transform((data) => ({ ...data, ...resumeData(), _method: 'put' })).post(route('applications.update', props.application.id));
	} else {
		form.transform((data) => ({ ...data, ...resumeData() })).post(route('applications.store', props.opportunity.id));
	}
};
const resumeError = computed(() => form.errors.resume_id || form.errors.kit_id || form.errors.remove_resume);

const pickFiles = (event) => {
	form.attachment_files = Array.from(event.target.files || []);
};
// Errors for single files come back as attachment_files.0, attachment_files.1…
const attachmentError = computed(() =>
	Object.entries(form.errors).find(([key]) => key === 'attachment_files' || key.startsWith('attachment_files.'))?.[1]
);

const tips = computed(() => [
	text('Lead with your strongest, most relevant qualification.', 'Commencez par votre atout le plus fort et le plus pertinent.'),
	text('Show evidence (projects, links, numbers), not adjectives.', 'Donnez des preuves (projets, liens, chiffres), pas des adjectifs.'),
	text('Keep it short: cut anything that isn’t earning its place.', 'Restez bref : supprimez tout ce qui n’apporte rien.'),
]);
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<div class="flex items-center gap-2 text-[13.5px] text-ink-deep/60 font-medium mb-[22px] [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
			<Link class="hover:text-brand" :href="route('app.opportunities.index')">{{ text('Roles', 'Offres') }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<Link class="hover:text-brand" :href="appPath(opportunity.public_url) || route('app.opportunities.show', opportunity.id)">{{ opportunity.title }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<span class="text-ink-deep/70 font-medium">{{ editing ? text('Edit application', 'Modifier la candidature') : text('Apply', 'Postuler') }}</span>
		</div>

		<div class="mb-6">
			<h1 class="text-[length:clamp(28px,2.6vw,36px)] font-bold leading-[1.15] text-ink-deep">{{ editing ? text('Edit your application', 'Modifier votre candidature') : text('Introduce yourself', 'Présentez-vous') }}</h1>
			<p class="text-ink-deep/70 text-[15px] mt-1.5">{{ text('What makes you a strong candidate for this role?', 'Qu’est-ce qui fait de vous un bon candidat pour cette offre ?') }}</p>
		</div>

		<div class="grid grid-cols-[1fr_350px] gap-6 items-start max-[1080px]:grid-cols-1">
			<!-- FORM -->
			<Card tag="form" padding="none" @submit.prevent="submit">
				<div class="px-8 max-[560px]:px-5 py-[26px]">
					<div class="mb-6">
						<Field id="cover_letter" v-model="form.cover_letter" as="textarea" rows="10" :label="text('Cover letter', 'Lettre de motivation')" :hint="text('Tell the company a little bit about yourself and any work you’ve done that’s relevant to this role.', 'Présentez-vous brièvement à l’entreprise et parlez de ce que vous avez fait qui est utile pour cette offre.')" :error="form.errors.cover_letter" />
						<div class="flex justify-end mt-[7px] text-xs text-ink-deep/60">{{ form.cover_letter.length }} / 200 min</div>
					</div>

					<div class="mb-6">
						<Field id="message" v-model="form.message" as="textarea" rows="6" label="Message" optional :hint="text('Any questions about this role or the company? You can even ask for a video call.', 'Des questions sur cette offre ou l’entreprise ? Vous pouvez même demander un appel vidéo.')" :error="form.errors.message" />
						<div class="flex justify-end mt-[7px] text-xs text-ink-deep/60">{{ form.message?.length || 0 }} / {{ text('100 min if provided', '100 min si rempli') }}</div>
					</div>

					<fieldset class="mb-6">
						<legend class="block text-[14px] font-semibold mb-2 text-ink-deep">{{ text('Resume', 'CV') }}</legend>
						<p class="text-[13px] text-ink-deep/60 mb-2.5">
							{{ text('Sent as a PDF with your application.', 'Envoyé en PDF avec votre candidature.') }}
							<template v-if="!resumes.length && !kits.length">{{ text('You have no saved resume yet:', 'Vous n’avez pas encore de CV enregistré :') }} <Link class="text-brand font-semibold hover:underline" :href="`${route('profile.show')}#resumes`">{{ text('add one on your profile', 'ajoutez-en un sur votre profil') }}</Link>{{ text(', or attach it below.', ', ou joignez-le ci-dessous.') }}</template>
						</p>
						<div class="flex flex-col gap-2">
							<label
								v-for="option in resumeOptions"
								:key="option.value"
								class="flex items-center gap-3 rounded-sheet border px-4 py-3 cursor-pointer transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-brand"
								:class="choice === option.value ? 'border-brand bg-ice' : 'border-rule hover:border-brand'"
							>
								<input v-model="choice" class="accent-brand size-4 shrink-0" type="radio" name="resume" :value="option.value">
								<span class="min-w-0">
									<b class="block text-[13.5px] font-semibold text-ink-deep truncate">{{ option.label }}</b>
									<span class="block text-[13px] text-ink-deep/60">{{ option.hint }}</span>
								</span>
							</label>
						</div>
						<div v-if="resumeError" class="text-xs text-red-600 mt-[7px]">{{ resumeError }}</div>
					</fieldset>

					<div>
						<label class="block text-[14px] font-semibold mb-2 text-ink-deep" for="attachment_files">{{ text('Attachments', 'Pièces jointes') }}</label>
						<p id="attachment_files-hint" class="text-[13px] text-ink-deep/60 mb-2.5">{{ text('Up to 10 files in all, your resume included, 10 MB each. PDF, Word, text, or RTF files: work samples or anything that supports your application.', '10 fichiers au plus en tout, CV compris, 10 Mo chacun. Fichiers PDF, Word, texte ou RTF : exemples de travail ou tout ce qui appuie votre candidature.') }}</p>
						<input id="attachment_files" class="fld" type="file" accept=".pdf,.doc,.docx,.txt,.rtf" multiple aria-describedby="attachment_files-hint" @input="pickFiles">
						<div v-if="attachmentError" class="text-xs text-red-600 mt-[7px]">{{ attachmentError }}</div>
						<div v-if="otherAttachments.length" class="flex flex-wrap gap-2 mt-3">
							<Tag v-for="attachment in otherAttachments" :key="attachment.url || attachment.name">{{ attachment.name }}</Tag>
						</div>
					</div>
				</div>
				<div class="px-8 max-[560px]:px-5 py-4 border-t border-rule flex justify-end gap-2.5">
					<Button variant="secondary" :href="editing ? route('applications.show', application.id) : appPath(opportunity.public_url) || route('app.opportunities.show', opportunity.id)">{{ text('Cancel', 'Annuler') }}</Button>
					<Button type="submit" :disabled="form.processing">
						{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Submit application', 'Envoyer la candidature') }} <component :is="icons.arrow" aria-hidden="true" />
					</Button>
				</div>
			</Card>

			<!-- RIGHT -->
			<div class="flex flex-col gap-4 sticky top-[94px]">
				<Card tag="section" padding="sm">
					<h3 class="mb-4 text-[16px] font-semibold text-ink-deep">{{ text(`You're applying to`, 'Vous postulez à') }}</h3>
					<div class="flex items-center gap-[13px] mb-4">
						<CompanyLogo class="size-[46px] rounded-sheet text-base" :name="opportunity.company.name" :src="opportunity.company.image" />
						<div>
							<b class="text-[16px] font-semibold block">{{ opportunity.title }}</b>
							<span class="text-[13px] text-ink-deep/60">{{ opportunity.company.name }} · {{ opportunity.location_label || opportunity.city?.name }}</span>
						</div>
					</div>
					<div class="flex flex-col gap-0.5 [&_.ci]:flex [&_.ci]:items-center [&_.ci]:gap-3 [&_.ci]:py-2.5 [&_.ci]:text-sm [&_.ci]:text-ink-deep/70 [&_svg]:size-[17px] [&_svg]:text-ink-deep/45 [&_svg]:shrink-0">
						<div class="ci"><component :is="icons.clock" aria-hidden="true" />{{ opportunity.closing_at ? text(`Closes ${opportunity.closing_at}`, `Date limite : ${opportunity.closing_at}`) : text('No deadline listed', 'Pas de date limite indiquée') }}</div>
						<div v-if="opportunity.duration_weeks" class="ci"><component :is="icons.pin" aria-hidden="true" />{{ opportunity.duration_weeks }} {{ text('weeks', 'semaines') }}<template v-if="opportunity.term"> · {{ opportunity.term }}</template></div>
					</div>
				</Card>

				<Card tag="section" padding="sm">
					<h3 class="mb-4 text-[16px] font-semibold text-ink-deep">{{ text('Tips', 'Conseils') }}</h3>
					<ul class="list-none flex flex-col gap-[11px] [&_li]:flex [&_li]:items-start [&_li]:gap-2.5 [&_li]:text-[13.5px] [&_li]:text-ink-deep/70 [&_li]:leading-[1.5]">
						<li v-for="tip in tips" :key="tip">
							<span class="size-[18px] rounded-sheet grid place-items-center shrink-0 bg-ice text-brand mt-px [&_svg]:size-[11px]"><component :is="icons.check" aria-hidden="true" /></span>
							{{ tip }}
						</li>
					</ul>
				</Card>
			</div>
		</div>
	</div>
</template>
