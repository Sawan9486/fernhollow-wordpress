<?php
/**
 * The front desk's screens: the list of requests, and one request.
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Writes an answer out for people.
 *
 * @param array  $answers Saved answers.
 * @param string $field   Question.
 * @return string Text, not yet escaped.
 */
function fernhollow_clinic_answer( $answers, $field ) {
	$value   = $answers[ $field ] ?? '';
	$options = fernhollow_clinic_choices()[ $field ] ?? null;
	if ( $options ) {
		$value = implode( ', ', array_intersect_key( $options, array_flip( (array) $value ) ) );
	}
	return '' === $value ? __( 'Not given', 'fernhollow-clinic' ) : (string) $value;
}

/**
 * Reads the answers of a request.
 *
 * @param int $id Request ID.
 * @return array Answers.
 */
function fernhollow_clinic_answers( $id ) {
	$answers = get_post_meta( $id, '_fernhollow_answers', true );
	return is_array( $answers ) ? $answers : array();
}

/**
 * Chooses the columns of the list.
 *
 * @param array $columns Columns.
 * @return array Columns.
 */
function fernhollow_clinic_columns( $columns ) {
	return array(
		'cb'      => $columns['cb'],
		'title'   => __( 'Name', 'fernhollow-clinic' ),
		'status'  => __( 'Status', 'fernhollow-clinic' ),
		'reason'  => __( 'Visit for', 'fernhollow-clinic' ),
		'people'  => __( 'People', 'fernhollow-clinic' ),
		'days'    => __( 'Days', 'fernhollow-clinic' ),
		'time'    => __( 'Time of day', 'fernhollow-clinic' ),
		'date'    => __( 'Received', 'fernhollow-clinic' ),
		'deleted' => __( 'Deleted after', 'fernhollow-clinic' ),
	);
}
add_filter( 'manage_' . FERNHOLLOW_CLINIC_TYPE . '_posts_columns', 'fernhollow_clinic_columns' );

/**
 * Prints one cell of the list.
 *
 * @param string $column Column.
 * @param int    $id     Request ID.
 * @return void
 */
function fernhollow_clinic_column( $column, $id ) {
	if ( 'status' === $column ) {
		echo esc_html( fernhollow_clinic_statuses()[ get_post_meta( $id, '_fernhollow_status', true ) ] ?? '' );
	} elseif ( 'deleted' === $column ) {
		echo esc_html( wp_date( get_option( 'date_format' ), get_post_timestamp( $id ) + FERNHOLLOW_CLINIC_KEEP_DAYS * DAY_IN_SECONDS ) );
	} else {
		echo esc_html( fernhollow_clinic_answer( fernhollow_clinic_answers( $id ), $column ) );
	}
}
add_action( 'manage_' . FERNHOLLOW_CLINIC_TYPE . '_posts_custom_column', 'fernhollow_clinic_column', 10, 2 );

/**
 * Leaves out what makes no sense for a request: quick edit, and the word "Private".
 *
 * @param array   $items Row actions or states.
 * @param WP_Post $post  Post in the row.
 * @return array Items.
 */
function fernhollow_clinic_tidy_row( $items, $post ) {
	if ( FERNHOLLOW_CLINIC_TYPE === $post->post_type ) {
		unset( $items['inline hide-if-no-js'], $items['private'] );
	}
	return $items;
}
add_filter( 'post_row_actions', 'fernhollow_clinic_tidy_row', 10, 2 );
add_filter( 'display_post_states', 'fernhollow_clinic_tidy_row', 10, 2 );
add_filter(
	'bulk_actions-edit-' . FERNHOLLOW_CLINIC_TYPE,
	static function ( $actions ) {
		unset( $actions['edit'] );
		return $actions;
	}
);

/**
 * Sets up the screen of one request.
 *
 * @return void
 */
function fernhollow_clinic_boxes() {
	remove_meta_box( 'submitdiv', FERNHOLLOW_CLINIC_TYPE, 'side' );
	remove_meta_box( 'slugdiv', FERNHOLLOW_CLINIC_TYPE, 'normal' );
	add_meta_box( 'fernhollow-answers', __( 'Answers', 'fernhollow-clinic' ), 'fernhollow_clinic_answers_box', FERNHOLLOW_CLINIC_TYPE, 'normal' );
	add_meta_box( 'fernhollow-status', __( 'Status', 'fernhollow-clinic' ), 'fernhollow_clinic_status_box', FERNHOLLOW_CLINIC_TYPE, 'side' );
}
add_action( 'add_meta_boxes_' . FERNHOLLOW_CLINIC_TYPE, 'fernhollow_clinic_boxes' );

/**
 * Prints the answers.
 *
 * @param WP_Post $post Request.
 * @return void
 */
function fernhollow_clinic_answers_box( $post ) {
	$answers = fernhollow_clinic_answers( $post->ID );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( fernhollow_clinic_questions() as $field => $question ) {
		$answer = esc_html( fernhollow_clinic_answer( $answers, $field ) );
		if ( 'email' === $field && ! empty( $answers['email'] ) ) {
			$answer = sprintf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $answers['email'] ), $answer );
		}
		printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $question ), wp_kses_post( nl2br( $answer ) ) );
	}
	echo '</tbody></table>';
}

/**
 * Prints the status, and the buttons that save and delete.
 *
 * @param WP_Post $post Request.
 * @return void
 */
function fernhollow_clinic_status_box( $post ) {
	$now = get_post_meta( $post->ID, '_fernhollow_status', true );
	wp_nonce_field( 'fernhollow_status_' . $post->ID, 'fernhollow_status_nonce' );
	?>
	<p>
		<label for="fernhollow-status-field" class="screen-reader-text"><?php esc_html_e( 'Status', 'fernhollow-clinic' ); ?></label>
		<select id="fernhollow-status-field" name="fernhollow_status">
			<?php foreach ( fernhollow_clinic_statuses() as $status => $label ) : ?>
				<option value="<?php echo esc_attr( $status ); ?>"<?php selected( $status, $now ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p><?php submit_button( __( 'Save', 'fernhollow-clinic' ), 'primary', 'save', false ); ?></p>
	<?php if ( current_user_can( 'delete_post', $post->ID ) ) : ?>
		<p><a class="submitdelete" href="<?php echo esc_url( get_delete_post_link( $post->ID, '', true ) ); ?>"><?php esc_html_e( 'Delete now', 'fernhollow-clinic' ); ?></a></p>
	<?php endif; ?>
	<?php
}

/**
 * Saves the status.
 *
 * @param int $id Request ID.
 * @return void
 */
function fernhollow_clinic_save_status( $id ) {
	$nonce = isset( $_POST['fernhollow_status_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fernhollow_status_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, "fernhollow_status_{$id}" ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$status = isset( $_POST['fernhollow_status'] ) ? sanitize_key( wp_unslash( $_POST['fernhollow_status'] ) ) : '';
	if ( isset( fernhollow_clinic_statuses()[ $status ] ) ) {
		update_post_meta( $id, '_fernhollow_status', $status );
	}
}
add_action( 'save_post_' . FERNHOLLOW_CLINIC_TYPE, 'fernhollow_clinic_save_status' );
