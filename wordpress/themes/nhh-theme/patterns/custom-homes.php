<?php
/**
 * Title: Custom Homes page
 * Slug: nhh/custom-homes
 * Categories: nhh-pages
 * Description: The Custom Homes service page, with the current site copy.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Build with confidence</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">Custom homes built around your life and property</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">At Next Horizon Homes, we believe building your dream home should feel clear, exciting, and personal. Our team works closely with you to create a home that fits the way you want to live, with thoughtful planning, quality craftsmanship, and a process designed to keep surprises to a minimum.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Whether you already own land, are still searching for the right lot, or are considering replacing an aging home, we help you move forward with practical guidance and local insight from the very beginning.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Led by Matt Phillips</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/?kind=custom-home">View custom homes</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<?php if ( file_exists( get_theme_file_path( 'assets/images/services/custom-homes.webp' ) ) ) : ?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/services/custom-homes.webp' ) ); ?>" alt="Custom lake home on Wateredge Drive in Sherrills Ford, built by Next Horizon Homes" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<?php endif; ?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Our work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Inside our custom homes</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"nhh-interiors","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-interiors" style="margin-top:40px"><!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-kitchen.webp' ) ); ?>" alt="Sage green kitchen with a wood island at Water Edge" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Water Edge · Kitchen</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-kitchen.webp' ) ); ?>" alt="White kitchen with a navy island at Whitewash Trail" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Whitewash Trail · Kitchen</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-lake-room.webp' ) ); ?>" alt="Room with windows on two walls facing the lake at Water Edge" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Water Edge · Lake view</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-fireplace.webp' ) ); ?>" alt="Family room with a navy fireplace wall at Whitewash Trail" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Whitewash Trail · Family room</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"28px"}}}} -->
<p class="is-style-arrow-link"><a href="/projects/?kind=custom-home">See our custom homes</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">What we offer</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Custom home services designed for the way you want to build</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>From evaluating land to building from the ground up, rebuilding in the neighborhood you love, or adding a purpose built structure to your property, Next Horizon Homes offers a range of services to support your vision from start to finish.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">New custom home construction</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Ground-up custom homes designed around your land and the way you live. <a href="/custom-home-plans/">Browse home plans</a> or start from your own.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Land evaluation &amp; site assessment</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We walk your land before anything is drawn up, so you know what it can support from the start. <a href="/custom-homes/build-on-your-lot/">Build on your lot</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Knockdown &amp; rebuilds</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Love your location but need a new home? We help you plan the demolition and build new in the place you already love.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Accessory buildings</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Workshops, toy barns, garages, studios, golf simulator spaces and other buildings. <a href="/accessory-dwelling-units/">See ADUs</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Your 7-step expert guided journey</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Clear guidance and support from your first meeting to our collaborative celebration.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true,"className":"nhh-steps"} -->
<ol class="wp-block-list nhh-steps"><!-- wp:list-item -->
<li><strong>1. Share Your Vision With Us</strong></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>2. Design &amp; Discovery Phase</strong></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>3. Sign Construction Agreement</strong></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>4. We Secure Permits &amp; Approvals</strong></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>5. Build</strong></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>6. Certificate of Occupancy</strong></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>7. Celebrate Beginnings</strong></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="https://nexthorizonhomes.com/wp-content/uploads/2026/05/7-Steps-Next-Horizon-Homes.pdf">Read &amp; print the 7 steps to your successful build</a>: your free guide to a no-surprises construction experience.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"24px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Why build here</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Why build a custom home between Lake Norman and Lake Hickory?</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:paragraph -->
<p>Lake Norman offers a rare mix of peaceful surroundings, open space, and everyday convenience. Whether you are drawn to waterfront views, spacious lots, historic charm, or a quieter pace of life, this area gives homeowners the opportunity to build something more personal.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Next Horizon Homes builds throughout the Lake Norman to Lake Hickory area, including communities like Denver, Maiden, Iron Station, Sherrills Ford, and nearby destinations that offer the lifestyle, land, and flexibility many homeowners are looking for.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Why choose us</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are not just builders. We are locals who understand the land, the codes, and the expectations of homeowners in the Lake Norman to Lake Hickory area. Founder Matt Phillips leads each project with discipline, integrity, and a hands on approach shaped by years of experience and service.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Local know how</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We live and work in the Lake Norman to Lake Hickory area and understand the details that matter when building here.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Veteran led leadership</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every project is guided with accountability, discipline, and a strong commitment to doing things the right way.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">No surprises approach</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We believe in clear expectations, honest communication, and keeping clients informed throughout the process.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Timeless craftsmanship</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our homes are built with care, precision, and lasting quality from the ground up.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Move into your new home in about 8 months</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Where most builders take 10 to 12 months, we move your project from the first consultation to final completion in about 8 months, with clear plans and no surprises along the way.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">01 Consultation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We begin with a conversation about your goals, your property, and what you want your future home to look like. If you already have land or are considering a lot, we can help assess its potential early.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">02 Planning</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>From design direction and budgeting to land evaluation, rebuild planning, and project details, we help organize the big decisions before construction begins.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">03 Build</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Once the plan is in place, our team brings your home to life with trusted craftsmanship, responsive communication, and a process built to keep things moving. Most of our custom homes are completed in about 8 months, compared to the 10-12 months many builders take.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"24px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:heading -->
<h2 class="wp-block-heading">More than a standard custom home</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:paragraph -->
<p>Every property and every homeowner comes with different goals. That is why we help clients think beyond the typical build and explore solutions that make the most of their land, location, and lifestyle.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Build on land you already own</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Evaluate a lot before you commit</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Replace an aging home with a rebuild</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Add a workshop, toy barn, or specialty structure</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Create a property that works better for the way you live</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Custom homes designed for the Lake Norman lifestyle</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Explore a selection of homes and locations that reflect the style, space, and surroundings that make building in Lake Norman so appealing.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Waterfront and lake access homes</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Built for scenic views, outdoor living, and effortless lake access.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">In town and historic area builds</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Homes that blend character, convenience, and the charm of established communities.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Spacious lots and forever homes</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Thoughtfully designed homes built for comfort, flexibility, and long term living.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Featured projects</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Featured custom homes</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/projects/">View all projects</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:nhh/project-grid {"source":"latest","count":3,"columns":3,"type":"custom-home"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Custom home FAQs</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can you build on land I already own?</summary><!-- wp:paragraph -->
<p>Yes. If you already own land, we can help evaluate the site and guide you through the next steps so the design and build process starts on the right foundation.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can you work from plans I already have?</summary><!-- wp:paragraph -->
<p>Yes. If you already have plans or inspiration you love, we can adapt the design to better fit your goals, your property, and your vision.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What if I love my location but need a new home?</summary><!-- wp:paragraph -->
<p>A knockdown and rebuild may be the right solution. We can help you explore the process, including demolition planning, site considerations, and the path to building a new home in the place you already love.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Do you help with more than just the main house?</summary><!-- wp:paragraph -->
<p>Yes. We also build custom accessory structures such as workshops, toy barns, garages, studios, golf simulator spaces, and other buildings that add functionality to your property.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can Next Horizon Homes help with lot selection and home placement?</summary><!-- wp:paragraph -->
<p>Yes. We help homeowners evaluate lot characteristics such as grading, views, sunlight, drainage, and layout opportunities to ensure the home design fits both the property and the client’s lifestyle goals.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
