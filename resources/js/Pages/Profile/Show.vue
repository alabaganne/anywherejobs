<script setup>
import { ArrowUpRight, Check, Eye, GraduationCap, Link2, Mail, MapPin, Pencil } from '@lucide/vue';
import { computed, h, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Tag from '@/Components/Ui/Tag.vue';
import ProfileBanner from '@/Components/Candidate/ProfileBanner.vue';
import SkillList from '@/Components/Candidate/SkillList.vue';
import ResumeList from '@/Components/Candidate/ResumeList.vue';
import { siteName } from '@/brand';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'profile' }, () => page),
});

const props = defineProps({
	profile: { type: Object, required: true },
});

const { text } = useText();
const icons = {
	pencil: Pencil,
	check: Check,
	external: ArrowUpRight,
};

const isCandidate = computed(() => props.profile.userable_type === 'candidate');
const isCompany = computed(() => props.profile.userable_type === 'company');
const headline = computed(() =>
	isCandidate.value
		? props.profile.headline || props.profile.field?.name || text('Candidate', 'Candidat')
		: isCompany.value ? text('Company', 'Entreprise') : text('Administrator', 'Administrateur')
);
const bannerItems = computed(() => [
	{ icon: MapPin, label: [props.profile.location || props.profile.city?.name, props.profile.country_code].filter(Boolean).join(', ') },
	{ icon: GraduationCap, label: isCandidate.value ? props.profile.field?.name : null },
	{ icon: Mail, label: props.profile.email },
]);

// Honest completeness: computed from what's actually filled in.
const checklist = computed(() => {
	const items = [
		{ label: text('Add basic details', 'Ajouter vos informations de base'), done: !!(props.profile.name && props.profile.email) },
		{ label: text('Add a LinkedIn profile', 'Ajouter un profil LinkedIn'), done: !!props.profile.linkedin_profile_url },
	];
	if (isCandidate.value || isCompany.value) {
		items.splice(1, 0,
			{ label: text('Add your location', 'Ajouter votre localisation'), done: !!(props.profile.city?.name || props.profile.location || props.profile.country_code) },
			{ label: text('Write a short bio', 'Écrire une courte présentation'), done: !!props.profile.about }
		);
	}
	if (isCandidate.value) {
		items.splice(2, 0, { label: text('Pick your field', 'Choisir votre domaine'), done: !!props.profile.field?.name });
		items.push({ label: text('Add skills', 'Ajouter des compétences'), done: (props.profile.skills || []).length > 0 });
		items.push({ label: text('Add your experience or studies', 'Ajouter votre expérience ou vos études'), done: (props.profile.experience || []).length + (props.profile.education || []).length > 0 });
		items.push({ label: text('Add a resume', 'Ajouter un CV'), done: (props.profile.resumes || []).some((resume) => resume.is_main) });
	} else if (isCompany.value) {
		items.push({ label: text('Add a website', 'Ajouter un site web'), done: !!props.profile.website });
	}
	return items;
});
const dates = (row) => [row.start, row.current ? text('Now', 'Aujourd’hui') : row.end].filter(Boolean).join(' – ');
const history = computed(() => [
	{ key: 'experience', title: text('Experience', 'Expérience'), rows: (props.profile.experience || []).map((row) => ({ title: row.title, sub: [row.company, row.location].filter(Boolean).join(' · '), dates: dates(row), body: row.summary })) },
	{ key: 'education', title: text('Education', 'Formation'), rows: (props.profile.education || []).map((row) => ({ title: row.school, sub: [row.degree, row.field].filter(Boolean).join(' · '), dates: dates(row) })) },
	{ key: 'projects', title: text('Projects', 'Projets'), rows: (props.profile.projects || []).map((row) => ({ title: row.name, body: row.summary, url: row.url })) },
].filter((list) => list.rows.length));
const strength = computed(() =>
	Math.round((checklist.value.filter((item) => item.done).length / checklist.value.length) * 100)
);

const isPublic = computed(() => props.profile.public_status === 'approved');
const publicBusy = ref(false);
const updatePublic = (data) =>
	router.put(route('profile.public.update'), data, {
		preserveScroll: true,
		onStart: () => (publicBusy.value = true),
		onFinish: () => (publicBusy.value = false),
	});
