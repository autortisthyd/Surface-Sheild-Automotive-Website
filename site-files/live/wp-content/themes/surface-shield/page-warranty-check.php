<?php
/**
 * The "warranty-check" page: a customer looks up their own warranty by email
 * or phone, and reference number. Both come from an installation record the studio
 * enters on the warranty desk (/warranty-desk/) once a fitting is done.
 *
 * @package surface-shield
 */

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only lookup, nothing is changed.
$ss_contact   = isset( $_GET['contact'] ) ? sanitize_text_field( wp_unslash( $_GET['contact'] ) ) : '';
$ss_reference = isset( $_GET['reference'] ) ? sanitize_text_field( wp_unslash( $_GET['reference'] ) ) : '';
$ss_asked     = $ss_contact && $ss_reference;
// 20 wrong guesses from one address per 15 minutes: references are sequential,
// so without a limit a known phone number could be tried against all of them.
$ss_limited   = $ss_asked && surface_shield_rate_over( 'lookup', surface_shield_client(), 20 );
$ss_result    = $ss_asked && ! $ss_limited ? surface_shield_warranty_lookup( $ss_contact, $ss_reference ) : null;
if ( $ss_asked && ! $ss_limited && ! $ss_result ) {
	surface_shield_rate_hit( 'lookup', surface_shield_client(), 15 * MINUTE_IN_SECONDS );
}
if ( $ss_asked ) {
	surface_shield_private_page(); // A customer's warranty must never sit in a cache.
}

if ( $ss_result && isset( $_GET['certificate'] ) ) {
	surface_shield_warranty_certificate( $ss_result );
	exit;
}
// phpcs:enable

$ss_contact_page = surface_shield_page_url( 'contact' );

get_header();
?>
<main id="ss-main" class="ss-solo">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="ss-book ss-book--warranty" id="warranty" aria-labelledby="ss-warranty-title">
			<div class="ss-book__intro">
				<h1 id="ss-warranty-title"><?php the_title(); ?></h1>
				<div class="ss-book__lede"><?php the_content(); ?></div>
				<dl class="ss-details ss-details--dark">
					<div><dt><?php esc_html_e( 'Your reference', 'surface-shield' ); ?></dt><dd><?php esc_html_e( 'It is on the invoice from your fitting.', 'surface-shield' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Your email or phone', 'surface-shield' ); ?></dt><dd><?php esc_html_e( 'Either one you booked the fitting with.', 'surface-shield' ); ?></dd></div>
					<?php if ( $ss_contact_page ) : ?>
						<div><dt><?php esc_html_e( 'No match?', 'surface-shield' ); ?></dt><dd><a href="<?php echo esc_url( $ss_contact_page ); ?>"><?php esc_html_e( 'Contact the studio', 'surface-shield' ); ?></a> <?php esc_html_e( 'and we will look it up for you.', 'surface-shield' ); ?></dd></div>
					<?php endif; ?>
				</dl>
			</div>

			<?php if ( $ss_result ) : ?>
				<article class="ss-warranty<?php echo $ss_result['active'] ? '' : ' is-expired'; ?>" style="--accent:<?php echo esc_attr( $ss_result['accent'] ); ?>;--elapsed:<?php echo esc_attr( round( $ss_result['elapsed'], 4 ) ); ?>" aria-labelledby="ss-warranty-product" role="status">
					<p class="ss-warranty__tag"><?php echo esc_html( $ss_result['active'] ? __( 'Covered', 'surface-shield' ) : __( 'Expired', 'surface-shield' ) ); ?></p>
					<h2 class="ss-warranty__name" id="ss-warranty-product"><?php echo esc_html( $ss_result['product'] ); ?></h2>
					<?php if ( $ss_result['series'] ) : ?>
						<p class="ss-class__series"><i></i><?php echo esc_html( $ss_result['series'] ); ?></p>
					<?php endif; ?>
					<?php if ( $ss_result['name'] ) : ?>
						<p class="ss-warranty__owner">
							<?php
							/* translators: %s: customer name */
							echo esc_html( sprintf( __( 'Registered to %s', 'surface-shield' ), $ss_result['name'] ) );
							?>
						</p>
					<?php endif; ?>

					<div class="ss-warranty__term">
						<p class="ss-warranty__left">
							<?php if ( $ss_result['left'] ) : ?>
								<?php foreach ( $ss_result['left'] as $ss_part ) : ?>
									<b><?php echo (int) $ss_part[0]; ?></b> <?php echo esc_html( $ss_part[1] ); ?>
								<?php endforeach; ?>
								<span><?php esc_html_e( 'left', 'surface-shield' ); ?></span>
							<?php else : ?>
								<?php
								/* translators: %s: expiry date */
								echo esc_html( sprintf( __( 'Ended on %s', 'surface-shield' ), $ss_result['expires'] ) );
								?>
							<?php endif; ?>
						</p>
						<span class="ss-warranty__bar" aria-hidden="true"><i></i></span>
						<p class="ss-warranty__ends">
							<span><?php esc_html_e( 'Fitted', 'surface-shield' ); ?> <b><?php echo esc_html( $ss_result['fit_date'] ); ?></b></span>
							<span><?php esc_html_e( 'Covered until', 'surface-shield' ); ?> <b><?php echo esc_html( $ss_result['expires'] ); ?></b></span>
						</p>
					</div>

					<dl class="ss-class__specs">
						<div><dt><?php esc_html_e( 'Warranty', 'surface-shield' ); ?></dt><dd><b><?php echo (int) $ss_result['years']; ?></b> <?php esc_html_e( 'yr', 'surface-shield' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Reference', 'surface-shield' ); ?></dt><dd><b><?php echo esc_html( $ss_result['reference'] ); ?></b></dd></div>
					</dl>

					<p class="ss-warranty__actions">
						<a class="ss-btn" href="<?php echo esc_url( add_query_arg( array( 'contact' => $ss_contact, 'reference' => $ss_reference, 'certificate' => 1 ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Download certificate', 'surface-shield' ); ?></a>
						<a class="ss-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Check another', 'surface-shield' ); ?></a>
					</p>
				</article>
			<?php else : ?>
				<form class="ss-form" method="get" action="<?php the_permalink(); ?>">
					<?php if ( $ss_limited ) : ?>
						<p class="ss-form__status is-invalid" role="status">
							<?php esc_html_e( 'Too many attempts from this connection. Please wait 15 minutes and try again, or contact the studio.', 'surface-shield' ); ?>
						</p>
					<?php elseif ( $ss_asked ) : ?>
						<p class="ss-form__status is-invalid" role="status">
							<?php esc_html_e( 'No warranty matches that email or phone and reference number. Check both against your invoice and try again.', 'surface-shield' ); ?>
						</p>
					<?php endif; ?>
					<p class="ss-field">
						<label for="ss-w-contact"><?php echo esc_html( surface_shield_text( 'form_contact' ) ); ?></label>
						<input id="ss-w-contact" name="contact" type="text" autocomplete="email" value="<?php echo esc_attr( $ss_contact ); ?>" required>
					</p>
					<p class="ss-field">
						<label for="ss-w-reference"><?php echo esc_html( surface_shield_text( 'form_reference' ) ); ?></label>
						<input id="ss-w-reference" name="reference" type="text" autocomplete="off" spellcheck="false" value="<?php echo esc_attr( $ss_reference ); ?>" required>
					</p>
					<p class="ss-form__send">
						<button class="ss-btn ss-btn--lg" type="submit"><?php echo esc_html( surface_shield_text( 'form_check' ) ); ?></button>
					</p>
				</form>
			<?php endif; ?>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
