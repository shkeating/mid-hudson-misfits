<?php
/**
 * Title: Page header, zigzag edge
 * Slug: mid-hudson-misfits/page-header-zigzag
 * Categories: mhm-components
 * Description: Top of a youth page: title, short introduction and logo above a zigzag edge. Delete the introduction if the page does not need one.
 */
?>
<!-- wp:cover {"overlayColor":"mischiefs-brand","isUserOverlayColor":true,"align":"wide","className":"is-style-header-zigzag","layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-style-header-zigzag"><span aria-hidden="true" class="wp-block-cover__background has-mischiefs-brand-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained","contentSize":"420px"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"fontSize":"h2"} -->
<h1 class="wp-block-heading has-text-align-center has-h-2-font-size">Page title</h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"is-style-panel","backgroundColor":"mischiefs-brand-deep","borderColor":"mischiefs-brand-deep","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-panel has-border-color has-mischiefs-brand-deep-border-color has-mischiefs-brand-deep-background-color has-background"><!-- wp:paragraph -->
<p>A short introduction to this page.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"width":"300px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patch.webp' ) ); ?>" alt="Mid-Hudson Misfits Roller Derby embroidered patch" style="width:300px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
