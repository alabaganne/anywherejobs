// Status → label and Tag tone.

const PILLS = {
	submitted: { label: 'Submitted', tone: 'neutral' },
	viewed: { label: 'Viewed', tone: 'info' },
	review: { label: 'In review', tone: 'warning' },
	interview: { label: 'Interview', tone: 'success' },
	offer: { label: 'Offer', tone: 'marker' },
	closed: { label: 'Closed', tone: 'neutral' },

	// Legacy statuses from the pre-redesign schema.
	accepted: { label: 'Accepted', tone: 'success' },
	rejected: { label: 'Closed', tone: 'neutral' },
};

const NEUTRAL = { tone: 'neutral' };
const SUCCESS = { tone: 'success' };
const WARNING = { tone: 'warning' };
const INFO = { tone: 'info' };
const DANGER = { tone: 'danger' };

// Import items, sources, permissions and runs on the admin Imports pages.
const IMPORT_PILLS = {
	pending: { label: 'Not read yet', ...NEUTRAL },
	review: { label: 'Waiting for review', ...WARNING },
	published: { label: 'Published', ...SUCCESS },
	closed: { label: 'Closed', ...NEUTRAL },
	rejected: { label: 'Rejected', ...DANGER },
	approved: { label: 'Approved', ...SUCCESS },
	revoked: { label: 'Revoked', ...DANGER },
	enabled: { label: 'Enabled', ...INFO },
	paused: { label: 'Paused', ...NEUTRAL },
	running: { label: 'Running', ...INFO },
	completed: { label: 'Completed', ...SUCCESS },
	partial: { label: 'Partial', ...WARNING },
	failed: { label: 'Failed', ...DANGER },
	suppressed: { label: 'Hidden', ...WARNING },
	open: { label: 'Open', ...INFO },
};

const FR = {
	submitted: 'Envoyée', viewed: 'Vue', review: 'En cours d’examen', interview: 'Entretien', offer: 'Offre', closed: 'Clôturée', accepted: 'Acceptée', rejected: 'Clôturée',
};
const IMPORT_FR = {
	pending: 'Pas encore lue', review: 'En attente de relecture', published: 'Publiée', closed: 'Clôturée', rejected: 'Rejetée', approved: 'Approuvée', revoked: 'Révoquée', enabled: 'Activée', paused: 'En pause', running: 'En cours', completed: 'Terminée', partial: 'Partielle', failed: 'Échec', suppressed: 'Masquée', open: 'Ouverte',
};

export function statusPill(status, set = 'application', locale = 'en') {
	const pill = statusPillEn(status, set);
	const french = (set === 'import' ? IMPORT_FR : FR)[String(status === true ? 'accepted' : status === false ? 'closed' : status || (set === 'import' ? '' : 'submitted')).toLowerCase()];
	return locale === 'fr' && french ? { ...pill, label: french } : pill;
}

function statusPillEn(status, set) {
	if (set === 'import') {
		const key = String(status || '').toLowerCase();
		return IMPORT_PILLS[key] || { label: key.charAt(0).toUpperCase() + key.slice(1), ...NEUTRAL };
	}

	// Legacy schema stored a boolean (true = accepted, null = pending).
	if (status === true) return PILLS.accepted;
	if (status === false) return PILLS.closed;
	if (!status) return PILLS.submitted;

	const key = String(status).toLowerCase();
	return (
		PILLS[key] || {
			label: key.charAt(0).toUpperCase() + key.slice(1),
			tone: 'neutral',
		}
	);
}
