<template>
	<div>
		<auth-heading :description="text('Find a job or an internship in Tunisia, share roles you know about, or hire for your team.', 'Trouvez un emploi ou un stage en Tunisie, partagez les offres que vous connaissez, ou recrutez pour votre équipe.')">
			{{ text('Create your', 'Créez votre') }} <span class="marker">{{ text('account', 'compte') }}</span>
			<template #after><p class="mt-3 text-[14.5px] text-ink-deep/70">{{ text('Already have an account?', 'Vous avez déjà un compte ?') }} <Link :href="`${prefix}/login`" :class="classes.link">{{ text('Log in', 'Se connecter') }}</Link></p></template>
		</auth-heading>
		<auth-feedback :errors="form.errors" />
		<form @submit.prevent="submit" enctype="multipart/form-data" :aria-busy="form.processing">
			<fieldset>
				<legend :class="classes.label">{{ text('I’m joining as', 'Je m’inscris pour') }}</legend>
				<div class="mt-2.5 grid grid-cols-2 gap-3">
					<button v-for="choice in choices" :key="choice.type" type="button" :class="role(form.account_type === choice.type)" :aria-pressed="form.account_type === choice.type" @click="selectAccount(choice.type)">
						<span class="inline-flex items-center gap-2.5 text-[15px] font-semibold max-[540px]:gap-1.5 max-[540px]:text-[14px] [&_svg]:size-5 [&_svg]:shrink-0 max-[540px]:[&_svg]:size-[18px]"><icon :name="choice.icon" :class="form.account_type === choice.type ? 'text-white' : 'text-brand'" />{{ choice.name }}</span>
						<span v-if="form.account_type === choice.type" class="grid size-[18px] place-items-center self-center rounded-[3px] bg-white text-brand" aria-hidden="true"><icon name="check" class="size-3.5" /></span>
						<span v-else class="size-[18px] self-center rounded-[3px] border border-ink-deep/45 transition-colors duration-180 group-hover:border-brand" aria-hidden="true"></span>
						<p class="col-span-full text-[13px] leading-[1.55]" :class="form.account_type === choice.type ? 'text-white/85' : 'text-ink-deep/65'">{{ choice.note }}</p>
					</button>
				</div>
			</fieldset>

			<fieldset :class="section">
				<legend :class="sectionLegend">{{ text('Your account', 'Votre compte') }}</legend>
				<div class="clear-both" :class="classes.fields">
					<ui-field id="name" :label="isCompany ? text('Company name', 'Nom de l’entreprise') : text('Full name', 'Nom complet')" v-model="form.name" :error="form.errors.name" required autofocus :autocomplete="isCompany ? 'organization' : 'name'" maxlength="255" />
					<ui-field id="email" :label="text('Email address', 'Adresse e-mail')" type="email" v-model="form.email" :error="form.errors.email" :placeholder="text('you@example.com', 'vous@exemple.com')" required autocomplete="username" maxlength="255" />
					<div :class="twoColumns">
						<ui-field id="password" :label="text('Password', 'Mot de passe')" type="password" v-model="form.password" :error="form.errors.password" :hint="text('Use at least 8 characters.', 'Au moins 8 caractères.')" minlength="8" required autocomplete="new-password" />
						<ui-field id="password_confirmation" :label="text('Confirm password', 'Confirmer le mot de passe')" type="password" v-model="form.password_confirmation" :error="form.errors.password_confirmation" required autocomplete="new-password" />
					</div>
				</div>
			</fieldset>

			<fieldset :class="section">
				<legend :class="sectionLegend">{{ isCompany ? text('Your company', 'Votre entreprise') : text('A little about you', 'Un peu plus sur vous') }}</legend>
				<p v-if="isCompany" :class="sectionNote">{{ text('Set up your profile so candidates can get to know your company before they apply.', 'Complétez votre profil pour que les candidats découvrent votre entreprise avant de postuler.') }}</p>
				<p v-else :class="sectionNote">{{ text('You can skip optional details and update your preferences later.', 'Les champs facultatifs peuvent attendre. Vous pourrez changer vos préférences plus tard.') }}</p>
				<div :class="classes.fields">
					<template v-if="!isCompany">
						<fieldset><legend :class="classes.label">{{ text('I’m interested in', 'Je cherche') }}</legend><div class="flex gap-6"><label class="m-0 flex min-h-11 cursor-pointer items-center gap-2.5 text-[15px]"><input v-model="form.preferences.kinds" type="checkbox" value="internship" class="ck"> {{ text('Internships', 'Des stages') }}</label><label class="m-0 flex min-h-11 cursor-pointer items-center gap-2.5 text-[15px]"><input v-model="form.preferences.kinds" type="checkbox" value="job" class="ck"> {{ text('Jobs', 'Des emplois') }}</label></div></fieldset>
					</template>
					<div :class="twoColumns">
						<ui-field id="location" :label="text('City', 'Ville')" v-model="form.location" :error="form.errors.location" :placeholder="text('e.g. Tunis, Sfax, Sousse', 'ex. Tunis, Sfax, Sousse')" optional autocomplete="address-level2" maxlength="255" />
						<ui-field id="phone_number" :label="text('Phone number', 'Numéro de téléphone')" type="tel" v-model="form.phone_number" :error="form.errors.phone_number" optional autocomplete="tel" maxlength="255" />
					</div>

					<ui-field v-if="!isCompany" id="field_id" as="select" :label="text('Field of work or study', 'Domaine d’études ou de travail')" v-model="form.field_id" :error="form.errors.field_id" optional>
						<option :value="null">{{ text('Not selected', 'Aucun') }}</option>
						<option v-for="field in fields" :key="field.id" :value="field.id">{{ field.name }}</option>
					</ui-field>

					<template v-if="isCompany">
						<div class="min-w-0">
							<span :class="classes.label">{{ text('Company logo', 'Logo de l’entreprise') }}</span>
							<label for="company_logo" class="relative flex cursor-pointer items-center gap-3.5 rounded-sheet border border-dashed border-ink-deep/45 p-5 transition-colors duration-180 focus-within:outline-2 focus-within:outline-offset-[3px] focus-within:outline-brand hover:border-brand hover:bg-ice">
								<icon name="photo" class="size-[25px] shrink-0 text-brand" />
								<span><strong class="block text-[14px] font-semibold wrap-anywhere">{{ form.company_logo ? form.company_logo.name : text('Choose your company logo', 'Choisir le logo de votre entreprise') }}</strong><small class="mt-1 block text-[12.5px] font-normal text-ink-deep/60">{{ form.company_logo ? text('An image up to 2 MB. Click to replace.', 'Une image de 2 Mo maximum. Cliquez pour la remplacer.') : text('An image up to 2 MB. Click to upload.', 'Une image de 2 Mo maximum. Cliquez pour l’ajouter.') }}</small></span>
								<input id="company_logo" name="company_logo" type="file" accept="image/*" :aria-label="text('Company logo', 'Logo de l’entreprise')" :aria-invalid="form.errors.company_logo ? 'true' : undefined" :aria-describedby="form.errors.company_logo ? 'company_logo-error' : undefined" @change="handleLogo" required class="absolute inset-0 size-full cursor-pointer opacity-0" />
							</label>
							<p v-if="form.errors.company_logo" id="company_logo-error" :class="classes.error">{{ form.errors.company_logo }}</p>
						</div>
						<ui-field id="website" :label="text('Company website', 'Site web de l’entreprise')" type="url" v-model="form.website" :error="form.errors.website" :placeholder="text('https://yourcompany.com', 'https://votre-entreprise.com')" required autocomplete="url" maxlength="255" />
						<ui-field id="linkedin_profile_url" :label="text('LinkedIn page', 'Page LinkedIn')" type="url" v-model="form.linkedin_profile_url" :error="form.errors.linkedin_profile_url" placeholder="https://linkedin.com/company/yourcompany" optional maxlength="255" />
					</template>

					<ui-field id="about" as="textarea" :label="isCompany ? text('About your company', 'À propos de votre entreprise') : text('Short bio', 'Courte présentation')" v-model="form.about" :error="form.errors.about" :hint="isCompany ? text('Help candidates get a feel for your team. At least 30 characters.', 'Aidez les candidats à découvrir votre équipe. Au moins 30 caractères.') : text('If you add a bio, use at least 30 characters.', 'Si vous ajoutez une présentation, utilisez au moins 30 caractères.')" :optional="!isCompany" :required="isCompany" minlength="30" rows="4" :placeholder="isCompany ? text('What does your team do, and who are you hiring?', 'Que fait votre équipe et qui recrutez-vous ?') : text('Share your background, experience, and interests.', 'Parlez de votre parcours, de votre expérience et de vos centres d’intérêt.')" />
				</div>
			</fieldset>

			<label for="terms" class="mt-8 flex cursor-pointer items-start gap-3 text-[14px] leading-[1.6] text-ink-deep/75">
				<input class="ck mt-[2px]" id="terms" name="terms" v-model="form.terms" type="checkbox" required :aria-invalid="form.errors.terms ? 'true' : undefined" :aria-describedby="form.errors.terms ? 'terms-error' : undefined" />
				<span v-if="fr">J’accepte les <a href="/fr/terms" target="_blank" rel="noopener" :class="classes.link">conditions d’utilisation</a> et la <a href="/fr/privacy" target="_blank" rel="noopener" :class="classes.link">politique de confidentialité</a>.</span>
				<span v-else>I agree to the <a :href="route('terms')" target="_blank" rel="noopener" :class="classes.link">terms of use</a> and the <a :href="route('privacy')" target="_blank" rel="noopener" :class="classes.link">privacy policy</a>.</span>
			</label>
			<p v-if="form.errors.terms" id="terms-error" class="ml-[30px]" :class="classes.error">{{ form.errors.terms }}</p>
			<ui-button type="submit" block class="mt-5" :disabled="form.processing">{{ form.processing ? text('Creating your account…', 'Création de votre compte…') : isCompany ? text('Create company account', 'Créer un compte entreprise') : text('Create candidate account', 'Créer un compte candidat') }}<icon name="arrow-right" /></ui-button>
		</form>
	</div>
