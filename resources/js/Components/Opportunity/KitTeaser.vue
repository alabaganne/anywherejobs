<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Check, Lock } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';

// What visitors see in place of the tailored CV and letter panel: a locked sketch and a sign-up button.
defineProps({
    signupUrl: { type: String, required: true },
    loginUrl: { type: String, required: true },
});
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const text = (en, french) => (fr.value ? french : en);
const billing = computed(() => page.props.billing || {});
const perks = computed(() => [
    text('A CV aimed at this role', 'Un CV pensé pour cette offre'),
    text('A cover letter', 'Une lettre de motivation'),
    text('PDF and Word downloads', 'Téléchargement PDF et Word'),
]);
const note = computed(() => billing.value.enabled && billing.value.signup
    ? text(`It’s free to start: you get ${billing.value.signup} credits when you sign up, and one covers the CV and letter for a role.`, `C’est gratuit pour commencer : vous recevez ${billing.value.signup} crédits à l’inscription, et un seul couvre le CV et la lettre d’une offre.`)
    : text('It’s free. Sign up, fill in your profile and write them in a minute.', 'C’est gratuit. Inscrivez-vous, remplissez votre profil et rédigez-les en une minute.'));
</script>

<template>
    <Card id="tailored-cv" tag="section" class="scroll-mt-24" aria-labelledby="kit-teaser-title">
        <h2 id="kit-teaser-title" class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Tailored CV and cover letter', 'CV et lettre sur mesure') }}</h2>
        <p class="mt-2 max-w-[62ch] text-[15px] leading-[1.65] text-ink-deep/70">{{ text('Our AI writes a CV and a cover letter for this role from your profile and resume. You check and edit them before you send anything.', 'Notre IA rédige un CV et une lettre pour cette offre à partir de votre profil et de votre CV. Vous les relisez et les modifiez avant d’envoyer quoi que ce soit.') }}</p>
        <ul class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-[14px] text-ink-deep">
            <li v-for="perk in perks" :key="perk" class="inline-flex items-center gap-1.5"><Check :size="16" class="shrink-0 text-ink-deep/45" aria-hidden="true" />{{ perk }}</li>
        </ul>

        <div class="relative mt-6 grid min-h-[400px] place-items-center overflow-hidden rounded-sheet bg-ice p-5 max-[640px]:min-h-[540px] max-[640px]:place-items-end max-[640px]:p-4">
            <!-- A sketch of a CV and a letter, blurred under the lock. Not a real document. -->
            <div class="absolute inset-0 grid grid-cols-2 gap-4 p-5 opacity-80 blur-[1.5px] select-none max-[640px]:grid-cols-1 max-[640px]:p-4" aria-hidden="true">
                <div class="overflow-hidden rounded-sheet bg-white p-5">
                    <div class="mx-auto h-3 w-2/5 rounded bg-ink-deep/80" />
                    <div class="mx-auto mt-2 h-2 w-3/5 rounded bg-ink-deep/20" />
                    <div class="mt-5 h-2 w-1/4 rounded bg-brand/70" />
                    <div class="mt-1.5 h-px bg-brand/40" />
                    <div v-for="width in ['w-full', 'w-11/12', 'w-4/5']" :key="width" class="mt-2 h-1.5 rounded bg-ink-deep/20" :class="width" />
                    <div class="mt-4 h-2 w-1/4 rounded bg-brand/70" />
                    <div class="mt-1.5 h-px bg-brand/40" />
                    <div class="mt-2 flex justify-between"><div class="h-2 w-2/5 rounded bg-ink-deep/30" /><div class="h-2 w-1/5 rounded bg-ink-deep/20" /></div>
                    <div v-for="width in ['w-11/12', 'w-full', 'w-3/4', 'w-5/6', 'w-full', 'w-2/3']" :key="width" class="mt-2 ml-3 h-1.5 rounded bg-ink-deep/20" :class="width" />
                    <div class="mt-4 h-2 w-1/4 rounded bg-brand/70" />
                    <div class="mt-1.5 h-px bg-brand/40" />
                    <div v-for="width in ['w-full', 'w-3/4']" :key="width" class="mt-2 h-1.5 rounded bg-ink-deep/20" :class="width" />
                </div>
                <div class="overflow-hidden rounded-sheet bg-white p-5 max-[640px]:hidden">
                    <div class="h-2 w-1/4 rounded bg-ink-deep/20" />
                    <div class="mt-5 h-2 w-2/5 rounded bg-ink-deep/30" />
                    <div v-for="(width, index) in ['w-full', 'w-11/12', 'w-full', 'w-2/3', 'w-full', 'w-5/6', 'w-full', 'w-3/4', 'w-11/12', 'w-1/2', 'w-full', 'w-4/5']" :key="index" class="h-1.5 rounded bg-ink-deep/20" :class="[width, index === 4 || index === 8 ? 'mt-4' : 'mt-2']" />
                    <div class="mt-5 h-2 w-1/5 rounded bg-ink-deep/30" />
                </div>
            </div>

            <div class="relative w-full max-w-[380px] rounded-sheet bg-white px-6 py-7 text-center max-[640px]:px-5 max-[640px]:py-6">
                <span class="mx-auto grid size-12 place-items-center rounded-sheet bg-brand text-white"><Lock :size="22" aria-hidden="true" /></span>
                <p class="mt-4 text-[19px] leading-snug font-semibold text-ink-deep">{{ text('Sign up to write yours', 'Inscrivez-vous pour rédiger les vôtres') }}</p>
                <p class="mt-2 text-[14px] leading-6 text-ink-deep/70 text-pretty">{{ note }}</p>
                <div class="mt-5 flex flex-wrap justify-center gap-3 max-[640px]:flex-col">
                    <Button :href="signupUrl">{{ text('Sign up free', 'Inscription gratuite') }}</Button>
                    <Button :href="loginUrl" variant="secondary">{{ text('Log in', 'Se connecter') }}</Button>
                </div>
            </div>
        </div>
    </Card>
</template>
