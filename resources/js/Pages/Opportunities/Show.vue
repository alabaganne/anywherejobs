<script>
import opportunityLayout from '@/Layouts/opportunityLayout';
export default { layout: opportunityLayout };
</script>
<script setup>
import { computed, onMounted, ref } from 'vue';
import { Link, router, usePage, useForm } from '@inertiajs/vue3';
import { ArrowRight, ArrowUpRight, Bookmark, Check, ChevronDown, Copy, Download, Globe, Lock, MapPin, MapPinOff, Sparkles } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Field from '@/Components/Ui/Field.vue';
import Tag from '@/Components/Ui/Tag.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import RoleCard from '@/Components/Opportunity/RoleCard.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import ApplicationKitPanel from '@/Components/Opportunity/ApplicationKitPanel.vue';
import KitTeaser from '@/Components/Opportunity/KitTeaser.vue';
import ListingText from '@/Components/Opportunity/ListingText.vue';
import StatusPill from '@/Components/Ui/StatusPill.vue';
import PinnedNotes from '@/Components/Landing/PinnedNotes.vue';
import { markOpened, openedAt, isSaved, toggleSaved } from '@/composables/useOpportunityActivity';
import { useListingFacts } from '@/composables/useListingFacts';
import { appPath, isAppPath, sitePath } from '@/utils/url';
const props = defineProps({ opportunity: { type: Object, required: true }, related: { type: [Object, Array], default: () => ({ data: [] }) }, translation: { type: String, default: null }, kits: { type: Array, default: () => [] }, kitLocales: { type: Array, default: () => [] }, kitThemes: { type: Array, default: () => [] }, review: { type: Object, default: null } });
const relatedListings = computed(() => Array.isArray(props.related) ? props.related : props.related?.data || []);
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const inApp = computed(() => isAppPath(page.url));
const prefix = computed(() => inApp.value ? '/app' : fr.value ? '/fr' : '');
const publicPrefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const dateLocale = computed(() => fr.value ? 'fr-FR' : 'en-GB');
const user = computed(() => page.props.auth?.user);
const admin = computed(() => !!user.value?.is_admin);
// Admins are candidates too, so they can apply like anyone else.
const candidate = computed(() => admin.value || user.value?.is_candidate || user.value?.userable_type === 'candidate');
const ownsIt = computed(() => props.opportunity.origin === 'native' && user.value?.userable_type === 'company' && user.value?.userable_id === props.opportunity.company?.id);
const showKit = computed(() => !props.review && candidate.value && props.opportunity.is_open && !(props.opportunity.origin === 'native' && user.value?.userable_type === 'company'));
// Visitors see the CV and letter tools locked, with a sign-up button.
const kitTeaser = computed(() => !props.review && !user.value && props.opportunity.is_open);
const external = computed(() => props.opportunity.application_mode === 'external');
const copied = ref(false);
const tracking = ref(false);
const reportOpen = ref(false);
const report = useForm({ reason: 'incorrect', details: '' });
const submitReport = () => report.post(route('opportunities.report', props.opportunity.id), { preserveScroll: true, onSuccess: () => { report.reset(); reportOpen.value = false; } });
const { countries, whoCanApply, places, offered, day } = useListingFacts(() => props.opportunity);
const formatDay = (date) => new Intl.DateTimeFormat(dateLocale.value, { dateStyle: 'long', timeZone: 'UTC' }).format(new Date(date));
const deadline = computed(() => {
    if (props.opportunity.expires_at) return new Intl.DateTimeFormat(dateLocale.value, { dateStyle: 'long', timeZone: 'Africa/Tunis' }).format(new Date(props.opportunity.expires_at));
    if (props.opportunity.closing_date) return formatDay(props.opportunity.closing_date);
    return text('No deadline listed', 'Aucune date limite indiquée');
});
const hasDeadline = computed(() => !!(props.opportunity.expires_at || props.opportunity.closing_date));
const workTypes = computed(() => fr.value ? { remote: 'À distance', hybrid: 'Hybride', onsite: 'Sur site', unknown: 'Non précisé' } : { remote: 'Remote', hybrid: 'Hybrid', onsite: 'Onsite', unknown: 'Not specified' });
const seniorityLabel = computed(() => ({ entry: text('Entry level', 'Débutant'), graduate: text('Graduate', 'Jeune diplômé'), mid: text('Mid level', 'Confirmé'), senior: 'Senior', lead: text('Lead', 'Responsable'), executive: text('Executive', 'Direction') }[props.opportunity.seniority] || props.opportunity.seniority));
const programLabel = computed(() => ({ pfe: 'PFE', summer: text('Summer internship', 'Stage d’été'), apprenticeship: text('Apprenticeship', 'Alternance'), graduate: text('Graduate programme', 'Programme jeunes diplômés'), other: text('Other programme', 'Autre programme') }[props.opportunity.program_type] || props.opportunity.program_type));
const employmentLabel = (type) => ({ FULL_TIME: text('Full time', 'Temps plein'), PART_TIME: text('Part time', 'Temps partiel'), CONTRACTOR: text('Contract / freelance', 'Contrat / freelance'), TEMPORARY: text('Temporary', 'Temporaire'), INTERN: text('Internship', 'Stage'), VOLUNTEER: text('Volunteer', 'Bénévolat'), PER_DIEM: text('Per diem', 'À la journée'), CONTRACT: text('Contract / freelance', 'Contrat / freelance'), INTERNSHIP: text('Internship', 'Stage'), OTHER: text('Other', 'Autre') }[String(type).toUpperCase().replaceAll(' ', '_').replaceAll('-', '_')] || type.replaceAll('_', ' ').toLowerCase());
const payKnown = computed(() => !!props.opportunity.pay || props.opportunity.compensation_status === 'unpaid');
const payLabel = computed(() => {
    const pay = props.opportunity.pay;
    if (!pay) return props.opportunity.compensation_status === 'unpaid' ? text('Unpaid', 'Non rémunéré') : text('Compensation not specified', 'Rémunération non précisée');
    const minimum = pay.min ?? pay.amount;
    const min = minimum == null ? null : Math.round(Number(minimum));
    const max = pay.max == null ? null : Math.round(Number(pay.max));
    const amount = min != null && max != null && min !== max ? `${min}–${max}` : min ?? max;
    const periods = fr.value ? { hour: 'heure', day: 'jour', week: 'semaine', month: 'mois', year: 'an' } : {};
    return `${amount ?? ''} ${pay.currency || text('(currency not specified)', '(devise non précisée)')}${pay.unit ? ` / ${periods[pay.unit] || pay.unit}` : ''}`;
});
const employmentLabels = computed(() => [...new Set((props.opportunity.employment_types || []).map(employmentLabel))]);
const hasPlaceDetails = computed(() => {
    const role = props.opportunity;
    return !!(whoCanApply.value || places.value.length || role.start_date || role.remote_scope || role.eligible_countries?.length || role.excluded_countries?.length || offered(role.relocation) || offered(role.visa_sponsorship));
});
// Visitors sign up (or log in) before they apply, then come back to this role.
const nextQuery = computed(() => `?next=${encodeURIComponent(page.url.split('#')[0])}`);
const save = () => toggleSaved(props.opportunity);
const saved = computed(() => user.value ? !!props.opportunity.liked : isSaved(props.opportunity.id));
const openedLabel = computed(() => {
    const date = openedAt(props.opportunity.id);
    return date ? new Intl.DateTimeFormat(dateLocale.value, { dateStyle: 'medium', timeZone: 'Africa/Tunis' }).format(new Date(date)) : '';
});
const trackError = ref('');
const track = () => {
    tracking.value = true;
    trackError.value = '';
    router.post(route('applications.track', props.opportunity.id), {}, {
        preserveScroll: true,
        onError: (errors) => { trackError.value = Object.values(errors)[0] || text('This could not be saved. Please try again.', 'Impossible d’enregistrer. Veuillez réessayer.'); },
        onFinish: () => { tracking.value = false; },
    });
};
// On the public dark band the tags turn translucent white.
const fact = computed(() => !inApp.value && '!bg-white/10 !text-white');
const kindTone = computed(() => inApp.value ? 'info' : 'light');
const faintChip = computed(() => !inApp.value && '!bg-white/5 !text-mist');
const okChip = computed(() => !inApp.value && '!bg-green-400/15 !text-green-300');
const warnChip = computed(() => !inApp.value && '!bg-amber-400/15 !text-amber-200');
const cardTitle = 'text-[20px] leading-[1.3] font-bold text-ink-deep';
const facts = 'grid grid-cols-[minmax(0,13.5rem)_minmax(0,1fr)] gap-x-5 gap-y-3 text-[15px] leading-6 max-[640px]:grid-cols-1 max-[640px]:gap-y-0.5 max-[640px]:[&>dd]:mb-3 max-[640px]:[&>dd:last-child]:mb-0';
const term = 'text-ink-deep/70';
const value = 'text-ink-deep tabular-nums';
const missing = 'text-ink-deep/60';
const note = 'text-[13px] leading-5 text-ink-deep/60';
const companyUrl = computed(() => props.opportunity.company?.public_url ? (inApp.value ? appPath(props.opportunity.company.public_url) : sitePath(props.opportunity.company.public_url)) : '');
// Skip the place chip when it only repeats the work mode ("Remote · Remote").
const placeChip = computed(() => {
    const role = props.opportunity;
    const place = role.location_label || role.city?.name || '';
    if (place && role.work_type && place.trim().toLowerCase() === String(workTypes.value[role.work_type] || role.work_type).toLowerCase()) return '';
    return place || text('Location not specified', 'Lieu non précisé');
});
// Long descriptions start folded so the facts after them stay close.
const description = ref(null);
const longText = computed(() => (props.opportunity.description || '').length > 1500);
const showAll = ref(false);
const toggleDescription = () => {
    showAll.value = !showAll.value;
    if (!showAll.value) description.value?.scrollIntoView({ block: 'start' });
};
// On phones a bar at the bottom keeps Apply and Save in reach until the apply card shows.
const applyBar = computed(() => !props.review && !ownsIt.value && props.opportunity.is_open && (!user.value || candidate.value || !!props.opportunity.application));
const barVisible = ref(true);
onMounted(() => {
    const card = document.getElementById('application-options');
    if (!card || !('IntersectionObserver' in window)) return;
    new IntersectionObserver(([entry]) => { barVisible.value = !entry.isIntersecting && entry.boundingClientRect.top > 0; }).observe(card);
});
const copyFailed = ref(false);
const copy = async () => {
    try { await navigator.clipboard.writeText(props.opportunity.public_url || window.location.href); copied.value = true; copyFailed.value = false; }
    catch { copied.value = false; copyFailed.value = true; }
};
// Review queue preview (admins): each decision moves on to the next listing in the queue.
const nextInQueue = () => router.visit(props.review.next_id ? route('imports.items.show', { item: props.review.next_id, ...props.review.filters }) : route('imports.review', props.review.filters));
const approve = () => router.post(route('imports.items.publish', props.review.id), {}, { preserveScroll: true, onSuccess: nextInQueue });
const trustSource = () => {
    if (window.confirm(text(`Trust ${props.review.source.name}? Its new listings will go live without review, and the ones waiting now go live too.`, `Faire confiance à ${props.review.source.name} ? Ses nouvelles offres seront publiées sans examen, et celles en attente le seront aussi.`))) router.post(route('imports.items.trust', props.review.id), {}, { preserveScroll: true, onSuccess: nextInQueue });
};
const rejecting = ref(false);
const rejection = useForm({ reason: '' });
const reject = () => rejection.post(route('imports.items.reject', props.review.id), { preserveScroll: true, onSuccess: nextInQueue });
const checkedAt = computed(() => props.review?.checked_at ? new Date(props.review.checked_at).toLocaleString(dateLocale.value, { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }) : text('not yet', 'pas encore'));
const remove = () => {
    if (window.confirm(text('Remove this role from public discovery? Existing application history will be retained.', 'Retirer cette offre de la recherche publique ? L’historique des candidatures sera conservé.'))) router.delete(route('opportunities.destroy', props.opportunity.id));
};
</script>
<template>
    <section :class="inApp ? 'public-container pt-7' : 'hero-dark'">
        <div :class="!inApp && 'public-container relative z-[1] pt-9 pb-12 max-[768px]:pt-7 max-[768px]:pb-9'">
            <Card v-if="review" class="on-light mb-6">
                <div class="flex flex-wrap items-center justify-between gap-3 text-[14px]"><Link :href="route('imports.review', review.filters)" class="text-ink-deep/70 hover:text-brand">← {{ text('Review queue', 'File d’examen') }}</Link><Link v-if="review.next_id" :href="route('imports.items.show', { item: review.next_id, ...review.filters })" class="font-medium text-brand">{{ text('Skip to the next one', 'Passer à la suivante') }}</Link></div>
                <div class="mt-4 flex flex-wrap items-center gap-2.5"><StatusPill set="import" :status="review.state" /><span class="text-[13px] text-ink-deep/60">{{ review.source.name }}<template v-if="review.source.trusted"> ({{ text('trusted', 'de confiance') }})</template> · {{ text('checked', 'vérifiée') }} {{ checkedAt }}</span></div>
                <p v-if="review.quality" class="text-[13px] text-ink-deep/70 mt-3">{{ text('AI rating', 'Note de l’IA') }} : {{ review.quality }}<template v-if="review.quality_reason"> ({{ review.quality_reason }})</template></p>
                <p v-if="review.ai_reason" class="text-[13px] text-ink-deep/70 mt-1.5">{{ text('AI check', 'Vérification par l’IA') }} : {{ review.ai_reason }}</p>
                <p v-if="review.error" class="text-[13px] text-red-700 mt-1.5">{{ review.error }}</p>
                <p v-for="(error, key) in page.props.errors" :key="key" class="text-[13px] text-red-700 mt-1.5" role="alert">{{ error }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <Button v-if="!['closed', 'published'].includes(review.state)" size="sm" @click="approve">{{ text('Approve', 'Approuver') }}</Button>
                    <Button v-if="review.source.can_trust && !review.source.trusted && !['closed', 'published'].includes(review.state)" variant="secondary" size="sm" @click="trustSource">{{ text('Approve and trust source', 'Approuver et faire confiance à la source') }}</Button>
                    <Button v-if="review.state !== 'rejected'" variant="danger" size="sm" :aria-expanded="rejecting" @click="rejecting = !rejecting">{{ text('Reject', 'Refuser') }}</Button>
                    <Button variant="quiet" size="sm" :href="review.original_url" external target="_blank" rel="noopener noreferrer">{{ review.post_url ? text('Job page', 'Page de l’offre') : text('Original', 'Original') }} <ArrowUpRight aria-hidden="true" /></Button>
                    <Button v-if="review.post_url" variant="quiet" size="sm" :href="review.post_url" external target="_blank" rel="noopener noreferrer">{{ text('Post', 'Publication') }} <ArrowUpRight aria-hidden="true" /></Button>
                    <Button v-if="review.public_url" variant="quiet" size="sm" :href="review.public_url" external>{{ text('Open live page', 'Ouvrir la page en ligne') }}</Button>
                </div>
                <form v-if="rejecting" class="mt-4 flex flex-wrap items-end gap-3" @submit.prevent="reject"><Field v-model="rejection.reason" class="grow" :label="text('Why reject it?', 'Pourquoi la refuser ?')" minlength="5" required /><Button type="submit" variant="danger" :disabled="rejection.processing">{{ text('Reject listing', 'Refuser l’offre') }}</Button></form>
            </Card>
            <nav v-else :aria-label="text('Breadcrumb', 'Fil d’Ariane')" class="mb-6 flex flex-wrap items-center gap-x-2 text-[14px] max-[640px]:mb-5" :class="inApp ? 'text-ink-deep/70' : 'text-mist'">
                <Link :href="`${prefix}/opportunities`" class="focus-ring inline-flex min-h-11 items-center rounded-sm underline-offset-4 hover:underline" :class="inApp ? 'hover:text-brand' : 'hover:text-white'">{{ text('Roles', 'Offres') }}</Link>
                <span aria-hidden="true">/</span>
                <Link :href="`${prefix}/opportunities/${opportunity.kind === 'job' ? 'jobs' : 'internships'}`" class="focus-ring inline-flex min-h-11 items-center rounded-sm underline-offset-4 hover:underline" :class="inApp ? 'hover:text-brand' : 'hover:text-white'">{{ opportunity.kind === 'job' ? text('Jobs', 'Emplois') : text('Internships', 'Stages') }}</Link>
                <span aria-hidden="true" class="max-[640px]:hidden">/</span>
                <span aria-current="page" class="min-w-0 truncate max-[640px]:hidden" :class="inApp ? 'text-ink-deep' : 'text-white'">{{ opportunity.title }}</span>
            </nav>
            <div :class="!inApp && 'flex items-start justify-between gap-12'">
            <header class="min-w-0 grow" :class="inApp && 'rounded-sheet bg-white p-7 max-[640px]:p-5'">
                <div class="flex items-start gap-5 max-[640px]:flex-col max-[640px]:gap-4" :class="!inApp && 'hero-enter'">
                    <CompanyLogo class="size-16 shrink-0 rounded-sheet text-xl max-[640px]:size-12 max-[640px]:text-base" :class="!inApp && 'border border-white/30'" :name="opportunity.company?.name || text('Company', 'Entreprise')" :src="opportunity.company?.image" />
                    <div class="min-w-0">
                        <h1 class="text-balance break-words" :class="inApp ? 'text-[length:clamp(26px,3.6vw,46px)] leading-[1.15] font-bold text-ink-deep' : 'display text-[length:clamp(30px,3.6vw,50px)] leading-[1.06] text-white'">{{ opportunity.title }}</h1>
                        <p class="mt-2.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[16px]" :class="inApp ? 'text-ink-deep/70' : 'text-mist'">
                            <Link v-if="companyUrl" :href="companyUrl" class="focus-ring rounded-sm underline-offset-4 hover:underline" :class="inApp ? 'text-ink-deep hover:text-brand' : 'text-white'">{{ opportunity.company?.name }}</Link>
                            <span v-else :class="inApp ? 'text-ink-deep' : 'text-white'">{{ opportunity.company?.name }}</span>
                            <VerifiedBadge v-if="opportunity.company?.verified" compact :dark="!inApp" />
                            <template v-if="opportunity.field?.name"><span aria-hidden="true">·</span><span>{{ opportunity.field.name }}</span></template>
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex flex-wrap gap-2 text-[14px]" :class="!inApp && 'hero-enter'" style="--i: 1">
                    <Tag :tone="kindTone">{{ opportunity.kind === 'job' ? text('Job', 'Emploi') : text('Internship', 'Stage') }}</Tag>
                    <Tag v-if="placeChip" :class="fact"><MapPin aria-hidden="true" />{{ placeChip }}</Tag>
                    <Tag v-if="opportunity.work_type === 'unknown'" :class="faintChip">{{ text('Work mode not specified', 'Mode de travail non précisé') }}</Tag>
                    <Tag v-else-if="opportunity.work_type" :class="fact">{{ workTypes[opportunity.work_type] || opportunity.work_type }}</Tag>
                    <Tag v-if="opportunity.seniority" :class="fact">{{ seniorityLabel }}</Tag>
                    <Tag v-if="opportunity.kind !== 'job' && opportunity.duration_weeks" :class="fact" class="tabular-nums">{{ opportunity.duration_weeks }} {{ text('weeks', 'semaines') }}</Tag>
                    <Tag v-if="opportunity.program_type" :class="fact">{{ programLabel }}</Tag>
                    <Tag v-for="label in employmentLabels" :key="label" :class="fact">{{ label }}</Tag>
                    <Tag v-if="opportunity.applicant_scope === 'anywhere'" tone="success" :class="okChip"><Globe aria-hidden="true" />{{ text('Open worldwide', 'Ouvert au monde entier') }}</Tag>
                    <Tag v-if="opportunity.closed_to_tunisia" tone="warning" :class="warnChip"><MapPinOff aria-hidden="true" />{{ text('Not open to Tunisia', 'Non ouvert à la Tunisie') }}</Tag>
                </div>
                <p v-if="!opportunity.is_open" class="mt-6 flex max-w-[820px] items-start gap-3 rounded-sheet border px-4 py-3.5 text-[15px] leading-6" :class="inApp ? 'border-rule bg-ice text-ink-deep/70' : 'hero-enter border-white/25 bg-white/8 text-mist'" style="--i: 2">
                    <Lock :size="18" class="mt-[3px] shrink-0" :class="inApp ? 'text-ink-deep' : 'text-white'" aria-hidden="true" />
                    <span><strong class="font-semibold" :class="inApp ? 'text-ink-deep' : 'text-white'">{{ text('This role is closed.', 'Cette offre est clôturée.') }}</strong> {{ text('Applications are no longer available here. Your saved listing and application history remain accessible.', 'Il n’est plus possible de postuler ici. Vos favoris et votre historique de candidature restent accessibles.') }}</span>
                </p>
            </header>
            <PinnedNotes v-if="!inApp" />
            </div>
        </div>
    </section>
    <div :class="inApp ? 'pb-16' : 'bg-ice pt-10 pb-section max-[768px]:pt-6'">
        <div class="public-container" :class="inApp && 'pt-6'">
            <div class="grid items-start gap-6 min-[1024px]:grid-cols-[minmax(0,1fr)_360px]">
                <div class="grid min-w-0 gap-6 [&>*]:min-w-0">
                    <Card v-if="hasPlaceDetails || opportunity.skills?.length" tag="section">
                        <template v-if="hasPlaceDetails">
                            <h2 :class="cardTitle">{{ text('Location and who can apply', 'Lieu et candidats acceptés') }}</h2>
                            <dl :class="facts" class="mt-5">
                                <dt :class="term">{{ text('Who can apply', 'Qui peut postuler') }}</dt>
                                <dd :class="whoCanApply ? value : missing">{{ whoCanApply || text('Not specified by the source', 'Non précisé par la source') }}</dd>
                                <dt :class="term">{{ text('Work locations', 'Lieux de travail') }}</dt>
                                <dd :class="places.length ? value : missing"><ul v-if="places.length"><li v-for="(place, index) in places" :key="index">{{ place }}</li></ul><template v-else>{{ text('Not specified', 'Non précisé') }}</template></dd>
                                <template v-if="opportunity.start_date"><dt :class="term">{{ text('Start date', 'Date de début') }}</dt><dd :class="value">{{ formatDay(opportunity.start_date) }}</dd></template>
                                <template v-if="opportunity.remote_scope"><dt :class="term">{{ text('Remote scope', 'Télétravail') }}</dt><dd :class="value">{{ opportunity.remote_scope }}</dd></template>
                                <template v-if="opportunity.eligible_countries?.length && opportunity.applicant_scope !== 'listed'"><dt :class="term">{{ text('Countries that can apply', 'Pays acceptés') }}</dt><dd :class="value">{{ countries(opportunity.eligible_countries) }}</dd></template>
                                <template v-if="opportunity.excluded_countries?.length"><dt :class="term">{{ text('Countries that cannot apply', 'Pays exclus') }}</dt><dd :class="value">{{ countries(opportunity.excluded_countries) }}</dd></template>
                                <template v-if="offered(opportunity.relocation)"><dt :class="term">{{ text('Relocation help', 'Aide à la relocalisation') }}</dt><dd :class="value">{{ offered(opportunity.relocation) }}</dd></template>
                                <template v-if="offered(opportunity.visa_sponsorship)"><dt :class="term">{{ text('Visa sponsorship', 'Parrainage de visa') }}</dt><dd :class="value">{{ offered(opportunity.visa_sponsorship) }}</dd></template>
                            </dl>
                        </template>
                        <div v-if="opportunity.skills?.length" :class="hasPlaceDetails && 'mt-7 border-t border-rule pt-6'">
                            <h3 class="text-[16px] font-semibold text-ink-deep">{{ text('Skills and expertise', 'Compétences') }}</h3>
                            <ul class="mt-3.5 flex flex-wrap gap-2"><li v-for="skill in opportunity.skills" :key="skill"><Tag tone="info">{{ skill }}</Tag></li></ul>
                        </div>
                    </Card>
                    <Card tag="section">
                        <h2 :class="cardTitle">{{ text('About this role', 'À propos de cette offre') }}</h2>
                        <p v-if="opportunity.original_language_label" class="mt-1.5 text-[14px] text-ink-deep/60">{{ opportunity.translated ? text(`Translated from ${opportunity.original_language_label} by AI. The original is below.`, `Traduit par IA (langue d’origine : ${opportunity.original_language_label}). L’original est plus bas.`) : text(`Posted in ${opportunity.original_language_label}.`, `Publiée en ${opportunity.original_language_label}.`) }}</p>
                        <div ref="description" :lang="opportunity.translated ? page.props.locale : opportunity.language || undefined" dir="auto" class="mt-5 scroll-mt-28 text-[16px] leading-[1.75] text-ink-deep/80 max-[640px]:text-[15px] max-[640px]:leading-[1.7]" :class="longText && !showAll && 'max-h-[560px] overflow-hidden [mask-image:linear-gradient(to_bottom,#000_72%,transparent)]'"><ListingText :text="opportunity.description" /></div>
                        <Button v-if="longText" variant="quiet" size="sm" class="mt-3" :aria-expanded="showAll" @click="toggleDescription">{{ showAll ? text('Show less', 'Afficher moins') : text('Show the full description', 'Afficher toute la description') }}<ChevronDown class="transition-transform duration-200 ease-out-expo motion-reduce:transition-none" :class="showAll && 'rotate-180'" aria-hidden="true" /></Button>
                        <details v-if="opportunity.original" class="group mt-6 rounded-sheet bg-ice">
                            <summary class="focus-ring flex min-h-[52px] cursor-pointer list-none items-center justify-between gap-3 rounded-sheet px-5 py-3 font-semibold text-ink-deep transition-colors duration-180 hover:text-brand [&::-webkit-details-marker]:hidden">{{ text(`Original listing (${opportunity.original.label || 'original language'})`, `Offre d’origine (${opportunity.original.label || 'langue d’origine'})`) }}<ChevronDown :size="20" class="shrink-0 text-brand transition-transform duration-200 ease-out-expo group-open:rotate-180 motion-reduce:transition-none" aria-hidden="true" /></summary>
                            <div :lang="opportunity.original.language || undefined" dir="auto" class="px-5 pb-5"><p class="text-[16px] font-semibold text-ink-deep">{{ opportunity.original.title }}</p><ListingText class="mt-3 text-[15px] leading-[1.7] text-ink-deep/80" :text="opportunity.original.description" /></div>
                        </details>
                        <div v-if="opportunity.attachments?.length" class="mt-8 border-t border-rule pt-6">
                            <h3 class="text-[16px] font-semibold text-ink-deep">{{ text('Role attachments', 'Pièces jointes') }}</h3>
                            <ul class="mt-2"><li v-for="attachment in opportunity.attachments" :key="attachment.url"><Button variant="quiet" size="sm" :href="attachment.url" external target="_blank" rel="noopener noreferrer" class="break-all"><Download aria-hidden="true" />{{ attachment.name }}</Button></li></ul>
                        </div>
                    </Card>
                    <ApplicationKitPanel v-if="showKit" :opportunity="opportunity" :kits="kits" :kit-locales="kitLocales" :themes="kitThemes" />
                    <KitTeaser v-else-if="kitTeaser" :signup-url="`${publicPrefix}/register${nextQuery}`" :login-url="`${publicPrefix}/login${nextQuery}`" />

                    <Card tag="section">
                        <h2 :class="cardTitle">{{ text('Source and dates', 'Source et dates') }}</h2>
                        <dl :class="facts" class="mt-5">
                            <dt :class="term">{{ text('Posted', 'Publiée le') }}</dt>
                            <dd :class="opportunity.posted_at ? value : missing">{{ opportunity.posted_at ? day(opportunity.posted_at) : text('Not given by the source', 'Non indiquée par la source') }}</dd>
                            <dt :class="term">{{ text(`Added to ${appName}`, `Ajoutée sur ${appName} le`) }}</dt>
                            <dd :class="opportunity.added_at ? value : missing">{{ opportunity.added_at ? day(opportunity.added_at) : text('Date unavailable', 'Date indisponible') }}</dd>
                            <dt :class="term">{{ text('Application deadline', 'Date limite de candidature') }}</dt>
                            <dd :class="hasDeadline ? value : missing">{{ deadline }}</dd>
                            <dt :class="term">Source</dt>
                            <dd :class="value">
                                <a v-if="opportunity.source_url" :href="opportunity.source_url" target="_blank" rel="noopener noreferrer" class="focus-ring inline-flex items-center gap-1 rounded-sheet text-brand underline decoration-brand/40 underline-offset-4 transition-colors duration-180 hover:decoration-brand" @click="markOpened(opportunity)" @auxclick="markOpened(opportunity)">{{ opportunity.source_name || text('Original listing', 'Offre d’origine') }}<ArrowUpRight :size="15" class="shrink-0" aria-hidden="true" /></a>
                                <span v-else-if="opportunity.origin === 'imported'">{{ opportunity.source_name }}</span>
                                <span v-else-if="opportunity.shared">{{ text(`Shared by a member of ${appName}`, `Partagée par un membre du site`) }}</span>
                                <span v-else>{{ text(`Posted by the employer on ${appName}`, `Publiée par l’employeur sur ${appName}`) }}</span>
                            </dd>
                            <template v-if="opportunity.origin === 'imported'">
                                <dt :class="term">{{ text('Last successful source check', 'Dernière vérification de la source') }}</dt>
                                <dd :class="opportunity.last_verified_label ? value : missing">{{ opportunity.last_verified_label || text('Not yet verified', 'Pas encore vérifiée') }}</dd>
                            </template>
                        </dl>
                    </Card>
                </div>
                <aside class="grid gap-5 min-[1024px]:sticky min-[1024px]:top-24 min-[1024px]:max-h-[calc(100dvh-7rem)] min-[1024px]:overflow-y-auto [scrollbar-width:thin]">
                    <Card id="application-options" tag="section" padding="sm" class="scroll-mt-24">
                        <template v-if="payKnown"><p class="text-[14px] text-ink-deep/70">{{ text('Pay', 'Rémunération') }}</p><p class="mt-1 mb-5 text-[20px] leading-snug font-semibold text-ink-deep tabular-nums">{{ payLabel }}</p></template>
                        <p v-else class="mb-4 text-[14px] text-ink-deep/60">{{ payLabel }}</p>
                        <p v-if="review" class="text-sm text-ink-deep/70 leading-6">{{ text('Preview of the listing page. Apply buttons show once it is live.', 'Aperçu de la page de l’offre. Les boutons pour postuler apparaissent une fois l’offre en ligne.') }}</p>
                        <template v-else-if="ownsIt"><Button :href="route('opportunities.edit', opportunity.id)" block>{{ text('Edit role', 'Modifier l’offre') }}</Button><Button v-if="!external" :href="route('opportunities.applications.index', opportunity.id)" variant="secondary" block class="mt-3">{{ text('Review applicants', 'Voir les candidats') }}</Button><Button variant="danger" size="sm" block class="mt-2" @click="remove">{{ text('Remove role', 'Retirer l’offre') }}</Button></template>
                        <template v-else>
                            <Button v-if="opportunity.application" :href="route('applications.show', opportunity.application.id)" variant="secondary" block class="mb-4"><Check aria-hidden="true" />{{ external ? text('View your application tracking', 'Voir le suivi de votre candidature') : text('View your application', 'Voir votre candidature') }}</Button>
                            <template v-if="opportunity.is_open">
                                <template v-if="!user">
                                    <Button :href="`${publicPrefix}/register${nextQuery}`" block>{{ text('Sign up to apply', 'Inscrivez-vous pour postuler') }}</Button>
                                    <p :class="note" class="mt-3">{{ text('It’s free and takes a minute. You come back to this role right after.', 'C’est gratuit et rapide. Vous revenez sur cette offre juste après.') }}</p>
                                    <Button :href="`${publicPrefix}/login${nextQuery}`" variant="quiet" size="sm">{{ text('Already have an account? Log in', 'Déjà inscrit ? Connectez-vous') }}</Button>
                                </template>
                                <template v-else-if="external && opportunity.application_url">
                                    <Button :href="opportunity.application_url" external target="_blank" rel="noopener noreferrer" block @click="markOpened(opportunity)" @auxclick="markOpened(opportunity)">{{ text('Apply on source website', 'Postuler sur le site de la source') }}<ArrowUpRight aria-hidden="true" /></Button>
                                    <p v-if="openedLabel" class="mt-3 text-sm font-medium text-ink-deep/70 tabular-nums">{{ text('You opened this listing on', 'Vous avez ouvert cette offre le') }} {{ openedLabel }}.</p>
                                    <p :class="note" class="mt-3">{{ text(`Opens the employer’s page. Nothing is sent from ${appName}.`, `Ouvre la page de l’employeur. Rien n’est envoyé depuis ${appName}.`) }}</p>
                                    <Button v-if="candidate && !opportunity.application" variant="secondary" block :disabled="tracking" class="mt-4" @click="track"><Check aria-hidden="true" />{{ tracking ? text('Saving…', 'Enregistrement…') : text('I applied', 'J’ai postulé') }}</Button>
                                    <p v-if="candidate && !opportunity.application" :class="note" class="mt-2">{{ text('Saves it to your private tracker, where you can add notes and update the status.', 'L’ajoute à votre suivi privé, où vous pouvez ajouter des notes et changer le statut.') }}</p>
                                    <p v-if="trackError" class="mt-2 text-sm text-red-700" role="alert">{{ trackError }}</p>
                                </template>
                                <Button v-else-if="candidate && !opportunity.application" :href="route('applications.create', opportunity.id)" block>{{ text(`Apply on ${appName}`, `Postuler sur ${appName}`) }}</Button>
                                <p v-else-if="!candidate" class="text-sm text-ink-deep/70">{{ text('Use a candidate account to apply.', 'Utilisez un compte candidat pour postuler.') }}</p>
                            </template>
                            <div v-else class="rounded-sheet bg-ice px-4 py-3 text-[14px] text-ink-deep/70"><p class="flex items-center gap-2 font-semibold text-ink-deep"><Lock :size="16" class="shrink-0" aria-hidden="true" />{{ text('Applications are closed.', 'Les candidatures sont closes.') }}</p><Button :href="`${prefix}/opportunities`" variant="quiet" size="sm" class="group"><span>{{ text('Browse open roles', 'Voir les offres ouvertes') }}</span><ArrowRight class="card-arrow" aria-hidden="true" /></Button></div>
                        </template>
                        <Button v-if="!review && (candidate || !user)" variant="secondary" block class="mt-4" :aria-pressed="saved" @click="save"><Bookmark :fill="saved ? 'currentColor' : 'none'" aria-hidden="true" />{{ saved ? text('Saved role', 'Offre sauvegardée') : text('Save role', 'Sauvegarder l’offre') }}</Button>
                        <p v-if="!user && saved" :class="note" class="mt-2 text-center">{{ text('Saved on this device. Log in to keep it everywhere.', 'Sauvegardée sur cet appareil. Connectez-vous pour la garder partout.') }}</p>
                        <div v-if="!review" class="mt-2 grid justify-items-center">
                            <Button v-if="showKit || kitTeaser" href="#tailored-cv" external variant="quiet" size="sm" class="text-center"><Sparkles aria-hidden="true" />{{ text('Tailor your CV and letter for this role', 'Adapter votre CV et votre lettre à cette offre') }}</Button>
                            <Button v-if="!review" variant="quiet" size="sm" @click="copy"><component :is="copied ? Check : Copy" aria-hidden="true" /><span aria-live="polite">{{ copied ? text('Link copied', 'Lien copié') : text('Copy role link', 'Copier le lien de l’offre') }}</span></Button>
                        </div>
                        <p v-if="copyFailed" :class="note" class="mt-1 text-center" role="status">{{ text('Could not copy. Copy the link from the address bar instead.', 'Copie impossible. Copiez le lien depuis la barre d’adresse.') }}</p>
                        <div v-if="(admin || opportunity.shared_by_me) && !review" class="mt-5 rounded-sheet bg-ice p-4"><p class="mb-3 text-[14px] font-semibold text-ink-deep">{{ text('Manage listing', 'Gérer l’offre') }}</p><Button :href="route('opportunities.edit', opportunity.id)" variant="secondary" block>{{ text('Edit role', 'Modifier l’offre') }}</Button><Button v-if="!external" :href="route('opportunities.applications.index', opportunity.id)" variant="secondary" block class="mt-3">{{ text('Review applicants', 'Voir les candidats') }}</Button><Button variant="danger" size="sm" block class="mt-2" @click="remove">{{ text('Remove role', 'Retirer l’offre') }}</Button></div>
                    </Card>
                    <Card tag="section" padding="sm">
                        <div class="flex items-center gap-3.5">
                            <CompanyLogo class="size-11 shrink-0 rounded-sheet text-sm" :name="opportunity.company?.name || text('Company', 'Entreprise')" :src="opportunity.company?.image" />
                            <div class="min-w-0"><h2 class="flex flex-wrap items-center gap-x-1.5 text-[16px] leading-snug font-semibold break-words text-ink-deep">{{ opportunity.company?.name }}<VerifiedBadge v-if="opportunity.company?.verified" compact /></h2><p v-if="opportunity.company?.city?.name" class="mt-0.5 text-[14px] text-ink-deep/70">{{ opportunity.company.city.name }}</p></div>
                        </div>
                        <div class="mt-3 grid justify-items-start">
                            <Button v-if="companyUrl" :href="companyUrl" variant="quiet" size="sm" class="group"><span>{{ text('See all roles at', 'Voir toutes les offres chez') }} {{ opportunity.company.name }}</span><ArrowRight class="card-arrow" aria-hidden="true" /></Button>
                            <Button v-if="opportunity.company?.website" :href="opportunity.company.website" external target="_blank" rel="noopener noreferrer" variant="quiet" size="sm">{{ text('Visit employer website', 'Visiter le site de l’employeur') }}<ArrowUpRight aria-hidden="true" /></Button>
                        </div>
                        <p v-if="!opportunity.company?.user_id" :class="note" class="mt-2">{{ text(`This employer does not have a managed account on ${appName}.`, `Cet employeur n’a pas de compte géré sur ${appName}.`) }}</p>
                    </Card>
                    <section v-if="!review" class="rounded-sheet border border-rule px-6 py-4 max-[640px]:px-5">
                        <p class="text-[14px] leading-6 text-ink-deep/70">{{ text('A broken link, inaccurate details, or a suspicious role?', 'Un lien cassé, des informations inexactes ou une offre suspecte ?') }}</p>
                        <Button variant="quiet" size="sm" :aria-expanded="reportOpen" aria-controls="report-form" @click="reportOpen = !reportOpen">{{ text('Report an issue', 'Signaler un problème') }}</Button>
                        <form v-if="reportOpen" id="report-form" class="mt-2 mb-2 grid gap-3" @submit.prevent="submitReport">
                            <Field v-model="report.reason" as="select" :label="text('Issue', 'Problème')"><option value="closed">{{ text('Already closed', 'Déjà clôturée') }}</option><option value="broken_link">{{ text('Broken application link', 'Lien de candidature cassé') }}</option><option value="incorrect">{{ text('Incorrect information', 'Informations incorrectes') }}</option><option value="scam">{{ text('Suspicious listing', 'Offre suspecte') }}</option><option value="duplicate">{{ text('Duplicate', 'Doublon') }}</option><option value="other">{{ text('Other', 'Autre') }}</option></Field>
                            <Field v-model="report.details" as="textarea" :label="text('Details (optional)', 'Détails (facultatif)')" rows="3" maxlength="2000" />
                            <p v-for="(error, key) in report.errors" :key="key" class="text-[13px] text-red-700" role="alert">{{ error }}</p>
                            <Button type="submit" block :disabled="report.processing">{{ report.processing ? text('Sending…', 'Envoi…') : text('Send report', 'Envoyer le signalement') }}</Button>
                        </form>
                    </section>
                </aside>
            </div>
            <section v-if="relatedListings.length" class="mt-section" aria-labelledby="related-title">
                <h2 id="related-title" class="section-title mb-8 max-[768px]:mb-6">{{ text('More', 'D’autres') }} <span class="accent">{{ text('roles', 'offres') }}</span> {{ text('to explore', 'à découvrir') }}</h2>
                <div class="grid gap-6 min-[1024px]:grid-cols-2"><RoleCard v-for="item in relatedListings" :key="item.id" :opportunity="item" /></div>
            </section>
        </div>
    </div>
    <div v-if="applyBar && barVisible" class="on-light fixed inset-x-0 bottom-0 z-30 flex items-center gap-3 border-t border-rule bg-white px-4 pt-3 pb-[max(12px,env(safe-area-inset-bottom))] min-[1024px]:hidden">
        <Button v-if="opportunity.application" :href="route('applications.show', opportunity.application.id)" variant="secondary" class="min-w-0 grow">{{ text('Your application', 'Votre candidature') }}</Button>
        <Button v-else-if="!user" :href="`${publicPrefix}/register${nextQuery}`" class="min-w-0 grow">{{ text('Sign up to apply', 'S’inscrire pour postuler') }}</Button>
        <Button v-else-if="external && opportunity.application_url" :href="opportunity.application_url" external target="_blank" rel="noopener noreferrer" class="min-w-0 grow" @click="markOpened(opportunity)" @auxclick="markOpened(opportunity)">{{ text('Apply', 'Postuler') }}<ArrowUpRight aria-hidden="true" /></Button>
        <Button v-else-if="!external" :href="route('applications.create', opportunity.id)" class="min-w-0 grow">{{ text('Apply', 'Postuler') }}</Button>
        <Button v-else href="#application-options" external class="min-w-0 grow">{{ text('How to apply', 'Comment postuler') }}</Button>
        <Button :variant="saved ? 'primary' : 'secondary'" square class="shrink-0" :aria-pressed="saved" :aria-label="saved ? text('Saved role', 'Offre sauvegardée') : text('Save role', 'Sauvegarder l’offre')" @click="save"><Bookmark :fill="saved ? 'currentColor' : 'none'" aria-hidden="true" /></Button>
    </div>
</template>
