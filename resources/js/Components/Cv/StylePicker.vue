<script setup>
import { Check } from '@lucide/vue';
import CvPreview from '@/Components/Cv/CvPreview.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { useText } from '@/composables/useText';

const { text } = useText();

// Theme, accent, type and paper for a CV, with live thumbnails of the candidate's own CV.
const style = defineModel({ type: Object, required: true });
defineProps({
	themes: { type: Object, required: true },
	cv: { type: Object, required: true },
	locale: { type: String, default: 'en' },
});
const set = (key, value) => { style.value = { ...style.value, [key]: value }; };
const legend = 'block text-[14px] font-semibold text-ink-deep mb-2.5';
</script>

<template>
	<div class="grid gap-8">
		<fieldset>
			<legend :class="legend">{{ text('Theme', 'Thème') }}</legend>
			<div class="grid grid-cols-2 gap-3 @2xl:grid-cols-3">
				<label v-for="theme in themes.templates" :key="theme.id" class="relative cursor-pointer rounded-sheet border-[1.5px] p-2 transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-brand" :class="style.template === theme.id ? 'border-brand bg-ice' : 'border-rule bg-white hover:border-ink-deep/45'">
					<input type="radio" class="sr-only" name="cv-template" :value="theme.id" :checked="style.template === theme.id" @change="set('template', theme.id)">
					<div class="rounded-sheet overflow-hidden border border-rule">
						<CvPreview :cv="cv" :style-options="{ ...style, template: theme.id }" :locale="locale" thumbnail />
					</div>
					<span v-if="style.template === theme.id" class="absolute top-3.5 right-3.5 grid place-items-center size-6 rounded-full bg-brand text-white"><Check class="size-3.5" aria-hidden="true" /></span>
					<span class="block px-1 pt-2.5 text-[14px] font-semibold text-ink-deep">{{ theme.name }} <span class="font-normal text-ink-deep/60">· {{ theme.family }}</span></span>
					<span class="block px-1 pb-1 text-[13px] text-ink-deep/60 leading-5">{{ theme.desc }}</span>
					<Tag v-if="!theme.ats_safe" tone="warning" class="mx-1 mb-1">{{ text('Less ATS-friendly', 'Moins adapté aux ATS') }}</Tag>
				</label>
			</div>
		</fieldset>

		<fieldset>
			<legend :class="legend">{{ text('Accent colour', 'Couleur d’accent') }}</legend>
			<div class="flex flex-wrap gap-2.5">
				<label v-for="accent in themes.accents" :key="accent.id" class="cursor-pointer rounded-full p-1 border-2 transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-brand" :class="style.accent === accent.id ? 'border-ink-deep' : 'border-transparent hover:border-rule'" :title="accent.name">
					<input type="radio" class="sr-only" name="cv-accent" :value="accent.id" :checked="style.accent === accent.id" @change="set('accent', accent.id)">
					<span class="block size-8 rounded-full" :style="{ background: accent.value }" aria-hidden="true" />
					<span class="sr-only">{{ accent.name }}</span>
				</label>
			</div>
		</fieldset>

		<div class="grid gap-8">
			<fieldset>
				<legend :class="legend">{{ text('Type', 'Police') }}</legend>
				<div class="grid grid-flow-col auto-cols-fr rounded-sheet bg-ice p-1 text-[14px] font-semibold">
					<label v-for="font in themes.fonts" :key="font.id" class="cursor-pointer rounded-sheet px-3 py-2 text-center transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-brand" :class="style.font === font.id ? 'bg-white text-ink-deep' : 'text-ink-deep/70 hover:text-ink-deep'">
						<input type="radio" class="sr-only" name="cv-font" :value="font.id" :checked="style.font === font.id" @change="set('font', font.id)">{{ font.name }}
					</label>
				</div>
			</fieldset>
			<fieldset>
				<legend :class="legend">{{ text('Paper', 'Papier') }}</legend>
				<div class="grid grid-flow-col auto-cols-fr rounded-sheet bg-ice p-1 text-[14px] font-semibold">
					<label v-for="paper in themes.papers" :key="paper.id" class="cursor-pointer rounded-sheet px-3 py-2 text-center transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-brand" :class="style.paper === paper.id ? 'bg-white text-ink-deep' : 'text-ink-deep/70 hover:text-ink-deep'">
						<input type="radio" class="sr-only" name="cv-paper" :value="paper.id" :checked="style.paper === paper.id" @change="set('paper', paper.id)">{{ paper.name }}
					</label>
				</div>
			</fieldset>
		</div>
	</div>
</template>
