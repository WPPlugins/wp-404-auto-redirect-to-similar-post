<?php
/**
 * Plugin Name: WP 404 Auto Redirect to Similar Post
 * Description: Automatically Redirect any 404 to a Similar Post based on the Title, Post Type, Category & Taxonomy using 301 Redirects!
 * Author: 		hwk-fr
 * Version: 	0.3
 * Author URI: 	http://hwk.fr
 */

if(!defined('ABSPATH'))
  die('You are not allowed to call this page directly.');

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
						),
						array(
								'method' 		=> 'metaphone',
								'search' 		=> $wp404arsp_query['post_name']['exploded'],
								'post_type' 	=> $wp404arsp_query['wp_query']['post_type']
						),
						array(
								'method' 		=> 'like',
								'search' 		=> $wp404arsp_query['post_name']['exploded'],
								'post_type' 	=> $wp404arsp_query['wp_query']['post_type']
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
		);
		
		wp404arsp_search($args);
		
	}
	
	$args = array(
					array(
							'method' 		=> 'post_types',
							'search' 		=> $wp404arsp_query['post_name']['imploded']
					),
					array(
							'method' 		=> 'post_types',
							'search' 		=> $wp404arsp_query['path']['imploded']
					),
					array(
							'method' 		=> 'sql',
							'search' 		=> $wp404arsp_query['post_name']['exploded']
					),
					array(
							'method' 		=> 'metaphone',
							'search' 		=> $wp404arsp_query['post_name']['exploded'],
					),
					array(
							'method' 		=> 'like',
							'search' 		=> $wp404arsp_query['post_name']['exploded'],
					),
	);
	
	foreach($args as $arg){
		wp404arsp_search($arg);
	}
	
	wp404arsp_redirect('/', 'home', 'Go to home');
	
	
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
	
	return $return;
	
}

function wp404arsp_redirect($found, $method, $debug = ''){
	
	if(!empty($found)){
		$get_permalink = home_url();
		
		if($method == 'post')
			$get_permalink = get_permalink($found);
		
		if($method == 'category')
			$get_permalink = get_category_link($found);
		
		if($method == 'taxonomy')
			$get_permalink = get_term_link($found);
		
		wp_redirect($get_permalink, 301);
		exit;
	}
	
	return false;
}

function wp404arsp_search($args){
	global $wpdb;
	
	if(empty($args) || !is_array($args) || empty($args['method']) || empty($args['search']))
		return false;
	
	$found = false;
	
	// All post_types
	if($args['method'] == 'post_types'){
		
		$get_posts_types = get_post_types(array('public' => true), 'names');
		foreach($get_posts_types as $post_type){
			$found = get_page_by_path($args['search'], 'object', $post_type);
			if(!empty($found)){
				$found = $found->ID;
				break;
			}
		}
		
		wp404arsp_redirect($found, 'post', 'path vs post_type :: strict');
		
		
	// SQL
	}elseif($args['method'] == 'sql'){
		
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
		
		$row = $wpdb->get_row($sql);
		
		$get_post = $wpdb->get_row($sql);
		if(!empty($get_post)){
			//$wp404arsp_query['loose'][] = array('id' => (int)$get_post->ID, 'url' => get_permalink($get_post->ID), 'score' => $get_post->score);
			$found = (int)$get_post->ID;
		}
		
		wp404arsp_redirect($found, 'post', 'path vs SQL LOOSE');
		
	
	// Metaphone
	}elseif($args['method'] == 'metaphone'){
		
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
							$raw_name[] = array('name' => $name, 'metaphone' => $meta);
						}
						
					}
					if($score >= 2){
						$result[$row->sql_id] = array('name' => $raw_name, 'score' => $score);
					}
				}
				
			}
			arsort($result);
			if(!empty($result)){
				reset($result);
				$found = key($result);
			}
			
			wp404arsp_redirect($found, 'post', 'post_name vs metaphone');
		}
	
	
	// Like
	}elseif($args['method'] == 'like'){
		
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
		
		$found = $wpdb->get_var($sql);
		$found = (int)$found;
		wp404arsp_redirect($found, 'post', 'SQL Post LIKE Slug');
		
		
	// Category
	}elseif($args['method'] == 'category'){
		
		if(!empty($args['paged'])){
			$category = (!empty($args['name'])) ? $args['name'] : $args['category'];
			
			$get_category = get_category_by_slug($category);
			if(!empty($get_category)){
				$found = (int)$get_category->term_id;
				wp404arsp_redirect($found, 'category', 'Direct Category');
			}
		}
		
		
	// Taxonomy
	}elseif($args['method'] == 'taxonomy'){
		
		if(!empty($args['taxonomy']) && !empty($args['term']) && !empty($args['paged']) ){
			$get_term = get_term_by( 'slug', $args['term'], $args['taxonomy']);
			if(!empty($get_term)){
				$found = (int)$get_term->term_id;
				wp404arsp_redirect($found, 'taxonomy', 'Direct Taxonomy');
			}
		}
		
	}
	
}