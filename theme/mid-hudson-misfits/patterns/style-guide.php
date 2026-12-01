<?php
/**
 * Title: Style guide
 * Slug: mid-hudson-misfits/style-guide
 * Categories: mhm-home
 * Inserter: false
 * Description: Every element and block available in the theme, for checking styling while building. Add it to a page with the Pattern block.
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignwide">

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Style guide</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mhm-sg-lede"} -->
<p class="mhm-sg-lede">Every element and block you can use on this site, rendered with the live theme. Change <code>theme.json</code> or the stylesheet, upload the theme, and reload this page to see the effect everywhere at once. Placeholder copy throughout.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p class="mhm-sg-toc"><strong>Jump to:</strong> <a href="#colors">Colors</a> · <a href="#type">Typography</a> · <a href="#text">Text blocks</a> · <a href="#buttons">Buttons</a> · <a href="#components">Misfits components</a> · <a href="#shadows">Shadows</a> · <a href="#spacing">Spacing</a> · <a href="#layout">Layout</a> · <a href="#media">Media</a> · <a href="#forms">Forms and navigation</a> · <a href="#patterns">Patterns</a></p>
<!-- /wp:paragraph -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"colors"} -->
<h2 class="wp-block-heading" id="colors">Colors</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The palette from <code>theme.json</code>. Use these names in the editor color pickers; avoid one-off hex values.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="mhm-sg-swatches"><div class="mhm-sg-swatch" style="background:#df0882"><strong>Brand</strong><code>brand</code><code>#df0882</code></div><div class="mhm-sg-swatch" style="background:#a8065f"><strong>Brand deep</strong><code>brand-deep</code><code>#a8065f</code></div><div class="mhm-sg-swatch is-light" style="background:#fde3f1"><strong>Brand tint</strong><code>brand-tint</code><code>#fde3f1</code></div><div class="mhm-sg-swatch" style="background:#ff3fa4"><strong>Brand glow</strong><code>brand-glow</code><code>#ff3fa4</code></div><div class="mhm-sg-swatch" style="background:#a4258e"><strong>Accent</strong><code>accent</code><code>#a4258e</code></div><div class="mhm-sg-swatch" style="background:#000000"><strong>Ink</strong><code>ink</code><code>#000000</code></div><div class="mhm-sg-swatch" style="background:#222024"><strong>Ink soft</strong><code>ink-soft</code><code>#222024</code></div><div class="mhm-sg-swatch" style="background:#1a0610"><strong>Stage</strong><code>stage</code><code>#1a0610</code></div><div class="mhm-sg-swatch" style="background:#1a0116"><strong>Plum</strong><code>plum</code><code>#1a0116</code></div><div class="mhm-sg-swatch" style="background:#0a0a14"><strong>Rug ground</strong><code>rug-ground</code><code>#0a0a14</code></div><div class="mhm-sg-swatch" style="background:#e6138a"><strong>Brand bright</strong><code>brand-bright</code><code>#e6138a</code></div><div class="mhm-sg-swatch" style="background:#ff59c2"><strong>Brand soft</strong><code>brand-soft</code><code>#ff59c2</code></div><div class="mhm-sg-swatch is-light" style="background:#ffffff"><strong>Paper</strong><code>paper</code><code>#ffffff</code></div><div class="mhm-sg-swatch" style="background:#69429a"><strong>Mischiefs</strong><code>mischiefs-brand</code><code>#69429a</code></div><div class="mhm-sg-swatch" style="background:#4a2d73"><strong>Mischiefs deep</strong><code>mischiefs-brand-deep</code><code>#4a2d73</code></div><div class="mhm-sg-swatch is-light" style="background:#b6b7ba"><strong>Grey</strong><code>grey</code><code>#b6b7ba</code></div></div>
<!-- /wp:html -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"type"} -->
<h2 class="wp-block-heading" id="type">Typography</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Display type is Houndcats PB (headings, big numerals). Body type is DM Sans. Sizes are the presets in the editor Typography panel.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Heading 1</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Heading 2</h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Heading 3</h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Heading 4</h4>
<!-- /wp:heading -->

<!-- wp:heading {"level":5} -->
<h5 class="wp-block-heading">Heading 5</h5>
<!-- /wp:heading -->

<!-- wp:heading {"level":6} -->
<h6 class="wp-block-heading">Heading 6</h6>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Body text (base). Flat track derby in New York's Hudson Valley. Everyone is welcome on the track and in the crowd. <a href="#type">This is a link</a>, and here is <strong>bold</strong>, <em>italic</em>, <mark>highlighted</mark> and <code>inline code</code> text.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"label"} -->
<p class="has-label-font-size">Label (label)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"base"} -->
<p class="has-base-font-size">Base (base)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"button"} -->
<p class="has-button-font-size">Button (button)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"body-lg"} -->
<p class="has-body-lg-font-size">Body large (body-lg)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"h3","fontFamily":"houndcats"} -->
<p class="has-h-3-font-size has-houndcats-font-family">Heading 3 size (h3)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"h2","fontFamily":"houndcats"} -->
<p class="has-h-2-font-size has-houndcats-font-family">Heading 2 size (h2)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"display","fontFamily":"houndcats"} -->
<p class="has-display-font-size has-houndcats-font-family">Display (display)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"numeral","fontFamily":"houndcats"} -->
<p class="has-numeral-font-size has-houndcats-font-family">Numeral (numeral)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontFamily":"houndcats","fontSize":"h3"} -->
<p class="has-houndcats-font-family has-h-3-font-size">Houndcats PB font family</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontFamily":"dm-sans","fontSize":"h3"} -->
<p class="has-dm-sans-font-family has-h-3-font-size">DM Sans font family</p>
<!-- /wp:paragraph -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"text"} -->
<h2 class="wp-block-heading" id="text">Text blocks</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Core blocks that carry text, with no extra styling beyond the theme.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Bulleted list item one</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Bulleted list item two</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Bulleted list item three</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li>Numbered list item one</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Numbered list item two</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Numbered list item three</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>Quote block. Sample quote text for a skater, a ref or a fan.</p>
<!-- /wp:paragraph --><cite>Sample Person</cite></blockquote>
<!-- /wp:quote -->

<!-- wp:pullquote -->
<figure class="wp-block-pullquote"><blockquote><p>Pullquote block. A bigger line pulled from the page.</p><cite>Sample Person</cite></blockquote></figure>
<!-- /wp:pullquote -->

<!-- wp:code -->
<pre class="wp-block-code"><code>Code block: font-family, spacing, tokens</code></pre>
<!-- /wp:code -->

<!-- wp:preformatted -->
<pre class="wp-block-preformatted">Preformatted block.
Line breaks are kept.</pre>
<!-- /wp:preformatted -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Date</th><th>Bout</th><th>Venue</th></tr></thead><tbody><tr><td>Dec 13</td><td>Sample bout one</td><td>Sample venue</td></tr><tr><td>Jan 17</td><td>Sample bout two</td><td>Sample venue</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Details block (accordion)</summary><!-- wp:paragraph -->
<p>Hidden content that opens when the summary is clicked.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:paragraph -->
<p>Separator above. Paragraph below the separator.</p>
<!-- /wp:paragraph -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"buttons"} -->
<h2 class="wp-block-heading" id="buttons">Buttons</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>One button look everywhere: black fill, white line and a hard black shadow. Use the default style for the main action and Outline for a second one. Do not set colours on individual buttons. Point at a button to see hover, or press Tab to see keyboard focus. The header Log in link and search button match.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Join the pack</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">About us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"components"} -->
<h2 class="wp-block-heading" id="components">Misfits components</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Custom block styles from <code>styles/blocks/</code>. In the editor: select the block, then choose the style in the block sidebar under Styles. Ready-made layouts are in the Inserter under Patterns, Misfits components. Changing a block style updates every block that uses it; changing a pattern only affects new copies. Wording that must match on several pages belongs in a synced pattern.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Page header, slanted (Cover style)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pattern: Page header, slanted. Used on the Skaters page. The patterns here show a level 1 heading because they start a page.</p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/page-header-slanted"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Page header, zigzag edge (Cover style)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pattern: Page header, zigzag edge. Used on the Mischiefs and Youth skaters pages.</p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/page-header-zigzag"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Title label (Group style)</h3>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/title-label"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Title label, tilted (Group style)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The same label, tilted so it overlaps the section below.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"is-style-label-tilted","backgroundColor":"brand","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-label-tilted has-brand-background-color has-background"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Tilted title</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"110px"} -->
<div style="height:110px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Comic panel (Group style)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pattern: Comic panel with title.</p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/comic-panel"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Framed photo (Image style)</h3>
<!-- /wp:heading -->

<!-- wp:image {"width":"420px","sizeSlug":"large","linkDestination":"none","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-resized is-style-framed"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/panel-1.webp' ) ); ?>" alt="Sample photo: skaters on the track" style="width:420px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Skater roster (Gallery)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pattern: Skater roster.</p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/roster"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Sticker (Paragraph style)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-sticker"} -->
<p class="is-style-sticker">Our next bout...</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tag (Paragraph style)</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-tag"} -->
<p class="is-style-tag">Next bout · Dec 13</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Card (Group style)</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Card title</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Card body text. Use for bouts, news items and callouts.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Scoreboard (Group style)</h3>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/scoreboard"} /-->

<?php
// Synced patterns live in the database, so list whichever ones exist.
$mhm_synced = get_posts(
	array(
		'post_type'   => 'wp_block',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby'     => 'title',
		'order'       => 'ASC',
	)
);
$mhm_synced = array_filter(
	$mhm_synced,
	function ( $mhm_block ) {
		return 'unsynced' !== get_post_meta( $mhm_block->ID, 'wp_pattern_sync_status', true );
	}
);
foreach ( $mhm_synced as $mhm_block ) :
	?>
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( 'Shared content: ' . $mhm_block->post_title ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Synced pattern. Editing it changes every page that uses it.</p>
<!-- /wp:paragraph -->

<!-- wp:block {"ref":<?php echo (int) $mhm_block->ID; ?>} /-->

<?php endforeach; ?>
<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"shadows"} -->
<h2 class="wp-block-heading" id="shadows">Shadows</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hard offset "slap" shadows. Pick them in the editor Shadow control.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="mhm-sg-shadows"><div class="mhm-sg-shadow" style="box-shadow:var(--wp--preset--shadow--slap)">Slap (black)<code>slap</code></div><div class="mhm-sg-shadow" style="box-shadow:var(--wp--preset--shadow--slap-brand)">Slap (brand)<code>slap-brand</code></div><div class="mhm-sg-shadow" style="box-shadow:var(--wp--preset--shadow--slap-glow)">Slap (glow, large)<code>slap-glow</code></div><div class="mhm-sg-shadow" style="box-shadow:var(--wp--preset--shadow--outlined)">Outlined<code>outlined</code></div></div>
<!-- /wp:html -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"spacing"} -->
<h2 class="wp-block-heading" id="spacing">Spacing</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Spacing scale in <code>theme.json</code>. Use these in block Padding, Margin and Block spacing controls.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="mhm-sg-spaces"><div class="mhm-sg-space"><code>2xs</code><span class="mhm-sg-bar" style="width:6px"></span><span>6px</span></div><div class="mhm-sg-space"><code>xs</code><span class="mhm-sg-bar" style="width:10px"></span><span>10px</span></div><div class="mhm-sg-space"><code>sm</code><span class="mhm-sg-bar" style="width:18px"></span><span>18px</span></div><div class="mhm-sg-space"><code>md</code><span class="mhm-sg-bar" style="width:28px"></span><span>28px</span></div><div class="mhm-sg-space"><code>lg</code><span class="mhm-sg-bar" style="width:48px"></span><span>48px</span></div><div class="mhm-sg-space"><code>xl</code><span class="mhm-sg-bar" style="width:64px"></span><span>64px</span></div><div class="mhm-sg-space"><code>2xl</code><span class="mhm-sg-bar" style="width:96px"></span><span>96px</span></div></div>
<!-- /wp:html -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"layout"} -->
<h2 class="wp-block-heading" id="layout">Layout</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Content width is 780px; wide is 1372px. Columns stack on small screens.</p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Column one</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Columns block, two across.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Column two</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The second column of the same block.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"backgroundColor":"brand","textColor":"paper","className":"mhm-sg-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group mhm-sg-band has-paper-color has-brand-background-color has-text-color has-background"><!-- wp:paragraph -->
<p>Group block with the <strong>brand</strong> background color.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"ink-soft","textColor":"paper","className":"mhm-sg-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group mhm-sg-band has-paper-color has-ink-soft-background-color has-text-color has-background"><!-- wp:paragraph -->
<p>Group block with the <strong>ink-soft</strong> background color.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"paper","textColor":"ink","className":"mhm-sg-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group mhm-sg-band has-ink-color has-paper-background-color has-text-color has-background"><!-- wp:paragraph -->
<p>Group block with the <strong>paper</strong> background color.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"brand-tint","textColor":"ink","className":"mhm-sg-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group mhm-sg-band has-ink-color has-brand-tint-background-color has-text-color has-background"><!-- wp:paragraph -->
<p>Group block with the <strong>brand-tint</strong> background color.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"media"} -->
<h2 class="wp-block-heading" id="media">Media</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Images, covers and galleries. Photo placeholders below are from the theme.</p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/panel-1.webp' ) ); ?>" alt="Sample photo: skaters on the track"/><figcaption class="wp-element-caption">Image block with a caption.</figcaption></figure>
<!-- /wp:image -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/last-game.webp' ) ); ?>","dimRatio":50,"minHeight":260} -->
<div class="wp-block-cover" style="min-height:260px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/last-game.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","fontSize":"h3","fontFamily":"houndcats"} -->
<p class="has-text-align-center has-houndcats-font-family has-h-3-font-size">Cover block with text</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"forms"} -->
<h2 class="wp-block-heading" id="forms">Forms and navigation</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Search, the newsletter form, social links and a navigation menu.</p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Search","buttonText":"Search"} /-->

<!-- wp:pattern {"slug":"mid-hudson-misfits/newsletter-footer"} /-->

<!-- wp:social-links {"openInNewTab":true,"className":"is-style-logos-only"} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook","label":"Facebook"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram","label":"Instagram"} /-->

<!-- wp:social-link {"url":"https://www.youtube.com/","service":"youtube","label":"YouTube"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"horizontal"}} -->
<!-- wp:navigation-link {"label":"Bouts","url":"#forms","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Team","url":"#forms","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Join","url":"#forms","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2,"anchor":"patterns"} -->
<h2 class="wp-block-heading" id="patterns">Patterns</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Reusable patterns shipped in the theme (Inserter, Patterns). The scoreboard and newsletter form are shown above.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Bout row</h3>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/bout-row"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hero, bout night</h3>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"mid-hudson-misfits/hero-bout-night"} /-->

</div>
<!-- /wp:group -->
