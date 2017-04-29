<?php
/**
 * Plugin Name: WP 404 Auto Redirect to Similar Post
 * Description: Automatically Redirect any 404 to a Similar Post based on the Title, Post Type, Category & Taxonomy using 301 Redirects!
 * Author: 		hwk-fr
 * Version: 	0.3.2
 * Author URI: 	http://hwk.fr
 */

if(!defined('ABSPATH'))
  die('You are not allowed to call this page directly.');

function wp404arsp_settings(){
	$return['debug'] = false;
	return $return;
}

add_action('template_redirect', 'wp404arsp');
function wp404arsp(){
	global $wpdb, $wp_query;
	
	if(!is_404() || (defined('DOING_AJAX') && DOING_AJAX))
		return;
	
	$wp404arsp_query = wp404arsp_query_setup($_SERVER['REQUEST_URI'], $wp_query);
	
	if(!empty($wp404arsp_query['wp_query']['post_type'])){
		$args = array(
						array(
								'method' 		=> 'sql',
								'search' 		=> $wp404arsp_query['post_name']['exploded'],
								'post_type' 	=> $wp404arsp_query['wp_query']['post_type'],
								'query'			=> $wp404arsp_query
						),
						array(
								'method' 		=> 'metaphone',
								'search' 		=> $wp404arsp_query['post_name']['exploded'],
								'post_type' 	=> $wp404arsp_query['wp_query']['post_type'],
								'query'			=> $wp404arsp_query
						),
						array(
								'method' 		=> 'like',
								'search' 		=> $wp404arsp_query['post_name']['exploded'],
								'post_type' 	=> $wp404arsp_query['wp_query']['post_type'],
								'query'			=> $wp404arsp_query
						),
		);
		
		foreach($args as $arg){
			wp404arsp_search($arg);
		}
		
	}
	
	if(!empty($wp404arsp_query['wp_query']['category']) && !empty($wp404arsp_query['wp_query']['paged'])){
		
		$args = array(
				'method' 		=> 'category',
				'search' 		=> $wp404arsp_query['post_name']['imploded'],
				'category' 		=> $wp404arsp_query['wp_query']['category'],
				'name' 			=> (!empty($wp404arsp_query['wp_query']['name']) ? $wp404arsp_query['wp_query']['name'] : ''),
				'paged' 		=> $wp404arsp_query['wp_query']['paged'],
				'query'			=> $wp404arsp_query
		);
		
		wp404arsp_search($args);
		
	}
	
	if(!empty($wp404arsp_query['wp_query']['taxonomy']) && !empty($wp404arsp_query['wp_query']['term']) && !empty($wp404arsp_query['wp_query']['paged'])){
		
		$args = array(
				'method' 		=> 'taxonomy',
				'search' 		=> $wp404arsp_query['post_name']['imploded'],
				'taxonomy' 		=> $wp404arsp_query['wp_query']['taxonomy'],
				'term' 			=> (!empty($wp404arsp_query['wp_query']['term']) ? $wp404arsp_query['wp_query']['term'] : ''),
				'paged' 		=> $wp404arsp_query['wp_query']['paged'],
				'query'			=> $wp404arsp_query
		);
		
		wp404arsp_search($args);
		
	}
	
	$args = array(
					array(
							'method' 		=> 'post_types',
							'search' 		=> $wp404arsp_query['post_name']['imploded'],
							'query'			=> $wp404arsp_query
					),
					array(
							'method' 		=> 'post_types',
							'search' 		=> $wp404arsp_query['path']['imploded'],
							'query'			=> $wp404arsp_query
					),
					array(
							'method' 		=> 'sql',
							'search' 		=> $wp404arsp_query['post_name']['exploded'],
							'query'			=> $wp404arsp_query
					),
					array(
							'method' 		=> 'metaphone',
							'search' 		=> $wp404arsp_query['post_name']['exploded'],
							'query'			=> $wp404arsp_query
					),
					array(
							'method' 		=> 'like',
							'search' 		=> $wp404arsp_query['post_name']['exploded'],
							'query'			=> $wp404arsp_query
					),
	);
	
	foreach($args as $arg){
		wp404arsp_search($arg);
	}
	
	wp404arsp_redirect('/', 'home', 'Go home, you\'re drunk.');
	
	
}

