<script>
import opportunityLayout from '@/Layouts/opportunityLayout';
export default { layout: opportunityLayout };
</script>
<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Bell, ChevronDown, Search, SearchX, X } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import RoleCard from '@/Components/Opportunity/RoleCard.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import { isAppPath } from '@/utils/url';
const props = defineProps({ opportunities: Object, fields: Array, skills: { type: Array, default: () => [] }, countries: Array, filters: { type: Object, default: () => ({}) }, category: String, categoryLabel: String, counts: { type: Object, default: () => ({ open: 0, archived: 0 }) } });
const page = usePage();
const guest = computed(() => !page.props.auth?.user);
const fr = computed(() => page.props.locale === 'fr');
const inApp = computed(() => isAppPath(page.url));
const prefix = computed(() => inApp.value ? '/app' : fr.value ? '/fr' : '');
const publicPrefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const number = (value) => new Intl.NumberFormat(fr.value ? 'fr-FR' : 'en-US').format(value || 0);
// `short` is the tab label on narrow phones, where the long one would not fit.
const categories = computed(() => [{ key: '', label: text('All roles', 'Toutes les offres'), short: text('All roles', 'Toutes') }, { key: 'internships', label: text('Internships', 'Stages') }, { key: 'jobs', label: text('Jobs', 'Emplois') }]);
const heading = computed(() => props.category ? categories.value.find((item) => item.key === props.category)?.label : text('Jobs and internships', 'Emplois et stages'));
// The public hero shows the last word in cobalt.
const headingParts = computed(() => props.category ? ['', heading.value] : [text('Jobs and', 'Emplois et'), text('internships', 'stages')]);
const action = computed(() => `${prefix.value}/opportunities${props.category ? `/${props.category}` : ''}`);
const savedSearchUrl = computed(() => '/app/saved-searches?' + new URLSearchParams(Object.entries(props.filters).flatMap(([key, value]) => Array.isArray(value) ? value.map((item) => [`${key}[]`, item]) : [[key, value]])).toString() + (props.category ? `&category=${props.category}` : ''));

const listKeys = ['fields', 'skills', 'cities', 'companies'];
const formKeys = ['search', 'kind', 'country', 'work_type', 'seniority', 'posted_within', 'fields', 'skills'];
const first = (value) => String((Array.isArray(value) ? value[0] : value) ?? '');
const isOn = (value) => [true, 1, '1', 'true'].includes(value);
function toForm(filters) {
    const values = Object.fromEntries(formKeys.map((key) => [key, first(filters[key])]));
    values.fields = [filters.fields ?? filters.field ?? []].flat().map(String);
    values.skills = [filters.skills ?? []].flat().map(String);
    return values;
}
const form = reactive(toForm(props.filters));
watch(() => props.filters, (filters) => Object.assign(form, toForm(filters)));
// Filters without a control here (older links and saved searches) keep applying and show as chips.
const extra = computed(() => Object.fromEntries(Object.entries(props.filters).filter(([key]) => ![...formKeys, 'field', 'page'].includes(key))));
const panel = ref('');
// The list dims while new results load.
const loading = ref(false);
// One look for every filter control: off, and on once it filters the list.
const filter = 'inline-flex h-11 shrink-0 items-center gap-2 rounded-sheet border text-[14px] whitespace-nowrap transition-colors duration-180';
const filterOn = 'border-brand bg-ice text-brand';
const filterOff = 'border-rule bg-white text-ink-deep hover:border-brand';
const pick = 'inline-flex min-h-10 cursor-pointer items-center gap-2 rounded-sheet border px-3 py-1.5 text-[14px] transition-colors duration-180 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-brand max-[768px]:min-h-11';
const toggle = (name) => panel.value = panel.value === name ? '' : name;
const skillSearch = ref('');
const allSkills = ref(false);

