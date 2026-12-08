<script setup>
import Button from '@/Components/Ui/Button.vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, ChevronDown } from '@lucide/vue';
import PublicLayout from '@/Layouts/Public.vue';
import GuideCard from '@/Components/Blog/GuideCard.vue';
import ClosingBanner from '@/Components/Landing/ClosingBanner.vue';
import { guideImage } from '@/Components/Blog/guideImages';

const props = defineProps({
	post: { type: Object, required: true },
	translation: { type: String, default: null },
	related: { type: Array, default: () => [] },
});
const page = usePage();
const fr = computed(() => props.post.locale === 'fr');
const text = (en, french) => fr.value ? french : en;
const prefix = computed(() => fr.value ? '/fr' : '');
const formatDate = (date) => new Date(date).toLocaleDateString(fr.value ? 'fr-FR' : 'en', { month: 'long', day: 'numeric', year: 'numeric' });
const updated = computed(() => props.post.updated_at && props.post.updated_at !== props.post.published_at);
const image = computed(() => guideImage(props.post));
const toc = computed(() => props.post.toc?.length > 1 ? props.post.toc : []);

// Marks the section being read in the "On this page" list.
const current = ref('');
let watcher = null;
onMounted(() => {
	const headings = toc.value.map((item) => document.getElementById(item.id)).filter(Boolean);
	if (!headings.length || !('IntersectionObserver' in window)) return;
	watcher = new IntersectionObserver((entries) => {
		for (const entry of entries) if (entry.isIntersecting) current.value = entry.target.id;
	}, { rootMargin: '-110px 0px -65% 0px' });
	headings.forEach((heading) => watcher.observe(heading));
});
onBeforeUnmount(() => watcher?.disconnect());
const tocLink = (id) => ['focus-ring block rounded-sheet px-3 py-2 text-[14.5px] leading-[1.5] transition-colors duration-150 hover:bg-ice hover:text-brand', current.value === id ? 'bg-ice text-ink-deep' : 'text-ink-deep/70'];
</script>

