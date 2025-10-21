/**
 * SpotOn Visualisation - Admin Area JavaScript
 * 
 * PURPOSE: Handles all administrative functionality for the SpotOn Visualisation plugin
 * within the WordPress admin dashboard. This file is exclusively for backend/admin use.
 * 
 * ENQUEUED VIA: admin_enqueue_scripts hook - Only loads in WordPress admin area
 * 
 * FUNCTIONALITY:
 * - Interactive map editor for Location CPT in admin post editor
 * - Drag & drop marker functionality for coordinate input
 * - Address geocoding via Nominatim API for automatic coordinate detection
 * - SlimSelect integration for enhanced dropdown functionality
 * - Marker logo upload and management for Location CPT
 * - Universal meta box functionality for other post types
 * - Admin-specific UI interactions (tabs, form validation, etc.)
 * 
 * WHY SEPARATE: This file contains admin-only code that should never load on the frontend
 * for security and performance reasons. It includes WordPress admin APIs, media uploader
 * integration, and admin-specific styling that would be unnecessary overhead for visitors.
 * 
 * DEPENDENCIES: jQuery, WordPress Media Library, Leaflet.js, SlimSelect, WordPress i18n
 * 
 * @package SpotOn-Visualisation
 * @subpackage Admin
 * @since 1.0.0
 * @author q21 <dpohl@q21.de>
 */

