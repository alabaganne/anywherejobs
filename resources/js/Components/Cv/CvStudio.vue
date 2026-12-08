<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import { AlignLeft, ArrowLeft, ArrowRight, Briefcase, Eye, FolderGit2, GraduationCap, IdCard, Languages, Mail, Palette, PenLine, Wrench } from '@lucide/vue';
import CvEditor from '@/Components/Cv/CvEditor.vue';
import CvPreview from '@/Components/Cv/CvPreview.vue';
import StylePicker from '@/Components/Cv/StylePicker.vue';
import Button from '@/Components/Ui/Button.vue';
import Field from '@/Components/Ui/Field.vue';
import { useText } from '@/composables/useText';

const { text } = useText();

// The full-height CV editor: sections on the left, one section at a time in the middle, the printed pages on the right.
const cv = defineModel('cv', { type: Object, required: true });
const style = defineModel('style', { type: Object, required: true });
const letter = defineModel('letter', { type: String, default: null });
const props = defineProps({
	themes: { type: Object, required: true },
	locale: { type: String, default: 'en' },
	withLetter: { type: Boolean, default: false },
	start: { type: String, default: 'design' },
});

const sections = computed(() => [
	{ id: 'design', label: text('Design', 'Mise en forme'), icon: Palette, hint: text('Pick a theme, an accent colour, the type and the paper size.', 'Choisissez un thème, une couleur d’accent, la police et le format du papier.') },
	{ id: 'header', label: text('Name & contact', 'Nom et coordonnées'), icon: IdCard, hint: text('Your name, the line under it and how employers can reach you.', 'Votre nom, la ligne en dessous et les moyens de vous joindre.') },
	{ id: 'summary', label: text('About', 'À propos'), icon: AlignLeft, hint: text('A few lines on who you are and what you do best.', 'Quelques lignes sur qui vous êtes et ce que vous faites de mieux.') },
	{ id: 'experience', label: text('Experience', 'Expérience'), icon: Briefcase, count: cv.value.experience?.length, hint: text('Your jobs and internships, newest first. Open one to edit it.', 'Vos emplois et stages, les plus récents d’abord. Ouvrez-en un pour le modifier.') },
	{ id: 'education', label: text('Education', 'Formation'), icon: GraduationCap, count: cv.value.education?.length, hint: text('Schools, degrees and fields of study.', 'Établissements, diplômes et domaines d’études.') },
	{ id: 'projects', label: text('Projects', 'Projets'), icon: FolderGit2, count: cv.value.projects?.length, hint: text('Things you built, with a link when there is one.', 'Ce que vous avez réalisé, avec un lien s’il y en a un.') },
	{ id: 'skills', label: text('Skills', 'Compétences'), icon: Wrench, count: cv.value.skills?.length, hint: text('The tools and skills you want employers to see.', 'Les outils et compétences que vous voulez montrer aux recruteurs.') },
	{ id: 'languages', label: text('Languages', 'Langues'), icon: Languages, count: cv.value.languages?.length, hint: text('The languages you speak.', 'Les langues que vous parlez.') },
	...(props.withLetter ? [{ id: 'letter', label: text('Cover letter', 'Lettre de motivation'), icon: Mail, hint: text('The letter you send with this CV.', 'La lettre que vous envoyez avec ce CV.'), group: 'letter' }] : []),
]);
const section = ref(props.start);
const index = computed(() => sections.value.findIndex((item) => item.id === section.value));
const current = computed(() => sections.value[index.value]);
const previous = computed(() => sections.value[index.value - 1]);
const next = computed(() => sections.value[index.value + 1]);

// On small screens the preview replaces the editor.
const showPreview = ref(false);
const previewing = ref('cv');
watch(section, (id) => { previewing.value = id === 'letter' ? 'letter' : 'cv'; });
const pages = ref(1);

const editor = ref(null);
const go = async (id) => {
	section.value = id;
	showPreview.value = false;
	await nextTick();
	editor.value?.scrollTo({ top: 0 });
};
const words = computed(() => (letter.value || '').trim().split(/\s+/).filter(Boolean).length);
defineExpose({ go });
</script>

