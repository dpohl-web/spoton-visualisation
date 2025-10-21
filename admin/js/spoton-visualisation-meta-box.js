/**
 * JavaScript for SpotOn Meta Box - Based on proven admin.js solution
 * 
 * @package SpotOn Visualisation
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * SpotOn Meta Box Class with integrated address and map functionality
     * 
     * @class SpotOnMetaBox
     * @since 1.0.0
     */
    class SpotOnMetaBox {
        
        constructor() {
            this.mediaUploader = null;
            this.marker = null;
            this.map = null;
            this.init();
        }

        /**
         * Initialize all functionality
         * 
         * @since 1.0.0
         * @return {void}
         */
        init() {
            console.log('SpotOn Meta Box initializing...');
            this.bindEvents();
            
            // Initialize map if container exists
            if ($('#spoton-maplocation').length) {
                this.spotonInitMap();
                this.setEventsForMap();
            }
        }

        /**
         * Bind all event handlers
         * 
         * @since 1.0.0
         * @return {void}
         */
        bindEvents() {
            // Address-based marker setting (from your admin.js)
            $(document).on('click', '#spoton-refresh-map', this.handleAddressToMarker.bind(this));
            
            // Marker icon handlers
            $(document).on('click', '#spoton-upload-marker-icon', this.handleMarkerUpload.bind(this));
            $(document).on('click', '#spoton-remove-marker-icon', this.handleMarkerRemove.bind(this));
        }

        /**
         * Initialize map - Adapted from your spotonInitMap function
         * 
         * @since 1.0.0
         * @return {void}
         */
        spotonInitMap() {
            if (this.map) {
                this.map.remove();
            }

            var latitude = $('#spoton_latitude').val();
            var longitude = $('#spoton_longitude').val();
            
            var curLocation = [0, 0];

            if (latitude !== '' && longitude !== '') {
                curLocation = [latitude, longitude];
            } else {
                curLocation = [51.54355938420332, 9.911041259765625]; // Default Germany center
            }

            this.map = L.map('spoton-maplocation').setView(curLocation, 15);

            $('#spoton_latitude').val(curLocation[0]);
            $('#spoton_longitude').val(curLocation[1]);

            L.tileLayer('https://{s}.tile.osm.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
            }).addTo(this.map);

            this.map.attributionControl.setPrefix(false);

            this.marker = new L.marker(curLocation, {
                draggable: 'true',
            });

            this.map.addLayer(this.marker);

            console.log('Meta box map initialized');
        }

        /**
         * Set events for map interaction - Adapted from your setEventsForMap function
         * 
         * @since 1.0.0
         * @return {void}
         */
        setEventsForMap() {
            // Marker drag event (from your admin.js)
            this.marker.on('dragend', (event) => {
                var position = this.marker.getLatLng();
                this.marker
                    .setLatLng(position, {
                        draggable: 'true',
                    })
                    .bindPopup(position)
                    .update();
                $('#spoton_latitude').val(position.lat);
                $('#spoton_longitude').val(position.lng).keyup();
            });

            // Coordinate input change events (from your admin.js)
            $('#spoton_latitude, #spoton_longitude').change(() => {
                var newLatLng = new L.LatLng(
                    $('#spoton_latitude').val(), 
                    $('#spoton_longitude').val()
                );
                
                this.marker
                    .setLatLng(newLatLng, {
                        draggable: 'true',
                    })
                    .bindPopup(newLatLng)
                    .update();
                
                this.map.setView(newLatLng, this.map.getZoom(), {
                    animate: true,
                    pan: {
                        duration: 1,
                    },
                });
            });
        }

        /**
         * Handle address to marker conversion - Adapted from your admin.js
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleAddressToMarker(event) {
            event.preventDefault();

            // Get address from input fields (same logic as your admin.js)
            var addressLine1 = $('#spoton_address_line1').val();
            var addressLine2 = $('#spoton_address_line2').val();

            if (addressLine1 === '' || addressLine2 === '') {
                alert('Please fill all address fields');
                return;
            }

            // Disable button during request
            $(event.target).text('Searching...').prop('disabled', true);

            // Geocoding API call (same as your admin.js)
            var address = 'https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&q=' +
                encodeURIComponent(addressLine1 + ' ' + addressLine2);

            $.get(address)
                .done((data) => {
                    if (!(data instanceof Array) || !(data.length)) {
                        alert('Unfortunately, no marker can be set for this address. Please check your address, or drag the marker manually to the correct position.');
                        return;
                    }

                    // Update coordinates (same as your admin.js)
                    $('#spoton_latitude').val(data[0].lat);
                    $('#spoton_longitude').val(data[0].lon).change();

                    console.log('Address geocoded successfully:', data[0]);
                })
                .fail((error) => {
                    alert('Error geocoding address: ' + error);
                    console.error('Geocoding error:', error);
                })
                .always(() => {
                    // Re-enable button
                    $(event.target).text('Set Marker from Address').prop('disabled', false);
                });
        }

        /**
         * Handle marker icon upload
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleMarkerUpload(event) {
            event.preventDefault();

            if (this.mediaUploader) {
                this.mediaUploader.open();
                return;
            }

            // Check if wp.media is available
            if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
                alert('WordPress Media Library is not loaded');
                return;
            }

            this.mediaUploader = wp.media({
                title: 'Select Marker Icon',
                button: {
                    text: 'Use this image'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            this.mediaUploader.on('select', () => {
                const attachment = this.mediaUploader.state().get('selection').first().toJSON();
                $('#spoton-marker-icon-id').val(attachment.id);
                
                // Enhanced image URL selection with fallback logic
                const imageUrl = this.getAttachmentImageUrl(attachment);
                
                $('.spoton-marker-preview').html('<img src="' + imageUrl + '" class="spoton-marker-preview-image" alt="">');
                $('#spoton-remove-marker-icon').show();
            });

            

            this.mediaUploader.open();
        }

        /**
         * Handle marker icon removal
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleMarkerRemove(event) {
            event.preventDefault();
            $('#spoton-marker-icon-id').val('');
            $('.spoton-marker-preview').html('<div class="spoton-no-marker"><p>No custom marker selected</p></div>');
            $(event.target).hide();
        }

        /**
         * Get best available image URL with fallback logic
         * 
         * @since 1.0.0
         * @param {Object} attachment WordPress media attachment object
         * @return {string} Best available image URL
         */
        getAttachmentImageUrl(attachment) {
            // Preferred size order: thumbnail -> medium -> medium_large -> large -> full
            const preferredSizes = ['thumbnail', 'medium', 'medium_large', 'large', 'full'];
            
            // Check if sizes object exists
            if (!attachment.sizes || typeof attachment.sizes !== 'object') {
                console.warn('No sizes available, using full URL:', attachment.url);
                return attachment.url; // Fallback to full URL
            }
            
            // Try each preferred size in order
            for (const size of preferredSizes) {
                if (attachment.sizes[size] && attachment.sizes[size].url) {
                    console.log('Using image size:', size, 'URL:', attachment.sizes[size].url);
                    return attachment.sizes[size].url;
                }
            }
            
            // If no sizes are available, use the main URL
            console.warn('No standard sizes available, using main URL:', attachment.url);
            return attachment.url;
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        if ($('.spoton-universal-meta-container').length > 0) {
            console.log('Initializing SpotOn Meta Box');
            new SpotOnMetaBox();
        }
    });

})(jQuery);
