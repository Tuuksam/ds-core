<?php
/**
 * Style tab (Settings > Design System > Style): the whole look of the site in a few clicks.
 * One choice per control (buttons, spacing, width, text, shadows, motion), a live preview, one-click look presets.
 * Choices become token overrides (printed with the brand tokens) and a few rules (printed after the classes).
 * The first option of every control is the system default and prints nothing.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Every token whose name matches $re, multiplied by $k: calc( default * k ). */
function ds_core_scale_tokens( $re, $k ) {
	$out = [];
	foreach ( ds_core_token_defaults() as $name => $value ) {
		if ( preg_match( $re, $name ) ) {
			$out[ $name ] = 'calc(' . $value . ' * ' . $k . ')';
		}
	}
	return $out;
}

/**
 * All controls. group => [ label, items => [ key => [ label, hint, options => [ value => [ l label, t tokens, r rules ] ] ] ] ].
 * The first option of each item is the default (prints nothing).
 */
function ds_core_style_defs() {
	$btn   = '.elementor .btn:not(.elementor-widget-button), .elementor .btn.elementor-widget-button .elementor-button';
	$btnx  = '.elementor .btn:not(.btn-ghost):not(.elementor-widget-button), .elementor .btn:not(.btn-ghost).elementor-widget-button .elementor-button';
	$btnh  = '.elementor .btn:not(.elementor-widget-button):hover, .elementor .btn.elementor-widget-button .elementor-button:hover';
	$head  = '.elementor .heading, .elementor .heading .elementor-heading-title';
	$scale = function ( $re, array $steps ) {
		$o = [];
		foreach ( $steps as $value => $row ) {
			$o[ $value ] = [ 'l' => $row[0], 't' => null === $row[1] ? [] : ds_core_scale_tokens( $re, $row[1] ) ];
		}
		return $o;
	};
	return [
		'buttons' => [ 'label' => 'Buttons', 'items' => [
			'btn_shape'  => [ 'label' => 'Shape', 'hint' => 'Corners of every button.', 'options' => [
				'pill'    => [ 'l' => 'Pill' ],
				'rounded' => [ 'l' => 'Rounded', 'r' => "$btn { --btn-radius: var(--radius-s); }" ],
				'square'  => [ 'l' => 'Square', 'r' => "$btn { --btn-radius: 0; }" ],
			] ],
			'btn_weight' => [ 'label' => 'Text weight', 'hint' => 'How heavy the button text is.', 'options' => [
				'medium'   => [ 'l' => 'Medium' ],
				'semibold' => [ 'l' => 'Semibold', 'r' => "$btn { font-weight: 600; }" ],
				'bold'     => [ 'l' => 'Bold', 'r' => "$btn { font-weight: 700; }" ],
			] ],
			'btn_size'   => [ 'label' => 'Padding', 'hint' => 'Space inside the button. Text size stays (btn-s, btn-l ... still work).', 'options' => [
				'normal'  => [ 'l' => 'Normal' ],
				'compact' => [ 'l' => 'Compact', 'r' => "$btn { padding-block: .6em; } $btnx { padding-inline: 1.3em; }" ],
				'roomy'   => [ 'l' => 'Roomy', 'r' => "$btn { padding-block: 1em; } $btnx { padding-inline: 2.4em; }" ],
			] ],
			'btn_case'   => [ 'label' => 'Letters', 'hint' => 'Normal or ALL CAPS with spacing.', 'options' => [
				'normal' => [ 'l' => 'Normal' ],
				'upper'  => [ 'l' => 'Uppercase', 'r' => "$btn { text-transform: uppercase; letter-spacing: .06em; }" ],
			] ],
			'btn_hover'  => [ 'label' => 'Hover', 'hint' => 'What a button does under the mouse (color change always stays).', 'options' => [
				'color' => [ 'l' => 'Color only' ],
				'lift'  => [ 'l' => 'Lift', 'r' => "$btnh { transform: translateY(-3px); box-shadow: var(--shadow-m); }" ],
				'grow'  => [ 'l' => 'Grow', 'r' => "$btnh { transform: scale(1.05); }" ],
			] ],
		] ],
		'layout'  => [ 'label' => 'Layout & spacing', 'items' => [
			'sec_space' => [ 'label' => 'Section spacing', 'hint' => 'Vertical space of every page section.', 'options' => $scale( '/^--section-/', [ 'normal' => [ 'Normal', null ], 'compact' => [ 'Compact', .65 ], 'airy' => [ 'Airy', 1.35 ], 'extra' => [ 'Extra airy', 1.7 ] ] ) ],
			'gap'       => [ 'label' => 'Gaps', 'hint' => 'Space between neighbours in grids and rows.', 'options' => $scale( '/^--gap-/', [ 'normal' => [ 'Normal', null ], 'tight' => [ 'Tight', .75 ], 'loose' => [ 'Loose', 1.3 ] ] ) ],
			'card_pad'  => [ 'label' => 'Box padding', 'hint' => 'Space inside cards and boxes.', 'options' => $scale( '/^--space-/', [ 'normal' => [ 'Normal', null ], 'compact' => [ 'Compact', .75 ], 'roomy' => [ 'Roomy', 1.3 ] ] ) ],
			'width'     => [ 'label' => 'Content width', 'hint' => 'Maximum width of the page content.', 'options' => $scale( '/^--w-(narrow|normal|wide)$/', [ 'normal' => [ 'Normal', null ], 'narrow' => [ 'Narrow', .85 ], 'wide' => [ 'Wide', 1.12 ] ] ) ],
			'gutter'    => [ 'label' => 'Side margin', 'hint' => 'Distance of the content to the screen edge.', 'options' => [
				'normal' => [ 'l' => 'Normal' ],
				'small'  => [ 'l' => 'Small', 't' => [ '--gutter-base' => 'calc(clamp(1rem, -0.1429rem + 5.7143vw, 5rem) * .6)' ] ],
				'big'    => [ 'l' => 'Big', 't' => [ '--gutter-base' => 'calc(clamp(1rem, -0.1429rem + 5.7143vw, 5rem) * 1.5)' ] ],
			] ],
		] ],
		'text'    => [ 'label' => 'Text', 'items' => [
			'h_size'   => [ 'label' => 'Heading size', 'hint' => 'Big headings (3xl - 5xl). Small text stays.', 'options' => $scale( '/^--fs-(3xl|4xl|5xl)$/', [ 'normal' => [ 'Normal', null ], 'calm' => [ 'Calm', .85 ], 'bold' => [ 'Bold', 1.2 ], 'huge' => [ 'Huge', 1.4 ] ] ) ],
			'h_weight' => [ 'label' => 'Heading weight', 'hint' => 'For text with the heading class.', 'options' => [
				'default'  => [ 'l' => 'As built' ],
				'semibold' => [ 'l' => 'Semibold', 'r' => "$head { font-weight: 600; }" ],
				'bold'     => [ 'l' => 'Bold', 'r' => "$head { font-weight: 700; }" ],
				'black'    => [ 'l' => 'Black', 'r' => "$head { font-weight: 800; }" ],
			] ],
			'h_track'  => [ 'label' => 'Heading letters', 'hint' => 'Space between letters of headings.', 'options' => [
				'normal' => [ 'l' => 'Normal' ],
				'tight'  => [ 'l' => 'Tight', 'r' => "$head { letter-spacing: -.04em; }" ],
				'open'   => [ 'l' => 'Open', 'r' => "$head { letter-spacing: 0; }" ],
			] ],
			'h_lh'     => [ 'label' => 'Heading line height', 'hint' => 'How close the lines of a heading sit.', 'options' => [
				'normal' => [ 'l' => 'Normal' ],
				'tight'  => [ 'l' => 'Tight', 't' => [ '--lh-tight' => '1.05' ] ],
				'loose'  => [ 'l' => 'Loose', 't' => [ '--lh-tight' => '1.3' ] ],
			] ],
			'b_size'   => [ 'label' => 'Body text size', 'hint' => 'Small and medium text sizes (xxs - xxl).', 'options' => $scale( '/^--fs-(xxs|xs|s|m|l|xl|xxl)$/', [ 'normal' => [ 'Normal', null ], 'small' => [ 'Small', .93 ], 'large' => [ 'Large', 1.1 ] ] ) ],
			'b_lh'     => [ 'label' => 'Body line height', 'hint' => 'Space between lines of normal text.', 'options' => [
				'normal' => [ 'l' => 'Normal' ],
				'snug'   => [ 'l' => 'Snug', 't' => [ '--lh-normal' => '1.45' ] ],
				'loose'  => [ 'l' => 'Loose', 't' => [ '--lh-normal' => '1.8' ] ],
			] ],
		] ],
		'feel'    => [ 'label' => 'Depth & motion', 'items' => [
			'shadow' => [ 'label' => 'Shadows', 'hint' => 'Cards, hover effects, lifted buttons.', 'options' => [
				'default' => [ 'l' => 'Default' ],
				'none'    => [ 'l' => 'None', 't' => [ '--shadow-s' => 'none', '--shadow-m' => 'none', '--shadow-l' => 'none', '--shadow-hover' => 'none' ] ],
				'strong'  => [ 'l' => 'Strong', 't' => [
					'--shadow-s'     => '0 2px 4px rgb(0 0 0 / .1), 0 4px 10px rgb(0 0 0 / .08)',
					'--shadow-m'     => '0 8px 20px rgb(0 0 0 / .14)',
					'--shadow-l'     => '0 20px 44px rgb(0 0 0 / .2)',
					'--shadow-hover' => '0 24px 52px rgb(0 0 0 / .26)',
				] ],
			] ],
			'motion' => [ 'label' => 'Animation speed', 'hint' => 'Duration of hover and fade effects.', 'options' => [
				'normal' => [ 'l' => 'Normal' ],
				'off'    => [ 'l' => 'Off', 't' => [ '--dur' => '0s' ] ],
				'fast'   => [ 'l' => 'Fast', 't' => [ '--dur' => '.15s' ] ],
				'slow'   => [ 'l' => 'Slow', 't' => [ '--dur' => '.5s' ] ],
			] ],
		] ],
	];
}

