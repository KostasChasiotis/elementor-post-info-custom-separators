=== Elementor Post Info Custom Separators ===
Contributors: kostaschasiotis
Tags: elementor, post info, terms, taxonomy, separator
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds custom separator options for terms in Elementor's Post Info widget.

== Description ==

Elementor Post Info Custom Separators adds a small, focused enhancement to Elementor's Post Info widget.

By default, when the Post Info widget displays multiple terms, they are separated with commas. This plugin adds a new Terms Separator control to each Terms item inside the Post Info widget, allowing you to choose how multiple terms should be separated.

Available separator options include:

* Comma
* New line
* Slash
* Pipe
* Space
* None
* Custom separator

The plugin supports both linked and unlinked terms.

This is intentionally a minimal plugin. It does not add new widgets, frontend assets, settings pages, or extra styling. It simply gives you more control over the existing Post Info widget.

= Requirements =

* WordPress
* Elementor
* PHP 8.0 or newer

The plugin does not hard-require Elementor Pro. If the Post Info widget is available in your Elementor installation, the plugin extends it. If the widget is not available, the plugin will not affect your site.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/elementor-post-info-custom-separators` directory, or install the plugin through the WordPress Plugins screen.
2. Activate the plugin through the Plugins screen in WordPress.
3. Edit a page or template with Elementor.
4. Add or edit a Post Info widget.
5. Add or edit a Terms item.
6. Choose your preferred Terms Separator option.

== Frequently Asked Questions ==

= Does this plugin add a new Elementor widget? =

No. It extends Elementor's existing Post Info widget.

= Does this plugin require Elementor Pro? =

No. The plugin does not hard-require Elementor Pro. It only extends the Post Info widget if that widget is available in the active Elementor installation.

= What happens if the Post Info widget is not available? =

Nothing breaks. The plugin simply does not add any controls or modify any output.

= Does this work with linked terms? =

Yes. The plugin supports terms rendered as links.

= Does this work with unlinked terms? =

Yes. The plugin also supports terms rendered as plain text.

= Can I use a custom separator? =

Yes. Select Custom in the Terms Separator dropdown and enter your preferred separator.

= Can I use HTML in the custom separator? =

The custom separator allows limited safe HTML, including `<br>` and `<span class="">`.

= Does this plugin add CSS or JavaScript to the frontend? =

No. The plugin does not enqueue frontend CSS or JavaScript.

== Screenshots ==

1. The Terms Separator control inside Elementor's Post Info widget.
2. Example terms displayed with a new line separator.

== Changelog ==

= 1.0.0 =
* Initial release.
* Added Terms Separator control to Elementor's Post Info widget.
* Added support for comma, new line, slash, pipe, space, none, and custom separators.
* Added support for both linked and unlinked term output.
* Added graceful handling when the Post Info widget is not available.

== Upgrade Notice ==

= 1.0.0 =
Initial release.