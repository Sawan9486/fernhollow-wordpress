<?php
/**
 * The request form: a block, its questions, and what happens when it is sent.
 *
 * The form is sent to the page it is on and works without JavaScript. Its address ends
 * in #request-message, so the browser itself moves to the message that comes back.
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The answers people can pick from. The server accepts nothing else.
 *
 * @return array Labels by value, by question.
 */
function fernhollow_clinic_choices() {
	return array(
		'people'  => array_combine( range( 1, 6 ), array_map( 'number_format_i18n', range( 1, 6 ) ) ),
		'days'    => array(
			'mon' => __( 'Monday', 'fernhollow-clinic' ),
			'tue' => __( 'Tuesday', 'fernhollow-clinic' ),
			'wed' => __( 'Wednesday', 'fernhollow-clinic' ),
			'thu' => __( 'Thursday', 'fernhollow-clinic' ),
			'fri' => __( 'Friday', 'fernhollow-clinic' ),
			'sat' => __( 'Saturday', 'fernhollow-clinic' ),
		),
		'time'    => array(
			'morning'   => __( 'Morning', 'fernhollow-clinic' ),
			'afternoon' => __( 'Afternoon', 'fernhollow-clinic' ),
			'evening'   => __( 'Evening', 'fernhollow-clinic' ),
		),
		'reason'  => array(
			'check-up' => __( 'A check-up and cleaning', 'fernhollow-clinic' ),
			'problem'  => __( 'A problem or pain', 'fernhollow-clinic' ),
			'cosmetic' => __( 'Cosmetic treatment', 'fernhollow-clinic' ),
			'child'    => __( 'A child’s first visit', 'fernhollow-clinic' ),
			'other'    => __( 'Something else', 'fernhollow-clinic' ),
		),
		'payment' => array(
			'insurance' => __( 'Private insurance', 'fernhollow-clinic' ),
			'cdcp'      => __( 'Canadian Dental Care Plan', 'fernhollow-clinic' ),
			'myself'    => __( 'Paying myself', 'fernhollow-clinic' ),
			'not-sure'  => __( 'Not sure yet', 'fernhollow-clinic' ),
		),
	);
}

/**
 * The questions as people read them.
 *
 * @return array Labels by question.
 */
function fernhollow_clinic_questions() {
	return array(
		'name'    => __( 'Your name', 'fernhollow-clinic' ),
		'email'   => __( 'Email', 'fernhollow-clinic' ),
		'phone'   => __( 'Phone (optional)', 'fernhollow-clinic' ),
		'people'  => __( 'How many people are coming?', 'fernhollow-clinic' ),
		'days'    => __( 'Which days suit you?', 'fernhollow-clinic' ),
		'time'    => __( 'What time of day?', 'fernhollow-clinic' ),
		'reason'  => __( 'What’s the visit for?', 'fernhollow-clinic' ),
		'payment' => __( 'How will you pay?', 'fernhollow-clinic' ),
		'notes'   => __( 'Anything we should know? (optional, 200 characters)', 'fernhollow-clinic' ),
	);
}

/**
 * Cleans and checks what was sent.
 *
 * @param mixed $sent The form's fields, without slashes.
 * @return array { Clean answers, and what to say about each one that isn't right. }
 */
