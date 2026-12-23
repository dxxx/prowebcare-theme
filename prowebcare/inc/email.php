<?php
/**
 * One layout for the emails WordPress sends: form notifications, password resets, alerts. Feature: email.
 *
 * Left alone: emails that bring their own full layout (WooCommerce, newsletters), multipart
 * emails, and emails that are not in UTF-8.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

const PROWEBCARE_MAIL_MARK = '<!-- prowebcare-mail -->';

/**
 * Hook the mail functions, if the feature is on.
 */
function prowebcare_mail_setup() {
	if ( ! prowebcare_feature( 'email' ) ) {
		return;
	}

	// Late, so it runs after every plugin that shapes the message.
	add_filter( 'wp_mail', 'prowebcare_mail_wrap', 99 );
	add_action( 'phpmailer_init', 'prowebcare_mail_add_plain_text', 99 );

	// Fluent Forms: send only the answers, the layout comes from here.
	add_filter( 'fluentform/send_plain_html_email', '__return_true' );
}
add_action( 'init', 'prowebcare_mail_setup' );

/**
 * Put a message in the layout.
 *
 * @param array $mail Arguments of wp_mail().
 * @return array
 */
function prowebcare_mail_wrap( $mail ) {
	$message  = isset( $mail['message'] ) ? (string) $mail['message'] : '';
	$headers  = prowebcare_mail_headers( isset( $mail['headers'] ) ? $mail['headers'] : '' );
	$subject  = isset( $mail['subject'] ) ? (string) $mail['subject'] : '';
	$declared = strtolower( implode( ' ', preg_grep( '/^content-type:/i', $headers ) ) );

	// Without a header, plugins can still set the type with WordPress's own filter.
	$type = '' !== $declared ? $declared : strtolower( (string) apply_filters( 'wp_mail_content_type', 'text/plain' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals

	prowebcare_mail_plain_text( '' );

	if ( '' === trim( $message ) || false !== strpos( $type, 'multipart' ) || preg_match( '/<(?:!doctype|html|body)\b/i', $message ) || false !== strpos( $message, PROWEBCARE_MAIL_MARK ) ) {
		return $mail;
	}

	// Letters in another encoding would be lost.
	if ( preg_match( '/charset=(?!["\']?utf-?8)/', $declared ) || ! preg_match( '//u', $message . $subject ) ) {
		return $mail;
	}

	if ( false !== strpos( $type, 'text/html' ) ) {
		$content = $message;
	} elseif ( '' === $declared && preg_match( '/<(?:p|br|div|table|a|strong|ul|ol|h[1-6])\b[^>]*>/i', $message ) ) {
		// Nobody said this is HTML, so keep only harmless tags.
		$content = wp_kses_post( $message );
	} else {
		$content = '';
	}

	if ( '' === $content ) {
		$plain   = trim( $message );
		$content = prowebcare_mail_text_to_html( $plain );
	} else {
		$content = make_clickable( prowebcare_mail_style_fluent( $content ) );
		$plain   = prowebcare_mail_html_to_text( prowebcare_mail_show_links( $content ) );
	}

	$mail['message'] = prowebcare_mail_layout( $subject, $content );
	$mail['headers'] = array_values( preg_grep( '/^content-type:/i', $headers, PREG_GREP_INVERT ) );

	$mail['headers'][] = 'Content-Type: text/html; charset=UTF-8';

	prowebcare_mail_plain_text( $plain );

	return $mail;
}

/**
 * Add the plain text version, for mail programs and spam filters that want one.
 *
 * @param \PHPMailer\PHPMailer\PHPMailer $phpmailer Mailer about to send.
 */
function prowebcare_mail_add_plain_text( $phpmailer ) {
	$plain = prowebcare_mail_plain_text();

	if ( '' !== $plain && false !== strpos( (string) $phpmailer->Body, PROWEBCARE_MAIL_MARK ) ) {
		$phpmailer->AltBody = $plain; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	}

	prowebcare_mail_plain_text( '' );
}

/**
 * Remember the plain text of the message being sent.
 *
 * @param string|null $set New text, or null to only read it.
 * @return string
 */
function prowebcare_mail_plain_text( $set = null ) {
	static $plain = '';

	if ( null !== $set ) {
		$plain = $set;
	}

	return $plain;
}

/**
 * Mail headers as a list of lines.
 *
 * @param string|string[] $headers Headers as given to wp_mail().
 * @return string[]
 */
function prowebcare_mail_headers( $headers ) {
	$lines = is_array( $headers ) ? $headers : preg_split( '/\r\n|\r|\n/', (string) $headers );

	return array_values( array_filter( array_map( 'trim', array_map( 'strval', $lines ) ), 'strlen' ) );
}

/**
 * Plain text as paragraphs with clickable links.
 *
 * @param string $text Plain text.
 * @return string
 */
function prowebcare_mail_text_to_html( $text ) {
	// Not \R: without the u flag it also matches a byte inside letters such as "ą".
	$text  = preg_replace( '/\r\n|\r/', "\n", $text );
	$text  = preg_replace( '/<(https?:\/\/[^>\s]+)>/', '$1', $text );
	$parts = preg_split( '/\n{2,}/', make_clickable( esc_html( $text ) ) );

	return '<p style="margin:0 0 14px;">' . implode( '</p><p style="margin:0 0 14px;">', array_map( 'nl2br', $parts ) ) . '</p>';
}

/**
 * Write the address after each link, for readers who only see text.
 *
 * @param string $html HTML.
 * @return string
 */
function prowebcare_mail_show_links( $html ) {
	return preg_replace_callback(
		'~<a\b[^>]*\bhref=(["\'])(https?://.*?)\1[^>]*>(.*?)</a>~is',
		static function ( $link ) {
			$label = trim( wp_strip_all_tags( $link[3] ) );

			return $label === $link[2] ? $link[2] : trim( $label . ' ' . $link[2] );
		},
		$html
	);
}

/**
 * HTML as readable plain text.
 *
 * @param string $html HTML.
 * @return string
 */
function prowebcare_mail_html_to_text( $html ) {
	$text = preg_replace( '~<br\s*/?>|</(?:p|tr|h[1-6]|li|div)>~i', "\n", $html );
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' );

	return trim( preg_replace( "/\n\s*\n\s*/", "\n\n", $text ) );
}

/**
 * Restyle the answers table of Fluent Forms: small label above each answer, a thin line between.
 *
 * @param string $html Message.
 * @return string
 */
function prowebcare_mail_style_fluent( $html ) {
	$color = prowebcare_site()['colors'];
	$label = 'padding:14px 0 4px;text-align:left;font-size:12px;line-height:1.3;font-weight:700;color:' . $color['muted'] . ';';
	$value = 'padding:0 0 14px;border-bottom:1px solid ' . $color['border'] . ';font-size:15px;line-height:1.55;color:' . $color['text'] . ';word-break:break-word;';

	$html = preg_replace( '~<p>\s*(<table class="ff_all_data".*?</table>)\s*</p>~s', '$1', $html );

	return preg_replace_callback(
		'~<table class="ff_all_data".*?</table>~s',
		static function ( $table ) use ( $label, $value ) {
			$out = preg_replace( '~<table[^>]*>~', '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;border-collapse:collapse;">', $table[0], 1 );
			$out = preg_replace( '~<th\b[^>]*>~', '<th style="' . $label . '">', $out );

			// Outlook on Windows needs real line breaks in long answers.
			return preg_replace_callback(
				'~<td\b[^>]*>(.*?)</td>~s',
				static function ( $cell ) use ( $value ) {
					return '<td style="' . $value . '">' . nl2br( trim( $cell[1] ), false ) . '</td>';
				},
				$out
			);
		},
		$html
	);
}

/**
 * The email document. Tables and inline styles, because Outlook on Windows understands little else.
 *
 * @param string $subject Subject line, used as the heading.
 * @param string $content Message as HTML.
 * @return string
 */
function prowebcare_mail_layout( $subject, $content ) {
	$site  = prowebcare_site();
	$color = $site['colors'];
	$host  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$body  = esc_attr( prowebcare_font_stack( $site['font_body'] ? $site['font_body'] : 'Arial, Helvetica, sans-serif' ) );
	$head  = $site['font_head'] ? esc_attr( prowebcare_font_stack( $site['font_head'] ) ) : $body;
	$phone = preg_replace( '/[^0-9+]/', '', $site['phone'] );
	$intro = wp_html_excerpt( preg_replace( '/\s+/u', ' ', prowebcare_mail_html_to_text( $content ) ), 110, '…' );

	/* translators: %s: site address. */
	$note = $site['email_note'] ? $site['email_note'] : sprintf( __( 'Automatic email from %s.', 'prowebcare' ), $host );

	// "[Site name] Subject" becomes "Subject": the header already says who is writing.
	$title = trim( preg_replace( '/^\[[^\]]*\]\s*/', '', wp_specialchars_decode( $subject, ENT_QUOTES ) ) );

	ob_start();
	?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( str_replace( '_', '-', get_locale() ) ); ?>" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title><?php echo esc_html( $title ); ?></title>
<style>
a{color:<?php echo esc_attr( $color['link'] ); ?>;}
@media (max-width:620px){.card{width:100%!important;}.pad{padding-left:22px!important;padding-right:22px!important;}}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?php echo esc_attr( $color['surface'] ); ?>;">
<?php echo PROWEBCARE_MAIL_MARK; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- constant. ?>

<div style="display:none;max-height:0;overflow:hidden;mso-hide:all;"><?php echo esc_html( $intro ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:<?php echo esc_attr( $color['surface'] ); ?>;">
<tr><td align="center" style="padding:32px 12px;">
	<table role="presentation" class="card" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:<?php echo esc_attr( $color['card'] ); ?>;border:1px solid <?php echo esc_attr( $color['border'] ); ?>;border-radius:12px;border-collapse:separate;overflow:hidden;">
		<tr><td style="height:4px;line-height:4px;font-size:0;background-color:<?php echo esc_attr( $color['accent'] ); ?>;">&nbsp;</td></tr>
		<tr><td class="pad" style="padding:26px 36px 22px;border-bottom:1px solid <?php echo esc_attr( $color['border'] ); ?>;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none;font-family:<?php echo $head; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>;font-size:22px;line-height:1.2;font-weight:700;color:<?php echo esc_attr( $color['text'] ); ?>;"><?php echo esc_html( $site['name'] ); ?><?php if ( $site['name_accent'] ) : ?> <span style="color:<?php echo esc_attr( $color['link'] ); ?>;"><?php echo esc_html( $site['name_accent'] ); ?></span><?php endif; ?></a>
			<?php if ( $site['tagline'] ) : ?>
			<br><span style="font-family:<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>;font-size:13px;line-height:1.4;color:<?php echo esc_attr( $color['muted'] ); ?>;"><?php echo esc_html( $site['tagline'] ); ?></span>
			<?php endif; ?>
		</td></tr>
		<?php if ( '' !== $title ) : ?>
		<tr><td class="pad" style="padding:28px 36px 4px;">
			<h1 style="margin:0;font-family:<?php echo $head; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>;font-size:21px;line-height:1.3;font-weight:700;color:<?php echo esc_attr( $color['text'] ); ?>;"><?php echo esc_html( $title ); ?></h1>
		</td></tr>
		<?php endif; ?>
		<tr><td class="pad" style="padding:16px 36px 30px;font-family:<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>;font-size:15px;line-height:1.6;color:<?php echo esc_attr( $color['text'] ); ?>;word-break:break-word;">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped plain text, or the sender's own HTML. ?>
		</td></tr>
		<tr><td class="pad" style="padding:22px 36px;background-color:<?php echo esc_attr( $color['dark'] ); ?>;font-family:<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>;font-size:13px;line-height:1.65;color:<?php echo esc_attr( $color['on_dark'] ); ?>;">
			<strong><?php echo esc_html( trim( $site['name'] . ' ' . $site['name_accent'] ) ); ?></strong><br>
			<?php if ( $site['address'] ) : ?>
				<?php echo esc_html( $site['address'] ); ?><br>
			<?php endif; ?>
			<?php if ( $phone ) : ?>
			<a href="<?php echo esc_attr( 'tel:' . $phone ); ?>" style="color:<?php echo esc_attr( $color['on_dark'] ); ?>;"><?php echo esc_html( $site['phone_text'] ? $site['phone_text'] : $site['phone'] ); ?></a><br>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:<?php echo esc_attr( $color['on_dark'] ); ?>;"><?php echo esc_html( $host ); ?></a>
		</td></tr>
	</table>
	<p style="margin:16px 0 0;font-family:<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>;font-size:12px;line-height:1.5;color:<?php echo esc_attr( $color['muted'] ); ?>;"><?php echo esc_html( $note ); ?></p>
</td></tr>
</table>
</body>
</html>
	<?php
	return trim( ob_get_clean() );
}