</template>

<script>
import { useForm } from '@inertiajs/vue3';
import UiField from '@/Components/Ui/Field.vue';
import AuthFeedback from '@/Components/Auth/Feedback.vue';
import AuthHeading from '@/Components/Auth/Heading.vue';
import * as classes from '@/Components/Auth/classes';
import UiButton from '@/Components/Ui/Button.vue';
import BreezeGuestLayout from '@/Layouts/Guest.vue';

export default {
	layout: BreezeGuestLayout,
	components: { UiField, AuthFeedback, AuthHeading, UiButton },
	props: {
		fields: Array,
		accountType: { type: String, default: 'candidate' },
	},
	data() {
		return {
			classes: { ...classes },
			section: 'mt-8 min-w-0 border-t border-rule pt-8',
			sectionLegend: 'float-left mb-5 w-full text-[20px] font-bold text-ink-deep',
			sectionNote: 'clear-both -mt-2.5 mb-5 text-[14px] leading-[1.7] text-ink-deep/60',
			twoColumns: 'grid grid-cols-2 gap-5 max-[1024px]:grid-cols-1 max-[900px]:grid-cols-2 max-[540px]:grid-cols-1 max-[540px]:gap-[22px]',
			form: useForm({
				account_type: this.accountType,
				name: '',
				email: '',
				password: '',
				password_confirmation: '',
				phone_number: '',
				linkedin_profile_url: '',
				field_id: null,
				website: '',
				about: '',
				company_logo: null,
				country_code: 'TN',
				location: '',
				preferences: { kinds: ['internship', 'job'] },
				terms: false,
			}),
		};
	},
	computed: {
		fr() {
			return this.$page.props.locale === 'fr';
		},
		prefix() {
			return this.fr ? '/fr' : '';
		},
		isCompany() {
			return this.form.account_type === 'company';
		},
		choices() {
			return [
				{ type: 'candidate', icon: 'academic-cap', name: this.text('Find a role', 'Trouver une offre'), note: this.text('For students, graduates and working people.', 'Pour étudiants, jeunes diplômés et professionnels.') },
				{ type: 'company', icon: 'office-building', name: this.text('Hire in Tunisia', 'Recruter en Tunisie'), note: this.text('Post jobs and internships for your team.', 'Publiez des emplois et des stages pour votre équipe.') },
			];
		},
	},
	methods: {
		role(picked) {
			return ['group focus-ring grid grid-cols-[1fr_auto] gap-x-3 gap-y-[7px] rounded-sheet border p-4 text-left transition-colors duration-180 max-[540px]:gap-2 max-[540px]:px-3 max-[540px]:py-3.5', picked ? 'border-brand bg-brand text-white' : 'border-rule bg-white text-ink-deep hover:border-brand active:bg-ice'];
		},
		text(en, french) {
			return this.fr ? french : en;
		},
		selectAccount(type) {
			if (type === this.form.account_type) return;
			this.form.account_type = type;
			this.form.company_logo = null;
			this.form.clearErrors();
		},
		handleLogo(event) {
			this.form.company_logo = event.target.files[0] || null;
		},
		submit() {
			if (this.isCompany) {
				this.form.field_id = null;
			} else {
				this.form.website = '';
				this.form.company_logo = null;
			}
			this.form.post(`${this.prefix}/register`, {
				forceFormData: true,
				// Take the person to the first field that needs fixing.
				onError: () => this.$nextTick(() => document.querySelector('#auth-main [aria-invalid="true"]')?.focus()),
				onFinish: () => this.form.reset('password', 'password_confirmation'),
			});
		},
	},
};
</script>
