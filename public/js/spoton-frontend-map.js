/**
 * SpotOn Visualisation - Frontend Map Display JavaScript
 * 
 * PURPOSE: Handles map display and interaction for individual location pages on the
 * public-facing website. This file is exclusively for frontend/visitor functionality.
 * 
 * ENQUEUED VIA: wp_enqueue_scripts hook - Only loads on frontend when needed
 * 
 * FUNCTIONALITY:
 * - Display interactive maps for single location pages
 * - Custom marker icon rendering from uploaded assets
 * - Tab-switching functionality between map and info sections
 * - Responsive map handling for different screen sizes
 * - Popup creation with location details
 * - Frontend-optimized user interactions
 * 
 * WHY SEPARATE: This file is optimized for public website visitors and contains
 * only display/interaction code. It's separated from admin functionality to:
 * 1. Ensure optimal loading performance for website visitors
 * 2. Prevent loading of admin-related code on public pages
 * 3. Allow for frontend-specific optimizations and caching
 * 4. Maintain clean separation of concerns (admin vs. public functionality)
 * 
 * DEPENDENCIES: jQuery, Leaflet.js
 * 
 * @package SpotOn-Visualisation
 * @subpackage Frontend
 * @since 1.0.0
 * @author q21 <dpohl@q21.de>
 */

(function($) {
    'use strict';

    /**
     * Frontend Map Manager Class
     */
    class SpotOnFrontendMap {
        constructor() {
            this.maps = new Map();
            this.init();
        }

        /**
         * Initialize the map functionality
         */
        init() {
            this.bindEvents();
            this.initializeMaps();
        }

        /**
         * Bind event handlers
         */
        bindEvents() {
            // Tab switching functionality
            $(document).on('click', '.spoton-tab-button', this.handleTabSwitch.bind(this));
            
            // Window resize handler for map resizing
            $(window).on('resize', this.handleWindowResize.bind(this));
        }

        /**
         * Initialize all maps on the page
         */
        initializeMaps() {
            $('.spoton-meta-data-section').each((index, section) => {
                const $mapContainer = $(section).find('#spoton-frontend-map');
                if ($mapContainer.length > 0) {
                    this.createMap($mapContainer);
                }
            });
        }

        /**
         * Create and configure a map instance
         * 
         * @param {jQuery} $container The map container element
         */
        createMap($container) {
            const mapId = $container.attr('id');
            const mapConfigData = $container.data('map-config');

            if (!mapConfigData) {
                console.error('No map configuration found for:', mapId);
                return;
            }

            try {
                // Create the map
                const map = L.map(mapId).setView([
                    mapConfigData.latitude,
                    mapConfigData.longitude
                ], 15);

                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);

                // Remove attribution prefix
                map.attributionControl.setPrefix(false);

                // Create marker with custom icon if available
                this.addMarkerToMap(map, mapConfigData);

                // Store map instance
                this.maps.set(mapId, map);

            } catch (error) {
                console.error('Error creating map:', error);
                $container.html('<p class="spoton-map-error">Map could not be loaded.</p>');
            }
        }

        /**
         * Add marker to map with custom icon if available
         * 
         * @param {L.Map} map The Leaflet map instance
         * @param {Object} config Map configuration data
         */
        addMarkerToMap(map, config) {
            const markerOptions = {};

            // Create custom icon if available
            if (config.hasCustomIcon && config.iconUrl) {
                try {
                    const customIcon = L.icon({
                        iconUrl: config.iconUrl,
                        iconSize: [32, 32],
                        iconAnchor: [16, 32],
                        popupAnchor: [0, -32],
                        className: 'spoton-custom-marker-icon'
                    });
                    markerOptions.icon = customIcon;
                } catch (error) {
                    console.warn('Could not create custom icon, using default:', error);
                }
            }

            // Add marker to map
            const marker = L.marker([config.latitude, config.longitude], markerOptions)
                .addTo(map);

            // Add popup if location name is available
            if (config.locationName) {
                marker.bindPopup(
                    `<strong>${this.escapeHtml(config.locationName)}</strong>`,
                    {
                        closeButton: true,
                        autoClose: false
                    }
                );
            }

            return marker;
        }

        /**
         * Handle tab switching
         * 
         * @param {Event} event The click event
         */
        handleTabSwitch(event) {
            event.preventDefault();
            
            const $button = $(event.currentTarget);
            const $container = $button.closest('.spoton-meta-container');
            const targetTab = $button.data('tab');

            // Update active tab button
            $container.find('.spoton-tab-button').removeClass('active');
            $button.addClass('active');

            // Update active tab content
            $container.find('.spoton-tab-content').removeClass('active');
            $container.find('#spoton-' + targetTab + '-tab').addClass('active');

            // If switching to map tab, invalidate map size
            if (targetTab === 'map') {
                setTimeout(() => {
                    const $mapContainer = $container.find('#spoton-frontend-map');
                    const mapId = $mapContainer.attr('id');
                    const mapInstance = this.maps.get(mapId);
                    
                    if (mapInstance) {
                        mapInstance.invalidateSize();
                    }
                }, 100);
            }
        }

        /**
         * Handle window resize events
         */
        handleWindowResize() {
            // Debounce resize events
            clearTimeout(this.resizeTimeout);
            this.resizeTimeout = setTimeout(() => {
                this.maps.forEach((map) => {
                    map.invalidateSize();
                });
            }, 250);
        }

        /**
         * Escape HTML to prevent XSS
         * 
         * @param {string} text Text to escape
         * @returns {string} Escaped text
         */
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        /**
         * Destroy all map instances (cleanup)
         */
        destroy() {
            this.maps.forEach((map, mapId) => {
                try {
                    map.remove();
                } catch (error) {
                    console.warn('Error removing map:', mapId, error);
                }
            });
            this.maps.clear();
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        // Only initialize if we have map containers
        if ($('#spoton-frontend-map').length > 0) {
            window.spotOnFrontendMap = new SpotOnFrontendMap();
        }
    });

    // Cleanup on page unload
    $(window).on('beforeunload', function() {
        if (window.spotOnFrontendMap) {
            window.spotOnFrontendMap.destroy();
        }
    });

})(jQuery);