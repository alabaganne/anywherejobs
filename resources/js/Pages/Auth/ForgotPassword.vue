<template>
	<auth-heading :description="text(`Enter the email address you use for ${appName}. We’ll send you a link to reset your password.`, `Saisissez l’adresse e-mail de votre compte ${appName}. Nous vous enverrons un lien pour changer votre mot de passe.`)">
		<template v-if="fr">On vous aide<br />à <span class="marker">revenir.</span></template>
		<template v-else>Let’s get you<br /><span class="marker">back in.</span></template>
	</auth-heading>
	<auth-feedback :status="status" :errors="form.errors" />
	<form @submit.prevent="submit" :aria-busy="form.processing">
		<ui-field id="email" :label="text('Email address', 'Adresse e-mail')" type="email" v-model="form.email" :error="form.errors.email" :placeholder="text('you@example.com', 'vous@exemple.com')" required autofocus autocomplete="username" />
		<ui-button type="submit" block class="mt-7" :disabled="form.processing">{{ form.processing ? text('Sending link…', 'Envoi du lien…') : text('Send reset link', 'Envoyer le lien') }}<icon name="arrow-right" /></ui-button>
	</form>
	<p :class="classes.switchRow">{{ text('Remember your password?', 'Vous vous souvenez de votre mot de passe ?') }} <Link :href="`${prefix}/login`" :class="classes.link">{{ text('Back to log in', 'Retour à la connexion') }}</Link></p>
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

	components: { AuthHeading, UiField, AuthFeedback, UiButton },

	props: {
		status: String
	},

	data() {
		return {
			classes: { ...classes },
			form: useForm({
				email: ''
			})
		}
	},

	computed: {
		fr() {
			return this.$page.props.locale === 'fr';
		},
		prefix() {
			return this.fr ? '/fr' : '';
		},
	},
	methods: {
		text(en, french) {
			return this.fr ? french : en;
		},
		submit() {
			this.form.post(`${this.prefix}/forgot-password`)
		}
	}
}
</script>
