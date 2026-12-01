<?php
/**
 * Title: Site logo
 * Slug: mid-hudson-misfits/site-logo
 * Inserter: false
 * Description: Mid-Hudson Misfits wordmark linked to the home page.
 */
?>
<!-- wp:html -->
<a class="mhm-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="mhm-logo__img" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wordmark.webp' ) ); ?>" width="612" height="257" alt="<?php echo esc_attr__( 'Mid-Hudson Misfits, home', 'mid-hudson-misfits' ); ?>"></a>
<!-- /wp:html -->