function wp404arsp_query_setup($query, $wp_query){
	
	$path = pathinfo( urldecode( htmlspecialchars( strtok($query, '?') ) ) );
	$path['dirname'] = ltrim($path['dirname'], '/');
	$path['directories'] = explode('/', $path['dirname']);
	foreach($path['directories'] as $k => $v){
		$path['directories'][$k] = sanitize_title($v);
	}
	
	$return = array();
	$return['post_name']['imploded'] = sanitize_title( urldecode( htmlspecialchars( pathinfo( basename( strtok($query, '?') ), PATHINFO_FILENAME) ) ) );
	$return['post_name']['exploded'] = explode('-', $return['post_name']['imploded']);
	
	$return['path']['exploded'] = $path['directories'];
	$return['path']['exploded'][] = $return['post_name']['imploded'];
	$return['path']['imploded'] = implode('/', $return['path']['exploded']);
	
	$wp404arsp_wp_query['query'] = 		$wp_query->query;
	$wp404arsp_wp_query['query_vars'] = $wp_query->query_vars;
	
	if(!empty($wp404arsp_wp_query['query']['post_type']))
		$return['wp_query']['post_type'] = 		$wp404arsp_wp_query['query']['post_type'];
	
	if(!empty($wp404arsp_wp_query['query']['category_name'])){
		$return['wp_query']['category'] = 		$wp404arsp_wp_query['query']['category_name'];
		
		if(strpos($return['wp_query']['category'], '/') !== false){
			$return['wp_query']['category'] = reset( array_slice( explode( '/', $return['wp_query']['category'] ), -1, 1, true ) );
		}
		
	}	
	
	if(!empty($wp404arsp_wp_query['query']['paged']))
		$return['wp_query']['paged'] = 		$wp404arsp_wp_query['query']['paged'];
	
	if(!empty($wp404arsp_wp_query['query']['name']))
		$return['wp_query']['name'] = 		$wp404arsp_wp_query['query']['name'];
	
	if(!empty($wp404arsp_wp_query['query_vars']['taxonomy']))
		$return['wp_query']['taxonomy'] = 	$wp404arsp_wp_query['query_vars']['taxonomy'];
	
	if(!empty($wp404arsp_wp_query['query_vars']['taxonomy']) && !empty($wp404arsp_wp_query['query_vars'][$wp404arsp_wp_query['query_vars']['taxonomy']]))
		$return['wp_query']['term'] = 		$wp404arsp_wp_query['query_vars'][$wp404arsp_wp_query['query_vars']['taxonomy']];
	
	if(empty($return['wp_query']['post_type']) && !empty($return['wp_query']['category'])){
		$get_post_type = get_post_type_object($return['wp_query']['category']);
		if(!empty($get_post_type)){
			$return['wp_query']['post_type'] = $return['wp_query']['category'];
		}
	}
	
	// Clean permalink end /page/10/
	if(is_numeric($return['post_name']['imploded']) && count($return['path']['exploded']) > 1 && !empty($return['wp_query']['paged'])){
		if(($key = array_search($return['post_name']['imploded'], $return['path']['exploded'])) !== false) {
			unset($return['path']['exploded'][$key]);
		}
		$return['path']['exploded'] = array_values($return['path']['exploded']);
		$last = key(array_slice($return['path']['exploded'], -1, 1, true));
		$return['post_name']['imploded'] = $return['path']['exploded'][$last];
		$return['post_name']['exploded'] = explode('-', $return['path']['exploded'][$last]);
		$return['path']['imploded'] = implode('/', $return['path']['exploded']);
	}
	
	// Clean permalink end /page/
	if($return['post_name']['imploded'] == 'page' && count($return['path']['exploded']) > 1 && !empty($return['wp_query']['paged'])){
		if(($key = array_search($return['post_name']['imploded'], $return['path']['exploded'])) !== false) {
			unset($return['path']['exploded'][$key]);
		}
		$return['path']['exploded'] = array_values($return['path']['exploded']);
		$last = key(array_slice($return['path']['exploded'], -1, 1, true));
		$return['post_name']['imploded'] = $return['path']['exploded'][$last];
		$return['post_name']['exploded'] = explode('-', $return['path']['exploded'][$last]);
		$return['path']['imploded'] = implode('/', $return['path']['exploded']);
	}
	
	return $return;
	
}