/** Presets: a whole look in one click. Missing keys = default. */
function ds_core_style_presets() {
	return [
		'clean'     => [ 'label' => 'Clean (defaults)', 'set' => [] ],
		'bold'      => [ 'label' => 'Bold', 'set' => [ 'btn_weight' => 'bold', 'btn_size' => 'roomy', 'btn_case' => 'upper', 'btn_hover' => 'lift', 'sec_space' => 'airy', 'h_size' => 'bold', 'h_weight' => 'black', 'h_track' => 'tight', 'h_lh' => 'tight' ] ],
		'soft'      => [ 'label' => 'Soft & airy', 'set' => [ 'btn_size' => 'roomy', 'btn_hover' => 'lift', 'sec_space' => 'extra', 'gap' => 'loose', 'card_pad' => 'roomy', 'b_lh' => 'loose', 'motion' => 'slow' ] ],
		'editorial' => [ 'label' => 'Editorial', 'set' => [ 'btn_shape' => 'square', 'btn_weight' => 'semibold', 'btn_case' => 'upper', 'sec_space' => 'airy', 'width' => 'wide', 'h_weight' => 'semibold', 'h_track' => 'tight', 'shadow' => 'none' ] ],
		'compact'   => [ 'label' => 'Compact', 'set' => [ 'btn_size' => 'compact', 'sec_space' => 'compact', 'gap' => 'tight', 'card_pad' => 'compact', 'b_size' => 'small', 'b_lh' => 'snug', 'h_size' => 'calm' ] ],
	];
}

