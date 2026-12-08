<template>
	<div class="public-site min-h-svh bg-white text-ink-deep motion-reduce:**:transition-none">
		<Head :title="`${pageTitle} | ${appName}`" />
		<a href="#auth-main" class="focus-ring absolute h-px w-px overflow-hidden [clip-path:inset(50%)] focus:top-5 focus:left-6 focus:z-50 focus:h-auto focus:w-auto focus:rounded-[6px] focus:bg-white focus:px-[18px] focus:py-3 focus:[clip-path:none]">{{ text('Skip to form', 'Aller au formulaire') }}</a>

		<div class="grid min-h-svh grid-cols-[minmax(0,.9fr)_minmax(0,1.1fr)] max-[900px]:block">
			<aside class="board on-dark sticky top-0 flex h-svh flex-col justify-between gap-8 overflow-hidden px-[clamp(28px,4vw,64px)] py-8 text-white short-screen:gap-5 short-screen:py-6 max-[1024px]:px-8 max-[900px]:hidden" :aria-label="text('About the site', 'À propos du site')">
				<Link :href="prefix || '/'" :class="brand" class="inline-flex self-start focus-visible:outline-white"><brand-logo wordmark dark size="sm" /></Link>
				<div class="mx-auto w-full max-w-[460px]">
					<p class="display text-[length:clamp(34px,3.4vw,50px)] leading-[1.04] lg:short-screen:text-[length:clamp(30px,3vw,40px)]">{{ text('Jobs and internships in Tunisia', 'Emplois et stages en Tunisie') }}</p>
					<p class="mt-4 max-w-[400px] text-[16px] leading-[1.65] text-white/85">{{ text('Save roles, write a CV for each one and follow every application.', 'Sauvegardez des offres, écrivez un CV pour chacune et suivez toutes vos candidatures.') }}</p>
					<div class="relative mt-9 mb-8 h-[250px] short-screen:hidden" aria-hidden="true">
						<span class="print pinned pin-up absolute top-0 left-0 h-[236px] w-[64%] -rotate-[1.5deg]"><img :src="photo" alt="" width="1000" height="1000" decoding="async" class="size-full rounded-[1px] object-cover" /></span>
						<span class="sticky-note pin-up absolute top-6 right-[3%] size-[118px] rotate-[3deg]" style="--i: 1"></span>
						<span class="sheet pinned pin-up absolute right-0 bottom-0 flex h-[106px] w-[40%] rotate-[1deg] flex-col gap-2 p-4 pt-5" style="--i: 2"><span class="h-2 w-4/5 rounded-full bg-ink-deep/80"></span><span class="marker h-2.5 w-1/2"></span><span class="h-1.5 w-full rounded-full bg-ink-deep/15"></span><span class="h-1.5 w-3/4 rounded-full bg-ink-deep/15"></span></span>
					</div>
					<Link :href="`${prefix}/opportunities`" class="group focus-ring inline-flex min-h-11 items-center gap-2.5 rounded-[3px] text-[15px] font-semibold text-white focus-visible:outline-white">{{ text('See roles without an account', 'Voir les offres sans compte') }}<icon name="arrow-up-right" class="size-[17px] shrink-0 transition-transform duration-180 group-hover:translate-x-[2px] group-hover:-translate-y-[2px] motion-reduce:transition-none" /></Link>
				</div>
				<p class="text-[13px] text-white/75">{{ text('Free to browse, save and apply.', 'Gratuit pour consulter, sauvegarder et postuler.') }}</p>
			</aside>

			<div class="flex min-h-svh min-w-0 flex-col bg-ice">
				<header class="flex h-[88px] items-center justify-end gap-6 px-[clamp(24px,4.5vw,72px)] max-[1024px]:px-8 max-[900px]:justify-between max-[900px]:bg-ink-deep max-[900px]:text-white max-[540px]:h-[72px] max-[540px]:gap-4 max-[540px]:px-6">
					<Link :href="prefix || '/'" :class="brand" class="hidden self-center max-[900px]:inline-flex max-[900px]:focus-visible:outline-white"><brand-logo wordmark dark size="sm" /></Link>
					<div class="flex items-center gap-4 sm:gap-6">
						<Link :href="prefix || '/'" :class="back"><icon name="arrow-left" class="size-4 transition-transform duration-200 ease-out-expo group-hover:-translate-x-[3px] motion-reduce:transition-none max-[540px]:size-5" /><span class="max-[540px]:sr-only">{{ text('Back to home', 'Retour à l’accueil') }}</span></Link>
						<LanguageMenu class="text-ink-deep max-[900px]:text-white" />
					</div>
				</header>
				<main id="auth-main" tabindex="-1" class="flex min-w-0 flex-1 justify-center px-[clamp(24px,4vw,64px)] pb-16 outline-none max-[900px]:px-8 max-[900px]:pb-14 max-[540px]:px-4 max-[540px]:pb-10" :class="isRegister ? 'items-start pt-4 max-[900px]:pt-10' : 'items-center pt-4 max-[900px]:items-start max-[900px]:pt-12 max-[540px]:pt-9'">
					<div class="sheet pinned-2 w-full px-11 pt-12 pb-10 max-[540px]:px-5 max-[540px]:pt-9 max-[540px]:pb-7" :class="isRegister ? 'max-w-[600px]' : 'max-w-[460px]'">
						<div v-if="$page.props.toast?.message" class="mb-6 flex items-start gap-3 rounded-sheet px-5 py-4 text-[14px] leading-[1.7]" :class="$page.props.toast.type === 'error' ? 'bg-red-50 text-red-800' : 'bg-green-50 text-green-800'" :role="$page.props.toast.type === 'error' ? 'alert' : 'status'"><icon :name="$page.props.toast.type === 'error' ? 'exclamation-circle' : 'check-circle'" class="mt-0.5 size-[19px] shrink-0" /><p>{{ $page.props.toast.message }}</p></div>
						<slot />
					</div>
				</main>
				<footer class="flex min-h-16 items-center justify-between gap-5 border-t border-rule px-[clamp(24px,4.5vw,72px)] py-2.5 text-[13px] text-ink-deep/60 max-[540px]:flex-wrap max-[540px]:gap-x-[18px] max-[540px]:gap-y-2 max-[540px]:px-6">
					<p>{{ text('Questions about your account?', 'Une question sur votre compte ?') }} <Link :href="`${prefix}/contact`" :class="footerLink">{{ text('Need a hand? Let’s talk', 'Besoin d’aide ? Parlons-en') }}</Link></p>
					<nav :aria-label="text('Legal', 'Informations légales')" class="flex gap-[18px]">
						<Link :href="`${prefix}/privacy`" :class="[footerLink, 'inline-flex min-h-11 items-center']">{{ text('Privacy', 'Confidentialité') }}</Link>
						<Link :href="`${prefix}/terms`" :class="[footerLink, 'inline-flex min-h-11 items-center']">{{ text('Terms', 'Conditions d’utilisation') }}</Link>
					</nav>
				</footer>
			</div>
		</div>
	</div>
