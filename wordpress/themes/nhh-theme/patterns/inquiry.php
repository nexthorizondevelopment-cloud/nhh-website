<?php
/**
 * Title: Inquiry form section
 * Slug: nhh/inquiry
 * Categories: nhh-sections
 * Description: Heading and the inquiry form on warm gray.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"anchor":"inquiry","align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div id="inquiry" class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( is_singular( array( 'property', 'adu-pages', 'nhh_project' ) ) ? __( 'Start a conversation about a home like this', 'nhh-theme' ) : __( 'Start a conversation about your project', 'nhh-theme' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="has-body-lg-font-size" style="font-weight:300;line-height:1.65">Tell us a little about your plans. Matt will get back to you personally.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"15px"},"elements":{"link":{"color":{"text":"var:preset|color|horizon-blue-700"}}}}} -->
<p class="has-link-color" style="font-size:15px">Or call <a href="tel:+17049660510">(704) 966-0510</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:nhh/inquiry-form {"formId":1} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
