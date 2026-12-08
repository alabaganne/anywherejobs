<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Bell } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import { useText } from '@/composables/useText';
import { useListingFacts } from '@/composables/useListingFacts';
import { sitePath } from '@/utils/url';

// One real listing pinned on a board, with notes beside it on what each part tells you.
const props = defineProps({ role: { type: Object, required: true } });
const { fr, text } = useText();
const url = computed(() => sitePath(props.role.public_url));
const unknown = computed(() => text('Not specified', 'Non précisé'));
const { whoCanApply, places, offered, day } = useListingFacts(() => props.role);
const workMode = computed(() => ({ remote: text('Remote', 'À distance'), hybrid: text('Hybrid', 'Hybride'), onsite: text('Onsite', 'Sur site') }[props.role.work_type]));
const pay = computed(() => {
    const amount = props.role.pay;
    if (!amount) return props.role.compensation_status === 'unpaid' ? text('Unpaid', 'Non rémunéré') : '';
    const min = amount.min == null ? null : Math.round(Number(amount.min));
    const max = amount.max == null ? null : Math.round(Number(amount.max));
    const periods = fr.value ? { hour: 'heure', day: 'jour', week: 'semaine', month: 'mois', year: 'an' } : {};
    return `${min != null && max != null && min !== max ? `${min}–${max}` : min ?? max ?? ''} ${amount.currency || ''}${amount.unit ? ` / ${periods[amount.unit] || amount.unit}` : ''}`.trim();
});
const source = computed(() => props.role.origin === 'native' ? text('Posted by the employer here', 'Publiée ici par l’employeur') : props.role.source_name);

const notes = computed(() => [
    { title: text('Open to you in Tunisia', 'Ouvertes depuis la Tunisie'), body: text('Every role here is one you can take while living in Tunisia: on site here, or remote and open to people living here.', 'Chaque offre ici est accessible si vous vivez en Tunisie : sur place, ou à distance et ouverte aux personnes qui y vivent.') },
    { title: text('Unknown stays unknown', 'L’inconnu reste inconnu'), body: text('If the source does not say whether pay, a visa or relocation is offered, we say so instead of guessing.', 'Si la source ne précise pas la rémunération, le visa ou la mobilité, nous l’indiquons au lieu de deviner.') },
    { title: text('The original, always', 'Toujours l’original'), body: text('Every listing shows its source, when it was last checked, and its original text when you read a translation.', 'Chaque offre indique sa source, la date du dernier contrôle, et son texte d’origine quand vous lisez une traduction.') },
    { title: text('Alerts for new roles', 'Alertes pour les nouvelles offres'), body: text('Save a search and get an email when new roles match it. Stop the alerts whenever you like.', 'Sauvegardez une recherche et recevez un e-mail quand de nouvelles offres correspondent. Arrêtez les alertes quand vous voulez.') },
]);
// Sticky notes and pinned sheets, each set a little askew.
const noteLook = ['sticky-note -rotate-1', 'sheet pinned rotate-[0.8deg]', 'sheet pinned -rotate-[0.6deg]', 'sticky-note rotate-[1.2deg]'];
const facts = 'grid grid-cols-[minmax(0,12rem)_minmax(0,1fr)] gap-x-5 gap-y-2.5 border-t border-rule pt-4 text-[15px] leading-6 max-[480px]:grid-cols-1 max-[480px]:gap-y-0.5 max-[480px]:[&>dd]:mb-2.5';
const term = 'text-ink-deep/60';
const value = 'text-ink-deep tabular-nums';
const missing = 'text-ink-deep/45';
</script>

