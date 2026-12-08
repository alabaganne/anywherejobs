<script setup>
import { ArrowLeft, Search, Send } from '@lucide/vue';
import { computed, h, nextTick, onMounted, ref, watch } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Field from '@/Components/Ui/Field.vue';
import { logoColor } from '@/utils/brand';
import { useText } from '@/composables/useText';

const { fr, text } = useText();
const kindLabel = (type) => (fr.value ? { company: 'Entreprise', candidate: 'Candidat', admin: 'Administrateur' }[type] : null) || type;

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'messages', fill: true }, () => page),
});

const props = defineProps({
	contacts: { type: Array, default: () => [] },
	selectedContact: { type: Object, default: null },
});

const page = usePage();
const me = computed(() => page.props.auth?.user);

const initialsFor = (name) =>
	(name || '')
		.split(/\s+/)
		.map((word) => word[0])
		.filter(Boolean)
		.slice(0, 2)
		.join('')
		.toUpperCase();

const search = ref('');
const mobileThreadVisible = ref(true);
const visibleContacts = computed(() =>
	props.contacts.filter(
		(contact) => !search.value || contact.name.toLowerCase().includes(search.value.trim().toLowerCase())
	)
);

const isUnread = (contact) =>
	contact.latest_message &&
	contact.latest_message.to_id === me.value?.id &&
	!contact.latest_message.read_at;

const pick = (contact) => {
	router.get(route('messages.index'), { user_id: contact.id }, { preserveState: false, preserveScroll: true });
};

const form = useForm({ to_id: null, text: '' });

const thread = ref(null);
const scrollToBottom = () => nextTick(() => thread.value && (thread.value.scrollTop = thread.value.scrollHeight));

const sendError = ref('');

const send = () => {
	if (form.processing || !form.text.trim() || !props.selectedContact) return;
	sendError.value = '';
	form.to_id = props.selectedContact.id;
	form.post(route('messages.store'), {
		preserveScroll: true,
		onSuccess: () => {
			form.reset('text');
			scrollToBottom();
		},
		onHttpException: (response) => {
			sendError.value = response.status === 403
				? text('You can’t message this account yet. Companies can reply once you apply or write to them first.', 'Vous ne pouvez pas encore écrire à ce compte. Les entreprises peuvent répondre une fois que vous avez postulé ou leur avez écrit en premier.')
				: response.status === 429 ? text('You are sending messages too fast. Please wait a minute.', 'Vous envoyez des messages trop vite. Patientez une minute.') : text('Your message could not be sent. Please try again.', 'Votre message n’a pas pu être envoyé. Réessayez.');
			return false;
		},
	});
};

watch(() => props.selectedContact?.messages?.length, scrollToBottom);

onMounted(() => {
	scrollToBottom();

	// Realtime messaging is currently disabled.
	// Keep this Echo listener commented out so it can be restored later after
	// broadcast/WebSocket configuration is available again.
	// if (!window.Echo || !me.value) return;
	// window.Echo.private('user.' + me.value.id).listen('.messages', () => {
	// 	if (route().current('messages.index')) router.reload();
	// });
});
</script>

