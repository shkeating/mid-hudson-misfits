<?php
/**
 * Title: Page header, slanted
 * Slug: mid-hudson-misfits/page-header-slanted
 * Categories: mhm-components
 * Description: Top of a page: logo and page title on a slanted colour band. Use with the template that has no title.
 */
?>
<!-- wp:cover {"overlayColor":"brand","isUserOverlayColor":true,"align":"wide","className":"is-style-header-slanted","layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-style-header-slanted"><span aria-hidden="true" class="wp-block-cover__background has-brand-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"300px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patch.webp' ) ); ?>" alt="Mid-Hudson Misfits Roller Derby embroidered patch" style="width:300px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"fontSize":"h2"} -->
<h1 class="wp-block-heading has-text-align-center has-h-2-font-size">Page title</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
