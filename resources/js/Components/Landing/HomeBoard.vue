<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Briefcase, Search } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import RoleSheet from '@/Components/Landing/RoleSheet.vue';
import { useText } from '@/composables/useText';
import './HomeBoard.css';

// The home page's first screen: the notice board, with the title and search on the big sheet and real roles pinned beside it.
const props = defineProps({
    roles: { type: Array, default: () => [] },
    openCount: { type: Number, default: 0 },
    hiringCount: { type: Number, default: 0 },
    shortcuts: { type: Array, default: () => [] },
});
const page = usePage();
const { fr, text } = useText();
const prefix = computed(() => (fr.value ? '/fr' : ''));
const labels = computed(() => ({
    tunisia: text('In Tunisia', 'En Tunisie'),
    internships: text('Internships', 'Stages'),
    pfe: text('PFE internships', 'Stages PFE'),
    graduate: text('Graduate programmes', 'Jeunes diplômés'),
    jobs: text('Jobs', 'Emplois'),
    remote: text('Remote', 'Télétravail'),
}));
const href = (shortcut) => `${prefix.value}${shortcut.path}${shortcut.query ? `?${shortcut.query}` : ''}`;
const tabs = computed(() => props.shortcuts.slice(0, 5));
const companyLine = computed(() => text(`open roles from ${props.hiringCount} ${props.hiringCount === 1 ? 'company' : 'companies'}`, `offres ouvertes dans ${props.hiringCount} ${props.hiringCount === 1 ? 'entreprise' : 'entreprises'}`));
const shareHref = computed(() => (page.props.auth?.user ? route('opportunities.create') : `${prefix.value}/register?next=${encodeURIComponent('/app/opportunities/create')}`));
</script>
<template>
    <section class="home-board board" aria-labelledby="hero-title">
        <div class="sheet pinned-2 pin-up home-board-head flex flex-col gap-8 p-10 pt-12 max-[1100px]:p-8 max-[1100px]:pt-10 max-[640px]:gap-6 max-[640px]:p-5 max-[640px]:pt-8">
            <div>
                <h1 id="hero-title" class="hero-title hero-title-lg text-ink-deep">{{ text('Jobs and internships', 'Emplois et stages') }} <span class="marker">{{ text('in Tunisia', 'en Tunisie') }}</span></h1>
                <p class="mt-5 max-w-[540px] text-[18px] leading-[1.55] text-ink-deep/75 text-pretty max-[640px]:text-[16.5px]">{{ text('Roles at companies in Tunisia, and remote roles open to people living here. Each one says who can apply, where it came from and when it was posted.', 'Des offres d’entreprises en Tunisie, et des offres à distance ouvertes aux personnes qui y vivent. Chacune indique qui peut postuler, d’où elle vient et quand elle a été publiée.') }}</p>
            </div>
            <form method="get" :action="`${prefix}/opportunities`" role="search" :aria-label="text('Search roles', 'Rechercher des offres')" class="mt-auto grid gap-4">
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] items-end gap-3 max-[640px]:grid-cols-1">
                    <label class="col-span-full"><span class="mb-2 block text-[14px] font-medium">{{ text('Job title, company or skill', 'Poste, entreprise ou compétence') }}</span><span class="field"><Search aria-hidden="true" /><input name="search" type="search" maxlength="150" :placeholder="text('e.g. developer, data, PFE', 'ex. développeur, data, PFE')" /></span></label>
                    <label><span class="mb-2 block text-[14px] font-medium">{{ text('Role type', 'Type d’offre') }}</span><span class="field"><Briefcase aria-hidden="true" /><select name="kind"><option value="">{{ text('All types', 'Tous les types') }}</option><option value="internship">{{ text('Internships', 'Stages') }}</option><option value="job">{{ text('Jobs', 'Emplois') }}</option></select></span></label>
                    <Button type="submit" class="focus-ring">{{ text('Search roles', 'Rechercher') }}</Button>
                </div>
                <nav v-if="tabs.length" class="flex flex-wrap gap-2" :aria-label="text('Popular searches', 'Recherches populaires')">
                    <Link v-for="shortcut in tabs" :key="shortcut.key" :href="href(shortcut)" class="focus-ring inline-flex min-h-10 items-center gap-2 rounded-sheet bg-ice px-3.5 text-[14px] text-ink-deep transition-colors duration-180 hover:bg-brand hover:text-white">{{ labels[shortcut.key] }}<span class="tabular-nums opacity-65">{{ shortcut.count }}</span></Link>
                </nav>
            </form>
        </div>

        <RoleSheet v-for="(role, index) in roles.slice(0, 3)" :key="role.id" :role="role" class="pin-up" :class="`home-board-role${index + 1}`" :style="{ '--i': index + 1 }" />

        <div class="print pinned pin-up home-board-photo relative" style="--i: 4"><img src="/site-assets/lebonposte/office.webp" alt="" width="1000" height="1000" fetchpriority="high" decoding="async" class="absolute inset-2.5 size-[calc(100%-20px)] rounded-[1px] object-cover object-[58%_40%]" /></div>

        <Link :href="`${prefix}/opportunities`" class="sticky-note pin-up home-board-count group focus-ring flex flex-col justify-between p-5 transition-[translate] duration-200 ease-out-expo hover:-translate-y-0.5 motion-reduce:transition-none" style="--i: 5">
            <span class="display text-[60px] leading-none tabular-nums max-[640px]:text-[48px]">{{ openCount }}</span>
            <span class="flex items-end justify-between gap-2 text-[15.5px] leading-snug font-medium"><span>{{ companyLine }}</span><ArrowRight :size="18" class="shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:transition-none" aria-hidden="true" /></span>
        </Link>

        <Link :href="shareHref" class="sheet pinned pin-up home-board-hire group focus-ring flex flex-col overflow-hidden transition-[translate] duration-200 ease-out-expo hover:-translate-y-0.5 motion-reduce:transition-none" style="--i: 6">
            <span class="flex grow flex-col justify-center gap-1 p-5 pt-6">
                <span class="text-[14.5px] text-ink-deep/70">{{ text('Know a role in Tunisia?', 'Une offre en Tunisie ?') }}</span>
                <span class="flex items-center justify-between gap-2 text-[19px] font-semibold text-ink-deep"><span class="marker-draw">{{ text('Share it here', 'Partagez-la ici') }}</span><ArrowRight :size="18" class="shrink-0 text-brand transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:transition-none" aria-hidden="true" /></span>
            </span>
            <span class="tear-strips h-[88px]" aria-hidden="true"><span v-for="strip in 6" :key="strip">{{ appName }}</span></span>
        </Link>
    </section>
</template>