<template>
	<div class="flex-1 min-h-0 flex flex-col">
		<header class="shrink-0 bg-white border-b border-rule px-6 max-[680px]:px-4 py-3 min-h-[68px] flex items-center gap-x-4 gap-y-3 flex-wrap">
			<div class="flex items-center gap-3 min-w-0 flex-1 basis-[260px]">
				<slot name="title" />
			</div>
			<div class="flex items-center gap-2 flex-wrap">
				<Button variant="secondary" size="sm" class="xl:hidden" :aria-pressed="showPreview" @click="showPreview = !showPreview">
					<component :is="showPreview ? PenLine : Eye" aria-hidden="true" />{{ showPreview ? text('Edit', 'Modifier') : text('Preview', 'Aperçu') }}
				</Button>
				<slot name="actions" />
			</div>
		</header>

		<div class="flex-1 min-h-0 grid xl:grid-cols-[auto_clamp(380px,34vw,540px)_minmax(0,1fr)] max-xl:grid-rows-[auto_minmax(0,1fr)]">
			<nav class="bg-white border-rule xl:border-r xl:overflow-y-auto xl:py-5 xl:px-3 xl:w-[76px] min-[87.5rem]:w-[228px] max-xl:border-b max-xl:flex max-xl:gap-1.5 max-xl:overflow-x-auto max-xl:px-4 max-xl:py-2.5 [scrollbar-width:thin]" :aria-label="text('Sections', 'Rubriques')">
				<template v-for="(item, at) in sections" :key="item.id">
					<p v-if="at === 0" class="hidden min-[87.5rem]:block px-3 pb-2 text-[13px] font-semibold text-ink-deep/60">CV</p>
					<p v-if="item.group === 'letter'" class="hidden min-[87.5rem]:block px-3 pt-5 pb-2 text-[13px] font-semibold text-ink-deep/60">{{ text('Letter', 'Lettre') }}</p>
					<div v-if="item.group === 'letter'" class="hidden xl:block min-[87.5rem]:hidden h-px bg-rule mx-2 my-3" aria-hidden="true" />
					<button
						type="button"
						class="group flex items-center gap-3 rounded-sheet text-[14px] font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-brand xl:w-full xl:py-2.5 xl:mb-0.5 xl:justify-center xl:px-0 min-[87.5rem]:justify-start min-[87.5rem]:px-3 max-xl:shrink-0 max-xl:px-3 max-xl:py-2"
						:class="section === item.id ? 'bg-ice text-brand' : 'text-ink-deep/70 hover:bg-ice hover:text-ink-deep'"
						:aria-current="section === item.id ? 'step' : undefined"
						:title="item.label"
						@click="go(item.id)"
					>
						<component :is="item.icon" class="size-[18px] shrink-0" :class="section === item.id ? 'text-brand' : 'text-ink-deep/45 group-hover:text-ink-deep/70'" aria-hidden="true" />
						<span class="truncate xl:sr-only min-[87.5rem]:not-sr-only">{{ item.label }}</span>
						<span v-if="item.count" class="hidden min-[87.5rem]:inline ml-auto text-[13px] font-semibold tabular-nums" :class="section === item.id ? 'text-brand' : 'text-ink-deep/45'">{{ item.count }}</span>
					</button>
				</template>
			</nav>

			<div ref="editor" class="@container bg-white min-h-0 overflow-y-auto xl:border-r border-rule [scrollbar-width:thin]" :class="{ 'max-xl:hidden': showPreview }">
				<div class="px-8 pt-7 pb-10 max-[680px]:px-4">
					<slot name="notice" />
					<h2 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ current.label }}</h2>
					<p class="text-[14px] text-ink-deep/60 mt-1">{{ current.hint }}</p>

					<div class="mt-7">
						<template v-if="section === 'design'">
							<slot name="design" />
							<StylePicker v-model="style" :themes="themes" :cv="cv" :locale="locale" />
						</template>
						<div v-else-if="section === 'letter'">
							<Field id="cv-letter" v-model="letter" :label="text('Letter', 'Lettre')" as="textarea" dir="auto" class="[&_textarea]:min-h-[60vh] [&_textarea]:field-sizing-content" maxlength="20000" />
							<div class="flex items-center justify-between gap-3 mt-1.5 text-[13px] text-ink-deep/60">
								<span>{{ text(`${words} word${words === 1 ? '' : 's'}`, `${words} mot${words > 1 ? 's' : ''}`) }}</span>
								<slot name="letter-actions" />
							</div>
						</div>
						<CvEditor v-else v-model="cv" :section="section" />
					</div>

					<div class="mt-12 pt-5 border-t border-rule flex items-center justify-between gap-3">
						<Button v-if="previous" variant="quiet" size="sm" @click="go(previous.id)"><ArrowLeft aria-hidden="true" />{{ previous.label }}</Button>
						<span v-else />
						<Button v-if="next" variant="secondary" size="sm" @click="go(next.id)">{{ text('Next:', 'Suivant :') }} {{ next.label }}<ArrowRight aria-hidden="true" /></Button>
					</div>
				</div>
			</div>

			<div class="bg-ice min-h-0 overflow-y-auto [scrollbar-width:thin]" :class="{ 'max-xl:hidden': !showPreview }">
				<div class="sticky top-0 z-10 bg-ice px-8 max-[680px]:px-4 py-3 flex items-center justify-between gap-3">
					<div class="flex items-center gap-3">
						<div v-if="withLetter" class="flex rounded-sheet bg-white p-1 text-[13px] font-semibold">
							<button type="button" class="rounded-sheet px-3 py-1.5 transition-colors" :class="previewing === 'cv' ? 'bg-ink-deep text-white' : 'text-ink-deep/70 hover:text-ink-deep'" :aria-pressed="previewing === 'cv'" @click="previewing = 'cv'">CV</button>
							<button type="button" class="rounded-sheet px-3 py-1.5 transition-colors" :class="previewing === 'letter' ? 'bg-ink-deep text-white' : 'text-ink-deep/70 hover:text-ink-deep'" :aria-pressed="previewing === 'letter'" @click="previewing = 'letter'">{{ text('Cover letter', 'Lettre de motivation') }}</button>
						</div>
						<p v-else class="text-[13px] font-semibold text-ink-deep/70">{{ text('Preview', 'Aperçu') }}</p>
						<p class="text-[13px] text-ink-deep/60 whitespace-nowrap max-[87.5rem]:xl:hidden max-[520px]:hidden">{{ text(`${pages} page${pages === 1 ? '' : 's'}`, `${pages} page${pages > 1 ? 's' : ''}`) }} · {{ themes.papers.find((paper) => paper.id === style.paper)?.name }}</p>
					</div>
					<slot name="preview-actions" />
				</div>
				<div class="px-8 pb-12 pt-1 max-[680px]:px-4">
					<div class="mx-auto max-w-[820px]">
						<CvPreview :cv="cv" :style-options="style" :locale="locale" :letter="previewing === 'letter' ? letter : null" @pages="pages = $event" />
					</div>
				</div>
			</div>
		</div>
	</div>
</template>
