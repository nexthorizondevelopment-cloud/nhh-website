<?php
/**
 * Title: Home hero
 * Slug: nhh/hero-home
 * Categories: nhh-sections
 * Description: Full-screen drone video (muted, looping) with headline and two buttons. The still frame shows until the video loads, and instead of it for visitors who turn off motion.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-home.mp4' ) ); ?>","backgroundType":"video","dimRatio":100,"customOverlayColor":"#dce7ed","customGradient":"linear-gradient(180deg, rgba(35,31,32,0.45) 0%, rgba(35,31,32,0) 22%, rgba(35,31,32,0.12) 42%, rgba(35,31,32,0.68) 100%)","isUserOverlayColor":true,"minHeight":92,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","className":"nhh-hero-home","style":{"spacing":{"padding":{"bottom":"96px"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-cover alignfull is-dark nhh-hero-home has-custom-content-position is-position-bottom-left" style="padding-bottom:96px;min-height:92vh"><video class="wp-block-cover__video-background intrinsic-ignore" autoplay muted loop playsinline src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-home.mp4' ) ); ?>" data-object-fit="cover"></video><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(180deg, rgba(35,31,32,0.45) 0%, rgba(35,31,32,0) 22%, rgba(35,31,32,0.12) 42%, rgba(35,31,32,0.68) 100%)"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"surface-page"} -->
<p class="is-style-eyebrow has-surface-page-color has-text-color">Custom homes &amp; renovations · Lake Norman to Lake Hickory, NC</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide","textColor":"surface-page","style":{"typography":{"fontSize":"var:preset|font-size|display-xl","lineHeight":"1.05","letterSpacing":"-0.02em"}}} -->
<h1 class="wp-block-heading nhh-measure-wide has-surface-page-color has-text-color" style="font-size:var(--wp--preset--font-size--display-xl);letter-spacing:-0.02em;line-height:1.05">Custom lake homes and major renovations, planned before we build.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","textColor":"surface-page","fontSize":"body-lg","style":{"spacing":{"margin":{"top":"24px"}},"typography":{"fontWeight":"300","lineHeight":"1.6"}}} -->
<p class="nhh-measure has-surface-page-color has-text-color has-body-lg-font-size" style="margin-top:24px;font-weight:300;line-height:1.6">One team from the first walk of your lot or house to move-in. Matt Phillips, building here since 2003, is involved in every project.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"40px"},"blockGap":"16px"}}} -->
<div class="wp-block-buttons" style="margin-top:40px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/custom-homes/">Plan a custom home</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-light"} -->
<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button" href="/renovations/">Plan a major renovation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
