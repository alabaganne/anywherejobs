<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, MapPin } from '@lucide/vue';
import Tag from '@/Components/Ui/Tag.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import { useText } from '@/composables/useText';
import { useListingFacts } from '@/composables/useListingFacts';
import { sitePath } from '@/utils/url';

// One real role on a pinned sheet; hovering it lifts the sheet and highlights the title.
const props = defineProps({ role: { type: Object, required: true } });
const { text } = useText();
const url = computed(() => sitePath(props.role.public_url) || `/opportunities/${props.role.id}`);
const place = computed(() => props.role.location_label || props.role.city?.name || '');
const { day } = useListingFacts(() => props.role);
// The posted date first; the added date alone when the source gives none.
const dates = computed(() => props.role.posted_at ? text(`Posted ${day(props.role.posted_at)}`, `Publiée le ${day(props.role.posted_at)}`) : props.role.added_at ? text(`Added ${day(props.role.added_at)}`, `Ajoutée le ${day(props.role.added_at)}`) : '');
</script>
<template>
    <Link :href="url" class="sheet pinned group focus-ring flex flex-col p-5 pt-6 transition-[translate] duration-200 ease-out-expo hover:-translate-y-0.5 focus-visible:-translate-y-0.5 motion-reduce:transition-none max-[768px]:p-4 max-[768px]:pt-5">
        <span class="flex items-start justify-between gap-3">
            <CompanyLogo class="size-10 shrink-0 rounded-sheet text-[14px]" :name="role.company?.name || text('Company', 'Entreprise')" :src="role.company?.image" />
            <Tag>{{ role.kind === 'job' ? text('Job', 'Emploi') : text('Internship', 'Stage') }}</Tag>
        </span>
        <span class="mt-4 line-clamp-3 text-[17px] leading-[1.35] font-semibold break-words text-ink-deep"><span class="marker-draw">{{ role.title }}</span></span>
        <span class="mt-1 line-clamp-1 text-[14px] text-ink-deep/70">{{ role.company?.name }}</span>
        <span v-if="dates" class="mt-1 text-[13px] text-ink-deep/60 tabular-nums">{{ dates }}</span>
        <span class="mt-auto flex items-end justify-between gap-2 pt-3 text-[13.5px] text-ink-deep/65">
            <span v-if="place" class="flex min-w-0 items-start gap-1"><MapPin :size="14" class="mt-[2px] shrink-0" aria-hidden="true" /><span class="line-clamp-2 break-words">{{ place }}</span></span>
            <ArrowUpRight :size="18" class="ml-auto shrink-0 text-brand transition-[translate] duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 motion-reduce:transition-none" aria-hidden="true" />
        </span>
    </Link>
</template>
