<?php
/**
 * Title: Home hero
 * Slug: nhh/hero-home
 * Categories: nhh-sections
 * Description: Full-screen photo with headline and two buttons. Choose a sharp photo at least 2880 px wide.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/home/hero.webp' ) ); ?>","alt":"White farmhouse with a long front porch on a wide lawn, renovated by Next Horizon Homes","dimRatio":100,"customOverlayColor":"#dce7ed","customGradient":"linear-gradient(180deg, rgba(35,31,32,0.45) 0%, rgba(35,31,32,0) 22%, rgba(35,31,32,0.12) 42%, rgba(35,31,32,0.68) 100%)","isUserOverlayColor":true,"minHeight":92,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","className":"nhh-hero-home","style":{"spacing":{"padding":{"bottom":"96px"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-cover alignfull is-dark nhh-hero-home has-custom-content-position is-position-bottom-left" style="padding-bottom:96px;min-height:92vh"><img class="wp-block-cover__image-background" alt="White farmhouse with a long front porch on a wide lawn, renovated by Next Horizon Homes" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home/hero.webp' ) ); ?>" data-object-fit="cover" fetchpriority="high"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(180deg, rgba(35,31,32,0.45) 0%, rgba(35,31,32,0) 22%, rgba(35,31,32,0.12) 42%, rgba(35,31,32,0.68) 100%)"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"surface-page"} -->
<p class="is-style-eyebrow has-surface-page-color has-text-color">Custom homes &amp; renovations · Lake Norman, NC</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide","textColor":"surface-page","style":{"typography":{"fontSize":"var:preset|font-size|display-xl","lineHeight":"1.05","letterSpacing":"-0.02em"}}} -->
<h1 class="wp-block-heading nhh-measure-wide has-surface-page-color has-text-color" style="font-size:var(--wp--preset--font-size--display-xl);letter-spacing:-0.02em;line-height:1.05">Build the home you want. Renovate the one you have.</h1>
<!-- /wp:heading -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"40px"},"blockGap":"16px"}}} -->
<div class="wp-block-buttons" style="margin-top:40px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/projects/">View our homes</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-light"} -->
<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Start a conversation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
