<?php
/**
 * Small dependency-free tests. Run with: php tests/opening-hours-test.php
 *
 * @package OpeningHoursBlock
 */

require __DIR__ . '/../includes/class-opening-hours.php';

$hours = new Opening_Hours(
	array(
		'monday'  => array( 'open' => '09:00', 'close' => '17:00' ),
		'tuesday' => array( 'open' => '09:00', 'close' => '17:00', 'closed' => true ),
		'friday'  => array( 'open' => '18:00', 'close' => '02:00' ),
		'sunday'  => array( 'open' => '22:00', 'close' => '03:00' ),
		'thursday' => array( 'open' => '<b>', 'close' => '99:00' ),
	)
);

// 2026-01-05 is a Monday.
$cases = array(
	array( '2026-01-05 08:59', false, 'before opening' ),
	array( '2026-01-05 09:00', true, 'at opening' ),
	array( '2026-01-05 16:59', true, 'before closing' ),
	array( '2026-01-05 17:00', false, 'at closing' ),
	array( '2026-01-06 12:00', false, 'day marked closed' ),
	array( '2026-01-08 12:00', false, 'invalid times' ),
	array( '2026-01-09 23:30', true, 'late on an overnight day' ),
	array( '2026-01-10 01:59', true, 'after midnight' ),
	array( '2026-01-10 02:00', false, 'overnight closing' ),
	array( '2026-01-05 02:30', true, 'Sunday night runs into Monday' ),
);

$failed = 0;
foreach ( $cases as list( $time, $expected, $name ) ) {
	$ok      = $hours->is_open( new DateTimeImmutable( $time ) ) === $expected;
	$failed += $ok ? 0 : 1;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $name . "\n";
}
if ( null !== ( new Opening_Hours( 'not an array' ) )->for_day( 'monday' ) ) {
	++$failed;
	echo "FAIL bad attribute\n";
}
exit( $failed ? 1 : 0 );