function fernhollow_clinic_check( $sent ) {
	$sent = is_array( $sent ) ? $sent : array();

	// Anything that isn't text counts as empty. Nothing here needs more than 1,000 characters.
	$text = static function ( $field ) use ( $sent ) {
		$value = $sent[ $field ] ?? '';
		return is_string( $value ) ? mb_substr( wp_check_invalid_utf8( $value ), 0, 1000 ) : '';
	};

	$choices = fernhollow_clinic_choices();
	$answers = array(
		'name'    => sanitize_text_field( $text( 'name' ) ),
		'email'   => sanitize_text_field( $text( 'email' ) ),
		'phone'   => sanitize_text_field( $text( 'phone' ) ),
		'people'  => sanitize_key( $text( 'people' ) ),
		'days'    => array(),
		'time'    => sanitize_key( $text( 'time' ) ),
		'reason'  => sanitize_key( $text( 'reason' ) ),
		'payment' => sanitize_key( $text( 'payment' ) ),
		'notes'   => str_replace( "\r\n", "\n", sanitize_textarea_field( $text( 'notes' ) ) ),
	);
	if ( isset( $sent['days'] ) && is_array( $sent['days'] ) ) {
		// In the order of the week, each once, whatever was sent.
		$answers['days'] = array_values( array_intersect( array_keys( $choices['days'] ), array_filter( $sent['days'], 'is_string' ) ) );
	}

	$errors = array();
	$length = mb_strlen( $answers['name'] );
	if ( $length < 2 || $length > 80 || ! preg_match( '/\p{L}/u', $answers['name'] ) ) {
		$errors['name'] = __( 'Tell us your name.', 'fernhollow-clinic' );
	}
	if ( strlen( $answers['email'] ) > 254 || ! is_email( $answers['email'] ) ) {
		$errors['email'] = __( 'Enter an email like name@example.com.', 'fernhollow-clinic' );
	}
	if ( '' !== $answers['phone'] && ( ! preg_match( '/^[0-9+() -]{6,20}$/', $answers['phone'] ) || strlen( preg_replace( '/\D/', '', $answers['phone'] ) ) < 6 ) ) {
		$errors['phone'] = __( 'Enter a phone number using digits, or leave it empty.', 'fernhollow-clinic' );
	}
	if ( ! isset( $choices['people'][ $answers['people'] ] ) ) {
		$errors['people'] = __( 'Tell us how many people are coming.', 'fernhollow-clinic' );
	}
	if ( ! $answers['days'] ) {
		$errors['days'] = __( 'Choose at least one day.', 'fernhollow-clinic' );
	}
	if ( ! isset( $choices['time'][ $answers['time'] ] ) ) {
		$errors['time'] = __( 'Choose a time of day.', 'fernhollow-clinic' );
	}
	if ( ! isset( $choices['reason'][ $answers['reason'] ] ) ) {
		$errors['reason'] = __( 'Tell us what the visit is for.', 'fernhollow-clinic' );
	}
	if ( ! isset( $choices['payment'][ $answers['payment'] ] ) ) {
		$errors['payment'] = __( 'Tell us how you’ll pay. “Not sure yet” is fine.', 'fernhollow-clinic' );
	}
	if ( mb_strlen( $answers['notes'] ) > 200 ) {
		$errors['notes'] = __( 'Keep your note to 200 characters.', 'fernhollow-clinic' );
	}
	if ( 'yes' !== $text( 'consent' ) ) {
		$errors['consent'] = __( 'Tick the box so we can contact you.', 'fernhollow-clinic' );
	}
	return array( $answers, $errors );
}

/**
 * What the last send led to, for the block to show on the same page load.
 *
 * @param array|null $set New state.
 * @return array State: `answers`, `errors`, `problem` and `consent`.
 */
function fernhollow_clinic_form_state( $set = null ) {
	static $state = array();
	if ( null !== $set ) {
		$state = $set;
	}
	return $state + array(
		'answers' => array(),
		'errors'  => array(),
		'problem' => '',
		'consent' => false,
	);
}

/**
 * Receives the form.
 *
 * @return void
 */
