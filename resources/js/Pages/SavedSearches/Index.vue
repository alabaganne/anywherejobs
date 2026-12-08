<script setup>
import { h, ref } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Field from '@/Components/Ui/Field.vue';
import { useText } from '@/composables/useText';

const { text } = useText();

defineOptions({ layout: (_h, page) => h(AppShell, { active: 'saved-searches' }, () => page) });
const props = defineProps({ searches: Array, initialFilters: Object, initialBrowseUrl: String, deliveryEnabled: Boolean, timezones: Array, filterLabels: { type: Object, default: () => ({}) } });
const form = useForm({ name: '', filters: props.initialFilters || {}, frequency: 'off', timezone: 'Africa/Tunis', consent: false });
const editing = ref(null);
// Show the form when the user came here from the opportunities page.
const hasFilters = Object.keys(props.initialFilters || {}).length > 0 || usePage().url.includes('?');
const formatFilter = (filters) => Object.entries(filters || {}).map(([key, value]) => {
    const label = key === 'min_pay' && value != null && value !== '' ? Math.round(Number(value)) : value;
    return `${props.filterLabels[key] || key.replaceAll('_', ' ')}: ${Array.isArray(label) ? label.join(', ') : label}`;
}).join(' · ') || text('All active roles', 'Toutes les offres actives');
const save = () => {
    const options = { preserveScroll: true, onSuccess: () => { editing.value = null; form.reset(); } };
    editing.value ? form.put(route('saved-searches.update', editing.value), options) : form.post(route('saved-searches.store'), options);
};
const edit = (search) => {
    editing.value = search.id;
    form.name = search.name;
    form.filters = search.filters;
    form.frequency = search.frequency;
    form.timezone = search.timezone;
    form.consent = search.frequency !== 'off';
};
const pause = (search) => router.put(route('saved-searches.update', search.id), { ...search, frequency: 'off', consent: undefined }, { preserveScroll: true });
const removingId = ref(null);
const remove = (search) => router.delete(route('saved-searches.destroy', search.id), { preserveScroll: true, onFinish: () => { removingId.value = null; } });
</script>