<template>
    <div class="board grid grid-cols-4 gap-x-6 gap-y-7 rounded-sheet p-8 max-[1024px]:grid-cols-2 max-[640px]:grid-cols-1 max-[640px]:border-8 max-[640px]:px-4 max-[640px]:py-6">
        <article class="sheet pinned-2 col-span-2 row-span-2 flex flex-col gap-5 p-8 pt-10 max-[1024px]:col-span-full max-[640px]:p-5 max-[640px]:pt-8">
            <div class="flex items-center gap-3.5">
                <CompanyLogo class="size-12 shrink-0 rounded-sheet text-base" :name="role.company?.name" :src="role.company?.image" />
                <div class="min-w-0 flex-1">
                    <h3 class="text-[19px] leading-[1.3] font-semibold break-words text-ink-deep"><Link :href="url" class="focus-ring rounded-[2px] transition-colors duration-180 hover:text-brand">{{ role.title }}</Link></h3>
                    <p class="mt-0.5 flex items-center gap-1 text-[14.5px] text-ink-deep/70"><span class="min-w-0 break-words">{{ role.company?.name }}</span><VerifiedBadge v-if="role.company?.verified" compact /></p>
                </div>
            </div>
            <dl :class="facts">
                <dt :class="term">{{ text('Who can apply', 'Qui peut postuler') }}</dt>
                <dd :class="whoCanApply ? value : missing">{{ whoCanApply || text('Not specified by the source', 'Non précisé par la source') }}</dd>
                <dt :class="term">{{ text('Work locations', 'Lieux de travail') }}</dt>
                <dd :class="places.length ? value : missing">{{ places.join(' · ') || unknown }}</dd>
                <dt :class="term">{{ text('Work mode', 'Mode de travail') }}</dt>
                <dd :class="workMode ? value : missing">{{ workMode || unknown }}</dd>
            </dl>
            <dl :class="facts">
                <dt :class="term">{{ text('Pay', 'Rémunération') }}</dt>
                <dd :class="pay ? value : missing">{{ pay || unknown }}</dd>
                <dt :class="term">{{ text('Visa sponsorship', 'Parrainage de visa') }}</dt>
                <dd :class="offered(role.visa_sponsorship) ? value : missing">{{ offered(role.visa_sponsorship) || unknown }}</dd>
                <dt :class="term">{{ text('Relocation help', 'Aide à la relocalisation') }}</dt>
                <dd :class="offered(role.relocation) ? value : missing">{{ offered(role.relocation) || unknown }}</dd>
            </dl>
            <dl :class="facts">
                <dt :class="term">{{ text('Posted', 'Publiée le') }}</dt>
                <dd :class="role.posted_at ? value : missing">{{ role.posted_at ? day(role.posted_at) : text('Not given by the source', 'Non indiquée par la source') }}</dd>
                <template v-if="role.added_at">
                    <dt :class="term">{{ text(`Added to ${appName}`, `Ajoutée sur ${appName} le`) }}</dt>
                    <dd :class="value">{{ day(role.added_at) }}</dd>
                </template>
                <template v-if="source">
                    <dt :class="term">Source</dt>
                    <dd :class="value">{{ source }}</dd>
                </template>
                <template v-if="role.origin === 'imported'">
                    <dt :class="term">{{ text('Last source check', 'Dernière vérification') }}</dt>
                    <dd :class="role.last_verified_label ? value : missing">{{ role.last_verified_label || text('Not yet verified', 'Pas encore vérifiée') }}</dd>
                </template>
            </dl>
            <Button :href="`${fr ? '/fr' : ''}/opportunities`" variant="quiet" size="sm" class="mt-auto self-start"><Bell aria-hidden="true" />{{ text('Save a search for alerts', 'Sauvegarder une recherche') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
        </article>
        <div v-for="(item, index) in notes" :key="item.title" class="flex flex-col gap-2 p-7 pt-8 max-[640px]:p-5 max-[640px]:pt-7" :class="noteLook[index]">
            <h3 class="text-[19px] leading-snug font-semibold text-ink-deep">{{ item.title }}</h3>
            <p class="text-[15.5px] leading-[1.6] text-pretty text-ink-deep/75">{{ item.body }}</p>
        </div>
    </div>
</template>