function wp404arsp_redirect($post = '', $method = '', $debug = ''){
	
	$wp404arsp_settings = wp404arsp_settings();
	$wp404arsp_permalink = wp404arsp_get_permalink($post, $method);
	
	if($wp404arsp_settings['debug']){
		if(!empty($post)){
			echo "<pre>"; echo 'Redirect to: ' . $wp404arsp_permalink . ' ('.$post.' - '.$method.')' . ' - ' . $debug['search']['method'] . "</pre>";
			
		}else{
			echo "<pre>"; echo $debug['search']['method'] . ' <span style="color:#bb0000;">Failed!</span> ' . "</pre>";
		}
		
		echo "<pre>"; print_r($debug); echo "</pre>";
		echo "<hr />";
		return;
		
	}
	
	if(!empty($post)){
		wp_redirect($wp404arsp_permalink, 301);
		exit;
	}
	
	return false;
}

function wp404arsp_search($args){
	global $wpdb;
	
	if(empty($args) || !is_array($args) || empty($args['method']) || empty($args['search']))
		return false;
	
	$post = false;
	$debug = array();
	
	// All post_types
	if($args['method'] == 'post_types'){
		
		$debug['search'] = $args;
		
		$get_posts_types = get_post_types(array('public' => true), 'names');
		foreach($get_posts_types as $post_type){
			$post = get_page_by_path($args['search'], 'object', $post_type);
			if(!empty($post)){
				$post = $post->ID;
				break;
			}
		}
		
		wp404arsp_redirect($post, 'post', $debug);
		
		
	// SQL
	}elseif($args['method'] == 'sql'){

		$debug['search'] = $args;
		
		$search = wp404arsp_remove_stop_words($args['search']);
			
		$sql = "SELECT ID, ";
		foreach($search as $search_word){
			$sql .= " if(INSTR(LCASE(post_name),'" . $search_word . "'), 1, 0) + ";
		}
		$sql .= "0 as score FROM " . $wpdb->posts . " WHERE post_status = 'publish' 
		AND post_type <> 'attachment' AND post_type <> 'nav_menu_item' ";
		
		if(!empty($args['post_type'])){
			$sql .= "AND post_type = '" . $args['post_type'] . "'";
			
		}
		
		$sql .= "ORDER BY score DESC, post_modified DESC LIMIT 1";
		$debug['sql'] = $sql;
		
		$row = $wpdb->get_row($sql);
		
		$get_post = $wpdb->get_row($sql);
		if(!empty($get_post)){
			$debug['results'][] = array('id' => (int)$get_post->ID, 'url' => get_permalink($get_post->ID), 'score' => $get_post->score);
			$post = (int)$get_post->ID;
		}
		
		wp404arsp_redirect($post, 'post', $debug);
		
	
	// Metaphone
	}elseif($args['method'] == 'metaphone'){
		
		$debug['search'] = $args;
		$search_words = wp404arsp_remove_stop_words($args['search']);
			
		$search = array();
		foreach($search_words as $word){
			$search[] = metaphone($word);
		}
		
		$sql = "SELECT ID as sql_id, post_name as sql_name 
				FROM $wpdb->posts 
				WHERE post_status = 'publish' 
				AND post_type <> 'attachment' AND post_type <> 'nav_menu_item' ";
		
		if(!empty($args['post_type'])){
			$sql .= "AND post_type = '" . $args['post_type'] . "'";
		}
				
		$sql .= "ORDER BY post_modified DESC";
		
		$get_posts = $wpdb->get_results($sql);
		
		$result = array();
		if(!empty($get_posts)){
			foreach($get_posts as $row){
				$row->sql_name = wp404arsp_remove_stop_words(explode('-' , sanitize_title($row->sql_name)));
				
				$score = 0;
				$raw_name = array();
				if(!empty($row->sql_name) && count($row->sql_name) >= 2){
					foreach($row->sql_name as $name){
						$meta = metaphone($name);
						if(strlen($meta) > 1 && in_array($meta, $search)){
							$score++;
							$raw_name[] = array('word' => $name, 'metaphone' => $meta);
						}
						
					}
					if($score >= 2){
						$result[$row->sql_id] = array('rows' => $raw_name, 'score' => $score);
					}
				}
				
			}
			
			
			
			if(!empty($result)){
				arsort($result);
				reset($result);
				$post = key($result);
			}
				
			
			$debug['sql'] = $sql;
			$debug['results'] = array_slice($result, 0, 1, true);
			
			wp404arsp_redirect($post, 'post', $debug);
		}
	
	
	// Like
	}elseif($args['method'] == 'like'){
		
		$debug['search'] = $args;
		$search = wp404arsp_remove_stop_words($args['search']);
		
		foreach($search as $word){
			$words[] = "post_name LIKE '%" . $word . "%'";
		}
		$words = implode(' AND ', $words);
		
		$sql = "SELECT ID 
				FROM $wpdb->posts 
				WHERE ";
				
		$sql .= $words;
		
		$sql .= "
				AND post_status = 'publish' 
				AND post_type <> 'attachment' AND post_type <> 'nav_menu_item' " . (!empty($args['post_type']) ? "AND post_type = '" . $args['post_type'] . "'" : "") . " 
				LIMIT 1";
		$debug['sql'] = $sql;
		$post = $wpdb->get_var($sql);
		$post = (int)$post;
		wp404arsp_redirect($post, 'post', $debug);
		
		
	// Category
	}elseif($args['method'] == 'category'){
		
		$debug['search'] = $args;
		
		if(!empty($args['paged'])){
			$category = (!empty($args['name'])) ? $args['name'] : $args['category'];
			
			$get_category = get_category_by_slug($category);
			if(!empty($get_category)){
				$post = (int)$get_category->term_id;
				wp404arsp_redirect($post, 'category', $debug);
			}
		}
		
		
	// Taxonomy
	}elseif($args['method'] == 'taxonomy'){
		
		$debug['search'] = $args;
		
		if(!empty($args['taxonomy']) && !empty($args['term']) && !empty($args['paged']) ){
			$get_term = get_term_by( 'slug', $args['term'], $args['taxonomy']);
			if(!empty($get_term)){
				$post = (int)$get_term->term_id;
				wp404arsp_redirect($post, 'taxonomy', $debug);
			}
		}
		
	}
	
}

