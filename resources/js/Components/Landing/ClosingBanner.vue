<script setup>
import PinnedNotes from '@/Components/Landing/PinnedNotes.vue';

defineProps({ title: { type: String, required: true }, body: String });
</script>
<template>
    <section class="closing-band pt-section">
        <div class="board flex items-center justify-center gap-16 px-[max(20px,calc((100vw-1216px)/2))] py-16 max-[768px]:border-x-0 max-[768px]:py-10">
            <div class="closing-sheet sheet pinned-2 w-full max-w-[760px] px-12 pt-14 pb-12 max-[768px]:px-6 max-[768px]:pt-10 max-[768px]:pb-8">
                <h2 class="section-title max-w-[600px]">{{ title }}</h2>
                <p v-if="body" class="mt-4 max-w-[540px] text-[17px] leading-[1.6] text-pretty text-ink-deep/75">{{ body }}</p>
                <div class="mt-8 flex flex-wrap gap-3"><slot /></div>
            </div>
            <PinnedNotes />
        </div>
    </section>
</template>