(function ($) {
    'use strict';

    /**
     * All of the code for your admin-facing JavaScript source should reside in
     * this file.
     * 
     * Note: It has been assumed you will write jQuery code here, so the $
     * function reference has been prepared for usage within the scope of this
     * function.
     * 
     * This enables you to define handlers, for when the DOM is ready:
     * 
     * $(function() {
     * 
     * });
     * 
     * When the window is loaded: $( window ).load(function() {
     * 
     * });
     * 
     * ...and/or other possibilities.
     * 
     * Ideally, it is not considered best practise to attach more than a single
     * DOM-ready or window-load handler for a particular page. Although scripts
     * in the WordPress core, Plugins and Themes may be practising this, we
     * should strive to set a better example in our own work.
     */
    const { __, _x, _n, sprintf } = wp.i18n;

    $(function () {
        var marker;
        var map;
        if ($('#spoton-address-meta-box').length) {
            spotonInitMap();
            setEventsForMap();
            $('#spoton-select-org-address-id').on('change', function () {
                var selectedElementValue = $("#spoton-select-org-address-id option:selected").val();
                if (selectedElementValue === '') {

                    if (map && map.remove) {
                        map.off();
                        map.remove();
                    }
                    $('#spoton-address-meta-box').removeClass('displaynone');
                    spotonInitMap();

                } else {
                    $('#spoton-address-meta-box').addClass('displaynone');
                }
            });
        }

        if ($('#spoton_spoton_organisation').length) {
            new SlimSelect({
                select: '#spoton_spoton_organisation',
            });
        }

        if ($('.spoton-desc-button-wrapper').length) {
            $('.spoton-desc-button').on('click', function (event) {
                $(this).next('.spoton-desc-container').slideToggle();
            });
        }

        if ($('#spoton_custom_address_line1').length) {

            //			spotonInitMap();

            $('#spoton-refresh-map').on('click', function (event) {
                // get the address in the inputs
                var addressLine1 = $('#spoton_custom_address_line1').val();
                var addressLine2 = $('#spoton_custom_address_line2').val();

                if (addressLine1 === '' || addressLine2 === '') {
                    alert('Please fill all address fields');
                    return;
                }

                // get the longitude and langtitute from api
                var address = 'https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&q=' +
                    addressLine1 +
                    ' ' +
                    addressLine2;

                var jqxhr = $.get(address)
                    .done(function (data) {
                        if (!(data instanceof Array) || !(data.length)) {
                            alert(__('Unfortunately, no marker can be set for this address. Please check your address, or drag the marker manually to the correct position.', 'spoton'));
                            return;
                        }
                        $('#spoton_custom_address_latitude').val(data[0].lat);
                        $('#spoton_custom_address_longitude').val(data[0].lon).change();
                    })
                    .fail(function (error) {
                        alert('lont get error', error);
                    })
                    .always(function (data) {
                        console.log('lont get always', data);
                    });
            });

        }

        if ($('#spoton-posts').length) {
            new SlimSelect({
                select: '#spoton-posts',
            });
        }


        function spotonInitMap() {
            if (map) {
                map.remove();
            }
            var latitude = $('#spoton_custom_address_latitude').val();
            var longitude = $('#spoton_custom_address_longitude').val();
            // use below if you want to specify the path for leaflet's images
            // L.Icon.Default.imagePath =
            // '@Url.Content("~/Content/img/leaflet")';
            var curLocation = [0, 0];
            // use below if you have a model
            // var curLocation = [@Model.Location.Latitude,
            // @Model.Location.Longitude];

            if (latitude !== '' && longitude !== '') {
                curLocation = [latitude, longitude];
            } else {
                curLocation = [51.54355938420332, 9.911041259765625];
            }

            map = L.map('spoton-maplocation').setView(curLocation, 15);

            $('#spoton_custom_address_latitude').val(curLocation[0]);
            $('#spoton_custom_address_longitude').val(curLocation[1]);

            L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors',
            }).addTo(map);

            map.attributionControl.setPrefix(false);

            marker = new L.marker(curLocation, {
                draggable: 'true',
            });

            map.addLayer(marker);

            console.log('selectize init map data');

        }

        function setEventsForMap() {
            marker.on('dragend', function (event) {
                var position = marker.getLatLng();
                marker
                    .setLatLng(position, {
                        draggable: 'true',
                    })
                    .bindPopup(position)
                    .update();
                $('#spoton_custom_address_latitude').val(position.lat);
                $('#spoton_custom_address_longitude').val(position.lng).keyup();
            });

            $('#spoton_custom_address_latitude, #spoton_custom_address_longitude').change(function () {
                var position = [
                    parseInt($('#spoton_custom_address_latitude').val()),
                    parseInt($('#spoton_custom_address_longitude').val()),
                ];
                var newLatLng = new L.LatLng($('#spoton_custom_address_latitude').val(), $('#spoton_custom_address_longitude').val());
                marker
                    .setLatLng(newLatLng, {
                        draggable: 'true',
                    })
                    .bindPopup(newLatLng)
                    .update();
                map.setView(newLatLng, map.getZoom(), {
                    animate: true,
                    pan: {
                        duration: 1,
                    },
                });
            });
        }

        /**
     * Marker Logo Admin Class
     */
        class MarkerLogoAdmin {
            constructor() {
                this.init();
            }

            /**
             * Initialize the admin functionality
             */
            init() {
                this.bindEvents();
            }

            /**
             * Bind event handlers
             */
            bindEvents() {
                $(document).on('click', '#spoton-upload-marker-logo', this.handleLogoUpload.bind(this));
                $(document).on('click', '#spoton-remove-marker-logo', this.handleLogoRemoval.bind(this));
            }

            /**
             * Handle logo upload
             * 
             * @param {Event} event The click event
             */
            handleLogoUpload(event) {
                event.preventDefault();

                const mediaUploader = wp.media({
                    title: customScriptVars.selectLogoTitle,
                    button: {
                        text: customScriptVars.useLogoButton
                    },
                    multiple: false,
                    library: {
                        type: 'image'
                    }
                });

                mediaUploader.on('select', () => {
                    const attachment = mediaUploader.state().get('selection').first().toJSON();
                    this.setLogo(attachment);
                });

                mediaUploader.open();
            }

            /**
             * Handle logo removal
             * 
             * @param {Event} event The click event
             */
            handleLogoRemoval(event) {
                event.preventDefault();
                this.removeLogo();
            }

            /**
             * Set the selected logo
             * 
             * @param {Object} attachment The media attachment object
             */
            setLogo(attachment) {
                const $preview = $('#spoton-marker-logo-preview');
                const $logoId = $('#spoton-marker-logo-id');
                const $removeButton = $('#spoton-remove-marker-logo');
                const $useLogoCheckbox = $('#spoton-use-marker-logo');

                // Update hidden input
                $logoId.val(attachment.id);

                // Update preview image
                $preview.attr('src', attachment.url)
                    .attr('alt', attachment.alt || '')
                    .show();

                // Show remove button
                $removeButton.show();

                // Auto-check the "use logo" checkbox
                $useLogoCheckbox.prop('checked', true);

                // Trigger change event for other scripts
                $logoId.trigger('change');
            }

            /**
             * Remove the current logo
             */
            removeLogo() {
                const $preview = $('#spoton-marker-logo-preview');
                const $logoId = $('#spoton-marker-logo-id');
                const $removeButton = $('#spoton-remove-marker-logo');

                // Clear hidden input
                $logoId.val('');

                // Hide preview image
                $preview.attr('src', '').hide();

                // Hide remove button
                $removeButton.hide();

                // Trigger change event for other scripts
                $logoId.trigger('change');
            }
        }

        // Initialize when document is ready
        $(document).ready(function () {
            new MarkerLogoAdmin();
        });








    });
})(jQuery);
