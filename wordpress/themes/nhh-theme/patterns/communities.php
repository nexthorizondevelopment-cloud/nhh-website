<?php
/**
 * Title: Communities hub
 * Slug: nhh/communities
 * Categories: nhh-pages
 * Description: Lists the neighborhood pages.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Neighborhoods</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">Neighborhoods we build and renovate in</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Next Horizon Homes works with homeowners in neighborhoods across the Lake Norman to Lake Hickory area. Choose your neighborhood to see how we can help with a renovation, addition or new home.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/">View projects</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"map","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div id="map" class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Around Lake Norman</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Find your neighborhood</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Click a neighborhood on the map or in the list to open its page.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="nhh-map nhh-map--hoods" data-labels="hood">
<div class="nhh-map__canvas" role="region" aria-label="Map of the Lake Norman neighborhoods we build and renovate in"></div>
<div class="nhh-map__panel">
<div class="nhh-map__filters" hidden><button type="button" class="nhh-map__reset" hidden>Reset map</button></div>
<div data-group="hood"><h3 class="nhh-map__heading">Lake Norman neighborhoods</h3>
<ul class="nhh-map__list">
<li class="nhh-map__item" data-kind="hood" data-name="Sailview" data-lat="35.5248" data-lng="-80.9713"><button type="button" class="nhh-map__locate" aria-label="Show Sailview on the map"></button><span class="nhh-map__text"><a href="/sailview/">Sailview</a><span class="nhh-map__note">Denver · Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Harbor Oaks" data-lat="35.5369" data-lng="-80.9992"><button type="button" class="nhh-map__locate" aria-label="Show Harbor Oaks on the map"></button><span class="nhh-map__text"><a href="/sailview-east-harbor-oaks/">Harbor Oaks</a><span class="nhh-map__note">Denver · Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Westport" data-lat="35.504" data-lng="-80.9875" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Westport on the map"></button><span class="nhh-map__text"><a href="/westport/">Westport</a><span class="nhh-map__note">Denver · Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Verdict Ridge" data-lat="35.4814" data-lng="-81.032"><button type="button" class="nhh-map__locate" aria-label="Show Verdict Ridge on the map"></button><span class="nhh-map__text"><a href="/verdict-ridge/">Verdict Ridge</a><span class="nhh-map__note">Denver · golf community</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Pebble Bay" data-lat="35.563" data-lng="-81.0205"><button type="button" class="nhh-map__locate" aria-label="Show Pebble Bay on the map"></button><span class="nhh-map__text"><a href="/pebble-bay/">Pebble Bay</a><span class="nhh-map__note">Denver address · Catawba County</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="The Peninsula" data-lat="35.4693" data-lng="-80.916" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show The Peninsula on the map"></button><span class="nhh-map__text"><a href="/the-peninsula/">The Peninsula</a><span class="nhh-map__note">Cornelius · Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="The Point" data-lat="35.5332" data-lng="-80.9201"><button type="button" class="nhh-map__locate" aria-label="Show The Point on the map"></button><span class="nhh-map__text"><a href="/the-point/">The Point</a><span class="nhh-map__note">Mooresville · Brawley School Rd peninsula</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="The Farms" data-lat="35.565" data-lng="-80.93"><button type="button" class="nhh-map__locate" aria-label="Show The Farms on the map"></button><span class="nhh-map__text"><a href="/the-farms/">The Farms</a><span class="nhh-map__note">Mooresville · Brawley School Rd peninsula</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Trilogy Lake Norman" data-lat="35.444" data-lng="-81.0199" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Trilogy Lake Norman on the map"></button><span class="nhh-map__text"><a href="/trilogy-lake-norman/">Trilogy Lake Norman</a><span class="nhh-map__note">Denver · 55+ community</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Lakeview Shores" data-lat="35.5734" data-lng="-80.9464" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Lakeview Shores on the map"></button><span class="nhh-map__text"><a href="/lakeview-shores/">Lakeview Shores</a><span class="nhh-map__note">Mooresville · Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="The Harbour at the Pointe" data-lat="35.5457" data-lng="-80.9284" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show The Harbour at the Pointe on the map"></button><span class="nhh-map__text"><a href="/the-harbour-at-the-pointe/">The Harbour at the Pointe</a><span class="nhh-map__note">Mooresville · Brawley School Rd peninsula</span></span></li>
<li class="nhh-map__item" data-kind="hood" data-name="Birkdale" data-lat="35.4411" data-lng="-80.882"><button type="button" class="nhh-map__locate" aria-label="Show Birkdale on the map"></button><span class="nhh-map__text"><a href="/birkdale/">Birkdale</a><span class="nhh-map__note">Huntersville · golf community</span></span></li>
</ul></div>
<ul class="nhh-map__list nhh-map__list--office"><li class="nhh-map__item nhh-map__item--office" data-kind="office" data-name="Our office" data-lat="35.4586" data-lng="-80.9958"><span class="nhh-map__text"><strong>Our office</strong><span class="nhh-map__note">7680 Townsend Dr., Denver, NC 28037</span></span></li></ul>
</div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Neighborhoods</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Sailview</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/sailview/">Sailview Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Harbor Oaks</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/sailview-east-harbor-oaks/">Harbor Oaks Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The Peninsula</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/the-peninsula/">The Peninsula Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The Point</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/the-point/">The Point Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Verdict Ridge</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/verdict-ridge/">Verdict Ridge Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Westport</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/westport/">Westport Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Pebble Bay</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/pebble-bay/">Pebble Bay Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The Farms</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/the-farms/">The Farms Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Trilogy Lake Norman</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/trilogy-lake-norman/">Trilogy Lake Norman Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Lakeview Shores</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/lakeview-shores/">Lakeview Shores Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The Harbour at the Pointe</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/the-harbour-at-the-pointe/">The Harbour at the Pointe Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Birkdale</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/birkdale/">Birkdale Neighborhood Home Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
