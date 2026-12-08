<script setup>
import { ArrowUpRight, ChevronRight, GraduationCap, Mail, MapPin, Phone } from '@lucide/vue';
import { computed, h } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import ProfileBanner from '@/Components/Candidate/ProfileBanner.vue';
import PublicReview from '@/Components/Candidate/PublicReview.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'candidates' }, () => page),
});

const props = defineProps({
	candidate: { type: Object, required: true },
});

const icons = {
	chevron: ChevronRight,
	pin: MapPin,
	grad: GraduationCap,
	mail: Mail,
	phone: Phone,
	external: ArrowUpRight,
};

const page = usePage();
const { text } = useText();
const isAdmin = computed(() => !!page.props.auth?.user?.is_admin);

</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1120px] mx-auto">
		<div class="flex items-center gap-2 text-[13.5px] text-ink-deep/60 font-medium mb-[22px] [&_svg]:w-3.5 [&_svg]:h-3.5 [&_svg]:text-ink-deep/45">
			<Link class="hover:text-brand" :href="isAdmin ? route('candidates.index') : route('applications.index')">{{ isAdmin ? text('Candidates', 'Candidats') : text('Applications', 'Candidatures') }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<span class="font-medium text-ink-deep/70">{{ candidate.name }}</span>
		</div>

		<ProfileBanner class="mb-6" :name="candidate.name" :headline="candidate.headline || candidate.field?.name || text('Candidate', 'Candidat')" :items="[{ icon: icons.pin, label: candidate.city?.name }, { icon: icons.grad, label: candidate.field?.name }]">
			<Button v-if="isAdmin" size="sm" :href="route('candidates.edit', candidate.id)">{{ text('Edit candidate', 'Modifier le candidat') }}</Button>
		</ProfileBanner>

		<Card v-if="isAdmin && candidate.public_status" tag="section" padding="sm" class="mb-[18px]">
			<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Public profile', 'Profil public') }}</h3>
			<p class="mt-1 mb-3.5 text-[15px] text-ink-deep/70">{{ text('This candidate asked to show their profile on the public site. Their email, phone and resume show there only if they chose to share them.', 'Ce candidat a demandé à afficher son profil sur le site public. Son e-mail, son téléphone et son CV n’y apparaissent que s’il a choisi de les partager.') }}</p>
			<PublicReview :candidate="candidate" />
		</Card>

		<div class="grid grid-cols-[1.65fr_1fr] gap-[18px] items-start max-[980px]:grid-cols-1">
			<!-- about -->
			<Card tag="section">
				<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('About', 'À propos') }}</h3>
				<div class="mt-4">
					<p v-if="candidate.about" class="text-[15px] text-ink-deep/70 leading-[1.7] whitespace-pre-line">{{ candidate.about }}</p>
					<p v-else class="text-[15px] text-ink-deep/60 leading-[1.7]">{{ text(`This candidate hasn't written a bio yet.`, 'Ce candidat n’a pas encore écrit de bio.') }}</p>
				</div>
			</Card>

			<!-- contact -->
			<Card tag="section">
				<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Contact', 'Contact') }}</h3>
				<div class="mt-2 [&_.ci]:flex [&_.ci]:items-center [&_.ci]:gap-3 [&_.ci]:py-2.5 [&_.ci]:text-sm [&_.ci]:text-ink-deep/70 [&_svg]:w-[17px] [&_svg]:h-[17px] [&_svg]:text-ink-deep/45 [&_svg]:shrink-0">
					<div class="ci"><component :is="icons.mail" aria-hidden="true" />{{ candidate.email }}</div>
					<div v-if="candidate.phone_number" class="ci"><component :is="icons.phone" aria-hidden="true" />{{ candidate.phone_number }}</div>
					<a v-if="candidate.linkedin_profile_url" class="ci !text-brand font-semibold" :href="candidate.linkedin_profile_url" target="_blank" rel="noopener"><component :is="icons.external" aria-hidden="true" />{{ text('LinkedIn profile', 'Profil LinkedIn') }}</a>
				</div>
			</Card>
		</div>
	</div>
</template>
