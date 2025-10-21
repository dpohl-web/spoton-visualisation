/**
 * Unified JavaScript for SpotOn Map Shortcodes
 * Supports both spoton_locations_map and spoton_post_type_map with synchronized filtering
 * 
 * @package SpotOn Visualisation
 * @since 1.0.0
 */

(function($) {
    'use strict';

    // Configure Leaflet default icons if available
    if (typeof L !== 'undefined') {
        delete L.Icon.Default.prototype._getIconUrl;
        L.Icon.Default.mergeOptions({
            iconRetinaUrl: 'wp-content/plugins/spoton-visualisation/public/css/images/marker-icon.png',
            iconUrl: 'wp-content/plugins/spoton-visualisation/public/css/images/marker-icon.png',
            shadowUrl: 'wp-content/plugins/spoton-visualisation/public/css/images/marker-shadow.png',
        });
    }

    /**
     * Unified SpotOn Maps Class with synchronized filtering
     * 
     * @class SpotOnMaps
     * @since 1.0.0
     */
    class SpotOnMaps {
        
        constructor() {
            this.maps = new Map();
            this.allLocations = [];
            this.filteredLocations = [];
            this.markers = [];
            this.badgeMarkers = [];
            this.currentMapConfig = null;
            this.init();
        }

        /**
         * Initialize the map functionality
         * 
         * @since 1.0.0
         * @return {void}
         */
        init() {
            // Check if Leaflet is available
            if (typeof L === 'undefined') {
                console.error('Leaflet library is not loaded');
                return;
            }

            this.bindEvents();
            this.initializeMaps();
        }

        /**
         * Bind event handlers
         * 
         * @since 1.0.0
         * @return {void}
         */
        bindEvents() {
            // Search functionality
            $(document).on('input', '#spoton-location-search', this.handleSearch.bind(this));
            
            // Category filter
            $(document).on('change', '#spoton-category-select', this.handleCategoryFilter.bind(this));
            
            // Zoom to marker
            $(document).on('click', '.spoton-zoom-to-marker', this.handleZoomToMarker.bind(this));
            
            // Window resize
            $(window).on('resize', this.handleWindowResize.bind(this));
        }

        /**
         * Initialize all maps on the page
         * 
         * @since 1.0.0
         * @return {void}
         */
        initializeMaps() {
            $('.spoton-locations-map').each((index, element) => {
                this.createMap($(element));
            });
        }

        /**
         * Create and configure a map instance
         * 
         * @since 1.0.0
         * @param {jQuery} $container The map container element
         * @return {void}
         */
        createMap($container) {
            const mapId = $container.attr('id');
            const mapConfigData = $container.data('map-config');

            if (!mapConfigData || !mapConfigData.locations) {
                console.error('No map configuration found for:', mapId);
                $container.html('<p>' + (spotonMapShortcode?.mapLoadError || 'Map could not be loaded.') + '</p>');
                return;
            }

            try {
                // Create map
                const map = L.map(mapId).setView([
                    mapConfigData.center.lat,
                    mapConfigData.center.lng
                ], mapConfigData.zoom);

                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);

                // Store data
                this.allLocations = mapConfigData.locations;
                this.filteredLocations = [...this.allLocations];
                this.currentMapConfig = mapConfigData;

                // Add markers
                this.addMarkersToMap(map);

                // Fit map to markers
                if (this.markers.length > 0) {
                    const group = new L.featureGroup(this.markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }

                // Store map instance
                this.maps.set(mapId, map);

                // WICHTIG: Initial alle Liste-Items als sichtbar markieren
                this.initializeLocationListVisibility();

                console.log('Map created with', this.allLocations.length, 'locations/posts');

            } catch (error) {
                console.error('Error creating map:', error);
                $container.html('<p>' + (spotonMapShortcode?.mapLoadError || 'Map could not be loaded.') + '</p>');
            }
        }

        /**
         * Initialize location list visibility - make all items visible by default
         * 
         * @since 1.0.0
         * @return {void}
         */
        initializeLocationListVisibility() {
            $('.spoton-location-card').each((index, element) => {
                const $item = $(element);
                $item.addClass('spoton-visible').show();
            });
            
            // Aktualisiere den Counter
            $('#spoton-locations-count').text(this.allLocations.length);
            
            console.log('Initialized', this.allLocations.length, 'location cards as visible');
        }

        /**
         * Add markers to map with badge support for location maps
         * 
         * @since 1.0.0
         * @param {Object} map Leaflet map instance
         * @return {void}
         */
        addMarkersToMap(map) {
            // Clear existing markers and their badges
            this.markers.forEach(marker => map.removeLayer(marker));
            this.badgeMarkers.forEach(badgeMarker => map.removeLayer(badgeMarker));
            this.markers = [];
            this.badgeMarkers = [];

            this.filteredLocations.forEach(location => {
                const marker = this.createMarker(location, map);
                if (marker) {
                    this.markers.push(marker);
                }
            });
        }

        /**
         * Create individual marker with conditional badge support
         * 
         * @since 1.0.0
         * @param {Object} location Location/post data object
         * @param {Object} map Leaflet map instance
         * @return {Object|null} Leaflet marker instance or null
         */
        createMarker(location, map) {
            const markerOptions = {};

            // Custom icon if available
            if (location.hasCustomIcon && location.iconUrl) {
                try {
                    const customIcon = L.icon({
                        iconUrl: location.iconUrl,
                        iconSize: [32, 32],
                        iconAnchor: [16, 32],
                        popupAnchor: [0, -32]
                    });
                    markerOptions.icon = customIcon;
                } catch (error) {
                    console.warn('Custom icon failed:', error);
                }
            }

            // Create main marker
            const marker = L.marker([location.lat, location.lng], markerOptions).addTo(map);

            // Add post count badge only for location maps with post counts
            if (this.currentMapConfig.mapType === 'locations' && 
                location.postsCount && 
                location.postsCount > 0) {
                this.createPostCountBadge(location, map, marker);
            }

            // Create popup content
            const popupContent = this.createPopupContent(location);
            marker.bindPopup(popupContent, {
                maxWidth: 300,
                closeButton: true
            });

            // Store location ID on marker
            marker.locationId = location.id;

            return marker;
        }

        /**
         * Create post count badge for location markers
         * 
         * @since 1.0.0
         * @param {Object} location Location data object
         * @param {Object} map Leaflet map instance
         * @param {Object} marker Main location marker
         * @return {void}
         */
        createPostCountBadge(location, map, marker) {
            const badgeIcon = L.divIcon({
                className: 'spoton-marker-badge',
                html: `<div class="spoton-badge-content">${location.postsCount}</div>`,
                iconSize: [20, 20],
                iconAnchor: [-5, -5],
                popupAnchor: [0, 0]
            });

            const markerLatLng = marker.getLatLng();
            const badgeLatLng = [
                markerLatLng.lat + 0.0005,
                markerLatLng.lng + 0.0005
            ];

            const badgeMarker = L.marker(badgeLatLng, { 
                icon: badgeIcon,
                interactive: false,
                zIndexOffset: 1000
            }).addTo(map);

            this.badgeMarkers.push(badgeMarker);
            marker.badgeMarker = badgeMarker;
        }

        /**
         * Create popup content with conditional post count display
         * 
         * @since 1.0.0
         * @param {Object} location Location/post data object
         * @return {string} HTML content for popup
         */
        createPopupContent(location) {
            const postsString = this.currentMapConfig.postsString || 'Posts';
            
            let content = `<div class="spoton-marker-popup">`;
            content += `<h4><a href="${location.url}" target="_blank">${location.title}</a></h4>`;
            
            // Address information for locations
            if (location.address && location.address.name) {
                content += `<p><strong>${location.address.name}</strong></p>`;
            }
            
            if (location.address && location.address.line1) {
                content += `<p>${location.address.line1}</p>`;
            }
            
            if (location.address && location.address.line2) {
                content += `<p>${location.address.line2}</p>`;
            }

            // Excerpt for post types
            if (location.excerpt) {
                content += `<p class="spoton-post-excerpt">${location.excerpt}</p>`;
            }

            // Post type information for post type maps
            if (this.currentMapConfig.mapType === 'post_type' && location.postType) {
                content += `<div class="spoton-post-meta">`;
                content += `<small><strong>${location.postType}</strong></small>`;
                content += `</div>`;
            }
            
            // Post count information only for location maps
            if (this.currentMapConfig.mapType === 'locations' && 
                location.postsCount && 
                location.postsCount > 0) {
                content += `<div class="spoton-related-posts">`;
                content += `<p><strong>${spotonMapShortcode?.relatedText || 'Related'} ${postsString}: ${location.postsCount}</strong></p>`;
                content += `</div>`;
            }
            
            content += `<div class="spoton-popup-actions">`;
            content += `<a href="${location.url}" class="spoton-popup-link">${spotonMapShortcode?.viewDetailsText || 'View details'}</a>`;
            content += `</div>`;
            content += `</div>`;
            
            return content;
        }

        /**
         * Handle search input with synchronized filtering
         * 
         * @since 1.0.0
         * @param {Event} event Input event
         * @return {void}
         */
        handleSearch(event) {
            const searchTerm = $(event.target).val().toLowerCase();
            this.filterLocations(searchTerm, this.getCurrentCategoryFilter());
        }

        /**
         * Handle category filter change with synchronized filtering
         * 
         * @since 1.0.0
         * @param {Event} event Change event
         * @return {void}
         */
        handleCategoryFilter(event) {
            const categoryId = $(event.target).val();
            const searchTerm = $('#spoton-location-search').val().toLowerCase();
            this.filterLocations(searchTerm, categoryId);
        }

        /**
         * Get current category filter
         * 
         * @since 1.0.0
         * @return {string} Category ID or empty string
         */
        getCurrentCategoryFilter() {
            return $('#spoton-category-select').val() || '';
        }

        /**
         * Filter locations based on search and category with synchronized list update
         * 
         * @since 1.0.0
         * @param {string} searchTerm Search term
         * @param {string} categoryId Category ID
         * @return {void}
         */
        filterLocations(searchTerm, categoryId) {
            this.filteredLocations = this.allLocations.filter(location => {
                // Search filter
                const matchesSearch = !searchTerm || 
                    location.title.toLowerCase().includes(searchTerm) ||
                    (location.address.name && location.address.name.toLowerCase().includes(searchTerm)) ||
                    (location.address.line1 && location.address.line1.toLowerCase().includes(searchTerm)) ||
                    (location.excerpt && location.excerpt.toLowerCase().includes(searchTerm));

                // Category filter
                const matchesCategory = !categoryId || 
                    location.categories.includes(parseInt(categoryId));

                return matchesSearch && matchesCategory;
            });

            // Update map markers
            this.maps.forEach(map => {
                this.addMarkersToMap(map);
                
                // Fit bounds to filtered markers
                if (this.markers.length > 0) {
                    const group = new L.featureGroup(this.markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }
            });

            // Update location list (synchronized filtering)
            this.updateLocationList();
            
            // Update count
            $('#spoton-locations-count').text(this.filteredLocations.length);
        }

        /**
         * Update location list visibility based on filtered results
         * 
         * @since 1.0.0
         * @return {void}
         */
        updateLocationList() {
            console.log('Updating location list. Filtered locations:', this.filteredLocations.length);
            
            $('.spoton-location-card').each((index, element) => {
                const $item = $(element);
                const locationId = parseInt($item.data('location-id'));
                const isVisible = this.filteredLocations.some(loc => loc.id === locationId);
                
                if (isVisible) {
                    $item.show().addClass('spoton-visible');
                } else {
                    $item.hide().removeClass('spoton-visible');
                }
            });

            // Update grid layout after filtering
            this.updateGridLayout();
            
            // Debug logging
            console.log('Visible cards:', $('.spoton-location-card.spoton-visible').length);
        }

        /**
         * Update grid layout after filtering
         * 
         * @since 1.0.0
         * @return {void}
         */
        updateGridLayout() {
            const $grid = $('.spoton-cards-grid');
            const visibleCards = $grid.find('.spoton-location-card.spoton-visible');
            
            // Add empty state if no results
            if (visibleCards.length === 0) {
                if ($grid.find('.spoton-no-results').length === 0) {
                    $grid.append(`
                        <div class="spoton-no-results">
                            <div class="spoton-no-results-content">
                                <div class="spoton-no-results-icon">🔍</div>
                                <h3>${spotonMapShortcode?.noResultsText || 'No results found'}</h3>
                                <p>Try adjusting your search or filter criteria.</p>
                            </div>
                        </div>
                    `);
                }
            } else {
                $grid.find('.spoton-no-results').remove();
            }
        }

        /**
         * Handle zoom to marker with enhanced focus
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleZoomToMarker(event) {
            event.preventDefault();
            const locationId = parseInt($(event.target).data('location-id'));
            
            this.maps.forEach(map => {
                const marker = this.markers.find(m => m.locationId === locationId);
                if (marker) {
                    // Smooth zoom and center
                    map.setView(marker.getLatLng(), 15, {
                        animate: true,
                        duration: 1
                    });
                    
                    // Open popup with slight delay for better UX
                    setTimeout(() => {
                        marker.openPopup();
                    }, 500);
                    
                    // Highlight marker temporarily
                    if (marker._icon) {
                        const originalClass = marker._icon.className;
                        marker._icon.className += ' spoton-marker-highlight';
                        setTimeout(() => {
                            marker._icon.className = originalClass;
                        }, 2000);
                    }
                }
            });

            // Scroll to map
            const mapContainer = $('.spoton-locations-map')[0];
            if (mapContainer) {
                mapContainer.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }

        /**
         * Handle window resize
         * 
         * @since 1.0.0
         * @return {void}
         */
        handleWindowResize() {
            clearTimeout(this.resizeTimeout);
            this.resizeTimeout = setTimeout(() => {
                this.maps.forEach(map => {
                    map.invalidateSize();
                });
            }, 250);
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        if ($('.spoton-locations-map').length > 0) {
            console.log('Initializing Unified SpotOn Maps with synchronized filtering');
            window.spotOnMaps = new SpotOnMaps();
        }
    });

})(jQuery);
