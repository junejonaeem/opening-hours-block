export const DAYS = [
	'monday',
	'tuesday',
	'wednesday',
	'thursday',
	'friday',
	'saturday',
	'sunday',
];

/**
 * Returns new hours with one day changed. A reopened day gets usable times.
 *
 * @param {Object} hours  Current hours by day.
 * @param {string} day    Day to change.
 * @param {Object} change Values to merge into that day.
 * @return {Object} New hours object.
 */
export function updateDay( hours, day, change ) {
	const next = { ...hours[ day ], ...change };
	if ( ! next.closed ) {
		next.open = next.open || '09:00';
		next.close = next.close || '17:00';
	}
	return { ...hours, [ day ]: next };
}
