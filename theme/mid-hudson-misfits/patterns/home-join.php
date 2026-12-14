<?php
/**
 * Title: Home: photo strip and join
 * Slug: mid-hudson-misfits/home-join
 * Categories: mhm-home
 * Description: Photo strip and the pink "Stronger together" section with patch and calls to action.
 */
$mhm = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"className":"mhm-band","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-band"><!-- wp:group {"className":"mhm-stage mhm-stage\u002d\u002db","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-stage mhm-stage--b"><!-- wp:template-part {"slug":"comic-strip-three-panels"} /-->

<!-- wp:group {"className":"mhm-abs mhm-b-pink","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-abs mhm-b-pink"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-b-patch"} -->
<figure class="wp-block-image size-full mhm-abs mhm-b-patch"><img src="<?php echo esc_url( $mhm ); ?>patch.webp" alt="<?php echo esc_attr__( 'Misfits league patch', 'mid-hudson-misfits' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"mhm-abs mhm-b-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-abs mhm-b-copy"><!-- wp:heading {"level":1,"className":"mhm-b-h"} -->
<h1 class="wp-block-heading mhm-b-h">Stronger <span class="mhm-ink">together</span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mhm-b-sub"} -->
<p class="mhm-b-sub">All-gender flat track roller derby in the Hudson Valley. Come skate with us, volunteer, or catch a bout or scrimmage.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="get-involved/join-us/">Join the league</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="about-us/">About us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
