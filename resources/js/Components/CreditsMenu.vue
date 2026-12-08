<script setup>
import Button from '@/Components/Ui/Button.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Coins, Gift } from '@lucide/vue';
import { useText } from '@/composables/useText';

const { fr, text, dateLocale } = useText();
const page = usePage();
const user = computed(() => page.props.auth?.user);
const billing = computed(() => page.props.billing || {});
const credits = computed(() => user.value?.credits ?? 0);
const plural = computed(() => (fr.value ? credits.value > 1 : credits.value !== 1));
const creditWord = computed(() => text(`credit${plural.value ? 's' : ''}`, `crédit${plural.value ? 's' : ''}`));
const canClaim = computed(() => billing.value.beta && user.value?.email_verified);
const claiming = ref(false);
const claim = () => {
	claiming.value = true;
	router.post(route('billing.beta'), {}, { preserveScroll: true, onFinish: () => (claiming.value = false) });
};
const nextTopUp = computed(() => {
	const now = new Date();
	return new Date(now.getFullYear(), now.getMonth() + 1, 1).toLocaleDateString(dateLocale.value, { day: 'numeric', month: 'long' });
});

// Opens on hover with a mouse, and on click or tap otherwise. A click while hovering keeps it open.
const root = ref(null);
const open = ref(false);
let hovering = false;
let closeTimer = null;
const close = () => {
	clearTimeout(closeTimer);
	open.value = false;
	hovering = false;
};
const enter = (event) => {
	if (event.pointerType !== 'mouse') return;
	clearTimeout(closeTimer);
	hovering = true;
	open.value = true;
};
const leave = (event) => {
	if (event.pointerType === 'mouse' && hovering) closeTimer = setTimeout(close, 150);
};
const toggle = () => {
	if (hovering) hovering = false;
	else open.value = !open.value;
};
const focusOut = (event) => {
	if (!root.value?.contains(event.relatedTarget) && !hovering) close();
};
const clickOutside = (event) => {
	if (root.value && !root.value.contains(event.target)) close();
};
onMounted(() => document.addEventListener('click', clickOutside));
onBeforeUnmount(() => {
	document.removeEventListener('click', clickOutside);
	clearTimeout(closeTimer);
});
</script>

<template>
	<div ref="root" class="relative" @pointerenter="enter" @pointerleave="leave" @focusout="focusOut" @keydown.esc="close">
		<button
			class="flex items-center gap-1.5 h-10 px-3 rounded-sheet text-[14px] font-semibold tabular-nums transition-colors focus-visible:outline-2 focus-visible:outline-brand"
			:class="credits ? 'bg-ice text-brand hover:bg-blue-100' : 'bg-amber-50 text-amber-800 hover:bg-amber-100'"
			type="button"
			aria-controls="credits-panel"
			:aria-expanded="open"
			:aria-label="text(`${credits} ${creditWord} left`, `${credits} ${creditWord} restant${plural ? 's' : ''}`)"
			@click="toggle"
		>
			<Coins class="size-4" aria-hidden="true" />
			<span>{{ credits }}</span>
			<span class="max-[680px]:hidden">{{ creditWord }}</span>
		</button>

		<Transition
			enter-active-class="transition duration-200 ease-out"
			enter-from-class="opacity-0 -translate-y-1.5 scale-[.98]"
			enter-to-class="opacity-100 translate-y-0 scale-100"
			leave-active-class="transition duration-200 ease-in"
			leave-from-class="opacity-100 translate-y-0 scale-100"
			leave-to-class="opacity-0 -translate-y-1.5 scale-[.98]"
		>
			<div v-if="open" id="credits-panel" class="absolute right-0 top-full pt-1.5 z-30 origin-top-right max-[680px]:fixed max-[680px]:inset-x-4 max-[680px]:top-[58px]">
				<div class="w-80 max-[680px]:w-auto rounded-sheet border border-ink-deep/15 bg-white p-5">
					<p class="display text-[24px] leading-tight text-ink-deep">{{ text(`${credits} ${creditWord} left`, `${credits} ${creditWord} restant${plural ? 's' : ''}`) }}</p>
					<p class="text-[13px] leading-relaxed text-ink-deep/75 mt-3">
						{{ text(`One credit writes a CV and cover letter for one role, translates a resume or makes an uploaded PDF editable (each with ${billing.rewrites} rewrites), or fills your profile from a resume. Browsing and applying stay free.`, `Un crédit rédige un CV et une lettre de motivation pour une offre, traduit un CV ou rend modifiable un PDF importé (chacun avec ${billing.rewrites} réécritures), ou remplit votre profil à partir d’un CV. Parcourir les offres et postuler restent gratuits.`) }}
					</p>
					<p v-if="user?.email_verified" class="rounded-sheet bg-ice text-ink-deep text-[13px] px-3.5 py-2.5 mt-4">{{ text(`${billing.monthly} free credits on ${nextTopUp}`, `${billing.monthly} crédits gratuits le ${nextTopUp}`) }}</p>
					<p v-else class="rounded-sheet bg-amber-50 text-amber-900 text-[13px] leading-relaxed px-3.5 py-2.5 mt-4">{{ text(`Verify your email to use the AI tools and get ${billing.monthly} free credits each month`, `Vérifiez votre e-mail pour utiliser les outils d’IA et recevoir ${billing.monthly} crédits gratuits chaque mois`) }}<template v-if="billing.beta">{{ text(', and free credits whenever you need them during the beta', ', et des crédits gratuits dès que vous en avez besoin pendant la bêta') }}</template>.</p>
					<div v-if="billing.beta" class="rounded-sheet bg-ice px-3.5 py-3 mt-2.5">
						<p class="flex items-center gap-1.5 text-[13px] font-medium text-ink-deep"><Tag tone="dark">{{ text('Beta', 'Bêta') }}</Tag>{{ text('Credits are free for now', 'Les crédits sont gratuits pour le moment') }}</p>
						<p class="text-[12.5px] leading-relaxed text-ink-deep/60 mt-1.5">{{ text(`${appName} is in beta and payments are still being built. Get ${billing.beta_credits} free credits whenever you run low.`, `${appName} est en bêta et les paiements sont encore en construction. Recevez ${billing.beta_credits} crédits gratuits dès qu’il vous en manque.`) }}</p>
					</div>
					<Button v-if="canClaim" size="sm" block class="mt-5" :disabled="claiming" @click="claim">
						<Gift aria-hidden="true" />{{ claiming ? text('Adding…', 'Ajout…') : text(`Get ${billing.beta_credits} free credits`, `Recevoir ${billing.beta_credits} crédits gratuits`) }}
					</Button>
					<Button size="sm" block :variant="canClaim ? 'secondary' : 'primary'" :class="canClaim ? 'mt-2.5' : 'mt-5'" :href="`${route('billing.index')}#packs`" @click="close">
						{{ text('Buy more credits', 'Acheter des crédits') }}
					</Button>
				</div>
			</div>
		</Transition>
	</div>
</template>