</template>

<script>
import { Head } from '@inertiajs/vue3';
import LanguageMenu from '@/Shared/LanguageMenu.vue';

const pageTitles = {
	'Auth/Login': ['Log in', 'Connexion'],
	'Auth/Register': ['Create an account', 'Créer un compte'],
	'Auth/ForgotPassword': ['Forgot password', 'Mot de passe oublié'],
	'Auth/ResetPassword': ['Reset password', 'Nouveau mot de passe'],
	'Auth/ConfirmPassword': ['Confirm password', 'Confirmer le mot de passe'],
	'Auth/VerifyEmail': ['Verify your email', 'Vérifier votre e-mail'],
};

export default {
	components: { Head, LanguageMenu },
	data() {
		return {
			brand: 'focus-ring min-h-11 items-center rounded-sheet',
			back: 'group focus-ring inline-flex min-h-11 items-center justify-center gap-2.5 rounded-[3px] text-[14px] text-ink-deep/70 transition-colors duration-180 hover:text-brand max-[900px]:text-mist max-[900px]:hover:text-white max-[900px]:focus-visible:outline-white max-[540px]:min-w-11',
			footerLink: 'focus-ring rounded-[2px] font-medium text-ink-deep/70 transition-colors duration-180 hover:text-brand',
		};
	},
	computed: {
		fr() {
			return this.$page.props.locale === 'fr';
		},
		prefix() {
			return this.fr ? '/fr' : '';
		},
		isRegister() {
			return this.$page.component === 'Auth/Register';
		},
		pageTitle() {
			return this.text(...(pageTitles[this.$page.component] || ['Your account', 'Votre compte']));
		},
		photo() {
			return this.isRegister ? '/site-assets/lebonposte/cafe.webp' : '/site-assets/lebonposte/office.webp';
		},
	},
	methods: {
		text(en, french) {
			return this.fr ? french : en;
		},
	},
};
</script>

