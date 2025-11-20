/**
 * DexterSoft Premium Addons Admin JavaScript
 */

(function($) {
	'use strict';

	// Tab switching
	$('.dextersoft-premium-tabs .nav-tab').on('click', function(e) {
		e.preventDefault();
		
		var target = $(this).attr('href');
		
		// Update tabs
		$('.nav-tab').removeClass('nav-tab-active');
		$(this).addClass('nav-tab-active');
		
		// Update content
		$('.tab-content').removeClass('active');
		$(target).addClass('active');
	});

	// Activate license
	$(document).on('click', '.activate-license', function(e) {
		e.preventDefault();
		
		var $button = $(this);
		var addonSlug = $button.data('addon');
		var licenseKey = $button.closest('tr').find('.license-key-input').val();
		
		if (!licenseKey) {
			alert(dextersoftPremium.strings.error);
			return;
		}
		
		$button.addClass('loading').prop('disabled', true);
		
		$.ajax({
			url: dextersoftPremium.ajax_url,
			type: 'POST',
			data: {
				action: 'dextersoft_activate_license',
				nonce: dextersoftPremium.nonce,
				addon_slug: addonSlug,
				license_key: licenseKey
			},
			success: function(response) {
				if (response.success) {
					location.reload();
				} else {
					alert(response.data.message || dextersoftPremium.strings.error);
					$button.removeClass('loading').prop('disabled', false);
				}
			},
			error: function() {
				alert(dextersoftPremium.strings.error);
				$button.removeClass('loading').prop('disabled', false);
			}
		});
	});

	// Deactivate license
	$(document).on('click', '.deactivate-license', function(e) {
		e.preventDefault();
		
		if (!confirm('Are you sure you want to deactivate this license?')) {
			return;
		}
		
		var $button = $(this);
		var addonSlug = $button.data('addon');
		
		$button.addClass('loading').prop('disabled', true);
		
		$.ajax({
			url: dextersoftPremium.ajax_url,
			type: 'POST',
			data: {
				action: 'dextersoft_deactivate_license',
				nonce: dextersoftPremium.nonce,
				addon_slug: addonSlug
			},
			success: function(response) {
				if (response.success) {
					location.reload();
				} else {
					alert(response.data.message || dextersoftPremium.strings.error);
					$button.removeClass('loading').prop('disabled', false);
				}
			},
			error: function() {
				alert(dextersoftPremium.strings.error);
				$button.removeClass('loading').prop('disabled', false);
			}
		});
	});

	// Install addon
	$(document).on('click', '.install-addon', function(e) {
		e.preventDefault();
		
		var $button = $(this);
		var addonSlug = $button.data('addon');
		
		$button.text(dextersoftPremium.strings.installing).addClass('loading').prop('disabled', true);
		
		$.ajax({
			url: dextersoftPremium.ajax_url,
			type: 'POST',
			data: {
				action: 'dextersoft_install_addon',
				nonce: dextersoftPremium.nonce,
				addon_slug: addonSlug
			},
			success: function(response) {
				if (response.success) {
					location.reload();
				} else {
					alert(response.data.message || dextersoftPremium.strings.error);
					$button.text('Install').removeClass('loading').prop('disabled', false);
				}
			},
			error: function() {
				alert(dextersoftPremium.strings.error);
				$button.text('Install').removeClass('loading').prop('disabled', false);
			}
		});
	});

	// Activate addon
	$(document).on('click', '.activate-addon', function(e) {
		e.preventDefault();
		
		var $button = $(this);
		var addonSlug = $button.data('addon');
		
		$button.text(dextersoftPremium.strings.activating).addClass('loading').prop('disabled', true);
		
		$.ajax({
			url: dextersoftPremium.ajax_url,
			type: 'POST',
			data: {
				action: 'dextersoft_activate_addon',
				nonce: dextersoftPremium.nonce,
				addon_slug: addonSlug
			},
			success: function(response) {
				if (response.success) {
					location.reload();
				} else {
					alert(response.data.message || dextersoftPremium.strings.error);
					$button.text('Activate').removeClass('loading').prop('disabled', false);
				}
			},
			error: function() {
				alert(dextersoftPremium.strings.error);
				$button.text('Activate').removeClass('loading').prop('disabled', false);
			}
		});
	});

	// Deactivate addon
	$(document).on('click', '.deactivate-addon', function(e) {
		e.preventDefault();
		
		var $button = $(this);
		var addonSlug = $button.data('addon');
		
		$button.text(dextersoftPremium.strings.deactivating).addClass('loading').prop('disabled', true);
		
		$.ajax({
			url: dextersoftPremium.ajax_url,
			type: 'POST',
			data: {
				action: 'dextersoft_deactivate_addon',
				nonce: dextersoftPremium.nonce,
				addon_slug: addonSlug
			},
			success: function(response) {
				if (response.success) {
					location.reload();
				} else {
					alert(response.data.message || dextersoftPremium.strings.error);
					$button.text('Deactivate').removeClass('loading').prop('disabled', false);
				}
			},
			error: function() {
				alert(dextersoftPremium.strings.error);
				$button.text('Deactivate').removeClass('loading').prop('disabled', false);
			}
		});
	});

})(jQuery);