function ds_core_style_choices() {
	$saved = (array) get_option( 'ds_core_style', [] );
	$out   = [];
	foreach ( ds_core_style_defs() as $group ) {
		foreach ( $group['items'] as $key => $item ) {
			$val         = $saved[ $key ] ?? '';
			$out[ $key ] = isset( $item['options'][ $val ] ) ? $val : (string) array_key_first( $item['options'] );
		}
	}
	return $out;
}

/** Token lines for the :root block (printed before the advanced token overrides, which still win). */
function ds_core_style_tokens() {
	$css = '';
	foreach ( ds_core_style_defs() as $group ) {
		foreach ( $group['items'] as $key => $item ) {
			$choice = ds_core_style_choices()[ $key ];
			foreach ( $item['options'][ $choice ]['t'] ?? [] as $name => $value ) {
				$css .= '  ' . $name . ': ' . $value . ";\n";
			}
		}
	}
	return $css;
}

/** Rules for the chosen options (printed after the classes). */
function ds_core_style_rules() {
	$css     = '';
	$choices = ds_core_style_choices();
	foreach ( ds_core_style_defs() as $group ) {
		foreach ( $group['items'] as $key => $item ) {
			$css .= $item['options'][ $choices[ $key ] ]['r'] ?? '';
			$css .= isset( $item['options'][ $choices[ $key ] ]['r'] ) ? "\n" : '';
		}
	}
	return $css;
}

