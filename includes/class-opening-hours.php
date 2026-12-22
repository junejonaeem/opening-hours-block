<?php
/**
 * Opening hours rules, kept free of WordPress calls so they are easy to test.
 *
 * @package OpeningHoursBlock
 */

/**
 * Cleans saved hours and works out whether a business is open.
 */
final class Opening_Hours {

	const DAYS = array( 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday' );

	/**
	 * Valid hours per day. A missing day is closed.
	 *
	 * @var array<string, array{open: string, close: string}>
	 */
	private $hours = array();

	/**
	 * Keeps only valid days and times.
	 *
	 * @param mixed $raw Saved block attribute.
	 */
	public function __construct( $raw ) {
		foreach ( self::DAYS as $day ) {
			$row = is_array( $raw ) && isset( $raw[ $day ] ) && is_array( $raw[ $day ] ) ? $raw[ $day ] : array();
			if ( ! empty( $row['closed'] ) || ! self::is_time( $row['open'] ?? null ) || ! self::is_time( $row['close'] ?? null ) ) {
				continue;
			}
			$this->hours[ $day ] = array(
				'open'  => $row['open'],
				'close' => $row['close'],
			);
		}
	}

	/**
	 * Hours for one day, or null when closed.
	 *
	 * @param string $day Lowercase English day name.
	 * @return array{open: string, close: string}|null
	 */
	public function for_day( string $day ): ?array {
		return $this->hours[ $day ] ?? null;
	}

	/**
	 * Whether the business is open. Handles hours that run past midnight.
	 *
	 * @param DateTimeInterface $now Current time in the site's timezone.
	 */
	public function is_open( DateTimeInterface $now ): bool {
		$time  = $now->format( 'H:i' );
		$index = (int) $now->format( 'N' ) - 1;
		$today = $this->for_day( self::DAYS[ $index ] );

		if ( $today ) {
			$overnight = $today['close'] <= $today['open'];
			if ( $time >= $today['open'] && ( $overnight || $time < $today['close'] ) ) {
				return true;
			}
		}

		$yesterday = $this->for_day( self::DAYS[ ( $index + 6 ) % 7 ] );
		return $yesterday && $yesterday['close'] <= $yesterday['open'] && $time < $yesterday['close'];
	}

	/**
	 * Whether a value is a 24-hour time such as 09:30.
	 *
	 * @param mixed $value Value to check.
	 */
	private static function is_time( $value ): bool {
		return is_string( $value ) && 1 === preg_match( '/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $value );
	}
}
