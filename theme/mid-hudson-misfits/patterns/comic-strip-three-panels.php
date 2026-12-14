<?php
/**
 * Title: Comic strip: three panels
 * Slug: mid-hudson-misfits/comic-strip-three-panels
 * Inserter: no
 * Description: Swap a photo with Replace on the image block. assets/css/comic.css cuts the shape and draws the border.
 */
$mhm = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"className":"mhm-panels mhm-panels\u002d\u002db mhm-strip mhm-strip\u002d\u002db","layout":{"type":"default"}} -->
<div class="wp-block-group mhm-panels mhm-panels--b mhm-strip mhm-strip--b"><!-- wp:image {"aspectRatio":"1000/637","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-b-panel3"} -->
<figure class="wp-block-image size-full mhm-abs mhm-b-panel3"><img src="<?php echo esc_url( $mhm ); ?>panel-3.webp" alt="<?php echo esc_attr__( 'Misfits skaters celebrating together on the track', 'mid-hudson-misfits' ); ?>" style="aspect-ratio:1000/637;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"aspectRatio":"900/618","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-b-panel4"} -->
<figure class="wp-block-image size-full mhm-abs mhm-b-panel4"><img src="<?php echo esc_url( $mhm ); ?>panel-4.webp" alt="<?php echo esc_attr__( 'Skater leaning into a turn during a jam', 'mid-hudson-misfits' ); ?>" style="aspect-ratio:900/618;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"aspectRatio":"800/625","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"mhm-abs mhm-b-panel5"} -->
<figure class="wp-block-image size-full mhm-abs mhm-b-panel5"><img src="<?php echo esc_url( $mhm ); ?>panel-5.webp" alt="<?php echo esc_attr__( 'Fans cheering at the edge of the track', 'mid-hudson-misfits' ); ?>" style="aspect-ratio:800/625;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
