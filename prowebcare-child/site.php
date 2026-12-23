<?php
/**
 * This site's details, in one place.
 *
 * Until colors.accent is filled in, the site looks exactly as before. Then the login screen,
 * the emails, Fluent Forms and blog articles take these values. An empty value means "use the default".
 *
 * @package ProWebCareChild
 */

defined( 'ABSPATH' ) || exit;

return array(
	// Name in the login screen and emails. Empty: the site title. The accent word is printed after it, in colour.
	'name'          => '',
	'name_accent'   => '',
	'tagline'       => '',

	// Email footer and call bar. Phone in international form, for example +15145550100.
	'address'       => '',
	'phone'         => '',
	'phone_text'    => '',
	'whatsapp'      => '',
	'booking_url'   => '',
	'booking_text'  => '',
	'email_note'    => '',

	// Hex colours only: email programs understand nothing else. The rest is worked out from the accent.
	'colors'        => array(
		'accent'       => '',
		'accent_dark'  => '',
		'text'         => '',
		'muted'        => '',
		'surface'      => '',
		'border'       => '',
		'dark'         => '',
	),

	// Font lists with a fallback, for example "'Inter', Arial, sans-serif". Add the files in theme.json.
	'font_head'     => '',
	'font_body'     => '',

	// At most two files, the ones used at the top of the page. For example 'assets/fonts/inter.woff2'.
	'preload_fonts' => array(),

	'features'      => array(
		'login'          => true,  // Login screen in the site's look.
		'email'          => true,  // One layout for form, password and alert emails.
		'forms'          => true,  // Fluent Forms in the site's colours.
		'article'        => true,  // Spacing, tables and quotes in blog articles.
		'loading'        => true,  // Shimmering placeholders until pictures, maps and embedded videos arrive.
		'call_bar'       => false, // Call, WhatsApp and book buttons at the bottom of phones. Needs a phone number.
		'external_links' => false, // Links to other websites open in a new tab.
		'lead_event'     => false, // Count sent forms, phone taps and WhatsApp taps in GA4 and Clarity.
	),
);
