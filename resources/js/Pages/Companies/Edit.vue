<script setup>
import { ChevronRight } from '@lucide/vue';
import { computed, h, onBeforeUnmount, ref } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import Field from '@/Components/Ui/Field.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'companies' }, () => page),
});

const props = defineProps({
	company: { type: Object, default: null },
	cities: { type: Array, default: () => [] },
});

const icons = {
	chevron: ChevronRight,
};

const editing = computed(() => !!props.company);
const page = usePage();
const { text } = useText();

const form = useForm({
	name: props.company?.name || '',
	email: props.company?.email || '',
	phone_number: props.company?.phone_number || '',
	city_id: props.company?.city_id ?? props.company?.city?.id ?? null,
	website: props.company?.website || '',
	about: props.company?.about || '',
	country_code: props.company?.country_code || '',
	location: props.company?.location || '',
	logo: null,
});

// Imported employers have no account to hold a logo.
const canUploadLogo = computed(() => !editing.value || !!props.company.user_id);
const logoPreview = ref(props.company?.image || null);
const dropPreview = () => {
	if (logoPreview.value?.startsWith('blob:')) URL.revokeObjectURL(logoPreview.value);
};
const pickLogo = (event) => {
	const file = event.target.files?.[0] || null;
	dropPreview();
	form.logo = file;
	logoPreview.value = file ? URL.createObjectURL(file) : props.company?.image || null;
};
onBeforeUnmount(dropPreview);

const submit = () => {
	if (editing.value) {
		form.transform((data) => ({ ...data, _method: 'put' })).post(route('companies.update', props.company.id));
	} else {
		form.post(route('companies.store'));
	}
};

const destroy = () => {
	if (confirm(text('Delete this company and all of its roles? This cannot be undone.', 'Supprimer cette entreprise et toutes ses offres ? Cette action est irréversible.'))) {
		router.delete(route('companies.destroy', props.company.id));
	}
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[860px] mx-auto">
		<PageHeader :title="editing ? text('Edit company', 'Modifier l’entreprise') : text('Add a company', 'Ajouter une entreprise')">
			<template #before>
				<div class="mb-3 flex items-center gap-2 text-[13.5px] font-medium text-ink-deep/60 [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
					<Link class="hover:text-brand" :href="route('app.companies.index')">{{ text('Companies', 'Entreprises') }}</Link>
					<component :is="icons.chevron" aria-hidden="true" />
					<span class="font-medium text-ink-deep/70">{{ editing ? company.name : text('New company', 'Nouvelle entreprise') }}</span>
				</div>
			</template>
			<template #description>
				{{ text('This is what candidates see when they evaluate your roles.', 'Voici ce que les candidats voient lorsqu’ils consultent vos offres.') }}
				<span v-if="!editing" class="mt-2 block text-sm text-ink-deep/60">{{ text('We will email them a link to choose their password.', 'Nous leur enverrons par e-mail un lien pour choisir leur mot de passe.') }}</span>
			</template>
		</PageHeader>

		<Card tag="form" padding="none" @submit.prevent="submit">
			<div class="p-7 max-[680px]:p-5">
				<div v-if="canUploadLogo" class="mb-6 flex items-center gap-4 border-b border-rule pb-6">
					<img v-if="logoPreview" :src="logoPreview" alt="" class="size-16 shrink-0 rounded-sheet border border-rule bg-white object-contain">
					<CompanyLogo v-else class="size-16 rounded-sheet text-[22px]" :name="form.name || text('Company', 'Entreprise')" />
					<div class="min-w-0">
						<label class="mb-2 block text-[14px] font-semibold text-ink-deep" for="logo">{{ text('Logo', 'Logo') }}</label>
						<input id="logo" class="block w-full text-sm text-ink-deep/70 file:mr-3 file:cursor-pointer file:rounded-sheet file:border file:border-rule file:bg-white file:px-3.5 file:py-2 file:text-sm file:font-semibold file:text-ink-deep hover:file:border-brand" type="file" accept="image/*" @change="pickLogo">
						<p class="mt-1.5 text-[13px] text-ink-deep/60">{{ text('An image up to 2 MB. A new file replaces the current logo.', 'Une image de 2 Mo maximum. Un nouveau fichier remplace le logo actuel.') }}</p>
						<div v-if="form.errors.logo" class="mt-2 text-[13px] text-red-700">{{ form.errors.logo }}</div>
					</div>
				</div>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field id="name" v-model="form.name" :label="text('Company name', 'Nom de l’entreprise')" :error="form.errors.name" />
					<Field id="email" v-model="form.email" type="email" :label="text('Email', 'E-mail')" placeholder="careers@example.com" :error="form.errors.email" />
					<Field id="country_code" v-model="form.country_code" :label="text('Country code', 'Code pays')" maxlength="2" placeholder="TN, FR, US..." :error="form.errors.country_code" />
					<Field id="location" v-model="form.location" :label="text('City or location', 'Ville ou lieu')" :error="form.errors.location" />
					<Field id="phone_number" v-model="form.phone_number" type="tel" :label="text('Phone', 'Téléphone')" :error="form.errors.phone_number" />
					<Field id="city_id" v-model="form.city_id" as="select" :label="text('City', 'Ville')" :error="form.errors.city_id">
						<option :value="null">{{ text('Not specified', 'Non précisée') }}</option>
						<option v-for="city in cities" :key="city.id" :value="city.id">{{ city.name }}</option>
					</Field>
					<Field id="website" v-model="form.website" type="url" class="col-span-2 max-[560px]:col-span-1" :label="text('Website', 'Site web')" placeholder="https://example.com" :error="form.errors.website" />
					<Field id="about" v-model="form.about" as="textarea" class="col-span-2 max-[560px]:col-span-1" :label="text('About', 'À propos')" rows="8" :placeholder="text('What do you build, and what will interns work on?', 'Que construisez-vous, et sur quoi travailleront les stagiaires ?')" :error="form.errors.about" />
				</div>
			</div>
			<div class="flex items-center gap-2.5 border-t border-rule px-7 py-4 max-[680px]:px-5">
				<Button v-if="editing && page.props.auth?.user?.is_admin" variant="danger" @click="destroy">{{ text('Delete', 'Supprimer') }}</Button>
				<div class="flex-1"></div>
				<Button variant="secondary" :href="editing ? route('companies.show', company.id) : route('app.companies.index')">{{ text('Cancel', 'Annuler') }}</Button>
				<Button type="submit" :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Create company', 'Créer l’entreprise') }}</Button>
			</div>
		</Card>
	</div>
</template>
