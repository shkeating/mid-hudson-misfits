<?php
/**
 * Title: Home: bout hero
 * Slug: mid-hudson-misfits/home-bout-hero
 * Categories: mhm-home
 * Description: Panels, skater drawing, sticker and the next bout card from Zeffy. Hidden when there is no upcoming event. Placed from the 1440px Figma comp; stacks on mobile.
 */
$mhm = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"className":"mhm-band mhm-next-bout","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-band mhm-next-bout">
<!-- wp:group {"className":"mhm-stage mhm-stage--a","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-stage mhm-stage--a">
<!-- wp:group {"className":"mhm-panels mhm-panels--a","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-panels mhm-panels--a">
<!-- wp:group {"className":"mhm-abs mhm-shape mhm-a-panel1","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( $mhm ); ?>panel-1.webp","source":"file","title":"panel-1"},"backgroundSize":"cover","backgroundPosition":"50% 50%"}},"layout":{"type":"default"}} -->
<div class="wp-block-group mhm-abs mhm-shape mhm-a-panel1">
<!-- wp:paragraph {"className":"mhm-sr"} -->
<p class="mhm-sr"><?php esc_html_e( 'A Misfits skater in a pink jersey crouched and ready on the track', 'mid-hudson-misfits' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"mhm-abs mhm-shape mhm-a-panel2","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( $mhm ); ?>panel-2.webp","source":"file","title":"panel-2"},"backgroundSize":"cover","backgroundPosition":"50% 50%"}},"layout":{"type":"default"}} -->
<div class="wp-block-group mhm-abs mhm-shape mhm-a-panel2">
<!-- wp:paragraph {"className":"mhm-sr"} -->
<p class="mhm-sr"><?php esc_html_e( 'Close-up of skaters’ quad skates lined up on the rink floor', 'mid-hudson-misfits' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-a-fast"} -->
<figure class="wp-block-image size-full mhm-abs mhm-a-fast"><img src="<?php echo esc_url( $mhm ); ?>fast-lines.svg" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"mhm-a-row","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-a-row">
<!-- wp:group {"className":"mhm-a-skater-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-a-skater-wrap">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-a-skater"} -->
<figure class="wp-block-image size-full mhm-abs mhm-a-skater"><img src="<?php echo esc_url( $mhm ); ?>skater.webp" alt="<?php echo esc_attr__( 'Drawing of a Misfits skater mid-stride, helmet on, arm swinging', 'mid-hudson-misfits' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-a-star1"} -->
<figure class="wp-block-image size-full mhm-abs mhm-a-star1"><img src="<?php echo esc_url( $mhm ); ?>big-star-1.svg" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-a-star2"} -->
<figure class="wp-block-image size-full mhm-abs mhm-a-star2"><img src="<?php echo esc_url( $mhm ); ?>big-star-2.svg" alt=""/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-default","style":{"spacing":{"padding":{"right":"var:preset|spacing|xl"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-default" style="padding-right:var(--wp--preset--spacing--xl)">
<!-- wp:mid-hudson-misfits/next-bout /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"mhm-abs mhm-a-sticker mhm-sticker"} -->
<p class="mhm-abs mhm-a-sticker mhm-sticker"><?php esc_html_e( 'Our next bout...', 'mid-hudson-misfits' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
