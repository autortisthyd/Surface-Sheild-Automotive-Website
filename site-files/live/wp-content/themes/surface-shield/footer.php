<?php
/**
 * Footer: brand close, films, studio links, contact details, legal.
 *
 * @package surface-shield
 */

$ss_brand   = surface_shield_brand();
$ss_privacy = get_privacy_policy_url() ? get_privacy_policy_url() : surface_shield_page_url( 'privacy-policy' );
$ss_terms   = surface_shield_page_url( 'terms-and-conditions' );

// The links are named by the pages themselves, so renaming a page renames them.
$ss_privacy_name = get_privacy_policy_url() ? get_the_title( (int) get_option( 'wp_page_for_privacy_policy' ) ) : __( 'Privacy Policy', 'surface-shield' );
$ss_terms_page   = get_page_by_path( 'terms-and-conditions' );
$ss_terms_name   = $ss_terms_page ? get_the_title( $ss_terms_page ) : __( 'Terms and Conditions', 'surface-shield' );
$ss_studio  = surface_shield_studio();

// Product columns: each catalogue links to its own page, anchored at the product.
$ss_ranges = array(
	array( surface_shield_text( 'foot_films' ), surface_shield_page_url( 'car-ppf-variants' ), surface_shield_products() ),
	array( surface_shield_text( 'foot_coatings' ), surface_shield_page_url( 'surface-protection-coatings' ), surface_shield_coatings() ),
);

// Studio column: only the pages that exist.
$ss_links = array( array( surface_shield_text( 'book_cta' ), surface_shield_book_url() ) );
foreach ( array(
	'aftercare'      => __( 'Aftercare', 'surface-shield' ),
	'blog'           => __( 'Blog', 'surface-shield' ),
	'faq'            => __( 'FAQ', 'surface-shield' ),
	'contact'        => __( 'Contact', 'surface-shield' ),
	'warranty-check' => __( 'Check your warranty', 'surface-shield' ),
) as $ss_slug => $ss_label ) {
	$ss_url = surface_shield_page_url( $ss_slug );
	if ( $ss_url ) {
		$ss_links[] = array( $ss_label, $ss_url );
	}
}
?>
<footer class="ss-foot">
	<div class="ss-foot__grid">
		<div class="ss-foot__lead">
			<p class="ss-foot__line"><?php echo esc_html( surface_shield_text( 'foot_line' ) ); ?></p>
			<a class="ss-btn ss-btn--lg" href="<?php echo esc_url( surface_shield_book_url() ); ?>"><?php echo esc_html( surface_shield_text( 'book_cta' ) ); ?></a>
		</div>

		<?php foreach ( $ss_ranges as $ss_i => $ss_range ) : ?>
			<?php if ( $ss_range[1] ) : ?>
				<nav class="ss-foot__col" aria-labelledby="ss-foot-<?php echo (int) $ss_i; ?>">
					<h2 id="ss-foot-<?php echo (int) $ss_i; ?>"><a href="<?php echo esc_url( $ss_range[1] ); ?>"><?php echo esc_html( $ss_range[0] ); ?></a></h2>
					<ul>
						<?php foreach ( $ss_range[2] as $ss_p ) : ?>
							<li><a href="<?php echo esc_url( $ss_range[1] ); ?>#ss-<?php echo esc_attr( $ss_p['id'] ); ?>"><?php echo esc_html( ucwords( strtolower( $ss_brand ) ) . ' ' . surface_shield_label( $ss_p ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		<?php endforeach; ?>

		<nav class="ss-foot__col" aria-labelledby="ss-foot-studio">
			<h2 id="ss-foot-studio"><?php echo esc_html( surface_shield_text( 'foot_studio' ) ); ?></h2>
			<ul>
				<?php foreach ( $ss_links as $ss_link ) : ?>
					<li><a href="<?php echo esc_url( $ss_link[1] ); ?>"><?php echo esc_html( $ss_link[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<?php if ( $ss_studio ) : // Only once the studio has filled in its details. ?>
			<div class="ss-foot__col">
				<h2><?php echo esc_html( surface_shield_text( 'foot_visit' ) ); ?></h2>
				<?php surface_shield_studio_details( 'ss-details--dark' ); ?>
			</div>
		<?php endif; ?>
	</div>

	<p class="ss-foot__word" aria-hidden="true" style="--len:<?php echo (int) max( 8, mb_strlen( $ss_brand ) ); ?>"><?php echo esc_html( $ss_brand ); ?></p>

	<div class="ss-foot__base">
		<small>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $ss_brand ); ?></small>
		<ul>
			<?php if ( $ss_privacy ) : ?>
				<li><a href="<?php echo esc_url( $ss_privacy ); ?>"><?php echo esc_html( $ss_privacy_name ); ?></a></li>
			<?php endif; ?>
			<?php if ( $ss_terms ) : ?>
				<li><a href="<?php echo esc_url( $ss_terms ); ?>"><?php echo esc_html( $ss_terms_name ); ?></a></li>
			<?php endif; ?>
		</ul>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
