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
	layout: (_h, page) => h(AppShell, { active: 'skills' }, () => page),
});

const props = defineProps({
	skill: { type: Object, default: null },
});

const icons = {
	chevron: ChevronRight,
};

const editing = computed(() => !!props.skill);
const { text } = useText();
const usage = computed(() => (props.skill?.opportunities_count || 0) + (props.skill?.candidates_count || 0));

const form = useForm({
	name: props.skill?.name || '',
});

const submit = () => {
	if (editing.value) {
		form.put(route('skills.update', props.skill.id));
	} else {
		form.post(route('skills.store'));
	}
};

const destroy = () => {
	const note = usage.value ? text(` It will be removed from ${usage.value} ${usage.value === 1 ? 'role or profile' : 'roles and profiles'}.`, ` Elle sera retirée de ${usage.value} ${usage.value === 1 ? 'offre ou profil' : 'offres et profils'}.`) : '';
	if (confirm(text('Delete this skill?', 'Supprimer cette compétence ?') + note)) {
		router.delete(route('skills.destroy', props.skill.id));
	}
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[640px] mx-auto">
		<PageHeader :title="editing ? text('Edit skill', 'Modifier la compétence') : text('Add a skill', 'Ajouter une compétence')">
			<template #before>
				<div class="mb-3 flex items-center gap-2 text-[13.5px] font-medium text-ink-deep/60 [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
					<Link class="hover:text-brand" :href="route('skills.index')">{{ text('Skills', 'Compétences') }}</Link>
					<component :is="icons.chevron" aria-hidden="true" />
					<span class="font-medium text-ink-deep/70">{{ editing ? skill.name : text('New skill', 'Nouvelle compétence') }}</span>
				</div>
			</template>
            <template v-if="editing" #description>{{ text(`Used by ${skill.opportunities_count} ${skill.opportunities_count === 1 ? 'role' : 'roles'} and ${skill.candidates_count} ${skill.candidates_count === 1 ? 'candidate' : 'candidates'}.`, `Utilisée par ${skill.opportunities_count} ${skill.opportunities_count > 1 ? 'offres' : 'offre'} et ${skill.candidates_count} ${skill.candidates_count > 1 ? 'candidats' : 'candidat'}.`) }}</template>
		</PageHeader>

		<Card tag="form" padding="none" @submit.prevent="submit">
			<div class="p-7 max-[680px]:p-5">
				<Field id="name" v-model="form.name" :label="text('Name', 'Nom')" maxlength="80" :placeholder="text('e.g. Laravel', 'p. ex. Laravel')" :error="form.errors.name" />
			</div>
			<div class="flex items-center gap-2.5 border-t border-rule px-7 py-4 max-[680px]:px-5">
				<Button v-if="editing" variant="danger" @click="destroy">{{ text('Delete', 'Supprimer') }}</Button>
				<div class="flex-1"></div>
				<Button variant="secondary" :href="route('skills.index')">{{ text('Cancel', 'Annuler') }}</Button>
				<Button type="submit" :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Create skill', 'Créer la compétence') }}</Button>
			</div>
		</Card>
	</div>
</template>
