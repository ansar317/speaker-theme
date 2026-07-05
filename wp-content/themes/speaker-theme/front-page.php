<?php
/**
 * Homepage template: renders the speaker directory.
 */
get_header();

$organizations = sd_get_distinct_organizations();
?>

<main class="sd-page">
	<section class="sd-hero">
		<div class="sd-container">
			<p class="sd-hero__eyebrow">Speaker Directory</p>
			<h1 class="sd-hero__title">Meet Our Speakers</h1>
			<p class="sd-hero__subtitle">Leaders and experts contributing to the conversation.</p>
		</div>
	</section>

	<section class="sd-directory">
		<div class="sd-container">

			<div class="sd-filter-bar">
				<label for="sd-organization-filter" class="sd-filter-bar__label">Filter by Organization</label>
				<select id="sd-organization-filter" class="sd-filter-bar__select">
					<option value="">All Organizations</option>
					<?php foreach ( $organizations as $org ) : ?>
						<option value="<?php echo esc_attr( $org ); ?>"><?php echo esc_html( $org ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div id="sd-speaker-grid-wrapper">
				<?php echo sd_get_speaker_grid_html(); // phpcs:ignore -- already escaped inside ?>
			</div>

		</div>
	</section>
</main>

<!-- Booking modal (hidden by default, opened via JS) -->
<div id="sd-booking-modal" class="sd-modal" aria-hidden="true">
	<div class="sd-modal__backdrop" data-sd-close-modal></div>
	<div class="sd-modal__panel" role="dialog" aria-modal="true" aria-labelledby="sd-modal-title">
		<button type="button" class="sd-modal__close" data-sd-close-modal aria-label="Close">&times;</button>
		<h2 id="sd-modal-title">Book a Meeting with <span id="sd-modal-speaker-name"></span></h2>

		<form id="sd-booking-form" novalidate>
			<input type="hidden" name="speaker_id" id="sd-modal-speaker-id" value="">

			<label for="sd-visitor-name">Your Name</label>
			<input type="text" id="sd-visitor-name" name="visitor_name" required>

			<label for="sd-visitor-email">Your Email</label>
			<input type="email" id="sd-visitor-email" name="visitor_email" required>

			<button type="submit" class="sd-modal__submit">Send Request</button>
			<p id="sd-booking-feedback" class="sd-modal__feedback" role="status"></p>
		</form>
	</div>
</div>

<?php get_footer(); ?>
