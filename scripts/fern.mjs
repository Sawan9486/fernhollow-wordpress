/**
 * Draws themes/fernhollow/assets/images/fern.svg: a fern frond built from a few
 * rules, as in the original design. It unfurls once when the picture loads;
 * `fern.svg#still` shows it already grown. Run only when the drawing changes:
 *   node scripts/fern.mjs
 */
import { writeFileSync } from 'node:fs';

const PAIRS = 18;
const PINE = '#2f5b4f';
const round = (value) => Math.round(value * 10) / 10;

function leaflet(base, angle, length) {
	const lobes = Math.max(4, Math.round(length / 9));
	const along = { x: Math.cos(angle), y: Math.sin(angle) };
	const across = { x: -along.y, y: along.x };
	const at = (t, side, spread) => {
		const width = length * 0.078 * Math.sin(Math.PI * Math.min(1, t * 0.82 + 0.16)) * spread * side;
		const droop = length * 0.1 * t * t;
		return {
			x: round(base.x + along.x * length * t + across.x * width),
			y: round(base.y + along.y * length * t + across.y * width + droop),
		};
	};
	const edge = (side, forward) =>
		Array.from({ length: lobes }, (_, i) => {
			const step = forward ? i : lobes - 1 - i;
			const peak = at((step + 0.6) / lobes, side, 1.6);
			const end = at((forward ? step + 1 : step) / lobes, side, 0.5);
			return `Q${peak.x} ${peak.y} ${end.x} ${end.y}`;
		}).join('');
	return `M${round(base.x)} ${round(base.y)}${edge(1, true)}${edge(-1, false)}Z`;
}

const start = { x: 170, y: 640 };
const bend = { x: 150, y: 250 };
const tip = { x: 330, y: 20 };
const stem = (t) => ({
	x: (1 - t) ** 2 * start.x + 2 * t * (1 - t) * bend.x + t ** 2 * tip.x,
	y: (1 - t) ** 2 * start.y + 2 * t * (1 - t) * bend.y + t ** 2 * tip.y,
});

const leaves = Array.from({ length: PAIRS }, (_, i) => {
	const t = 0.16 + (0.82 * i) / (PAIRS - 1);
	const here = stem(t);
	const next = stem(Math.min(1, t + 0.01));
	const heading = Math.atan2(next.y - here.y, next.x - here.x);
	const grown = (t - 0.1) / 0.9;
	const length = 12 + 150 * Math.sin(Math.PI * Math.min(1, grown * 0.86 + 0.2)) ** 1.15;
	const open = 1.28 - 0.5 * grown;
	const leaf = (d, curl) =>
		`<path class="leaf" d="${d}" style="transform-origin:${round(here.x)}px ${round(here.y)}px;--leaf:${i};--curl:${curl}deg"/>`;
	return leaf(leaflet(here, heading - open, length), 50) + leaf(leaflet(here, heading + open, length * 0.96), -50);
}).join('\n');

writeFileSync(
	new URL('../themes/fernhollow/assets/images/fern.svg', import.meta.url),
	`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 660" width="420" height="660" style="overflow:visible">
<style>
@media (prefers-reduced-motion: no-preference) {
#still:not(:target) .stem { stroke-dasharray: 1; animation: rise 1700ms cubic-bezier(.3,.1,.3,1) backwards; }
#still:not(:target) .leaf { animation: uncurl 1100ms cubic-bezier(.2,.7,.2,1) backwards; animation-delay: calc(var(--leaf) * 65ms + 120ms); }
}
@keyframes rise { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
@keyframes uncurl { from { scale: 0; rotate: var(--curl); } }
</style>
<g id="still" fill="${PINE}">
${leaves}
<path class="stem" pathLength="1" d="M${start.x} ${start.y}Q${bend.x} ${bend.y} ${tip.x} ${tip.y}" fill="none" stroke="${PINE}" stroke-width="3.5" stroke-linecap="round"/>
</g>
</svg>
`,
);
