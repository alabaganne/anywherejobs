<script setup>
import Button from '@/Components/Ui/Button.vue';
import { computed, onMounted, onBeforeUnmount, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import LanguageMenu from '@/Shared/LanguageMenu.vue';
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const links = computed(() => [
    { label: fr.value ? 'Offres' : 'Roles', href: `${prefix.value}/opportunities` },
    { label: fr.value ? 'Entreprises' : 'Companies', href: `${prefix.value}/companies` },
    { label: fr.value ? 'Talents' : 'Talent', href: `${prefix.value}/candidates` },
    { label: 'Blog', href: `${prefix.value}/blog` },
    { label: fr.value ? 'À propos' : 'About', href: `${prefix.value}/about` },
]);
// Visitors get one sign-up button; the sign-up page links to log in.
const account = computed(() => page.props.auth?.user ? (fr.value ? 'Mon espace' : 'Dashboard') : (fr.value ? 'Commencer' : 'Get started'));
const mobileMenu = ref(null);
const menuOpen = ref(false);
const year = new Date().getFullYear();
const currentPath = computed(() => page.url.split(/[?#]/)[0]);
const isActive = (href) => currentPath.value === href || currentPath.value.startsWith(`${href}/`);
const closeMenus = (event) => {
    if (mobileMenu.value && !mobileMenu.value.contains(event.target)) mobileMenu.value.open = false;
};
const dismissMenu = (menu) => {
    if (!menu?.open) return;
    menu.open = false;
    menu.querySelector('summary')?.focus();
};
// The phone menu covers the screen, so the page behind it stays still.
watch(menuOpen, (open) => { document.documentElement.style.overflow = open ? 'hidden' : ''; });
watch(() => page.url, () => { if (mobileMenu.value) mobileMenu.value.open = false; });
const brandLink = 'focus-ring inline-flex min-h-11 items-center rounded-sheet';
const navLink = 'link-draw focus-ring inline-flex min-h-11 items-center rounded-[2px] text-[15.5px] font-medium text-ink-deep/75 transition-colors hover:text-ink-deep aria-[current=page]:text-ink-deep';
const footerLink = 'link-draw focus-ring inline-flex min-h-11 w-fit items-center rounded-[2px] text-white/75 hover:text-white';
const helpLinks = computed(() => [
    { label: fr.value ? 'Nous contacter' : 'Contact us', href: `${prefix.value}/contact` },
    { label: fr.value ? 'Signaler un bug' : 'Report a bug', href: `${prefix.value}/contact?topic=bug` },
    { label: fr.value ? 'Recrutement et partenariats' : 'Hiring and partnerships', href: `${prefix.value}/contact?topic=business` },
]);
// A rule line under the header once the page scrolls.
const scrolled = ref(false);
const onScroll = () => { scrolled.value = window.scrollY > 8; };
onMounted(() => {
    document.addEventListener('click', closeMenus);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});
onBeforeUnmount(() => {
    document.removeEventListener('click', closeMenus);
    window.removeEventListener('scroll', onScroll);
    document.documentElement.style.overflow = '';
});
</script>
<template>
    <div class="public-site flex min-h-screen flex-col bg-white text-ink-deep">
        <a href="#main" class="focus-ring sr-only z-50 rounded-sheet bg-white px-4 py-3 text-[15px] text-ink-deep focus:not-sr-only focus:fixed focus:top-4 focus:left-4">{{ fr ? 'Aller au contenu' : 'Skip to content' }}</a>
        <header class="sticky top-0 z-40 border-b bg-white transition-colors duration-300 motion-reduce:transition-none" :class="scrolled || menuOpen ? 'border-rule' : 'border-transparent'">
            <div class="public-container flex h-[76px] items-center justify-between gap-4 max-[768px]:h-[68px]">
                <Link :href="prefix || '/'" :class="brandLink"><BrandLogo wordmark size="sm" class="max-[768px]:[&>img]:!h-9 max-[380px]:[&>img]:!h-[28px]" /></Link>
                <nav :aria-label="fr ? 'Navigation principale' : 'Main navigation'" class="flex items-center gap-8 max-[1023px]:hidden">
                    <Link v-for="link in links" :key="link.href" :href="link.href" :class="navLink" :aria-current="isActive(link.href) ? 'page' : undefined">{{ link.label }}</Link>
                </nav>
                <div class="flex shrink-0 items-center gap-3 text-ink-deep max-[1023px]:gap-2">
                    <LanguageMenu name="public-header-menu" />
                    <Button :href="currentUser ? route('dashboard') : `${prefix}/register`" class="focus-ring max-[1023px]:hidden">{{ account }}</Button>
                    <details ref="mobileMenu" name="public-header-menu" class="group min-[1024px]:hidden" @toggle="menuOpen = $event.target.open" @keydown.esc.stop.prevent="dismissMenu(mobileMenu)">
                        <summary class="focus-ring flex size-11 cursor-pointer list-none items-center justify-center rounded-sheet transition-colors duration-180 hover:bg-ice [&::-webkit-details-marker]:hidden"><span class="sr-only">{{ menuOpen ? (fr ? 'Fermer le menu' : 'Close menu') : (fr ? 'Ouvrir le menu' : 'Open menu') }}</span><Icon name="menu" class="h-6 w-6 group-open:hidden" /><Icon name="x" class="hidden h-6 w-6 group-open:block" /></summary>
                        <nav :aria-label="fr ? 'Navigation mobile' : 'Mobile navigation'" class="fixed inset-x-0 top-[77px] bottom-0 overflow-y-auto overscroll-contain bg-white max-[768px]:top-[69px]">
                            <div class="public-container flex min-h-full animate-[rise_380ms_var(--ease-out-expo)_both] flex-col pt-3 pb-8 motion-reduce:animate-none">
                                <Link v-for="link in links" :key="link.href" :href="link.href" class="focus-ring flex min-h-[60px] items-center justify-between rounded-[2px] border-b border-rule text-[22px] font-semibold  [font-stretch:112%] transition-colors duration-180 hover:text-brand" :class="isActive(link.href) ? 'text-brand' : 'text-ink-deep'" :aria-current="isActive(link.href) ? 'page' : undefined">{{ link.label }}<Icon :name="isActive(link.href) ? 'check' : 'arrow-right'" class="h-5 w-5 opacity-60" /></Link>
                                <div class="mt-auto grid gap-3 pt-8">
                                    <Button :href="currentUser ? route('dashboard') : `${prefix}/register`" block class="focus-ring">{{ account }}</Button>
                                    <Button v-if="!currentUser" :href="`${prefix}/register?account=company`" variant="secondary" block class="focus-ring">{{ fr ? 'Publier une offre' : 'Post a role' }}</Button>
                                </div>
                            </div>
                        </nav>
                    </details>
                </div>
            </div>
        </header>
        <div v-if="page.props.toast?.message" role="status" class="public-container mt-5"><p class="rounded-sheet bg-ice px-5 py-3 text-sm text-ink-deep">{{ page.props.toast.message }}</p></div>
        <main id="main" tabindex="-1" class="flex-1 focus:outline-hidden"><slot /></main>
        <footer class="on-dark bg-ink-deep text-white">
            <div class="public-container grid grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)_minmax(0,1fr)] gap-x-14 gap-y-10 pt-16 pb-12 max-[1024px]:grid-cols-2 max-[640px]:grid-cols-1 max-[768px]:pt-12">
                <div class="max-[1024px]:col-span-full">
                    <Link :href="prefix || '/'" :class="brandLink"><BrandLogo wordmark dark size="sm" /></Link>
                    <p class="mt-5 max-w-[400px] text-[16px] leading-[1.65] text-white/70 text-pretty">{{ fr ? 'Emplois et stages en Tunisie, et offres à distance ouvertes aux personnes qui y vivent. Entreprises et membres y partagent leurs offres, et chacune indique qui peut postuler et d’où elle vient.' : 'Jobs and internships in Tunisia, and remote roles open to people living here. Companies and members share roles, and every role says who can apply and where it came from.' }}</p>
                </div>
                <nav :aria-label="fr ? 'Pied de page' : 'Footer'">
                    <h2 class="text-[13px] font-semibold text-marker">{{ fr ? 'Le site' : 'Site' }}</h2>
                    <ul class="mt-3 grid text-[15.5px]">
                        <li v-for="link in links" :key="link.href"><Link :href="link.href" :class="footerLink">{{ link.label }}</Link></li>
                    </ul>
                </nav>
                <div>
                    <h2 class="text-[13px] font-semibold text-marker">{{ fr ? 'Aide et contact' : 'Help and contact' }}</h2>
                    <ul class="mt-3 grid text-[15.5px]">
                        <li v-for="link in helpLinks" :key="link.href"><Link :href="link.href" :class="footerLink">{{ link.label }}</Link></li>
                        <li><Link :href="`${prefix}/register?account=company`" :class="footerLink">{{ fr ? 'Publier une offre' : 'Post a role' }}</Link></li>
                    </ul>
                </div>
            </div>
            <div class="public-container flex flex-wrap items-center justify-between gap-x-8 gap-y-2 border-t border-white/12 py-5 text-[14px] text-white/60 max-[768px]:flex-col max-[768px]:text-center">
                <p>© {{ year }} {{ appName }}. {{ fr ? 'Créé par' : 'Built by' }} <a href="https://alabaganne.com/" class="link-draw focus-ring rounded-[2px] text-white/85 hover:text-white">Ala Baganne</a></p>
                <nav :aria-label="fr ? 'Informations légales' : 'Legal'" class="flex gap-6">
                    <Link :href="`${prefix}/privacy`" class="link-draw focus-ring inline-flex min-h-11 items-center rounded-[2px] hover:text-white">{{ fr ? 'Confidentialité' : 'Privacy' }}</Link>
                    <Link :href="`${prefix}/terms`" class="link-draw focus-ring inline-flex min-h-11 items-center rounded-[2px] hover:text-white">{{ fr ? 'Conditions d’utilisation' : 'Terms' }}</Link>
                </nav>
            </div>
        </footer>
    </div>
</template>
