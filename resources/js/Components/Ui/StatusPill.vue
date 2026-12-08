<script setup>
import { computed } from 'vue';
import Tag from '@/Components/Ui/Tag.vue';
import { statusPill } from '@/utils/status';
import { useText } from '@/composables/useText';

const { fr } = useText();

const props = defineProps({
	status: { type: String, default: null },
	// "import" uses the admin Imports labels.
	set: { type: String, default: 'application' },
});

const pill = computed(() => statusPill(props.status, props.set, fr.value ? 'fr' : 'en'));
</script>

<template>
	<Tag :tone="pill.tone" dot>{{ pill.label }}</Tag>
</template>
