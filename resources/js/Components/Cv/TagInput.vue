<script setup>
import { ref } from 'vue';
import { X } from '@lucide/vue';
import { useText } from '@/composables/useText';

const { text: tr } = useText();

// A list of short items edited as chips: Enter or a comma adds one, Backspace on an empty box removes the last.
const items = defineModel({ type: Array, required: true });
defineProps({ placeholder: { type: String, default: '' }, label: { type: String, required: true } });

const input = ref(null);
const draft = ref('');
const add = (values) => {
	const fresh = values.map((value) => value.trim()).filter((value) => value && !items.value.some((item) => item.toLowerCase() === value.toLowerCase()));
	if (fresh.length) items.value = [...items.value, ...fresh];
};
const commit = () => {
	add(draft.value.split(/[,،\n]/));
	draft.value = '';
};
const keydown = (event) => {
	if (event.key === 'Enter' || event.key === ',' || event.key === '،') {
		event.preventDefault();
		commit();
	} else if (event.key === 'Backspace' && !draft.value && items.value.length) {
		items.value = items.value.slice(0, -1);
	}
};
const paste = (event) => {
	const text = event.clipboardData?.getData('text') || '';
	if (!/[,،\n]/.test(text)) return;
	event.preventDefault();
	add(text.split(/[,،\n]/));
};
const remove = (index) => {
	items.value = items.value.filter((_, at) => at !== index);
	input.value?.focus();
};
</script>

<template>
	<div class="w-full flex flex-wrap items-center gap-1.5 rounded-sheet border border-ink-deep/45 bg-white p-2 cursor-text transition-colors hover:border-ink-deep/70 focus-within:border-brand" @click.self="input?.focus()">
		<span v-for="(item, index) in items" :key="`${item}-${index}`" class="inline-flex items-center gap-1 rounded-sheet bg-ice text-ink-deep text-[14px] font-semibold pl-2.5 pr-1 py-1" dir="auto">
			{{ item }}
			<button type="button" class="grid place-items-center size-5 rounded-sheet text-ink-deep/60 hover:bg-white hover:text-brand focus-visible:outline-2 focus-visible:outline-brand" :aria-label="tr(`Remove ${item}`, `Retirer ${item}`)" @click="remove(index)"><X class="size-3.5" aria-hidden="true" /></button>
		</span>
		<input
			ref="input"
			v-model="draft"
			dir="auto"
			class="flex-1 min-w-[140px] border-0 bg-transparent px-1.5 py-1 text-[15px] text-ink-deep outline-none focus:ring-0 placeholder:text-ink-deep/45"
			:placeholder="items.length ? tr('Add another…', 'Ajouter un autre…') : placeholder"
			:aria-label="label"
			@keydown="keydown"
			@paste="paste"
			@blur="commit"
		>
	</div>
</template>
