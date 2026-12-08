<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Bell, ChevronDown, CircleUserRound, Languages, LogOut, Menu, Plus, Search, Settings, X } from '@lucide/vue';
import CreditsMenu from '@/Components/CreditsMenu.vue';
import Button from '@/Components/Ui/Button.vue';
import LanguageMenu from '@/Shared/LanguageMenu.vue';
import { saveLanguage, useText } from '@/composables/useText';

defineProps({ navigationOpen: { type: Boolean, default: false } });
defineEmits(['notifications', 'navigation']);

const page = usePage();
const { fr, text } = useText();
const user = computed(() => page.props.auth?.user);
const isCompany = computed(() => user.value?.userable_type === 'company');
const unread = computed(() => user.value?.notifications?.unread_count || 0);
const showCredits = computed(() => page.props.billing?.enabled && user.value?.credits !== null && user.value?.credits !== undefined);
const roleLabel = computed(() => {
	if (user.value?.is_admin) return 'Admin';
	if (isCompany.value) return text('Company', 'Entreprise');
	return text('Candidate', 'Candidat');
});
const initials = computed(() =>
	(user.value?.name || '')
		.split(' ')
		.map((w) => w[0])
		.filter(Boolean)
		.slice(0, 2)
		.join('')
		.toUpperCase()
);

const search = ref(new URLSearchParams(page.url.split('?')[1] || '').get('search') || '');
const submitSearch = () => {
	router.get(route('app.opportunities.index'), search.value.trim() ? { search: search.value.trim() } : {});
};
const searchInput = ref(null);
// Phones get a short placeholder so it isn't cut off.
const narrow = ref(false);
const clearSearch = () => {
	search.value = '';
	searchInput.value?.focus();
};
// "/" jumps to the search box from anywhere outside a text field.
const focusSearch = (event) => {
	if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) return;
	if (event.target.isContentEditable || event.target.closest?.('input, textarea, select')) return;
	event.preventDefault();
	searchInput.value?.focus();
};

const menu = ref(null);
const menuOpen = ref(false);
const closeMenu = (event) => {
	if (menu.value && !menu.value.contains(event.target)) menuOpen.value = false;
};
onMounted(() => {
	narrow.value = window.matchMedia('(max-width: 560px)').matches;
	document.addEventListener('click', closeMenu);
	document.addEventListener('keydown', focusSearch);
});
onBeforeUnmount(() => {
	document.removeEventListener('click', closeMenu);
	document.removeEventListener('keydown', focusSearch);
});

const logout = () => router.post(route('logout'));
const menuItem = 'flex w-full items-center gap-2.5 rounded-sheet px-3 py-2 text-[14.5px] cursor-pointer transition-colors focus-visible:outline-2 focus-visible:outline-brand';
</script>

