<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ArrowRight, RotateCw } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import EmptyLayout from '@/Layouts/Empty.vue';
import { siteName } from '@/brand';

defineOptions({ layout: EmptyLayout });

const props = defineProps({ status: { type: Number, default: 500 } });
const page = usePage();
// Unknown URLs skip the middleware, so also read the locale from the path.
const fr = computed(() => page.props.locale === 'fr' || /^\/fr(\/|$|\?)/.test(page.url || ''));
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const user = computed(() => page.props.auth?.user);

const copy = computed(() => ({
	403: { title: text('You do not have access to this page', 'Vous n’avez pas accès à cette page'), text: text('Your account cannot open this page. Go back or head to your dashboard.', 'Votre compte ne peut pas ouvrir cette page. Revenez en arrière ou allez sur votre espace.') },
	404: { title: text('Page not found', 'Page introuvable'), text: text('This page does not exist or was moved. The role may have closed.', 'Cette page n’existe pas ou a été déplacée. L’offre est peut-être clôturée.') },
	419: { title: text('Your session expired', 'Votre session a expiré'), text: text('The page stayed open too long. Load it again and retry.', 'La page est restée ouverte trop longtemps. Rechargez-la et réessayez.') },
	503: { title: text('Back in a few minutes', 'De retour dans quelques minutes'), text: text(`${siteName()} is being updated. Please try again shortly.`, `${siteName()} est en cours de mise à jour. Réessayez dans un instant.`) },
}[props.status] || { title: text('Something went wrong', 'Une erreur est survenue'), text: text('We could not load this page. Please try again in a moment.', 'Impossible de charger cette page. Réessayez dans un instant.') }));
// A missing page or a refused one has somewhere else to go; the rest are worth trying again.
const lost = computed(() => [403, 404].includes(props.status));
// The status pinned up digit by digit; a 0 is a sticky note.
const digits = computed(() => String(props.status).split(''));
const reload = () => window.location.reload();
</script>

<template>
	<Head :title="`${copy.title} | ${appName}`" />
	<div class="public-site hero-dark on-dark flex min-h-dvh flex-col" :lang="fr ? 'fr' : 'en'">
		<header class="public-container relative z-[1] flex h-[84px] shrink-0 items-center max-[768px]:h-[72px]">
			<a :href="prefix || '/'" class="focus-ring inline-flex rounded-sheet"><BrandLogo wordmark dark size="sm" /></a>
		</header>
		<main class="public-container relative z-[1] grid flex-1 place-items-center pt-6 pb-20 text-center max-[768px]:pb-14">
			<div class="max-w-[620px]">
				<div class="flex justify-center gap-2" aria-hidden="true"><span v-for="(digit, index) in digits" :key="index" class="pin-up display grid size-[88px] place-items-center text-[52px] text-ink-deep max-[768px]:size-[68px] max-[768px]:text-[40px]" :class="[digit === '0' ? 'sticky-note' : 'sheet pinned', index % 2 ? 'rotate-[2deg]' : '-rotate-[2deg]']" :style="{ '--i': index }">{{ digit }}</span></div>
				<h1 class="hero-title hero-enter mt-7 max-[768px]:mt-5" style="--i: 1">{{ copy.title }}</h1>
				<p class="hero-lead hero-enter mx-auto max-w-[480px]" style="--i: 2">{{ copy.text }}</p>
				<div class="hero-buttons hero-enter justify-center max-[540px]:flex-col max-[540px]:items-stretch" style="--i: 3">
					<Button v-if="!lost" variant="light" class="focus-ring" @click="reload"><RotateCw class="action-icon" aria-hidden="true" />{{ text('Try again', 'Réessayer') }}</Button>
					<Button v-if="user" href="/app/dashboard" external :variant="lost ? 'light' : 'ghost'" class="focus-ring">{{ text('Go to dashboard', 'Aller à mon espace') }}</Button>
					<Button v-else-if="status !== 503" :href="prefix || '/'" external :variant="lost ? 'light' : 'ghost'" class="focus-ring">{{ text('Go to home page', 'Retour à l’accueil') }}</Button>
					<Button v-if="lost" :href="`${prefix}/opportunities`" external variant="ghost" class="focus-ring">{{ text('Browse roles', 'Voir les offres') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
				</div>
				<p class="hero-enter mt-8 text-[13.5px] text-white/75 tabular-nums" style="--i: 4">{{ text('Error', 'Erreur') }} {{ status }}</p>
			</div>
		</main>
	</div>
</template>
