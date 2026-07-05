/**
 * Speaker Directory front-end behavior.
 * Vanilla JS, no framework/CDN dependency.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		sdInitOrganizationFilter();
		sdInitBookingModal();
	} );

	/* ---------------------------------------------------------------
	 * Feature A: AJAX organization filter
	 * ------------------------------------------------------------- */
	function sdInitOrganizationFilter() {
		var select = document.getElementById( 'sd-organization-filter' );
		var gridWrapper = document.getElementById( 'sd-speaker-grid-wrapper' );

		if ( ! select || ! gridWrapper ) {
			return;
		}

		select.addEventListener( 'change', function () {
			var organization = select.value;

			gridWrapper.setAttribute( 'aria-busy', 'true' );
			gridWrapper.style.opacity = '0.5';

			var body = new URLSearchParams();
			body.append( 'action', 'sd_filter_speakers' );
			body.append( 'nonce', sdData.filterNonce );
			body.append( 'organization', organization );

			fetch( sdData.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString(),
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( result ) {
					if ( result.success ) {
						gridWrapper.innerHTML = result.data.html;
					}
				} )
				.catch( function () {
					gridWrapper.innerHTML = '<p class="sd-empty">Something went wrong. Please try again.</p>';
				} )
				.finally( function () {
					gridWrapper.removeAttribute( 'aria-busy' );
					gridWrapper.style.opacity = '1';
				} );
		} );
	}

	/* ---------------------------------------------------------------
	 * Feature B: Book a Meeting modal
	 * ------------------------------------------------------------- */
	function sdInitBookingModal() {
		var modal = document.getElementById( 'sd-booking-modal' );
		var form = document.getElementById( 'sd-booking-form' );
		var feedback = document.getElementById( 'sd-booking-feedback' );

		if ( ! modal || ! form ) {
			return;
		}

		// Open modal — delegated, since cards are re-rendered by the AJAX filter
		document.addEventListener( 'click', function ( event ) {
			var trigger = event.target.closest( '.sd-card__book-btn' );
			if ( ! trigger ) {
				return;
			}
			document.getElementById( 'sd-modal-speaker-id' ).value = trigger.dataset.speakerId;
			document.getElementById( 'sd-modal-speaker-name' ).textContent = trigger.dataset.speakerName;
			feedback.textContent = '';
			feedback.className = 'sd-modal__feedback';
			modal.classList.add( 'is-open' );
			modal.setAttribute( 'aria-hidden', 'false' );
		} );

		// Close modal
		document.addEventListener( 'click', function ( event ) {
			if ( event.target.hasAttribute( 'data-sd-close-modal' ) ) {
				modal.classList.remove( 'is-open' );
				modal.setAttribute( 'aria-hidden', 'true' );
			}
		} );

		// Submit booking
		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			var speakerId = document.getElementById( 'sd-modal-speaker-id' ).value;
			var name = document.getElementById( 'sd-visitor-name' ).value.trim();
			var email = document.getElementById( 'sd-visitor-email' ).value.trim();

			if ( ! name || ! email ) {
				sdShowFeedback( feedback, 'Please fill in both fields.', false );
				return;
			}

			var body = new URLSearchParams();
			body.append( 'action', 'sd_submit_booking' );
			body.append( 'nonce', sdData.bookingNonce );
			body.append( 'speaker_id', speakerId );
			body.append( 'visitor_name', name );
			body.append( 'visitor_email', email );

			fetch( sdData.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString(),
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( result ) {
					if ( result.success ) {
						sdShowFeedback( feedback, result.data.message, true );
						form.reset();
					} else {
						sdShowFeedback( feedback, result.data.message || 'Please check your details.', false );
					}
				} )
				.catch( function () {
					sdShowFeedback( feedback, 'Network error. Please try again.', false );
				} );
		} );
	}

	function sdShowFeedback( el, message, success ) {
		el.textContent = message;
		el.className = 'sd-modal__feedback ' + ( success ? 'is-success' : 'is-error' );
	}
} )();