<template>
	<header class="h-16 shrink-0 bg-white border-b border-rule flex items-center gap-3 px-8 max-[680px]:px-4 sticky top-0 z-20">
		<Button variant="quiet" size="sm" square class="hidden max-[900px]:inline-flex -ml-1.5" :aria-label="text('Open navigation', 'Ouvrir le menu')" aria-controls="workspace-navigation" :aria-expanded="navigationOpen" @click="$emit('navigation')">
			<Menu aria-hidden="true" />
		</Button>

		<form class="flex-1 min-w-0 max-w-[520px]" role="search" @submit.prevent="submitSearch">
			<label class="group flex items-center gap-2.5 h-11 pl-3.5 pr-2 rounded-sheet border border-ink-deep/45 bg-white cursor-text transition-colors hover:border-ink-deep/70 focus-within:border-brand focus-within:outline-2 focus-within:outline-brand focus-within:hover:border-brand">
				<Search class="size-[18px] shrink-0 text-ink-deep/55 transition-colors group-focus-within:text-brand" aria-hidden="true" />
				<input
					ref="searchInput"
					v-model="search"
					:aria-label="text('Search roles', 'Rechercher des offres')"
					aria-keyshortcuts="/"
					class="min-w-0 w-full border-0 bg-transparent p-0 outline-none focus:ring-0 focus-visible:outline-none text-[15px] text-ink-deep placeholder:text-ink-deep/45 [&::-webkit-search-cancel-button]:appearance-none"
					type="search"
					enterkeyhint="search"
					:placeholder="narrow ? text('Search', 'Rechercher') : text('Search roles, companies, skills…', 'Rechercher une offre, une entreprise, une compétence…')"
				>
				<button v-if="search" type="button" class="grid place-items-center size-7 shrink-0 rounded-sheet text-ink-deep/55 transition-colors hover:bg-ice hover:text-ink-deep focus-visible:outline-2 focus-visible:outline-brand" :aria-label="text('Clear search', 'Effacer la recherche')" @click="clearSearch">
					<X class="size-4" aria-hidden="true" />
				</button>
				<kbd v-else class="grid place-items-center min-w-[22px] h-[22px] px-1.5 shrink-0 rounded-[2px] border border-rule bg-ice font-sans text-[12px] font-semibold text-ink-deep/60 group-focus-within:hidden max-[680px]:hidden" :title="text('Press / to search', 'Appuyez sur / pour rechercher')" aria-hidden="true">/</kbd>
			</label>
		</form>

		<div class="ml-auto flex items-center gap-1.5 shrink-0">
			<Button v-if="isCompany" size="sm" class="max-[680px]:w-10 max-[680px]:px-0" :href="route('opportunities.create')" :aria-label="text('Post role', 'Publier une offre')">
				<Plus aria-hidden="true" /><span class="max-[680px]:hidden">{{ text('Post role', 'Publier une offre') }}</span>
			</Button>

			<LanguageMenu account filled class="max-[680px]:hidden" />

			<CreditsMenu v-if="showCredits" />

			<Button v-if="user?.notifications" variant="quiet" size="sm" square class="relative" :aria-label="unread ? text(`Notifications, ${unread} unread`, `Notifications, ${unread} non lues`) : 'Notifications'" @click="$emit('notifications')">
				<Bell class="!size-5" aria-hidden="true" />
				<span v-if="unread" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-[2px] bg-marker text-ink-deep text-[10.5px] font-bold grid place-items-center tabular-nums">{{ unread > 9 ? '9+' : unread }}</span>
			</Button>

			<div ref="menu" class="relative" @keydown.esc="menuOpen = false">
				<button
					class="flex items-center gap-2.5 h-11 pl-1 pr-2 rounded-sheet transition-colors hover:bg-ice focus-visible:outline-2 focus-visible:outline-brand"
					type="button"
					aria-haspopup="menu"
					:aria-expanded="menuOpen"
					:aria-label="text('Account menu', 'Menu du compte')"
					@click="menuOpen = !menuOpen"
				>
					<span class="size-9 rounded-sheet grid place-items-center text-white font-bold text-[13px] bg-brand">{{ initials }}</span>
					<span class="text-left leading-tight max-[760px]:hidden">
						<b class="block text-[14px] font-semibold max-w-[140px] truncate">{{ user?.name }}</b>
						<span class="block text-[12.5px] text-ink-deep/60">{{ roleLabel }}</span>
					</span>
					<ChevronDown class="size-4 text-ink-deep/55 max-[760px]:hidden" aria-hidden="true" />
				</button>

				<Transition enter-active-class="transition duration-100" enter-from-class="opacity-0 -translate-y-1" leave-active-class="transition duration-75" leave-to-class="opacity-0">
					<div v-if="menuOpen" class="absolute right-0 top-[calc(100%+8px)] w-64 rounded-sheet border border-ink-deep/15 bg-white p-1.5 z-30" role="menu">
						<div class="px-3 py-2.5 border-b border-rule mb-1.5">
							<b class="block text-[14.5px] font-semibold truncate">{{ user?.name }}</b>
							<span class="block text-[13px] text-ink-deep/60 truncate">{{ user?.email }}</span>
						</div>
						<Link :class="[menuItem, 'text-ink-deep hover:bg-ice hover:text-brand']" role="menuitem" :href="route('profile.show')" @click="menuOpen = false"><CircleUserRound class="size-4 text-ink-deep/55" />{{ text('Profile', 'Profil') }}</Link>
						<Link :class="[menuItem, 'text-ink-deep hover:bg-ice hover:text-brand']" role="menuitem" :href="route('settings')" @click="menuOpen = false"><Settings class="size-4 text-ink-deep/55" />{{ text('Settings', 'Paramètres') }}</Link>
						<div class="hidden max-[680px]:flex items-center justify-between gap-3 px-3 py-2 text-[14.5px] text-ink-deep">
							<span class="flex items-center gap-2.5"><Languages class="size-4 text-ink-deep/55" aria-hidden="true" />{{ text('Language', 'Langue') }}</span>
							<span class="flex gap-1">
								<button v-for="code in ['en', 'fr']" :key="code" type="button" class="rounded-sheet px-2.5 py-1 text-[13px] font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-brand" :class="(fr ? 'fr' : 'en') === code ? 'bg-brand text-white' : 'bg-ice text-ink-deep hover:bg-blue-100'" :aria-pressed="(fr ? 'fr' : 'en') === code" :lang="code" @click="(fr ? 'fr' : 'en') !== code && saveLanguage(code)">{{ code.toUpperCase() }}</button>
							</span>
						</div>
						<div class="h-px bg-rule my-1.5"></div>
						<button :class="[menuItem, 'text-red-700 hover:bg-red-50 hover:text-red-800']" role="menuitem" type="button" @click="logout"><LogOut class="size-4 text-red-600" />{{ text('Log out', 'Se déconnecter') }}</button>
					</div>
				</Transition>
			</div>
		</div>
	</header>
</template>
