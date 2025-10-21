=== SpotOn Visualisation ===
Interactive Leaflet maps for locations and any post type – includes search, filters, badges and responsive card lists.
Contributors:      yourname
Donate link:       https://example.com/donate
Tags:              maps, leaflet, locations, custom-post-type, shortcode
Requires at least: 6.3
Tested up to:      6.5
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Interactive Leaflet maps for locations and any post type – includes search, filters, badges and responsive card lists.

== Description ==

SpotOn Visualisation lets you build modern, responsive Leaflet maps from:

* **Location posts** created with the bundled custom post type.
* **Any other post type** via a configurable “Post-Type Map”.

Key features  
* Drag-&-drop marker meta-box, address geocoding and custom marker icons.  
* Search field, taxonomy filter and optional list view below each map.  
* Badges showing related-post counts (Location maps) or term names (Post-Type maps).  
* Settings page for Post-Type configurations and an in-dashboard tutorial.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install via **Plugins → Add New → Upload Plugin**.  
2. Activate the plugin.  
3. Open **SpotOn Locations → Post Type Maps** and create a configuration for the post type you want to map.  
4. Add or edit posts, set coordinates in the meta-box and tick “Show on Map”.  
5. Embed a map with one of the shortcodes below.

== Shortcodes ==

| Shortcode | Purpose | Main attributes |
|-----------|---------|-----------------|
| `[spoton_locations_map]` | Map of Location posts | `height`, `zoom`, `center_lat`, `center_lng`, `show_categories`, `show_search`, `show_list`, `string_for_posts` |
| `[spoton_post_type_map]` | Map of any post type (using a configuration) | `config` (required), `height`, `zoom`, `center_lat`, `center_lng`, `show_categories`, `show_search`, `show_list` |

Example:

[spoton_post_type_map config="events_2025" height="600px" zoom="12"]


== Frequently Asked Questions ==

= Why are some posts not shown? =  
Only posts with valid coordinates **and** the “Show on Map” checkbox ticked appear.

= Is Gutenberg supported? =  
Yes. The meta-box appears below the block editor.

== Screenshots ==

1. Front-end map with search, filter and list view  
2. Location meta-box with draggable marker  
3. Post-Type Map settings cards  
4. In-plugin tutorial page  

== Changelog ==

= 1.0.0 =  
* Initial public release: Location CPT, universal meta-box, two shortcodes, responsive UI, settings page, tutorial.

== Upgrade Notice ==

= 1.0.0 =  
First stable release. Back up your database before updating from any beta.

== License ==

This plugin is free software, released under the GNU GPL v2 or later.

