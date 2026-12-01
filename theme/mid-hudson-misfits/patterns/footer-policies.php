<?php
/**
 * Title: Footer policy links
 * Slug: mid-hudson-misfits/footer-policies
 * Inserter: false
 * Description: Links to policy pages, shown once each page is published, plus the league name.
 */
$mhm_policies = array(
	'privacy-policy'             => 'Privacy policy',
	'accessibility'              => 'Accessibility',
	'non-discrimination-conduct' => 'Discrimination policy',
);
?>
<!-- wp:html -->
<ul class="mhm-subfooter__links">
<?php foreach ( $mhm_policies as $mhm_slug => $mhm_label ) : ?>
<?php $mhm_url = mhm_page_url( $mhm_slug ); ?>
<?php if ( $mhm_url ) : ?>
<li><a href="<?php echo esc_url( $mhm_url ); ?>"><?php echo esc_html( $mhm_label ); ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
<li>© Mid-Hudson Misfits Roller Derby, Inc.</li>
</ul>
<!-- /wp:html -->
