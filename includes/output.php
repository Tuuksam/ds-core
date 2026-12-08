<?php
/**
 * Prints the CSS in <head> in the same order as before: tokens, brand, then the classes LAST.
 * The classes must come after Elementor's base rules and page CSS (a class beats a local style).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ds_core_link( $file ) {
	$ver = DS_CORE_VERSION . '-' . filemtime( DS_CORE_DIR . 'assets/' . $file );
	echo '<link rel="stylesheet" id="ds-' . esc_attr( basename( $file, '.css' ) ) . '-css" href="' . esc_url( DS_CORE_URL . 'assets/' . $file . '?ver=' . $ver ) . '" media="all" />' . "\n";
}

add_action( 'wp_head', function () {
	ds_core_link( 'tokens.css' );
	echo '<style id="ds-brand">' . ds_core_brand_css() . '</style>' . "\n";
}, 6 );

add_action( 'wp_head', function () {
	foreach ( [ 'classes-02.css', 'classes-03.css', 'classes-04.css', 'classes-05.css', 'classes-06.css' ] as $f ) {
		ds_core_link( $f );
	}
}, 9990 );

/** Per-site custom CSS (Settings > Design System). Printed after the classes. */
add_action( 'wp_head', function () {
	$css = ds_core_brand()['custom_css'];
	if ( '' !== trim( $css ) ) {
		echo '<style id="ds-custom">' . $css . "</style>\n";
	}
}, 9995 );

/** Elementor editor only: the editor appends widget base styles (e.g. .elementor .e-button-base) to <head> at runtime,
 *  after our classes, and they win at equal specificity. Move our styles back to the end of <head> there. */
add_action( 'wp_footer', function () {
	if ( ! isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	?>
<script id="ds-editor-order">
(function(){var h=document.head,t,s='link[id^="ds-"],style#ds-brand,style#ds-custom';
function fix(){var l=[].slice.call(h.querySelectorAll(s)),k=h.children,i=k.length-l.length;
for(var j=0;j<l.length;j++){if(k[i+j]!==l[j]){l.forEach(function(n){h.appendChild(n)});return}}}
new MutationObserver(function(){clearTimeout(t);t=setTimeout(fix,80)}).observe(h,{childList:true,subtree:true,characterData:true});fix()})();
</script>
	<?php
}, 100 );

/** class "marquee": repeats the items once or more and lets CSS scroll them endlessly. The editor keeps the plain, editable row. */
add_action( 'wp_footer', function () {
	if ( isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	?>
<script id="ds-marquee">
(function(){if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;
document.querySelectorAll('.marquee').forEach(function(m){var items=[].slice.call(m.children),n=1;if(!items.length)return;
function copy(list){list.forEach(function(el){var c=el.cloneNode(true);c.setAttribute('aria-hidden','true');c.removeAttribute('id');m.appendChild(c)})}
m.classList.add('is-running');
while(m.scrollWidth<window.innerWidth&&n<8){copy(items);n++}
copy([].slice.call(m.children));
m.style.setProperty('--marquee-time',Math.round(m.scrollWidth/2/70)+'s')})})();
</script>
	<?php
}, 100 );
