<?php
/**
 * Plugin Name:       Yazbil Site Assistant
 * Plugin URI:        https://yazbil.com/wordpress-yapay-zeka-asistani
 * Description:       Adds your Yazbil assistant to your site. It answers visitors from the information you write and lets them leave their contact details.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Yazbil
 * Author URI:        https://yazbil.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       yazbil-site-assistant
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

const YAZBIL_SA_OPTION = 'yazbil_site_assistant';
const YAZBIL_SA_ORIGIN = 'https://yazbil.com';
const YAZBIL_SA_PAGE   = 'yazbil-site-assistant';
const YAZBIL_SA_HANDLE = 'yazbil-site-assistant';

function yazbil_sa_settings(): array {
	$stored = get_option( YAZBIL_SA_OPTION, array() );
	$stored = is_array( $stored ) ? $stored : array();

	return array(
		'id'      => yazbil_sa_find_id( (string) ( $stored['id'] ?? '' ) ),
		'enabled' => ! empty( $stored['enabled'] ),
	);
}

function yazbil_sa_find_id( string $text ): string {
	$found = preg_match( '/\bchn_[0-9a-f]{24}\b/', $text, $match );

	return 1 === $found ? $match[0] : '';
}

function yazbil_sa_site_origin(): string {
	$parts = wp_parse_url( home_url() );
	if ( ! is_array( $parts ) || empty( $parts['host'] ) ) {
		return '';
	}
	$origin = strtolower( ( $parts['scheme'] ?? 'https' ) . '://' . $parts['host'] );

	return empty( $parts['port'] ) ? $origin : $origin . ':' . $parts['port'];
}

function yazbil_sa_allowed_origins( string $policy ): array {
	foreach ( explode( ';', $policy ) as $directive ) {
		$words = preg_split( '/\s+/', trim( $directive ) );
		if ( is_array( $words ) && 'frame-ancestors' === strtolower( (string) array_shift( $words ) ) ) {
			return array_map( 'strtolower', $words );
		}
	}

	return array();
}

function yazbil_sa_check( string $id ): string {
	$response = wp_remote_get( YAZBIL_SA_ORIGIN . '/widget/' . $id, array( 'timeout' => 8 ) );
	if ( is_wp_error( $response ) ) {
		return 'unreachable';
	}
	$status = (int) wp_remote_retrieve_response_code( $response );
	if ( 404 === $status ) {
		return 'unknown';
	}
	if ( 200 !== $status ) {
		return 'unreachable';
	}
	$policy  = wp_remote_retrieve_header( $response, 'content-security-policy' );
	$policy  = is_array( $policy ) ? implode( ';', $policy ) : (string) $policy;
	$allowed = yazbil_sa_allowed_origins( $policy );

	return in_array( yazbil_sa_site_origin(), $allowed, true ) ? 'ready' : 'origin';
}

function yazbil_sa_messages(): array {
	return array(
		'ready'       => array( 'success', __( 'Saved. Your assistant is on your site.', 'yazbil-site-assistant' ) ),
		'off'         => array( 'success', __( 'Saved. The assistant is not shown on your site.', 'yazbil-site-assistant' ) ),
		'invalid'     => array( 'error', __( 'No assistant code was found in the text. Copy the whole code from Yazbil and paste it again.', 'yazbil-site-assistant' ) ),
		'unknown'     => array( 'error', __( 'Yazbil does not know this assistant, or it is switched off there. Check the code in your Yazbil account.', 'yazbil-site-assistant' ) ),
		/* translators: %s: address of this website */
		'origin'      => array( 'warning', sprintf( __( 'Saved, but the assistant will not open yet. Add this address to the allowed sites in your Yazbil account: %s', 'yazbil-site-assistant' ), yazbil_sa_site_origin() ) ),
		'unreachable' => array( 'warning', __( 'Saved, but Yazbil could not be reached to check the code. Open your site and try the chat button.', 'yazbil-site-assistant' ) ),
	);
}

