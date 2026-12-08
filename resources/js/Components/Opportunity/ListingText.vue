<script setup>
import { computed } from 'vue';
import { listingBlocks } from '@/utils/listingText';

// A listing's text as paragraphs, headings and lists. The words are the employer's own.
const props = defineProps({ text: { type: String, default: '' } });
const blocks = computed(() => listingBlocks(props.text));
</script>

<template>
    <div class="max-w-[66ch] break-words [&>*+*]:mt-4 [&>*+h3]:mt-7 [&>h3+*]:mt-2.5">
        <template v-for="(block, index) in blocks" :key="index">
            <h3 v-if="block.type === 'h'" class="font-semibold text-ink-deep">{{ block.text }}</h3>
            <ul v-else-if="block.type === 'ul'" class="list-disc space-y-1.5 pl-5 marker:text-brand"><li v-for="(item, at) in block.items" :key="at" class="pl-1">{{ item }}</li></ul>
            <p v-else class="whitespace-pre-line">{{ block.text }}</p>
        </template>
    </div>
</template>