const publicState = computed(() => ({
	pending: { title: text('Waiting for review', 'En attente de validation'), text: text(`The ${siteName()} team is checking your profile. It stays private until it is approved.`, `L’équipe ${siteName()} vérifie votre profil. Il reste privé tant qu’il n’est pas approuvé.`) },
	approved: { title: text('Your profile is public', 'Votre profil est public'), text: text('Companies and visitors can find you on the Talent page.', 'Les entreprises et les visiteurs peuvent vous trouver sur la page Talents.') },
	declined: { title: text('Not approved yet', 'Pas encore approuvé'), text: text('Update your profile, then ask again.', 'Mettez votre profil à jour, puis refaites la demande.') },
}[props.profile.public_status] || { title: text('Let companies find you', 'Faites-vous trouver par les entreprises'), text: text(`Show your profile on the Talent page so companies can find you. The ${siteName()} team checks each profile first. Your email, phone number and resume stay hidden unless you choose to share them.`, `Affichez votre profil sur la page Talents pour que les entreprises vous trouvent. L’équipe ${siteName()} vérifie chaque profil au préalable. Votre e-mail, votre téléphone et votre CV restent masqués, sauf si vous choisissez de les partager.`) }));
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1120px] mx-auto">
		<ProfileBanner class="mb-6" :name="profile.name" :headline="headline" :items="bannerItems">
			<Tag v-if="profile.public_status === 'approved'" class="self-center bg-green-600! text-white!">{{ text('Public', 'Public') }}</Tag>
			<Tag v-else-if="profile.public_status === 'pending'" tone="warning" class="self-center">{{ text('Under review', 'En cours de validation') }}</Tag>
			<Button size="sm" :href="route('settings')">
				<component :is="icons.pencil" aria-hidden="true" />
				{{ text('Edit profile', 'Modifier le profil') }}
			</Button>
		</ProfileBanner>

		<!-- public profile -->
		<Card v-if="isCandidate" tag="section" padding="none" class="mb-[18px]" :class="{ 'bg-green-600! text-white': isPublic }" aria-labelledby="public-profile-title">
			<div class="px-7 py-6 flex items-center justify-between gap-4 flex-wrap max-[560px]:px-5">
				<div class="flex items-start gap-3.5 min-w-0 grow basis-[320px]">
					<span class="size-10 rounded-sheet grid place-items-center shrink-0 [&_svg]:size-5" :class="isPublic ? 'bg-white text-green-700' : 'bg-brand text-white'"><Eye aria-hidden="true" /></span>
					<div class="min-w-0">
						<h2 id="public-profile-title" class="text-[20px] leading-[1.3] font-bold" :class="isPublic ? 'text-white' : 'text-ink-deep'" role="status">{{ publicState.title }}</h2>
						<p class="text-[15px] leading-[1.6] mt-1 max-w-[640px]" :class="isPublic ? 'text-white' : 'text-ink-deep/70'">{{ publicState.text }}</p>
						<a v-if="profile.public_status" :href="profile.public_url" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[13.5px] font-semibold hover:underline mt-1.5" :class="isPublic ? 'text-white underline' : 'text-brand'">{{ profile.public_status === 'approved' ? text('Open your public page', 'Ouvrir votre page publique') : text('Preview your public page', 'Aperçu de votre page publique') }}<ArrowUpRight class="size-3.5" aria-hidden="true" /></a>
						<p v-if="!profile.public_status && !profile.email_verified" class="text-[13px] text-ink-deep/60 mt-1.5">
							<Link class="font-semibold text-brand hover:underline" :href="route('settings', { tab: 'security' })">{{ text('Verify your email', 'Vérifiez votre e-mail') }}</Link> {{ text('first.', 'd’abord.') }}
						</p>
					</div>
				</div>
				<Button v-if="profile.public_status === 'pending'" variant="secondary" class="max-[560px]:w-full" :disabled="publicBusy" @click="updatePublic({ public: false })">{{ text('Cancel request', 'Annuler la demande') }}</Button>
				<Button v-else-if="isPublic" variant="ghost" class="max-[560px]:w-full" :disabled="publicBusy" @click="updatePublic({ public: false })">{{ text('Make it private', 'Repasser en privé') }}</Button>
				<Button v-else class="max-[560px]:w-full" :disabled="publicBusy || !profile.email_verified" @click="updatePublic({ public: true })">{{ profile.public_status === 'declined' ? text('Ask again', 'Refaire la demande') : text('Ask to make it public', 'Demander la publication') }}</Button>
			</div>
			<label class="px-7 py-4 border-t flex items-start gap-3 cursor-pointer max-[560px]:px-5" :class="isPublic ? 'border-white/25' : 'border-rule'">
				<Checkbox class="mt-1 shrink-0" :model-value="profile.public_contact" :disabled="publicBusy" @update:model-value="updatePublic({ contact: $event })" />
				<span>
					<b class="text-[14px] font-semibold block" :class="isPublic ? 'text-white' : 'text-ink-deep'">{{ text('Share my main resume, email and phone number', 'Partager mon CV principal, mon e-mail et mon téléphone') }}</b>
					<span class="text-[13px] block mt-0.5" :class="isPublic ? 'text-white' : 'text-ink-deep/60'">{{ text('Anyone who opens your public profile can download your resume and contact you. Turn this off at any time.', 'Toute personne qui ouvre votre profil public peut télécharger votre CV et vous contacter. Vous pouvez le désactiver à tout moment.') }}</span>
				</span>
			</label>
		</Card>

		<ResumeList v-if="isCandidate" :resumes="profile.resumes || []" :limit="profile.resume_limit" :email-verified="profile.email_verified" />

		<div class="grid grid-cols-[1.65fr_1fr] gap-[18px] items-start max-[980px]:grid-cols-1">
			<!-- LEFT -->
			<div>
				<!-- about -->
				<Card v-if="isCandidate || isCompany" tag="section" padding="none" class="mb-[18px]">
					<div class="flex items-center justify-between px-7 pt-6 pb-1 max-[560px]:px-5">
						<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('About', 'À propos') }}</h3>
						<Button variant="quiet" size="sm" :href="route('settings')"><component :is="icons.pencil" aria-hidden="true" /> {{ text('Edit', 'Modifier') }}</Button>
					</div>
					<div class="px-[22px] py-5">
						<p v-if="profile.about" class="text-[14.5px] text-ink-deep/70 leading-[1.7] whitespace-pre-line">{{ profile.about }}</p>
						<p v-else class="text-[14.5px] text-ink-deep/70 leading-[1.7]">
							{{ text('Nothing here yet.', 'Rien ici pour l’instant.') }}
							<Link class="font-semibold text-brand" :href="route('settings')">{{ text('Write a short bio', 'Écrivez une courte présentation') }}</Link>
							{{ isCandidate ? text('so recruiters know who you are', 'pour que les recruteurs sachent qui vous êtes') : text('so candidates know what you do', 'pour que les candidats sachent ce que vous faites') }}.
						</p>
					</div>
				</Card>

				<!-- skills -->
				<Card v-if="isCandidate" tag="section" padding="none" class="mb-[18px]">
					<div class="flex items-center justify-between px-7 pt-6 pb-1 max-[560px]:px-5">
						<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Skills', 'Compétences') }}</h3>
						<Button variant="quiet" size="sm" :href="route('settings')"><component :is="icons.pencil" aria-hidden="true" /> {{ text('Edit', 'Modifier') }}</Button>
					</div>
					<div class="px-[22px] py-5">
						<SkillList v-if="profile.skills?.length || profile.languages?.length" :skills="profile.skills" :languages="profile.languages" />
						<p v-else class="text-[14.5px] text-ink-deep/70 leading-[1.7]">{{ text('No skills added yet.', 'Aucune compétence ajoutée pour l’instant.') }}</p>
					</div>
				</Card>

				<!-- experience, education, projects -->
				<template v-if="isCandidate">
					<Card v-for="list in history" :key="list.key" tag="section" padding="none" class="mb-[18px]">
						<div class="flex items-center justify-between px-7 pt-6 pb-1 max-[560px]:px-5">
							<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ list.title }}</h3>
							<Button variant="quiet" size="sm" :href="route('settings', { tab: 'resume' })"><component :is="icons.pencil" aria-hidden="true" /> {{ text('Edit', 'Modifier') }}</Button>
						</div>
						<ul class="px-[22px] py-2">
							<li v-for="(row, index) in list.rows" :key="index" class="py-3.5 border-b border-rule last:border-b-0">
								<div class="flex items-baseline justify-between gap-3 flex-wrap">
									<b class="text-[14.5px] font-semibold">{{ row.title }}</b>
									<span v-if="row.dates" class="text-[13px] text-ink-deep/60">{{ row.dates }}</span>
								</div>
								<p v-if="row.sub" class="text-[13.5px] text-ink-deep/70 mt-0.5">{{ row.sub }}</p>
								<p v-if="row.body" class="text-[13.5px] text-ink-deep/60 mt-1.5 leading-[1.6] whitespace-pre-line">{{ row.body }}</p>
								<a v-if="row.url" :href="row.url" target="_blank" rel="noopener" class="text-[13px] font-semibold text-brand hover:underline mt-1 inline-block">{{ row.url }}</a>
							</li>
						</ul>
					</Card>
				</template>

				<!-- company details -->
				<Card v-if="isCompany" tag="section" padding="none" class="mb-[18px]">
					<div class="flex items-center justify-between px-7 pt-6 pb-1 max-[560px]:px-5">
						<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Company details', 'Informations sur l’entreprise') }}</h3>
					</div>
					<div class="px-[22px] py-5 [&_.prow]:flex [&_.prow]:items-center [&_.prow]:justify-between [&_.prow]:gap-3.5 [&_.prow]:py-[13px] [&_.prow]:border-b [&_.prow]:border-rule [&_.prow]:text-sm [&_.prow:first-child]:pt-0 [&_.prow:last-child]:border-b-0 [&_.prow:last-child]:pb-0 [&_.k]:text-ink-deep/60 [&_.k]:font-medium [&_.v]:font-semibold [&_.v]:text-ink-deep [&_.v]:text-right">
						<div v-if="profile.website" class="prow"><span class="k">{{ text('Website', 'Site web') }}</span><a class="v text-brand" :href="profile.website" target="_blank" rel="noopener">{{ profile.website }}</a></div>
						<div v-if="profile.city?.name" class="prow"><span class="k">{{ text('Location', 'Lieu') }}</span><span class="v">{{ profile.city.name }}</span></div>
						<div class="prow"><span class="k">{{ text('Roles', 'Offres') }}</span><span class="v">{{ profile.opportunities_count ?? 0 }}</span></div>
					</div>
				</Card>
			</div>

			<!-- RIGHT -->
			<div>
				<!-- profile strength -->
				<Card tag="section" padding="none" class="mb-[18px]">
					<div class="px-[22px] py-5">
						<h3 class="text-[16px] font-semibold mb-1">{{ text('Profile strength', 'Complétude du profil') }}</h3>
						<p class="text-[13px] text-ink-deep/60 mb-4">{{ text('Give companies a clearer picture of your background.', 'Donnez aux entreprises une image plus claire de votre parcours.') }}</p>
						<div class="h-[9px] rounded-full bg-ice overflow-hidden mb-2.5"><i class="block h-full rounded-full bg-brand" :style="{ width: strength + '%' }"></i></div>
						<div class="flex justify-between text-[13px] font-medium"><span class="text-ink-deep/60">{{ text('Completeness', 'Complétude') }}</span><span class="text-brand">{{ strength }}%</span></div>
						<ul class="list-none mt-4 flex flex-col gap-[11px] [&_li]:flex [&_li]:items-center [&_li]:gap-2.5 [&_li]:text-[13.5px] [&_li]:text-ink-deep/70">
							<li v-for="item in checklist" :key="item.label">
								<span v-if="item.done" class="size-[18px] rounded-sheet grid place-items-center shrink-0 bg-brand text-white [&_svg]:size-[11px]"><component :is="icons.check" aria-hidden="true" /></span>
								<span v-else class="size-[18px] rounded-sheet grid place-items-center shrink-0 border-[1.5px] border-rule"></span>
								<span :class="{ 'text-ink-deep/45 line-through': item.done }">{{ item.label }}</span>
							</li>
						</ul>
					</div>
				</Card>

				<!-- links -->
				<Card v-if="profile.linkedin_profile_url" tag="section" padding="none" class="mb-[18px]">
					<div class="flex items-center justify-between px-7 pt-6 pb-1 max-[560px]:px-5">
						<h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Links', 'Liens') }}</h3>
					</div>
					<div class="px-[22px] py-5">
						<a class="flex items-center gap-[13px] border border-rule rounded-sheet px-[15px] py-[13px] transition-colors hover:border-brand group" :href="profile.linkedin_profile_url" target="_blank" rel="noopener">
							<span class="size-[42px] rounded-sheet grid place-items-center bg-ice text-brand shrink-0"><Link2 :size="20" aria-hidden="true" /></span>
							<span class="flex-1 min-w-0"><b class="text-sm font-semibold block">LinkedIn</b><span class="text-[13px] text-ink-deep/60 truncate block">{{ profile.linkedin_profile_url }}</span></span>
							<span class="text-ink-deep/45 group-hover:text-brand size-[34px] rounded-sheet grid place-items-center shrink-0 [&_svg]:size-[17px]"><component :is="icons.external" aria-hidden="true" /></span>
						</a>
					</div>
				</Card>

				<!-- activity -->
				<Card v-if="isCandidate" tag="section" padding="none" class="mb-[18px]">
					<div class="flex items-center justify-between px-7 pt-6 pb-1 max-[560px]:px-5"><h3 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Your activity', 'Votre activité') }}</h3></div>
					<div class="px-[22px] py-5">
						<div class="flex text-center [&>div]:flex-1 [&>div]:px-1.5 [&>div]:py-1 [&>div+div]:border-l [&>div+div]:border-rule [&_b]:text-2xl [&_b]:font-bold [&_b]:block [&_span]:text-xs [&_span]:text-ink-deep/60 [&_span]:mt-0.5 [&_span]:block">
							<div><b>{{ profile.applications_count ?? 0 }}</b><span>{{ text('Applications', 'Candidatures') }}</span></div>
							<div><b>{{ profile.likes_count ?? 0 }}</b><span>{{ text('Saved roles', 'Offres sauvegardées') }}</span></div>
						</div>
					</div>
				</Card>
			</div>
		</div>
	</div>
</template>