function fernhollow_clinic_receive() {
	if ( ! is_singular() || ! has_block( 'fernhollow/request-form', get_queried_object_id() ) ) {
		return;
	}
	// The form carries a code that goes out of date, so caches shouldn't keep the page.
	nocache_headers();

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only looks whether the form was sent. The nonce is checked below, before anything is done.
	if ( ! isset( $_POST['fernhollow'] ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security -- The nonce is checked below. fernhollow_clinic_check() cleans every field by its own rule.
	$sent                    = wp_unslash( $_POST['fernhollow'] );
	list( $answers, $errors ) = fernhollow_clinic_check( $sent );
	$state                   = array(
		'answers' => $answers,
		'errors'  => $errors,
		'consent' => ! isset( $errors['consent'] ),
	);

	$nonce = isset( $_POST['fernhollow_nonce'] ) && is_string( $_POST['fernhollow_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fernhollow_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'fernhollow_request' ) ) {
		status_header( 403 );
		fernhollow_clinic_form_state( array( 'problem' => 'expired', 'errors' => array() ) + $state );
		return;
	}

	// People never see this field. Whoever fills it in is told all went well.
	if ( ! empty( $sent['company'] ) ) {
		fernhollow_clinic_thank( '' );
	}

	if ( $errors ) {
		status_header( 422 );
		fernhollow_clinic_form_state( $state );
		return;
	}

	if ( ! fernhollow_clinic_has_room() ) {
		status_header( 429 );
		fernhollow_clinic_form_state( array( 'problem' => 'limit' ) + $state );
		return;
	}

	if ( ! fernhollow_clinic_save_request( $answers ) ) {
		status_header( 500 );
		fernhollow_clinic_form_state( array( 'problem' => 'failed' ) + $state );
		return;
	}
	fernhollow_clinic_thank( $answers['name'] );
}
add_action( 'template_redirect', 'fernhollow_clinic_receive' );

/**
 * Sends the visitor to the thank-you message, so that reloading sends nothing twice.
 *
 * The first name waits on the server for ten minutes. The address carries only a
 * random code.
 *
 * @param string $name Name from the form.
 * @return void
 */
function fernhollow_clinic_thank( $name ) {
	$code  = wp_generate_password( 20, false );
	$first = (string) strtok( $name, ' ' );
	if ( '' !== $name ) {
		set_transient( "fernhollow_sent_{$code}", $first, 10 * MINUTE_IN_SECONDS );
	}
	wp_safe_redirect( add_query_arg( 'sent', $code, get_permalink() ) . '#request-message', 303 );
	exit;
}

/**
 * Registers the block. WordPress makes its editor controls from the attributes, so
 * it needs no script of its own there.
 *
 * @return void
 */
function fernhollow_clinic_register_block() {
	$assets = plugins_url( 'assets/', FERNHOLLOW_CLINIC_FILE );
	wp_register_style( 'fernhollow-request-form', "{$assets}form.css", array(), FERNHOLLOW_CLINIC_VERSION );
	wp_register_script(
		'fernhollow-request-form',
		"{$assets}form.js",
		array(),
		FERNHOLLOW_CLINIC_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$line = static function ( $label, $initial ) {
		return array(
			'type'    => 'string',
			'label'   => $label,
			'default' => $initial,
		);
	};

	register_block_type(
		'fernhollow/request-form',
		array(
			'api_version'         => 3,
			'title'               => __( 'Appointment request form', 'fernhollow-clinic' ),
			'description'         => __( 'Asks for a name, contact details and when a visit suits. Requests are kept in WordPress for 30 days. No email is sent.', 'fernhollow-clinic' ),
			'category'            => 'widgets',
			'icon'                => 'calendar-alt',
			'attributes'          => array(
				'demoNote'    => $line( __( 'Note above the form', 'fernhollow-clinic' ), __( 'This is a demo of a made-up clinic, and nobody will call you. Please don’t send real health details.', 'fernhollow-clinic' ) ),
				'eveningNote' => $line( __( 'Note under the times', 'fernhollow-clinic' ), __( 'We’re open until 7 pm on Tuesdays and Thursdays.', 'fernhollow-clinic' ) ),
				'notesHint'   => $line( __( 'Note under the last question', 'fernhollow-clinic' ), __( 'Please don’t include health details here. We’ll go through your health history in person.', 'fernhollow-clinic' ) ),
				'thanks'      => $line( __( 'What people read when it’s sent', 'fernhollow-clinic' ), __( 'We’ll call or email within one working day with a time.', 'fernhollow-clinic' ) ),
				'demoThanks'  => $line( __( 'Small note after it’s sent', 'fernhollow-clinic' ), __( 'Demo site: your request is kept here for 30 days, then deleted. No email was sent.', 'fernhollow-clinic' ) ),
				'phone'       => $line( __( 'Phone number, if the form can’t be sent', 'fernhollow-clinic' ), '(416) 555-0142' ),
			),
			'supports'            => array(
				'autoRegister' => true,
				'html'         => false,
				'multiple'     => false,
			),
			'style_handles'       => array( 'fernhollow-request-form' ),
			'view_script_handles' => array( 'fernhollow-request-form' ),
			'render_callback'     => 'fernhollow_clinic_render',
		)
	);
}
add_action( 'init', 'fernhollow_clinic_register_block' );

/**
 * Shows the form, or the thank-you message once it's sent.
 *
 * @param array $attributes Block attributes.
 * @return string HTML.
 */
function fernhollow_clinic_render( $attributes ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- A random code that only chooses which message to show.
	$code = isset( $_GET['sent'] ) && is_string( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : '';

	ob_start();
	if ( '' !== $code ) {
		fernhollow_clinic_render_thanks( $attributes, $code );
	} else {
		fernhollow_clinic_render_form( $attributes, fernhollow_clinic_form_state() );
	}
	return sprintf( '<div %s>%s</div>', get_block_wrapper_attributes( array( 'id' => 'request' ) ), ob_get_clean() );
}

/**
 * Prints a link that calls the clinic.
 *
 * @param string $phone Phone number as people read it, North American.
 * @return void
 */
function fernhollow_clinic_phone_link( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', $phone );
	if ( '' === $digits ) {
		return;
	}
	printf(
		'<p class="is-style-phone"><a href="%s">%s</a></p>',
		esc_url( 'tel:' . ( 10 === strlen( $digits ) ? '+1' : '' ) . $digits ),
		esc_html( str_replace( ' ', "\u{a0}", $phone ) )
	);
}

/**
 * Prints the thank-you message.
 *
 * @param array  $attributes Block attributes.
 * @param string $code       Code from the address.
 * @return void
 */
function fernhollow_clinic_render_thanks( $attributes, $code ) {
	$name = get_transient( "fernhollow_sent_{$code}" );
	?>
	<div class="fernhollow-form__thanks" tabindex="-1" id="request-message">
		<h2>
			<?php
			echo $name
				/* translators: %s: first name. */
				? esc_html( sprintf( __( 'Thanks, %s. We’ve got your request.', 'fernhollow-clinic' ), $name ) )
				: esc_html__( 'Thanks. We’ve got your request.', 'fernhollow-clinic' );
			?>
		</h2>
		<p class="fernhollow-form__lead"><?php echo esc_html( $attributes['thanks'] ); ?></p>
		<p class="fernhollow-form__hint"><?php echo esc_html( $attributes['demoThanks'] ); ?></p>
		<?php fernhollow_clinic_phone_link( $attributes['phone'] ); ?>
	</div>
	<?php
}

/**
 * Prints what to do about an answer.
 *
 * @param array  $errors Messages by question.
 * @param string $field  Question.
 * @return void
 */
function fernhollow_clinic_error( $errors, $field ) {
	if ( isset( $errors[ $field ] ) ) {
		printf( '<p class="fernhollow-form__error" id="request-%s-error">%s</p>', esc_attr( $field ), esc_html( $errors[ $field ] ) );
	}
}

/**
 * Prints the attributes that tie a field to its hint and message.
 *
 * @param array  $errors Messages by question.
 * @param string $field  Question.
 * @param bool   $hint   Whether it has a hint.
 * @return void
 */
function fernhollow_clinic_describe( $errors, $field, $hint = false ) {
	$ids = array();
	if ( $hint ) {
		$ids[] = "request-{$field}-hint";
	}
	if ( isset( $errors[ $field ] ) ) {
		$ids[] = "request-{$field}-error";
	}
	if ( $ids ) {
		printf( ' aria-describedby="%s"', esc_attr( implode( ' ', $ids ) ) );
	}
}

/**
 * Prints a one-line question.
 *
 * @param string $field Question.
 * @param string $type  Input type, also what browsers may fill in.
 * @param array  $state Form state.
 * @param bool   $must  Whether it must be answered.
 * @return void
 */
function fernhollow_clinic_input( $field, $type, $state, $must = true ) {
	$fill = array(
		'text'  => 'name',
		'email' => 'email',
		'tel'   => 'tel',
	);
	?>
	<div class="fernhollow-form__field is-<?php echo esc_attr( $field ); ?>">
		<label for="request-<?php echo esc_attr( $field ); ?>"><?php echo esc_html( fernhollow_clinic_questions()[ $field ] ); ?></label>
		<input
			id="request-<?php echo esc_attr( $field ); ?>"
			name="fernhollow[<?php echo esc_attr( $field ); ?>]"
			type="<?php echo esc_attr( $type ); ?>"
			autocomplete="<?php echo esc_attr( $fill[ $type ] ); ?>"
			value="<?php echo esc_attr( $state['answers'][ $field ] ?? '' ); ?>"
			<?php echo $must ? 'required' : ''; ?>
			<?php echo isset( $state['errors'][ $field ] ) ? 'aria-invalid="true"' : ''; ?>
			<?php fernhollow_clinic_describe( $state['errors'], $field ); ?>
		>
		<?php fernhollow_clinic_error( $state['errors'], $field ); ?>
	</div>
	<?php
}

/**
 * Prints a question with a list to pick from.
 *
 * @param string $field Question.
 * @param array  $state Form state.
 * @param string $empty What the list says before a choice, or nothing to start on the first.
 * @return void
 */
function fernhollow_clinic_select( $field, $state, $empty = '' ) {
	$chosen = (string) ( $state['answers'][ $field ] ?? '' );
	?>
	<div class="fernhollow-form__field is-<?php echo esc_attr( $field ); ?>">
		<label for="request-<?php echo esc_attr( $field ); ?>"><?php echo esc_html( fernhollow_clinic_questions()[ $field ] ); ?></label>
		<span class="fernhollow-form__select">
			<select id="request-<?php echo esc_attr( $field ); ?>" name="fernhollow[<?php echo esc_attr( $field ); ?>]" required<?php echo isset( $state['errors'][ $field ] ) ? ' aria-invalid="true"' : ''; ?><?php fernhollow_clinic_describe( $state['errors'], $field ); ?>>
				<?php if ( $empty ) : ?>
					<option value="" disabled<?php selected( '', $chosen ); ?>><?php echo esc_html( $empty ); ?></option>
				<?php endif; ?>
				<?php foreach ( fernhollow_clinic_choices()[ $field ] as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>"<?php selected( (string) $value, $chosen ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</span>
		<?php fernhollow_clinic_error( $state['errors'], $field ); ?>
	</div>
	<?php
}

/**
 * Prints a question answered with tiles or rows. Real checkboxes and radio buttons
 * sit under them, so the keyboard just works.
 *
 * @param string $field Question.
 * @param string $look  "tiles" or "rows".
 * @param array  $state Form state.
 * @param string $hint  Line under the choices.
 * @return void
 */
function fernhollow_clinic_pick( $field, $look, $state, $hint = '' ) {
	$options = fernhollow_clinic_choices()[ $field ];
	$chosen  = (array) ( $state['answers'][ $field ] ?? array() );
	$many    = 'days' === $field;
	$first   = true;
	?>
	<fieldset<?php fernhollow_clinic_describe( $state['errors'], $field, '' !== $hint ); ?>>
		<legend><?php echo esc_html( fernhollow_clinic_questions()[ $field ] ); ?></legend>
		<div class="fernhollow-form__<?php echo esc_attr( $look ); ?><?php echo count( $options ) > 3 ? ' has-many' : ''; ?>">
			<?php foreach ( $options as $value => $label ) : ?>
				<label>
					<input
						<?php echo $first ? 'id="request-' . esc_attr( $field ) . '"' : ''; ?>
						type="<?php echo $many ? 'checkbox' : 'radio'; ?>"
						name="fernhollow[<?php echo esc_attr( $field ); ?>]<?php echo $many ? '[]' : ''; ?>"
						value="<?php echo esc_attr( $value ); ?>"
						<?php echo $many ? 'aria-label="' . esc_attr( $label ) . '"' : 'required'; ?>
						<?php echo $many && isset( $state['errors'][ $field ] ) ? 'aria-invalid="true"' : ''; ?>
						<?php checked( in_array( (string) $value, $chosen, true ) ); ?>
					>
					<span><?php echo esc_html( $many ? mb_substr( $label, 0, 3 ) : $label ); ?></span>
				</label>
				<?php $first = false; ?>
			<?php endforeach; ?>
		</div>
		<?php if ( '' !== $hint ) : ?>
			<p class="fernhollow-form__hint" id="request-<?php echo esc_attr( $field ); ?>-hint"><?php echo esc_html( $hint ); ?></p>
		<?php endif; ?>
		<?php fernhollow_clinic_error( $state['errors'], $field ); ?>
	</fieldset>
	<?php
}

/**
 * Prints the form.
 *
 * @param array $attributes Block attributes.
 * @param array $state      Form state.
 * @return void
 */
function fernhollow_clinic_render_form( $attributes, $state ) {
	$errors = $state['errors'];
	$notes  = $state['answers']['notes'] ?? '';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only fills in a sentence of ours, which people can change.
	if ( isset( $_GET['longer'] ) && ! $state['answers'] ) {
		$notes = __( 'I’d like a longer appointment, please.', 'fernhollow-clinic' );
	}

	$problems = array(
		'expired' => __( 'This page was open for a long time, so we couldn’t send your request yet. Your answers are still here. Press “Send request” once more.', 'fernhollow-clinic' ),
		/* translators: %s: phone number. */
		'limit'   => sprintf( __( 'We can’t take more requests from here right now. Please call us on %s instead.', 'fernhollow-clinic' ), $attributes['phone'] ),
		/* translators: %s: phone number. */
		'failed'  => sprintf( __( 'Sorry, that didn’t send. Your answers are still here. Try again, or call us on %s.', 'fernhollow-clinic' ), $attributes['phone'] ),
	);
	?>
	<?php if ( '' !== $attributes['demoNote'] ) : ?>
		<p class="fernhollow-form__demo"><?php echo esc_html( $attributes['demoNote'] ); ?></p>
	<?php endif; ?>
	<form method="post" action="<?php echo esc_url( get_permalink() . '#request-message' ); ?>" novalidate aria-label="<?php esc_attr_e( 'Request a first visit', 'fernhollow-clinic' ); ?>">
		<?php if ( isset( $problems[ $state['problem'] ] ) ) : ?>
			<div class="fernhollow-form__alarm" role="group" aria-labelledby="request-problem" tabindex="-1" id="request-message">
				<p id="request-problem"><?php echo esc_html( $problems[ $state['problem'] ] ); ?></p>
				<?php
				if ( 'expired' !== $state['problem'] ) {
					fernhollow_clinic_phone_link( $attributes['phone'] );
				}
				?>
			</div>
		<?php elseif ( $errors ) : ?>
			<div class="fernhollow-form__alarm" role="group" aria-labelledby="request-errors" tabindex="-1" id="request-message">
				<h2 id="request-errors">
					<?php
					/* translators: %s: number of answers. */
					echo esc_html( sprintf( _n( '%s answer needs another look', '%s answers need another look', count( $errors ), 'fernhollow-clinic' ), number_format_i18n( count( $errors ) ) ) );
					?>
				</h2>
				<ul>
					<?php foreach ( $errors as $field => $message ) : ?>
						<li><a href="#request-<?php echo esc_attr( $field ); ?>"><?php echo esc_html( $message ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<section class="fernhollow-form__about">
			<h2><?php esc_html_e( 'About you', 'fernhollow-clinic' ); ?></h2>
			<?php
			fernhollow_clinic_input( 'name', 'text', $state );
			fernhollow_clinic_input( 'email', 'email', $state );
			fernhollow_clinic_input( 'phone', 'tel', $state, false );
			?>
		</section>

		<section>
			<h2><?php esc_html_e( 'Who’s coming', 'fernhollow-clinic' ); ?></h2>
			<?php fernhollow_clinic_select( 'people', $state ); ?>
		</section>

		<section>
			<h2><?php esc_html_e( 'When suits you', 'fernhollow-clinic' ); ?></h2>
			<?php
			fernhollow_clinic_pick( 'days', 'tiles', $state );
			fernhollow_clinic_pick( 'time', 'tiles', $state, $attributes['eveningNote'] );
			?>
		</section>

		<section>
			<h2><?php esc_html_e( 'Anything else', 'fernhollow-clinic' ); ?></h2>
			<?php
			fernhollow_clinic_pick( 'reason', 'rows', $state );
			fernhollow_clinic_select( 'payment', $state, __( 'Choose one', 'fernhollow-clinic' ) );
			?>
			<div class="fernhollow-form__field is-notes">
				<label for="request-notes"><?php echo esc_html( fernhollow_clinic_questions()['notes'] ); ?></label>
				<textarea id="request-notes" name="fernhollow[notes]" rows="3"<?php echo isset( $errors['notes'] ) ? ' aria-invalid="true"' : ''; ?><?php fernhollow_clinic_describe( $errors, 'notes', '' !== $attributes['notesHint'] ); ?>><?php echo esc_textarea( $notes ); ?></textarea>
				<?php if ( '' !== $attributes['notesHint'] ) : ?>
					<p class="fernhollow-form__hint" id="request-notes-hint"><?php echo esc_html( $attributes['notesHint'] ); ?></p>
				<?php endif; ?>
				<?php fernhollow_clinic_error( $errors, 'notes' ); ?>
			</div>
			<div class="fernhollow-form__consent">
				<label>
					<input id="request-consent" type="checkbox" name="fernhollow[consent]" value="yes" required<?php checked( $state['consent'] ); ?><?php echo isset( $errors['consent'] ) ? ' aria-invalid="true"' : ''; ?><?php fernhollow_clinic_describe( $errors, 'consent' ); ?>>
					<span>
						<?php
						/* translators: %s: name of the clinic. */
						echo esc_html( sprintf( __( 'I agree to %s contacting me about this request.', 'fernhollow-clinic' ), get_bloginfo( 'name', 'display' ) ) );
						?>
						<?php if ( get_privacy_policy_url() ) : ?>
							<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Read our privacy notice', 'fernhollow-clinic' ); ?></a>.
						<?php endif; ?>
					</span>
				</label>
				<?php fernhollow_clinic_error( $errors, 'consent' ); ?>
			</div>
			<div class="fernhollow-form__trap" aria-hidden="true">
				<label><?php esc_html_e( 'Leave this empty', 'fernhollow-clinic' ); ?> <input type="text" name="fernhollow[company]" tabindex="-1" autocomplete="off"></label>
			</div>
			<?php wp_nonce_field( 'fernhollow_request', 'fernhollow_nonce', false ); ?>
			<div class="wp-block-button">
				<button type="submit" class="wp-block-button__link wp-element-button" data-sending="<?php esc_attr_e( 'Sending your request', 'fernhollow-clinic' ); ?>"><?php esc_html_e( 'Send request', 'fernhollow-clinic' ); ?></button>
			</div>
		</section>
	</form>
	<?php
}
