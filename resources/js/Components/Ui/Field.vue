<script setup>
import { computed, ref, useAttrs, useId } from 'vue';
import { Eye, EyeOff } from '@lucide/vue';
import { useText } from '@/composables/useText';

// The one labelled field: input, select (options in the slot) or textarea.
defineOptions({ inheritAttrs: false });
const props = defineProps({
	label: { type: String, default: '' },
	id: { type: String, default: null },
	as: { type: String, default: 'input' },
	type: { type: String, default: 'text' },
	error: { type: String, default: '' },
	hint: { type: String, default: '' },
	optional: { type: Boolean, default: false },
	icon: { type: [Object, Function], default: null },
});
const model = defineModel({ type: [String, Number, Array, null], default: '' });
const attrs = useAttrs();
const { text } = useText();
const uid = useId();
const fieldId = computed(() => props.id || attrs.name || uid);
const showPassword = ref(false);
const describedBy = computed(() => (props.error ? `${fieldId.value}-error` : props.hint ? `${fieldId.value}-hint` : undefined));
const rootAttrs = computed(() => ({ class: attrs.class, style: attrs.style }));
const controlAttrs = computed(() => {
	const { class: _c, style: _s, ...rest } = attrs;
	return rest;
});
</script>

<template>
	<div class="min-w-0" v-bind="rootAttrs">
		<label v-if="label" :for="fieldId" class="mb-2 block text-[14px] font-semibold text-ink-deep">
			{{ label }} <span v-if="optional" class="text-[13px] font-normal text-ink-deep/55">{{ text('(optional)', '(facultatif)') }}</span>
		</label>
		<div class="relative">
			<component :is="icon" v-if="icon" class="pointer-events-none absolute top-1/2 left-4 size-[18px] -translate-y-1/2 text-ink-deep/55" aria-hidden="true" />
			<select v-if="as === 'select'" v-bind="controlAttrs" :id="fieldId" v-model="model" class="fld" :class="{ 'pl-11': icon }" :aria-invalid="error ? 'true' : undefined" :aria-describedby="describedBy"><slot /></select>
			<textarea v-else-if="as === 'textarea'" v-bind="controlAttrs" :id="fieldId" v-model="model" class="fld" :aria-invalid="error ? 'true' : undefined" :aria-describedby="describedBy"></textarea>
			<input
				v-else
				v-bind="controlAttrs"
				:id="fieldId"
				v-model="model"
				:type="type === 'password' && showPassword ? 'text' : type"
				class="fld"
				:class="{ 'pr-12': type === 'password', 'pl-11': icon }"
				:aria-invalid="error ? 'true' : undefined"
				:aria-describedby="describedBy"
			/>
			<button
				v-if="type === 'password'"
				type="button"
				class="absolute top-1 right-1 flex size-10 items-center justify-center rounded-sheet text-ink-deep/60 transition-colors hover:bg-ice hover:text-ink-deep"
				:aria-label="showPassword ? text(`Hide ${label.toLowerCase()}`, `Masquer le champ « ${label} »`) : text(`Show ${label.toLowerCase()}`, `Afficher le champ « ${label} »`)"
				:aria-pressed="showPassword"
				:aria-controls="fieldId"
				@click="showPassword = !showPassword"
			>
				<component :is="showPassword ? EyeOff : Eye" class="size-[19px]" aria-hidden="true" />
			</button>
		</div>
		<p v-if="error" :id="`${fieldId}-error`" class="mt-2 text-[13px] leading-[1.6] text-red-700">{{ error }}</p>
		<p v-else-if="hint" :id="`${fieldId}-hint`" class="mt-2 text-[13px] leading-[1.6] text-ink-deep/60">{{ hint }}</p>
	</div>
</template>
