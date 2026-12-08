<script setup>
import { Plus, Trash2 } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Field from '@/Components/Ui/Field.vue';
import { useText } from '@/composables/useText';

const props = defineProps({
	modelValue: { type: Array, default: () => [] },
	name: { type: String, required: true },
	title: { type: String, required: true },
	fields: { type: Array, required: true },
	addLabel: { type: String, required: true },
	errors: { type: Object, default: () => ({}) },
});
const emit = defineEmits(['update:modelValue']);
const { text } = useText();

const blank = () => Object.fromEntries(props.fields.map((field) => [field.key, field.type === 'checkbox' ? false : '']));
const add = () => emit('update:modelValue', [...props.modelValue, blank()]);
const remove = (index) => emit('update:modelValue', props.modelValue.filter((_, i) => i !== index));
const set = (index, key, value) => emit('update:modelValue', props.modelValue.map((row, i) => (i === index ? { ...row, [key]: value } : row)));
const error = (index, key) => props.errors[`${props.name}.${index}.${key}`];
</script>

<template>
	<div class="mt-7">
		<div class="flex items-center justify-between gap-3 mb-3">
			<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ title }}</h3>
			<Button variant="secondary" size="sm" @click="add"><Plus aria-hidden="true" /> {{ addLabel }}</Button>
		</div>
		<p v-if="!modelValue.length" class="text-sm text-ink-deep/70">{{ text('Nothing added yet.', 'Rien d’ajouté pour l’instant.') }}</p>
		<div v-for="(row, index) in modelValue" :key="index" class="rounded-sheet bg-ice p-4 mb-3">
			<div class="grid grid-cols-2 gap-3 max-[560px]:grid-cols-1">
				<template v-for="field in fields" :key="field.key">
					<label v-if="field.type === 'checkbox'" class="flex gap-2 items-center text-sm font-medium self-end pb-2">
						<Checkbox :model-value="!!row[field.key]" @update:model-value="set(index, field.key, $event)" /> {{ field.label }}
					</label>
					<Field
						v-else
						:label="field.label"
						:as="field.type === 'textarea' ? 'textarea' : 'input'"
						:rows="field.type === 'textarea' ? 3 : undefined"
						:type="field.type === 'textarea' ? undefined : field.type || 'text'"
						:model-value="row[field.key]"
						:placeholder="field.placeholder"
						:disabled="field.key === 'end' && row.current"
						:error="error(index, field.key)"
						:class="{ 'col-span-2 max-[560px]:col-span-1': field.wide }"
						@update:model-value="set(index, field.key, $event)"
					/>
				</template>
			</div>
			<div class="flex justify-end mt-3">
				<Button variant="danger" size="sm" @click="remove(index)"><Trash2 aria-hidden="true" /> {{ text('Remove', 'Retirer') }}</Button>
			</div>
		</div>
	</div>
</template>
