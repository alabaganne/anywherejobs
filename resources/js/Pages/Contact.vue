<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/Public.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Field from '@/Components/Ui/Field.vue';
import { previousPageUrl } from '@/composables/usePreviousPage';
import { siteName } from '@/brand';

const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const user = computed(() => page.props.auth?.user);
const contactEmail = 'alabaganne9@gmail.com';

const topics = computed(() => [
	{ value: 'help', icon: 'lifebuoy', label: text('Get help', 'Obtenir de l’aide'), hint: text('Stuck with your account, an application or a page.', 'Bloqué avec votre compte, une candidature ou une page.'), placeholder: text('Tell us what you are trying to do and where you are stuck.', 'Dites-nous ce que vous essayez de faire et où vous bloquez.') },
	{ value: 'bug', icon: 'bug', label: text('Report a bug', 'Signaler un bug'), hint: text('Something is broken, wrong or will not load.', 'Quelque chose ne marche pas, s’affiche mal ou ne charge pas.'), placeholder: text('What did you do, what did you expect, and what happened instead?', 'Qu’avez-vous fait, à quoi vous attendiez-vous et que s’est-il passé ?') },
	{ value: 'feature', icon: 'light-bulb', label: text('Suggest a feature', 'Proposer une idée'), hint: text(`Something ${siteName()} should do or do better.`, `Ce que ${siteName()} devrait faire, ou mieux faire.`), placeholder: text(`What would you like ${siteName()} to do, and how would it help you?`, `Que voudriez-vous que ${siteName()} fasse, et en quoi cela vous aiderait ?`) },
	{ value: 'listing', icon: 'exclamation-triangle', label: text('Problem with a listing', 'Problème avec une offre'), hint: text('Wrong details, a dead link or a suspicious role.', 'Infos fausses, lien mort ou offre suspecte.'), placeholder: text('What is wrong with this listing?', 'Quel est le problème avec cette offre ?') },
	{ value: 'business', icon: 'briefcase', label: text('Hiring or partnership', 'Recrutement ou partenariat'), hint: text('Post roles, share a job feed or work with us.', 'Publier des offres, partager un flux ou travailler avec nous.'), placeholder: text('Tell us about your company or project.', 'Parlez-nous de votre entreprise ou de votre projet.') },
	{ value: 'other', icon: 'chat-alt-2', label: text('Something else', 'Autre chose'), hint: text('Any other question or comment.', 'Toute autre question ou remarque.'), placeholder: text('How can we help?', 'Comment pouvons-nous vous aider ?') },
]);

const askedTopic = new URLSearchParams(page.url.split('?')[1] ?? '').get('topic');
const form = useForm({
	name: user.value?.name ?? '',
	email: user.value?.email ?? '',
	topic: ['help', 'bug', 'feature', 'listing', 'business', 'other'].includes(askedTopic) ? askedTopic : 'help',
	message: '',
	page_url: '',
	screenshot: null,
	website: '',
});
const topic = computed(() => topics.value.find((item) => item.value === form.topic));
const asksForPage = computed(() => ['help', 'bug', 'listing'].includes(form.topic));
const asksForScreenshot = computed(() => ['help', 'bug'].includes(form.topic));
const pageFilled = ref(false);
const sent = ref(false);
const label = 'mb-2 block text-[14px] font-medium text-ink-deep';
const error = 'mt-2 text-[13px] leading-[1.6] text-red-700';
const answer = 'grid size-10 shrink-0 place-items-center rounded-sheet bg-ice text-brand';
const link = 'focus-ring rounded-[2px] font-medium text-brand underline decoration-brand/30 underline-offset-4 transition-colors duration-180 hover:text-ink-deep hover:decoration-current';
const hint = 'mt-2 text-[13px] leading-[1.6] text-ink-deep/60';

onMounted(() => {
	form.page_url = previousPageUrl();
	pageFilled.value = !!form.page_url;
});

const pickScreenshot = (event) => { form.screenshot = event.target.files[0] ?? null; };

const submit = () => form
	.transform((data) => ({ ...data, page_url: asksForPage.value ? data.page_url : '', screenshot: asksForScreenshot.value ? data.screenshot : null }))
	.post('/contact', {
		preserveScroll: true,
		onSuccess: () => { sent.value = true; pageFilled.value = false; form.reset('message', 'page_url', 'screenshot'); },
		// Take the person to the first field that needs fixing.
		onError: () => nextTick(() => document.querySelector('#message-form [aria-invalid="true"]')?.focus()),
	});
</script>