function wp404arsp_get_permalink($post, $method){
	
	$get_permalink = home_url();
	
	if($method == 'post')
		$get_permalink = get_permalink($post);
	
	if($method == 'category')
		$get_permalink = get_category_link($post);
	
	if($method == 'taxonomy')
		$get_permalink = get_term_link($post);
	
	return $get_permalink;
	
}

function wp404arsp_remove_stop_words($input){
				
	$words = array('a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'arent', 'as', 'at', 'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by', 'cant', 'cannot', 'could', 'couldnt', 'did', 'didnt', 'do', 'does', 'doesnt', 'doing', 'dont', 'down', 'during', 'each', 'few', 'for', 'from', 'further', 'had', 'hadnt', 'has', 'hasnt', 'have', 'havent', 'having', 'he', 'hed', 'hell', 'hes', 'her', 'here', 'heres', 'hers', 'herself', 'him', 'himself', 'his', 'how', 'hows', 'i', 'id', 'ill', 'im', 'ive', 'if', 'in', 'into', 'is', 'isnt', 'it', 'its', 'itself', 'lets', 'me', 'more', 'most', 'mustnt', 'my', 'myself', 'no', 'nor', 'not', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'ought', 'our', 'ours', 'ourselves', 'out', 'over', 'own', 'same', 'shant', 'she', 'shed', 'shell', 'shes', 'should', 'shouldnt', 'so', 'some', 'such', 'than', 'that', 'thats', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'there', 'theres', 'these', 'they', 'theyd', 'theyll', 'theyre', 'theyve', 'this', 'those', 'to', 'too', 'under', 'until', 'up', 'very', 'was', 'wasnt', 'we', 'wed', 'well', 'were', 'weve', 'werent', 'what', 'whats', 'when', 'whens', 'where', 'wheres', 'which', 'while', 'who', 'whos', 'whom', 'why', 'whys', 'with', 'wont', 'would', 'wouldnt', 'you', 'youd', 'youll', 'youre', 'youve', 'your', 'yours');
	
	if(is_array($input)){
		$return = array_diff($input, $words);
		return array_values($return);
		
	}else{
		return preg_replace('/\b('.implode('|', $words).')\b/', '', $input);
		
	}
}