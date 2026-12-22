import { updateDay } from './hours';

describe( 'updateDay', () => {
	it( 'changes one day without touching the original', () => {
		const hours = {
			monday: { open: '09:00', close: '17:00' },
			sunday: { closed: true },
		};
		const next = updateDay( hours, 'monday', { open: '10:00' } );
		expect( next.monday ).toEqual( { open: '10:00', close: '17:00' } );
		expect( next.sunday ).toBe( hours.sunday );
		expect( hours.monday.open ).toBe( '09:00' );
	} );

	it( 'gives a reopened day usable times', () => {
		const next = updateDay( { sunday: { closed: true } }, 'sunday', {
			closed: false,
		} );
		expect( next.sunday ).toEqual( {
			closed: false,
			open: '09:00',
			close: '17:00',
		} );
	} );
} );