const option = (value, en, french = en) => ({ value, label: text(en, french) });
const counted = (items, key) => (items || []).filter((item) => item.opportunities_count || [form[key]].flat().includes(String(item.id))).map((item) => ({ value: String(item.id), label: item.name, count: item.opportunities_count }));
const options = computed(() => ({
    kind: [option('internship', 'Internships', 'Stages'), option('job', 'Jobs', 'Emplois')],
    country: (props.countries || []).map((country) => ({ value: country.code, label: country.name })),
    work_type: [option('onsite', 'Onsite', 'Sur site'), option('hybrid', 'Hybrid', 'Hybride'), option('remote', 'Remote', 'À distance')],
    seniority: [option('entry', 'Entry level', 'Débutant'), option('graduate', 'Graduate', 'Jeune diplômé'), option('mid', 'Mid level', 'Confirmé'), option('senior', 'Senior'), option('lead', 'Lead', 'Responsable'), option('executive', 'Executive', 'Direction')],
    posted_within: [option('1', 'Last 24 hours', 'Dernières 24 heures'), option('7', 'Last 7 days', '7 derniers jours'), option('30', 'Last 30 days', '30 derniers jours')],
    employment_type: [option('FULL_TIME', 'Full time', 'Temps plein'), option('PART_TIME', 'Part time', 'Temps partiel'), option('CONTRACTOR', 'Contract / freelance', 'Contrat / freelance'), option('TEMPORARY', 'Temporary', 'Temporaire')],
    fields: counted(props.fields, 'fields'),
    skills: counted(props.skills, 'skills'),
    // Older links and saved searches can still carry these; they show as chips.
    compensation_status: [option('paid', 'Paid', 'Rémunéré'), option('unpaid', 'Unpaid', 'Non rémunéré'), option('unspecified', 'Pay not specified', 'Rémunération non précisée')],
    program_type: [option('pfe', 'PFE'), option('summer', 'Summer internship', 'Stage d’été'), option('apprenticeship', 'Apprenticeship', 'Alternance')],
}));
const quickFilters = computed(() => [
    { key: 'kind', label: text('Type', 'Type'), any: text('All types', 'Tous les types'), show: !['internships', 'jobs'].includes(props.category) },
    { key: 'country', label: text('Country', 'Pays'), any: text('Any country', 'Tous les pays') },
    { key: 'work_type', label: text('Work mode', 'Mode de travail'), any: text('Any work mode', 'Tous les modes') },
    { key: 'seniority', label: text('Experience', 'Expérience'), any: text('Any experience', 'Tous les niveaux') },
    { key: 'posted_within', label: text('Posted', 'Publication'), any: text('Any date', 'Toutes les dates') },
].filter((item) => item.show !== false && options.value[item.key].length));
const fieldsLabel = computed(() => form.fields.length > 1 ? text(`${form.fields.length} fields`, `${form.fields.length} domaines`) : form.fields.length ? optionLabel('fields', form.fields[0]) : text('Any field', 'Tous les domaines'));
const skillsLabel = computed(() => form.skills.length > 1 ? text(`${form.skills.length} skills`, `${form.skills.length} compétences`) : form.skills.length ? optionLabel('skills', form.skills[0]) : text('Any skill', 'Toutes les compétences'));
// Picked skills first, then the most used. A search looks through all of them.
const skillChoices = computed(() => {
    const words = skillSearch.value.trim().toLowerCase();
    const list = [...options.value.skills].sort((a, b) => form.skills.includes(b.value) - form.skills.includes(a.value));
    const found = words ? list.filter((item) => item.label.toLowerCase().includes(words)) : list;
    return words || allSkills.value ? found : found.slice(0, Math.max(24, form.skills.length));
});

const units = computed(() => ({ hour: text('hour', 'heure'), day: text('day', 'jour'), week: text('week', 'semaine'), month: text('month', 'mois'), year: text('year', 'an') }));
const languages = { en: 'English', fr: 'Français', ar: 'العربية' };
const date = (value) => new Date(value).toLocaleDateString(fr.value ? 'fr-FR' : 'en-GB', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'UTC' });
const optionLabel = (key, value) => options.value[key].find((item) => item.value === value)?.label
    ?? (key === 'posted_within' ? text(`Last ${value} days`, `${value} derniers jours`) : value);
