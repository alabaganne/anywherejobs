import { computed } from 'vue';
import { useText } from '@/composables/useText';

// Facts a listing words the same way on its own page and on the home page. `role` is a getter.
export function useListingFacts(role) {
	const { fr, text, dateLocale } = useText();
	const countryName = (code) => {
		try { return new Intl.DisplayNames([fr.value ? 'fr' : 'en'], { type: 'region' }).of(code) || code; } catch { return code; }
	};
	const countries = (codes) => (codes || []).map(countryName).join(', ');
	const whoCanApply = computed(() => {
		const { applicant_scope: scope, eligible_countries: eligible, country_code: country } = role();
		if (scope === 'anywhere') return text('Open to applicants worldwide.', 'Ouvert aux candidats du monde entier.');
		if (scope === 'listed') return eligible?.length
			? text(`Open to applicants in ${countries(eligible)}.`, `Ouvert aux candidats de ces pays : ${countries(eligible)}.`)
			: text('Only applicants in some countries can apply. The listing says which.', 'Seuls les candidats de certains pays peuvent postuler. L’offre précise lesquels.');
		if (scope === 'local') return country
			? text(`You need to be allowed to work in ${countryName(country)} already.`, `Il faut déjà avoir le droit de travailler dans ce pays : ${countryName(country)}.`)
			: text('You need to be allowed to work in the job’s country already.', 'Il faut déjà avoir le droit de travailler dans le pays du poste.');
		return '';
	});
	// Sources sometimes send a location with no place in it, so only entries with text count.
	const places = computed(() => (role().locations || [])
		.map((place) => place.location?.trim() || [place.city, place.country_code && countryName(place.country_code)].filter(Boolean).join(', '))
		.filter(Boolean));
	const offered = (value) => ({ yes: text('Offered', 'Proposé'), no: text('Not offered', 'Non proposé') }[value]);
	const day = (date) => new Intl.DateTimeFormat(dateLocale.value, { dateStyle: 'long', timeZone: 'Africa/Tunis' }).format(new Date(date));
	return { countryName, countries, whoCanApply, places, offered, day };
}
