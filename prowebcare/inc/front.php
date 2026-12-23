<?php
/**
 * What the site's settings switch on for visitors.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load the site's colours and the styles of the features in use.
 */
function prowebcare_front_styles() {
	$css = prowebcare_site_css();

	if ( ! $css ) {
		return;
	}

	wp_add_inline_style( 'prowebcare-base', $css );

	$styles = array(
		'loading'  => true,
		'forms'    => defined( 'FLUENTFORM' ),
		'article'  => is_singular( 'post' ),
		'call_bar' => prowebcare_has_call_bar(),
	);

	foreach ( $styles as $feature => $needed ) {
		if ( $needed && prowebcare_feature( $feature ) ) {
			$name = str_replace( '_', '-', $feature );
			wp_enqueue_style( 'prowebcare-' . $name, get_theme_file_uri( "assets/css/$name.css" ), array( 'prowebcare-base' ), prowebcare_version() );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'prowebcare_front_styles', 15 );

/**
 * Tell the browser the site's colour, and fetch the most important fonts early.
 */
function prowebcare_head_tags() {
	$site = prowebcare_site();

	if ( '' === $site['colors']['accent'] ) {
		return;
	}

	printf( '<meta name="theme-color" content="%s">' . "\n", esc_attr( $site['colors']['accent'] ) );

	foreach ( (array) $site['preload_fonts'] as $file ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( $file ) ) );
	}
}
add_action( 'wp_head', 'prowebcare_head_tags', 2 );

/**
 * Note when each picture or embed has arrived, so its placeholder can stop. See loading.css.
 *
 * In the head, before the first picture. Lazy loading plugins first load a tiny stand-in
 * (a data: address, with the real one in data-src): that does not count.
 *
 * If a speed plugin holds this script back until the page is there, it does nothing: pictures
 * that already arrived would shimmer for ever. Slots still empty 10 seconds after the page
 * has loaded are given up, because their service was refused or blocked.
 */
function prowebcare_loading_script() {
	if ( ! prowebcare_feature( 'loading' ) ) {
		return;
	}

	wp_print_inline_script_tag(
		'(function(d,w){if(d.body)return;' .
		'function done(e){var t=e.target,s;if(!t||!/^(IMG|IFRAME)$/.test(t.nodeName))return;' .
		's=t.currentSrc||t.src||"";' .
		'if(e.type==="load"&&/^data:/.test(s)&&(t.dataset.src||t.dataset.lazySrc))return;' .
		't.classList.add("is-loaded");}' .
		'd.addEventListener("load",done,true);d.addEventListener("error",done,true);' .
		'var c=d.documentElement.classList;c.add("has-placeholders");' .
		'w.addEventListener("load",function(){setTimeout(function(){c.add("slots-over");},10000);});' .
		'})(document,window);'
	);
}
add_action( 'wp_head', 'prowebcare_loading_script', 1 );

/**
 * Whether this page gets the call bar. Not in the shop's checkout, where it would cover the pay button.
 *
 * @return bool
 */
function prowebcare_has_call_bar() {
	$is_checkout = function_exists( 'is_checkout' ) && ( is_cart() || is_checkout() );

	return prowebcare_feature( 'call_bar' ) && prowebcare_site()['phone'] && ! $is_checkout;
}

/**
 * Print the call bar: call, then WhatsApp and book if the site has them. Phones only, see call-bar.css.
 */
function prowebcare_call_bar() {
	if ( ! prowebcare_has_call_bar() ) {
		return;
	}

	$site = prowebcare_site();
	?>
	<nav class="prowebcare-call-bar" aria-label="<?php esc_attr_e( 'Contact', 'prowebcare' ); ?>">
		<a href="<?php echo esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', $site['phone'] ) ); ?>">
			<?php
			if ( $site['whatsapp'] || $site['booking_url'] ) {
				esc_html_e( 'Call', 'prowebcare' ); // The number does not fit beside other buttons.
			} else {
				/* translators: %s: phone number. */
				echo esc_html( sprintf( __( 'Call %s', 'prowebcare' ), $site['phone_text'] ? $site['phone_text'] : $site['phone'] ) );
			}
			?>
		</a>
		<?php if ( $site['whatsapp'] ) : ?>
			<a href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $site['whatsapp'] ) ); ?>">WhatsApp</a>
		<?php endif; ?>
		<?php if ( $site['booking_url'] ) : ?>
			<a href="<?php echo esc_url( $site['booking_url'] ); ?>"><?php echo esc_html( $site['booking_text'] ); ?></a>
		<?php endif; ?>
	</nav>
	<?php
}
add_action( 'wp_footer', 'prowebcare_call_bar' );

/**
 * Open links to other websites in a new tab. Links that already have a target are left alone.
 *
 * @param string $html Page content.
 * @return string
 */
function prowebcare_external_links( $html ) {
	if ( ! prowebcare_feature( 'external_links' ) || false === stripos( $html, '<a ' ) ) {
		return $html;
	}

	$home = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$tags = new WP_HTML_Tag_Processor( $html );

	while ( $tags->next_tag( 'a' ) ) {
		$href = $tags->get_attribute( 'href' );
		$host = is_string( $href ) ? wp_parse_url( $href, PHP_URL_HOST ) : '';

		if ( ! $host || preg_replace( '/^www\./', '', strtolower( $host ) ) === $home || null !== $tags->get_attribute( 'target' ) ) {
			continue;
		}

		$rel = $tags->get_attribute( 'rel' );
		$rel = is_string( $rel ) ? preg_split( '/\s+/', $rel, -1, PREG_SPLIT_NO_EMPTY ) : array();

		$tags->set_attribute( 'target', '_blank' );
		$tags->set_attribute( 'rel', implode( ' ', array_unique( array_merge( $rel, array( 'noopener' ) ) ) ) );
	}

	return $tags->get_updated_html();
}
add_filter( 'the_content', 'prowebcare_external_links', 99 );
add_filter( 'elementor/frontend/the_content', 'prowebcare_external_links', 99 );

/**
 * Tell the analytics already on the page about leads: a Fluent Form sent, a tap on a phone
 * number, a tap on WhatsApp. No personal data is passed on, only the form's number.
 *
 * Nothing is loaded here: without analytics, or without the visitor's consent to it, nothing happens.
 */
function prowebcare_lead_event() {
	if ( ! prowebcare_feature( 'lead_event' ) ) {
		return;
	}

	wp_print_inline_script_tag(
		'(function(d,w){' .
		'function send(n,p){' .
		'if(typeof w.gtag==="function"){w.gtag("event",n,p);}' .
		'else if(Array.isArray(w.dataLayer)){w.dataLayer.push(Object.assign({event:n},p));}' .
		'if(typeof w.clarity==="function"){w.clarity("event",n);}}' .
		'd.addEventListener("fluentform_submission_success",function(e){' .
		'var c=e.detail&&e.detail.config;send("form_submit_lead",{form_id:c&&c.id?String(c.id):""});});' .
		'd.addEventListener("click",function(e){' .
		'var a=e.target.closest&&e.target.closest("a[href]"),h=a?a.getAttribute("href"):"";' .
		'if(/^tel:/i.test(h)){send("phone_click",{});}' .
		'else if(/^(https?:)?\/\/(wa\.me|api\.whatsapp\.com)\/|^whatsapp:/i.test(h)){send("whatsapp_click",{});}},true);' .
		'})(document,window);'
	);
}
add_action( 'wp_footer', 'prowebcare_lead_event' );