<template>
    <div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
        <PageHeader :title="text('Saved searches', 'Recherches sauvegardées')" :description="text('Keep the filters you use most. Email alerts are optional and you can pause them at any time.', 'Gardez les filtres que vous utilisez le plus. Les alertes par e-mail sont facultatives et vous pouvez les suspendre à tout moment.')">
            <template #actions><Button variant="secondary" :href="route('app.opportunities.index')">{{ text('Browse roles', 'Parcourir les offres') }}</Button></template>
        </PageHeader>
        <Card v-if="!deliveryEnabled" tag="p" padding="sm" class="mb-6 text-[15px] text-ink-deep">{{ text('Email alerts are not switched on yet. Your alert choices will apply once they are.', 'Les alertes par e-mail ne sont pas encore activées. Vos choix s’appliqueront dès qu’elles le seront.') }}</Card>
        <div class="grid gap-6 items-start" :class="hasFilters || editing ? 'lg:grid-cols-[1fr_360px]' : ''">
            <section :aria-label="text('Your saved searches', 'Vos recherches sauvegardées')" class="space-y-4">
                <Card v-if="!searches.length">
                    <h2 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('No saved searches yet', 'Aucune recherche sauvegardée pour le moment') }}</h2>
                    <p class="text-ink-deep/70 text-[15px] mt-1.5 max-w-[520px]">{{ text('Open Roles, set your filters, then choose “Save this search and set alerts”. It will show up here.', 'Ouvrez les offres, réglez vos filtres, puis choisissez « Enregistrer cette recherche et activer les alertes ». Elle apparaîtra ici.') }}</p>
                    <Button :href="route('app.opportunities.index')" class="mt-5">{{ text('Set up a search', 'Créer une recherche') }}</Button>
                </Card>
                <Card v-for="search in searches" :key="search.id" tag="article" padding="sm">
                    <h2 class="text-[20px] leading-[1.3] font-bold text-ink-deep"><a :href="search.browse_url" class="hover:text-brand">{{ search.name }}</a></h2>
                    <p class="text-sm text-ink-deep/60 mt-1.5 break-words">{{ formatFilter(search.filters) }}</p>
                    <p class="text-sm mt-3">{{ search.frequency === 'off' ? text('Email alerts paused', 'Alertes par e-mail suspendues') : text(`${search.frequency === 'daily' ? 'Daily' : 'Weekly'} alerts, after 09:00 (${search.timezone})`, `Alertes ${search.frequency === 'daily' ? 'quotidiennes' : 'hebdomadaires'}, après 09:00 (${search.timezone})`) }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-rule">
                        <Button variant="quiet" size="sm" :href="search.browse_url" external>{{ text('View matches', 'Voir les résultats') }}</Button>
                        <Button variant="quiet" size="sm" @click="edit(search)">{{ text('Edit', 'Modifier') }}</Button>
                        <Button v-if="search.frequency !== 'off'" variant="quiet" size="sm" @click="pause(search)">{{ text('Pause emails', 'Suspendre les e-mails') }}</Button>
                        <Button variant="danger" size="sm" class="ml-auto" :aria-expanded="removingId === search.id" @click="removingId = search.id">{{ text('Remove', 'Retirer') }}</Button>
                    </div>
                    <div v-if="removingId === search.id" class="flex flex-wrap items-center gap-3 mt-4 rounded-sheet border border-red-200 bg-red-50 px-4 py-3 text-sm">
                        <p class="text-red-900 mr-auto" role="alert">{{ text('Remove this saved search? Its email alerts stop too.', 'Retirer cette recherche sauvegardée ? Ses alertes par e-mail s’arrêtent aussi.') }}</p>
                        <Button variant="quiet" size="sm" @click="removingId = null">{{ text('Cancel', 'Annuler') }}</Button>
                        <Button variant="danger" size="sm" @click="remove(search)">{{ text('Yes, remove', 'Oui, retirer') }}</Button>
                    </div>
                </Card>
            </section>
            <Card v-if="hasFilters || editing" tag="form" padding="sm" class="space-y-4 lg:sticky lg:top-20" @submit.prevent="save">
                <h2 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ editing ? text('Edit saved search', 'Modifier la recherche sauvegardée') : text('Save this search', 'Enregistrer cette recherche') }}</h2>
                <p class="text-xs text-ink-deep/60 break-words">{{ formatFilter(form.filters) }}</p>
                <p v-for="(error, key) in form.errors" :key="key" class="text-sm text-red-700" role="alert">{{ error }}</p>
                <Field v-model="form.name" :label="text('Search name', 'Nom de la recherche')" required maxlength="120" :placeholder="text('Remote design jobs', 'Emplois de design à distance')" />
                <Field v-model="form.frequency" as="select" :label="text('Email frequency', 'Fréquence des e-mails')"><option value="off">{{ text('No email alerts', 'Aucune alerte par e-mail') }}</option><option value="daily">{{ text('Daily', 'Chaque jour') }}</option><option value="weekly">{{ text('Weekly', 'Chaque semaine') }}</option></Field>
                <Field v-if="form.frequency !== 'off'" v-model="form.timezone" as="select" :label="text('Your timezone', 'Votre fuseau horaire')"><option v-for="timezone in timezones" :key="timezone" :value="timezone">{{ timezone }}</option></Field>
                <label v-if="form.frequency !== 'off'" class="flex items-start gap-2 text-sm"><Checkbox v-model="form.consent" required class="mt-0.5" /> {{ text('Email me matching roles at this frequency. I can unsubscribe from any alert.', 'Envoyez-moi par e-mail les offres correspondantes à cette fréquence. Je peux me désabonner de n’importe quelle alerte.') }}</label>
                <Button type="submit" block :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Save search', 'Enregistrer la recherche') }}</Button>
                <Button v-if="editing" variant="quiet" size="sm" @click="editing = null; form.reset()">{{ text('Cancel editing', 'Annuler la modification') }}</Button>
                <p class="text-xs text-ink-deep/60">{{ text('You get each role once across all your saved searches.', 'Vous recevez chaque offre une seule fois, toutes recherches confondues.') }}</p>
            </Card>
        </div>
    </div>
</template>
