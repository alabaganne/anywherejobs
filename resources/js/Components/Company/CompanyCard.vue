<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, MapPin } from '@lucide/vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import { appPath, isAppPath, sitePath } from '@/utils/url';
const props = defineProps({ company: { type: Object, required: true } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const text = (en, french) => fr.value ? french : en;
// The workspace links to its own pages; the public site to the public ones.
const link = (url) => isAppPath(page.url) ? appPath(url) : sitePath(url);
const href = computed(() => props.company.href || link(props.company.url));
const count = computed(() => props.company.open_roles_count || 0);
const details = computed(() => [
    props.company.location,
    { startup: text('Startup', 'Start-up'), established: text('Established', 'Établie') }[props.company.stage],
    props.company.size && text(`${props.company.size} people`, `${props.company.size} personnes`),
].filter(Boolean));
</script>

<template>
    <article class="lift-card group flex min-w-0 flex-col p-6 max-[480px]:p-5">
        <div class="flex items-start gap-3.5">
            <CompanyLogo class="size-12 shrink-0 rounded-sheet border border-rule text-base" :name="company.name" :src="company.logo" />
            <div class="min-w-0 flex-1">
                <div class="flex min-w-0 items-center gap-1.5">
                    <h3 class="min-w-0 text-[18px] leading-[1.3] font-semibold break-words text-ink-deep"><Link :href="href" class="card-link transition-colors duration-180 group-hover:text-brand">{{ company.name }}</Link></h3>
                    <VerifiedBadge v-if="company.verified" compact class="card-control" />
                </div>
                <p v-if="details.length" class="mt-1 flex min-w-0 items-start gap-1 text-[13px] leading-snug text-ink-deep/60">
                    <MapPin v-if="company.location" :size="13" class="mt-[2px] shrink-0" aria-hidden="true" /><span class="min-w-0 break-words">{{ details.join(' · ') }}</span>
                </p>
            </div>
        </div>

        <p v-if="company.about" class="mt-4 line-clamp-3 text-[15px] leading-[1.7] text-ink-deep/70" dir="auto">{{ company.about }}</p>
        <p v-else class="mt-4 text-[15px] leading-[1.7] text-ink-deep/60">{{ text('No description yet.', 'Pas encore de description.') }}</p>

        <p class="mt-auto flex items-center justify-between gap-3 pt-5 text-[13px] font-semibold tabular-nums" :class="count ? 'text-brand' : 'text-ink-deep/60'">
            {{ count ? text(`${count} open ${count === 1 ? 'role' : 'roles'}`, `${count} ${count === 1 ? 'offre ouverte' : 'offres ouvertes'}`) : text('No open roles right now', 'Aucune offre ouverte') }}
            <ArrowRight :size="16" class="card-arrow" aria-hidden="true" />
        </p>
    </article>
</template>
