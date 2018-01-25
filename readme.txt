=== WP 404 Auto Redirect to Similar Post ===
Contributors: hwk-fr
Donate link: http://hwk.fr/
Tags: SEO, 404, Redirect, 301, Similar, Related, Search, Broken Link, Webmaster Tools, Google
Requires at least: 4.0
Tested up to: 4.9.1
Stable tag: 0.7.7
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Automatically Redirect any 404 to a Similar Post based on the Requested URL Title & Post Type using 301 or 302 Redirects!

== Description ==

Welcome to WP 404 Auto Redirect to Similar Post!

This plugin automatically redirect all your 404 requests to similar posts based on Title & Post Types. If nothing similar is found, it will redirect to the homepage.

= Features: =

* Automatically detect any 404.
* Automatically search a similar post based on the Title, Post Type, Category & Taxonomy.
* If nothing similar is found, choose your Fallback Behavior: Redirection or Default 404.
* Choose the redirection HTTP header status: 301 / 302.
* Exclude one or multiple post types from possible redirections.
* Debug Console for Admin: Display the Debug Console instead of being redirected.
* Preview similar post found directly from the admin panel.

= But Also: =

* Easy to Install / Uninstall.
* No useless data saved in Database.
* Blazing Fast Performance.

= Compatibility: =

If you missed a manual redirection and a 404 is about to be displayed, the plugin will take action. Yes, WP 404 Auto Redirect to Similar Post is 100% compatible with all popular redirection plugins:

* [Redirection](https://wordpress.org/plugins/redirection/)
* [Simple 301 Redirects](https://wordpress.org/plugins/simple-301-redirects/)
* [Yoast Redirections](https://yoast.com/wordpress/plugins/seo/redirects-manager/)
* etc...

== Reviews ==

They talk about it! :)

* [Quels plugins utiliser pour corriger les erreurs 404 sous WordPress ?](https://sebastienpierrepack.com/plugins-corriger-404-wordpress/)
* [Permalink Finder Plugin is deprecated](http://bhaaratham.com/permalink-finder-plugin-sanitize_url-is-deprecated/)
* [Membuat halaman Error 404 menjadi SEO friendly](https://www.seosatu.com/optimalkan-seo-dengan-halaman-404/)

== Installation ==

= Wordpress Install =

1. Upload the plugin files to the `/wp-content/plugins/wp-404-auto-redirect-similar-post` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to Settings > WP 404 Auto Redirect to change your settings.
4. Everything is ready! Modify an url in your browser to try to trigger a 404.

== Screenshots ==

1. Settings Page
2. Front Debug Console (for administrators)

== Changelog ==

= 0.7.7 =
* Fixed PHP header() error on upgrade
* Fixed Exclude Post Type from Redirections UI & Logic
* Added 999 priority on template_redirect action for compatibility
* Fixed 'Compatibility' typo in description
* Updated Plugin Screenshot

= 0.7.6 =
* Added "Custom Redirect URL" as Fallback Behavior (Feature Request)
* Added "Exclude Post Type" Multi-select to possible redirections (Feature Request)
* Fixed Typos & added better descriptions
* Better overall request validation
* Fixed minor PHP Notice

= 0.7.2 =
* Improved direct match algorythm
* Improved sanitization of requests with an extension
* Improved post_type matching to only search "active" post_types
* Re-introduced Term search as fallback (if no similar post found)

= 0.7.1 =
* Improved Post Types handle
* Improved paged request handle
* Fixed bug while displaying legacy 404
* Fixed PHP notice on preview mode

= 0.7 =
* Reworked code
* Added settings page
* Added Debug mode for administrators (settings page)
* Added the ability to disable "Redirect to Homepage" if nothing found (Feature request)
* Added the ability to choose between 301 or 302 HTTP Headers
* Added the ability preview URL Redirections

= 0.4.0.2 =
* Fixed sanitization bug
* Fixed debug typo

= 0.4 =
* Revamped Code
* Improved Speed
* Better Post Type / Category / Taxonomy matching

= 0.3.2 =
* Added Debug monitoring
* Better management of paged requests

= 0.3 =
* Initial Release

== Upgrade Notice ==

None