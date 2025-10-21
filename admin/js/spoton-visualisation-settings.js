/**
 * JavaScript for SpotOn Settings Page
 * 
 * @package SpotOn Visualisation
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * SpotOn Settings Class
     * 
     * @class SpotOnSettings
     * @since 1.0.0
     */
    class SpotOnSettings {
        
        /**
         * Constructor
         * 
         * @since 1.0.0
         */
        constructor() {
            this.slimSelectInstances = {}; // Store SlimSelect instances
            this.init();
        }

        /**
         * Initialize settings functionality
         * 
         * @since 1.0.0
         * @return {void}
         */
        init() {
            this.bindEvents();
            this.initializeSelects();
        }

        /**
         * Bind event handlers
         * 
         * @since 1.0.0
         * @return {void}
         */
        bindEvents() {
            $(document).on('change', '#post_type_select', this.handlePostTypeChange.bind(this));
            $(document).on('change', '#taxonomy_select', this.handleTaxonomyChange.bind(this));
            $(document).on('click', '.copy-shortcode', this.handleShortcodeCopy.bind(this));
            $(document).on('click', '.delete-config', this.handleConfigDelete.bind(this));
            $(document).on('click', '.edit-config', this.handleConfigEdit.bind(this)); // NEW
            $(document).on('click', '#cancel-edit', this.handleCancelEdit.bind(this)); // NEW
        }

        /**
         * Initialize select elements
         * 
         * @since 1.0.0
         * @return {void}
         */
        initializeSelects() {
            // Initialize SlimSelect for terms
            if (typeof SlimSelect !== 'undefined' && $('#terms_select').length) {
                this.slimSelectInstances.terms = new SlimSelect({
                    select: '#terms_select',
                    placeholder: 'Select Terms...',
                    allowDeselect: true,
                    searchPlaceholder: 'Search terms...',
                    searchHighlight: true
                });
            }
        }

        /**
         * Handle post type selection change - Reset terms
         * 
         * @since 1.0.0
         * @param {Event} event Change event
         * @return {void}
         */
        handlePostTypeChange(event) {
            const postType = $(event.target).val();
            const $taxonomySelect = $('#taxonomy_select');

            // Reset terms select
            this.resetTermsSelect();

            // Reset dependent selects
            $taxonomySelect.prop('disabled', true).html('<option value="">Loading...</option>');

            if (!postType) {
                $taxonomySelect.html('<option value="">Select Post Type first</option>');
                return;
            }

            // Fetch taxonomies for this post type
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'spoton_get_post_type_taxonomies',
                    post_type: postType,
                    nonce: spotonAdmin.nonce
                },
                success: (response) => {
                    if (response.success) {
                        let options = '<option value="">Select Taxonomy</option>';
                        response.data.forEach(taxonomy => {
                            options += `<option value="${taxonomy.value}">${taxonomy.label}</option>`;
                        });
                        $taxonomySelect.html(options).prop('disabled', false);
                    } else {
                        $taxonomySelect.html('<option value="">No taxonomies found</option>');
                    }
                },
                error: () => {
                    $taxonomySelect.html('<option value="">Error loading taxonomies</option>');
                }
            });
        }

        /**
         * Handle taxonomy selection change - SlimSelect Compatible
         * 
         * @since 1.0.0
         * @param {Event} event Change event
         * @return {void}
         */
        handleTaxonomyChange(event) {
            const taxonomy = $(event.target).val();
            const $termsSelect = $('#terms_select');

            console.log('Loading terms for taxonomy:', taxonomy);

            // Set loading state for SlimSelect
            if (this.slimSelectInstances.terms) {
                this.slimSelectInstances.terms.setData([
                    { text: 'Loading...', value: '', disabled: true }
                ]);
            } else {
                $termsSelect.prop('disabled', true).html('<option value="">Loading...</option>');
            }

            if (!taxonomy) {
                if (this.slimSelectInstances.terms) {
                    this.slimSelectInstances.terms.setData([
                        { text: 'Select Taxonomy first', value: '', disabled: true }
                    ]);
                } else {
                    $termsSelect.html('<option value="">Select Taxonomy first</option>');
                }
                return;
            }

            // Fetch terms for this taxonomy
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'spoton_get_taxonomy_terms',
                    taxonomy: taxonomy,
                    nonce: spotonAdmin.nonce
                },
                success: (response) => {
                    console.log('Terms AJAX Response:', response);
                    
                    if (response.success && response.data && Array.isArray(response.data)) {
                        console.log('Processing', response.data.length, 'terms');
                        
                        if (this.slimSelectInstances.terms) {
                            // Update SlimSelect using its API
                            const slimSelectData = response.data.map(term => ({
                                text: term.label,
                                value: term.value
                            }));
                            
                            this.slimSelectInstances.terms.setData(slimSelectData);
                            this.slimSelectInstances.terms.enable();
                            
                            console.log('SlimSelect updated with', slimSelectData.length, 'options');
                        } else {
                            // Fallback for normal select
                            let options = '';
                            response.data.forEach(term => {
                                options += `<option value="${term.value}">${term.label}</option>`;
                            });
                            $termsSelect.html(options).prop('disabled', false);
                            
                            console.log('Normal select updated');
                        }
                    } else {
                        console.log('No valid terms data found');
                        
                        if (this.slimSelectInstances.terms) {
                            this.slimSelectInstances.terms.setData([
                                { text: 'No terms found', value: '', disabled: true }
                            ]);
                        } else {
                            $termsSelect.html('<option value="">No terms found</option>');
                        }
                    }
                },
                error: (xhr, status, error) => {
                    console.error('AJAX Error:', error);
                    
                    if (this.slimSelectInstances.terms) {
                        this.slimSelectInstances.terms.setData([
                            { text: 'Error loading terms', value: '', disabled: true }
                        ]);
                    } else {
                        $termsSelect.html('<option value="">Error loading terms</option>');
                    }
                }
            });
        }

        /**
         * Reset SlimSelect for taxonomy selection
         * 
         * @since 1.0.0
         * @return {void}
         */
        resetTermsSelect() {
            if (this.slimSelectInstances.terms) {
                this.slimSelectInstances.terms.setData([
                    { text: 'Select Taxonomy first', value: '', disabled: true }
                ]);
                this.slimSelectInstances.terms.disable();
            }
        }

        /**
         * Handle shortcode copy functionality
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleShortcodeCopy(event) {
            event.preventDefault();
            const shortcode = $(event.target).data('shortcode');
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(shortcode).then(() => {
                    this.showNotification('Shortcode copied to clipboard!', 'success');
                }).catch(() => {
                    this.fallbackCopyTextToClipboard(shortcode);
                });
            } else {
                this.fallbackCopyTextToClipboard(shortcode);
            }
        }

        /**
         * Fallback copy method for older browsers
         * 
         * @since 1.0.0
         * @param {string} text Text to copy
         * @return {void}
         */
        fallbackCopyTextToClipboard(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                document.execCommand('copy');
                this.showNotification('Shortcode copied to clipboard!', 'success');
            } catch (err) {
                this.showNotification('Failed to copy shortcode', 'error');
            }
            
            document.body.removeChild(textArea);
        }

        /**
         * Handle configuration deletion
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleConfigDelete(event) {
            event.preventDefault();
            
            if (!confirm('Are you sure you want to delete this configuration?')) {
                return;
            }

            const configId = $(event.target).data('config-id');
            
            // Send AJAX request to delete configuration
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'spoton_delete_config',
                    config_id: configId,
                    nonce: spotonAdmin.nonce
                },
                success: (response) => {
                    if (response.success) {
                        location.reload(); // Reload page to reflect changes
                    } else {
                        this.showNotification('Failed to delete configuration', 'error');
                    }
                },
                error: () => {
                    this.showNotification('Error deleting configuration', 'error');
                }
            });
        }

        /**
         * Show notification message
         * 
         * @since 1.0.0
         * @param {string} message Notification message
         * @param {string} type Notification type (success, error, warning)
         * @return {void}
         */
        showNotification(message, type = 'success') {
            const $notice = $('<div class="notice notice-' + type + ' is-dismissible"><p>' + message + '</p></div>');
            $('.wrap').prepend($notice);
            
            setTimeout(() => {
                $notice.fadeOut(() => {
                    $notice.remove();
                });
            }, 3000);
        }

        /**
         * Handle configuration editing
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleConfigEdit(event) {
            event.preventDefault();
            
            const configId = $(event.target).data('config-id');
            console.log('Editing config:', configId);
            
            // Get configuration data via AJAX
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'spoton_get_config_data',
                    config_id: configId,
                    nonce: spotonAdmin.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.populateEditForm(response.data, configId);
                        this.enableEditMode();
                    } else {
                        this.showNotification('Failed to load configuration data', 'error');
                    }
                },
                error: () => {
                    this.showNotification('Error loading configuration', 'error');
                }
            });
        }

        /**
         * Populate form with configuration data for editing
         * 
         * @since 1.0.0
         * @param {Object} configData Configuration data
         * @param {string} configId Configuration ID
         * @return {void}
         */
        populateEditForm(configData, configId) {
            // Set form values
            $('#config_name').val(configData.name);
            $('#posts_string').val(configData.posts_string);
            
            // Set post type and trigger change
            $('#post_type_select').val(configData.post_type).trigger('change');
            
            // Wait for taxonomies to load, then set taxonomy
            setTimeout(() => {
                if (configData.taxonomy) {
                    $('#taxonomy_select').val(configData.taxonomy).trigger('change');
                    
                    // Wait for terms to load, then set selected terms
                    setTimeout(() => {
                        if (configData.terms && configData.terms.length > 0) {
                            if (this.slimSelectInstances.terms) {
                                this.slimSelectInstances.terms.set(configData.terms.map(String));
                            } else {
                                $('#terms_select').val(configData.terms);
                            }
                        }
                    }, 1000);
                }
            }, 500);
            
            // Store edit info
            this.currentEditId = configId;
        }

        /**
         * Enable edit mode UI changes
         * 
         * @since 1.0.0
         * @return {void}
         */
        enableEditMode() {
            this.editMode = true;
            
            // Change form title
            $('.spoton-new-config h2').text('Edit Configuration');
            
            // Change submit button text
            $('#submit').val('Update Configuration');
            
            // Add cancel button
            if ($('#cancel-edit').length === 0) {
                $('#submit').after(' <button type="button" id="cancel-edit" class="button">Cancel</button>');
            }
            
            // Add hidden field for edit mode
            if ($('#edit_config_id').length === 0) {
                $('.spoton-config-form').append('<input type="hidden" id="edit_config_id" name="edit_config_id" value="' + this.currentEditId + '">');
            } else {
                $('#edit_config_id').val(this.currentEditId);
            }
            
            // Scroll to form
            $('.spoton-new-config')[0].scrollIntoView({ behavior: 'smooth' });
        }

        /**
         * Handle cancel edit
         * 
         * @since 1.0.0
         * @param {Event} event Click event
         * @return {void}
         */
        handleCancelEdit(event) {
            event.preventDefault();
            this.resetEditMode();
        }

        /**
         * Reset form to add mode
         * 
         * @since 1.0.0
         * @return {void}
         */
        resetEditMode() {
            this.editMode = false;
            this.currentEditId = null;
            
            // Reset form
            $('.spoton-config-form')[0].reset();
            
            // Reset UI
            $('.spoton-new-config h2').text('Add New Configuration');
            $('#submit').val('Save Configuration');
            $('#cancel-edit').remove();
            $('#edit_config_id').remove();
            
            // Reset selects
            $('#taxonomy_select').prop('disabled', true).html('<option value="">Select Post Type first</option>');
            this.resetTermsSelect();
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        if ($('.spoton-settings-container').length > 0) {
            new SpotOnSettings();
        }
    });

})(jQuery);
