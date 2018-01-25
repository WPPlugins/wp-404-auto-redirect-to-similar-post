<?php
/**
 * Plugin Name: WP 404 Auto Redirect to Similar Post
 * Description: Automatically Redirect any 404 to a Similar Post based on the Title, Post Type, Category & Taxonomy using 301 Redirects!
 * Author: 		hwk-fr
 * Version: 	0.7.7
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
		<hr class="wp-header-end">
		
		<div id="poststuff">
			<div id="post-body" class="metabox-holder columns-2">

				<div id="post-body-content">
					<div class="meta-box-sortables ui-sortable">
						
						<div class="postbox">
							<h2 class="hndle"><span>Settings</span></h2>
							<form method="post" action="options.php">
								<?php 
								settings_fields('wp404arsp_settings');
								do_settings_sections('wp404arsp_settings');
								$settings = wp404arsp_get_settings();
								?>
								
								<div class="inside">
									<table class="form-table">
										<tbody>
										
											<tr>
												<th scope="row">Debug Mode</th>
												<td>
													<fieldset>
														<legend class="screen-reader-text"><span>Debug</span></legend>
														<label for="wp404arsp_settings_debug">
															<input name="wp404arsp_settings[debug]" id="wp404arsp_settings_debug" value="1" type="checkbox" <?php if($settings['debug'] == "1") echo "checked"; ?>>
															Activate
														</label>
													</fieldset>
													<p class="description">Display the Debug Console instead of being redirected. <code>Administrators</code> only.</p>
												</td>
											</tr>
											
											<tr>
												<th scope="row">Fallback Behavior</th>
												<td>
													<fieldset>
                                                        <legend class="screen-reader-text"><span>Default Redirection if nothing similar is found.</span></legend>
                                                        <label for="wp404arsp_settings_fallback_type">
                                                            <select name="wp404arsp_settings[fallback][type]" id="wp404arsp_settings_fallback_type">
                                                                <option value="home" <?php if($settings['fallback']['type'] == 'home') echo "selected"; ?>>Redirect to Homepage</option>
                                                                <option value="custom" <?php if($settings['fallback']['type'] == 'custom') echo "selected"; ?>>Custom Redirection</option>
                                                                <option value="disabled" <?php if($settings['fallback']['type'] == 'disabled') echo "selected"; ?>>Default 404</option>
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
													<p class="description">If nothing similar is found, this behavior will be applied.</p>
												</td>
											</tr>
											
											<tr>
												<th scope="row">Redirect Headers</th>
												<td>
                                                    <fieldset>
                                                        <legend class="screen-reader-text"><span>Redirection Headers.</span></legend>
                                                        <label for="wp404arsp_settings_method">
                                                            <select name="wp404arsp_settings[method]" id="wp404arsp_settings_method">
                                                                <option value="301" <?php if($settings['method'] == '301') echo "selected"; ?>>301 method</option>
                                                                <option value="302" <?php if($settings['method'] == "302") echo "selected"; ?>>302 method</option>
                                                            </select>
                                                        </label>
                                                    </fieldset>
													<p class="description">Learn more about <a href="https://en.wikipedia.org/wiki/List_of_HTTP_status_codes" target="_blank">HTTP headers & redirections</a>.</p>
												</td>
											</tr>
											
											<tr>
												<th scope="row">Exclude Post Type(s)</th>
												<td>
                                                    <fieldset>
                                                        <legend class="screen-reader-text"><span>Exclude one or multiple post types from possible redirections.</span></legend>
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
                                                    <p class="description">Exclude one or multiple post types from possible redirections.</p>
												</td>
											</tr>
											
										</tbody>
									</table>
									
									<p class="submit">
										<?php submit_button('Save Settings', 'primary', '', false); ?>
									</p>
								</div>
							</form>
						</div>
						
						<div id="wp404arsp_settings_redirection_preview">
							<div class="postbox">
								<h2 class="hndle"><span>Redirection Preview</span></h2>
								<div class="inside">
									<table class="form-table">
										<tbody>
										
											<tr>
												<th scope="row"><?php echo home_url(); ?></th>
												<td>
													<input class="request" type="text" value="/example-url" />
													<p class="description">Enter the URL you would like to test, starting with <code>/</code>.</p>
												</td>
											</tr>
										</tbody>
									</table>
									
									<p class="submit">
										<?php submit_button('Preview URL', 'secondary', '', false); ?>
                                        <span class="loading spinner"></span>
									</p>
									
									<div class="results"></div>
									
								</div>
							</div>
						</div>
						
					</div>
					
				</div>

				<div id="postbox-container-1" class="postbox-container">
					<div class="meta-box-sortables">
						<div class="postbox">

							<div class="inside">
								<img src="<?php echo plugins_url('assets/logo.png', __FILE__); ?>" class="logo" />

								<p>Found a bug? Need help? Head over the <a href="https://wordpress.org/plugins/wp-404-auto-redirect-to-similar-post/" target="_blank">official plugin page</a>.</p>
								
								<hr />
								
								<p>Enjoying this plugin? Please rate it. It's always much appreciated!</p>
								<p>
									<a href="https://wordpress.org/support/plugin/wp-404-auto-redirect-to-similar-post/reviews/#new-post" target="_blank" class="button">Rate the plugin</a>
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

add_action('template_redirect', 'wp404arsp_init', 999);
function wp404arsp_init(){
	if( 
        !is_404() || 
        wp_doing_ajax() || 
        is_admin() || 
        ( !isset($_SERVER['REQUEST_URI']) || empty($_SERVER['REQUEST_URI']) ) ||
        ( isset($_SERVER['SCRIPT_URI']) && !empty($_SERVER['SCRIPT_URI']) && $_SERVER['SCRIPT_URI'] == admin_url('admin-ajax.php') ) || 
        ( isset($_SERVER['HTTP_X_REQUESTED_WITH']) && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' )
    )
	return;
	
	wp404arsp_request($_SERVER['REQUEST_URI']);
}

function wp404arsp_request($request, $preview = false){
	
	$query 						= array();
	$query['request']['full'] 	= urldecode(htmlspecialchars($request));
	
	if($preview)
		$query['preview'] = true;
	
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
		return wp404arsp_redirect(array_merge( $query, array(
															'url' => home_url() . $request_no_pagination,
															'why'	=> "Pagination found in the requested URL. Trying to reach same URL without pagination."
															)) 
								);
	
	wp404arsp_setup($query);

}

function wp404arsp_setup($query){
	
	if(!isset($query['request']['full']) || empty($query['request']['full']))
		return;
	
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

	return wp404arsp_redirect(wp404arsp_search($query));
	
}

function wp404arsp_search($query){
	
	// Direct
    if( ($get_post_types = wp404arsp_get_post_types('names')) && !empty($get_post_types) ){
        foreach($get_post_types as $post_type){
            if($post = get_page_by_path($query['process']['keywords']['explode'][0], 'object', $post_type))
                return array_merge( $query, array(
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
			$sql = wp404arsp_search_sql(array('keywords' => $keywords, 'mode' => 'term'));
			
			if(empty($sql['result']) || $sql['result']['score'] < 1)
				return array_merge( $query, array(
											'why'	=> "Nothing similar found matching the requested URL."
									)
				);
			
			return array_merge( $query, array(
												'score' => $sql['result']['score'], 
												'id' 	=> (int)$sql['result']['term_id'], 
												'url' 	=> get_term_link((int)$sql['result']['term_id']),
												'why'	=> "No similar post found, but a similar <strong>term</strong> was found."
										)
			);
		}
		
		// Post
		$return = array_merge( $query, array(
											'score' => $sql['result']['score'], 
											'id' 	=> (int)$sql['result']['ID'], 
											'url' 	=> get_permalink((int)$sql['result']['ID']),
											'why'	=> "Similar post of post_type <strong>" . get_post_type((int)$sql['result']['ID']) . "</strong> was found."
									)
		);

		// Post: If Post Type found, check other post types & compare score
		if(isset($query['process']['post_type']) && !empty($query['process']['post_type'])){
			
			$sql = wp404arsp_search_sql(array('keywords' => $keywords, 'post_type' => $query['process']['post_type']));
			if(!empty($sql['result']) && $sql['result']['score'] >= 1 && $sql['result']['score'] >= $return['score']){
				$return = array_merge( $query, array(
											'score' => $sql['result']['score'], 
											'id' 	=> (int)$sql['result']['ID'], 
											'url' 	=> get_permalink((int)$sql['result']['ID']),
											'why'	=> "Similar post of post_type <strong>" . $query['process']['post_type'] . "</strong> was found."
									)
				);
				
			}else{
				$return['why'] = "Post of post_type <strong>" . $query['process']['post_type'] . "</strong> was found, but the highest score was found within the post_type <strong>" . get_post_type($return['id']) . "</strong>";
				
			}
			
		}
	
	return $return;
	
}

function wp404arsp_redirect($args){
	$settings   = wp404arsp_get_settings();
	$method     = $settings['method'];
	$fallback 	= $settings['fallback']['type'] != 'disabled' ? $settings['fallback']['url'] : false;
	
	if( is_user_logged_in() && current_user_can('manage_options') && ($settings['debug'] || (isset($args['preview']) && $args['preview'])) )
		return wp404arsp_debug($args);
	
	if(isset($args['url']) && !empty($args['url'])){
		wp_redirect($args['url'], $method);
        exit;
    }

	if($fallback){
		wp_redirect($fallback, $method);
        exit;
    }
	
	return;
	
}

function wp404arsp_debug($args){
	$settings   = wp404arsp_get_settings();
	$method     = $settings['method'];
    $fallback    = $settings['fallback']['type'] != 'disabled' ? $settings['fallback']['url'] : false;
	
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
	
	<?php echo ob_get_clean(); exit; 
}

function wp404arsp_search_sql($args = array()){
	global $wpdb;
    $settings   = wp404arsp_get_settings();
	$args       = wp_parse_args($args, array(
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

		$sql .= "0 as score FROM " . $wpdb->posts . " AS p 
		WHERE p.post_status = 'publish' AND ";
				
			if(!empty($args['post_type'])){
				$sql .= "
				p.post_type = '" . $args['post_type'] . "'";
				
			}else{

                if( ($get_post_types = wp404arsp_get_post_types('names')) && !empty($get_post_types) ){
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
		0 as score FROM " . $wpdb->terms . " AS t ORDER BY score DESC LIMIT 1";
		
	}
	
	return array(
				'result' 	=> $wpdb->get_row($sql, 'ARRAY_A'),
				'dump'		=> $sql
			);
}

function wp404arsp_ajax_test() {
	if( !defined('DOING_AJAX') || !DOING_AJAX || !isset($_POST['action']) || !current_user_can('manage_options') ) 
		return;
	
	$request = $_POST['request'];
	wp404arsp_request($request, true);
	die();
	
}
add_action('wp_ajax_wp404arsp_ajax_test', 'wp404arsp_ajax_test');

function wp404arsp_sanitize($input){
	return sanitize_title(str_replace(array('_', '/'), '-', $input));
}

function wp404arsp_get_settings(){
    $option = get_option('wp404arsp_settings');
	$return = wp404arsp_wp_parse_args_recursive($option, 
						array(
							'debug' 	    => null,
							'logs' 		    => null,
                            'fallback'       => array(
                                'type'      => 'home',
                                'url'       => home_url(),
                                'home_url'  => home_url(),
                            ),
                            'rules'       => array(
                                'redirection'   => array(
                                    'exclude'   => array(
                                        'post_types' => array(),
                                    ),
                                ),
                            ),
							'method' 	    => 301
						)
	);
    
    if($return['fallback']['type'] == 'home')
        $return['fallback']['url'] = home_url();
    
    if(((int)$return['method'] !== 301) || ((int)$return['method'] !== 302))
        $return['method'] = 301;
    
    return $return;
    
}

function wp404arsp_wp_parse_args_recursive(&$a, $b){
    $a = (array) $a;
    $b = (array) $b;
    $result = $b;
    foreach ( $a as $k => &$v ) {
        if ( is_array( $v ) && isset( $result[ $k ] ) ) {
            $result[ $k ] = wp404arsp_wp_parse_args_recursive( $v, $result[ $k ] );
        } else {
            $result[ $k ] = $v;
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