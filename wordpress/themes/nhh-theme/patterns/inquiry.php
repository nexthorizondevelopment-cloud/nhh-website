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
<h2 class="wp-block-heading">Tell Us About Your Project</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="has-body-lg-font-size" style="font-weight:300;line-height:1.65">A few details about your land, your home or your plans is all we need to start. Every inquiry is reviewed by our team.</p>
<!-- /wp:paragraph -->

<?php if ( ! empty( $nhh_inquiry_fit ) ) : ?>
<!-- wp:paragraph {"className":"nhh-inquiry-fit"} -->
<p class="nhh-inquiry-fit"><?php echo wp_kses_post( $nhh_inquiry_fit ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">What happens next</p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true,"className":"nhh-next-steps"} -->
<ol class="wp-block-list nhh-next-steps"><!-- wp:list-item -->
<li><strong>A project consultant gets back to you personally</strong> by phone or email.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>A complimentary conversation</strong> about your property, goals, budget and timeline.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>A clear next step</strong>, such as a walk of your lot or your home, so you know what is possible before anything is drawn. Most projects then move into <a href="/preconstruction/">Design &amp; Discovery</a>. Every family we meet for a site visit gets a free copy of our founder’s book, <a href="/about-us/#book"><em>Building Your Next Horizon</em></a>.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"15px"},"elements":{"link":{"color":{"text":"var:preset|color|horizon-blue-700"}}}}} -->
<p class="has-link-color" style="font-size:15px">Or call <a href="tel:+17049660510">(704) 966-0510</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:nhh/inquiry-form {"formId":1} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
