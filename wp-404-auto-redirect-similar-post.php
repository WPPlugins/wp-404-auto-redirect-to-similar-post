<?php
/**
 * Plugin Name: WP 404 Auto Redirect to Similar Post
 * Description: Automatically Redirect any 404 to a Similar Post based on the Title, Post Type, Category & Taxonomy using 301 Redirects!
 * Author: 		hwk-fr
 * Version: 	0.9.0.2
 * Author URI: 	http://hwk.fr
 */

if(!defined('ABSPATH'))
  die('You are not allowed to call this page directly.');

add_action('admin_menu', 'wp404arsp_admin_menu');
function wp404arsp_admin_menu(){
	$menu = add_submenu_page('options-general.php', 'WP 404 Auto Redirect', 'WP 404 Auto Redirect', 'manage_options', 'wp-404-auto-redirect', 'wp404arsp_admin_page_html');
	
	add_action('admin_print_scripts-' . $menu, function(){
		wp_enqueue_script('wp404arsp_admin_js', plugins_url('assets/admin.js', __FILE__), array('jquery'));
        wp_enqueue_style('wp404arsp_admin_css', plugins_url('assets/admin.css', __FILE__));
	});
	
}

add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'wp404arsp_plugin_link');
function wp404arsp_plugin_link($links){
	return array_merge($links, array('<a href="' . admin_url('options-general.php?page=wp-404-auto-redirect') . '">Settings</a>'));
}

add_action('admin_init', 'wp404arsp_admin_settings');
function wp404arsp_admin_settings(){
	register_setting('wp404arsp_settings', 'wp404arsp_settings');
}

