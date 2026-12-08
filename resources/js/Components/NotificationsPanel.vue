<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Bell, BellOff, Trash2, X } from '@lucide/vue';
import Button from '@/Components/Ui/Button.vue';
import Tag from '@/Components/Ui/Tag.vue';
import { useText } from '@/composables/useText';

const { text } = useText();

const props = defineProps({
	open: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);

const page = usePage();
const notifications = computed(() => page.props.auth?.user?.notifications?.data ?? []);
const unreadCount = computed(() => page.props.auth?.user?.notifications?.unread_count ?? 0);

const panel = ref(null);
const closeButton = ref(null);
let returnFocusTo = null;

// Keep Tab inside the open panel and close it with Escape.
const onKeydown = (event) => {
	if (event.key === 'Escape') return emit('close');
	if (event.key !== 'Tab' || !panel.value) return;
	const items = [...panel.value.querySelectorAll('button, [href], [tabindex]:not([tabindex="-1"])')];
	if (!items.length) return;
	const first = items[0];
	const last = items[items.length - 1];
	if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
	else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
};

watch(
	() => props.open,
	async (open) => {
		document.body.style.overflow = open ? 'hidden' : '';
		if (open) {
			returnFocusTo = document.activeElement;
			window.addEventListener('keydown', onKeydown);
			await nextTick();
			closeButton.value?.$el?.focus();
		} else {
			window.removeEventListener('keydown', onKeydown);
			returnFocusTo?.focus?.();
		}
	}
);

onBeforeUnmount(() => {
	window.removeEventListener('keydown', onKeydown);
	document.body.style.overflow = '';
});

// Marks the notification read server-side, which then redirects to its action page.
const openNotification = (notification) => {
	emit('close');
	router.post(route('notifications.store', notification.id));
};

const clearAll = () => {
	if (!confirm(text('Delete all your notifications? This cannot be undone.', 'Supprimer toutes vos notifications ? Cette action est irréversible.'))) return;
	router.delete(route('notifications.clear'), { preserveScroll: true });
};
</script>

<template>
	<Teleport to="body">
		<Transition
			enter-active-class="transition-opacity duration-200"
			enter-from-class="opacity-0"
			leave-active-class="transition-opacity duration-200"
			leave-to-class="opacity-0"
		>
			<div v-if="open" class="fixed inset-0 z-40 bg-ink-deep/45" @click="emit('close')"></div>
		</Transition>

		<Transition
			enter-active-class="transition-transform duration-300 ease-out"
			enter-from-class="translate-x-full"
			leave-active-class="transition-transform duration-200 ease-in"
			leave-to-class="translate-x-full"
		>
			<aside
				v-if="open"
				ref="panel"
				class="fixed top-0 right-0 z-50 h-full w-[400px] max-w-[92vw] bg-white border-l border-rule flex flex-col"
				role="dialog"
				aria-modal="true"
				aria-labelledby="notifications-title"
			>
				<header class="flex items-center gap-3 px-6 py-5 border-b border-rule">
					<h2 id="notifications-title" class="text-[20px] leading-[1.3] font-bold text-ink-deep">Notifications</h2>
					<Tag v-if="unreadCount" tone="info">{{ text(`${unreadCount} new`, `${unreadCount} ${unreadCount > 1 ? 'nouvelles' : 'nouvelle'}`) }}</Tag>
					<Button
						ref="closeButton"
						variant="quiet"
						size="sm"
						square
						class="ml-auto"
						:aria-label="text('Close notifications', 'Fermer les notifications')"
						@click="emit('close')"
					><X /></Button>
				</header>

				<div v-if="notifications.length" class="flex-1 overflow-y-auto">
					<button
						v-for="notification in notifications"
						:key="notification.id"
						class="w-full text-left flex gap-3.5 px-6 py-[18px] border-b border-rule transition-colors cursor-pointer"
						:class="notification.read_at ? 'hover:bg-ice' : 'bg-ice/60 hover:bg-ice'"
						type="button"
						@click="openNotification(notification)"
					>
						<span
							class="w-10 h-10 rounded-sheet grid place-items-center shrink-0"
							:class="notification.read_at ? 'bg-ice text-ink-deep/45' : 'bg-brand text-white'"
						><Bell :size="18" /></span>
						<span class="flex-1 min-w-0">
							<b class="block text-[14px] font-semibold text-ink-deep leading-snug">{{ notification.data.title }}</b>
							<span class="block text-[13.5px] text-ink-deep/70 leading-[1.55] mt-0.5">{{ notification.data.body_text }}</span>
							<span class="block text-xs text-ink-deep/60 mt-1.5">{{ notification.created_at }}</span>
						</span>
						<span v-if="!notification.read_at" class="w-2 h-2 rounded-full bg-brand mt-2 shrink-0" aria-hidden="true"></span>
						<span v-if="!notification.read_at" class="sr-only">{{ text('Unread', 'Non lue') }}</span>
					</button>
				</div>

				<div v-else class="flex-1 grid place-items-center px-8">
					<div class="text-center">
						<div class="w-14 h-14 rounded-sheet bg-ice grid place-items-center text-ink-deep/45 mx-auto mb-4"><BellOff :size="22" /></div>
						<b class="block text-[16px] font-semibold text-ink-deep">{{ text('You’re all caught up', 'Vous êtes à jour') }}</b>
						<p class="text-[13.5px] text-ink-deep/60 mt-1">{{ text('Application updates will show up here.', 'Les mises à jour de vos candidatures apparaîtront ici.') }}</p>
					</div>
				</div>

				<footer v-if="notifications.length" class="px-6 py-4 border-t border-rule bg-white">
					<Button variant="danger" block @click="clearAll"><Trash2 /> {{ text('Clear all notifications', 'Effacer toutes les notifications') }}</Button>
				</footer>
			</aside>
		</Transition>
	</Teleport>
</template>