<template>
	<div class="flex-1 grid grid-cols-[340px_1fr] min-h-0 max-[860px]:grid-cols-1">
		<!-- CONVERSATION LIST -->
		<aside class="border-r border-rule bg-white flex flex-col min-h-0" :class="{ 'max-[860px]:hidden': selectedContact && mobileThreadVisible }">
			<div class="px-5 pt-5 pb-3.5 border-b border-rule shrink-0">
				<div class="flex items-baseline justify-between mb-3.5">
					<h1 class="text-[20px] leading-[1.3] font-bold text-ink-deep">Messages</h1>
					<span class="text-[13px] text-ink-deep/60 font-medium">{{ contacts.length }} {{ text(contacts.length === 1 ? 'conversation' : 'conversations', contacts.length > 1 ? 'conversations' : 'conversation') }}</span>
				</div>
				<Field v-model="search" :icon="Search" type="text" :placeholder="text('Search conversations', 'Rechercher une conversation')" :aria-label="text('Search conversations', 'Rechercher une conversation')" />
			</div>
			<div class="overflow-y-auto flex-1 min-h-0">
				<button
					v-for="contact in visibleContacts"
					:key="contact.id"
					class="flex w-full cursor-pointer gap-3 border-b border-rule py-3.5 pr-[18px] pl-[21px] text-left transition-colors hover:bg-ice"
					:class="{ 'bg-ice': contact.id === selectedContact?.id }"
					type="button"
					@click="pick(contact)"
				>
					<span class="w-[46px] h-[46px] rounded-sheet shrink-0 grid place-items-center text-white font-semibold text-[15px]" :style="{ background: logoColor(contact.name) }">{{ initialsFor(contact.name) }}</span>
					<span class="flex-1 min-w-0">
						<span class="flex items-baseline justify-between gap-2">
							<b class="text-[14.5px] font-semibold whitespace-nowrap overflow-hidden text-ellipsis">{{ contact.name }}</b>
							<span class="text-[11.5px] text-ink-deep/60 shrink-0 font-medium">{{ contact.latest_message?.created_at }}</span>
						</span>
						<span class="block text-xs text-brand font-medium my-px mb-1 capitalize">{{ kindLabel(contact.userable_type) }}</span>
						<span class="block overflow-hidden text-[13px] leading-[1.4] text-ellipsis whitespace-nowrap" :class="isUnread(contact) ? 'font-semibold text-ink-deep' : 'text-ink-deep/60'">{{ contact.latest_message?.text }}</span>
					</span>
				</button>
				<div v-if="!visibleContacts.length" class="px-5 py-8 text-[14px] text-ink-deep/60">{{ text('No conversations yet.', 'Aucune conversation pour le moment.') }}</div>
			</div>
		</aside>

		<!-- THREAD -->
		<section v-if="selectedContact" class="flex flex-col min-h-0 bg-ice" :class="{ 'max-[860px]:hidden': !mobileThreadVisible }">
			<div class="shrink-0 bg-white border-b border-rule px-6 py-3.5 flex items-center gap-[13px]">
				<Button variant="quiet" size="sm" square class="hidden max-[860px]:inline-flex shrink-0" :aria-label="text('Back to conversations', 'Retour aux conversations')" @click="mobileThreadVisible = false"><ArrowLeft /></Button>
				<div class="w-11 h-11 rounded-sheet grid place-items-center text-white font-semibold text-[15px]" :style="{ background: logoColor(selectedContact.name) }">{{ initialsFor(selectedContact.name) }}</div>
				<div class="flex-1 min-w-0">
					<b class="text-base font-semibold block">{{ selectedContact.name }}</b>
					<span class="text-[12.5px] text-ink-deep/60">{{ selectedContact.email }}</span>
				</div>
			</div>

			<div ref="thread" class="flex-1 overflow-y-auto px-6 py-[22px] flex flex-col gap-1 min-h-0">
				<div
					v-for="message in selectedContact.messages || []"
					:key="message.id"
					class="mb-[3px] max-w-[64%] rounded-sheet px-[15px] py-[11px] text-[14.5px] leading-[1.5]"
					:class="message.from_id === me?.id ? 'self-end bg-brand text-white' : 'self-start border border-rule bg-white text-ink-deep'"
				>{{ message.text }}<span class="mt-[5px] block text-[10.5px] font-medium opacity-70" :class="{ 'text-right': message.from_id === me?.id }">{{ message.created_at }}</span></div>
			</div>

			<p v-if="form.errors.text || form.errors.to_id || sendError" class="shrink-0 bg-white px-6 pt-3 text-[13.5px] text-red-700" role="alert">{{ form.errors.text || form.errors.to_id || sendError }}</p>
			<div class="shrink-0 bg-white border-t border-rule px-6 py-3.5 flex items-end gap-3">
				<div class="flex-1">
					<input v-model="form.text" class="fld" type="text" maxlength="5000" :placeholder="text('Write a message…', 'Écrivez un message…')" :aria-label="text('Write a message', 'Écrire un message')" :aria-invalid="!!form.errors.text" @keydown.enter="send">
				</div>
				<Button square class="shrink-0" :aria-label="text('Send message', 'Envoyer le message')" :disabled="form.processing || !form.text.trim()" @click="send"><Send aria-hidden="true" /></Button>
			</div>
		</section>

		<section v-else class="flex flex-col items-center justify-center min-h-0 bg-ice text-center px-6 max-[860px]:hidden">
			<h2 class="mb-2 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('No conversation selected', 'Aucune conversation sélectionnée') }}</h2>
			<p class="text-ink-deep/70 text-[15px] max-w-[340px]">{{ text('Start a conversation from a company’s page or one of your applications, and it will show up here.', 'Démarrez une conversation depuis la page d’une entreprise ou l’une de vos candidatures, et elle apparaîtra ici.') }}</p>
		</section>
	</div>
</template>
