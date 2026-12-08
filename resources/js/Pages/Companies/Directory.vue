<script setup>
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { ArrowRight, Building2, Search } from '@lucide/vue';
import PublicLayout from '@/Layouts/Public.vue';
import CompanyCard from '@/Components/Company/CompanyCard.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import ClosingBanner from '@/Components/Landing/ClosingBanner.vue';

defineOptions({ layout: PublicLayout });
const props = defineProps({ companies: Object, fields: { type: Array, default: () => [] }, filters: { type: Object, default: () => ({}) } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;

const search = ref(props.filters.search || '');
watch(() => props.filters.search, (value) => { search.value = value || ''; });
const visit = (changes) => {
    const query = { search: search.value.trim(), field: props.filters.field, show: props.filters.show, ...changes };
    router.get(`${prefix.value}/companies`, Object.fromEntries(Object.entries(query).filter(([key, value]) => value && !(key === 'show' && value === 'hiring'))), { preserveScroll: true, preserveState: true });
};
const total = computed(() => props.companies.total);
const filtered = computed(() => !!(props.filters.search || props.filters.field || props.filters.show === 'all'));
// The count line says what is being counted: the scope, the field and the search.
const summary = computed(() => {
    const one = total.value === 1;
    const field = props.fields.find((item) => item.id === props.filters.field)?.name;
    return [
        one ? text('company', 'entreprise') : text('companies', 'entreprises'),
        field ? text(`hiring in ${field}`, `${one ? 'recrute' : 'recrutent'} en ${field}`) : props.filters.show !== 'all' && text('hiring now', `${one ? 'recrute' : 'recrutent'} en ce moment`),
        props.filters.search && text(`matching “${props.filters.search}”`, `pour « ${props.filters.search} »`),
    ].filter(Boolean).join(' ');
});
const chip = 'chip focus-ring shrink-0 whitespace-nowrap max-[768px]:min-h-11';
const isCompany = computed(() => page.props.auth?.user?.userable_type === 'company');
</script>

<template>
    <div class="landing bg-ice">
        <PageHeader variant="board" title-id="companies-title" overlap :description="text(`Find an employer, read what it does and see every internship and job it has open on ${appName}.`, `Trouvez un employeur, découvrez ce qu’il fait et voyez tous les stages et emplois qu’il propose sur ${appName}.`)">
            <template #title>{{ text('Companies', 'Les entreprises') }} <span class="accent">{{ text('hiring now', 'qui recrutent') }}</span></template>
        </PageHeader>

        <div class="public-container hero-overlap pb-section">
            <Card padding="sm">
                <form class="flex gap-3 max-[480px]:flex-col" role="search" :action="`${prefix}/companies`" method="get" @submit.prevent="visit({})">
                    <label class="field flex-1 min-w-0">
                        <span class="sr-only">{{ text('Search companies', 'Rechercher une entreprise') }}</span>
                        <Search aria-hidden="true" />
                        <input v-model="search" name="search" type="search" maxlength="100" :placeholder="text('Company name or city', 'Nom de l’entreprise ou ville')" />
                    </label>
                    <Button type="submit" class="focus-ring">{{ text('Search', 'Rechercher') }}</Button>
                </form>
                <!-- Which companies first, then the fields they hire in. On phones the row scrolls sideways and fades at the edge. -->
                <div class="-mx-4 mt-3 flex items-center gap-2 overflow-x-auto py-1.5 pr-12 pl-4 [scrollbar-width:none] [mask-image:linear-gradient(to_right,#000_calc(100%-44px),transparent)] min-[640px]:mx-0 min-[640px]:flex-wrap min-[640px]:overflow-visible min-[640px]:px-0 min-[640px]:[mask-image:none]" role="group" :aria-label="text('Filter companies', 'Filtrer les entreprises')">
                    <button type="button" :class="[chip, { 'is-active': filters.show !== 'all' && !filters.field }]" :aria-pressed="filters.show !== 'all' && !filters.field" @click="visit({ show: 'hiring', field: undefined })">{{ text('Hiring now', 'Recrutent en ce moment') }}</button>
                    <button type="button" :class="[chip, { 'is-active': filters.show === 'all' }]" :aria-pressed="filters.show === 'all'" @click="visit({ show: 'all', field: undefined })">{{ text('All companies', 'Toutes les entreprises') }}</button>
                    <span v-if="fields.length" class="mx-1.5 h-6 w-px shrink-0 bg-ink-deep/20" aria-hidden="true"></span>
                    <button v-for="field in fields" :key="field.id" type="button" :class="[chip, { 'is-active': filters.field === field.id }]" :aria-pressed="filters.field === field.id" @click="visit({ field: field.id, show: undefined })">{{ field.name }}</button>
                </div>
            </Card>

            <section class="mt-10 max-[768px]:mt-8" aria-labelledby="companies-list-title">
                <h2 id="companies-list-title" class="sr-only">{{ text('Companies', 'Entreprises') }}</h2>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-x-6 gap-y-1" :class="!companies.data.length && 'sr-only'">
                    <p class="text-[15px] text-ink-deep/70 tabular-nums" aria-live="polite"><strong class="font-medium text-ink-deep">{{ total }}</strong> {{ summary }}</p>
                    <Link v-if="filtered && companies.data.length" :href="`${prefix}/companies`" class="landing-link link-draw focus-ring" preserve-scroll>{{ text('Clear filters', 'Effacer les filtres') }}</Link>
                </div>
                <div v-if="companies.data.length" class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,320px),1fr))] gap-6 max-[480px]:gap-4">
                    <CompanyCard v-for="company in companies.data" :key="company.id" :company="company" />
                </div>
                <div v-else class="panel flex flex-col items-center px-5 py-16 text-center max-[768px]:py-12">
                    <span class="icon-tile" aria-hidden="true"><Building2 class="size-6" /></span>
                    <h3 class="mt-5 text-[22px] font-medium text-ink-deep">{{ text('No companies found', 'Aucune entreprise trouvée') }}</h3>
                    <p class="mt-2 max-w-[46ch] text-ink-deep/70 text-pretty">{{ filtered ? text('Try another name or city, or clear the filters.', 'Essayez un autre nom ou une autre ville, ou effacez les filtres.') : text('Companies show up here when they have open roles.', 'Les entreprises apparaissent ici quand elles ont des offres ouvertes.') }}</p>
                    <Button v-if="filtered" :href="`${prefix}/companies`" variant="secondary" class="focus-ring mt-6">{{ text('Clear filters', 'Effacer les filtres') }}</Button>
                </div>
                <Pagination :meta="companies" />
            </section>
        </div>

        <ClosingBanner :title="text('Post a role for your company', 'Publiez une offre pour votre entreprise')" :body="text('Post internships and jobs, introduce your company and review applications in one place.', 'Publiez des stages et des emplois, présentez votre entreprise et examinez les candidatures au même endroit.')">
            <Button :href="isCompany ? route('opportunities.create') : `${prefix}/register?account=company`" variant="light" class="focus-ring">{{ isCompany ? text('Post a role', 'Publier une offre') : text('Create a company account', 'Créer un compte entreprise') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
        </ClosingBanner>
    </div>
</template>
