<?php
/**
 * Title: Renovations page
 * Slug: nhh/renovations
 * Categories: nhh-pages
 * Description: The Renovation and Remodeling service page, with the current site copy.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Reimagine your home</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">Transform the home you already love</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">At Next Horizon Homes, we help Lake Norman homeowners reimagine their spaces with expert precision and local insight. From improving flow and functionality to adding square footage and updating outdated finishes, our renovation work is designed to make your home feel better suited to the way you live today.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Whether you are enhancing one room or making larger changes throughout the house, our team guides you through the process with clear communication, thoughtful planning, and craftsmanship built to last.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/?kind=renovation">View renovations</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<?php if ( file_exists( get_theme_file_path( 'assets/images/services/renovations.webp' ) ) ) : ?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/services/renovations.webp' ) ); ?>" alt="Two-story great room with arched windows after an interior renovation in Mooresville" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<?php endif; ?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Our work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Inside our renovations</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"nhh-interiors","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-interiors" style="margin-top:40px"><!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-open-kitchen.webp' ) ); ?>" alt="Open kitchen and living area with a skylight at Waterford" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Kitchen and living</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-range.webp' ) ); ?>" alt="Range wall with a brass-trimmed hood at Waterford" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Range wall</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-powder.webp' ) ); ?>" alt="Powder room with botanical wallpaper at Waterford" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Powder room</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-shower.webp' ) ); ?>" alt="Walk-in shower with a patterned tile wall at Waterford" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Shower</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"28px"}}}} -->
<p class="is-style-arrow-link"><a href="/projects/?kind=renovation">See our renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">What we offer</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Renovation services designed around your home and lifestyle</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>From full home remodeling to kitchens, bathrooms, and additions, Next Horizon Homes offers renovation services that help homeowners create spaces that feel more functional, more beautiful, and more personal.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Full home remodeling</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Update your entire home for better flow, modern living, and a more cohesive feel. We help homeowners bring new life to older spaces while preserving the character that makes them feel like home.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Kitchen renovation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>From gourmet layouts to family friendly spaces, we create kitchens that combine style, function, and craftsmanship. Our team helps transform everyday kitchens into inspired spaces built to last.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Bathroom remodeling</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Create a bathroom that feels peaceful, practical, and beautifully designed. Whether you want a spa-like retreat or a smart update, we design custom bathroom spaces that balance beauty, comfort, and function.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Additions</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Expand your living space with an addition that feels like a natural extension of your home. From primary suites and in-law suites to sunrooms, expanded living areas, and second-story or third-floor additions, we help create space that improves everyday life and long term value.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Why choose Next Horizon Homes</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Local expertise. Clear communication. Lasting craftsmanship.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Next Horizon Homes delivers expert remodeling with precision, integrity, and local insight. Homeowners across the Lake Norman to Lake Hickory area trust our team to transform their spaces with quality work, thoughtful design, and a process that stays clear from the first conversation through the final walkthrough.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Local expertise</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Backed by 22+ years in business, we proudly serve homeowners across Denver, Sherrills Ford, Iron Station, and nearby Lake Norman and Lake Hickory communities with renovation experience shaped by the region we know best.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Design build guidance</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>From layout ideas to finishes and functionality, our in-house designer and architect help guide your project with design insight and practical planning from the beginning.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Clear communication</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We believe a better experience starts with realistic expectations, a clear schedule, and regular updates throughout the renovation process.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Craftsmanship that lasts</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our team focuses on every detail to deliver spaces that feel polished, functional, and built for the way you live.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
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

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">How we work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">A guided renovation process from start to finish</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our renovation process is built to make creating or customizing your ideal home feel efficient, rewarding, and clear. From your first consultation through construction completion, we are with you every step of the way.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">01 Consultation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We start by learning about your goals, your space, and what you want to change. During your free consultation, we discuss your vision and provide initial pricing guidance.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">02 Design and planning</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Next comes design, discovery, and planning. We refine the layout, determine feasibility, find smart ways to maximize your budget, and prepare the details needed for permits and approvals.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">03 Build and completion</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Once everything is in place, construction begins. We manage the work with regular updates, quality checks, final inspections, and a focus on delivering a finished space that feels ready to enjoy from day one.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Featured renovations</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Explore the spaces we help transform</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Take a closer look at the types of projects we complete for homeowners across the Lake Norman to Lake Hickory area, from full home updates to kitchens, bathrooms, and additions designed for the way people live now.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/projects/">View all projects</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:nhh/project-grid {"source":"latest","count":3,"columns":3,"type":"renovation"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Renovation FAQs</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Do you remodel older homes?</summary><!-- wp:paragraph -->
<p>Yes. We specialize in remodeling older homes from Lake Norman to Lake Hickory, helping homeowners preserve character while upgrading for today’s lifestyle.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can you help me design the space too?</summary><!-- wp:paragraph -->
<p>Yes. Backed by 22+ years in business, our in-house designer and architect provide guidance throughout the renovation process, from layout ideas to cabinetry, finishes, fixtures, and overall function. We can also help design and plan second-story and third-floor additions.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How long does a kitchen renovation take?</summary><!-- wp:paragraph -->
<p>Most kitchen renovations in the Lake Norman to Lake Hickory area take about 6 to 10 weeks, depending on the scope, materials, and layout.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can I stay in my house during the remodel?</summary><!-- wp:paragraph -->
<p>In many cases, yes. Our team works in planned phases to reduce disruption and make the process more manageable while work is underway.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What types of additions add the most value?</summary><!-- wp:paragraph -->
<p>Primary suites, in-law suites, sunrooms, finished basements, and second-story and third-floor additions are some of the most valuable additions because they add square footage and improve daily living.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How do I know if my home is a good candidate for renovation instead of rebuilding?</summary><!-- wp:paragraph -->
<p>Many homes are excellent candidates for renovation, especially when the existing structure has good bones and the layout can be improved to better fit your lifestyle. During the consultation process, Next Horizon Homes evaluates the home’s condition, renovation goals, budget, and long-term value to help homeowners determine the best path forward.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
