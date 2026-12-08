<template>
	<auth-heading :description="text('Log in to pick up where you left off.', 'Connectez-vous pour reprendre là où vous en étiez.')">{{ text('Welcome', 'Content de vous') }} <span class="marker">{{ text('back.', 'revoir.') }}</span></auth-heading>
	<auth-feedback :status="status" :errors="form.errors" :shown="['email', 'password']" />
	<form @submit.prevent="submit" :aria-busy="form.processing">
		<div :class="classes.fields">
			<ui-field id="email" :label="text('Email address', 'Adresse e-mail')" type="email" v-model="form.email" :error="form.errors.email" :placeholder="text('you@example.com', 'vous@exemple.com')" required autofocus autocomplete="username" />
			<ui-field id="password" :label="text('Password', 'Mot de passe')" type="password" v-model="form.password" :error="form.errors.password" required autocomplete="current-password" />
		</div>
		<div class="my-4 flex flex-wrap items-center justify-between gap-x-3 text-[14px]">
			<label class="m-0 inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-[14px] font-normal text-ink-deep/75"><ui-checkbox name="remember" v-model="form.remember" /><span>{{ text('Keep me logged in', 'Rester connecté') }}</span></label>
			<Link v-if="canResetPassword" :href="`${prefix}/forgot-password`" :class="classes.link" class="inline-flex min-h-11 items-center">{{ text('Forgot password?', 'Mot de passe oublié ?') }}</Link>
		</div>
		<ui-button type="submit" block :disabled="form.processing">{{ form.processing ? text('Logging in…', 'Connexion…') : text('Log in', 'Se connecter') }}<icon name="arrow-right" /></ui-button>
	</form>
	<p :class="classes.switchRow">{{ text('New here?', `Nouveau sur ${appName} ?`) }} <Link :href="`${prefix}/register`" :class="classes.link">{{ text('Create an account', 'Créer un compte') }}</Link></p>
</template>

<script>
import { useForm } from '@inertiajs/vue3';
import UiField from '@/Components/Ui/Field.vue';
import AuthFeedback from '@/Components/Auth/Feedback.vue';
import AuthHeading from '@/Components/Auth/Heading.vue';
import * as classes from '@/Components/Auth/classes';
import UiButton from '@/Components/Ui/Button.vue';
import BreezeGuestLayout from '@/Layouts/Guest.vue';
import UiCheckbox from '@/Components/Ui/Checkbox.vue';
export default {
	layout: BreezeGuestLayout,

	components: { AuthHeading, UiField, AuthFeedback, UiButton, UiCheckbox },

	props: {
		canResetPassword: Boolean,
		status: String,
	},

	data() {
		return {
			classes: { ...classes },
			form: useForm({
				email: '',
				password: '',
				remember: false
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
			this.form
				.transform(data => ({
					...data,
					remember: this.form.remember ? 'on' : ''
				}))
				.post(`${this.prefix}/login`, {
					onFinish: () => this.form.reset('password'),
				})
		}
	}
}
</script>
