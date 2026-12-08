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
	layout: (_h, page) => h(AppShell, { active: 'fields' }, () => page),
});

const props = defineProps({
	field: { type: Object, default: null },
});

const icons = {
	chevron: ChevronRight,
};

const editing = computed(() => !!props.field);
const { text } = useText();

const form = useForm({
	name: props.field?.name || '',
});

const submit = () => {
	if (editing.value) {
		form.put(route('fields.update', props.field.id));
	} else {
		form.post(route('fields.store'));
	}
};

const destroy = () => {
	if (confirm(text('Delete this field? Internships and students referencing it may break.', 'Supprimer ce domaine ? Les stages et les candidats qui l’utilisent risquent de ne plus fonctionner.'))) {
		router.delete(route('fields.destroy', props.field.id));
	}
};
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[640px] mx-auto">
		<PageHeader :title="editing ? text('Edit field', 'Modifier le domaine') : text('Add a field of study', 'Ajouter un domaine d’études')">
			<template #before>
				<div class="mb-3 flex items-center gap-2 text-[13.5px] font-medium text-ink-deep/60 [&_svg]:size-3.5 [&_svg]:text-ink-deep/45">
					<Link class="hover:text-brand" :href="route('fields.index')">{{ text('Fields', 'Domaines') }}</Link>
					<component :is="icons.chevron" aria-hidden="true" />
					<span class="font-medium text-ink-deep/70">{{ editing ? field.name : text('New field', 'Nouveau domaine') }}</span>
				</div>
			</template>
		</PageHeader>

		<Card tag="form" padding="none" @submit.prevent="submit">
			<div class="p-7 max-[680px]:p-5">
				<Field id="name" v-model="form.name" :label="text('Name', 'Nom')" :placeholder="text('e.g. Computer Science', 'p. ex. Informatique')" :error="form.errors.name" />
			</div>
			<div class="flex items-center gap-2.5 border-t border-rule px-7 py-4 max-[680px]:px-5">
				<Button v-if="editing" variant="danger" @click="destroy">{{ text('Delete', 'Supprimer') }}</Button>
				<div class="flex-1"></div>
				<Button variant="secondary" :href="route('fields.index')">{{ text('Cancel', 'Annuler') }}</Button>
				<Button type="submit" :disabled="form.processing">{{ editing ? text('Save changes', 'Enregistrer les modifications') : text('Create field', 'Créer le domaine') }}</Button>
			</div>
		</Card>
	</div>
</template>
