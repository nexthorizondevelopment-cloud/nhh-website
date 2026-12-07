<?php
/**
 * Title: Contact page
 * Slug: nhh/contact
 * Categories: nhh-pages
 * Description: Contact details (office, phone, hours, email) beside the inquiry form.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Contact us</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">Start a conversation about your home</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">If you’re interested in learning more about our services, fill out the form and leave us a detailed message about your project. Matt will get back to you personally.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"anchor":"inquiry","style":{"spacing":{"margin":{"top":"56px"},"blockGap":{"left":"80px","top":"48px"}}}} -->
<div id="inquiry" class="wp-block-columns" style="margin-top:56px"><!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:heading {"level":3,"className":"is-style-eyebrow","fontSize":"caption","textColor":"muted"} -->
<h3 class="wp-block-heading is-style-eyebrow has-muted-color has-text-color has-caption-font-size">Office</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"8px","bottom":"32px"}}}} -->
<p style="margin-top:8px;margin-bottom:32px">7680 Townsend Dr.<br>Denver, NC 28037</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"is-style-eyebrow","fontSize":"caption","textColor":"muted"} -->
<h3 class="wp-block-heading is-style-eyebrow has-muted-color has-text-color has-caption-font-size">Phone</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"8px","bottom":"32px"}}}} -->
<p style="margin-top:8px;margin-bottom:32px"><a href="tel:+17049660510">(704) 966-0510</a></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"is-style-eyebrow","fontSize":"caption","textColor":"muted"} -->
<h3 class="wp-block-heading is-style-eyebrow has-muted-color has-text-color has-caption-font-size">Email</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"8px","bottom":"32px"}}}} -->
<p style="margin-top:8px;margin-bottom:32px"><a href="mailto:matt@nexthorizonhomes.com">matt@nexthorizonhomes.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"is-style-eyebrow","fontSize":"caption","textColor":"muted"} -->
<h3 class="wp-block-heading is-style-eyebrow has-muted-color has-text-color has-caption-font-size">Office hours</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"8px"}}}} -->
<p style="margin-top:8px">Monday – Friday, 8:00 AM – 6:00 PM<br>Saturday – Sunday, 8:00 AM – 5:00 PM</p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover", "className": "nhh-rounded nhh-contact-truck"} -->
<figure class="wp-block-image size-full nhh-rounded nhh-contact-truck"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/truck/truck-side-trees.webp' ) ); ?>" alt="The Next Horizon Homes truck parked on a tree-lined road in Denver, NC" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%"><!-- wp:nhh/inquiry-form {"formId":1} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->