function yazbil_sa_save(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change this setting.', 'yazbil-site-assistant' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'yazbil_sa_save' );

	$enabled = isset( $_POST['yazbil_sa_enabled'] );
	$code    = isset( $_POST['yazbil_sa_code'] ) ? wp_kses( wp_unslash( $_POST['yazbil_sa_code'] ), array( 'script' => array( 'data-account' => true ) ) ) : '';
	$id      = yazbil_sa_find_id( $code );

	if ( ! $enabled ) {
		$result = 'off';
	} elseif ( '' === $id ) {
		$result = 'invalid';
	} else {
		$result = yazbil_sa_check( $id );
	}

	if ( 'invalid' !== $result && 'unknown' !== $result ) {
		update_option(
			YAZBIL_SA_OPTION,
			array(
				'id'      => $id,
				'enabled' => $enabled,
			)
		);
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'   => YAZBIL_SA_PAGE,
				'result' => $result,
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_post_yazbil_sa_save', 'yazbil_sa_save' );

function yazbil_sa_menu(): void {
	add_options_page(
		__( 'Yazbil Site Assistant', 'yazbil-site-assistant' ),
		__( 'Yazbil Assistant', 'yazbil-site-assistant' ),
		'manage_options',
		YAZBIL_SA_PAGE,
		'yazbil_sa_render_page'
	);
}
add_action( 'admin_menu', 'yazbil_sa_menu' );

function yazbil_sa_action_links( array $links ): array {
	$url = admin_url( 'options-general.php?page=' . YAZBIL_SA_PAGE );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'yazbil-site-assistant' ) . '</a>' );

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'yazbil_sa_action_links' );

function yazbil_sa_render_notice(): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$result   = isset( $_GET['result'] ) ? sanitize_key( wp_unslash( $_GET['result'] ) ) : '';
	$messages = yazbil_sa_messages();
	if ( ! isset( $messages[ $result ] ) ) {
		return;
	}
	list( $kind, $message ) = $messages[ $result ];
	printf( '<div class="notice notice-%1$s"><p>%2$s</p></div>', esc_attr( $kind ), esc_html( $message ) );
}

function yazbil_sa_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = yazbil_sa_settings();
	$is_new   = '' === $settings['id'];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Yazbil Site Assistant', 'yazbil-site-assistant' ); ?></h1>
		<?php yazbil_sa_render_notice(); ?>
		<?php if ( $is_new ) : ?>
			<p>
				<?php esc_html_e( 'You need an assistant code from Yazbil. While creating the assistant, enter this address as the allowed site:', 'yazbil-site-assistant' ); ?>
				<code><?php echo esc_html( yazbil_sa_site_origin() ); ?></code>
			</p>
			<p>
				<a class="button" href="<?php echo esc_url( YAZBIL_SA_ORIGIN . '/#asistan' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Create an assistant on Yazbil', 'yazbil-site-assistant' ); ?></a>
			</p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="yazbil_sa_save">
			<?php wp_nonce_field( 'yazbil_sa_save' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="yazbil_sa_code"><?php esc_html_e( 'Assistant code', 'yazbil-site-assistant' ); ?></label></th>
					<td>
						<textarea id="yazbil_sa_code" name="yazbil_sa_code" rows="3" class="large-text code" spellcheck="false"><?php echo esc_textarea( $settings['id'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Paste the code Yazbil gave you, or only the part that starts with chn_.', 'yazbil-site-assistant' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Visibility', 'yazbil-site-assistant' ); ?></th>
					<td>
						<label for="yazbil_sa_enabled">
							<input type="checkbox" id="yazbil_sa_enabled" name="yazbil_sa_enabled" value="1" <?php checked( $settings['enabled'] ); ?>>
							<?php esc_html_e( 'Show the assistant on my site', 'yazbil-site-assistant' ); ?>
						</label>
						<p class="description">
							<?php esc_html_e( 'When this is on, visitors\' browsers load the chat from yazbil.com. What a visitor writes is sent to Yazbil and to its model provider abroad to produce an answer.', 'yazbil-site-assistant' ); ?>
							<a href="<?php echo esc_url( YAZBIL_SA_ORIGIN . '/gizlilik' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy', 'yazbil-site-assistant' ); ?></a>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save', 'yazbil-site-assistant' ) ); ?>
		</form>
	</div>
	<?php
}

function yazbil_sa_enqueue(): void {
	$settings = yazbil_sa_settings();
	if ( ! $settings['enabled'] || '' === $settings['id'] ) {
		return;
	}
	wp_enqueue_script(
		YAZBIL_SA_HANDLE,
		YAZBIL_SA_ORIGIN . '/widget/embed.js',
		array(),
		'1.0.1',
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'yazbil_sa_enqueue' );

function yazbil_sa_script_tag( string $tag, string $handle ): string {
	if ( YAZBIL_SA_HANDLE !== $handle ) {
		return $tag;
	}
	$processor = new WP_HTML_Tag_Processor( $tag );
	if ( $processor->next_tag( 'script' ) ) {
		$processor->set_attribute( 'data-account', yazbil_sa_settings()['id'] );
		$processor->set_attribute( 'data-no-optimize', '1' );
		$processor->set_attribute( 'data-cfasync', 'false' );
	}

	return $processor->get_updated_html();
}
add_filter( 'script_loader_tag', 'yazbil_sa_script_tag', 10, 2 );
