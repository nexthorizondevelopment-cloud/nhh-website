<?php
/**
 * Title: Featured projects
 * Slug: nhh/featured-projects
 * Categories: nhh-sections
 * Description: Projects marked "Feature on the home page", first one large.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"48px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="margin-bottom:48px"><!-- wp:heading -->
<h2 class="wp-block-heading">Featured projects</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/projects/">View all projects</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:nhh/project-grid {"source":"featured","slugs":"water-edge,whitewash-trail,waterford","count":3,"columns":3,"layout":"feature"} /--></div>
<!-- /wp:group -->
