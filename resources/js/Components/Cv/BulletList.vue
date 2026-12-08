<script setup>
import { nextTick, ref } from 'vue';
import { Plus, X } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import { useText } from '@/composables/useText';

const { text } = useText();

// Bullet points edited one per box: Enter starts a new one, Backspace in an empty one removes it.
const items = defineModel({ type: Array, required: true });
const list = ref(null);

const focusAt = async (index) => {
	await nextTick();
	list.value?.querySelectorAll('textarea')[index]?.focus();
};
const set = (index, value) => {
	items.value = items.value.map((item, at) => (at === index ? value.replace(/\n/g, ' ') : item));
};
const insert = (index) => {
	items.value = [...items.value.slice(0, index), '', ...items.value.slice(index)];
	focusAt(index);
};
const remove = (index) => {
	items.value = items.value.filter((_, at) => at !== index);
	focusAt(Math.max(0, index - 1));
};
const keydown = (event, index) => {
	if (event.key === 'Enter') {
		event.preventDefault();
		insert(index + 1);
	} else if (event.key === 'Backspace' && !items.value[index]) {
		event.preventDefault();
		remove(index);
	}
};
</script>

<template>
	<div ref="list" class="grid gap-2">
		<div v-for="(item, index) in items" :key="index" class="group flex items-start gap-2">
			<span class="mt-[21px] size-1.5 shrink-0 rounded-full bg-ink-deep/45" aria-hidden="true" />
			<textarea
				:value="item"
				dir="auto"
				rows="1"
				class="fld !min-h-0 resize-none field-sizing-content"
				:aria-label="text(`Point ${index + 1}`, `Point ${index + 1}`)"
				@input="set(index, $event.target.value)"
				@keydown="keydown($event, index)"
			></textarea>
			<Button variant="quiet" size="sm" square class="shrink-0" :aria-label="text(`Remove point ${index + 1}`, `Retirer le point ${index + 1}`)" @click="remove(index)"><X aria-hidden="true" /></Button>
		</div>
		<Button variant="quiet" size="sm" class="justify-self-start" @click="insert(items.length)"><Plus aria-hidden="true" /> {{ text('Add a point', 'Ajouter un point') }}</Button>
	</div>
</template>
