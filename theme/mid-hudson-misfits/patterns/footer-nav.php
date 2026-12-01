<?php
/**
 * Title: Footer menu
 * Slug: mid-hudson-misfits/footer-nav
 * Inserter: false
 * Description: The main menu, listed in the footer.
 */
?>
<!-- wp:navigation {"overlayMenu":"never","className":"mhm-footer__links","ariaLabel":"Footer","layout":{"type":"flex","orientation":"vertical"}} -->
<?php echo mhm_menu_blocks(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, JSON encoded. ?>
<!-- /wp:navigation -->
