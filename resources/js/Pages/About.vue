<script setup>
import Button from '@/Components/Ui/Button.vue';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { ArrowRight, ArrowUpRight, Check } from '@lucide/vue';
import PublicLayout from '@/Layouts/Public.vue';
import ClosingBanner from '@/Components/Landing/ClosingBanner.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';

const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const mission = computed(() => [
	{ title: text('Roles in Tunisia first', 'La Tunisie d’abord'), text: text('Jobs and internships from companies in Tunisia, and remote roles open to people living here, for students and professionals.', 'Des emplois et des stages d’entreprises en Tunisie, et des offres à distance ouvertes aux personnes qui y vivent, pour étudiants et professionnels.') },
	{ title: text('In English and French', 'En français et en anglais'), text: text('Every page and listing in both languages, with the employer’s original text always kept.', 'Chaque page et chaque offre dans les deux langues, avec le texte d’origine de l’employeur conservé.') },
	{ title: text('Help to apply well', 'De l’aide pour bien candidater'), text: text('Clear requirements, unknowns marked as unknown, and a CV and cover letter that fit the role.', 'Des critères clairs, des inconnues signalées comme telles, et un CV et une lettre adaptés au poste.') },
]);
const tools = computed(() => [
	text('Fill your profile from your resume, then check every detail.', 'Remplissez votre profil depuis votre CV, puis vérifiez chaque détail.'),
	text('Get a CV and a cover letter written for any role, in the language of the listing, in English or in French.', 'Obtenez un CV et une lettre écrits pour chaque offre, dans la langue de l’offre, en français ou en anglais.'),
	text('Translate your resume into English or French.', 'Traduisez votre CV en français ou en anglais.'),
	text('Edit everything, then download it or use it to apply.', 'Modifiez tout, puis téléchargez-le ou utilisez-le pour candidater.'),
]);
const checkMark = 'mt-0.5 grid size-6 shrink-0 place-items-center rounded-sheet bg-marker text-ink-deep';
const contact = 'group focus-ring flex min-h-14 items-center justify-between gap-3 rounded-sheet bg-white/10 px-5 py-3.5 font-medium break-all text-white transition-colors duration-180 hover:bg-white hover:text-ink-deep active:bg-ice';
const contactArrow = 'card-arrow size-[18px] text-marker group-hover:text-brand';
</script>