<template>
	<PublicLayout>
		<div class="landing">
			<article :lang="post.locale">
				<header class="hero-dark">
					<div class="public-container relative z-[1] max-w-[880px]! text-center" :class="image ? 'pt-10 pb-40 max-[768px]:pt-6 max-[768px]:pb-28' : 'pt-10 pb-16 max-[768px]:pt-6 max-[768px]:pb-12'">
						<nav class="hero-enter flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[15px]" :aria-label="text('Guides', 'Guides')">
							<Link :href="`${prefix}/blog`" class="group focus-ring inline-flex min-h-11 items-center gap-2 rounded-[3px] text-mist transition-colors duration-180 hover:text-white"><ArrowLeft class="size-4 transition-transform duration-200 ease-out-expo group-hover:-translate-x-[3px] motion-reduce:transition-none" aria-hidden="true" />{{ text('All guides', 'Tous les guides') }}</Link>
							<Link v-if="translation" :href="translation" class="chip-dark focus-ring" :hreflang="fr ? 'en' : 'fr'" :lang="fr ? 'en' : 'fr'">{{ text('Lire en français', 'Read in English') }}</Link>
						</nav>
						<h1 class="hero-title hero-enter mt-5" style="--i: 1">{{ post.title }}</h1>
						<p class="hero-lead hero-enter mx-auto max-w-[680px]" style="--i: 2">{{ post.excerpt }}</p>
						<p class="hero-enter mt-6 flex flex-wrap items-center justify-center gap-x-2.5 gap-y-2 text-[14.5px] text-mist-2 tabular-nums max-[768px]:mt-5" style="--i: 3">
							<span v-if="post.draft || post.category" class="inline-flex items-center justify-center gap-2.5 max-[540px]:basis-full">
								<span v-if="post.draft" class="rounded-sheet bg-amber-300 px-2.5 py-1 text-[12.5px] font-medium text-ink-deep">{{ text('Draft', 'Brouillon') }}</span>
								<span v-if="post.category" class="text-white">{{ post.category }}</span>
							</span>
							<span v-if="post.category" class="max-[540px]:hidden" aria-hidden="true">·</span>
							<span class="whitespace-nowrap"><time :datetime="post.published_at">{{ formatDate(post.published_at) }}</time> · {{ post.read_time }} {{ text('min read', 'min de lecture') }}</span>
						</p>
					</div>
				</header>

				<div v-if="image" class="public-container hero-overlap max-w-[880px]!">
					<img :src="image.src" :alt="image.alt" :width="image.width" :height="image.height" fetchpriority="high" decoding="async" class="h-auto w-full rounded-sheet bg-ice" />
				</div>

				<div class="public-container max-w-[1040px]! pt-section-sm pb-section" :class="toc.length && 'grid gap-x-16 min-[1024px]:grid-cols-[minmax(0,660px)_240px] min-[1024px]:justify-between'">
					<div class="min-w-0 max-w-[660px]" :class="!toc.length && 'mx-auto'">
						<details v-if="toc.length" class="group mb-10 rounded-sheet bg-ice min-[1024px]:hidden">
							<summary class="focus-ring flex min-h-[52px] cursor-pointer list-none items-center justify-between gap-4 rounded-sheet px-5 text-[15px] font-medium text-ink-deep [&::-webkit-details-marker]:hidden">{{ text('On this page', 'Sur cette page') }}<ChevronDown class="size-[18px] shrink-0 text-brand transition-transform duration-200 ease-out-expo group-open:rotate-180 motion-reduce:transition-none" aria-hidden="true" /></summary>
							<ul class="grid gap-0.5 px-2 pb-3">
								<li v-for="item in toc" :key="item.id"><a :href="`#${item.id}`" class="focus-ring flex min-h-11 items-center rounded-sheet px-3 py-2 text-[15px] leading-[1.5] text-ink-deep/70 hover:bg-white hover:text-brand">{{ item.text }}</a></li>
							</ul>
						</details>

						<div class="nw-prose" v-html="post.html"></div>

						<section v-if="post.faq?.length" class="mt-16" aria-labelledby="faq-title">
							<h2 id="faq-title" class="text-[length:clamp(26px,2.6vw,32px)] leading-[1.25] text-ink-deep">{{ text('Frequently asked questions', 'Questions fréquentes') }}</h2>
							<div class="faq-list mt-8">
								<details v-for="item in post.faq" :key="item.q" class="faq-item">
									<summary class="focus-ring">{{ item.q }}<span class="faq-toggle" aria-hidden="true"><ChevronDown /></span></summary>
									<p>{{ item.a }}</p>
								</details>
							</div>
						</section>

						<section v-if="post.links?.length" class="mt-16 rounded-sheet bg-ice p-7 max-[768px]:p-5" aria-labelledby="links-title">
							<h2 id="links-title" class="text-[20px] font-medium text-ink-deep">{{ text('Browse matching roles', 'Voir les offres correspondantes') }}</h2>
							<ul class="mt-5 flex flex-wrap gap-3">
								<li v-for="link in post.links" :key="link.href"><Link :href="link.href" class="chip group focus-ring max-[768px]:min-h-11">{{ link.label }}<ArrowRight class="card-arrow" aria-hidden="true" /></Link></li>
							</ul>
						</section>

						<div class="mt-16 flex items-center gap-4 border-t border-rule pt-8">
							<span class="grid size-12 shrink-0 place-items-center rounded-sheet bg-brand text-[16px] font-medium text-white" aria-hidden="true">AB</span>
							<p class="text-[15px] leading-[1.6] text-ink-deep/70">
								{{ text('Written by', 'Écrit par') }} <a href="https://www.alabaganne.com/" class="focus-ring rounded-[2px] font-medium text-ink-deep underline decoration-ink-deep/25 underline-offset-4 transition-colors duration-180 hover:text-brand hover:decoration-current">Ala Baganne</a>, {{ text(`founder of ${appName}`, `fondateur du site ${appName}`) }}.
								<template v-if="updated"><br />{{ text('Updated on', 'Mis à jour le') }} <time :datetime="post.updated_at">{{ formatDate(post.updated_at) }}</time>.</template>
							</p>
						</div>
					</div>

					<aside v-if="toc.length" class="max-[1023px]:hidden">
						<nav class="sticky top-28" :aria-label="text('On this page', 'Sur cette page')">
							<p class="px-3 text-[14px] font-medium text-ink-deep" aria-hidden="true">{{ text('On this page', 'Sur cette page') }}</p>
							<ul class="mt-3 grid gap-0.5">
								<li v-for="item in toc" :key="item.id"><a :href="`#${item.id}`" :class="tocLink(item.id)" :aria-current="current === item.id ? 'location' : undefined">{{ item.text }}</a></li>
							</ul>
						</nav>
					</aside>
				</div>
			</article>

			<section v-if="related.length" class="section border-t border-rule" aria-labelledby="related-title">
				<div class="public-container">
					<div class="section-intro">
						<h2 id="related-title" class="section-title">{{ text('More', 'Autres') }} <span class="accent">{{ text('guides', 'guides') }}</span></h2>
					</div>
					<div class="guide-grid"><GuideCard v-for="item in related" :key="item.slug" :post="item" /></div>
					<div class="mt-12 flex justify-center max-[768px]:mt-9"><Button :href="`${prefix}/blog`" variant="secondary" class="focus-ring">{{ text('View all guides', 'Voir tous les guides') }}</Button></div>
				</div>
			</section>

			<ClosingBanner :title="text(`Put it into practice on ${appName}`, `Passez à l’action sur ${appName}`)" :body="text('See jobs and internships in Tunisia and remote, with clear sources and application details.', 'Découvrez des emplois et des stages en Tunisie et à distance, avec des sources et des conditions claires.')">
				<Button :href="`${prefix}/opportunities`" variant="light" class="focus-ring">{{ text('See all roles', 'Voir les offres') }}</Button>
				<Button v-if="!page.props.auth?.user" :href="`${prefix}/register`" variant="ghost" class="focus-ring">{{ text('Create an account', 'Créer un compte') }}</Button>
			</ClosingBanner>
		</div>
	</PublicLayout>
</template>

<style src="./Show.css"></style>
