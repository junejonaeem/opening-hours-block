import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import { DAYS, updateDay } from './hours';

const labels = {
	monday: __( 'Monday', 'opening-hours-block' ),
	tuesday: __( 'Tuesday', 'opening-hours-block' ),
	wednesday: __( 'Wednesday', 'opening-hours-block' ),
	thursday: __( 'Thursday', 'opening-hours-block' ),
	friday: __( 'Friday', 'opening-hours-block' ),
	saturday: __( 'Saturday', 'opening-hours-block' ),
	sunday: __( 'Sunday', 'opening-hours-block' ),
};

const times = {
	open: __( 'opening time', 'opening-hours-block' ),
	close: __( 'closing time', 'opening-hours-block' ),
};

export default function Edit( { attributes, setAttributes } ) {
	const { hours, showStatus } = attributes;
	const change = ( day, value ) =>
		setAttributes( { hours: updateDay( hours, day, value ) } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Display', 'opening-hours-block' ) }>
					<ToggleControl
						label={ __(
							'Show open or closed status',
							'opening-hours-block'
						) }
						checked={ showStatus }
						onChange={ ( value ) =>
							setAttributes( { showStatus: value } )
						}
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				{ DAYS.map( ( day ) => {
					const row = hours[ day ] || { closed: true };
					return (
						<div className="opening-hours__edit-row" key={ day }>
							<ToggleControl
								label={ labels[ day ] }
								checked={ ! row.closed }
								onChange={ ( open ) =>
									change( day, { closed: ! open } )
								}
								__nextHasNoMarginBottom
							/>
							{ ! row.closed &&
								[ 'open', 'close' ].map( ( field ) => (
									<TextControl
										key={ field }
										type="time"
										label={ `${ labels[ day ] }: ${ times[ field ] }` }
										hideLabelFromVision
										value={ row[ field ] || '' }
										onChange={ ( value ) =>
											change( day, { [ field ]: value } )
										}
										__next40pxDefaultSize
										__nextHasNoMarginBottom
									/>
								) ) }
						</div>
					);
				} ) }
			</div>
		</>
	);
}
