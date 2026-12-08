<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import { ArrowDown, ArrowUp, ChevronDown, Plus, Trash2, X } from '@lucide/vue';
import BulletList from '@/Components/Cv/BulletList.vue';
import TagInput from '@/Components/Cv/TagInput.vue';
import Button from '@/Components/Ui/Button.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Field from '@/Components/Ui/Field.vue';
import { useText } from '@/composables/useText';

const { text } = useText();

// Edits one section of a CV (the shape of App\Support\Cv) in place.
const cv = defineModel({ type: Object, required: true });
const props = defineProps({ section: { type: String, required: true } });

const label = 'block text-[14px] font-semibold text-ink-deep';

const contactHints = computed(() => [text('Email', 'E-mail'), text('Phone', 'Téléphone'), text('City, country', 'Ville, pays'), text('Website or LinkedIn', 'Site web ou LinkedIn')]);
const lists = computed(() => ({
	experience: {
		blank: () => ({ title: '', company: '', location: '', start: '', end: '', current: false, highlights: [] }),
		title: (job) => job.title || text('New role', 'Nouveau poste'),
		meta: (job) => [job.company, dates(job)].filter(Boolean).join(' · '),
		add: text('Add a role', 'Ajouter un poste'),
	},
	education: {
		blank: () => ({ school: '', degree: '', field: '', start: '', end: '' }),
		title: (school) => school.school || text('New school', 'Nouvel établissement'),
		meta: (school) => [[school.degree, school.field].filter(Boolean).join(', '), dates(school)].filter(Boolean).join(' · '),
		add: text('Add a school', 'Ajouter un établissement'),
	},
	projects: {
		blank: () => ({ name: '', summary: '', url: '' }),
		title: (project) => project.name || text('New project', 'Nouveau projet'),
		meta: (project) => project.url || '',
		add: text('Add a project', 'Ajouter un projet'),
	},
}));
const dates = (item) => [item.start, item.current ? text('now', 'aujourd’hui') : item.end].filter(Boolean).join(' – ');
const list = computed(() => lists.value[props.section]);
const items = computed(() => cv.value[props.section] || []);

// One entry is open at a time; the first one starts open.
const open = ref(0);
watch(() => props.section, () => (open.value = 0));
const root = ref(null);
const add = async () => {
	cv.value[props.section] = [...items.value, list.value.blank()];
	open.value = items.value.length - 1;
	await nextTick();
	const cards = root.value?.querySelectorAll('[data-entry]');
	cards?.[cards.length - 1]?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	cards?.[cards.length - 1]?.querySelector('input')?.focus();
};
const remove = (index) => {
	const name = list.value.title(items.value[index]);
	if (!window.confirm(text(`Remove “${name}”?`, `Retirer « ${name} » ?`))) return;
	cv.value[props.section] = items.value.filter((_, at) => at !== index);
	if (open.value >= items.value.length) open.value = items.value.length - 1;
};
const move = (index, by) => {
	const next = [...items.value];
	const [entry] = next.splice(index, 1);
	next.splice(index + by, 0, entry);
	cv.value[props.section] = next;
	if (open.value === index) open.value = index + by;
};

const contact = computed(() => cv.value.contact || []);
const setContact = (index, value) => { cv.value.contact = contact.value.map((line, at) => (at === index ? value : line)); };
const addContact = () => { cv.value.contact = [...contact.value, '']; };
const removeContact = (index) => { cv.value.contact = contact.value.filter((_, at) => at !== index); };
</script>

