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
<h1 class="wp-block-heading nhh-measure-wide">Some of the neighborhoods we work in</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Next Horizon Homes works with homeowners in neighborhoods across the Lake Norman to Lake Hickory area. These are some of them. Choose yours to see how we can help with a renovation, addition or new home, or ask us about a neighborhood not listed here.</p>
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

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">How we work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Building and renovating in an established neighborhood</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Most of the neighborhoods on this page have a homeowners association, recorded covenants and an architectural review committee. Before we price an addition, a new roofline or a pool, we read the covenants and the committee’s submission requirements, so your plans go in complete. We prepare the drawings and the submission with you, and once the association signs off, we apply for the building permit.</p>
<!-- /wp:paragraph -->

<!-- wp:image {"id":18739,"sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"top":"32px"}}}} -->
<figure class="wp-block-image size-full" style="margin-top:32px"><img src="/wp-content/uploads/2026/10/10-print-800-Lakeview-Shores-Loop-HDR-029-scaled-1.jpg" alt="Kitchen from a whole-house renovation we completed in Lakeview Shores, one of the Lake Norman neighborhoods we work in" class="wp-image-18739" width="2560" height="1707" loading="lazy"/><figcaption class="wp-element-caption">Kitchen from our whole-house renovation in Lakeview Shores, Mooresville.</figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Before design</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What we check first on a lake or golf-course lot</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"nhh-checks"} -->
<ul class="wp-block-list nhh-checks"><!-- wp:list-item -->
<li><strong>Who issues your permit.</strong> Neighborhoods a few miles apart answer to different offices: Lincoln County for most Denver neighborhoods, Catawba County for Pebble Bay, the Town of Mooresville and Iredell County on the Mooresville side, and Mecklenburg County for Cornelius and Huntersville.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Lake setbacks and the shoreline buffer.</strong> Waterfront lots carry the state’s 50-foot Catawba River buffer, and many have a 50-foot setback from Lake Norman’s 760-foot full-pond line. Together they often decide whether an addition can grow toward the water.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Docks and shoreline work.</strong> Docks and other shoreline work on Lake Norman need a Duke Energy permit, plus HOA approval where the covenants call for it.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>The age of the house.</strong> Renovation in a home built before 1978 follows the EPA’s lead-safe work rule.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>The survey.</strong> Setbacks, easements, slope and the septic or sewer connection decide where new space can go.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">By town</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Neighborhoods by town</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"nhh-checks"} -->
<ul class="wp-block-list nhh-checks"><!-- wp:list-item -->
<li><strong>Denver:</strong> <a href="/sailview/">Sailview</a>, <a href="/sailview-east-harbor-oaks/">Harbor Oaks</a>, <a href="/westport/">Westport</a>, <a href="/verdict-ridge/">Verdict Ridge</a> and <a href="/trilogy-lake-norman/">Trilogy Lake Norman</a>. <a href="/pebble-bay/">Pebble Bay</a> has a Denver address but sits in Catawba County. See <a href="/denver-nc/">building in Denver</a>.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Mooresville:</strong> <a href="/the-point/">The Point</a>, <a href="/the-farms/">The Farms</a> and <a href="/the-harbour-at-the-pointe/">The Harbour at the Pointe</a> on the Brawley School Road peninsula, and <a href="/lakeview-shores/">Lakeview Shores</a>. See <a href="/mooresville-nc/">building in Mooresville</a>.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Cornelius:</strong> <a href="/the-peninsula/">The Peninsula</a>. See <a href="/cornelius-nc/">building in Cornelius</a>.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Huntersville:</strong> <a href="/birkdale/">Birkdale</a>. See <a href="/huntersville-nc/">building in Huntersville</a>.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Don’t see your neighborhood?</summary><!-- wp:paragraph -->
<p>We work across the Lake Norman to Lake Hickory area, and these pages cover the neighborhoods we’re asked about most. Start a conversation and tell us where your home is.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Do I need HOA approval before the building permit?</summary><!-- wp:paragraph -->
<p>Where the covenants require architectural review, we get the association’s approval before work starts, and we meet the permit office’s own requirements too.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can I add or replace a dock?</summary><!-- wp:paragraph -->
<p>On Lake Norman a dock needs a Duke Energy permit, plus HOA approval where the covenants call for it. Tell us about your lot and we’ll talk through it.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"32px","bottom":"48px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:32px;padding-bottom:48px"><!-- wp:group {"className":"nhh-sources","layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->
<div class="wp-block-group nhh-sources"><!-- wp:heading {"level":2,"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size">Sources</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We checked the local facts on this page against these sources in December 2026. Rules and fees change, so we confirm them for your lot before design starts.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="https://www.law.cornell.edu/regulations/north-carolina/15A-N-C-Admin-Code-02B-0614" target="_blank" rel="noopener">15A NCAC 02B .0614: Catawba River buffer rule</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://www.duke-energy.com/community/lakes/services/permits-shoreline-activities" target="_blank" rel="noopener">Duke Energy Lake Services: permits for shoreline activities</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://www.epa.gov/lead/renovation-repair-and-painting-program" target="_blank" rel="noopener">U.S. EPA Renovation, Repair and Painting Program</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://www.lincolncountync.gov/DocumentCenter/View/7022" target="_blank" rel="noopener">Lincoln County residential building permit application (lake setback)</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://catawbacountync.gov/departments/utilities-and-engineering/building-services/" target="_blank" rel="noopener">Catawba County Building Services</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://mooresvillenc.gov/government/departments/building_permitting___inspections/" target="_blank" rel="noopener">Town of Mooresville Building Permitting &amp; Inspections</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://www.iredellcountync.gov/169/Building-Standards" target="_blank" rel="noopener">Iredell County Building Standards</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="https://code.mecknc.gov/permitting" target="_blank" rel="noopener">Mecklenburg County Code Enforcement: residential permitting</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/relocation-mini"} /-->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
