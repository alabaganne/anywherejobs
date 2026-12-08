<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import Button from '@/Components/Ui/Button.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { useText } from '@/composables/useText';

const props = defineProps({
	candidate: { type: Object, required: true },
	compact: { type: Boolean, default: false },
});

const { text } = useText();
const pills = computed(() => ({
	pending: { label: text('Waiting for review', 'En attente de validation'), tone: 'warning' },
	approved: { label: text('Public', 'Public'), tone: 'success' },
	declined: { label: text('Declined', 'Refusé'), tone: 'neutral' },
}));
const pill = computed(() => pills.value[props.candidate.public_status] || null);
const busy = ref(false);

const review = (decision) =>
	router.post(route('candidates.public.review', props.candidate.id), { decision }, {
		preserveScroll: true,
		onStart: () => (busy.value = true),
		onFinish: () => (busy.value = false),
	});
</script>

<template>
	<div v-if="pill" class="flex flex-wrap items-center gap-2.5">
		<Tag :tone="pill.tone">{{ pill.label }}</Tag>
		<Button variant="quiet" size="sm" :href="candidate.public_url" external target="_blank" rel="noopener">{{ candidate.public_status === 'approved' ? text('Open page', 'Ouvrir la page') : text('Preview', 'Aperçu') }}</Button>
		<div class="flex gap-2" :class="compact ? 'w-full' : 'ml-auto'">
			<Button v-if="candidate.public_status !== 'approved'" size="sm" :class="{ 'flex-1': compact }" :disabled="busy" @click="review('approve')">{{ text('Approve', 'Approuver') }}</Button>
			<Button v-if="candidate.public_status !== 'declined'" variant="secondary" size="sm" :class="{ 'flex-1': compact }" :disabled="busy" @click="review('decline')">{{ candidate.public_status === 'approved' ? text('Remove from site', 'Retirer du site') : text('Decline', 'Refuser') }}</Button>
		</div>
	</div>
</template>
