<script setup>
import { ChevronRight } from '@lucide/vue';
import { computed, h, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Field from '@/Components/Ui/Field.vue';
import { useText } from '@/composables/useText';

defineOptions({ layout: (_h, page) => h(AppShell, { active: 'imports.sources' }, () => page) });
const props = defineProps({ source: { type: Object, default: null } });

const editing = computed(() => !!props.source);
const { text } = useText();
const settings = { employer_name: '', job_path_prefix: '', authoritative_employer: false, scope: 'all' };
const defaults = { key: '', name: '', provider: 'jsonld', url: '', allowed_domains: [], permission_status: 'pending', permission_notes: '', publication_mode: 'automatic', enabled: false, company_id: null, cadence_hours: 24, request_delay_ms: 1000, max_requests: 100 };
const form = useForm({
    ...Object.fromEntries(Object.keys(defaults).map((key) => [key, props.source?.[key] ?? defaults[key]])),
    settings: { ...settings, ...(props.source?.settings || {}) },
});
const domainText = ref((props.source?.allowed_domains || []).join(', '));

const submit = () => {
    form.allowed_domains = [...new Set(domainText.value.split(/[\s,]+/).map((part) => part.trim().toLowerCase()).filter(Boolean))];
    editing.value ? form.put(route('imports.sources.update', props.source.id)) : form.post(route('imports.sources.store'));
};
</script>

<template>
    <div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1080px] mx-auto">
        <PageHeader :title="editing ? text('Edit source', 'Modifier la source') : text('Add a source', 'Ajouter une source')">
            <template #before>
                <div class="mb-3 flex items-center gap-2 text-[13.5px] font-medium text-ink-deep/60 [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
                    <Link class="hover:text-brand" :href="route('imports.sources.index')">{{ text('Sources', 'Sources') }}</Link>
                    <ChevronRight aria-hidden="true" />
                    <span class="font-medium text-ink-deep/70">{{ editing ? source.name : text('New source', 'Nouvelle source') }}</span>
                </div>
            </template>
        </PageHeader>
        <div v-if="Object.keys(form.errors).length" class="mb-6 rounded-sheet bg-red-50 p-4 text-red-700" role="alert"><p v-for="(error, key) in form.errors" :key="key">{{ error }}</p></div>
        <Card tag="form" padding="none" @submit.prevent="submit">
            <div class="space-y-4 p-7 max-[680px]:p-5">
                <div class="grid gap-4 md:grid-cols-3">
                    <Field v-model="form.name" :label="text('Name', 'Nom')" required />
                    <Field v-model="form.key" :label="text('Stable source key', 'Clé de source stable')" required placeholder="company-greenhouse" />
                    <Field v-model="form.provider" as="select" :label="text('Provider', 'Fournisseur')">
                        <option value="jsonld">{{ text('Public pages with JSON-LD', 'Pages publiques avec JSON-LD') }}</option>
                        <option value="greenhouse">Greenhouse</option>
                        <option value="lever">Lever</option>
                        <option value="ashby">Ashby</option>
                        <option value="workable">Workable</option>
                        <option value="recruitee">Recruitee</option>
                        <option value="himalayas">Himalayas ({{ text('job leads', 'pistes d’emploi') }})</option>
                        <option value="remoteok">Remote OK ({{ text('job leads', 'pistes d’emploi') }})</option>
                        <option value="remotive">Remotive ({{ text('job leads', 'pistes d’emploi') }})</option>
                        <option value="wwr">We Work Remotely RSS ({{ text('job leads', 'pistes d’emploi') }})</option>
                        <option value="hn">Hacker News Who is hiring ({{ text('job leads', 'pistes d’emploi') }})</option>
                        <option value="pages">{{ text('Job pages linked from board posts (AI check)', 'Pages d’offres liées dans les messages des forums (vérifiées par l’IA)') }}</option>
                    </Field>
                    <Field v-model="form.url" class="md:col-span-2" type="url" :label="text('Feed, board API, or sitemap URL', 'URL du flux, de l’API du site d’offres ou du sitemap')" required />
                    <Field v-model="domainText" :label="text('Allowed domains', 'Domaines autorisés')" :required="form.provider !== 'pages'" :placeholder="form.provider === 'pages' ? text('Any site: the links in the posts', 'N’importe quel site : les liens des messages') : 'boards-api.greenhouse.io, example.com'" />
                    <Field v-model="form.permission_status" as="select" :label="text('Reuse permission', 'Autorisation de réutilisation')">
                        <option value="pending">{{ text('Pending review', 'En attente de vérification') }}</option>
                        <option value="approved">{{ text('Approved for the intended reuse', 'Approuvée pour la réutilisation prévue') }}</option>
                        <option value="revoked">{{ text('Revoked', 'Révoquée') }}</option>
                    </Field>
                    <Field v-model="form.publication_mode" as="select" :label="text('Publication', 'Publication')">
                        <option value="automatic">{{ text('Publish new roles, up to the daily limit', 'Publier les nouvelles offres, dans la limite quotidienne') }}</option>
                        <option value="leads">{{ text('Job leads only, never published', 'Pistes d’emploi seulement, jamais publiées') }}</option>
                    </Field>
                    <Field v-model.number="form.company_id" type="number" :label="text('Verified company ID, optional', 'ID de l’entreprise vérifiée, facultatif')" min="1" />
                    <Field v-model="form.permission_notes" as="textarea" class="md:col-span-3" :label="text('Permission evidence and review notes', 'Preuve d’autorisation et notes de vérification')" rows="3" :placeholder="text('Record the agreement, source URL, scope of reuse, and review date. Robots access alone does not grant republication rights.', 'Notez l’accord, l’URL de la source, l’étendue de la réutilisation et la date de vérification. L’accès autorisé aux robots ne donne pas à lui seul le droit de republier.')" />
                    <Field v-model.number="form.cadence_hours" type="number" :label="text('Cadence, hours', 'Fréquence, en heures')" min="1" max="168" required />
                    <Field v-model.number="form.request_delay_ms" type="number" :label="text('Delay between requests, milliseconds', 'Délai entre les requêtes, en millisecondes')" min="500" max="60000" required />
                    <Field v-model.number="form.max_requests" type="number" :label="text('Maximum requests per run', 'Nombre maximal de requêtes par exécution')" min="1" max="1000" required />
                    <Field v-model="form.settings.employer_name" :label="text('Employer name supplied by this board', 'Nom de l’employeur fourni par ce site d’offres')" />
                    <Field v-model="form.settings.job_path_prefix" :label="text('Job URL path prefix, optional', 'Préfixe du chemin des URL d’offres, facultatif')" placeholder="/careers/jobs/" />
                </div>
                <label class="flex items-start gap-2 text-sm"><Checkbox v-model="form.settings.authoritative_employer" class="mt-1" /> {{ text(`This is the employer's authoritative board. Confirmed closure takes precedence over aggregator copies.`, 'C’est le site d’offres officiel de l’employeur. Une fermeture confirmée prévaut sur les copies des agrégateurs.') }}</label>
                <label class="flex items-center gap-2 text-sm"><Checkbox v-model="form.enabled" /> {{ text('Enable scheduled imports once reuse permission is approved', 'Activer les imports planifiés une fois l’autorisation de réutilisation approuvée') }}</label>
            </div>
            <div class="flex items-center justify-end gap-2.5 border-t border-rule px-7 py-4 max-[680px]:px-5">
                <Button variant="secondary" :href="route('imports.sources.index')">{{ text('Cancel', 'Annuler') }}</Button>
                <Button type="submit" :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Add source', 'Ajouter la source') }}</Button>
            </div>
        </Card>
    </div>
</template>
