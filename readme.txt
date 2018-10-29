=== WP 404 Auto Redirect to Similar Post ===
Contributors: hwk-fr
Donate link: https://hwk.fr/
Tags: SEO, 404, Redirect, 301, Similar, Related, Search, Broken Link, Webmaster Tools, Google
Requires at least: 4.0
Tested up to: 4.9.8
Stable tag: 0.9.0.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Automatically Redirect any 404 to a Similar Post based on the Requested URL Title & Post Type using 301 or 302 Redirects!

== Description ==

Welcome to WP 404 Auto Redirect to Similar Post!

This plugin automatically redirect all your 404 requests to similar posts based on Title, Post Types & Taxonomies. If nothing similar is found, it will redirect visitors to the homepage or a custom URL.

= Features: =

* Automatically detect any 404.
* Automatically search a similar post based on multiple factors:
    * Title
    * Potential Post Type
    * Potential Taxonomy
* If nothing similar is found, set your Fallback Behavior:
    * Redirect to homepage
    * Redirect to a custom URL
    * Display the default 404 page
* Choose the redirection HTTP header status:
    * 301 headers
    * 302 headers
* Exclude one or multiple post types from possible redirections.
* Exclude one or multiple taxonomies from possible redirections.
* Exclude one or multiple posts based on a custom post meta.
* Exclude one or multiple terms based on a custom term meta.
* Display the Debug Console instead of being redirected (Admin).
* Preview possible redirection from the administration panel.

= But Also: =

* Easy to Install / Uninstall.
* No useless data saved in Database.
* Blazing Fast Performance.

= Compatibility: =

WP 404 Auto Redirect to Similar Post is 100% compatible with all popular redirection plugins. If you use one of them, but missed a manual redirection and a 404 is about to be displayed, WP 404 Auto Redirect to Similar Post will take action. 