<template>
	<PublicLayout>
		<div class="landing">
			<PageHeader variant="board" title-id="about-title" :description="text(`${appName} brings jobs and internships in Tunisia, and remote roles open to people living here, into one place. It says plainly what each role asks for and helps you apply well.`, `${appName} réunit les emplois et stages en Tunisie, et les offres à distance ouvertes aux personnes qui y vivent. Il dit clairement ce que chaque offre demande et vous aide à bien candidater.`)">
				<template #title>{{ text('Jobs in Tunisia,', 'L’emploi en Tunisie,') }} <span class="accent">{{ text('made clearer.', 'en plus clair.') }}</span></template>
				<template #actions>
					<Button :href="`${prefix}/opportunities`" variant="marker" class="focus-ring">{{ text('See all roles', 'Voir les offres') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
					<Button :href="`${prefix}/companies`" variant="ghost" class="focus-ring">{{ text('See companies', 'Voir les entreprises') }}</Button>
				</template>
				</PageHeader>

			<section class="section" aria-labelledby="mission-title">
				<div class="public-container grid grid-cols-2 items-center gap-20 max-[1024px]:grid-cols-1 max-[1024px]:gap-12">
					<div>
						<h2 id="mission-title" class="section-title">{{ text('Finding work should not depend on', 'Trouver un poste ne devrait pas dépendre de') }} <span class="accent">{{ text('who you know.', 'qui vous connaissez.') }}</span></h2>
						<p class="section-description">{{ text(`Good roles are spread across company sites, job boards and social posts, in two languages, often without the details that matter. ${appName} brings them together so every candidate in Tunisia gets the same fair start.`, `Les bonnes offres sont dispersées entre sites d’entreprises, job boards et publications sur les réseaux, en deux langues, souvent sans les détails importants. ${appName} les réunit pour que chaque candidat en Tunisie parte avec les mêmes chances.`) }}</p>
						<p class="mt-4 max-w-[560px] text-[17px] leading-[1.7] text-pretty text-ink-deep/70">{{ text(`Employers post on ${appName}, and the rest come from approved public sources. Each listing links to the original and shows when it was last checked.`, `Les employeurs publient sur ${appName}, les autres offres viennent de sources publiques autorisées. Chaque offre renvoie vers l’original et indique son dernier contrôle.`) }}</p>
					</div>
					<div class="relative pr-[14%] pb-10" aria-hidden="true">
						<div class="print pinned h-[400px] -rotate-[1deg] border border-rule max-[640px]:h-[280px]"><img src="/site-assets/lebonposte/cafe.webp" alt="" width="1000" height="1000" loading="lazy" decoding="async" class="size-full rounded-[1px] object-cover" /></div>
						<span class="sticky-note absolute right-0 bottom-0 size-[150px] rotate-[3deg] max-[640px]:size-[110px]"></span>
					</div>
				</div>
			</section>

			<section class="band-pale section" aria-labelledby="offer-title">
				<div class="public-container">
					<h2 id="offer-title" class="section-title mb-10 max-[768px]:mb-7">{{ text('What the site covers', 'Ce que couvre le site') }}</h2>
					<dl class="grid grid-cols-3 gap-5 max-[1024px]:grid-cols-1">
						<div v-for="(item, index) in mission" :key="item.title" class="sheet flex flex-col gap-3 border p-8 max-[768px]:p-6" :class="index === 0 ? 'on-dark border-brand bg-brand text-white' : 'border-rule'">
							<dt class="text-[21px] leading-snug font-semibold text-balance" :class="index === 0 ? 'text-white' : 'text-ink-deep'">{{ item.title }}</dt>
							<dd class="text-[16.5px] leading-[1.6] text-pretty" :class="index === 0 ? 'text-white/80' : 'text-ink-deep/70'">{{ item.text }}</dd>
						</div>
					</dl>
				</div>
			</section>

			<section id="ai-tools" class="section scroll-mt-[100px]" aria-labelledby="tools-title">
				<div class="public-container grid grid-cols-2 items-center gap-20 max-[1024px]:grid-cols-1 max-[1024px]:gap-12">
					<div class="relative pb-12 pl-[12%] max-[1024px]:order-last">
						<div class="h-[380px] overflow-hidden rounded-sheet max-[640px]:h-[260px]" aria-hidden="true"><img src="/site-assets/lebonposte/office.webp" alt="" width="1000" height="1000" loading="lazy" decoding="async" class="size-full object-cover object-[55%_35%]" /></div>
						<p class="sticky-note absolute bottom-0 left-0 flex size-[156px] -rotate-[2.5deg] flex-col justify-end gap-1 p-5"><span class="display text-[44px] leading-none">20</span><span class="text-[14.5px] leading-snug font-medium">{{ text('credits when you sign up', 'crédits à l’inscription') }}</span></p>
					</div>
					<div>
						<h2 id="tools-title" class="section-title">{{ text('Free to use, with AI help', 'Gratuit, avec l’aide de l’IA') }} <span class="accent">{{ text('when you apply.', 'pour candidater.') }}</span></h2>
						<p class="section-description">{{ text('Searching, saving, applying, alerts and tracking cost nothing, and so do resumes made from your profile. The AI tools use credits: you get 20 free credits, then 5 more every month.', 'Chercher, sauvegarder, candidater, recevoir des alertes et suivre vos candidatures ne coûte rien, tout comme les CV créés depuis votre profil. Les outils d’IA utilisent des crédits : vous en recevez 20 offerts, puis 5 de plus chaque mois.') }}</p>
						<ul class="mt-8 grid max-w-[560px] gap-4">
							<li v-for="tool in tools" :key="tool" class="flex gap-3.5 text-[16px] leading-[1.7] text-pretty text-ink-deep/70"><span :class="checkMark" aria-hidden="true"><Check class="size-3.5" /></span>{{ tool }}</li>
						</ul>
						<p class="mt-8 text-[14.5px] leading-6 text-ink-deep/70">{{ text('The AI only uses facts from your own profile and resume.', 'L’IA n’utilise que les faits de votre profil et de votre CV.') }} <Link :href="`${prefix}/privacy#ai`" class="focus-ring rounded-[2px] font-medium text-brand underline decoration-brand/30 underline-offset-4 transition-colors duration-180 hover:text-ink-deep hover:decoration-current">{{ text('How we handle your data', 'Comment nous traitons vos données') }}</Link></p>
					</div>
				</div>
			</section>

			<section class="public-container section pt-0!" aria-labelledby="builder-title">
				<div class="on-dark grid grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)] items-center gap-12 rounded-sheet bg-ink-deep p-14 text-white max-[1024px]:grid-cols-1 max-[1024px]:gap-9 max-[1024px]:px-8 max-[1024px]:py-10 max-[768px]:px-6 max-[768px]:py-8">
					<div>
						<h2 id="builder-title" class="section-title text-white">{{ text('Built by', 'Créé par') }} <span class="text-marker">Ala Baganne</span></h2>
						<p class="mt-4 max-w-[560px] text-[17px] leading-[1.75] text-mist">{{ text(`I’m a software engineer who builds full-stack products end to end, from the first idea to a working product online. I built ${appName} and run it day to day.`, `Je suis ingénieur logiciel et je crée des produits complets, de l’idée au produit en ligne. J’ai créé ${appName} et je le fais vivre au quotidien.`) }}</p>
						<p class="mt-4 max-w-[560px] text-[17px] leading-[1.75] text-mist">{{ text('I’m open to engineering roles and to building products for others. Feel free to get in touch.', 'Je suis ouvert aux postes en ingénierie et à la création de produits pour d’autres. N’hésitez pas à me contacter.') }}</p>
					</div>
					<ul class="grid gap-3">
						<li><a href="mailto:alabaganne9@gmail.com" :class="contact">alabaganne9@gmail.com<ArrowUpRight :class="contactArrow" aria-hidden="true" /></a></li>
						<li><a href="https://www.alabaganne.com" target="_blank" rel="noopener" :class="contact">alabaganne.com<ArrowUpRight :class="contactArrow" aria-hidden="true" /></a></li>
						<li><a href="https://www.linkedin.com/in/alabaganne/" target="_blank" rel="noopener" :class="contact">LinkedIn<ArrowUpRight :class="contactArrow" aria-hidden="true" /></a></li>
					</ul>
				</div>
			</section>

			<ClosingBanner :title="text('One account for your search and applications', 'Un compte pour vos recherches et candidatures')" :body="text('Save roles, get alerts for new ones, write a CV for each role and follow every application.', 'Sauvegardez des offres, recevez des alertes, écrivez un CV pour chaque offre et suivez toutes vos candidatures.')">
				<Button :href="`${prefix}/register`" variant="light" class="focus-ring">{{ text('Create an account', 'Créer un compte') }}</Button>
				<Button :href="`${prefix}/opportunities`" variant="ghost" class="focus-ring">{{ text('See all roles', 'Voir toutes les offres') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
			</ClosingBanner>
		</div>
	</PublicLayout>
</template>
