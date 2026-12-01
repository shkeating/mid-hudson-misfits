<?php
/**
 * Title: Comic panel with title
 * Slug: mid-hudson-misfits/comic-panel
 * Categories: mhm-components
 * Description: A title label on top of a bordered box. Change the label background and the box border to match the team.
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"420px"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-label","backgroundColor":"brand","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-label has-brand-background-color has-background"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Panel title</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-panel","borderColor":"brand-glow","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-panel has-border-color has-brand-glow-border-color"><!-- wp:paragraph -->
<p>Text inside the panel.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>First point</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Second point</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
