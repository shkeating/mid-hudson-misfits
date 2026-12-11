<?php
/**
 * Title: Page header with patch
 * Slug: mid-hudson-misfits/page-header-patch
 * Categories: mhm-components
 * Inserter: no
 * Description: Slanted pink header with the league patch and name. Used by the "Page with patch header" template.
 */
?>
<!-- wp:cover {"overlayColor":"brand","isUserOverlayColor":true,"align":"wide","className":"is-style-header-slanted","layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-style-header-slanted"><span aria-hidden="true" class="wp-block-cover__background has-brand-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"300px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patch.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Mid-Hudson Misfits Roller Derby embroidered patch', 'mid-hudson-misfits' ); ?>" style="width:300px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"fontSize":"h2"} -->
<h1 class="wp-block-heading has-text-align-center has-h-2-font-size">Mid-Hudson Misfits</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
