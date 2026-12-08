<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Banknote, Bookmark, Globe, MapPin, MapPinOff } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Tag from '@/Components/Ui/Tag.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import { openedAt, isSaved, toggleSaved } from '@/composables/useOpportunityActivity';
import { appPath, isAppPath, sitePath } from '@/utils/url';
const props = defineProps({ opportunity: { type: Object, required: true } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const user = computed(() => page.props.auth?.user);
const candidate = computed(() => user.value?.is_candidate || user.value?.userable_type === 'candidate');
const saved = computed(() => user.value ? !!props.opportunity.liked : isSaved(props.opportunity.id));
const publicUrl = computed(() => {
    const url = sitePath(props.opportunity.public_url) || `/opportunities/${props.opportunity.id}`;
    return isAppPath(page.url) ? appPath(url) : url;
});
const text = (en, french) => fr.value ? french : en;
const payLabel = computed(() => {
    const pay = props.opportunity.pay;
    if (!pay) return props.opportunity.compensation_status === 'unpaid' ? text('Unpaid', 'Non rémunéré') : text('Pay not specified', 'Rémunération non précisée');
    const minimum = pay.min ?? pay.amount;
    const min = minimum == null ? null : Math.round(Number(minimum));
    const max = pay.max == null ? null : Math.round(Number(pay.max));
    const amount = min != null && max != null && min !== max ? `${min}–${max}` : min ?? max;
    const periods = fr.value ? { hour: 'heure', day: 'jour', week: 'semaine', month: 'mois', year: 'an' } : { hour: 'hour', day: 'day', week: 'week', month: 'month', year: 'year' };
    return `${amount ?? ''} ${pay.currency || text('(currency not specified)', '(devise non précisée)')}${pay.unit ? ` / ${periods[pay.unit] || pay.unit}` : ''}`;
});
const day = (date) => date ? new Intl.DateTimeFormat(fr.value ? 'fr-FR' : 'en-GB', { dateStyle: 'medium', timeZone: 'Africa/Tunis' }).format(new Date(date)) : '';
const postedDate = computed(() => day(props.opportunity.posted_at));
const addedDate = computed(() => day(props.opportunity.added_at));
const seniorityLabel = computed(() => ({ entry: text('Entry level', 'Débutant'), graduate: text('Graduate', 'Jeune diplômé'), mid: text('Mid level', 'Confirmé'), senior: 'Senior', lead: text('Lead', 'Responsable'), executive: text('Executive', 'Direction') }[props.opportunity.seniority] || props.opportunity.seniority));
const workTypes = computed(() => fr.value ? { remote: 'À distance', hybrid: 'Hybride', onsite: 'Sur site', unknown: 'Mode de travail non précisé' } : { remote: 'Remote', hybrid: 'Hybrid', onsite: 'Onsite', unknown: 'Work mode not specified' });
const location = computed(() => props.opportunity.location_label || props.opportunity.city?.name || '');
const paid = computed(() => !!props.opportunity.pay);
const payKnown = computed(() => paid.value || props.opportunity.compensation_status === 'unpaid');
const toggleSave = () => toggleSaved(props.opportunity);
</script>
<template>
    <Card tag="article" padding="sm" class="lift-card group flex min-w-0 flex-col">
        <div class="flex items-start gap-3.5">
            <CompanyLogo class="size-12 shrink-0 rounded-sheet text-base" :name="opportunity.company?.name || text('Company', 'Entreprise')" :src="opportunity.company?.image" />
            <div class="min-w-0 flex-1">
                <h3 class="line-clamp-4 text-[16px] leading-[1.35] font-semibold break-words text-ink-deep" :title="opportunity.title"><Link :href="publicUrl" class="card-link transition-colors duration-180 group-hover:text-brand">{{ opportunity.title }}</Link></h3>
                <p class="mt-1 flex min-w-0 items-center gap-1 text-[14px] leading-snug text-ink-deep/70"><span class="min-w-0 break-words">{{ opportunity.company?.name }}</span><VerifiedBadge v-if="opportunity.company?.verified" compact class="card-control" /></p>
                <p v-if="location" class="mt-1 flex min-w-0 items-start gap-1 text-[13px] leading-snug text-ink-deep/60"><MapPin :size="13" class="mt-[2px] shrink-0" aria-hidden="true" /><span class="min-w-0 break-words">{{ location }}</span></p>
            </div>
            <Button v-if="candidate || !user" :variant="saved ? 'primary' : 'secondary'" size="sm" square :aria-label="saved ? text('Remove from saved', 'Retirer des favoris') : text('Save role', 'Sauvegarder l’offre')" :aria-pressed="saved" class="card-control shrink-0" @click="toggleSave"><Bookmark :fill="saved ? 'currentColor' : 'none'" /></Button>
        </div>
        <div class="mt-4 flex flex-wrap gap-1.5 text-[12.5px]">
            <Tag tone="info">{{ opportunity.kind === 'job' ? text('Job', 'Emploi') : text('Internship', 'Stage') }}</Tag>
            <Tag v-if="opportunity.work_type">{{ workTypes[opportunity.work_type] || opportunity.work_type }}</Tag>
            <Tag v-if="opportunity.applicant_scope === 'anywhere'" tone="success"><Globe aria-hidden="true" />{{ text('Open worldwide', 'Ouvert au monde entier') }}</Tag>
            <Tag v-if="opportunity.closed_to_tunisia" tone="warning"><MapPinOff aria-hidden="true" />{{ text('Not open to Tunisia', 'Non ouvert à la Tunisie') }}</Tag>
            <Tag v-if="opportunity.seniority">{{ seniorityLabel }}</Tag>
            <Tag v-if="opportunity.duration_weeks && opportunity.kind !== 'job'" class="tabular-nums">{{ opportunity.duration_weeks }} {{ text('weeks', 'semaines') }}</Tag>
            <Tag v-if="paid" class="tabular-nums"><Banknote aria-hidden="true" />{{ payLabel }}</Tag>
            <Tag v-else-if="payKnown">{{ payLabel }}</Tag>
            <Tag v-if="!opportunity.is_open">{{ text('Closed', 'Clôturée') }}</Tag>
            <Tag v-if="opportunity.application" tone="success">{{ text('Applied', 'Candidature enregistrée') }}</Tag>
            <Tag v-else-if="openedAt(opportunity.id)" tone="info">{{ text('Viewed', 'Consultée') }}</Tag>
        </div>
        <div class="mt-auto pt-5 text-[13px] leading-[1.65] text-ink-deep/60 tabular-nums">
            <p><template v-if="postedDate">{{ text('Posted', 'Publiée le') }} {{ postedDate }}</template><template v-if="postedDate && addedDate"> · </template><template v-if="addedDate">{{ text('Added', 'Ajoutée le') }} {{ addedDate }}</template></p>
            <div class="flex items-end justify-between gap-4">
                <p class="min-w-0 break-words">{{ opportunity.origin === 'native' ? text(`Employer post on ${appName}`, `Offre employeur sur ${appName}`) : opportunity.source_name || text('Imported role', 'Offre importée') }}</p>
                <span class="inline-flex shrink-0 items-center gap-1 font-semibold text-brand" aria-hidden="true">{{ text('View role', 'Voir l’offre') }}<ArrowRight :size="16" class="card-arrow" /></span>
            </div>
        </div>
    </Card>
</template>