function ds_core_sanitize_style( $in ) {
	$out = [];
	foreach ( ds_core_style_defs() as $group ) {
		foreach ( $group['items'] as $key => $item ) {
			$val         = (string) ( ( (array) $in )[ $key ] ?? '' );
			$out[ $key ] = isset( $item['options'][ $val ] ) ? $val : (string) array_key_first( $item['options'] );
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return $out;
}

add_action( 'admin_init', function () {
	register_setting( 'ds_core_style', 'ds_core_style', [ 'sanitize_callback' => 'ds_core_sanitize_style' ] );
} );

/** Front end: the rules, after the classes and before the custom CSS. */
add_action( 'wp_head', function () {
	$css = trim( ds_core_style_rules() );
	if ( '' !== $css ) {
		echo '<style id="ds-style">' . $css . "</style>\n"; // built from fixed strings, never from user input
	}
}, 9992 );

/** The HTML of the live preview (an iframe so the admin styles never mix with the site styles). */
function ds_core_style_preview_html() {
	$read = function ( $f ) {
		return (string) file_get_contents( DS_CORE_DIR . 'assets/' . $f );
	};
	$css  = ds_core_fonts_css() . $read( 'tokens.css' ) . "\n:root{\n" . '  --brand-primary: ' . ds_core_brand()['primary'] . ";\n}\n" . str_replace( ds_core_style_tokens(), '', ds_core_brand_css() ) . $read( 'classes-04.css' ) . $read( 'classes-05.css' );
	$css .= 'body{margin:0;background:var(--bg);color:var(--fg);font-family:system-ui,-apple-system,"Segoe UI",sans-serif;font-size:var(--fs-m);line-height:var(--lh-normal)}h1,h2{font-weight:700;margin:0}p{margin:0}.pv-sec{background:var(--surface);padding:var(--section-s) var(--gutter-s)}.pv-in{max-width:var(--w-normal);margin-inline:auto}.pv-row{display:flex;flex-wrap:wrap;gap:var(--micro-s);margin-top:var(--space-xs)}.pv-cards{display:grid;grid-template-columns:1fr 1fr;gap:var(--gap-s);margin-top:var(--space-m)}.pv-card{background:var(--bg);border-radius:var(--radius-card);padding:var(--space-s);box-shadow:var(--shadow-m);font-size:var(--fs-s)}.pv-card b{display:block;font-size:var(--fs-l);margin-bottom:.25em}.pv-bar{background:var(--color-primary-dark-1);color:#fff;padding:var(--micro-xs) var(--gutter-s);font-size:var(--fs-xs)}';
	$html = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>' . $css . '</style><style id="live"></style></head><body class="elementor">'
		. '<div class="pv-bar">Preview: page edge, section, text, buttons, cards</div>'
		. '<div class="pv-sec"><div class="pv-in">'
		. '<h1 class="heading" style="font-size:var(--fs-4xl)">A headline that sets the tone</h1>'
		. '<p style="margin-top:.6em;max-width:var(--w-text)">Body text with the line height and size of the page. A second line follows so you can see how the lines sit together.</p>'
		. '<div class="pv-row"><a class="btn">Primary</a><a class="btn btn-outline">Outline</a><a class="btn btn-secondary">Accent</a><a class="btn btn-ghost">Ghost link</a></div>'
		. '<div class="pv-cards"><div class="pv-card"><b>Card one</b>Padding, corners and shadow.</div><div class="pv-card"><b>Card two</b>Gap between the cards.</div></div>'
		. '</div></div></body></html>';
	return $html;
}

function ds_core_tab_style() {
	$defs    = ds_core_style_defs();
	$choices = ds_core_style_choices();
	$presets = ds_core_style_presets();
	// per option: the css it adds, so the preview can rebuild the result without a round trip
	$data = [];
	foreach ( $defs as $group ) {
		foreach ( $group['items'] as $key => $item ) {
			foreach ( $item['options'] as $val => $o ) {
				$t = '';
				foreach ( $o['t'] ?? [] as $n => $v ) {
					$t .= $n . ':' . $v . ';';
				}
				$data[ $key ][ $val ] = [ 't' => $t, 'r' => $o['r'] ?? '' ];
			}
		}
	}
	$preset_data = [];
	foreach ( $presets as $id => $p ) {
		$preset_data[ $id ] = $p['set'];
	}
	?>
	<style>
		.ds-style{display:grid;grid-template-columns:minmax(0,1fr) minmax(320px,560px);gap:32px;align-items:start;margin-top:16px}
		@media (max-width:1100px){.ds-style{grid-template-columns:1fr}}
		.ds-style h2{margin:28px 0 8px;font-size:15px}
		.ds-style h2:first-of-type{margin-top:0}
		.ds-row{display:grid;grid-template-columns:170px 1fr;gap:4px 16px;padding:10px 0;border-bottom:1px solid #e3e3e6}
		.ds-row strong{padding-top:6px}
		.ds-row .description{grid-column:2;margin:0}
		.ds-pill{display:inline-block;margin:0 6px 6px 0;padding:6px 14px;border:1px solid #c3c4c7;border-radius:999px;background:#fff;cursor:pointer;line-height:1.3}
		.ds-pill input{position:absolute;opacity:0;pointer-events:none}
		.ds-pill:hover{border-color:#2271b1}
		.ds-pill:has(input:checked){background:#2271b1;border-color:#2271b1;color:#fff}
		.ds-pill:has(input:focus-visible){outline:2px solid #2271b1;outline-offset:2px}
		.ds-presets{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 8px}
		.ds-side{position:sticky;top:48px}
		.ds-side iframe{width:100%;height:560px;border:1px solid #c3c4c7;border-radius:8px;background:#fff}
	</style>
	<p>Pick a look with one click, or tune single things below. The preview on the right updates at once; nothing changes on the site until you press <em>Save</em>. The first choice of each row is the default.</p>
	<form method="post" action="options.php" id="ds-style-form">
		<?php settings_fields( 'ds_core_style' ); ?>
		<div class="ds-style">
			<div>
				<h2>Looks <span class="description" style="font-weight:400">(sets several rows at once, you can still adjust after)</span></h2>
				<div class="ds-presets">
					<?php foreach ( $presets as $id => $p ) : ?>
						<button type="button" class="button" data-preset="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $p['label'] ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $defs as $group ) : ?>
					<h2><?php echo esc_html( $group['label'] ); ?></h2>
					<?php foreach ( $group['items'] as $key => $item ) : ?>
						<div class="ds-row">
							<strong><?php echo esc_html( $item['label'] ); ?></strong>
							<div>
								<?php foreach ( $item['options'] as $val => $o ) : ?>
									<label class="ds-pill"><input type="radio" name="ds_core_style[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>"<?php checked( $choices[ $key ], $val ); ?> /><?php echo esc_html( $o['l'] ); ?></label>
								<?php endforeach; ?>
							</div>
							<p class="description"><?php echo esc_html( $item['hint'] ); ?></p>
						</div>
					<?php endforeach; ?>
				<?php endforeach; ?>
				<?php submit_button( 'Save style' ); ?>
				<p class="description">Corners of images and cards, colors and fonts are on the <a href="<?php echo esc_url( admin_url( 'options-general.php?page=ds-core&tab=brand' ) ); ?>">Brand</a> tab. Any single value can still be overridden on <em>Advanced tokens</em>.</p>
			</div>
			<div class="ds-side">
				<h2>Live preview</h2>
				<iframe id="ds-preview" title="Preview" srcdoc="<?php echo esc_attr( ds_core_style_preview_html() ); ?>"></iframe>
			</div>
		</div>
	</form>
	<script>
	(function () {
		var DATA = <?php echo wp_json_encode( $data ); ?>, PRESETS = <?php echo wp_json_encode( $preset_data ); ?>;
		var form = document.getElementById('ds-style-form'), frame = document.getElementById('ds-preview');
		function value(key) {
			var el = form.querySelector('input[name="ds_core_style[' + key + ']"]:checked');
			return el ? el.value : null;
		}
		function update() {
			var doc = frame.contentDocument, live = doc && doc.getElementById('live');
			if (!live) { return; }
			var t = '', r = '';
			Object.keys(DATA).forEach(function (key) {
				var o = DATA[key][value(key)];
				if (o) { t += o.t; r += o.r + '\n'; }
			});
			live.textContent = ':root{' + t + '}' + r;
		}
		frame.addEventListener('load', update);
		form.addEventListener('change', update);
		document.querySelectorAll('[data-preset]').forEach(function (b) {
			b.addEventListener('click', function () {
				var set = PRESETS[b.getAttribute('data-preset')] || {};
				Object.keys(DATA).forEach(function (key) {
					var wanted = set[key] || Object.keys(DATA[key])[0];
					var el = form.querySelector('input[name="ds_core_style[' + key + ']"][value="' + wanted + '"]');
					if (el) { el.checked = true; }
				});
				update();
			});
		});
	})();
	</script>
	<?php
}