const chips = computed(() => {
    const applied = toForm(props.filters);
    const f = props.filters;
    // Filters already visible as controls don't need a chip.
    const shown = ['fields', ...quickFilters.value.map((item) => item.key)];
    const list = Object.keys(options.value).filter((key) => !['fields', 'skills'].includes(key) && first(f[key]) && !shown.includes(key)).map((key) => ({ keys: [key], label: optionLabel(key, first(f[key])) }));
    for (const [key, en, french] of [['cities', 'City', 'Ville'], ['companies', 'Employer', 'Employeur']]) {
        const count = [f[key] ?? []].flat().length;
        if (count) list.push({ keys: [key], label: count > 1 ? `${text(en, french)} (${count})` : text(en, french) });
    }
    // The field and skill buttons only name one choice, so list each one when several are picked.
    if (applied.fields.length > 1 && panel.value !== 'fields') list.unshift(...applied.fields.map((value) => ({ keys: [`fields-${value}`], label: optionLabel('fields', value), changes: { fields: applied.fields.filter((item) => item !== value) } })));
    if (applied.skills.length > 1 && panel.value !== 'skills') list.push(...applied.skills.map((value) => ({ keys: [`skills-${value}`], label: optionLabel('skills', value), changes: { skills: applied.skills.filter((item) => item !== value) } })));
    if (f.min_pay != null) list.push({ keys: ['min_pay', 'currency', 'pay_unit'], label: `${text('Pay from', 'À partir de')} ${f.min_pay} ${f.currency || ''}${f.pay_unit ? ` / ${units.value[f.pay_unit] || f.pay_unit}` : ''}` });
    if (f.language) list.push({ keys: ['language'], label: `${text('Listing in', 'Offre en')} ${languages[f.language] || f.language}` });
    if (f.duration_max) list.push({ keys: ['duration_max'], label: text(`Up to ${f.duration_max} weeks`, `${f.duration_max} semaines max.`) });
    if (f.start_after) list.push({ keys: ['start_after'], label: `${text('Starts from', 'Début dès le')} ${date(f.start_after)}` });
    if (['students', 'professionals'].includes(f.audience)) list.push({ keys: ['audience'], label: f.audience === 'students' ? text('For students', 'Pour les étudiants') : text('For professionals', 'Pour les professionnels') });
    if (isOn(f.remote_from_tunisia)) list.push({ keys: ['remote_from_tunisia', 'include_unknown_remote'], label: text('Remote from Tunisia', 'À distance depuis la Tunisie') });
    if (isOn(f.worldwide)) list.push({ keys: ['worldwide'], label: text('Open worldwide', 'Ouvert au monde entier') });
    if (isOn(f.relocation)) list.push({ keys: ['relocation'], label: text('With relocation', 'Avec mobilité') });
    return list;
});
const hasFilters = computed(() => Object.keys(props.filters).some((key) => key !== 'page'));
const total = computed(() => props.opportunities.meta?.total || 0);

