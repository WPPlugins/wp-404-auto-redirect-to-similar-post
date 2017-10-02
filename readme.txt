=== WP 404 Auto Redirect to Similar Post ===
Contributors: hwk-fr
Donate link: http://hwk.fr/
Tags: SEO, 404, Redirect, 301, Similar, Related, Search, Broken Link, Webmaster Tools, Google
Requires at least: 4.0
Tested up to: 4.8.2
Stable tag: 0.7.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Automatically Redirect any 404 to a Similar Post based on the Requested URL Title & Post Type using 301 or 302 Redirects!

== Description ==

Welcome to WP 404 Auto Redirect to Similar Post!

This plugin automatically redirect all your 404 requests to similar posts based on Title & Post Types. If nothing similar is found, it will redirect to the homepage.

= Features: =

* Easy to Install / Uninstall.
* Automatically detect any 404
* Automatically search a similar post based on the Title, Post Type, Category & Taxonomy
* **NEW** Choose to Redirect to Homepage if no similar post is found
* **NEW** Choose the redirection HTTP header status: 301 or 302
* **NEW** Debug console for administrators
* **NEW** Preview URL directly from the admin panel

= Requirements: =

* PHP 5

== Installation ==

= Wordpress Install =

1. Upload the plugin files to the `/wp-content/plugins/wp-404-auto-redirect-similar-post` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to Settings > WP 404 Auto Redirect to change your settings.
4. Everything is ready! Modify an url in your browser to try to trigger a 404.

== Screenshots ==

1. WP 404 Auto Redirect to Similar Post: Settings Page
2. WP 404 Auto Redirect to Similar Post: Front Debug Console (for administrators)

== Changelog ==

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
* Added the ability to disable "Redirect to Homepage" if nothing found (settings page)
* Added the ability to choose between 301 or 302 HTTP Headers (settings page)
* Added the ability preview URL Redirections (settings page)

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