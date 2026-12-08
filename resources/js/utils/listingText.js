// Splits a listing's plain text into paragraphs, headings and lists for display.
// Words are never changed: only bullet marks are dropped, since the list draws its own.

const MARK = /^\s*([•●▪◦‣›▸►✓✔*]|[-–—])\s+(?=\S)/u;
const INLINE = ['•', '●', '▪', '›', '▸', '►'];
const count = (line, mark) => line.split(mark).length - 1;
const clean = (line) => line.replace(MARK, '').trim();
const allCaps = (line) => /\p{L}{3}/u.test(line) && line === line.toUpperCase() && line !== line.toLowerCase();
const short = (line) => line.length <= 70;

export function listingBlocks(source) {
	const lines = String(source || '').replace(/\r\n?/g, '\n').split('\n').map((line) => line.trim());
	const blocks = [];
	const last = () => blocks[blocks.length - 1];
	// A blank line came just before, or this is the first line.
	let gap = true;
	const items = (mark, list) => {
		if (last()?.type === 'ul' && last().mark === mark) last().items.push(...list);
		else blocks.push({ type: 'ul', mark, items: list });
	};
	const nextLine = (from) => lines.slice(from + 1).find(Boolean) || '';

	lines.forEach((line, index) => {
		if (!line) { gap = true; return; }
		// Several bullets on one line: "Missions :• one• two".
		const run = INLINE.find((mark) => count(line, mark) >= 2 && !(mark === '›' && line.includes('‹')));
		if (run) {
			const [lead, ...rest] = line.split(run).map((part) => part.trim());
			const title = clean(lead) || lead;
			if (title.endsWith(':') && short(title)) blocks.push({ type: 'h', text: title });
			else if (title) rest.unshift(title);
			items(run, rest.filter(Boolean));
		} else if (MARK.test(line)) {
			items(line.match(MARK)[1], [clean(line)]);
		} else {
			const fresh = gap || MARK.test(lines[index - 1] || '');
			const next = nextLine(index);
			const beforeList = MARK.test(next) && !/[.!?,;]$/.test(line);
			const alone = !lines[index + 1] && next && (line.endsWith(':') || allCaps(line));
			if (fresh && short(line) && (beforeList || alone)) blocks.push({ type: 'h', text: line });
			else if (!gap && last()?.type === 'p') last().text += `\n${line}`;
			else blocks.push({ type: 'p', text: line });
		}
		gap = false;
	});
	return blocks;
}
