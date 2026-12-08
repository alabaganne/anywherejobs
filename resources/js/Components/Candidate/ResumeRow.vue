<script setup>
import { computed } from 'vue';
import { CornerDownRight, Download, Ellipsis, FilePenLine, FileText, Languages, Pencil, Star, Trash2 } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Menu from '@/Components/Ui/Menu.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { menuItem } from '@/utils/menu';
import { useText } from '@/composables/useText';

// One resume on the profile page: one button for what you most likely want, the rest in a menu.
const props = defineProps({
	resume: { type: Object, required: true },
	nested: { type: Boolean, default: false },
	busy: { type: String, default: null },
	aiOff: { type: String, default: '' },
	paid: { type: Boolean, default: false },
});
const emit = defineEmits(['ai', 'main', 'remove']);

const { text } = useText();
const kind = computed(() => ({ uploaded: text('Uploaded PDF', 'PDF importé'), profile: text('From your profile', 'Depuis votre profil'), translation: text('Translation', 'Traduction'), copy: text('Editable copy', 'Copie modifiable') }));
const ready = computed(() => props.resume.status === 'ready');
const status = computed(() => ({
	queued: props.resume.source === 'copy' ? text('Being read…', 'Lecture en cours…') : text('Being translated…', 'Traduction en cours…'),
	draft: text('Draft', 'Brouillon'),
	failed: props.resume.source === 'copy' ? text('Reading failed', 'Lecture échouée') : text('Translation failed', 'Traduction échouée'),
})[props.resume.status]);
const details = computed(() => [props.resume.language?.label, kind.value[props.resume.source], text(`updated ${props.resume.updated_label}`, `mis à jour ${props.resume.updated_label}`)].filter(Boolean).join(' · '));
const primary = computed(() => {
	const resume = props.resume;
	if (resume.status === 'draft') return { label: text('Finish', 'Terminer'), icon: Pencil, href: route('resumes.show', resume.id) };
	if (resume.editable && ['ready', 'failed'].includes(resume.status)) return { label: text('Open', 'Ouvrir'), icon: Pencil, href: route('resumes.show', resume.id) };
	if (ready.value && resume.has_file) return { label: text('Download', 'Télécharger'), icon: Download, href: route('resumes.download', resume.id), file: true };
	return null;
});
const starting = computed(() => props.busy?.startsWith(`${props.resume.id}-`));
const aiItems = computed(() => ready.value && (props.resume.targets.length || props.resume.source === 'uploaded'));
</script>

<template>
	<div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
		<div class="flex items-center gap-3 min-w-0 grow basis-[240px]">
			<CornerDownRight v-if="nested" class="size-4 ml-3 shrink-0 text-ink-deep/45" aria-hidden="true" />
			<span v-else class="size-10 rounded-sheet grid place-items-center shrink-0 bg-ice text-brand"><FileText class="size-5" aria-hidden="true" /></span>
			<div class="min-w-0">
				<p class="font-semibold text-[14.5px] text-ink-deep truncate">{{ resume.name }}</p>
				<p class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-ink-deep/60">
					<span>{{ details }}</span>
					<Tag v-if="status" :tone="resume.status === 'failed' ? 'danger' : 'warning'">{{ status }}</Tag>
				</p>
			</div>
		</div>
		<div class="flex items-center gap-2 ml-auto">
			<span v-if="starting" class="text-[13px] text-ink-deep/60" role="status">{{ text('Starting…', 'Démarrage…') }}</span>
			<Button v-else-if="primary" variant="secondary" size="sm" :href="primary.href" :external="primary.file"><component :is="primary.icon" aria-hidden="true" />{{ primary.label }}</Button>
			<Menu width="w-72">
				<template #button="{ open, toggle }">
					<Button variant="quiet" size="sm" square :aria-label="text(`More for ${resume.name}`, `Plus d’actions pour ${resume.name}`)" aria-haspopup="menu" :aria-expanded="open" @click="toggle"><Ellipsis aria-hidden="true" /></Button>
				</template>
				<a v-if="ready && resume.has_file && !primary?.file" :class="menuItem" role="menuitem" :href="route('resumes.download', resume.id)"><Download class="size-4 text-ink-deep/45" />{{ text('Download PDF', 'Télécharger le PDF') }}</a>
				<button v-if="ready && !resume.is_main" :class="menuItem" role="menuitem" type="button" @click="emit('main')"><Star class="size-4 text-ink-deep/45" />{{ text('Make it my main resume', 'En faire mon CV principal') }}</button>
				<template v-if="aiItems">
					<div class="h-px bg-rule my-1.5" />
					<button v-for="target in resume.targets" :key="target.code" :class="menuItem" role="menuitem" type="button" :disabled="!!aiOff || !!busy" @click="emit('ai', target)"><Languages class="size-4 text-ink-deep/45" />{{ text(`Translate to ${target.label}`, `Traduire en ${target.label}`) }}<span v-if="paid" class="ml-auto text-xs font-normal text-ink-deep/60">{{ text('1 credit', '1 crédit') }}</span></button>
					<button v-if="resume.source === 'uploaded'" :class="menuItem" role="menuitem" type="button" :disabled="!!aiOff || !!busy" @click="emit('ai', null)"><FilePenLine class="size-4 text-ink-deep/45" />{{ text('Turn into an editable copy', 'Créer une copie modifiable') }}<span v-if="paid" class="ml-auto text-xs font-normal text-ink-deep/60">{{ text('1 credit', '1 crédit') }}</span></button>
					<p v-if="aiOff" class="px-3 pt-1 pb-1.5 text-xs text-ink-deep/60">{{ aiOff }}</p>
				</template>
				<div class="h-px bg-rule my-1.5" />
				<button :class="menuItem" class="!text-red-700 hover:!bg-red-50" role="menuitem" type="button" @click="emit('remove')"><Trash2 class="size-4 text-red-600" />{{ text('Delete', 'Supprimer') }}</button>
			</Menu>
		</div>
	</div>
</template>