<template>
	<div ref="root">
		<div v-if="section === 'header'" class="grid gap-5">
			<div class="grid gap-4 @lg:grid-cols-2">
				<Field v-model="cv.name" :label="text('Full name', 'Nom complet')" dir="auto" maxlength="150" autocomplete="name" />
				<Field v-model="cv.headline" :label="text('Headline', 'Titre')" dir="auto" maxlength="150" :placeholder="text('Full-stack developer', 'Développeur full-stack')" />
			</div>
			<div>
				<p :class="label">{{ text('Contact details', 'Coordonnées') }}</p>
				<p class="text-[13px] text-ink-deep/60 mt-0.5">{{ text('One per line, shown at the top of your CV.', 'Une par ligne, affichées en haut de votre CV.') }}</p>
				<div class="grid gap-2 mt-2.5">
					<div v-for="(line, index) in contact" :key="index" class="flex items-center gap-2">
						<input :value="line" dir="auto" class="fld" maxlength="255" :placeholder="contactHints[index] || text('Another line', 'Une autre ligne')" :aria-label="text(`Contact line ${index + 1}`, `Ligne de coordonnées ${index + 1}`)" @input="setContact(index, $event.target.value)">
						<Button variant="quiet" size="sm" square class="shrink-0" :aria-label="text(`Remove contact line ${index + 1}`, `Retirer la ligne de coordonnées ${index + 1}`)" @click="removeContact(index)"><X aria-hidden="true" /></Button>
					</div>
				</div>
				<Button v-if="contact.length < 8" variant="quiet" size="sm" class="mt-2" @click="addContact"><Plus aria-hidden="true" /> {{ text('Add a line', 'Ajouter une ligne') }}</Button>
			</div>
		</div>

		<div v-else-if="section === 'summary'">
			<Field id="cv-summary" v-model="cv.summary" :label="text('Summary', 'Résumé')" as="textarea" dir="auto" class="[&_textarea]:min-h-[220px] [&_textarea]:field-sizing-content" maxlength="5000" />
			<p class="text-[13px] text-ink-deep/60 mt-1.5 text-right">{{ (cv.summary || '').length }} / 5000</p>
		</div>

		<div v-else-if="list" class="grid gap-3">
			<div v-for="(item, index) in items" :key="index" data-entry class="rounded-sheet border transition-colors" :class="open === index ? 'border-brand bg-white' : 'border-rule bg-ice hover:border-ink-deep/45'">
				<div class="flex items-center gap-1 pr-2">
					<button type="button" class="flex-1 min-w-0 flex items-center gap-3 text-left px-4 py-3.5 rounded-sheet focus-visible:outline-2 focus-visible:outline-blue-500" :aria-expanded="open === index" @click="open = open === index ? -1 : index">
						<span class="min-w-0 flex-1">
							<span class="block text-[15px] font-semibold text-ink-deep truncate" dir="auto">{{ list.title(item) }}</span>
							<span v-if="list.meta(item)" class="block text-[13px] text-ink-deep/60 truncate mt-0.5" dir="auto">{{ list.meta(item) }}</span>
						</span>
						<ChevronDown class="size-4 shrink-0 text-ink-deep/45 transition-transform" :class="{ 'rotate-180': open === index }" aria-hidden="true" />
					</button>
					<Button variant="quiet" size="sm" square :disabled="index === 0" :aria-label="text(`Move ${list.title(item)} up`, `Monter ${list.title(item)}`)" @click="move(index, -1)"><ArrowUp aria-hidden="true" /></Button>
					<Button variant="quiet" size="sm" square :disabled="index === items.length - 1" :aria-label="text(`Move ${list.title(item)} down`, `Descendre ${list.title(item)}`)" @click="move(index, 1)"><ArrowDown aria-hidden="true" /></Button>
					<Button variant="quiet" size="sm" square :aria-label="text(`Remove ${list.title(item)}`, `Retirer ${list.title(item)}`)" @click="remove(index)"><Trash2 aria-hidden="true" /></Button>
				</div>

				<div v-if="open === index" class="grid gap-4 px-4 pb-5 pt-1 @lg:grid-cols-2">
					<template v-if="section === 'experience'">
						<Field v-model="item.title" :label="text('Job title', 'Intitulé du poste')" dir="auto" />
						<Field v-model="item.company" :label="text('Company', 'Entreprise')" dir="auto" />
						<Field v-model="item.location" :label="text('Location', 'Lieu')" dir="auto" :placeholder="text('City, country', 'Ville, pays')" />
						<label class="flex items-center gap-2 text-[14px] font-semibold text-ink-deep @lg:self-end @lg:pb-3"><Checkbox v-model="item.current" /> {{ text('I work here now', 'Je travaille ici actuellement') }}</label>
						<Field v-model="item.start" :label="text('Start', 'Début')" dir="auto" placeholder="2024-09" />
						<Field v-model="item.end" :label="text('End', 'Fin')" dir="auto" :disabled="item.current" :placeholder="item.current ? text('Now', 'Aujourd’hui') : '2025-06'" />
						<div class="@lg:col-span-2">
							<p :class="label">{{ text('What you did', 'Ce que vous avez fait') }}</p>
							<p class="text-[13px] text-ink-deep/60 mt-0.5 mb-2.5">{{ text('One point per line. Press Enter to start the next one.', 'Un point par ligne. Appuyez sur Entrée pour passer au suivant.') }}</p>
							<BulletList :model-value="item.highlights || []" @update:model-value="item.highlights = $event" />
						</div>
					</template>
					<template v-else-if="section === 'education'">
						<Field v-model="item.school" :label="text('School', 'Établissement')" dir="auto" class="@lg:col-span-2" />
						<Field v-model="item.degree" :label="text('Degree', 'Diplôme')" dir="auto" />
						<Field v-model="item.field" :label="text('Field of study', 'Domaine d’études')" dir="auto" />
						<Field v-model="item.start" :label="text('Start', 'Début')" dir="auto" placeholder="2021" />
						<Field v-model="item.end" :label="text('End', 'Fin')" dir="auto" placeholder="2024" />
					</template>
					<template v-else>
						<Field v-model="item.name" :label="text('Project name', 'Nom du projet')" dir="auto" />
						<Field v-model="item.url" :label="text('Link', 'Lien')" dir="auto" placeholder="github.com/you/project" />
						<Field v-model="item.summary" :label="text('What it is', 'En quoi ça consiste')" as="textarea" dir="auto" class="@lg:col-span-2 [&_textarea]:field-sizing-content" />
					</template>
				</div>
			</div>

			<p v-if="!items.length" class="rounded-sheet border border-dashed border-rule px-5 py-8 text-center text-[14px] text-ink-deep/60">{{ text('Nothing here yet. This section is left off your CV until you add something.', 'Rien pour l’instant. Cette rubrique ne figure pas sur votre CV tant que vous n’y ajoutez rien.') }}</p>
			<Button variant="secondary" size="sm" class="justify-self-start" @click="add"><Plus aria-hidden="true" /> {{ list.add }}</Button>
		</div>

		<div v-else-if="section === 'skills'">
			<TagInput v-model="cv.skills" :label="text('Skills', 'Compétences')" :placeholder="text('Type a skill and press Enter', 'Saisissez une compétence et appuyez sur Entrée')" />
			<p class="text-[13px] text-ink-deep/60 mt-2">{{ text('Paste a comma-separated list to add several at once. Put the ones this role asks for first.', 'Collez une liste séparée par des virgules pour en ajouter plusieurs d’un coup. Placez en premier celles que demande cette offre.') }}</p>
		</div>

		<div v-else-if="section === 'languages'">
			<TagInput v-model="cv.languages" :label="text('Languages', 'Langues')" :placeholder="text('French (native), English (C1)…', 'Français (langue maternelle), anglais (C1)…')" />
			<p class="text-[13px] text-ink-deep/60 mt-2">{{ text('Add your level in brackets if you like.', 'Vous pouvez ajouter votre niveau entre parenthèses.') }}</p>
		</div>
	</div>
</template>
