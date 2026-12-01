<?php
/**
 * Title: Header menu
 * Slug: mid-hudson-misfits/header-nav
 * Inserter: false
 * Description: Main menu. Edit the list in mhm_menu_blocks() in functions.php.
 */
?>
<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","setCascadingProperties":true,"justifyContent":"right"},"icon":"menu"} -->
<?php echo mhm_menu_blocks(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, JSON encoded. ?>
<!-- /wp:navigation -->
