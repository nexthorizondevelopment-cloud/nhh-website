<?php
/**
 * Title: Service Areas page
 * Slug: nhh/service-areas
 * Categories: nhh-pages
 * Description: The Service Areas hub, with the current site copy.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Service areas</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">Service Areas</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Next Horizon Homes proudly serves homeowners and property owners throughout the Lake Norman to Lake Hickory area, including Denver, Iron Station, Maiden, Lincolnton, and Sherrills Ford. With deep local experience and an understanding of both waterfront and inland properties, our team brings thoughtful guidance, quality craftsmanship, and a personalized approach to every project.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Whether you are planning a custom home, renovation, or exploring the potential of your property, we are committed to helping clients across the Lake Norman to Lake Hickory region move forward with clarity and confidence.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/custom-home-plans/">Browse home plans</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"map","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div id="map" class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Lake Norman to Lake Hickory</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Where we build</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Click a town or neighborhood to see where it sits and open its page. The shaded area is our regular service area. Not sure if your lot is in it? Ask us.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="nhh-map" data-area="[[35.362,-80.8535],[35.3927,-81.1668],[35.3986,-81.1866],[35.4308,-81.2849],[35.4419,-81.3011],[35.4568,-81.3117],[35.7164,-81.4017],[35.7333,-81.4053],[35.7944,-81.405],[35.8113,-81.4013],[35.8262,-81.3907],[35.8373,-81.3744],[35.8432,-81.3545],[35.8432,-81.3333],[35.8314,-80.8767],[35.8255,-80.8568],[35.8144,-80.8405],[35.7995,-80.8299],[35.6018,-80.7528],[35.5849,-80.7492],[35.4108,-80.7821],[35.3939,-80.7858],[35.379,-80.7963],[35.3679,-80.8125],[35.362,-80.8323]]">
<div class="nhh-map__canvas" role="region" aria-label="Map of the towns and neighborhoods we serve from Lake Norman to Lake Hickory"></div>
<div class="nhh-map__panel">
<div class="nhh-map__filters" role="group" aria-label="Show on map" hidden><button type="button" data-filter="all" aria-pressed="true">All</button><button type="button" data-filter="town" aria-pressed="false">Towns</button><button type="button" data-filter="hood" aria-pressed="false">Neighborhoods</button><button type="button" class="nhh-map__reset" hidden>Reset map</button></div>
<div data-group="town"><h3 class="nhh-map__heading">Towns</h3>
<ul class="nhh-map__list">
<li class="nhh-map__item" data-kind="town" data-name="Denver" data-lat="35.5312" data-lng="-81.0298" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Denver on the map"></button><span class="nhh-map__text"><a href="/denver-nc/">Denver</a><span class="nhh-map__note">Lincoln County · west shore of Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Sherrills Ford" data-lat="35.6204" data-lng="-80.9865"><button type="button" class="nhh-map__locate" aria-label="Show Sherrills Ford on the map"></button><span class="nhh-map__text"><a href="/sherrills-ford-nc/">Sherrills Ford</a><span class="nhh-map__note">Catawba County · Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Iron Station" data-lat="35.4415" data-lng="-81.1562"><button type="button" class="nhh-map__locate" aria-label="Show Iron Station on the map"></button><span class="nhh-map__text"><a href="/iron-station-nc/">Iron Station</a><span class="nhh-map__note">Lincoln County</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Lincolnton" data-lat="35.4737" data-lng="-81.2545" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Lincolnton on the map"></button><span class="nhh-map__text"><a href="/lincolnton-nc/">Lincolnton</a><span class="nhh-map__note">Lincoln County seat</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Maiden" data-lat="35.5766" data-lng="-81.2139"><button type="button" class="nhh-map__locate" aria-label="Show Maiden on the map"></button><span class="nhh-map__text"><a href="/maiden-nc/">Maiden</a><span class="nhh-map__note">Catawba County</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Statesville" data-lat="35.7826" data-lng="-80.8873"><button type="button" class="nhh-map__locate" aria-label="Show Statesville on the map"></button><span class="nhh-map__text"><a href="/statesville-nc/">Statesville</a><span class="nhh-map__note">Iredell County seat · I-40 and I-77</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Troutman" data-lat="35.7006" data-lng="-80.8882"><button type="button" class="nhh-map__locate" aria-label="Show Troutman on the map"></button><span class="nhh-map__text"><a href="/troutman-nc/">Troutman</a><span class="nhh-map__note">Iredell County · north of Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Newton" data-lat="35.6631" data-lng="-81.2219"><button type="button" class="nhh-map__locate" aria-label="Show Newton on the map"></button><span class="nhh-map__text"><a href="/newton-nc/">Newton</a><span class="nhh-map__note">Catawba County seat</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Conover" data-lat="35.7065" data-lng="-81.2184" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Conover on the map"></button><span class="nhh-map__text"><a href="/conover-nc/">Conover</a><span class="nhh-map__note">Catawba County · on I-40</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Hickory" data-lat="35.7333" data-lng="-81.3443" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Hickory on the map"></button><span class="nhh-map__text"><a href="/hickory-nc/">Hickory</a><span class="nhh-map__note">Catawba County</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Lake Hickory" data-lat="35.7944" data-lng="-81.3439"><button type="button" class="nhh-map__locate" aria-label="Show Lake Hickory on the map"></button><span class="nhh-map__text"><a href="/lake-hickory/">Lake Hickory</a><span class="nhh-map__note">Catawba County · north of Hickory</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Mooresville" data-lat="35.5849" data-lng="-80.8101"><button type="button" class="nhh-map__locate" aria-label="Show Mooresville on the map"></button><span class="nhh-map__text"><a href="/mooresville-nc/">Mooresville</a><span class="nhh-map__note">Iredell County · east of Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Davidson" data-lat="35.4993" data-lng="-80.8485"><button type="button" class="nhh-map__locate" aria-label="Show Davidson on the map"></button><span class="nhh-map__text"><a href="/davidsonnc/">Davidson</a><span class="nhh-map__note">Mecklenburg County</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Cornelius" data-lat="35.4817" data-lng="-80.859" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Cornelius on the map"></button><span class="nhh-map__text"><a href="/cornelius-nc/">Cornelius</a><span class="nhh-map__note">Mecklenburg County · east shore of Lake Norman</span></span></li>
<li class="nhh-map__item" data-kind="town" data-name="Huntersville" data-lat="35.4108" data-lng="-80.8429" data-label="left"><button type="button" class="nhh-map__locate" aria-label="Show Huntersville on the map"></button><span class="nhh-map__text"><a href="/huntersville-nc/">Huntersville</a><span class="nhh-map__note">Mecklenburg County</span></span></li>
</ul></div>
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

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Free Land Evaluation</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Claim Your Free Land Evaluation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Proudly serving the Lake Norman to Lake Hickory area</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Explore the Spaces We Help Transform</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Take a closer look at the types of projects we complete for homeowners across the Lake Norman to Lake Hickory area, from full home updates to kitchens, bathrooms, and additions designed for the way people live now.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Denver, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/denver-nc/">Building and renovating in Denver, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Lincolnton, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/lincolnton-nc/">Building and renovating in Lincolnton, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Sherrills Ford, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/sherrills-ford-nc/">Building and renovating in Sherrills Ford, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Maiden, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/maiden-nc/">Building and renovating in Maiden, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Iron Station, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/iron-station-nc/">Building and renovating in Iron Station, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Cornelius, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/cornelius-nc/">Building and renovating in Cornelius, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Mooresville, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/mooresville-nc/">Building and renovating in Mooresville, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Huntersville, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/huntersville-nc/">Building and renovating in Huntersville, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Davidson, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/davidsonnc/">Building and renovating in Davidson, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Troutman, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/troutman-nc/">Building and renovating in Troutman, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Statesville, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/statesville-nc/">Building and renovating in Statesville, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Newton, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/newton-nc/">Building and renovating in Newton, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Conover, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/conover-nc/">Building and renovating in Conover, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Hickory, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/hickory-nc/">Building and renovating in Hickory, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Lake Hickory, NC</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/lake-hickory/">Building and renovating in Lake Hickory, NC</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Stay Where You Are and Build Around the Life You Want</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>If you are happy with your home and location but need more space, better flow, or a fresh new look, Next Horizon Homes can help. From full renovations and interior remodeling to thoughtfully designed additions, our team helps Lake Norman and Lake Hickory homeowners transform the homes they already love.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Full Renovation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Rework your existing home with a renovation that improves function, style, and everyday living. <a href="#inquiry">Start your project</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Remodeling</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Update kitchens, bathrooms, living spaces, and more with remodeling designed around your goals and lifestyle. <a href="#inquiry">Explore options</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Additions</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Create the extra space you need with an addition that looks like it was always part of the house. <a href="#inquiry">Talk with our team</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Service Area FAQs</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What areas does Next Horizon Homes serve in the Lake Norman to Lake Hickory region?</summary><!-- wp:paragraph -->
<p>Next Horizon Homes proudly serves the Lake Norman to Lake Hickory area, including Denver, Lincolnton, Sherrills Ford, Maiden, and Iron Station, while also working in nearby communities such as Cornelius, Mooresville, Troutman, Statesville, Huntersville, Davidson, Newton, Conover and Hickory.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How do I know which area between Lake Norman and Lake Hickory is the best fit for my custom home?</summary><!-- wp:paragraph -->
<p>The best area depends on what matters most to you. Some buyers want waterfront living or lake access, while others prefer larger homesites, more privacy, a small-town feel, or easier access to Charlotte. We help clients think through lifestyle, location, and property goals before building.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Are waterfront and inland properties both available in the Lake Norman to Lake Hickory area?</summary><!-- wp:paragraph -->
<p>Yes. The Lake Norman region offers a mix of waterfront homesites, lake-access communities, and inland properties with more land and flexibility. Each option offers a different type of lifestyle and building opportunity.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Which areas are best for more privacy and larger homesites?</summary><!-- wp:paragraph -->
<p>Areas like Maiden, Iron Station, and parts of Lincolnton are often attractive to buyers looking for more space, a quieter setting, and room to build a home with greater privacy.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Which areas are best for lake lifestyle and water access?</summary><!-- wp:paragraph -->
<p>Sherrills Ford, Cornelius, and parts of Mooresville are especially popular for buyers who want to be closer to the water, enjoy outdoor living, and take advantage of the Lake Norman lifestyle.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can Next Horizon Homes help if I am still deciding where to build?</summary><!-- wp:paragraph -->
<p>Yes. If you are still comparing areas or looking at different properties, our team can help you think through the options and identify locations that best fit your vision, lifestyle, and long-term goals.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Do you work with both full-time residents and people building a second home?</summary><!-- wp:paragraph -->
<p>Yes. The Lake Norman to Lake Hickory area appeals to a wide range of buyers, including full-time homeowners, families relocating to the area, and those looking to build a second home or retreat near the lake.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What makes the Lake Norman to Lake Hickory area appealing for custom home building?</summary><!-- wp:paragraph -->
<p>The Lake Norman to Lake Hickory area offers a strong mix of scenic surroundings, growing communities, more land opportunities, and a lifestyle that balances convenience with a more relaxed pace. It gives homeowners the chance to build something personal in a setting that fits the way they want to live.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"inquiry","align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div id="inquiry" class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Tell us about your project</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Let’s Talk About Your Renovation</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="has-body-lg-font-size" style="font-weight:300;line-height:1.65">Whether you are planning a full home remodel, a kitchen or bathroom renovation, or an addition to create more space, Next Horizon Homes is here to help. Our team will guide you through the process with local expertise, thoughtful planning, and craftsmanship built around your goals.</p>
<!-- /wp:paragraph -->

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
<li><strong>A clear next step</strong>, such as a walk of your lot or your home, so you know what is possible before anything is drawn. Every family we meet for a site visit gets a free copy of our founder’s book, <a href="/about-us/#book"><em>Building Your Next Horizon</em></a>.</li>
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