function wp404arsp_admin_page_html(){
	?>
	<div class="wrap" id="wp404arsp_settings">
		<h1 class="wp-heading-inline">WP 404 Auto Redirect to Similar Post</h1>
		<hr class="wp-header-end" />
        
        <h2 class="nav-tab-wrapper">
            <a href="#settings" class="nav-tab nav-tab-active"><?php _e('Settings', 'wp404-auto-redirect'); ?></a>
            <a href="#post-types" class="nav-tab"><?php _e('Post Types', 'wp404-auto-redirect'); ?></a>
            <a href="#taxonomies" class="nav-tab"><?php _e('Taxonomies', 'wp404-auto-redirect'); ?></a>
            <a href="#preview" class="nav-tab"><?php _e('Preview', 'wp404-auto-redirect'); ?></a>
            <a href="#hooks" class="nav-tab"><?php _e('Hooks', 'wp404-auto-redirect'); ?></a>
        </h2>
		
		<div id="poststuff">
			<div id="post-body" class="metabox-holder columns-2">
				<div id="post-body-content">
                
                    <form method="post" action="options.php">
                    <?php 
                    settings_fields('wp404arsp_settings');
                    do_settings_sections('wp404arsp_settings');
                    $settings = wp404arsp_get_settings();
                    ?>

                        <div class="meta-box-sortables ui-sortable">
                        
                            <!-- Tab: Settings -->
                            <div class="nav-tab-panel" id="settings">
                            
                                <div class="postbox">
                                    <div class="inside">
                                        <table class="form-table">
                                            <tbody>
                                            
                                                <tr>
                                                    <th scope="row"><?php _e('Debug Mode', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Debug Mode', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_debug">
                                                                <input 
                                                                    name="wp404arsp_settings[debug]" 
                                                                    id="wp404arsp_settings_debug" 
                                                                    value="1" 
                                                                    type="checkbox" 
                                                                    <?php checked(1, $settings['debug'], true); ?> 
                                                                    />
                                                                <?php _e('Enable', 'wp404-auto-redirect'); ?>
                                                            </label>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Display the Debug Console instead of being redirected. <code>Administrators</code> only.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <th scope="row"><?php _e('Fallback Behavior', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Fallback Behavior', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_fallback_type">
                                                                <select name="wp404arsp_settings[fallback][type]" id="wp404arsp_settings_fallback_type">
                                                                    <option value="home" <?php if($settings['fallback']['type'] == 'home') echo "selected"; ?>><?php _e('Redirect to Homepage', 'wp404-auto-redirect'); ?></option>
                                                                    <option value="custom" <?php if($settings['fallback']['type'] == 'custom') echo "selected"; ?>><?php _e('Custom Redirection', 'wp404-auto-redirect'); ?></option>
                                                                    <option value="disabled" <?php if($settings['fallback']['type'] == 'disabled') echo "selected"; ?>><?php _e('Default 404', 'wp404-auto-redirect'); ?></option>
                                                                </select>
                                                            </label>
                                                            
                                                            <?php 
                                                            $fallback = array(
                                                                'value' => home_url(),
                                                                'class' => 'disabled',
                                                                'attr'  => 'readonly="readonly"',
                                                            );
                                                            
                                                            if($settings['fallback']['type'] == 'custom'){
                                                                $fallback['value']  = $settings['fallback']['url'];
                                                                $fallback['attr']   = '';
                                                                $fallback['class']  = '';
                                                            }
                                                            
                                                            if($settings['fallback']['type'] == 'disabled'){
                                                                $fallback['value']  = '';
                                                                $fallback['attr']   = '';
                                                                $fallback['class']  = 'hidden';
                                                            }
                                                            ?>
                                                            
                                                            <input name="wp404arsp_settings[fallback][home_url]" id="wp404arsp_settings_fallback_home_url" type="hidden" value="<?php echo home_url(); ?>" />
                                                            <input name="wp404arsp_settings[fallback][url]" id="wp404arsp_settings_fallback_url" type="text" value="<?php echo $fallback['value']; ?>" class="<?php echo $fallback['class']; ?>" <?php echo $fallback['attr']; ?> />
                                                            
                                                        </fieldset>
                                                        <p class="description"><?php _e('If nothing similar is found, this behavior will be applied.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <th scope="row"><?php _e('Redirect Headers', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Redirect Headers', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_method">
                                                                <select name="wp404arsp_settings[method]" id="wp404arsp_settings_method">
                                                                    <option value="301" <?php if($settings['method'] == 301) echo "selected"; ?>>301 method</option>
                                                                    <option value="302" <?php if($settings['method'] == 302) echo "selected"; ?>>302 method</option>
                                                                </select>
                                                            </label>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Learn more about <a href="https://en.wikipedia.org/wiki/List_of_HTTP_status_codes" target="_blank">HTTP headers & redirections</a>.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <th scope="row"><?php _e('Plugin Priority', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Plugin Priority', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_priority">
                                                                <input 
                                                                    type="number" 
                                                                    name="wp404arsp_settings[priority]" 
                                                                    id="wp404arsp_settings_priority" 
                                                                    value="<?php echo isset($settings['priority']) ? $settings['priority'] : '999'; ?>" 
                                                                    required 
                                                                    />
                                                            </label>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Advanced users only. Default: <code>999</code>', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                        
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab: Post Types -->
                            <div class="nav-tab-panel" id="post-types">
                            
                                <div class="postbox">
                                    <div class="inside">
                                        <table class="form-table">
                                            <tbody>
                                            
                                                <tr>
                                                    <th scope="row"><?php _e('Exclude Post Meta', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Exclude Post Meta', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_rules_redirection_exclude_post_meta">
                                                                <input 
                                                                    name="wp404arsp_settings[rules][redirection][exclude][post_meta]" 
                                                                    id="wp404arsp_settings_rules_redirection_exclude_post_meta" 
                                                                    type="checkbox" 
                                                                    value="1" 
                                                                    <?php checked(1, $settings['rules']['redirection']['exclude']['post_meta'], true); ?>
                                                                    />
                                                                <?php _e('Enable', 'wp404-auto-redirect'); ?>
                                                            </label>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Exclude posts with the post meta: <code>wp404arsp_no_redirect = 1</code> from possible redirections.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <th scope="row"><?php _e('Exclude Post Type(s)', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Exclude Post Type(s)', 'wp404-auto-redirect'); ?></span></legend>
                                                            <div id="wp404arsp_settings_rules_redirection_exclude_post_types">
                                                                <?php foreach(get_post_types(array('public' => true), 'objects') as $post_type) { ?>
                                                                    <?php 
                                                                    $checked = '';
                                                                    if( 
                                                                        isset($settings['rules']['redirection']['exclude']['post_types']) && 
                                                                        is_array($settings['rules']['redirection']['exclude']['post_types']) && 
                                                                        in_array($post_type->name, $settings['rules']['redirection']['exclude']['post_types'])
                                                                    )
                                                                        $checked = 'checked="checked"'; ?>
                                                                    <div><input type="checkbox" name="wp404arsp_settings[rules][redirection][exclude][post_types][]" id="wp404arsp_settings_rules_redirection_exclude_post_types_<?php echo $post_type->name; ?>" value="<?php echo $post_type->name; ?>" <?php echo $checked; ?> />
                                                                    <label for="wp404arsp_settings_rules_redirection_exclude_post_types_<?php echo $post_type->name; ?>"><?php echo $post_type->label; ?></label></div>
                                                                <?php } ?>
                                                            </div>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Exclude one or multiple post types from possible redirections.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                            
                            <!-- Tab: Taxonomies -->
                            <div class="nav-tab-panel" id="taxonomies">
                            
                                <div class="postbox">
                                    <div class="inside">
                                        <table class="form-table">
                                            <tbody>
                                            
                                                <tr>
                                                    <th scope="row"><?php _e('Disable Taxonomy Redirection', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Disable Taxonomy Redirection', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_rules_redirection_disable_taxonomies">
                                                                <input 
                                                                    name="wp404arsp_settings[rules][redirection][disable][taxonomies]" 
                                                                    id="wp404arsp_settings_rules_redirection_disable_taxonomies" 
                                                                    type="checkbox" 
                                                                    value="1" 
                                                                    <?php checked(1, $settings['rules']['redirection']['disable']['taxonomies'], true); ?>
                                                                    />
                                                                <?php _e('Disable', 'wp404-auto-redirect'); ?>
                                                            </label>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Never redirect to terms archives.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                            
                                                <tr class="wp404arsp_settings_taxonomies">
                                                    <th scope="row"><?php _e('Exclude Term Meta', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Exclude Term Meta', 'wp404-auto-redirect'); ?></span></legend>
                                                            <label for="wp404arsp_settings_rules_redirection_exclude_term_meta">
                                                                <input 
                                                                    name="wp404arsp_settings[rules][redirection][exclude][term_meta]" 
                                                                    id="wp404arsp_settings_rules_redirection_exclude_term_meta" 
                                                                    type="checkbox" 
                                                                    value="1" 
                                                                    <?php checked(1, $settings['rules']['redirection']['exclude']['term_meta'], true); ?>
                                                                    />
                                                                <?php _e('Enable', 'wp404-auto-redirect'); ?>
                                                            </label>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Exclude terms with the term meta: <code>wp404arsp_no_redirect = 1</code> from possible redirections.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                                <tr class="wp404arsp_settings_taxonomies">
                                                    <th scope="row"><?php _e('Exclude Taxonomie(s)', 'wp404-auto-redirect'); ?></th>
                                                    <td>
                                                        <fieldset>
                                                            <legend class="screen-reader-text"><span><?php _e('Exclude Taxonomie(s)', 'wp404-auto-redirect'); ?></span></legend>
                                                            <div id="wp404arsp_settings_rules_redirection_exclude_taxonomies">
                                                                <?php foreach(get_taxonomies(array('public' => true), 'objects') as $taxonomy) { ?>
                                                                    <?php 
                                                                    $checked = '';
                                                                    if( 
                                                                        isset($settings['rules']['redirection']['exclude']['taxonomies']) && 
                                                                        is_array($settings['rules']['redirection']['exclude']['taxonomies']) && 
                                                                        in_array($taxonomy->name, $settings['rules']['redirection']['exclude']['taxonomies'])
                                                                    )
                                                                        $checked = 'checked="checked"'; ?>
                                                                    <div><input type="checkbox" name="wp404arsp_settings[rules][redirection][exclude][taxonomies][]" id="wp404arsp_settings_rules_redirection_exclude_taxonomies_<?php echo $taxonomy->name; ?>" value="<?php echo $taxonomy->name; ?>" <?php echo $checked; ?> />
                                                                    <label for="wp404arsp_settings_rules_redirection_exclude_taxonomies_<?php echo $taxonomy->name; ?>"><?php echo $taxonomy->label; ?></label></div>
                                                                <?php } ?>
                                                            </div>
                                                        </fieldset>
                                                        <p class="description"><?php _e('Exclude one or multiple taxonomies from possible redirections.', 'wp404-auto-redirect'); ?></p>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                            
                            <!-- Tab: Preview -->
                            <div class="nav-tab-panel" id="preview">
                            
                                <div id="wp404arsp_settings_redirection_preview">
                                    <div class="postbox">
                                        <div class="inside">
                                            <table class="form-table">
                                                <tbody>
                                                
                                                    <tr>
                                                        <th scope="row"><?php echo home_url(); ?></th>
                                                        <td>
                                                            <input class="request" type="text" value="/example-url" />
                                                            <p class="description"><?php _e('Enter the URL you would like to test, starting with <code>/</code>.', 'wp404-auto-redirect'); ?></p>
                                                            
                                                            <p class="submit">
                                                                <?php submit_button(__('Preview URL', 'wp404-auto-redirect'), 'secondary', '', false); ?>
                                                                <span class="loading spinner"></span>
                                                            </p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <div class="results"></div>
                                            
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            
                            <!-- Tab: Hooks -->
                            <div class="nav-tab-panel" id="hooks">
                            
                                <div class="postbox">
                                    <div class="inside">
                                        <p><strong>Note:</strong> If you don't know about filters & actions, please read the official <a href="https://codex.wordpress.org/Plugin_API" target="_blank">WordPress Plugin API</a>.</p>

                                        <h3>Filter: wp404arsp/init</h3>

                                        <p>This filter is applied at the initialization of the plugin, in the <code>template_redirect</code> action. By default, <code>$init = true</code> which means that the plugin will take action when a 404 is about to be displayed. If is set to <code>false</code>, then le plugin will stop it's initialization. The second argument: <code>$request_uri</code> is the requested URI sent to the browser.</p>

                                        <p>Returning <code>$init</code> as a boolean is <strong>mandatory</strong>.</p>

                                        <p><strong>Usage example:</strong></p>
<pre><code style="display:block; white-space:pre-wrap;">add_filter('wp404arsp/init', 'my_404_no_init', 10, 2);
function my_404_no_init($init, $request_uri){
    if($request_uri == 'https://www.my-website.com/custom-page')
        $init = false;
        
    return $init;
}</code></pre>
                                    </div>
                                </div>
                                
                                <div class="postbox">
                                    <div class="inside">

                                        <h3>Filter: wp404arsp/redirect</h3>

                                        <p>This filter is applied right before the plugin sends a redirection. You can use it to set a custom behavior depending on multiple factors. The array's key <code>$args['url']</code> will be used as the redirection's URI. If the key <code>$args['url']</code> is set to <code>false</code>, the plugin's fallback behavior will be bypassed and the default 404 page will be displayed.

                                        <p>The second argument: <code>$settings</code> is an array of the plugin's settings.</p>

                                        <p>Returning an <code>$args</code> array is <strong>mandatory</strong>.</p>

                                        <p><strong>Args array structure:</strong></p>
<pre><code style="display:block; white-space:pre-wrap;">Array(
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
)</code></pre>
                                        <p><strong>Usage example:</strong></p>
<pre><code style="display:block; white-space:pre-wrap;">add_filter('wp404arsp/redirect', 'my_404_redirect', 10, 2);
function my_404_redirect($args, $settings){
    if($args['request']['full'] == '/this-is-404-page')
        $args['url'] = 'https://www.my-website.com/an-another-fallback-page';
        
    return $args;
}</code></pre>
                                    </div>
                                </div>
                                
                                <div class="postbox">
                                    <div class="inside">

                                        <h3>Action: wp404arsp/after_redirect</h3>

                                        <p>This action is called right after a redirection is sent to the browser. You can use it to perform custom actions.</p>

                                        <p><strong>Usage example:</strong></p>
<pre><code style="display:block; white-space:pre-wrap;">add_action('wp404arsp/after_redirect', 'my_404_after_redirect', 10, 2);
function my_404_after_redirect($args, $settings){
    // Send me an e-mail
    wp_mail(
        'my@email.com', 
        'WP 404 Auto Redirect: New redirection', 
        'Hi! New redirection from ' . $args['request']['full'] . ' to ' . $args['url'], 
        array('Content-Type: text/html; charset=UTF-8')
    );
    
    return;
}</code></pre>
                                    </div>
                                </div>
                                
                            </div>
                            
                        </div>
                        
                        <div class="postbox">
                            <div class="inside">
                                <p class="submit">
                                    <?php submit_button(__('Save Settings', 'wp404-auto-redirect'), 'primary', '', false); ?>
                                </p>
                            </div>
                        </div>
                        
                    </form>
					
				</div>

				<div id="postbox-container-1" class="postbox-container">
					<div class="meta-box-sortables">
						<div class="postbox">

							<div class="inside">
								<img src="<?php echo plugins_url('assets/logo.png', __FILE__); ?>" class="logo" />

								<p><?php _e('Found a bug? Need help? Head over the <a href="https://wordpress.org/plugins/wp-404-auto-redirect-to-similar-post/" target="_blank">official plugin page</a>.', 'wp404-auto-redirect'); ?></p>
								
								<hr />
								
								<p><?php _e('Enjoying this plugin? Please rate it. It\'s always much appreciated!', 'wp404-auto-redirect'); ?></p>
								<p>
									<a href="https://wordpress.org/support/plugin/wp-404-auto-redirect-to-similar-post/reviews/#new-post" target="_blank" class="button"><?php _e('Rate the plugin', 'wp404-auto-redirect'); ?></a>
								</p>
							</div>
							
						</div>
					</div>
				</div>

			</div>
			<br class="clear">
			
		</div>
	</div>
<?php }

$wp404arsp_settings = get_option('wp404arsp_settings');
$wp404arsp_priority = isset($wp404arsp_settings['priority']) ? $wp404arsp_settings['priority'] : 999;

add_action('template_redirect', 'wp404arsp_init', $wp404arsp_priority);
function wp404arsp_init(){
    if(!is_404())
        return;
    
    if(wp_doing_ajax())
        return;
    
    if(is_admin())
        return;
    
    if(!isset($_SERVER['REQUEST_URI']) || empty($_SERVER['REQUEST_URI']))
        return;
    
    if(isset($_SERVER['SCRIPT_URI']) && !empty($_SERVER['SCRIPT_URI']) && $_SERVER['SCRIPT_URI'] == admin_url('admin-ajax.php'))
        return;
    
    if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')
        return;
    
    if(!apply_filters('wp404arsp/init', true, $_SERVER['REQUEST_URI']))
        return;
    
    wp404arsp_request($_SERVER['REQUEST_URI']);
}

function wp404arsp_request($request, $preview = false){
	
	$query = array();
	$query['request']['full'] = urldecode(htmlspecialchars($request));
	$query['preview'] = $preview;
	
	if(preg_match('#/(?<slug>page|paged)/(?<page>[0-9]+)/?$#i', $request, $pagination)){
		$request_no_pagination = str_replace($pagination[0], '', $request);
		$query['request']['pagination'] = array(
			'full' => $pagination[0],
			'slug' => $pagination['slug'],
			'page' => $pagination['page']
		);
	}
	
	$path 				= pathinfo(urldecode(htmlspecialchars(strtok($request, '?'))));
	$path['filename'] 	= wp404arsp_sanitize(pathinfo(basename($request), PATHINFO_FILENAME));
	$path['dirname'] 	= trim($path['dirname'], '/');
	$path['dirname'] 	= trim($path['dirname'], '\\');

	$query['request']['dirname'] 	= $path['dirname'];
	$query['request']['filename'] 	= $path['filename'];
	$query['request']['extension'] = (!empty($path['extension'])) ? $path['extension'] : '';
	
	// Pagination found, try the URL without pagination
	if(!empty($query['request']['pagination']))
		return wp404arsp_redirect(
            array_merge($query, array(
                'url' => home_url() . $request_no_pagination,
                'why' => "Pagination found in the requested URL. Trying to reach same URL without pagination."
            ))
        );
	
	wp404arsp_setup($query);

}

function wp404arsp_setup($query){
	if(!isset($query['request']['full']) || empty($query['request']['full']))
		return;
    
    $settings = wp404arsp_get_settings();
	$query['process']['request'] = $query['request']['full'];
	
	global $wp_query;
	$current_wp_query = $wp_query->query;

	if(isset($current_wp_query['post_type'])){
		
		$query['process']['post_type'] = $current_wp_query['post_type'];
		$post_type = get_post_type_object($current_wp_query['post_type']);
		if( stripos($query['request']['full'], $post_type->rewrite['slug']) !== false )
			$query['process']['request'] = str_replace('//', '/', substr_replace($query['request']['full'], '', stripos($query['request']['full'], $post_type->rewrite['slug']), strlen($post_type->rewrite['slug'])));
		
		elseif( stripos($query['request']['full'], $post_type->has_archive) !== false )
			$query['process']['request'] = str_replace('//', '/', substr_replace($query['request']['full'], '', stripos($query['request']['full'], $post_type->has_archive), strlen($post_type->has_archive)));
	}
	
	$query['process']['keywords']['sanitized'] = wp404arsp_sanitize(str_replace('.' . $query['request']['extension'], '', $query['process']['request']));
	
	$keywords = explode('/', trim($query['process']['request'], '/'));
	foreach($keywords as $keyword){
		if(isset($query['request']['extension']) && !empty($query['request']['extension']))
			$keyword = str_replace('.' . $query['request']['extension'], '', $keyword);
		
		$query['process']['keywords']['explode'][] = $keyword;
	}
	$query['process']['keywords']['explode'] = array_reverse($query['process']['keywords']['explode']);
    
    $args = wp404arsp_search($query, $settings);
	return wp404arsp_redirect($args, $settings);
}

function wp404arsp_search($query, $settings){

	// Direct
    if(($get_post_types = wp404arsp_get_post_types('names')) && !empty($get_post_types)){
        foreach($get_post_types as $post_type){
            if(!$post = get_page_by_path($query['process']['keywords']['explode'][0], 'object', $post_type))
                continue;
            
            if(get_post_status($post->ID) != 'publish')
                break;
            
            if($settings['rules']['redirection']['exclude']['post_meta'] && get_post_meta($post->ID, 'wp404arsp_no_redirect', true) == '1')
                break;
            
            return array_merge($query, array(
                'score' => 'direct', 
                'id' 	=> (int)$post->ID, 
                'url' 	=> get_permalink((int)$post->ID),
                'why'	=> "Part of the requested URL already exist as post of the post_type <strong>" . get_post_type((int)$post->ID) . "</strong>"
            ));

        }
    }
	
	// Search
	$keywords = explode('-', $query['process']['keywords']['sanitized']);
	$sql = wp404arsp_search_sql(array('keywords' => $keywords));
	
		// Term
		if(empty($sql['result']) || $sql['result']['score'] < 1){
            if($settings['rules']['redirection']['disable']['taxonomies'])
                return array_merge($query, array(
                    'why' => "Nothing similar found matching the requested URL."
                ));
                
			$sql = wp404arsp_search_sql(array('keywords' => $keywords, 'mode' => 'term'));
			
			if(empty($sql['result']) || $sql['result']['score'] < 1)
				return array_merge($query, array(
                    'why' => "Nothing similar found matching the requested URL."
                ));
			
			return array_merge($query, array(
                'score' => $sql['result']['score'], 
                'id' 	=> (int)$sql['result']['term_id'], 
                'url' 	=> get_term_link((int)$sql['result']['term_id']),
                'why'	=> "No similar post found, but a similar <strong>term</strong> was found."
            ));
		}
		
		// Post
		$return = array_merge($query, array(
            'score' => $sql['result']['score'], 
            'id' 	=> (int)$sql['result']['ID'], 
            'url' 	=> get_permalink((int)$sql['result']['ID']),
            'why'	=> "Similar post of post_type <strong>" . get_post_type((int)$sql['result']['ID']) . "</strong> was found."
        ));

		// Post: If Post Type found, check other post types & compare score
		if(isset($query['process']['post_type']) && !empty($query['process']['post_type'])){
			
			$sql = wp404arsp_search_sql(array('keywords' => $keywords, 'post_type' => $query['process']['post_type']));
			if(!empty($sql['result']) && $sql['result']['score'] >= 1 && $sql['result']['score'] >= $return['score']){
				$return = array_merge($query, array(
                    'score' => $sql['result']['score'], 
                    'id' 	=> (int)$sql['result']['ID'], 
                    'url' 	=> get_permalink((int)$sql['result']['ID']),
                    'why'	=> "Similar post of post_type <strong>" . $query['process']['post_type'] . "</strong> was found."
                ));
				
			}else{
				$return['why'] = "Post of post_type <strong>" . $query['process']['post_type'] . "</strong> was found, but the highest score was found within the post_type <strong>" . get_post_type($return['id']) . "</strong>";
				
			}
			
		}
	
	return $return;
	
}

function wp404arsp_redirect($args, $settings = false){
    if(!$settings)
        $settings = wp404arsp_get_settings();
    
    $fallback = $settings['fallback']['url'];
    if($settings['fallback']['type'] == 'disabled')
        $fallback = false;
    
    if((!isset($args['url']) || empty($args['url'])))
        $args['url'] = $fallback;
    
    $args = apply_filters('wp404arsp/redirect', $args, $settings);
    if(!$args['url'])
        return;
	
	if(is_user_logged_in() && current_user_can('administrator') && ($settings['debug'] || (isset($args['preview']) && $args['preview'])))
		return wp404arsp_debug($args);

    wp404arsp_redirect_to($args, $settings);
    
	return;
}

function wp404arsp_redirect_to($args, $settings){
    // Copy/paste from legacy WP_Redirect function()
    // File: wp-includes/pluggable.php
    
    // Added: 'WP-404-Auto-Redirect: true' header
    // Added: 'wp404arsp/after_redirect' action
    // Added: PHP exit;
    
    global $is_IIS;
    
    $status = $settings['method'];
    $location = apply_filters('wp_redirect', $args['url'], $status);
    $status = apply_filters('wp_redirect_status', $status, $location);
 
    if(!$location)
        return false;
 
    $location = wp_sanitize_redirect($location);
 
    if(!$is_IIS && PHP_SAPI != 'cgi-fcgi')
        status_header($status);
 
    header("Location: $location", true, $status);
    header('WP-404-Auto-Redirect: true');
    
    do_action('wp404arsp/after_redirect', $args, $settings);
    
    exit;
}

function wp404arsp_debug($args){
	$settings   = wp404arsp_get_settings();
	$method     = $settings['method'];
    $fallback   = $settings['fallback']['type'] != 'disabled' ? $settings['fallback']['url'] : false;
	
	$title = '';
	if(isset($args['url']) && !empty($args['url'])){
		$title = 'Automatic Redirection: ' . "<a href='" . $args['url'] . "'>" . $args['url'] . "</a>" . ' (' . $method . ' Headers)';
		
	}elseif(!$fallback){
		$title = 'Fallback Redirection disabled. Displaying 404.';
		
	}else{
		$title = 'Fallback Redirection: ' . "<a href='" . $fallback . "'>" . $fallback . "</a>" . ' (' . $method . ' Headers)';
		
	}
	
	ob_start(); ?>
	
	<style type="text/css">
		.wp404arsp_debug_page{margin:0 auto; max-width:1150px; font-family: arial, sans-serif;}
		.wp404arsp_debug_page h2,
		.wp404arsp_debug_page h4{text-align:center;}
		.wp404arsp_debug_page pre{background:#f4f4f4; padding:15px; overflow:auto;}
		.wp404arsp_debug_page a{color:blue;}
		.wp404arsp_debug_page p{font-size:12px;}
	</style>
	<div class="wp404arsp_debug_page">
		<?php if(!isset($args['preview'])){ ?>
			<h2>WP 404 Auto Redirect to Similar Post</h2>
			<p>This is the <strong>debug console</strong> of WP 404 Auto redirect to Similar Post Plugin which is only visible to administrators. Head over your <a href="<?php echo admin_url('options-general.php?page=wp-404-auto-redirect'); ?>">settings page</a> if you would like to disable it.</p>
			<hr />
		<?php } ?>
		<pre>Requested URL: <a href="<?php echo home_url(); ?><?php echo $args['request']['full']; ?>"><?php echo home_url(); ?><?php echo $args['request']['full']; ?></a><br />
<?php echo $title; ?><br />
Details: <?php echo $args['why']; ?></pre>
		<pre><?php print_r($args); ?></pre>
	</div>
	
	<?php 
    echo ob_get_clean();
    exit; 
}

function wp404arsp_search_sql($args = array()){
	global $wpdb;
    
    $settings = wp404arsp_get_settings();
	$args = wp_parse_args($args, array(
        'keywords' 	=> null,
        'mode' 		=> null,
        'post_type' => null,
	));
	
	if(empty($args['mode']) || !empty($args['post_type'])){

		$sql = "SELECT p.ID, ";
		foreach($args['keywords'] as $k){
			$sql .= "
			if(INSTR(LCASE(p.post_name), '" . $k . "'), 1, 0) + ";
		}

		$sql .= "0 AS score FROM " . $wpdb->posts . " AS p";
        
            if($settings['rules']['redirection']['exclude']['post_meta']){
                $sql .= "
                INNER JOIN " . $wpdb->postmeta . " AS pm ON(p.ID = pm.post_id)
                WHERE p.post_status = 'publish' AND (pm.meta_key = 'wp404arsp_no_redirect' AND pm.meta_value != '1') AND ";
                
            }else{
                $sql .= "
                WHERE p.post_status = 'publish' AND ";
                
            }
			
			if(!empty($args['post_type'])){
				$sql .= "
				p.post_type = '" . $args['post_type'] . "'";
				
			}else{

                if(($get_post_types = wp404arsp_get_post_types('names')) && !empty($get_post_types)){
                    foreach($get_post_types as $pt){
                        $post_types[] = "
                        p.post_type = '" . $pt . "'";
                    }
                    $sql .= '(' . implode(' OR ', $post_types) . ')';
                }
				
			}
				
		$sql .= " 
		ORDER BY score DESC, post_modified DESC LIMIT 1";
	
	}elseif($args['mode'] == 'term'){
		
		$sql = "SELECT t.term_id, ";

		foreach($args['keywords'] as $k){
			$sql .= "
			if(INSTR(LCASE(t.slug), '" . $k . "'), 1, 0) + ";
		}

		$sql .= "
		0 AS score FROM " . $wpdb->terms . " AS t";
        
        $sql .= "
        INNER JOIN " . $wpdb->term_taxonomy . " AS tt ON(t.term_id = tt.term_id)";
        
        if($settings['rules']['redirection']['exclude']['term_meta']){
            $sql .= "
            INNER JOIN " . $wpdb->termmeta . " AS tm ON(t.term_id = tm.term_id)";
        }
        
        if(($get_taxonomies = wp404arsp_get_taxonomies('names')) && !empty($get_taxonomies)){
            foreach($get_taxonomies as $tax){
                $taxonomies[] = "
                tt.taxonomy = '" . $tax . "'";
            }
            $sql .= '
            WHERE (' . implode(' OR ', $taxonomies) . ')';
            
            if($settings['rules']['redirection']['exclude']['term_meta']){
                $sql .= "
                AND (tm.meta_key = 'wp404arsp_no_redirect' AND tm.meta_value != '1')";
            }
        }
        
        $sql .= "
        ORDER BY score DESC LIMIT 1";
		
	}
	
	return array(
        'result' => $wpdb->get_row($sql, 'ARRAY_A'),
        'dump' => $sql
    );
}

add_action('wp_ajax_wp404arsp_ajax_preview', 'wp404arsp_ajax_preview');
function wp404arsp_ajax_preview() {
	if(!current_user_can('administrator'))
		return;
	
	$request = $_POST['request'];
	wp404arsp_request($request, true);
	wp_die();
}

function wp404arsp_sanitize($input){
	return sanitize_title(str_replace(array('_', '/'), '-', $input));
}

function wp404arsp_get_settings(){
    $option = get_option('wp404arsp_settings');
	$return = wp404arsp_wp_parse_args_recursive($option, array(
        'debug'     => null,
        'logs'      => null,
        'method'    => 301,
        'priority'  => 999,
        'fallback'  => array(
            'type'      => 'home',
            'url'       => home_url(),
            'home_url'  => home_url(),
        ),
        'rules'     => array(
            'redirection'   => array(
                'exclude'   => array(
                    'post_types'    => array(),
                    'post_meta'     => null,
                    'taxonomies'    => array(),
                    'term_meta'     => null,
                ),
                'disable'   => array(
                    'taxonomies'    => null
                )
            ),
        )
    ));
    
    if($return['fallback']['type'] == 'home')
        $return['fallback']['url'] = home_url();
    
    if(((int)$return['method'] != 301) && ((int)$return['method'] != 302))
        $return['method'] = 301;
    
    return $return;
}

function wp404arsp_wp_parse_args_recursive(&$a, $b){
    $a = (array) $a;
    $b = (array) $b;
    $result = $b;
    
    foreach($a as $k => &$v){
        if(is_array($v) && isset($result[$k])){
            $result[$k] = wp404arsp_wp_parse_args_recursive($v, $result[$k]);
        }else{
            $result[$k] = $v;
        }
    }
    
    return $result;
}

function wp404arsp_get_post_types($type = 'names'){
    $settings = wp404arsp_get_settings();
    $get_post_types = get_post_types(array('public' => true), $type);
    
    // No exclude
    if( !isset($settings['rules']['redirection']['exclude']['post_types']) || !is_array($settings['rules']['redirection']['exclude']['post_types']) || empty($settings['rules']['redirection']['exclude']['post_types']) )
        return $get_post_types;
    
    // Exclude
    $filtered_post_types = array();
    foreach($get_post_types as $post_type){
        $search = $post_type;
        if($type == 'objects')
            $search = $post_type->name;
        
        if(in_array($search, $settings['rules']['redirection']['exclude']['post_types']))
            continue;
        
        $filtered_post_types[] = $search;
    }
    
    return $filtered_post_types;
}

function wp404arsp_get_taxonomies($type = 'names'){
    $settings = wp404arsp_get_settings();
    $get_taxonomies = get_taxonomies(array('public' => true), $type);
    
    // No exclude
    if( !isset($settings['rules']['redirection']['exclude']['taxonomies']) || !is_array($settings['rules']['redirection']['exclude']['taxonomies']) || empty($settings['rules']['redirection']['exclude']['taxonomies']) )
        return $get_taxonomies;
    
    // Exclude
    $filtered_taxonomies = array();
    foreach($get_taxonomies as $taxonomy){
        $search = $taxonomy;
        if($type == 'objects')
            $search = $taxonomy->name;
        
        if(in_array($search, $settings['rules']['redirection']['exclude']['taxonomies']))
            continue;
        
        $filtered_taxonomies[] = $search;
    }
    
    return $filtered_taxonomies;
}

function wp404arsp_remove_stop_words($input){
	$words = array('a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'arent', 'as', 'at', 'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by', 'cant', 'cannot', 'could', 'couldnt', 'did', 'didnt', 'do', 'does', 'doesnt', 'doing', 'dont', 'down', 'during', 'each', 'few', 'for', 'from', 'further', 'had', 'hadnt', 'has', 'hasnt', 'have', 'havent', 'having', 'he', 'hed', 'hell', 'hes', 'her', 'here', 'heres', 'hers', 'herself', 'him', 'himself', 'his', 'how', 'hows', 'i', 'id', 'ill', 'im', 'ive', 'if', 'in', 'into', 'is', 'isnt', 'it', 'its', 'itself', 'lets', 'me', 'more', 'most', 'mustnt', 'my', 'myself', 'no', 'nor', 'not', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'ought', 'our', 'ours', 'ourselves', 'out', 'over', 'own', 'same', 'shant', 'she', 'shed', 'shell', 'shes', 'should', 'shouldnt', 'so', 'some', 'such', 'than', 'that', 'thats', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'there', 'theres', 'these', 'they', 'theyd', 'theyll', 'theyre', 'theyve', 'this', 'those', 'to', 'too', 'under', 'until', 'up', 'very', 'was', 'wasnt', 'we', 'wed', 'well', 'were', 'weve', 'werent', 'what', 'whats', 'when', 'whens', 'where', 'wheres', 'which', 'while', 'who', 'whos', 'whom', 'why', 'whys', 'with', 'wont', 'would', 'wouldnt', 'you', 'youd', 'youll', 'youre', 'youve', 'your', 'yours', 'category', 'page', 'paged');
	
	if(is_array($input)){
		$return = array_diff($input, $words);
		
		foreach($return as $key => $val){
			if(is_numeric($val))
				unset($return[$key]);
		}
		
		return array_values($return);
		
	}else{
		return preg_replace('/\b('.implode('|', $words).')\b/', '', $input);
		
	}
}