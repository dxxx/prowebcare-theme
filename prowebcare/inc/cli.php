<?php
/**
 * WP-CLI commands for setting up a site.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sets up a site from the child theme's site.php.
 */
class ProWebCare_CLI {

	/**
	 * Copies the site's colours, fonts and width into Elementor's Site Settings.
	 *
	 * Without --apply it only shows what would change.
	 *
	 * ## OPTIONS
	 *
	 * [--apply]
	 * : Write the changes. The old settings are kept in the post meta _prowebcare_kit_backup.
	 *
	 * ## EXAMPLES
	 *
	 *     wp prowebcare kit
	 *     wp prowebcare kit --apply
	 *
	 * @param array $args  Not used.
	 * @param array $assoc Options.
	 */
	public function kit( $args, $assoc ) {
		$result = function_exists( 'prowebcare_elementor_kit' )
			? prowebcare_elementor_kit( ! empty( $assoc['apply'] ) )
			: new WP_Error( 'no_elementor', 'Elementor is not active.' );

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}

		foreach ( $result as $line ) {
			WP_CLI::log( $line );
		}

		WP_CLI::success( empty( $assoc['apply'] ) ? 'Nothing written. Add --apply to write this.' : 'Elementor Site Settings updated.' );
	}

	/**
	 * Saves sample emails as HTML files, to look at them without sending any.
	 *
	 * ## OPTIONS
	 *
	 * <folder>
	 * : Where to save them. Use a folder outside the website.
	 *
	 * @subcommand email-preview
	 *
	 * @param array $args Folder.
	 */
	public function email_preview( $args ) {
		if ( ! prowebcare_feature( 'email' ) ) {
			WP_CLI::error( 'Branded emails are off. Set colors.accent in site.php first.' );
		}

		if ( ! wp_mkdir_p( $args[0] ) ) {
			WP_CLI::error( 'Cannot create the folder.' );
		}

		foreach ( prowebcare_mail_samples() as $name => $mail ) {
			$mail = prowebcare_mail_wrap( $mail );
			file_put_contents( "{$args[0]}/$name.html", $mail['message'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			file_put_contents( "{$args[0]}/$name.txt", prowebcare_mail_plain_text() ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}

		prowebcare_mail_plain_text( '' );
		WP_CLI::success( 'Sample emails saved. Nothing was sent.' );
	}
}

/**
 * Made-up emails: a form answer and a password reset.
 *
 * @return array[]
 */
function prowebcare_mail_samples() {
	return array(
		'form'  => array(
			'subject' => 'New request from the website',
			'message' => '<p><table class="ff_all_data"><tr><th>Name</th></tr><tr><td>Sample Person</td></tr><tr><th>Email</th></tr><tr><td>sample@example.com</td></tr><tr><th>Message</th></tr><tr><td>' . "Hello,\nplease call me back." . '</td></tr></table></p>',
			'headers' => array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: sample@example.com' ),
		),
		'reset' => array(
			'subject' => '[' . get_bloginfo( 'name' ) . '] Password Reset',
			'message' => "Someone asked for a new password for this account:\r\n\r\nUsername: sample\r\n\r\nIf this was a mistake, ignore this email.\r\n\r\n<" . home_url( '/wp-login.php?action=sample' ) . ">\r\n",
			'headers' => '',
		),
	);
}

WP_CLI::add_command( 'prowebcare', 'ProWebCare_CLI' );