function apply(changes = {}) {
    const query = new URLSearchParams();
    for (const [key, value] of Object.entries({ ...extra.value, ...form, ...changes })) {
        for (const item of [value].flat()) {
            const clean = item === true ? '1' : item === false ? '' : String(item ?? '').trim();
            if (clean) query.append(listKeys.includes(key) ? `${key}[]` : key, clean);
        }
    }
    router.get(`${action.value}${query.size ? `?${query}` : ''}`, {}, { preserveScroll: true, preserveState: true, onStart: () => loading.value = true, onFinish: () => loading.value = false });
}
const remove = (chip) => apply(chip.changes ?? Object.fromEntries(chip.keys.map((key) => [key, ''])));
</script>
<template>
    <PageHeader variant="board" v-if="!inApp" title-id="opportunities-title" overlap :description="page.props.seo?.description">
        <template #title>{{ headingParts[0] }} <span class="accent">{{ headingParts[1] }}</span></template>
    </PageHeader>
    <div v-else class="public-container pt-10"><PageHeader :title="heading" /></div>
    <div :class="inApp ? 'pb-8' : 'bg-ice pb-section'">
        <div class="public-container" :class="inApp ? 'pt-6' : 'hero-overlap'">
            <Card>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-x-6 gap-y-3 border-b border-rule pb-5 max-[768px]:mb-4 max-[768px]:pb-4">
                    <nav class="-m-1 flex max-w-[calc(100%+0.5rem)] gap-2 overflow-x-auto p-1 [scrollbar-width:none]" :aria-label="text('Role categories', 'Catégories d’offres')">
                        <Link v-for="item in categories" :key="item.key" :href="`${prefix}/opportunities${item.key ? `/${item.key}` : ''}`" class="focus-ring inline-flex min-h-11 shrink-0 items-center rounded-sheet px-5 text-[13.5px] font-semibold whitespace-nowrap transition-colors duration-180 max-[480px]:px-3 max-[480px]:text-[12.5px]" :class="(category || '') === item.key ? 'bg-brand text-white' : 'text-ink-deep hover:bg-ice hover:text-brand'" :aria-current="(category || '') === item.key ? 'page' : undefined"><span :class="item.short && 'max-[480px]:hidden'">{{ item.label }}</span><span v-if="item.short" class="min-[481px]:hidden">{{ item.short }}</span></Link>
                    </nav>
                    <p class="flex flex-wrap gap-x-5 gap-y-1 text-[14px] text-ink-deep/70 tabular-nums"><span><strong class="font-semibold text-ink-deep">{{ number(counts.open) }}</strong> {{ text('open now', 'ouvertes') }}</span><span :title="text(`Closed listings and listings posted more than ${counts.days || 60} days ago`, `Offres fermées ou publiées il y a plus de ${counts.days || 60} jours`)"><strong class="font-semibold text-ink-deep">{{ number(counts.archived) }}</strong> {{ text('older ones archived', 'anciennes archivées') }}</span></p>
                </div>
                <form :action="action" method="get" role="search" @submit.prevent="apply()">
                    <div class="flex gap-3 max-[480px]:flex-col">
                        <label class="field min-w-0 flex-1"><span class="sr-only">{{ text('Search title, employer, or description', 'Rechercher par titre, entreprise ou description') }}</span><Search aria-hidden="true" /><input v-model="form.search" name="search" type="search" maxlength="150" :placeholder="text('Role, company, or keyword', 'Poste, entreprise ou mot-clé')" /></label>
                        <Button type="submit" :disabled="loading">{{ text('Search', 'Rechercher') }}</Button>
                    </div>
                    <!-- One row of filters: it scrolls sideways on phones and wraps from 640px. -->
                    <div class="relative -mx-4 mt-3 flex items-center gap-2 overflow-x-auto py-1 pr-12 pl-4 min-[640px]:gap-x-1.5 [mask-image:linear-gradient(to_right,#000_calc(100%-44px),transparent)] [scrollbar-width:none] min-[640px]:mx-0 min-[640px]:flex-wrap min-[640px]:overflow-visible min-[640px]:px-0 min-[640px]:[mask-image:none]">
                        <button v-if="options.fields.length" type="button" :class="[filter, panel === 'fields' || form.fields.length ? filterOn : filterOff]" class="pr-2.5 pl-3.5" :aria-expanded="panel === 'fields'" aria-controls="field-filters" @click="toggle('fields')"><span class="sr-only">{{ text('Field', 'Domaine') }}: </span>{{ fieldsLabel }}<ChevronDown class="size-4 transition-transform duration-200 ease-out-expo motion-reduce:transition-none" :class="panel === 'fields' && 'rotate-180'" aria-hidden="true" /></button>
                        <button v-if="options.skills.length" type="button" :class="[filter, panel === 'skills' || form.skills.length ? filterOn : filterOff]" class="pr-2.5 pl-3.5" :aria-expanded="panel === 'skills'" aria-controls="skill-filters" @click="toggle('skills')"><span class="sr-only">{{ text('Skills', 'Compétences') }}: </span>{{ skillsLabel }}<ChevronDown class="size-4 transition-transform duration-200 ease-out-expo motion-reduce:transition-none" :class="panel === 'skills' && 'rotate-180'" aria-hidden="true" /></button>
                        <label v-for="item in quickFilters" :key="item.key" class="shrink-0"><span class="sr-only">{{ item.label }}</span><select v-model="form[item.key]" :name="listKeys.includes(item.key) ? `${item.key}[]` : item.key" class="h-11 max-w-full cursor-pointer rounded-sheet pr-8 pl-3.5 text-[14px] transition-colors duration-180" :class="form[item.key] ? filterOn : filterOff" @change="apply()"><option value="">{{ item.any }}</option><option v-for="choice in options[item.key]" :key="choice.value" :value="choice.value">{{ choice.label }}</option></select></label>
                        <Button v-if="hasFilters" :href="action" preserve-scroll variant="quiet" size="sm" class="shrink-0 max-[640px]:order-first">{{ text('Clear all', 'Tout effacer') }}</Button>
                    </div>
                    <div v-show="panel === 'fields'" id="field-filters" role="group" aria-labelledby="field-filters-label" class="mt-4 rounded-sheet bg-ice p-5 max-[768px]:p-4">
                        <div class="flex items-center justify-between gap-3"><p id="field-filters-label" class="text-[15px] font-semibold text-ink-deep">{{ text('Field', 'Domaine') }} <span class="font-normal text-ink-deep/70">{{ text('· pick one or more', '· un ou plusieurs') }}</span></p><Button v-if="form.fields.length" variant="quiet" size="sm" @click="apply({ fields: [] })">{{ text('Clear', 'Effacer') }}</Button></div>
                        <div class="mt-3 flex flex-wrap gap-2"><label v-for="choice in options.fields" :key="choice.value" :class="[pick, form.fields.includes(choice.value) ? filterOn : filterOff]"><Checkbox v-model="form.fields" name="fields[]" :value="choice.value" @change="apply()" />{{ choice.label }}<span class="text-[13px] text-ink-deep/60 tabular-nums">{{ choice.count }}</span></label></div>
                    </div>
                    <div v-show="panel === 'skills'" id="skill-filters" role="group" aria-labelledby="skill-filters-label" class="mt-4 rounded-sheet bg-ice p-5 max-[768px]:p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3"><p id="skill-filters-label" class="text-[15px] font-semibold text-ink-deep">{{ text('Skills', 'Compétences') }} <span class="font-normal text-ink-deep/70">{{ text('· roles that ask for any of them', '· offres qui demandent au moins l’une d’elles') }}</span></p><Button v-if="form.skills.length" variant="quiet" size="sm" @click="apply({ skills: [] })">{{ text('Clear', 'Effacer') }}</Button></div>
                        <label class="field mt-3 max-w-sm"><span class="sr-only">{{ text('Find a skill', 'Chercher une compétence') }}</span><Search aria-hidden="true" /><input v-model="skillSearch" type="search" :placeholder="text('Find a skill', 'Chercher une compétence')" @keydown.enter.prevent /></label>
                        <div class="mt-3 flex flex-wrap gap-2"><label v-for="choice in skillChoices" :key="choice.value" :class="[pick, form.skills.includes(choice.value) ? filterOn : filterOff]"><Checkbox v-model="form.skills" name="skills[]" :value="choice.value" @change="apply()" />{{ choice.label }}<span class="text-[13px] text-ink-deep/60 tabular-nums">{{ choice.count }}</span></label></div>
                        <p v-if="!skillChoices.length" class="mt-3 text-[14px] text-ink-deep/70">{{ text('No skill matches that search.', 'Aucune compétence ne correspond.') }}</p>
                        <Button v-else-if="!skillSearch.trim() && options.skills.length > skillChoices.length" variant="quiet" size="sm" class="mt-1" @click="allSkills = true">{{ text(`Show all ${options.skills.length} skills`, `Voir les ${options.skills.length} compétences`) }}</Button>
                    </div>
                </form>
            </Card>
            <div v-if="chips.length" class="mt-4 flex flex-wrap items-center gap-2">
                <button v-for="chip in chips" :key="chip.keys[0]" type="button" class="group focus-ring inline-flex min-h-10 items-center gap-1.5 rounded-sheet border border-rule bg-white py-1.5 pr-2 pl-3 text-[14px] text-ink-deep transition-colors duration-180 hover:border-brand hover:text-brand max-[768px]:min-h-11" :aria-label="text(`Remove filter: ${chip.label}`, `Retirer le filtre : ${chip.label}`)" @click="remove(chip)">{{ chip.label }}<X class="size-3.5 text-ink-deep/45 transition-colors duration-180 group-hover:text-brand" aria-hidden="true" /></button>
            </div>
            <section id="results" class="@container mt-10 scroll-mt-24 max-[768px]:mt-7" :aria-label="text('Search results', 'Résultats de recherche')" :aria-busy="loading">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-x-5 gap-y-1 text-[15px] text-ink-deep/70 max-[768px]:mb-3">
                    <p role="status" class="tabular-nums"><strong class="font-semibold text-ink-deep">{{ number(total) }}</strong> {{ total === 1 ? text('role', 'offre') : text('roles', 'offres') }}</p>
                    <Button v-if="guest || page.props.auth.user.is_candidate" :href="guest ? `${publicPrefix}/login` : savedSearchUrl" variant="quiet" size="sm"><Bell aria-hidden="true" />{{ text('Save search and get alerts', 'Sauvegarder et recevoir des alertes') }}</Button>
                </div>
                <div v-if="opportunities.data?.length" class="grid grid-cols-1 gap-6 transition-opacity duration-200 motion-reduce:transition-none @3xl:grid-cols-2 max-[768px]:gap-4" :class="loading && 'opacity-55'"><RoleCard v-for="opportunity in opportunities.data" :key="opportunity.id" :opportunity="opportunity" /></div>
                <div v-else class="panel grid justify-items-center px-6 py-14 text-center max-[768px]:py-10">
                    <span class="icon-tile"><SearchX :size="22" aria-hidden="true" /></span>
                    <h2 class="mt-5 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('No roles match these filters.', 'Aucune offre ne correspond à ces filtres.') }}</h2>
                    <p class="mt-2 max-w-[420px] text-ink-deep/70 text-pretty">{{ text('Try removing a filter or using a broader keyword.', 'Essayez de retirer un filtre ou d’utiliser un mot-clé plus large.') }}</p>
                    <Button :href="hasFilters ? action : `${prefix}/opportunities`" variant="secondary" class="mt-6">{{ hasFilters ? text('Clear filters', 'Effacer les filtres') : text('Browse all roles', 'Voir toutes les offres') }}</Button>
                </div>
                <Pagination :meta="opportunities.meta" />
            </section>
        </div>
    </div>
</template>
