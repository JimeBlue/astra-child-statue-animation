<?php
/**
 * Hero statue animation.
 *
 * Usage in Elementor: add a Shortcode widget with [hero_statue].
 * Recreated from the Claude Design artboard "Statue animation" (640 × 640).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the assets; they are only loaded where the shortcode is used.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_register_style(
		'cintia-luckiest-guy',
		'https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap',
		array(),
		null
	);
	wp_register_style(
		'cintia-hero-statue',
		get_stylesheet_directory_uri() . '/assets/css/hero-statue.css',
		array( 'cintia-luckiest-guy' ),
		CINTIA_CHILD_VERSION
	);

	// Load early on the homepage so the scene never flashes unstyled.
	if ( is_front_page() ) {
		wp_enqueue_style( 'cintia-hero-statue' );
	}
}, 20 );

/**
 * [hero_statue] shortcode.
 */
add_shortcode( 'hero_statue', function () {
	// Fallback for other pages and the Elementor editor.
	wp_enqueue_style( 'cintia-hero-statue' );

	$img = esc_url( get_stylesheet_directory_uri() . '/assets/img/statue.webp' );

	// Eight rays above the glass, alternating colours and two start times.
	$colors = array( '#1F1E1C', '#F5C330', '#1F1E1C', '#E2483D' );
	$rays   = '';
	for ( $i = 0; $i < 8; $i++ ) {
		$angle = $i * 45 - 90;
		$delay = 1.1 + ( $i % 2 ) * 0.06;
		$rays .= sprintf(
			'<span class="sa-ray-arm" style="transform:rotate(%ddeg)"><span class="sa-ray" style="background:%s;animation-delay:%ss"></span></span>',
			$angle,
			$colors[ $i % 4 ],
			$delay
		);
	}

	$bubble_path = 'M 48 26 C 90 0, 196 -2, 236 30 C 266 56, 262 130, 226 154 C 192 178, 110 180, 72 162 C 60 158, 50 152, 42 146 L 2 166 L 26 124 C 10 96, 16 48, 48 26 Z';

	// .sa-art and .sa-panel only show on tablet and mobile (blue band + white panel).
	$html  = '<div class="sa-art"><div class="sa-panel">';
	$html .= '<div class="sa-stage" role="img" aria-label="Pop-art Statue of Liberty in sunglasses raising a glass, with a speech bubble saying &quot;You can do it!&quot;">';
	$html .= '<div class="sa-scene" aria-hidden="true">';

	// Yellow disc.
	$html .= '<div class="sa-disc-pos"><div class="sa-pop sa-fill"><div class="sa-breathe sa-disc"></div></div></div>';

	// Red square.
	$html .= '<div class="sa-square-pos"><div class="sa-tri sa-fill"><div class="sa-float sa-square-wrap"><div class="sa-square"></div></div></div></div>';

	// Dots.
	$html .= '<div class="sa-dot sa-dot-1"></div><div class="sa-dot sa-dot-2"></div><div class="sa-dot sa-dot-3"></div>';

	// Statue with sunglasses glints and rays.
	$html .= '<div class="sa-rise sa-figure-pos"><div class="sa-bob sa-figure">';
	$html .= '<img src="' . $img . '" alt="" width="861" height="1101" decoding="async">';
	$html .= '<div class="sa-lens sa-lens-left"><div class="sa-glint"></div></div>';
	$html .= '<div class="sa-lens sa-lens-right"><div class="sa-glint"></div></div>';
	$html .= '<div class="sa-rays">' . $rays . '</div>';
	$html .= '</div></div>';

	// Speech bubble.
	$html .= '<div class="sa-bubble-pos"><div class="sa-bubble sa-fill"><div class="sa-wobble sa-fill">';
	$html .= '<svg class="sa-bubble-svg" viewBox="-12 -12 290 210" focusable="false"><defs>';
	$html .= '<pattern id="sa-halftone" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(30)"><circle cx="4.5" cy="4.5" r="1.8" fill="#FFFFFF" fill-opacity=".45"></circle></pattern>';
	$html .= '<clipPath id="sa-clip"><path d="' . $bubble_path . '"></path></clipPath></defs>';
	$html .= '<path d="' . $bubble_path . '" fill="#FFFFFF" stroke="#FFFFFF" stroke-width="20" stroke-linejoin="round"></path>';
	$html .= '<path transform="translate(7 8)" d="' . $bubble_path . '" fill="#1F1E1C" stroke="#1F1E1C" stroke-width="5" stroke-linejoin="round"></path>';
	$html .= '<path d="' . $bubble_path . '" fill="#F5C330"></path>';
	$html .= '<g clip-path="url(#sa-clip)"><circle cx="70" cy="40" r="120" fill="url(#sa-halftone)"></circle></g>';
	$html .= '<path d="' . $bubble_path . '" fill="none" stroke="#1F1E1C" stroke-width="5.5" stroke-linejoin="round"></path>';
	$html .= '<path d="M 60 40 C 78 28, 100 22, 122 20" fill="none" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round"></path>';
	$html .= '</svg>';
	$html .= '<div class="sa-bubble-text">';
	$html .= '<div class="sa-line-1"><span class="sa-word" style="animation-delay:1.4s">YOU</span> <span class="sa-word" style="animation-delay:1.52s">CAN</span></div>';
	$html .= '<div class="sa-line-2"><span class="sa-word" style="animation-delay:1.66s">DO</span> <span class="sa-word" style="animation-delay:1.8s">IT!</span></div>';
	$html .= '</div>';
	$html .= '</div></div></div>';

	// Flick lines next to the bubble.
	$html .= '<div class="sa-flick-pos"><div class="sa-dot sa-fill" style="animation-delay:1.95s"><div class="sa-flick">';
	$html .= '<span class="sa-flick-1"></span><span class="sa-flick-2"></span><span class="sa-flick-3"></span>';
	$html .= '</div></div></div>';

	$html .= '</div></div>';
	$html .= '</div></div>';

	return $html;
} );
