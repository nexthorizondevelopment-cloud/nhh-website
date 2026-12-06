<?php
/**
 * Title: Latest from the Journal
 * Slug: nhh/journal-latest
 * Categories: nhh-sections
 * Description: 
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:heading -->
<h2 class="wp-block-heading">From the Journal</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"elements":{"link":{"color":{"text":"var:preset|color|horizon-blue-700"}}}}} -->
<p class="is-style-arrow-link has-link-color"><a href="/blog/">All articles</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|border-strong","width":"1px"}},"spacing":{"padding":{"top":"24px"},"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--border-strong);border-top-width:1px;padding-top:24px"><!-- wp:post-terms {"term":"category","className":"is-style-eyebrow","textColor":"horizon-blue-700"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"style":{"typography":{"fontSize":"22px","lineHeight":"1.35"},"elements":{"link":{"color":{"text":"var:preset|color|charcoal"}}}}} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
