<script setup>
import { ChevronRight } from '@lucide/vue';
import { computed, h } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Field from '@/Components/Ui/Field.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'candidates' }, () => page),
});

const props = defineProps({
	candidate: { type: Object, default: null },
	fields: { type: Array, default: () => [] },
	cities: { type: Array, default: () => [] },
});

const icons = {
	chevron: ChevronRight,
};
const editing = computed(() => !!props.candidate);
const { text } = useText();

const form = useForm({
	name: props.candidate?.name || '',
	email: props.candidate?.email || '',
	phone_number: props.candidate?.phone_number || '',
	city_id: props.candidate?.city_id ?? props.candidate?.city?.id ?? null,
	field_id: props.candidate?.field_id ?? props.candidate?.field?.id ?? null,
	about: props.candidate?.about || '',
	headline: props.candidate?.headline || '',
	experience_years: props.candidate?.experience_years ?? null,
	country_code: props.candidate?.country_code || '',
	location: props.candidate?.location || '',
});

const submit = () => editing.value ? form.put(route('candidates.update', props.candidate.id)) : form.post(route('candidates.store'));

const destroy = () => {
	if (confirm(text('Delete this candidate and everything attached to them? This cannot be undone.', 'Supprimer ce candidat et tout ce qui lui est lié ? Cette action est irréversible.'))) {
		router.delete(route('candidates.destroy', props.candidate.id));
	}
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[860px] mx-auto">
		<PageHeader :title="editing ? text('Edit candidate', 'Modifier le candidat') : text('Add a candidate', 'Ajouter un candidat')">
			<template #before>
				<div class="mb-3 flex items-center gap-2 text-[13.5px] font-medium text-ink-deep/60 [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
					<Link class="hover:text-brand" :href="route('candidates.index')">{{ text('Candidates', 'Candidats') }}</Link>
					<component :is="icons.chevron" aria-hidden="true" />
					<span class="font-medium text-ink-deep/70">{{ editing ? candidate.name : text('New candidate', 'Nouveau candidat') }}</span>
				</div>
			</template>
			<template v-if="!editing" #description>{{ text('They can use Forgot password to set their password.', 'Ils peuvent utiliser « Mot de passe oublié » pour définir leur mot de passe.') }}</template>
		</PageHeader>

		<Card tag="form" padding="none" @submit.prevent="submit">
			<div class="p-7 max-[680px]:p-5">
				<p v-if="Object.keys(form.errors).length" class="mb-4 text-sm font-semibold text-red-700" role="alert">{{ text('Please fix the fields below.', 'Veuillez corriger les champs ci-dessous.') }}</p>
				<div class="grid grid-cols-2 gap-4 max-[560px]:grid-cols-1">
					<Field v-model="form.headline" :label="text('Headline', 'Titre du profil')" maxlength="255" :error="form.errors.headline" />
					<Field v-model="form.country_code" :label="text('Country code', 'Code pays')" maxlength="2" placeholder="TN, FR, US..." :error="form.errors.country_code" />
					<Field v-model="form.location" :label="text('City or location', 'Ville ou lieu')" :error="form.errors.location" />
					<Field v-model.number="form.experience_years" type="number" :label="text('Years of experience', 'Années d’expérience')" min="0" max="80" :error="form.errors.experience_years" />
					<Field id="candidate-name" v-model="form.name" :label="text('Full name', 'Nom complet')" :error="form.errors.name" />
					<Field id="candidate-email" v-model="form.email" type="email" :label="text('Email', 'E-mail')" :error="form.errors.email" />
					<Field id="candidate-phone" v-model="form.phone_number" type="tel" :label="text('Phone', 'Téléphone')" :error="form.errors.phone_number" />
					<Field id="candidate-city" v-model="form.city_id" as="select" :label="text('City', 'Ville')" :error="form.errors.city_id">
						<option :value="null">-</option>
						<option v-for="city in cities" :key="city.id" :value="city.id">{{ city.name }}</option>
					</Field>
					<Field id="candidate-field" v-model="form.field_id" as="select" class="col-span-2 max-[560px]:col-span-1" :label="text('Field of work or study', 'Domaine de travail ou d’études')" :error="form.errors.field_id">
						<option :value="null">-</option>
						<option v-for="field in fields" :key="field.id" :value="field.id">{{ field.name }}</option>
					</Field>
					<Field id="candidate-about" v-model="form.about" as="textarea" class="col-span-2 max-[560px]:col-span-1" :label="text('About', 'À propos')" :error="form.errors.about" />
				</div>
			</div>
			<div class="flex items-center gap-2.5 border-t border-rule px-7 py-4 max-[680px]:px-5">
				<Button v-if="editing" variant="danger" @click="destroy">{{ text('Delete', 'Supprimer') }}</Button>
				<div class="flex-1"></div>
				<Button variant="secondary" :href="editing ? route('candidates.show', candidate.id) : route('candidates.index')">{{ text('Cancel', 'Annuler') }}</Button>
				<Button type="submit" :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Create candidate', 'Créer le candidat') }}</Button>
			</div>
		</Card>
	</div>
</template>
