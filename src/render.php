<?php
/**
 * Front-end markup.
 *
 * @package OpeningHoursBlock
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ohb_hours  = new Opening_Hours( $attributes['hours'] ?? array() );
$ohb_now    = current_datetime();
$ohb_today  = Opening_Hours::DAYS[ (int) $ohb_now->format( 'N' ) - 1 ];
$ohb_format = get_option( 'time_format', 'H:i' );
$ohb_time   = static function ( $time ) use ( $ohb_format ) {
	return date_i18n( $ohb_format, strtotime( '2000-01-01 ' . $time . ' UTC' ), true );
};
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! empty( $attributes['showStatus'] ) ) : ?>
		<p class="opening-hours__status">
			<?php
			echo $ohb_hours->is_open( $ohb_now )
				? esc_html__( 'Open now', 'opening-hours-block' )
				: esc_html__( 'Closed now', 'opening-hours-block' );
			?>
		</p>
	<?php endif; ?>
	<table>
		<tbody>
			<?php foreach ( Opening_Hours::DAYS as $ohb_index => $ohb_day ) : ?>
				<?php $ohb_row = $ohb_hours->for_day( $ohb_day ); ?>
				<tr<?php echo $ohb_day === $ohb_today ? ' class="is-today"' : ''; ?>>
					<th scope="row"><?php echo esc_html( $GLOBALS['wp_locale']->get_weekday( ( $ohb_index + 1 ) % 7 ) ); ?></th>
					<td>
						<?php
						echo $ohb_row
							? esc_html( $ohb_time( $ohb_row['open'] ) . ' – ' . $ohb_time( $ohb_row['close'] ) )
							: esc_html__( 'Closed', 'opening-hours-block' );
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
