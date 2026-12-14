<?php
/**
 * Title: Comic strip: two panels
 * Slug: mid-hudson-misfits/comic-strip-two-panels
 * Inserter: no
 * Description: Swap a photo with Replace on the image block. assets/css/comic.css cuts the shape and draws the border.
 */
$mhm = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"className":"mhm-panels mhm-panels\u002d\u002da mhm-strip mhm-strip\u002d\u002da","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-panels mhm-panels--a mhm-strip mhm-strip--a"><!-- wp:image {"aspectRatio":"1000/470","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-a-panel1"} -->
<figure class="wp-block-image size-full mhm-abs mhm-a-panel1"><img src="<?php echo esc_url( $mhm ); ?>panel-1.webp" alt="<?php echo esc_attr__( 'Misfits skaters in a jam during a home bout', 'mid-hudson-misfits' ); ?>" style="aspect-ratio:1000/470;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"aspectRatio":"1200/258","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-a-panel2"} -->
<figure class="wp-block-image size-full mhm-abs mhm-a-panel2"><img src="<?php echo esc_url( $mhm ); ?>panel-2.webp" alt="<?php echo esc_attr__( 'Skaters lined up on the track before the whistle', 'mid-hudson-misfits' ); ?>" style="aspect-ratio:1200/258;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