<template>
	<PublicLayout>
		<div class="landing bg-ice">
			<PageHeader variant="board" title-id="contact-title" overlap :description="text('Ask for help with anything, report a bug or suggest a feature. We read every message and answer by email.', 'Demandez de l’aide sur n’importe quel sujet, signalez un bug ou proposez une idée. Nous lisons chaque message et répondons par e-mail.')">
				<template #title>{{ text('Help and', 'Aide et') }} <span class="accent">{{ text('contact', 'contact') }}</span></template>
			</PageHeader>

			<div class="public-container hero-overlap grid items-start gap-8 pb-section min-[1024px]:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)] max-[768px]:gap-6">
				<Card tag="section" aria-labelledby="message-title">
					<h2 id="message-title" class="text-[length:clamp(24px,2.4vw,30px)] leading-[1.25] text-ink-deep">{{ text('Send us a message', 'Envoyez-nous un message') }}</h2>

					<div v-if="sent" class="mt-7 flex gap-3.5 rounded-sheet bg-green-50 px-6 py-[22px]" role="status">
						<Icon name="check-circle" class="size-6 shrink-0 text-green-600" />
						<div>
							<p class="font-medium text-ink-deep">{{ text('Thanks, your message is on its way.', 'Merci, votre message est bien parti.') }}</p>
							<p class="mt-1 text-ink-deep/70">{{ text('We will reply to', 'Nous répondrons à') }} {{ form.email }}.</p>
							<Button variant="quiet" size="sm" class="mt-3" @click="sent = false">{{ text('Send another message', 'Envoyer un autre message') }}</Button>
						</div>
					</div>

					<form v-else id="message-form" class="mt-7 grid gap-6" novalidate :aria-busy="form.processing" @submit.prevent="submit">
						<fieldset>
							<legend :class="label">{{ text('What is it about?', 'Quel est le sujet ?') }}</legend>
							<div class="grid grid-cols-3 gap-3 max-[640px]:grid-cols-2">
								<label v-for="item in topics" :key="item.value" :class="['group relative m-0 flex cursor-pointer flex-col gap-1 rounded-sheet border p-4 transition-colors duration-180 has-[input:focus-visible]:outline-2 has-[input:focus-visible]:outline-offset-2 has-[input:focus-visible]:outline-brand', form.topic === item.value ? 'border-brand bg-ice' : 'border-rule bg-white hover:border-brand/60 active:bg-ice']">
									<input v-model="form.topic" type="radio" name="topic" :value="item.value" class="sr-only" />
									<Icon v-if="form.topic === item.value" name="check-circle" class="absolute top-3.5 right-3.5 size-[19px] text-brand" /><span v-else class="absolute top-4 right-4 size-[17px] rounded-full border border-rule transition-colors duration-180 group-hover:border-brand" aria-hidden="true"></span>
									<Icon :name="item.icon" class="size-[22px] text-brand" />
									<span class="mt-1.5 text-[14px] leading-[1.35] font-medium text-ink-deep">{{ item.label }}</span>
									<span class="text-[12.5px] leading-[1.5] text-ink-deep/70 max-[640px]:hidden">{{ item.hint }}</span>
								</label>
							</div>
							<p v-if="form.errors.topic" :class="error" role="alert">{{ form.errors.topic }}</p>
						</fieldset>
						<div class="grid grid-cols-2 gap-6 max-[640px]:grid-cols-1">
							<Field id="contact-name" v-model="form.name" :label="text('Your name', 'Votre nom')" type="text" autocomplete="name" maxlength="120" required :error="form.errors.name" />
							<Field id="contact-email" v-model="form.email" :label="text('Email address', 'Adresse e-mail')" type="email" autocomplete="email" maxlength="200" required :error="form.errors.email" />
						</div>
						<div>
							<Field id="contact-message" v-model="form.message" as="textarea" :label="text('Message', 'Message')" rows="7" minlength="10" maxlength="5000" required :placeholder="topic.placeholder" :error="form.errors.message" />
							<p id="contact-message-hint" :class="hint">{{ text('Please don’t send passwords or CVs here.', 'N’envoyez ni mot de passe ni CV ici.') }}</p>
						</div>
						<Field v-if="asksForPage" id="contact-url" v-model="form.page_url" :label="form.topic === 'listing' ? text('Link to the listing', 'Lien de l’offre') : text('Page where it happened (optional)', 'Page concernée (facultatif)')" type="url" inputmode="url" maxlength="300" placeholder="https://" :error="form.errors.page_url" :hint="pageFilled ? text('We filled in the page you came from. Change or clear it if it’s not the right one.', 'Nous avons mis la page d’où vous venez. Modifiez-la ou effacez-la si ce n’est pas la bonne.') : ''" />
						<div v-if="asksForScreenshot">
							<label for="contact-screenshot" :class="label">{{ text('Screenshot (optional)', 'Capture d’écran (facultatif)') }}</label>
							<input id="contact-screenshot" type="file" accept="image/png,image/jpeg,image/webp" class="block w-full rounded-sheet text-[14px] text-ink-deep/70 file:mr-3 file:min-h-11 file:cursor-pointer file:rounded-sheet file:border-0 file:bg-ice file:px-4 file:py-2.5 file:font-medium file:text-ink-deep file:transition-colors file:duration-180 hover:file:bg-blue-100" :aria-invalid="!!form.errors.screenshot" :aria-describedby="form.errors.screenshot ? 'contact-screenshot-error contact-screenshot-hint' : 'contact-screenshot-hint'" @change="pickScreenshot" />
							<p v-if="form.errors.screenshot" id="contact-screenshot-error" :class="error">{{ form.errors.screenshot }}</p>
							<p id="contact-screenshot-hint" :class="hint">
								{{ text('PNG, JPG or WebP, up to 5 MB.', 'PNG, JPG ou WebP, 5 Mo maximum.') }}
								<template v-if="form.topic === 'bug'">{{ text('Bug reports also include your browser and device type, to help us find the problem.', 'Les signalements de bug incluent aussi votre navigateur et votre type d’appareil, pour nous aider à trouver le problème.') }}</template>
							</p>
						</div>
						<div class="absolute -left-[10000px] h-px w-px overflow-hidden" aria-hidden="true">
							<label for="contact-website">Website</label>
							<input id="contact-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
						</div>
						<Button type="submit" class="focus-ring justify-self-start disabled:cursor-wait max-[640px]:w-full" :disabled="form.processing">
							{{ form.processing ? text('Sending…', 'Envoi…') : text('Send message', 'Envoyer le message') }}<Icon name="arrow-right" class="action-icon" />
						</Button>
					</form>
				</Card>

				<Card tag="aside" class="min-[1024px]:sticky min-[1024px]:top-[104px]" aria-labelledby="answers-title">
					<div class="flex items-end gap-3 pt-2" aria-hidden="true"><span class="sticky-note size-14 -rotate-3"></span><span class="sheet pinned size-14 rotate-2 border border-rule"></span></div>
					<h2 id="answers-title" class="mt-4 text-[22px] leading-[1.35] text-ink-deep">{{ text('Quick answers', 'Réponses rapides') }}</h2>
					<ul class="mt-6 grid gap-5 text-[15px] leading-[1.65] text-ink-deep/70">
						<li class="flex gap-4"><span :class="answer"><Icon name="lifebuoy" class="size-5" /></span><span>{{ text('Forgot your password?', 'Mot de passe oublié ?') }} <Link :href="`${prefix}/forgot-password`" :class="link">{{ text('Get a reset link', 'Recevoir un lien') }}</Link>.</span></li>
						<li class="flex gap-4"><span :class="answer"><Icon name="mail" class="size-5" /></span><span>{{ text('No confirmation email? Check your spam folder, then ask for a new one from the banner in your dashboard.', 'Pas d’e-mail de confirmation ? Regardez dans vos spams, puis demandez-en un nouveau depuis le bandeau de votre tableau de bord.') }}</span></li>
						<li class="flex gap-4"><span :class="answer"><Icon name="exclamation-triangle" class="size-5" /></span><span>{{ text('To fix or remove a listing, you can also use “Report an issue” on the listing page.', 'Pour corriger ou retirer une offre, vous pouvez aussi utiliser « Signaler un problème » sur la page de l’offre.') }}</span></li>
						<li class="flex gap-4"><span :class="answer"><Icon name="briefcase" class="size-5" /></span><span>{{ text('Employers can post roles for free after creating a company account.', 'Les employeurs peuvent publier des offres gratuitement après avoir créé un compte entreprise.') }}</span></li>
					</ul>
					<div class="mt-8 rounded-sheet bg-ice p-5 text-[14.5px] leading-[1.6] text-ink-deep/70">
						<p>{{ text('Prefer email?', 'Vous préférez l’e-mail ?') }} <a :href="`mailto:${contactEmail}`" class="break-all" :class="link">{{ contactEmail }}</a></p>
						<p class="mt-2"><Link :href="`${prefix}/register?account=company`" :class="link">{{ text('Post a role', 'Publier une offre') }}</Link> · <Link :href="`${prefix}/opportunities`" :class="link">{{ text('Browse roles', 'Voir les offres') }}</Link></p>
					</div>
				</Card>
			</div>
		</div>
	</PublicLayout>
</template>