* [Redirection](https://wordpress.org/plugins/redirection/)
* [Simple 301 Redirects](https://wordpress.org/plugins/simple-301-redirects/)
* [Yoast Redirections](https://yoast.com/wordpress/plugins/seo/redirects-manager/)
* etc...

== Reviews ==

They talk about it! :)

* [Quels plugins utiliser pour corriger les erreurs 404 sous WordPress ?](https://sebastienpierrepack.com/plugins-corriger-404-wordpress/)
* [6+ 404 Redirect WordPress Plugins 2018 (Free and Paid)](https://www.formget.com/404-redirect-wordpress-plugins/)
* [12 Best Free SEO Plugins for WordPress](https://uproer.com/articles/best-seo-plugins-wordpress/)
* [Recommended Plugins for WordPress](https://wpstuff.org/plugins/recommended-plugins-for-wordpress/)
* [Top WordPress Plugins I Can’t Do Without](http://blogingenuity.com/top-wordpress-plugins-i-cant-do-without/)
* [Permalink Finder Plugin is deprecated](http://bhaaratham.com/permalink-finder-plugin-sanitize_url-is-deprecated/)
* [Membuat halaman Error 404 menjadi SEO friendly](https://www.seosatu.com/optimalkan-seo-dengan-halaman-404/)
* [The Ultimate Guide to Starting a Travel Blog](https://www.littlemissgemtravels.com/ultimate-guide-to-starting-a-travel-blog/)
* [80  Best WordPress Plugins for 2018](https://sayoho.com/80-best-wordpress-plugins-for-2018/)

== Frequently Asked Questions ==

= Hooks: Filters & Actions =

**Note:** If you don't know about filters & actions, please read the official [WordPress Plugin API](https://codex.wordpress.org/Plugin_API).

**Filter: wp404arsp/init**

This filter is applied at the initialization of the plugin, in the `template_redirect` action.

By default, `$init = true` which means that the plugin will take action when a 404 is about to be displayed. If is set to `false`, then le plugin will stop it's initialization.

The second argument: `$request_uri` is the requested URI sent to the browser.

Returning `$init` as a boolean is **mandatory**.

Usage example:
`
add_filter('wp404arsp/init', 'my_404_no_init', 10, 2);
function my_404_no_init($init, $request_uri){
    if($request_uri == 'https://www.my-website.com/custom-page')
        $init = false;
        
    return $init;
}
`

**Filter: wp404arsp/redirect**

This filter is applied right before the plugin sends a redirection. You can use it to set a custom behavior depending on multiple factors. 

The array's key `$args['url']` will be used as the redirection's URI. 

If the key `$args['url']` is set to `false`, the plugin's fallback behavior will be bypassed and the default 404 page will be displayed.

The second argument: `$settings` is an array of the plugin's settings.

Returning an `$args` array is **mandatory**.

Args array structure:
`
Array(
    [request] => Array(
            [full] => /this-is-404-page
            [dirname] => 
            [filename] => this-is-404-page
            [extension] => 
        )

    [preview] => 
    [process] => Array(
            [request] => /this-is-404-page
            [keywords] => Array
                (
                    [sanitized] => this-is-404-page
                    [explode] => Array
                        (
                            [0] => this-is-404-page
                        )

                )

        )

    [why] => Nothing similar found matching the requested URL.
    [url] => https://www.my-website.com
)
`

Usage example:
`
add_filter('wp404arsp/redirect', 'my_404_redirect', 10, 2);
function my_404_redirect($args, $settings){
    if($args['request']['full'] == '/this-is-404-page')
        $args['url'] = 'https://www.my-website.com/an-another-fallback-page';
        
    return $args;
}
`

**Action: wp404arsp/after_redirect**

This action is called right after a redirection is sent to the browser. You can use it to perform custom actions.

Usage example:
`
add_action('wp404arsp/after_redirect', 'my_404_after_redirect', 10, 2);
function my_404_after_redirect($args, $settings){
    // Send me an e-mail
    wp_mail(
        'my@email.com', 
        'WP 404 Auto Redirect: New redirection', 
        'Hi! New redirection from ' . $args['request']['full'] . ' to ' . $args['url'], 
        array('Content-Type: text/html; charset=UTF-8')
    );
    
    return;
}
`

== Installation ==

= Wordpress Install =

1. Upload the plugin files to the `/wp-content/plugins/wp-404-auto-redirect-similar-post` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to Settings > WP 404 Auto Redirect to change your settings.
4. Everything is ready! Now try to trigger a 404 page!

== Screenshots ==

1. Admin: Settings Page
2. Admin: Post Types
3. Admin: Taxonomies
4. Admin: Preview
5. Front: Debug Console

== Changelog ==

= 0.9.0.2 =
* Fix: Plugin priority set to 999 by debault
* Added: New Filter available `('wp404arsp/init', $init, $request_uri)`
* Added: Filters & Actions documentation
* Added: Hooks tab documentation in Administration panel
* Improvement: Plugin's page description
* Removed: Unnecessary filter `('wp404arsp/settings', $settings)`

= 0.9.0.1 =
* Fix: Paged request redirection "Uncaught Argument" error

= 0.9 =
* Fix: 302 headers option would not save
* Fix: Redirection loop in some specific cases - Direct match on private posts
* Fix: Ajax URL for custom `/wp-admin/` path (Preview Mode)
* Added: New Filter available `('wp404arsp/settings', $settings)`
* Added: New Filter available `('wp404arsp/redirect', $args, $settings)`
* Added: New Action available `('wp404arsp/after_redirect', $args, $settings)`
* Added: New page header 'WP-404-Auto-Redirect: true' on redirection
* Added: Exclude posts with the post meta: `wp404arsp_no_redirect = 1` from possible redirections.
* Added: Exclude terms with the term meta: `wp404arsp_no_redirect = 1` from possible redirections.
* Added: Exclude one or multiple taxonomies from possible redirections.
* Added: Disable Taxonomy Redirection - Never redirect to terms archives.
* Added: Plugin priority - Advanced users only (Default 999).
* Improvement: Revamped code
* Improvement: Administration panel with tabs
* Improvement: Plugin is now translation ready

= 0.7.7 =
* Fix: PHP header() error on upgrade
* Fix: Exclude Post Type from Redirections UI & Logic
* Fix: 'Compatibility' typo in description
* Added: 999 priority on template_redirect action for compatibility
* Improvement: Updated Plugin Screenshot

= 0.7.6 =
* Fix: Typos & added better descriptions
* Fix: minor PHP Notice
* Added: "Custom Redirect URL" as Fallback Behavior (Feature Request)
* Added: "Exclude Post Type" Multi-select to possible redirections (Feature Request)
* Improvement: Better overall request validation

= 0.7.2 =
* Added: Re-introduced Term search as fallback (if no similar post found)
* Improvement: Direct match algorythm
* Improvement: Sanitization of requests with an extension
* Improvement: Post_type matching to only search "active" post_types

= 0.7.1 =
* Fix: Bug while displaying legacy 404
* Fix: PHP notice on preview mode
* Improvement: Post Types handle
* Improvement: Paged request handle

= 0.7 =
* Added: Settings page
* Added: Debug mode for administrators (settings page)
* Added: Ability to disable "Redirect to Homepage" if nothing found (Feature request)
* Added: Ability to choose between 301 or 302 HTTP Headers
* Added: Ability preview URL Redirections
* Improvement: Reworked code

= 0.4.0.2 =
* Fix: Sanitization bug
* Fix: Debug typo

= 0.4 =
* Improvement: Revamped Code
* Improvement: Processing speed
* Improvement: Better Post Type / Category / Taxonomy matching

= 0.3.2 =
* Added: Debug monitoring
* Improvement: Better management of paged requests

= 0.3 =
* Initial Release

== Upgrade Notice ==

None