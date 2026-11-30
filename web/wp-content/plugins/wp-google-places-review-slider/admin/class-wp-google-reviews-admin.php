<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    WP_Google_Reviews
 * @subpackage WP_Google_Reviews/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    WP_Google_Reviews
 * @subpackage WP_Google_Reviews/admin
 * @author     Your Name <email@example.com>
 */
class WP_Google_Reviews_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugintoken    The ID of this plugin.
	 */
	private $plugintoken;
	private $_token;
	private $_default_api_token;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugintoken       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugintoken, $version ) {

		$this->_token = $plugintoken;
		$this->_default_api_token = "";
		//$this->version = $version;
		//for testing==============
		//$this->version = time();
		//===================
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in WP_Google_Reviews_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The WP_Google_Reviews_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		//only load for this plugin
		if(isset($_GET['page'])){
			// The setup wizard (wp_google-setup) brings its own styles and scripts.
			if( strpos( $_GET['page'], "wp_google-" ) !== false && 'wp_google-setup' !== $_GET['page'] ){
				//wp_enqueue_style( $this->_token."_wprev_fonta", plugin_dir_url( __FILE__ ) . 'css/font-awesome.min.css', array(), '4.7.0', 'all' );
				
				wp_register_style( 'Font_Awesome', 'https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css' );
			wp_enqueue_style('Font_Awesome');
				
				wp_enqueue_style( $this->_token."_wprev_w3", plugin_dir_url( __FILE__ ) . 'css/wprev_w3.css', array(), $this->version, 'all' );
				
				wp_enqueue_style( $this->_token, plugin_dir_url( __FILE__ ) . 'css/wprev_admin.css', array(), filemtime( plugin_dir_path( __FILE__ ) . 'css/wprev_admin.css' ), 'all' );
			}
			
			//load template styles for wp_pro-templates_posts page
			if($_GET['page']=="wp_google-templates_posts" || $_GET['page']=="wp_google-get_pro" || $_GET['page']=="wp_google-welcome"){
				//enque template styles for preview
				wp_enqueue_style( $this->_token."_style1", plugin_dir_url(dirname(__FILE__)) . 'public/css/wprev-public_combine.css', array(), $this->version, 'all' );
				if ( $_GET['page'] == 'wp_google-templates_posts' ) {
					wp_enqueue_style( $this->_token . '_pro_style_preview', plugin_dir_url( __FILE__ ) . 'css/wprev_pro_style_preview.css', array( $this->_token . '_style1' ), filemtime( plugin_dir_path( __FILE__ ) . 'css/wprev_pro_style_preview.css' ), 'all' );
				}
				
				//also load javascript for creating preview.
				wp_enqueue_script( $this->_token."_plublic_comb", plugin_dir_url(dirname(__FILE__)) . 'public/js/wprev-public-com-min.js', array( 'jquery' ), $this->version, true );

				wp_localize_script($this->_token."_plublic_comb", 'wprevpublicjs_script_vars', 
					array(
					'wpfb_nonce'=> wp_create_nonce('randomnoncestring'),
					'wpfb_ajaxurl' => admin_url( 'admin-ajax.php' ),
					'wprevpluginsurl' => WPREV_GOOGLE_PLUGIN_URL
					)
				);
				

			}

			// Star SVG styles for Analytics summary boxes
			if ( $_GET['page'] === 'wp_google-analytics' ) {
				wp_enqueue_style( $this->_token . '_style1', plugin_dir_url( dirname( __FILE__ ) ) . 'public/css/wprev-public_combine.css', array(), $this->version, 'all' );
			}
			//review list
			if($_GET['page']=="wp_google-reviews"){
				wp_enqueue_style( $this->_token."lity_min", plugin_dir_url( __FILE__ ) . 'css/lity.min.css', array(), $this->version, 'all' );
			}

			// Analytics page styles
			if ( $_GET['page'] === 'wp_google-analytics' ) {
				wp_enqueue_style( 'chart-min', plugin_dir_url( __FILE__ ) . 'css/Chart.min.css', array(), $this->version, 'all' );
				wp_enqueue_style( $this->_token . '_daterangepicker', plugin_dir_url( __FILE__ ) . 'css/daterangepicker.css', array(), $this->version, 'all' );
				wp_enqueue_style( $this->_token . '_select2', plugin_dir_url( __FILE__ ) . 'css/select2.min.css', array(), $this->version, 'all' );
				wp_enqueue_style( $this->_token . '_jqcloud', plugin_dir_url( __FILE__ ) . 'css/jqcloud.css', array(), $this->version, 'all' );
			}

			// AI Analysis sample page
			if ( $_GET['page'] === 'wp_google-ai_analysis' ) {
				wp_enqueue_style( 'chart-min', plugin_dir_url( __FILE__ ) . 'css/Chart.min.css', array(), $this->version, 'all' );
				wp_enqueue_style( $this->_token . '_style1', plugin_dir_url( dirname( __FILE__ ) ) . 'public/css/wprev-public_combine.css', array(), $this->version, 'all' );
			}
		}

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in WP_Google_Reviews_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The WP_Google_Reviews_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		

		//scripts for all pages in this plugin
		if(isset($_GET['page'])){
			// The setup wizard (wp_google-setup) brings its own styles and scripts.
			if( strpos( $_GET['page'], "wp_google-" ) !== false && 'wp_google-setup' !== $_GET['page'] ){
				//pop-up script
				wp_register_script( 'simple-popup-js',  plugin_dir_url( __FILE__ ) . 'js/wprev_simple-popup.min.js' , '', $this->version, false );
				wp_enqueue_script( 'simple-popup-js' );
			}
		}

		//scripts for get google reviews page
		if(isset($_GET['page'])){
			if($_GET['page']=="wp_google-googlesettings" || $_GET['page']=="wp_google-googleplacesapi"){
				$options = get_option('wpfbr_google_options');
				$default_key = "";
				
				if(isset($options)){
					if(empty( $options['google_api_key'] )){
						$google_api_key = $default_key;
					} 
					if (isset($options['select_google_api']) && $options['select_google_api']=="mine"){
						$google_api_key =$options['google_api_key'];
					} else {
						$google_api_key = $default_key;
					}
				} else {
					$google_api_key = $default_key;
				}
				
				
				if( ! empty($google_api_key ) )
				{
				wp_register_script( 'wpfbr_google_places_gmaps', 'https://maps.googleapis.com/maps/api/js?v=3.exp&libraries=places&key=' . esc_attr( $google_api_key ), array( 'jquery' ) );
				wp_enqueue_script( 'wpfbr_google_places_gmaps' );
				}

				//admin js
				wp_enqueue_script( $this->_token, plugin_dir_url( __FILE__ ) . 'js/wprev_getgoogle.js', array( 'jquery' ), $this->version, false );
				//used for ajax
				wp_localize_script($this->_token, 'adminjs_script_vars', 
					array(
						'wpfb_nonce'=> wp_create_nonce('randomnoncestring'),
						'ajax_url' => admin_url( 'admin-ajax.php' ),
						'i18n'     => array( 'google_auth_error' => 
						sprintf( 
						__( '%1$sGoogle API Error:%2$s Wrong Key or Maps API not added. Due to recent changes by Google you must now add the Maps API to your existing API key in order to use the Location Lookup feature of the Google Places Widget. %3$sView documentation here%4$s', 'wp-google-reviews' ), 
						'<strong>', 
						'</strong>', 
						'<br><a href="https://ljapps.com/google-places-api-key/" target="_blank" class="new-window">', 
						'</a>' 
						) ) 
					)
				);
				
			}
		}
		
		//scripts for get fb reviews page
		/*
		if(isset($_GET['page'])){
			if($_GET['page']=="wp-google-reviews"){
				//admin js
				wp_enqueue_script( $this->_token, plugin_dir_url( __FILE__ ) . 'js/wprev_admin.js', array( 'jquery' ), $this->version, false );
				//used for ajax
				wp_localize_script($this->_token, 'adminjs_script_vars', 
					array(
					'wpfb_nonce'=> wp_create_nonce('randomnoncestring')
					)
				);
			}
		}
		*/
		
		//scripts for review list page
		if(isset($_GET['page'])){
			if($_GET['page']=="wp_google-reviews"){
				global $wpdb;
				$reviews_table_name = $wpdb->prefix . 'wpfb_reviews';
				$tempquery = "select pagename from ".$reviews_table_name." WHERE type='Google' group by pagename ";
				$pagenamearray = $wpdb->get_col($tempquery);
				
				
				//admin js
				wp_enqueue_script('review_list_page-js', plugin_dir_url( __FILE__ ) . 'js/review_list_page.js', array( 'jquery' ), $this->version, false );
				
				//used for ajax
				wp_localize_script('review_list_page-js', 'adminjs_script_vars', 
					array(
					'wpfb_nonce'=> wp_create_nonce('randomnoncestring'),
					'wpfb_ajaxurl' => admin_url( 'admin-ajax.php' ),
					'pagenamearray' => json_encode($pagenamearray),
					)
				);
				
				//for media popup
				wp_enqueue_script('wpgoo_lity-js', plugin_dir_url( __FILE__ ) . 'js/lity.min.js', array( 'jquery' ), $this->version, false );
				
				wp_enqueue_script('thickbox');
				wp_enqueue_style('thickbox');
		 
				wp_enqueue_script('media-upload');
				wp_enqueue_script('wptuts-upload');
			}
			
			//script for crawl page
			if($_GET['page']=="wp_google-googlecrawl" || $_GET['page']=="wp_google-googlesettings"){
				wp_enqueue_script( $this->_token.'getgoogle_crawl-js', plugin_dir_url( __FILE__ ) . 'js/wprev_getgoogle_crawl.js', array( 'jquery' ), $this->version, false );
				//used for ajax
				wp_localize_script($this->_token.'getgoogle_crawl-js', 'adminjs_script_vars', 
					array(
						'wpfb_nonce'=> wp_create_nonce('randomnoncestring'),
						'ajax_url' => admin_url( 'admin-ajax.php' )
					)
				);
			}

			//scripts for crawl page, DFS version DataForSEO version
			if($_GET['page']=="wp_google-googlecrawl_dfs"){
				wp_enqueue_script( $this->_token.'getgoogle_crawl_dfs-js', plugin_dir_url( __FILE__ ) . 'js/wprev_getgoogle_crawl_dfs.js', array( 'jquery' ), $this->version, false );
				//used for ajax
				wp_localize_script($this->_token.'getgoogle_crawl_dfs-js', 'adminjs_script_vars', 
					array(
						'wpfb_nonce'=> wp_create_nonce('randomnoncestring'),
						'ajax_url' => admin_url( 'admin-ajax.php' )
					)
				);
			}
			//scripts for templates posts page
			if($_GET['page']=="wp_google-templates_posts"){
				//admin js
				wp_enqueue_script('templates_posts_page-js', plugin_dir_url( __FILE__ ) . 'js/templates_posts_page.js', array( 'jquery' ), filemtime( plugin_dir_path( __FILE__ ) . 'js/templates_posts_page.js' ), false );
				wp_localize_script('templates_posts_page-js', 'adminjs_script_vars', 
					array(
					'wpfb_nonce'=> wp_create_nonce('randomnoncestring'),
					'pluginsUrl' => wpgooglerev_plugin_url
					)
				);
				//add color picker here
				wp_enqueue_style( 'wp-color-picker' );
				//enque alpha color add-on wprevpro-wp-color-picker-alpha.js
				wp_enqueue_script( 'wp-color-picker-alpha', plugin_dir_url( __FILE__ ) . 'js/wprevpro-wp-color-picker-alpha.js', array( 'wp-color-picker' ), '3.0.0', false );

				// Lightbox for AI Summary example thumbnails
				wp_enqueue_style( $this->_token . 'lity_min', plugin_dir_url( __FILE__ ) . 'css/lity.min.css', array(), $this->version, 'all' );
				wp_enqueue_script( 'wpgoo_lity-js', plugin_dir_url( __FILE__ ) . 'js/lity.min.js', array( 'jquery' ), $this->version, false );
				
			}

			//scripts for analytics page
			if ( $_GET['page'] === 'wp_google-analytics' ) {
				global $wpdb;
				$reviews_table_name = $wpdb->prefix . 'wpfb_reviews';
				$typearray          = $wpdb->get_col( "SELECT type FROM {$reviews_table_name} WHERE type = 'Google' GROUP BY type" );

				wp_enqueue_script( 'wprevpro_analytics_page-js', plugin_dir_url( __FILE__ ) . 'js/wprevpro_analytics_page.js', array( 'jquery' ), $this->version, false );
				wp_localize_script(
					'wprevpro_analytics_page-js',
					'adminjs_script_vars',
					array(
						'wpfb_nonce'            => wp_create_nonce( 'randomnoncestring' ),
						'ajax_url'              => admin_url( 'admin-ajax.php' ),
						'gmt_offset_minutes'    => (int) ( get_option( 'gmt_offset' ) * 60 ),
						'pluginsUrl'            => WPREV_GOOGLE_PLUGIN_URL,
						'globalwprevtypearray'  => wp_json_encode( $typearray ),
						'customSourcesIconUrls' => wp_json_encode( array() ),
						'msg1'                  => esc_html__( 'Location Filter', 'wp-google-reviews' ),
						'msg2'                  => esc_html__( 'Type Filter', 'wp-google-reviews' ),
						'd1'                    => esc_html__( 'Today', 'wp-google-reviews' ),
						'd2'                    => esc_html__( 'Yesterday', 'wp-google-reviews' ),
						'd3'                    => esc_html__( 'Last 7 Days', 'wp-google-reviews' ),
						'd4'                    => esc_html__( 'Last 30 Days', 'wp-google-reviews' ),
						'd5'                    => esc_html__( 'Last 60 Days', 'wp-google-reviews' ),
						'd6'                    => esc_html__( 'Last 90 Days', 'wp-google-reviews' ),
						'd7'                    => esc_html__( 'This Month', 'wp-google-reviews' ),
						'd8'                    => esc_html__( 'Last Month', 'wp-google-reviews' ),
						'd9'                    => esc_html__( 'This Year', 'wp-google-reviews' ),
						'd10'                   => esc_html__( 'Last Year', 'wp-google-reviews' ),
						'd11'                   => esc_html__( 'All Time', 'wp-google-reviews' ),
						'msg3'                  => esc_html__( 'Error accessing language function via ajax.', 'wp-google-reviews' ),
						'msg4'                  => esc_html__( 'Ratings', 'wp-google-reviews' ),
						'msg5'                  => esc_html__( 'Error returning json object. Please try again or contact us and copy and send us the following:', 'wp-google-reviews' ),
						'msg6'                  => esc_html__( 'Overall Ratings (Old >> New)', 'wp-google-reviews' ),
						'msg7'                  => esc_html__( 'Review Response:', 'wp-google-reviews' ),
						'msg8'                  => esc_html__( 'Type', 'wp-google-reviews' ),
						'msg9'                  => esc_html__( 'Page', 'wp-google-reviews' ),
						'msg10'                 => esc_html__( 'Source URL', 'wp-google-reviews' ),
						'msg11'                 => esc_html__( 'Reviewer URL', 'wp-google-reviews' ),
						'msg12'                 => esc_html__( 'Review Details', 'wp-google-reviews' ),
					)
				);

				wp_register_script( $this->_token . 'chart-js', plugin_dir_url( __FILE__ ) . 'js/Chart.bundle.min.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . 'chart-js' );

				wp_register_script( $this->_token . 'chart-js-trendline', plugin_dir_url( __FILE__ ) . 'js/chartjs-plugin-trendline.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . 'chart-js-trendline' );

				wp_register_script( $this->_token . '_moment', plugin_dir_url( __FILE__ ) . 'js/moment.min.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . '_moment' );

				wp_register_script( $this->_token . '_daterangepicker', plugin_dir_url( __FILE__ ) . 'js/daterangepicker.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . '_daterangepicker' );

				wp_register_script( $this->_token . '_select2', plugin_dir_url( __FILE__ ) . 'js/select2.min.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . '_select2' );

				wp_register_script( $this->_token . '_jqcloud', plugin_dir_url( __FILE__ ) . 'js/jqcloud.min.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . '_jqcloud' );

				wp_enqueue_script( 'thickbox' );
				wp_enqueue_style( 'thickbox' );
			}

			//scripts for AI Analysis sample page
			if ( $_GET['page'] === 'wp_google-ai_analysis' ) {
				wp_enqueue_script( 'thickbox' );
				wp_enqueue_style( 'thickbox' );

				wp_register_script( $this->_token . 'chart-js', plugin_dir_url( __FILE__ ) . 'js/Chart.bundle.min.js', array(), $this->version, false );
				wp_enqueue_script( $this->_token . 'chart-js' );

				wp_enqueue_script(
					'wprevpro_ai_analysis_page-js',
					plugin_dir_url( __FILE__ ) . 'js/wprevpro_ai_analysis_page.js',
					array( 'jquery', 'thickbox', $this->_token . 'chart-js' ),
					filemtime( plugin_dir_path( __FILE__ ) . 'js/wprevpro_ai_analysis_page.js' ),
					false
				);
				wp_localize_script(
					'wprevpro_ai_analysis_page-js',
					'adminjs_script_vars',
					array(
						'wpfb_nonce' => wp_create_nonce( 'randomnoncestring' ),
						'ajax_url'   => admin_url( 'admin-ajax.php' ),
						'pluginsUrl' => WPREV_GOOGLE_PLUGIN_URL,
					)
				);
			}
		}
		
	}
	
	public function add_menu_pages() {

		/**
		 * adds the menu pages to wordpress
		 */

		$page_title = 'WP Google Reviews: Welcome';
		$menu_title = 'WP Google Reviews';
		$capability = 'manage_options';
		$menu_slug = 'wp_google-welcome';
		
		add_menu_page($page_title, $menu_title, $capability, $menu_slug, array($this,'wp_fb_welcome'),'dashicons-star-half');
		
		// We add this submenu page with the same slug as the parent to ensure we don't get duplicates
		$sub_menu_title = 'Welcome';
		add_submenu_page($menu_slug, $page_title, $sub_menu_title, $capability, $menu_slug, array($this,'wp_fb_welcome'));		
		
		// Now add the submenu page
		$submenu_page_title = 'WP Google Reviews: Get Google Reviews';
		$submenu_title = 'Get Google Reviews';
		$submenu_slug = 'wp_google-googlesettings';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_googlesettings'));
		
		// Now add the submenu page
		$submenu_page_title = 'WP Google Reviews: Google Places API';
		$submenu_title = 'Google API';
		$submenu_slug = 'wp_google-googleplacesapi';
		add_submenu_page('', $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_googleplacesapi'));
		
		// Now add the submenu page
		$submenu_page_title = 'WP Google Reviews: Crawl Google';
		$submenu_title = 'Google Crawl';
		$submenu_slug = 'wp_google-googlecrawl';
		add_submenu_page('', $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_googlecrawl'));
		
		// Now add the submenu page, DFS version DataForSEO version
		$submenu_page_title = 'WP Google Reviews: Crawl Google';
		$submenu_title = 'Google Crawl';
		$submenu_slug = 'wp_google-googlecrawl_dfs';
		add_submenu_page('', $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_googlecrawl_dfs'));
		

		// Now add the submenu page for the actual reviews list
		$submenu_page_title = 'WP Google Reviews: Review List';
		$submenu_title = 'Review List';
		$submenu_slug = 'wp_google-reviews';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_reviews'));
		
		// Now add the submenu page for the reviews templates
		$submenu_page_title = 'WP Google Reviews: Templates';
		$submenu_title = 'Templates';
		$submenu_slug = 'wp_google-templates_posts';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_templates_posts'));

		// Analytics (working, no upgrade)
		$submenu_page_title = 'WP Google Reviews: Analytics';
		$submenu_title = 'Analytics';
		$submenu_slug = 'wp_google-analytics';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_analytics'));

		// Pro feature teaser pages (pitch + screenshots)
		$submenu_page_title = 'WP Google Reviews: Badges';
		$submenu_title = 'Badges';
		$submenu_slug = 'wp_google-badges';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_badges'));

		$submenu_page_title = 'WP Google Reviews: Forms';
		$submenu_title = 'Forms';
		$submenu_slug = 'wp_google-forms';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_forms'));

		$submenu_page_title = 'WP Google Reviews: Floats';
		$submenu_title = 'Floats';
		$submenu_slug = 'wp_google-float';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_float'));

		$submenu_page_title = 'WP Google Reviews: AI Analysis';
		$submenu_title = 'AI Analysis';
		$submenu_slug = 'wp_google-ai_analysis';
		add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_ai_analysis'));
		
		// Now add the submenu page for the reviews templates
		//$submenu_page_title = 'WP Google Reviews: Upgrade';
		//$submenu_title = 'Get Pro';
		//$submenu_slug = 'wp_google-get_pro';
		//add_submenu_page($menu_slug, $submenu_page_title, $submenu_title, $capability, $submenu_slug, array($this,'wp_fb_getpro'));
	}
	
	public function wp_fb_settings() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/settings.php';
	}

	public function wp_fb_reviews() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/review_list.php';
	}
	public function wp_fb_googlesettings() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/googlechoose.php';
	}
	public function wp_fb_googleplacesapi() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/googleapi.php';
	}
	public function wp_fb_googlecrawl() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/googlecrawl.php';
	}
	public function wp_fb_googlecrawl_dfs() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/googlecrawl_dfs.php';
	}
	public function wp_fb_welcome() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/welcome.php';
	}

	public function wp_fb_templates_posts() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/templates_posts.php';
	}
	public function wp_fb_analytics() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/analytics.php';
	}
	public function wp_fb_badges() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/badges.php';
	}
	public function wp_fb_forms() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/forms.php';
	}
	public function wp_fb_float() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/float.php';
	}
	public function wp_fb_ai_analysis() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/ai_analysis.php';
	}
	public function wp_fb_getpro() {
		require_once plugin_dir_path( __FILE__ ) . '/partials/get_pro.php';
	}

	/**
	 * Count Google reviews currently stored.
	 *
	 * @return int
	 */
	public function wprev_get_google_review_count() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpfb_reviews';
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table_name} WHERE type = 'Google'" );
	}

	/**
	 * One-time first-download Pro upsell. Call after a successful save when
	 * $count_before is the Google review count from before that save.
	 *
	 * @param int $count_before Review count before this download.
	 * @return bool True if the upsell should be shown now.
	 */
	public function wprev_should_show_first_download_upsell( $count_before ) {
		if ( get_option( 'wprev_google_first_download_upsell' ) === 'shown' ) {
			return false;
		}
		if ( (int) $count_before > 0 ) {
			update_option( 'wprev_google_first_download_upsell', 'shown' );
			return false;
		}
		update_option( 'wprev_google_first_download_upsell', 'shown' );
		return true;
	}

	/**
	 * HTML block for the first-download Pro upsell.
	 *
	 * @return string
	 */
	public function wprev_first_download_upsell_html() {
		return '<div class="w3-panel w3-pale-yellow w3-border" style="margin-top:10px;"><p>&#127881; ' .
			esc_html__( 'Awesome! You just downloaded your first reviews. Keep the momentum going—upgrade to Pro to automatically sync new reviews and mix in reviews from another 100 sites and even collect them on your site! Use code WPPRO15 for 15% off.', 'wp-google-reviews' ) .
			' <a href="https://wpreviewslider.com/" target="_blank"><strong>' .
			esc_html__( 'Upgrade to Pro', 'wp-google-reviews' ) .
			'</strong></a></p></div>';
	}

	/**
	 * Plain-text / HTML fragment for embedding in AJAX ack messages.
	 *
	 * @return string
	 */
	public function wprev_first_download_upsell_message() {
		return '&#127881; ' .
			esc_html__( 'Awesome! You just downloaded your first reviews. Keep the momentum going—upgrade to Pro to automatically sync new reviews and mix in reviews from another 100 sites and even collect them on your site! Use code', 'wp-google-reviews' ) .
			' <strong>WPPRO15</strong> ' .
			esc_html__( 'for 15% off.', 'wp-google-reviews' ) .
			' <a href="https://wpreviewslider.com/" target="_blank"><strong>' .
			esc_html__( 'Upgrade to Pro', 'wp-google-reviews' ) .
			'</strong></a>';
	}
	
	
	public function wprev_google_add_external_link_admin_submenu() {
		global $submenu;

		$menu_slug = 'wp_google-welcome'; // used as "key" in menus
		$menu_pos = 1; // whatever position you want your menu to appear
		if (array_key_exists($menu_slug, $submenu)) {
			// add the external links to the slug you used when adding the top level menu
			$submenu[$menu_slug][] = array('<div id="wprev-66022">&#11088; Go Pro!</div>', 'manage_options', 'https://wpreviewslider.com/');
		}
	}
	public function wpse_66022_add_jquery() 
	{
		?>
		<script type="text/javascript">
			jQuery(document).ready( function($) {   
				$('#wprev-66022').parent().attr('target','_blank');  
			});
		</script>
		<?php
	}
	
	/**
	 * custom option and settings on settings page
	 */
	public function wpfbr_settings_init()
	{

		//--======================= GOOGLE =======================--//

		// register a new setting for "wp_fb-google_settings" page
		register_setting('wp_fb-google_settings', 'wpfbr_google_options', array( &$this, 'wpfbr_schedule_cron' ) );

		// register a new section in the "wp_fb-google_settings" page
		add_settings_section(
			'wpfbr_section_developers_google',
			'',
			array($this,'wpfbr_section_developers_google_cb'),
			'wp_fb-google_settings'
		);
	 
		//register Google API key input field
		add_settings_field(
			'google_api_key', 
			'Google API Key',
			array($this,'wpfbr_field_google_api_key_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_api_key',
				'class'             => 'wpfbr_row'
			)
		);
		//register location type
		/*
		add_settings_field(
			'google_location_type', 
			'Location Type',
			array($this,'wpfbr_location_type_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_location_type',
				'class'             => 'wpfbr_row wpfbr_hide2'
			)
		);
		*/
		//register location search field
		add_settings_field(
			'google_location_txt', 
			'Location Search',
			array($this,'wpfbr_location_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_location_txt',
				'class'             => 'wpfbr_row wpfbr_hide2'
			)
		);
		//register location field after autocomplete
		
		add_settings_field(
			'google_location_set', 
			'Name & Place ID',
			array($this,'wpfbr_location_set_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_location_set', 
				'class'             => 'wpfbr_row wpfbr_hide2',
				'tarray'			=> array( 'google_location_set' => array( 'location'=>'', 'place_id'=>'' ) ),
			)
		);
		
		//fetch google reviews with a minimum of X rating
		add_settings_field(
			'google_location_minrating', 
			'Minimum Rating',
			array($this,'wpfbr_location_minrating_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_location_minrating',
				'class'             => 'wpfbr_row wpfbr_hide2'
			)
		);

		//fetch google reviews with a minimum of X rating
		add_settings_field(
			'google_location_sort', 
			'Review Type',
			array($this,'wpfbr_location_sort_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_location_sort',
				'class'             => 'wpfbr_row wpfbr_hide2'
			)
		);
		
		//register language field
		add_settings_field(
			'google_language_option', // as of WP 4.6 this value is used only internally
			'Language Code',
			array($this,'wpfbr_location_language'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			[
				'label_for'         => 'google_language_option',
				'class'             => 'wpfbr_hide2'
			]
		);
				//run cron everyday to get 5 more reviews; google places API only gives 5 reviews;
		add_settings_field(
			'google_review_cron',
			'Auto Fetch Reviews', 
			array($this,'wpfbr_location_review_cron_cb'),
			'wp_fb-google_settings',
			'wpfbr_section_developers_google',
			array(
				'label_for'         => 'google_review_cron',
				'class'             => 'wpfbr_row wpfbr_hide2'
			)
		);

		//--======================= /GOOGLE =======================--//
	}
	/**
	 * custom option and settings:
	 * callback functions
	 */
	 
	//==== developers section cb ====
	// section callbacks can accept an $args parameter, which is an array.
	// $args have the following keys defined: title, id, callback.
	// the values are defined at the add_settings_section() function.
	public function wpfbr_section_developers_cb($args)
	{
		//echos out at top of section
	}


	//--======================= GOOGLE =======================--//
	//callback function for register_settings::line 295; 
	public function wpfbr_schedule_cron( $input )
	{
		if(isset($input['google_review_cron'])){
			if( $input['google_review_cron'] == 1 )
			{
				if( ! wp_next_scheduled( 'wpfbr_cron_google_review' )) 
				{
					wp_schedule_event(time(), 'daily', 'wpfbr_cron_google_review');
				}
			}
			else
				wp_clear_scheduled_hook( 'wpfbr_cron_google_review' );
		}

		// Persist this configuration with the other saved Places entries. This runs
		// only from the nonce-checked settings save (or an internal update_option),
		// not from the settings-updated query argument.
		$this->wpfbr_remember_google_api_config( $input );

		return $input;
	}

	/**
	 * Store one Places configuration in the multi-location option, keyed by Place ID.
	 *
	 * @param mixed $input Settings value being saved.
	 */
	private function wpfbr_remember_google_api_config( $input ) {
		if ( ! is_array( $input ) || empty( $input['google_location_set']['place_id'] ) || ! is_string( $input['google_location_set']['place_id'] ) ) {
			return;
		}

		$place_id = trim( $input['google_location_set']['place_id'] );
		if ( '' === $place_id ) {
			return;
		}

		$stored = json_decode( get_option( 'wprev_google_apis' ), true );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		$stored[ $place_id ] = $input;
		$encoded = wp_json_encode( $stored );
		if ( is_string( $encoded ) ) {
			update_option( 'wprev_google_apis', $encoded );
		}
	}
	
	
	
	public function wpfbr_cron_googlereviews()
	{
		//$options = get_option('wpfbr_google_options');
		//$options = get_option('wpfbr_google_options');
		$ret = "";
		$googleapisarray = json_decode(get_option('wprev_google_apis'),true);

		foreach ($googleapisarray as $key =>$savedplace) {
			if(isset($key) && $key !=0 && $key!=""){
				if(isset($savedplace['google_review_cron']) && $savedplace['google_review_cron']>0){
					
				$savedplace['google_review_cron']==1;
				//$options = $googleapisarray[$gplaceid];

				$ret = $this->get_google_reviews($googleapisarray[$key]);
				}
			}
		}
		//return $ret;
	}

	// the values are defined at the add_settings_section() function.
	public function wpfbr_section_developers_google_cb($args)
	{
		//echos out at top of section
	}
	
	//==== field cb =====
	// field callbacks can accept an $args parameter, which is an array.
	// $args is defined at the add_settings_field() function.
	// wordpress has magic interaction with the following keys: label_for, class.
	// the "label_for" key value is used for the "for" attribute of the <label>.
	// the "class" key value is used for the "class" attribute of the <tr> containing the field.
	// you can add custom key value pairs to be used inside your callbacks.
	public function wpfbr_field_google_api_key_cb($args)
	{
		// get the value of the setting we've registered with register_setting()
		$options = get_option('wpfbr_google_options');
		//print_r($options);
		//if(!isset($options['select_google_api'])){
		//	$options['select_google_api']="mine";
		//}
		//if(!isset($options['google_api_key'])){
		//	$options['google_api_key']="";
		//}
		

		// output the field
		?>
		<select class="select_google_api" style="display:none;" id="select_google_api" name="wpfbr_google_options[select_google_api]">
			<option value="mine" selected="selected">Use My API Key</option>
			<option value="default">Use Default API Key</option>
			
		</select> 
		<p class="usedefaultkey description" style="display:none;"><?php _e('You can either use the default community API Key or create your own. It is more reliable to create and use your own key since the default key may exceed the daily call limit.', 'wp-google-reviews'); ?></p>
		<div class="showapikey">
			<input class="regular-text showapikey" id="<?php echo esc_attr($args['label_for']); ?>" type="text" name="wpfbr_google_options[<?php echo esc_attr($args['label_for']); ?>]" placeholder="<?php _e('Enter Your Google API Key', 'wp-google-reviews'); ?>" value="<?php echo esc_attr( $options[$args['label_for']] ); ?>"> <button id="wpfbr_testgooglekey" type="button" class="button">Test API Key</button>
			<p class="showapikey description"><?php _e('Once you have your Google API Key paste it in the box and click the "Save Settings" button.', 'wp-google-reviews'); ?> </p>
			<div class="showapikey" id="createbtns">
				<a href="http://ljapps.com/google-places-api-key/" target="_blank" id="fb_create_google_app_help" type="button" class=""><?php _e('How To Get API Key', 'wp-google-reviews'); ?></a>
			</div>
			<p class="showapikey description"><?php _e('Note: Google now requires an active billing account associated with your API Key.', 'wp-google-reviews'); ?> </p>
			
		</div>
		<?php
	}
	public function wpfbr_location_cb($args)
	{
		$options = get_option('wpfbr_google_options');
		if(!isset($options[$args['label_for']])){
			$options[$args['label_for']]="";
		}
		?>
		<input class="regular-text" id="<?php echo esc_attr($args['label_for']); ?>" type="text" name="wpfbr_google_options[<?php echo esc_attr($args['label_for']); ?>]" 
			placeholder="Enter a location" autocomplete="off" value="<?php echo esc_attr( $options[$args['label_for']] ); ?>">
			<span id="autocomplete_error"></span>
		<p class="description">
			<?php echo  esc_html__('Start typing to search for your Location. If your API Key is setup correctly, then you should get a drop down list of places to click when you start typing.', 'wp-google-reviews'); ?> <?php echo  esc_html__('If you can\'t find your location with the search box then manually input the values below. Look them up and copy them from this ', 'wp-google-reviews'); ?>
			<a href="https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder"  target="_blank"><?php echo  esc_html__('page', 'wp-google-reviews'); ?></a>.
		</p>
		<div id="wpfbr_result"></div>
		<?php
	}
	public function wpfbr_location_type_cb($args)
	{
		// get the value of the setting we've registered with register_setting()
		$options = get_option('wpfbr_google_options');

		$location_type = array( "all" => __('All','wp-google-reviews'), "address"=>__('Address','wp-google-reviews'), "establishment" => __('Establishment','wp-google-reviews'), "(regions)" => __('Regions','wp-google-reviews') );
		// output the field
		?>
		<select id="<?php echo  esc_attr($args['label_for']); ?>" name="wpfbr_google_options[<?php echo  esc_attr($args['label_for']); ?>]">
			<?php foreach( $location_type as $location_i => $location_v ) { ?>
			<option value="<?php echo esc_attr( $location_i ); ?>" <?php selected( $options[$args['label_for']], $location_i ); ?>><?php echo esc_attr( $location_v ); ?></option>
			<?php } ?>
		</select>		
		<p class="description">
			<?php echo  esc_html__('Enter Location Type.', 'wp-google-reviews'); ?>
		</p>
		<?php
	}

	public function wpfbr_location_set_cb( $args )
	{
		
		$options = get_option('wpfbr_google_options');

		//foreach( $args['label_for'] as $label=>$val ){
		//	foreach( $val as $labeli=>$valv ){
				
		$x=0;
		foreach( $args['tarray'] as $label=>$val ){
			foreach( $val as $labeli=>$valv ){
			if(!isset($options[$label][$labeli])){
				$options[$label][$labeli]="";
			}	
			$tempplaceholder = __('Enter Location Name', 'wp-google-reviews');
			if($x>0){
				$tempplaceholder = __('Enter Place ID', 'wp-google-reviews');
			}
		?>
		<label>
		<span class="locationlabel"><?php echo ucfirst( $labeli ); ?>:</span> <input class="regular-text" id="wpfbr_<?php echo esc_attr($labeli); ?>" type="text"  
				name="wpfbr_google_options[<?php echo esc_attr($label); ?>][<?php echo esc_attr($labeli); ?>]" 
				placeholder="<?php echo $tempplaceholder;?>" value="<?php echo esc_attr($options[$label][$labeli]); ?>"> </label><br/>
		<?php
		$x++;
		}
		
		}
		?>
		<?php
		
	}
	public function wpfbr_location_minrating_cb($args)
	{
		$options = get_option('wpfbr_google_options');
		?>
		<select id="<?php echo  esc_attr($args['label_for']); ?>" name="wpfbr_google_options[<?php echo  esc_attr($args['label_for']); ?>]">
			<?php foreach( range( 1, 5 ) as $minr ) { ?>
			<option value="<?php echo esc_attr( $minr ); ?>" <?php selected( $options[$args['label_for']], $minr ); ?>><?php echo esc_attr( $minr ); ?></option>
			<?php } ?>
		</select>		
		<p class="description">
			<?php echo  esc_html__('Only import reviews with a minimum rating of X.', 'wp-google-reviews'); ?>
		</p>
		<?php
	}

	public function wpfbr_location_review_cron_cb($args)
	{
		$options = get_option('wpfbr_google_options');
		$temparg = esc_attr($args['label_for']);
		if(!isset($options[$temparg])){
			$options[$temparg]='';
		}
		?>
		<input type="checkbox" id="<?php echo  esc_attr($args['label_for']); ?>" name="wpfbr_google_options[<?php echo esc_attr($args['label_for']); ?>]" value="1" <?php checked( $options[$args['label_for']], "1" ); ?>/>
		<p class="description">
		<?php echo  esc_html__('Run a wp-cron to import 5 reviews everyday. Google limits the amount of reviews you can download using their Google Places API to 5, this option allows you to get new reviews as they are added. The Pro version allows you to download all your reviews', 'wp-google-reviews'); ?>
		</p>
		<?php
	}
	
	public function wpfbr_location_language($args)
	{
		// get the value of the setting we've registered with register_setting()
		$options = get_option('wpfbr_google_options');
		if(!isset($options[$args['label_for']])){
			$options[$args['label_for']]='';
		}
		//print_r($options);
		// output the field
		?>
		<input class="regular-text" id="<?php echo esc_attr($args['label_for']); ?>" type="text" name="wpfbr_google_options[<?php echo esc_attr($args['label_for']); ?>]" value="<?php echo esc_attr( $options[$args['label_for']] ); ?>">
				<p class="description">
			<?php echo  esc_html__('Optional: The language code, indicating in which language the results should be returned, if possible. Click ', 'wp_pro-settings'); ?><a href="https://developers.google.com/maps/faq#languagesupport" target='_blank'><?php echo  esc_html__('here', 'wp_pro-settings'); ?></a>
			<?php echo  esc_html__(' for the language codes.', 'wp_pro-settings'); ?>
		</p>
		<?php
	}
	public function wpfbr_location_sort_cb($args)
	{
		$options = get_option('wpfbr_google_options');
		?>
		<select id="<?php echo  esc_attr($args['label_for']); ?>" name="wpfbr_google_options[<?php echo  esc_attr($args['label_for']); ?>]">
		<option value="most_relevant" <?php selected( $options[$args['label_for']], "newest" ); ?>>Most Relevant</option>
			<option value="newest" <?php selected( $options[$args['label_for']], "newest" ); ?>>Newest</option>
			
		</select>		
		<p class="description">
			<?php echo  esc_html__('Download the 5 Newest or Most Relevant reviews.', 'wp-google-reviews'); ?>
		</p>
		<?php
	}

	public function wpfbr_ajax_google_reviews()
	{
		global $wpdb, $current_user;
		//get_currentuserinfo();

		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			$out = __('Insufficient permissions','wpcvt_lang');
			echo $out;
			die();
		}
		
		check_ajax_referer('randomnoncestring', 'wpfb_nonce');
		
		//need to get placeid
		$gplaceid = sanitize_text_field($_POST['placeid']);
		$gplaceid = trim($gplaceid);
		
		
		if(!defined('DOING_AJAX')) define('DOING_AJAX', 1);
		
		if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
			@set_time_limit(3600);
		}

		//$options = get_option('wpfbr_google_options');
		$googleapisarray = json_decode(get_option('wprev_google_apis'),true);
		
		$options = $googleapisarray[$gplaceid];

		//if( empty( $options['google_api_key'] ) && empty( $options['google_api_key_default'] )){
		//	_e('Google Places API Key not found.');
		//	die();
		//}

		if( empty( $options['google_location_set']['place_id'] )){
			_e('There is no location set. Please search and select location to get reviews.');
			die();
		}

		echo $this->get_google_reviews( $options );
		die();
	}

	public function get_google_reviews( $options = array() )
	{
		global $wpdb;

		if( empty( $options ) )
			$options = get_option('wpfbr_google_options');

		
		if( empty( $options['google_api_key'] ) ){
			$google_api_key = $this->_default_api_token;
		} else {
			$google_api_key = $options['google_api_key'];
		}
		if(isset($options['select_google_api'])){
			if($options['select_google_api']=='default'){
				$google_api_key = $this->_default_api_token;
			} else if ($options['select_google_api']=='mine'){
				$google_api_key = $options['google_api_key'];
			}
		}
		if(!isset($options['google_location_sort'])){
			$google_review_order = "most_relevant";
		} else if($options['google_location_sort']=="most_relevant" || $options['google_location_sort']=="newest"){
			$google_review_order = $options['google_location_sort'];
		}
		
		$google_places_url = add_query_arg(
			array(
				'placeid' => trim($options['google_location_set']['place_id']),
				'key'     => trim($google_api_key),
				'language' => trim($options['google_language_option']),
				'reviews_sort' => trim($google_review_order),
			),
			'https://maps.googleapis.com/maps/api/place/details/json'
		);
		$response = $this->get_reviews( $google_places_url );

		//Error message from google;
		//if ( ! empty( $response->error_message ) ) 
		//{
		//	return '<strong>'.$response->status.'</strong>: '.$response->error_message;
		//} 
		//Error message from google;
		

		if ( ! empty( $response['error_message'] ) ) 
		{
			//print_r($response);
			//return '<strong>'.$response->status.'</strong>: '.$response->error_message;
			$error= sprintf( __('Google Error: %s, %s, <a href="%s" target="_blank">more info</a> </br>', 'wp-google-reviews' ), $response['status'], $response['error_message'], $google_places_url );
			return $error;
		} 
				
		//Error essage from wordpress//
		elseif ( isset( $response['error_message'] ) && ! empty( $response['error_message'] ) ) 
		{
			return '<strong>' . $response['status'] . '</strong>: ' . $response['error_message'];
		}
		//-----------------------------------------------

		$stats = array();
		$table_name = $wpdb->prefix . 'wpfb_reviews';
		$count_before = $this->wprev_get_google_review_count();

		$numreturned = count($response['result']['reviews']);
		
		//foreach element in $arr
		foreach( $response['result']['reviews'] as $item) 
		{ 
			//only enter reviews with ratings more than X;
			if( ! empty( $options['google_location_minrating'] )&& ! empty($item['rating'])&& (int)$options['google_location_minrating'] > (int)$item['rating'])
				continue;

			//get reviewer id from author url so we can display on front end
			$intreviewer_id = filter_var($item['author_url'], FILTER_SANITIZE_NUMBER_INT);
			
			if (extension_loaded('mbstring')) {
				$reviewlength = mb_substr_count($item['text'], ' ');
			} else {
				$reviewlength = substr_count($item['text'], ' ');
			}
			//fix for one word reviews
			if($reviewlength==0 && strlen($item['text'])>0){
				$reviewlength=1;
			}
						
			// Sanitize the reviewer name once and use it for BOTH the de-dup
			// check and the insert, so repeat imports do not create duplicates.
			$sanitized_reviewer_name = WP_Google_Reviews_Sanitize::sanitize_reviewer_name( $item['author_name'] );

			//check to see if row is in db already
			$checkrow = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM ".$table_name." WHERE reviewer_name = %s AND review_length = %s", $sanitized_reviewer_name, $reviewlength ) );

			if( empty( $checkrow ) )
			{
				$stats[] = WP_Google_Reviews_Sanitize::sanitize_review_row( array( 
					'pageid' 			=> $response['result']['place_id'], 
					'pagename' 			=> $response['result']['name'], 
					'created_time' 		=> date( "Y-m-d H:i:s", $item['time'] ),
					'created_time_stamp' 	=> $item['time'],
					'reviewer_name' 		=> $sanitized_reviewer_name,
					'reviewer_id' 		=> $intreviewer_id,
					'rating' 			=> $item['rating'],
					'review_text' 		=> $item['text'],
					'hide' 			=> '',
					'review_length' 		=> $reviewlength,
					'type' 			=> 'Google',
					'userpic'			=> $item['profile_photo_url'],
					'from_url' =>$response['result']['url']
				) );
			} else {
				// Review already exists (same reviewer + length). Still refresh the
				// date so Google edits that keep the same text length are reflected.
				$wpdb->update(
					$table_name,
					array(
						'created_time'       => date( 'Y-m-d H:i:s', $item['time'] ),
						'created_time_stamp' => $item['time'],
					),
					array( 'id' => $checkrow ),
					array( '%s', '%d' ),
					array( '%d' )
				);
			}
		}
		$i = 0;
		$insertnum = 0;
		
		//print_r($stats);
		
		$wpdb->show_errors();
		
		foreach ( $stats as $stat ){
			$insertnum = $wpdb->insert( $table_name, $stat );
			
			//if($wpdb->last_error !== '') :
			//	$wpdb->print_error();
			//endif;

			 
			//echo $wpdb->last_error;
			//echo $wpdb->last_result;
			
			
			$i=$i + 1;
		}
		
		
		if(!isset($response['result']['user_ratings_total'])){
					$response['result']['user_ratings_total']='';
				}
		//update totals and averages
		if(isset($response['result']['place_id']) && isset($response['result']['name'])){
			$this->updatetotalavgreviews('google', $response['result']['place_id'], $response['result']['rating'], $response['result']['user_ratings_total'],$response['result']['name'] );
		}
				
				
		echo sprintf( __('%d Reviews returned from API. %d New Reviews downloaded.', 'wp-google-reviews' ), $numreturned,$i );
		
		echo "<br><a href='".$google_places_url."' target='_blank'>Google Result</a> ";

		if ( $i > 0 && $this->wprev_should_show_first_download_upsell( $count_before ) ) {
			echo $this->wprev_first_download_upsell_html();
		}
		
		return;
	}

	/**
	 * cURL (wp_remote_get) the Google Places API
	 *
	 * @description: CURLs the Google Places API with our url parameters and returns JSON response
	 *
	 * @param $url
	 *
	 * @return array|mixed
	 */
	function get_reviews( $url ) 
	{
		//Sanitize the URL
		$url = esc_url_raw( $url );

		// Send API Call using WP's HTTP API
		$data = wp_remote_get( $url );

		if ( is_wp_error( $data ) ) 
		{
			$response['error_message'] 	= $data->get_error_message();
			$reponse['status'] 		= $data->get_error_code();
			return $response;
		}
		$response = json_decode( $data['body'], true );

		if( ! ( isset( $response['result']['reviews'] ) && ! empty( $response['result']['reviews'] ) ) )
		{
			$response['error_message'] 	= __('No Google Reviews Found.','wp-google-reviews');
			$reponse['status'] 		= __LINE__;
			return $response;
		}

		//Get Reviewers Avatars
		$response = $this->get_reviewers_avatars( $response );

		//Google response data
		return $response;
	}

	/**
	 * Get Reviewers Avatars
	 *
	 * Get avatar from Places API response or provide placeholder.
	 *
	 * @return array
	 */
	function get_reviewers_avatars( $response ) 
	{
		// Includes Avatar image from user.
		if ( isset( $response['result']['reviews'] ) && ! empty( $response['result']['reviews'] ) ) 
		{
			// Loop Google Places reviews.
			foreach( $response['result']['reviews'] as $i => $review ) {
				// Check to see if image is empty (no broken images).
				if ( ! empty( $review['profile_photo_url'] ) ) {
					$avatar_img = $review['profile_photo_url'] . '?sz=100';
				} else {
					$avatar_img = wpgooglerev_plugin_url . '/public/css/imgs/mystery-man.png';
				}
				$response['result']['reviews'][$i]['profile_photo_url'] = $avatar_img;
			}
		}
		return $response;
	}
	
	//ajax for crawling to check placeid. now calling the crawl.ljapps.com site.
	public function wpfbr_ajax_crawl_placeid(){
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		check_ajax_referer('randomnoncestring', 'wpfb_nonce');
		
		$gplaceid = sanitize_text_field($_POST['gplaceid']);
		$gplaceid = trim($gplaceid);
		
		//are we editing this one? if so then delete it first so we can resave.
		$geditplace = sanitize_text_field(urldecode($_POST['geditplace']));
		if($geditplace!=''){
			$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'),true);
			unset($googlecrawlsarray[$geditplace]);
			update_option('wprev_google_crawls',json_encode($googlecrawlsarray) );
		}
		
		//save placeid in the options table_name
		//update_option('wprev_google_crawl_placeid',$gplaceid);
		

		if(!isset($gplaceid) || $gplaceid==''){
				$results['ack'] = 'error';
				$results['ackmsg'] = 'Please a enter a Place ID or Search Terms.';
				$results = json_encode($results);
				delete_option('wprev_google_crawl_check');
				delete_option('wprev_google_crawl_placeid');
				echo $results;
				die();
		}
		if(isset($_SERVER['SERVER_ADDR']) && $_SERVER['SERVER_ADDR']!=''){
			$ip_server = $_SERVER['SERVER_ADDR'];
		} else {
			//get url of site.
			$ip_server = urlencode(get_site_url());
		}
		
		$siteurl = urlencode(get_site_url());
		$gplaceid = str_replace("\'","",$gplaceid);
		$tempurlvalue = 'https://crawl.ljapps.com/crawlrevs?rip='.$ip_server.'&surl='.$siteurl.'&stype=googlecheck&scrapequery='.urlencode($gplaceid).'&nobot=1&sfp=free';
		$results['firsturlvalue']=$tempurlvalue;
		
		$serverresponse='';

		if (ini_get('allow_url_fopen') == true) {
			$serverresponse=file_get_contents($tempurlvalue);
		} else if (function_exists('curl_init')) {
			$serverresponse=$this->file_get_contents_curl($tempurlvalue);
		} else {
			$fileurlcontents='<html><body>'.esc_html__('fopen is not allowed on this host.', 'wp-google-reviews').'</body></html>';
			$errormsg = $errormsg . '<p style="color: #A00;">'.esc_html__('fopen is not allowed on this host and cURL did not work either. Ask your web host to turn fopen on or fix cURL.', 'wp-google-reviews').'</p>';
			$this->errormsg = $errormsg;
			$results['ack'] ='error';
			$results['ackmsg'] =$errormsg;
			$results = json_encode($results);
			echo $results;
			die();
		}

		if($serverresponse==false || $serverresponse==''){
		//try remote_get if we dont' have serverresponse yet
		    $args = array(
				'timeout'     => 30,
				'sslverify' => false,
				'headers' => array( 
					'Content-Type' => ' application/json',
					'Accept'=> 'application/json'
				)
			); 
			$response = wp_remote_get( $tempurlvalue, $args );
			if ( is_array( $response ) && ! is_wp_error( $response ) ) {
				$headers = $response['headers']; // array of http header lines
				$serverresponse    = $response['body']; // use the content
			} else {
				//must have been an error
				$results['ack'] ='error';
				$results['ackmsg'] ='Error 0001a: trouble contacting crawling server with remote_get. Please try again or contact support. CMD: '.$response->get_error_message();
				$results = json_encode($results);
				echo $results;
				die();
			}
		}


		//check for block
		if (strpos($serverresponse, "Please wait while your request is being verified") !== false || !isset($serverresponse) || $serverresponse=='' || strpos($serverresponse, "Access denied by Imunify360 bot-protection.") !== false || strpos($serverresponse, "415 Unsupported Media Type") !== false) {
		   //this site is greylisted by imunify360 on cloudways, call backup digital ocean server
		   $tempurlvalue = 'https://ocean.ljapps.com/crawlrevs.php?rip='.$ip_server.'&surl='.$siteurl.'&stype=googlecheck&scrapequery='.urlencode($gplaceid).'&nobot=1&sfp=free';
		   $response = wp_remote_get( $tempurlvalue, array( 'sslverify' => false, 'timeout' => 60 ) );
			if ( is_array( $response ) && ! is_wp_error( $response ) ) {
				$headers = $response['headers']; // array of http header lines
				$serverresponse    = $response['body']; // use the content
			}
		}
		
		//echo $serverresponse;
		$serverresponsearray = json_decode($serverresponse, true);
		//print_r($serverresponsearray);
		
		if($serverresponse=='' || !is_array($serverresponsearray)){
			$results['ack'] ='error';
			$results['ackmsg'] ='Error 0001: trouble contacting crawling server. Please try again or contact support.';
			
			$results = json_encode($results);
			echo $results;
			die();
		}
		
		if($serverresponsearray['ack']=='error'){
			$results['ack'] ='error';
			if(isset($serverresponsearray['ackmessage'])){
			$results['ackmsg'] =$serverresponsearray['ackmessage'];
			}
			if(isset($serverresponsearray['ackmsg'])){
			$results['ackmsg'] =$serverresponsearray['ackmsg'];
			}
			$results = json_encode($results);
			echo $results;
			die();
			
		}
		$businessdetails = $serverresponsearray['result'];
		if($businessdetails['ack']!='success'){
			$results['ack'] ='error';
			$results['ackmsg'] =$businessdetails['ackmsg'];
			$results = json_encode($results);
			echo $results;
			die();
			
		}
		
		// Sanitize crawl details before storing/echoing to neutralize XSS in the
		// admin crawl UI and the JS that renders these values.
		$businessdetails = WP_Google_Reviews_Sanitize::sanitize_crawl_business( $businessdetails );

		$tempbusinessdetails = $businessdetails;
		//$tempbusinessdetails['img']="";

		$results = json_encode($businessdetails);
	
		update_option('wprev_google_crawl_check',$results );
		
				//get all saved crawls and add or update if needed.
		$crawlsarray = Array();
		$crawlsarray[] = Array();
		$crawlsarray = json_decode(get_option('wprev_google_crawls'),true);
		$crawlsarray[$gplaceid]['enteredidorterms'] = $gplaceid;
			$crawlsarray[$gplaceid]['crawl_check'] = $tempbusinessdetails;
			update_option('wprev_google_crawls',json_encode($crawlsarray) );

		
		echo $results;
	
		die();
	}
	
		//ajax for crawling and downloading reviews
	public function wpfbr_ajax_crawl_placeid_go(){
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		check_ajax_referer('randomnoncestring', 'wpfb_nonce');
		global $wpdb;
		$results['ack'] ='success';
		$results['ackmsg'] ='';
		$nhful = trim($_POST['nhful']);	//newest or relevant
		
		$savedplaceid ="";
		$crawlpage=false;
		
		//print_r($_POST);
		
		if(isset($_POST['gplaceid'])){	//coming from the crawl page
			$savedplaceid = trim($_POST['gplaceid']);
			$tempbuname = trim($_POST['tempbusinessname']);
			$tempfromurl = trim($_POST['gfromurl']);
			$crawlpage=true;
		}
		
		//if we are coming from getrevs page then we need to urldecode it
		if(isset($_POST['getrevsplaceid'])){
			$savedplaceid = trim(urldecode($_POST['getrevsplaceid']));
		}
		
		//$checkdetails = json_decode(get_option('wprev_google_crawl_check'),true);
		$crawlsarray = Array();
		$crawlsarray[] = Array();
		$crawlsarray = json_decode(get_option('wprev_google_crawls'),true);
		$checkdetails = $crawlsarray[$savedplaceid]['crawl_check'];
		//save newest or most helpful
		$crawlsarray[$savedplaceid]['nhful'] = $nhful;
		update_option('wprev_google_crawls',json_encode($crawlsarray) );
		
		
		if($checkdetails['idorquery'] == 'query' && $checkdetails['enteredterms']!=''){
			$tempbusinessname=$checkdetails['enteredterms'];
		} else {
			$tempbusinessname=$checkdetails['businessname'];
		}
		
		if(isset($checkdetails['foundplaceid']) && $checkdetails['foundplaceid']!=''){
			$gplaceid = $checkdetails['foundplaceid'];
		} else {
			//error no place id.
			$results['ack'] = 'error';
			$results['ackmsg'] ='Error 103a: Please enter your search terms or place id above and click the Save & Test button.';
		}
		
		if(isset($_SERVER['SERVER_ADDR']) && $_SERVER['SERVER_ADDR']!=''){
			$ip_server = $_SERVER['SERVER_ADDR'];
		} else {
			//get url of site.
			$ip_server = urlencode(get_site_url());
		}
		$locationtype = '';
		if($checkdetails['placetype']=='hotel'){
			$locationtype = 'hotel';
		} else if($checkdetails['placetype']=='product'){
				$locationtype = 'product';
		}
		$siteurl = urlencode(get_site_url());

		if($crawlpage==true && isset($tempbuname) && $tempbuname!=""){
			$gplaceid=$savedplaceid;
			$tempbusinessname=$tempbuname;
			$checkdetails['googleurl'] = $tempfromurl;
		}
		
		$tempurlvalue = 'https://crawl.ljapps.com/crawlrevs?rip='.$ip_server.'&surl='.$siteurl.'&stype=google&nhful='.$nhful.'&locationtype='.$locationtype.'&scrapequery='.urlencode($gplaceid).'&tempbusinessname='.urlencode($tempbusinessname).'&nobot=1&sfp=free';
		
		$results['tempurlvalue'] =$tempurlvalue;
		
		//echo $tempurlvalue;
		//die();
		$serverresponse='';

		if (ini_get('allow_url_fopen') == true) {
			$serverresponse=file_get_contents($tempurlvalue);
		} else if (function_exists('curl_init')) {
			$serverresponse=$this->file_get_contents_curl($tempurlvalue);
		} else {
			$fileurlcontents='<html><body>'.esc_html__('fopen is not allowed on this host.', 'wp-google-reviews').'</body></html>';
			$errormsg = $errormsg . '<p style="color: #A00;">'.esc_html__('fopen is not allowed on this host and cURL did not work either. Ask your web host to turn fopen on or fix cURL.', 'wp-google-reviews').'</p>';
			$this->errormsg = $errormsg;
			$results['ack'] ='error';
			$results['ackmsg'] =$errormsg;
			$results = json_encode($results);
			echo $results;
			die();
		}
		
		if($serverresponse==false || $serverresponse==''){
		//try remote_get if we dont' have serverresponse yet
		    $args = array(
				'timeout'     => 50,
				'sslverify' => false,
				'headers' => array( 
					'Content-Type' => ' application/json',
					'Accept'=> 'application/json'
				)
			); 
			$response = wp_remote_get( $tempurlvalue, $args );
			if ( is_array( $response ) && ! is_wp_error( $response ) ) {
				$headers = $response['headers']; // array of http header lines
				$serverresponse    = $response['body']; // use the content
			} else {
				//must have been an error
				$results['ack'] ='error';
				$results['ackmsg'] ='Error 0001a: trouble contacting crawling server with remote_get. Please try again or contact support. CMD: '.$response->get_error_message();
				$results = json_encode($results);
				echo $results;
				die();
			}
		}

		//check for block
		if (strpos($serverresponse, "Please wait while your request is being verified") !== false || !isset($serverresponse) || $serverresponse=='' || strpos($serverresponse, "Access denied by Imunify360 bot-protection.") !== false || strpos($serverresponse, "415 Unsupported Media Type") !== false) {
		   //this site is greylisted by imunify360 on cloudways, call backup digital ocean server
		   $tempurlvalue = 'https://ocean.ljapps.com/crawlrevs.php?rip='.$ip_server.'&surl='.$siteurl.'&stype=google&nhful='.$nhful.'&locationtype='.$locationtype.'&scrapequery='.urlencode($gplaceid).'&tempbusinessname='.urlencode($tempbusinessname).'&nobot=1&sfp=free';

		   
		   $response = wp_remote_get( $tempurlvalue, array( 'sslverify' => false, 'timeout' => 60 ) );
			if ( is_array( $response ) && ! is_wp_error( $response ) ) {
				$headers = $response['headers']; // array of http header lines
				$serverresponse    = $response['body']; // use the content
			}
		}
		
		
		
		$serverresponsearray = json_decode($serverresponse, true);

		if($serverresponse=='' || !is_array($serverresponsearray)){
			$results['ack'] ='error';
			$results['ackmsg'] ='Error 0001b: trouble contacting crawling server. Please contact support.';
			$results = json_encode($results);
			echo $results;
			die();
		}
		//catch limit error
		if($serverresponsearray['ack']=='error'){
			$results['ack'] ='error';
			$results['ackmsg'] ='Error 0002: '.$serverresponsearray['ackmessage'];
			$results = json_encode($results);
			echo $results;
			die();
		}
		if(!isset($serverresponsearray['result']) || !is_array($serverresponsearray['result'])){
			$results['ack'] ='error';
			$results['ackmsg'] ='Error 0002: trouble finding reviews. Contact support with this error code and the search terms or place id you are using.';
			$results = json_encode($results);
			echo $results;
			die();
		}
		//catch error
		if($serverresponsearray['result']['ack']=='error'){
			$results['ack'] ='error';
			$results['ackmsg'] ='Error 0003: '.$serverresponsearray['result']['ackmsg'];
			$results = json_encode($results);
			echo $results;
			die();
		}

//print_r($serverresponsearray);
//die();
		//made it this far assume we have reviews.
		$crawlerresultarray = $serverresponsearray['result'];
		
		if(!isset($crawlerresultarray['reviews']) || !is_array($crawlerresultarray['reviews'])){
			$results['ack'] ='error';
			$results['ackmsg'] ='Error 0004: trouble finding reviews. Contact support with this error code and the search terms or place id you are using.';
			$results = json_encode($results);
			echo $results;
			die();
		}
		$crawlerreviewsarray = $crawlerresultarray['reviews'];

		//need totals and avg for this place $getreviewsarray['total']
			$results['total']='';
			$results['avg']='';
			if(isset($crawlerresultarray['avg'])){
				$results['avg']=$crawlerresultarray['avg'];
			}
			if(isset($crawlerresultarray['total'])){
				$results['total']=$crawlerresultarray['total'];
			}
			
	
		$stats = array();
		$table_name = $wpdb->prefix . 'wpfb_reviews';
		$count_before = $this->wprev_get_google_review_count();
		
		$x=0;
		$numreturned = count($crawlerreviewsarray);
		
		foreach ($crawlerreviewsarray as $review) {
			// Find user_name
			$results['user_name']=$review['user_name'];

			//created time
			$results['created_time']=$review['created_time'];
			$results['created_time_stamp']=$review['created_time_stamp'];

			
			//find reviewer_id from maps link		//https://www.google.com/maps/contrib/117800412986895302631?hl=en-US&sa=X&ved=2ahUKEwit9_W6s-PyAhWFTTABHZaUBeIQvvQBegQIARAh
			$results['user_link']=$review['user_link'];
			$results['reviewer_id']=$review['reviewer_id'];
			
			//find review rating
			$results['rating']=$review['rating'];
			
			//find review text jscontroller, MZnM8e
			$results['review_text']=$review['review_text'];

			$results['reviewlength']=$review['reviewlength'];
			
			//find user image
			$results['userpic'] = $review['userpic'];
			
			//user images
			$mediaurlsarrayjson = '';
			if(isset($review['mediaurlsarrayjson'])){
				$mediaurlsarrayjson = $review['mediaurlsarrayjson'];
			}

			// Sanitize the reviewer name once and use it for BOTH the de-dup
			// check and the insert, so repeat imports do not create duplicates.
			$sanitized_reviewer_name = WP_Google_Reviews_Sanitize::sanitize_reviewer_name( $results['user_name'] );

			//check to see if row is in db already
			$checkrow = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM ".$table_name." WHERE reviewer_name = %s AND review_length = %s", $sanitized_reviewer_name, $results['reviewlength'] ) );

			if( empty( $checkrow ) )
			{
				$stats[] = WP_Google_Reviews_Sanitize::sanitize_review_row( array( 
					'pageid' 			=> $gplaceid, 
					'pagename' 			=> $tempbusinessname, 
					'created_time' 		=> date( "Y-m-d H:i:s", $results['created_time_stamp'] ),
					'created_time_stamp' 	=> $results['created_time_stamp'],
					'reviewer_name' 		=> $sanitized_reviewer_name,
					'reviewer_id' 		=> $results['reviewer_id'],
					'rating' 			=> $results['rating'],
					'review_text' 		=> $results['review_text'],
					'hide' 				=> '',
					'review_length' 	=> $results['reviewlength'],
					'type' 				=> 'Google',
					'userpic'			=> $results['userpic'],
					'from_url' 			=> $checkdetails['googleurl'],
					'mediaurlsarrayjson' => $mediaurlsarrayjson,
				) );
			} else {
				// Review already exists (same reviewer + length). Still refresh the
				// date so Google edits that keep the same text length are reflected.
				$wpdb->update(
					$table_name,
					array(
						'created_time'       => date( 'Y-m-d H:i:s', $results['created_time_stamp'] ),
						'created_time_stamp' => $results['created_time_stamp'],
					),
					array( 'id' => $checkrow ),
					array( '%s', '%d' ),
					array( '%d' )
				);
			}
			
			$x++;
		}
		
		
				$i = 0;
		$insertnum = 0;
		foreach ( $stats as $stat ){
			$insertnum = $wpdb->insert( $table_name, $stat );
			if($insertnum>0){
			$i=$i + 1;
			}
		}
		
		//update total and avg for badges.
				if(trim($gplaceid)!=''){
					$temptype = 'google';
					$this->updatetotalavgreviews($temptype, $gplaceid, $results['avg'], $results['total'],$tempbusinessname);
				}
	
		$results['ackmsg'] =sprintf( __('Success! <b>%d</b> Reviews found. <b>%d</b> New Reviews downloaded. Check Review List page for downloaded reviews. The Pro version can download all your reviews from multiple locations and automatically check for new reviews!', 'wp-google-reviews' ), $numreturned,$i );
		
		if(isset($_POST['getrevsplaceid'])){
			$results['ackmsg'] =sprintf( __('<b>%d</b> New Reviews downloaded', 'wp-google-reviews' ), $i );
		}

		if ( $i > 0 && $this->wprev_should_show_first_download_upsell( $count_before ) ) {
			$results['ackmsg'] .= '<br><br>' . $this->wprev_first_download_upsell_message();
			$results['first_download_upsell'] = true;
		}
		
		$results = json_encode($results);
		echo $results;
		die();
		
	}
	
	public function get_string_between($string, $start, $end, $end2=''){
		$string = ' ' . $string;
		$ini = strpos($string, $start);
		if ($ini == 0) return '';
		$ini += strlen($start);
		$len = strpos($string, $end, $ini) - $ini;
		$len2 =500000;
		if($end2!=''){
			$len2 = strpos($string, $end2, $ini) - $ini;
		}
		if($len2<$len){
			$len=$len2;
		}
		return substr($string, $ini, $len);
	}
	
		//for using curl instead of fopen
	private function file_get_contents_curl($url) {
		set_time_limit(60);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 60);
		curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);       

		$data = curl_exec($ch);
		curl_close($ch);

		return $data;
	}
	
	/**
	 * ajax for testing the api key
	 * @access  public
	 * @since   1.0.0
	 * @return  void
	 */
	public function wpfbr_ajax_testing_api(){
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		check_ajax_referer('randomnoncestring', 'wpfb_nonce');
		
		$apikey = $_POST['apikey'];
		
		$goodkey = false;
		
		//remote get the autocomplete first
		//https://maps.googleapis.com/maps/api/place/autocomplete/json?input=1600+Amphitheatre&key=<API_KEY>		
		$url = "https://maps.googleapis.com/maps/api/place/autocomplete/json?input=1600+Amphitheatre&key=".$apikey;
		$data = wp_remote_get( $url );

		if ( is_wp_error( $data ) ) 
		{
			$response['error_message'] 	= $data->get_error_message();
			$reponse['status'] 		= $data->get_error_code();
			print_r($response);
		}
		$response = json_decode( $data['body'], true );
		
		if(isset($response['predictions'][0]['place_id'])){
			//autocomplete is working
			echo "- Autocomplete is working.<br>";
			$goodkey = true;
		} else {
			//key not good
			echo "- Something is wrong with this Google API Key. Error from Google...<br><br>";
			print_r($response);
		}
		
		if($goodkey){
				//remote get place if passed outcomplete
				$url = "https://maps.googleapis.com/maps/api/place/details/json?placeid=ChIJC8DB3J5sYogRV8b_lTk20U4&key=".$apikey;
				$data = wp_remote_get( $url );

				if ( is_wp_error( $data ) ) 
				{
					$response['error_message'] 	= $data->get_error_message();
					$reponse['status'] 		= $data->get_error_code();
					print_r($response);
				}
				$response = json_decode( $data['body'], true );
				
				if(isset($response['result']['name'])){
					//place lookup is working
					echo "- Place Look-up is working.<br><br>";
					echo "- This key should be good to go. Make sure to click Save Settings at the bottom.<br><br>";
				} else {
					echo "- Something is wrong with this Google API Key. Error from Google...<br><br>";
					print_r($response);
				}
		}
		die();
				
	}
	
		/**
	 * displays message in admin if it's been longer than days.
	 * @access  public
	 * @since   1.0.0
	 * @return  void
	 */
	public function wprp_admin_notice__success () {

		$activatedtime = get_option('wprev_activated_time_google');
		//if this is an old install then use 23 days ago
		if($activatedtime==''){
			$activatedtime= time() - (86400*12);
			update_option( 'wprev_activated_time_google', $activatedtime );
		}
		$thirtydaysago = time() - (86400*15);
		
		// Dismissing the notice writes options, so the link must carry a nonce.
		$wprevpronotice = '';
		if ( isset( $_GET['wprevpronotice'] ) && is_string( $_GET['wprevpronotice'] ) ) {
			$wprevpronotice = sanitize_text_field( wp_unslash( $_GET['wprevpronotice'] ) );
		}
		if ( 'mlater_google' === $wprevpronotice || 'notagain_google' === $wprevpronotice ) {
			check_admin_referer( 'wprev_google_notice' );
			if ( 'mlater_google' === $wprevpronotice ) {
				update_option( 'wprev_notice_hide_google', 'later' );
				$newtime = time() - (86400*15);
				update_option( 'wprev_activated_time_google', $newtime );
				$activatedtime = $newtime;
			} else {
				update_option( 'wprev_notice_hide_google', 'never' );
			}
		}
		
		$wprev_notice_hide = get_option('wprev_notice_hide_google');

		if($activatedtime<$thirtydaysago && $wprev_notice_hide!='never'){
		
			$urltrimmedtab = remove_query_arg( array('taction', 'tid', 'sortby', 'sortdir', 'opt') );
			$urlmayberlater = esc_url( wp_nonce_url( add_query_arg( 'wprevpronotice', 'mlater_google', $urltrimmedtab ), 'wprev_google_notice' ) );
			$urlnotagain = esc_url( wp_nonce_url( add_query_arg( 'wprevpronotice', 'notagain_google', $urltrimmedtab ), 'wprev_google_notice' ) );
			
			$temphtml = '<p>Hey, I noticed you\'ve been using my <b>WP Google Review Slider</b> plugin for a while now – that’s awesome! Could you please do me a BIG favor and give it a 5-star rating on WordPress? <br>
			Thanks!<br>
			~ Josh W.<br></p>
			<ul>
			<li><a href="https://wordpress.org/support/plugin/wp-google-places-review-slider/reviews/#new-post" target="_blank">Ok, you deserve it</a></li>
			<li><a href="'.$urlmayberlater.'">Not right now, maybe later</a></li>
			<li><a href="'.$urlnotagain.'">Don\'t remind me again</a></li>
			</ul>
			<p>P.S. If you\'ve been thinking about upgrading to the <a href="https://wpreviewslider.com/" target="_blank">Pro</a> version, here\'s a 10% off coupon code you can use! ->  <b>wprevpro10off</b></p>';
			
			?>
			<div class="notice notice-info">
				<div class="wprevpro_admin_notice" style="color: #007500;">
				<?php _e( $temphtml, $this->_token ); ?>
				</div>
			</div>
			<?php
		}

	}
	
		/**
	 * add dashboard widget to wordpress admin
	 * @access  public
	 * @since   7.3
	 * @return  void
	 */
	public function wprevpro_dashboard_widget() {
		global $wp_meta_boxes;
		//wp_add_dashboard_widget('custom_help_widget', 'Theme Support', 'custom_dashboard_help');
		add_meta_box( 'googlerevsid', 'WP Google Review Slider Recent Reviews', array($this,'custom_dashboard_help'), 'dashboard', 'side', 'high' );
	}
	 
	public function custom_dashboard_help() {
		global $wpdb;
		$reviews_table_name = $wpdb->prefix . 'wpfb_reviews';
		$tempquery = "select * from ".$reviews_table_name." ORDER by created_time_stamp Desc limit 4";
		$reviewrows = $wpdb->get_results($tempquery);
		$now = time(); // or your date as well
		
		echo '<style>
			img.wprev_dash_avatar {float: left;margin-right: 8px;border-radius: 20px;}
			.wprev_dash_stars {float: right;}
			p.wprev_dash_text {margin-top: -6px;}
			span.wprev_dash_timeago {font-size: 12px;font-style: italic;}
			</style>';
			
		echo '<style>
			img.wprev_dash_avatar {float: left;margin-right: 8px;border-radius: 20px;}
			.wprev_dash_stars {float: right;}
			p.wprev_dash_text {margin-top: -6px;}
			span.wprev_dash_timeago {font-size: 12px;font-style: italic;}
			.wprev_dash_revdiv {min-height: 50px;}
			</style>';
		echo '<ul>';
		foreach ( $reviewrows as $review ) 
		{
			$timesince = '';
			if(strlen($review->review_text)>130){
				$reviewtext = substr($review->review_text,0,130).'...';
			} else {
				$reviewtext = $review->review_text;
			}
			
			$your_date = $review->created_time_stamp;
			$datediff = $now - $your_date;
			$daysago = round($datediff / (60 * 60 * 24));
			if($daysago==1){
				$daysagohtml = $daysago.' day ago';
			} else {
				$daysagohtml = $daysago.' days ago';
			}
			if($review->rating<1){
				if($review->recommendation_type=='positive'){
					$review->rating=5;
				} else {
					$review->rating=2;
				}
			}

			$imgs_url = plugin_dir_url(__DIR__).'/public/partials/imgs/';
			$starfile = 'stars_'.$review->rating.'_yellow.png';
			$starhtml='<img src="'.$imgs_url."".$starfile.'" alt="'.$review->rating.' star rating" class="wprev_dash_stars">';
			
			$avatarhtml = '';
			if(isset($review->userpic) && $review->userpic!=''){
				$avatarhtml = '<img alt="" src="'.esc_url($review->userpic).'" class="wprev_dash_avatar" height="40" width="40">';
			}
			
			echo '<li><div class="wprev_dash_revdiv">'.$avatarhtml.'<div class="wprev_dash_stars">'.$starhtml.'</div><h4 class="wprev_dash_name">'.esc_html($review->reviewer_name).' - <span class="wprev_dash_timeago">'.esc_html($daysagohtml).'</span></h4><p class="wprev_dash_text">'.esc_html($reviewtext).'</p></div></li>';
			
		}
		echo '</ul>';
		
		echo '<div><a href="admin.php?page=wp_google-reviews">All Reviews</a> - <a href="https://wpreviewslider.com/" target="_blank">Go Pro For More Cool Features!</a></div>';
	}
	
	//-----for updating options for total and avg based on pageid
	public function updatetotalavgreviews($type, $pageid, $avg, $total, $pagename = ''){
		$ratingsarray= array();
		$pagetype='';
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpfb_reviews';
		//fix for comma in some languages
		$avg = str_replace(",",".",$avg);
		$option = 'wppro_total_avg_reviews';

		//get existing option array of fb cron pages
		$wppro_total_avg_reviews_array = get_option( $option );
		if(isset($wppro_total_avg_reviews_array)){
			$wppro_total_avg_reviews_array = json_decode($wppro_total_avg_reviews_array, true);
		} else {
			$wppro_total_avg_reviews_array = array();
		}
			$field_name = 'rating';
			$prepared_statement = $wpdb->prepare( "SELECT rating, recommendation_type, type FROM {$table_name} WHERE hide != %s AND pageid = %s", 'yes', $pageid);
			$fbreviews = $wpdb->get_results( $prepared_statement );
			
			foreach ( $fbreviews as $fbreview ) 
				{
					//echo $fbreview->post_title;
					if($fbreview->rating>0){
						$tempnum=$fbreview->rating;
					} else if($fbreview->recommendation_type=='positive'){
						$tempnum=5;
					} else if($fbreview->recommendation_type=='negative'){
						$tempnum=2;
					}
					if(isset($tempnum)){
					$ratingsarray[]=$tempnum;
					}
					
					$pagetype = $fbreview->type;
				}
			
			//print_r($ratingsarray);
			$ratingsarray = array_filter($ratingsarray);
			if(count($ratingsarray)>0){
				$avgdb = round(array_sum($ratingsarray) / count($ratingsarray), 3);
				$totaldb =  round(count($ratingsarray), 0);
				$wppro_total_avg_reviews_array[$pageid]['total_indb'] = $totaldb;
				if($avg>0){
					$wppro_total_avg_reviews_array[$pageid]['avg'] = round($avg,3);
				} else {
					//$wppro_total_avg_reviews_array[$pageid]['avg'] = $avgdb;
				}
				if($total>0){
					$wppro_total_avg_reviews_array[$pageid]['total'] = $total;
				} else {
					//$wppro_total_avg_reviews_array[$pageid]['total'] = $totaldb;
				}
				$wppro_total_avg_reviews_array[$pageid]['total_indb'] = $totaldb;
				$wppro_total_avg_reviews_array[$pageid]['avg_indb'] = $avgdb;
			}
		
		//ratings for badge 2
		$temprating = $this->wprp_get_temprating($ratingsarray);
		if(isset($temprating)){
			$wppro_total_avg_reviews_array[$pageid]['numr1'] = array_sum($temprating[1]);
			$wppro_total_avg_reviews_array[$pageid]['numr2'] = array_sum($temprating[2]);
			$wppro_total_avg_reviews_array[$pageid]['numr3'] = array_sum($temprating[3]);
			$wppro_total_avg_reviews_array[$pageid]['numr4'] = array_sum($temprating[4]);
			$wppro_total_avg_reviews_array[$pageid]['numr5'] = array_sum($temprating[5]);
		}

		$new_value = json_encode($wppro_total_avg_reviews_array, JSON_FORCE_OBJECT);
		update_option( $option, $new_value);
		
		//added in 10.9.3 now adding this to table wpfb_total_averages---------
		//will enventually replace the options save

			$valuearray['btp_id']=$pageid;
			$valuearray['btp_name'] = $pagename;
			$valuearray['pagetype']= $pagetype;
			$valuearray['total']='';
			if(isset($wppro_total_avg_reviews_array[$pageid]['total'])){
				$valuearray['total']=$wppro_total_avg_reviews_array[$pageid]['total'];
			}
			$valuearray['total_indb']='';
			if(isset($wppro_total_avg_reviews_array[$pageid]['total_indb'])){
			$valuearray['total_indb']=$wppro_total_avg_reviews_array[$pageid]['total_indb'];
			}
			$valuearray['avg']='';
			if(isset($wppro_total_avg_reviews_array[$pageid]['avg'])){
				$valuearray['avg']=$wppro_total_avg_reviews_array[$pageid]['avg'];
			}
			$valuearray['avg_indb']='';
			if(isset($wppro_total_avg_reviews_array[$pageid]['avg_indb'])){
			$valuearray['avg_indb']=$wppro_total_avg_reviews_array[$pageid]['avg_indb'];
			}
			$valuearray['numr1']=$wppro_total_avg_reviews_array[$pageid]['numr1'];
			$valuearray['numr2']=$wppro_total_avg_reviews_array[$pageid]['numr2'];
			$valuearray['numr3']=$wppro_total_avg_reviews_array[$pageid]['numr3'];
			$valuearray['numr4']=$wppro_total_avg_reviews_array[$pageid]['numr4'];
			$valuearray['numr5']=$wppro_total_avg_reviews_array[$pageid]['numr5'];
			
			
			$this->updatetotalavgreviewstableinsert('page',$valuearray);
		//---------------------------
		//go ahead and update the total and avg for badge here since something has been downloaded.
		//$this->updateallavgtotalstable_templates();
		//$this->updateallavgtotalstable_badges();
	}
		
	//used to actually insert the values from function above
	public function updatetotalavgreviewstableinsert($btp_type,$valuearray){
		global $wpdb;
		$table_name_totalavg = $wpdb->prefix . 'wpfb_total_averages';
		$key = $valuearray['btp_id'];
		$name = $valuearray['btp_name'];
		$temp_total_indb=$valuearray['total_indb'];
		$temp_total='';
		if(isset($valuearray['total'])){
			$temp_total=$valuearray['total'];
		}
		$temp_avg_indb=$valuearray['avg_indb'];
		$temp_avg='';
		if(isset($valuearray['avg'])){
			$temp_avg=$valuearray['avg'];
		}
		$temp_numr1=$valuearray['numr1'];
		$temp_numr2=$valuearray['numr2'];
		$temp_numr3=$valuearray['numr3'];
		$temp_numr4=$valuearray['numr4'];
		$temp_numr5=$valuearray['numr5'];
		$pagetype = '';
		if(isset($valuearray['pagetype'])){
			$pagetype=$valuearray['pagetype'];
		}
		$data = array( 
				'btp_id' => "$key",
				'btp_name' => "$name",
				'btp_type' => "$btp_type",
				'pagetype' => "$pagetype",
				'total_indb' => "$temp_total_indb",
				'total' => "$temp_total",
				'avg_indb' => "$temp_avg_indb",
				'avg' => "$temp_avg",
				'numr1' => "$temp_numr1",
				'numr2' => "$temp_numr2",
				'numr3' => "$temp_numr3",
				'numr4' => "$temp_numr4",
				'numr5' => "$temp_numr5",
				);
				//print_r($data);
		$format = array('%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s'); 
		$insertrow = $wpdb->replace( $table_name_totalavg, $data, $format );
	}
	/*
	public function updateallavgtotalstable_templates(){
		global $wpdb;
		//now update all template totals and averages
		//select all templates and loop through each updating the total and avg
		$table_name = $wpdb->prefix . 'wpfb_post_templates';
		$currentformsobj = $wpdb->get_results("SELECT * FROM $table_name");
		if(count($currentformsobj)>0){
			require_once WPREV_PLUGIN_DIR . 'public/partials/getreviews_class.php';
			$reviewsclass = new GetReviews_Functions();
			foreach ($currentformsobj as &$singleform) {
				//fix for naming
				$currentform[0]=$singleform;
				//turn on load more so we can totals and avgs
				$currentform[0]->load_more='yes';
				$totalreviewsarray = $reviewsclass->wppro_queryreviews($currentform);

				$valuearray['btp_id'] = "template_".$singleform->id;
				$valuearray['btp_name'] = $singleform->title;
				$valuearray['total_indb']= $totalreviewsarray['totalcount'];
				$valuearray['avg_indb']= $totalreviewsarray['totalavg'];
				$valuearray['numr1']=$totalreviewsarray['numr1'];
				$valuearray['numr2']=$totalreviewsarray['numr2'];
				$valuearray['numr3']=$totalreviewsarray['numr3'];
				$valuearray['numr4']=$totalreviewsarray['numr4'];
				$valuearray['numr5']=$totalreviewsarray['numr5'];
				$this->updatetotalavgreviewstableinsert('template',$valuearray);
			}
		}
	}
	public function updateallavgtotalstable_badges(){
		global $wpdb;
		//now updating all badges
		$table_name = $wpdb->prefix . 'wpfb_badges';
		$currentbadgesobj = $wpdb->get_results("SELECT * FROM $table_name");
		if(count($currentbadgesobj)>0){
			require_once WPREV_PLUGIN_DIR . 'public/partials/badge_class.php';	
			foreach ($currentbadgesobj as &$singlebadge) {
				$badgeid = $singlebadge->id;
				$badgetools = new badgetools($badgeid);
				//fix for naming
				$currentform[0]=$singlebadge;
				$badgetotalavgarray = $badgetools->gettotalsaverages();
				//print_r($badgetotalavgarray);
				$valuearray['btp_id'] = "badge_".$singlebadge->id;
				$valuearray['btp_name'] = $singlebadge->title;
				$valuearray['total_indb']= $badgetotalavgarray['finaltotal'];
				$valuearray['avg_indb']= $badgetotalavgarray['finalavg'];
				$temprating = $badgetotalavgarray['temprating'];
				$valuearray['numr1']=array_sum($temprating[1]);
				$valuearray['numr2']=array_sum($temprating[2]);
				$valuearray['numr3']=array_sum($temprating[3]);
				$valuearray['numr4']=array_sum($temprating[4]);
				$valuearray['numr5']=array_sum($temprating[5]);
				$this->updatetotalavgreviewstableinsert('badge',$valuearray);
			}
		}
	}
	*/
	//used to get back number of ratings for each value
	private function wprp_get_temprating($ratingsarray){
		//fist set to blank instead of null
		for ($x = 0; $x <= 5; $x++) {
			$temprating[$x][]=0;
		}
		foreach ( $ratingsarray as $tempnum ) 
		{
			//need to count number of each rating
			if($tempnum==1){
				$temprating[1][]=1;
			} else if($tempnum==2){
				$temprating[2][]=1;
			} else if($tempnum==3){
				$temprating[3][]=1;
			} else if($tempnum==4){
				$temprating[4][]=1;
			} else if($tempnum==5){
				$temprating[5][]=1;
			}
		}
		return $temprating;
	}
	
	
	/**
	 * Ajax, grab template html to preview on admin
	 * @access  admin
	 * @since   14.4
	 * @return  void
	 */
	public function wprp_previewtemplate_ajax(){
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		$tid = stripslashes($_POST['tid']);
		check_ajax_referer('randomnoncestring', 'wpfb_nonce');
		
		$returnarray = $this->wprp_previewtemplate_ajax_get($tid);
		
		$returnjson = json_encode($returnarray);
		
		echo $returnjson;
		die();
	}
	public function wprp_previewtemplate_ajax_get($tid){
		
		$dbmsg = "success";
		$atts = array('tid' => $tid);
		
		$dir = plugin_dir_path( __FILE__ );
		//get the form html here and return it.
		require_once plugin_dir_path( __DIR__ ). 'public/class-wp-google-reviews-public.php';
		$plugin_public_class = new WP_Google_Reviews_Public( $this->get_token(), $this->get_version() );
		
		$templatehtml = $plugin_public_class->wprev_usetemplate_func( $atts, $content = null );

		$returnarray['tid']=$tid;
		$returnarray['ack'] =$dbmsg;
		$returnarray['templatehtml'] =$templatehtml;
		
		return $returnarray;

	}
	
	/**
	 * Ajax, save review template to db
	 * @access  admin
	 * @since   14.4
	 * @return  void
	 */
	public function wprp_savetemplate_ajax(){
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}

		$formdata = isset( $_POST['data'] ) ? stripslashes( $_POST['data'] ) : '';
		$formarray = json_decode($formdata,true);
		//print_r($formarray);
		//die();

		check_ajax_referer('randomnoncestring', 'wpfb_nonce');

		if ( ! is_array( $formarray ) ) {
			echo json_encode( array( 'ack' => 'error', 'ackmessage' => 'Invalid form data.' ) );
			die();
		}

		echo json_encode( $this->wprp_save_template_fields( $formarray ) );
		die();
	}

	/**
	 * Insert or update a review template from Templates page field values.
	 *
	 * Shared by the Templates page (ajax save) and the setup wizard, so both
	 * store templates the same way.
	 *
	 * @since 18.13
	 * @param array $formarray Field name => value, as posted by the Templates page form.
	 * @return array Save result with iu, ack, ackmessage, t_id and the rendered templatehtml.
	 */
	public function wprp_save_template_fields( $formarray ) {
		if ( ! is_array( $formarray ) ) {
			$formarray = array();
		}
		// Fields read below without an isset() check. A caller that leaves some out gets ''.
		$formarray = array_merge(
			array_fill_keys(
				array(
					'edittid', 'wpfbr_template_title', 'wpfbr_template_type', 'wprevpro_template_style',
					'wpfbr_t_display_num', 'wpfbr_t_display_num_rows', 'wpfbr_t_display_order', 'wpfbr_t_hidenotext',
					'wpfbr_template_css', 'wpfbr_t_createslider', 'wpfbr_t_numslides', 'wprevpro_t_read_more',
					'wprevpro_t_read_more_text', 'wprevpro_t_review_same_height', 'wprevpro_template_misc_showstars',
					'wprevpro_template_misc_showdate', 'wprevpro_template_misc_avataropt', 'wprevpro_template_misc_showicon',
					'wprevpro_template_misc_bgcolor1', 'wprevpro_template_misc_bgcolor2', 'wprevpro_template_misc_tcolor1',
					'wprevpro_template_misc_tcolor2', 'wprevpro_template_misc_tcolor3', 'wprevpro_template_misc_bradius',
					'wprevpro_t_showmedia', 'wprevpro_template_misc_verified', 'wprevpro_template_misc_lastname',
					'wprevpro_t_blocation', 'wprevpro_t_bshape', 'wprevpro_t_bimgsize', 'wprevpro_t_bbradius',
					'wprevpro_t_bbwidth', 'wprevpro_t_bbcolor', 'wprevpro_t_bbkcolor', 'wprevpro_t_bbtnurl',
					'wprevpro_t_bbtncolor', 'wprevpro_t_bimgurl', 'wprevpro_t_bname', 'wprevpro_t_bnameurl',
					'wprevpro_t_read_more_num', 'wprevpro_t_read_more_color', 'wpfbr_t_min_rating',
				),
				''
			),
			$formarray
		);

		global $wpdb;
		$table_name = $wpdb->prefix . 'wpfb_post_templates';

		//get form submission values and then save or update
		$t_id = sanitize_text_field($formarray['edittid']);


		$title = htmlentities($formarray['wpfbr_template_title']);
		$template_type = htmlentities($formarray['wpfbr_template_type']);
		$style = htmlentities($formarray['wprevpro_template_style']);
		if ( $style !== '1' && $style !== '6' ) {
			$style = '1';
			if ( ! empty( $t_id ) ) {
				$existing_style = $wpdb->get_var( $wpdb->prepare( "SELECT style FROM {$table_name} WHERE id = %d", absint( $t_id ) ) );
				if ( $existing_style === '1' || $existing_style === '6' ) {
					$style = $existing_style;
				}
			}
		}
		$display_num = htmlentities($formarray['wpfbr_t_display_num']);
		$display_num_rows = htmlentities($formarray['wpfbr_t_display_num_rows']);
		$display_order = htmlentities($formarray['wpfbr_t_display_order']);
		$hide_no_text = htmlentities($formarray['wpfbr_t_hidenotext']);
		$template_css = htmlentities($formarray['wpfbr_template_css']);
		
		$createslider = sanitize_text_field( $formarray['wpfbr_t_createslider'] );
		if ( 'no' !== $createslider ) {
			$createslider = 'yes';
		}
		$numslides = absint( $formarray['wpfbr_t_numslides'] );
		if ( $numslides < 2 ) {
			$numslides = 3;
		}
		if ( $numslides > 10 ) {
			$numslides = 10;
		}
		
		$read_more = sanitize_text_field($formarray['wprevpro_t_read_more']);
		$read_more_text = sanitize_text_field($formarray['wprevpro_t_read_more_text']);
		$review_same_height = sanitize_text_field($formarray['wprevpro_t_review_same_height']);

		$slidermobileview = '';
		if ( isset( $formarray['wprevpro_slidermobileview'] ) && 'one' === sanitize_text_field( $formarray['wprevpro_slidermobileview'] ) ) {
			$slidermobileview = 'one';
		}

		
		//santize
		$title = sanitize_text_field( $title );
		$template_type = sanitize_text_field( $template_type );
		$display_order = sanitize_text_field( $display_order );
		$template_css = sanitize_text_field( $template_css );
		$display_order = sanitize_text_field( $display_order );

		
		//template misc
		$templatemiscarray = array();
		
		$templatemiscarray['showstars']=sanitize_text_field($formarray['wprevpro_template_misc_showstars']);
		$templatemiscarray['showdate']=sanitize_text_field($formarray['wprevpro_template_misc_showdate']);
		$templatemiscarray['avataropt']=sanitize_text_field($formarray['wprevpro_template_misc_avataropt']);
		$templatemiscarray['showicon']=sanitize_text_field($formarray['wprevpro_template_misc_showicon']);
		$templatemiscarray['bgcolor1']=sanitize_hex_color($formarray['wprevpro_template_misc_bgcolor1']);
		$templatemiscarray['bgcolor2']=sanitize_hex_color($formarray['wprevpro_template_misc_bgcolor2']);
		$templatemiscarray['tcolor1']=sanitize_hex_color($formarray['wprevpro_template_misc_tcolor1']);
		$templatemiscarray['tcolor2']=sanitize_hex_color($formarray['wprevpro_template_misc_tcolor2']);
		$templatemiscarray['tcolor3']=sanitize_hex_color($formarray['wprevpro_template_misc_tcolor3']);
		$templatemiscarray['bradius']=sanitize_text_field($formarray['wprevpro_template_misc_bradius']);
		$tfont1_val = isset( $formarray['wprevpro_template_misc_tfont1'] ) ? absint( $formarray['wprevpro_template_misc_tfont1'] ) : 0;
		$tfont2_val = isset( $formarray['wprevpro_template_misc_tfont2'] ) ? absint( $formarray['wprevpro_template_misc_tfont2'] ) : 0;
		$templatemiscarray['tfont1'] = $tfont1_val > 0 ? (string) $tfont1_val : '';
		$templatemiscarray['tfont2'] = $tfont2_val > 0 ? (string) $tfont2_val : '';
		$templatemiscarray['showmedia']=sanitize_text_field($formarray['wprevpro_t_showmedia']);
		$templatemiscarray['verified']=sanitize_text_field($formarray['wprevpro_template_misc_verified']);
		$templatemiscarray['lastnameformat']=sanitize_text_field($formarray['wprevpro_template_misc_lastname']);
		
		//badge options
		$templatemiscarray['blocation']=sanitize_text_field($formarray['wprevpro_t_blocation']);
		$templatemiscarray['filtersource']=WP_Google_Reviews_Sanitize::sanitize_filtersource( isset( $formarray['wprevpro_t_filtersource'] ) ? $formarray['wprevpro_t_filtersource'] : '' );
		
		if(isset($formarray['wprevpro_t_bhreviews'])){
			$templatemiscarray['bhreviews']=sanitize_text_field($formarray['wprevpro_t_bhreviews']);
		}
		if(isset($formarray['wprevpro_t_bhbtn'])){
			$templatemiscarray['bhbtn']=sanitize_text_field($formarray['wprevpro_t_bhbtn']);
		}
		if(isset($formarray['wprevpro_t_bhbased'])){
			$templatemiscarray['bhbased']=sanitize_text_field($formarray['wprevpro_t_bhbased']);
		}
		if(isset($formarray['wprevpro_t_bhphoto'])){
			$templatemiscarray['bhphoto']=sanitize_text_field($formarray['wprevpro_t_bhphoto']);
		}
		if(isset($formarray['wprevpro_t_bhname'])){
			$templatemiscarray['bhname']=sanitize_text_field($formarray['wprevpro_t_bhname']);
		}
		if(isset($formarray['wprevpro_t_bcenter'])){
			$templatemiscarray['bcenter']=sanitize_text_field($formarray['wprevpro_t_bcenter']);
		}
		if(isset($formarray['wprevpro_t_bdropsh'])){
			$templatemiscarray['bdropsh']=sanitize_text_field($formarray['wprevpro_t_bdropsh']);
		}
		if(isset($formarray['wprevpro_t_bhpow'])){
			$templatemiscarray['bhpow']=sanitize_text_field($formarray['wprevpro_t_bhpow']);
		}
		if(isset($formarray['wprevpro_t_bobasedon'])){
			$templatemiscarray['bobasedon']=sanitize_text_field($formarray['wprevpro_t_bobasedon']);
		}
		if(isset($formarray['wprevpro_t_borevus'])){
			$templatemiscarray['borevus']=sanitize_text_field($formarray['wprevpro_t_borevus']);
		}
				//more slider options.
		$templatemiscarray['slideautodelay'] = isset( $formarray['wpfbr_t_slideautodelay'] ) ? sanitize_text_field( $formarray['wpfbr_t_slideautodelay'] ) : '';
		$templatemiscarray['slidespeed'] = isset( $formarray['wpfbr_t_slidespeed'] ) ? sanitize_text_field( $formarray['wpfbr_t_slidespeed'] ) : '';
		if ( isset( $formarray['wprevpro_sliderautoplay'] ) ) {
			$templatemiscarray['sliderautoplay'] = sanitize_text_field( $formarray['wprevpro_sliderautoplay'] );
		}
		if ( isset( $formarray['wprevpro_sliderarrows'] ) ) {
			$templatemiscarray['sliderhideprevnext'] = ( 'no' === sanitize_text_field( $formarray['wprevpro_sliderarrows'] ) ) ? 'yes' : '';
		} elseif ( isset( $formarray['wprevpro_sliderhideprevnext'] ) ) {
			$templatemiscarray['sliderhideprevnext'] = sanitize_text_field( $formarray['wprevpro_sliderhideprevnext'] );
		}
		if ( isset( $formarray['wprevpro_sliderdots'] ) ) {
			$templatemiscarray['sliderhidedots'] = ( 'no' === sanitize_text_field( $formarray['wprevpro_sliderdots'] ) ) ? 'yes' : '';
		} elseif ( isset( $formarray['wprevpro_sliderhidedots'] ) ) {
			$templatemiscarray['sliderhidedots'] = sanitize_text_field( $formarray['wprevpro_sliderhidedots'] );
		}
		if ( isset( $formarray['wprevpro_sliderheight'] ) ) {
			$templatemiscarray['sliderfixedheight'] = ( 'no' === sanitize_text_field( $formarray['wprevpro_sliderheight'] ) ) ? 'yes' : '';
		} elseif ( isset( $formarray['wprevpro_sliderfixedheight'] ) ) {
			$templatemiscarray['sliderfixedheight'] = sanitize_text_field( $formarray['wprevpro_sliderfixedheight'] );
		}

		$templatemiscarray['bshape']=sanitize_text_field($formarray['wprevpro_t_bshape']);
		$templatemiscarray['bimgsize']=sanitize_text_field($formarray['wprevpro_t_bimgsize']);
		$templatemiscarray['bbradius']=sanitize_text_field($formarray['wprevpro_t_bbradius']);
		$templatemiscarray['bbwidth']=sanitize_text_field($formarray['wprevpro_t_bbwidth']);
		$templatemiscarray['bbcolor']=WP_Google_Reviews_Sanitize::sanitize_css_color($formarray['wprevpro_t_bbcolor']);
		$templatemiscarray['bbkcolor']=WP_Google_Reviews_Sanitize::sanitize_css_color($formarray['wprevpro_t_bbkcolor']);
		$templatemiscarray['bbtnurl']=sanitize_text_field($formarray['wprevpro_t_bbtnurl']);
		$templatemiscarray['bbtncolor']=WP_Google_Reviews_Sanitize::sanitize_css_color($formarray['wprevpro_t_bbtncolor']);
		$templatemiscarray['bimgurl']=sanitize_text_field($formarray['wprevpro_t_bimgurl']);
		$templatemiscarray['bname']=sanitize_text_field($formarray['wprevpro_t_bname']);
		$templatemiscarray['bnameurl']=sanitize_text_field($formarray['wprevpro_t_bnameurl']);
		$templatemiscarray['blocation']=sanitize_text_field($formarray['wprevpro_t_blocation']);
		
		//read more
		$templatemiscarray['read_more_num']=sanitize_text_field($formarray['wprevpro_t_read_more_num']);
		$templatemiscarray['read_more_color']=WP_Google_Reviews_Sanitize::sanitize_css_color($formarray['wprevpro_t_read_more_color']);


		$templatemiscjson = json_encode($templatemiscarray);
		
		
		//only save if using pro version
		
		
		$min_rating = sanitize_text_field($formarray['wpfbr_t_min_rating']);
		
			$min_words = "";
			$max_words = "";			
			$rtype = '["google"]';
			$rpage = "";
			$showreviewsbyid="";
			$sliderautoplay = "";
			$sliderdirection = "";
			$sliderarrows = "";
			$sliderdots = "";
			$sliderdelay = "";
			$sliderheight = "";

		$timenow = time();
		
		//+++++++++need to sql escape using prepare+++++++++++++++++++
		//+++++++++++++++++++++++++++++++++++++++++++++++++++++
		//insert or update
			$data = array( 
				'title' => "$title",
				'template_type' => "$template_type",
				'style' => "$style",
				'created_time_stamp' => "$timenow",
				'display_num' => "$display_num",
				'display_num_rows' => "$display_num_rows",
				'display_order' => "$display_order", 
				'hide_no_text' => "$hide_no_text",
				'template_css' => "$template_css", 
				'min_rating' => "$min_rating", 
				'min_words' => "$min_words",
				'max_words' => "$max_words",
				'rtype' => "$rtype", 
				'rpage' => "$rpage",
				'createslider' => "$createslider",
				'numslides' => "$numslides",
				'sliderautoplay' => "$sliderautoplay",
				'sliderdirection' => "$sliderdirection",
				'sliderarrows' => "$sliderarrows",
				'sliderdots' => "$sliderdots",
				'sliderdelay' => "$sliderdelay",
				'sliderheight' => "$sliderheight",
				'showreviewsbyid' => "$showreviewsbyid",
				'template_misc' => "$templatemiscjson",
				'read_more' => "$read_more",
				'read_more_text' => "$read_more_text",
				'slidermobileview' => "$slidermobileview",
				'review_same_height' => "$review_same_height"
				);
			$format = array( 
					'%s',
					'%s',
					'%d',
					'%d',
					'%d',
					'%d',
					'%s',
					'%s',
					'%s',
					'%d',
					'%d',
					'%d',
					'%s',
					'%s',
					'%s',
					'%d',
					'%s',
					'%s',
					'%s',
					'%s',
					'%d',
					'%s',
					'%s',
					'%s',
					'%s',
					'%s',
					'%s'
				); 
		$returnarray['iu'] =''; 
		$returnarray['ack'] ='';
		$returnarray['ackmessage'] ='';
		$returnarray['t_id']='';
		if($t_id==""){
			$returnarray['iu'] ='insert';
			//insert
			$inserttemplate = $wpdb->insert( $table_name, $data, $format );
			$t_id = $wpdb->insert_id;
				if(!$inserttemplate){
					$dbmsg = __('Unable to update. Try refreshing the page. If that does not work then try de-activating and re-activating the plugin.', 'wp-review-slider-pro');
					$returnarray['ack'] ='error';
				} else {
					$dbmsg = __('Template Saved!', 'wp-review-slider-pro');
					$returnarray['ack'] ='success';
				}
		} else {
			//update
			$returnarray['iu'] ='update';
			$updatetempquery = $wpdb->update($table_name, $data, array( 'id' => $t_id ), $format, array( '%d' ));
			// 0 rows is a save with nothing changed (same values in the same second), not a failure.
			if ( false !== $updatetempquery ) {
				$returnarray['ack'] ='success';
				$dbmsg = __('Template Updated!', 'wp-review-slider-pro');
			} else {
				//$wpdb->show_errors();
				//$wpdb->print_error();
				$returnarray['ack'] ='error';
				$dbmsg = __('Unable to update. Try refreshing the page. If that does not work then try de-activating and re-activating the plugin.', 'wp-review-slider-pro');
			}
			
			
		}
		
		$returnarray['t_id']=$t_id;
		$returnarray['ackmessage'] =$dbmsg;

		//can we go ahead and return the html for the preview here?
		$returnpreview = $this->wprp_previewtemplate_ajax_get($t_id);
		$returnarray['templatehtml'] = $returnpreview['templatehtml'];

		return $returnarray;
	}
		
	
	
	public function get_token() {
		return $this->_token;
	}
	public function get_version() {
		return $this->version;
	}
	
	/**
	 * DataForSEO AJAX Handlers
	 */
	
	/**
	 * Get daily remaining reviews count
	 */
	public function wpfbr_ajax_dfs_daily_remaining() {
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		check_ajax_referer('randomnoncestring', 'nonce');
		
		$user_id = get_current_user_id();
		$today = date('Y-m-d');
		$daily_usage = get_user_meta($user_id, 'dfs_daily_reviews_' . $today, true);
		$daily_usage = $daily_usage ? intval($daily_usage) : 0;
		$remaining = max(0, 100 - $daily_usage);
		
		wp_send_json_success(array(
			'remaining' => $remaining,
			'used' => $daily_usage,
			'limit' => 100
		));
	}
	
	/**
	 * Test DataForSEO search
	 */
	public function wpfbr_ajax_dfs_test_search() {
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		check_ajax_referer('randomnoncestring', 'nonce');
		
		$search_terms = sanitize_text_field($_POST['search_terms']);
		$location = sanitize_text_field($_POST['location']);
		$language = sanitize_text_field($_POST['language']);
		$sort_option = sanitize_text_field($_POST['sort_option']);
		$edit_place = sanitize_text_field($_POST['edit_place']);

		if (empty($search_terms)) {
			wp_send_json_error(array('message' => 'Search terms are required'));
		}
		
		// Prepare request to external crawler server
		$ip_server = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : urlencode(get_site_url());
		$siteurl = get_site_url();
		$user_id = get_current_user_id();
		
		$crawler_url = 'https://crawl.ljapps.com/crawlrevs?' . http_build_query(array(
			'rip' => $ip_server,
			'surl' => $siteurl,
			'stype' => 'dataforseo',
			'scrapequery' => $search_terms,
			'limit' => 10,
			'pagenum' => 1,
			'locationtype' => $location,
			'nhful' => $sort_option,
			'tempbusinessname' => '',
			'user_id' => $user_id,
			'nobot' => 1
		));
		
		// Debug: Log the crawler URL (removed for focus)
		
		// Make request to external server
		$response = wp_remote_get($crawler_url, array(
			'timeout' => 60,
			'sslverify' => false,
			'headers' => array(
				'Content-Type' => 'application/json',
				'Accept' => 'application/json'
			)
		));

		//check for block
		$serverresponse  = wp_remote_retrieve_body( $response ); // use the content ('' when the request failed)
		//$serverresponse = "Please wait while your request is being verified"; //testing
		if (strpos($serverresponse, "Please wait while your request is being verified") !== false || !isset($serverresponse) || $serverresponse=='' || strpos($serverresponse, "Access denied by Imunify360 bot-protection.") !== false || strpos($serverresponse, "415 Unsupported Media Type") !== false) {
			//this site is greylisted by imunify360 on cloudways, call backup digital ocean server
			//$tempurlvalue = 'https://ocean.ljapps.com/crawlrevs.php?rip='.$ip_server.'&surl='.$siteurl.'&stype=googlecheck&scrapequery='.urlencode($gplaceid).'&nobot=1&sfp=free';
			$tempurlvalue =	 'https://ocean.ljapps.com/crawlrevs.php?' . http_build_query(array(
				'rip' => $ip_server,
				'surl' => $siteurl,
				'stype' => 'dataforseo',
				'scrapequery' => $search_terms,
				'limit' => 10,
				'pagenum' => 1,
				'locationtype' => $location,
				'nhful' => $sort_option,
				'tempbusinessname' => '',
				'user_id' => $user_id,
				'nobot' => 1
			));
			$response = wp_remote_get( $tempurlvalue, array( 'sslverify' => false, 'timeout' => 60 ) );
				if ( is_array( $response ) && ! is_wp_error( $response ) ) {
					$headers = $response['headers']; // array of http header lines
					$serverresponse    = $response['body']; // use the content
				}
			}
		
		// Debug: Log the response (removed for focus)
		
		if (is_wp_error($response)) {
			$error_msg = 'Failed to contact crawler server: ' . $response->get_error_message();
			// Debug: Log error (removed for focus)
			wp_send_json_error(array('message' => $error_msg));
		}
		
		$body = wp_remote_retrieve_body($response);
		$results = json_decode($body, true);
		
		if ($results && $results['ack'] === 'crawling' && isset($results['result']['ack']) && $results['result']['ack'] === 'error') {
			// The crawl server could not start the task; pass its reason on instead of an empty task id.
			$error_msg = !empty($results['result']['ackmsg']) ? $results['result']['ackmsg'] : 'Unknown error occurred';
			wp_send_json_error(array('message' => $error_msg));
		} elseif ($results && $results['ack'] === 'crawling') {

			// Check if task_id is in the main results or nested in result array
			$task_id = null;
			if (isset($results['task_id'])) {
				$task_id = $results['task_id'];
			} elseif (isset($results['result']['task_id'])) {
				$task_id = $results['result']['task_id'];
			}
			
			$response_data = array(
				'task_id' => $task_id,
				'daily_remaining' => isset($results['daily_remaining']) ? $results['daily_remaining'] : 100
			);
			
			wp_send_json_success($response_data);
		} elseif ($results && $results['ack'] === 'success') {
			wp_send_json_success(array(
				'business_info' => isset($results['business_info']) ? $results['business_info'] : null,
				'daily_remaining' => isset($results['daily_remaining']) ? $results['daily_remaining'] : 100
			));
		} else {
			// Check for error message in different possible fields
			$error_msg = 'Unknown error occurred';
			if (isset($results['ackmessage'])) {
				$error_msg = $results['ackmessage'];
			} elseif (isset($results['ackmsg'])) {
				$error_msg = $results['ackmsg'];
			} elseif (isset($results['message'])) {
				$error_msg = $results['message'];
			}
			
			wp_send_json_error(array('message' => $error_msg));
		}
	}
	
	/**
	 * Download DataForSEO reviews
	 */
	public function wpfbr_ajax_dfs_download_reviews() {
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}
		
		check_ajax_referer('randomnoncestring', 'nonce');
		
		$search_terms = sanitize_text_field($_POST['search_terms']);
		$location = sanitize_text_field($_POST['location']);
		$language = sanitize_text_field($_POST['language']);
		$sort_option = sanitize_text_field($_POST['sort_option']);
		$review_count = 20;
		
		if (empty($search_terms)) {
			wp_send_json_error(array('message' => 'Search terms are required'));
		}
		
		if ($review_count <= 0 || $review_count > 100) {
			wp_send_json_error(array('message' => 'Review count must be between 1 and 100'));
		}
		
		// Prepare request to external crawler server
		$ip_server = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : urlencode(get_site_url());
		$siteurl = get_site_url();
		$user_id = get_current_user_id();
		
		$crawler_url = 'https://crawl.ljapps.com/crawlrevs?' . http_build_query(array(
			'rip' => $ip_server,
			'surl' => $siteurl,
			'stype' => 'dataforseo',
			'scrapequery' => $search_terms,
			'limit' => $review_count,
			'pagenum' => 1,
			'locationtype' => $location,
			'nhful' => $sort_option,
			'tempbusinessname' => '',
			'user_id' => $user_id,
			'nobot' => 1
		));
		
		// Make request to external server
		$response = wp_remote_get($crawler_url, array(
			'timeout' => 120, // Longer timeout for downloads
			'sslverify' => false,
			'headers' => array(
				'Content-Type' => 'application/json',
				'Accept' => 'application/json'
			)
		));

		//check for block
		$serverresponse    = $response['body']; // use the content
		//$serverresponse = "Please wait while your request is being verified"; //testing
		if (strpos($serverresponse, "Please wait while your request is being verified") !== false || !isset($serverresponse) || $serverresponse=='' || strpos($serverresponse, "Access denied by Imunify360 bot-protection.") !== false || strpos($serverresponse, "415 Unsupported Media Type") !== false || strpos($serverresponse, "503 Service Unavailable") !== false || strpos($serverresponse, "502 Bad Gateway") !== false || strpos($serverresponse, "504 Gateway Timeout") !== false || strpos($serverresponse, "500 Internal Server Error") !== false || strpos($serverresponse, "404 Not Found") !== false || strpos($serverresponse,"stream_socket_client") !== false || strpos($serverresponse,"Failed to connect to") !== false) {
			//this site is greylisted by imunify360 on cloudways, call backup digital ocean server
			$tempurlvalue =	 'https://ocean.ljapps.com/crawlrevs.php?' . http_build_query(array(
				'rip' => $ip_server,
				'surl' => $siteurl,
				'stype' => 'dataforseo',
				'scrapequery' => $search_terms,
				'limit' => $review_count,
				'pagenum' => 1,
				'locationtype' => $location,
				'nhful' => $sort_option,
				'tempbusinessname' => '',
				'user_id' => $user_id,
				'nobot' => 1
			));
			$response = wp_remote_get( $tempurlvalue, array( 'sslverify' => false, 'timeout' => 60 ) );
				if ( is_array( $response ) && ! is_wp_error( $response ) ) {
					$headers = $response['headers']; // array of http header lines
					$serverresponse    = $response['body']; // use the content
				}
		}
		
		if (is_wp_error($response)) {
			wp_send_json_error(array('message' => 'Failed to contact crawler server: ' . $response->get_error_message()));
		}
		
		$body = wp_remote_retrieve_body($response);
		$results = json_decode($body, true);
		
		if ($results && $results['ack'] === 'success') {
			// Save reviews to database
			$place_id = isset($results['business_info']['foundplaceid']) ? $results['business_info']['foundplaceid'] : '';
			$business_name = isset($results['business_info']['businessname']) ? $results['business_info']['businessname'] : '';
			
			$saved_count = $this->save_dataforseo_reviews($results['reviews'], $place_id, $business_name);
			
			// Save business info to wprev_google_crawls option
			if (!empty($results['business_info'])) {
				// For direct downloads, we need to find the entry by place_id since we don't have task_id
				$this->save_dataforseo_business_info_by_place_id($place_id, $results['business_info']);
			}
			
			wp_send_json_success(array(
				'downloaded_count' => $saved_count,
				'daily_remaining' => $results['daily_remaining'],
				'message' => "Successfully downloaded {$saved_count} reviews"
			));
		} else {
			$error_msg = isset($results['ackmsg']) ? $results['ackmsg'] : 'Unknown error occurred';
			wp_send_json_error(array('message' => $error_msg));
		}
	}
	
	/**
	 * Poll DataForSEO task results
	 */
	public function wpfbr_ajax_dfs_poll_results() {
		// Check user capabilities FIRST - prevent Broken Access Control vulnerability
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
			return;
		}

		check_ajax_referer('randomnoncestring', 'nonce');

		$task_id = isset($_POST['task_id']) ? sanitize_text_field($_POST['task_id']) : '';

		$result = $this->wpfbr_dfs_poll_task($task_id);
		if (!empty($result['success'])) {
			wp_send_json_success($result['data']);
		}
		wp_send_json_error($result['data']);
	}

	/**
	 * Check a DataForSEO task once and save its reviews when it is done.
	 *
	 * Shared by the Get Reviews page (ajax), the setup wizard and the background
	 * check (WP-Cron), so a task finishes the same way wherever it is noticed.
	 *
	 * @since 18.13
	 * @param string $task_id DataForSEO task id.
	 * @return array{success:bool,data:array} What the ajax handler sends: success with
	 *               completed true/false, or an error with 'message' or 'error'.
	 */
	public function wpfbr_dfs_poll_task( $task_id ) {
		$task_id = (string) $task_id;

		if (empty($task_id)) {
			return array('success' => false, 'data' => array('message' => 'Task ID is required'));
		}

		// Prepare request to external crawler server
		$ip_server = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : urlencode(get_site_url());
		$siteurl = urlencode(get_site_url());
		$user_id = get_current_user_id();
		
		$crawler_url = 'https://crawl.ljapps.com/crawlrevs?' . http_build_query(array(
			'rip' => $ip_server,
			'surl' => $siteurl,
			'user_id' => $user_id,
			'stype' => 'dataforseo_poll',
			'task_id' => $task_id,
			'nobot' => 1
		));
		
		$response = wp_remote_get($crawler_url, array(
			'timeout' => 30,
			'sslverify' => false,
			'headers' => array(
				'Content-Type' => 'application/json',
				'Accept' => 'application/json'
			)
		));

		//check for block
		$serverresponse    = wp_remote_retrieve_body( $response ); // use the content ('' when the request failed)
		//$serverresponse = "Please wait while your request is being verified"; //testing
		if (strpos($serverresponse, "Please wait while your request is being verified") !== false || !isset($serverresponse) || $serverresponse=='' || strpos($serverresponse, "Access denied by Imunify360 bot-protection.") !== false || strpos($serverresponse, "415 Unsupported Media Type") !== false || strpos($serverresponse, "503 Service Unavailable") !== false || strpos($serverresponse, "502 Bad Gateway") !== false || strpos($serverresponse, "504 Gateway Timeout") !== false || strpos($serverresponse, "500 Internal Server Error") !== false || strpos($serverresponse, "404 Not Found") !== false || strpos($serverresponse,"stream_socket_client") !== false || strpos($serverresponse,"Failed to connect to") !== false) {
			//this site is greylisted by imunify360 on cloudways, call backup digital ocean server
			$tempurlvalue =	 'https://ocean.ljapps.com/crawlrevs.php?' . http_build_query(array(
				'rip' => $ip_server,
				'surl' => $siteurl,
				'user_id' => $user_id,
				'stype' => 'dataforseo_poll',
				'task_id' => $task_id,
				'nobot' => 1
			));
			$response = wp_remote_get( $tempurlvalue, array( 'sslverify' => false, 'timeout' => 60 ) );
				if ( is_array( $response ) && ! is_wp_error( $response ) ) {
					$headers = $response['headers']; // array of http header lines
					$serverresponse    = $response['body']; // use the content
				}
		}

		if (is_wp_error($response)) {
			return array('success' => false, 'data' => array('message' => 'Failed to contact crawler server: ' . $response->get_error_message()));
		}

		$body = wp_remote_retrieve_body($response);

		// Handle malformed JSON (multiple JSON objects concatenated)
		$results = null;
		if (strpos($body, '}{') !== false) {
			// Split on }{ and take the first valid JSON object
			$json_parts = explode('}{', $body);
			$first_json = $json_parts[0];
			if (count($json_parts) > 1) {
				$first_json .= '}';
			}
			$results = json_decode($first_json, true);
		} else {
			$results = json_decode($body, true);
		}
		
		if ($results && $results['ack'] === 'crawling') {
			// Check if completed is in the main results or nested in result
			$completed = false;
			$business_info = array();
			$daily_remaining = 100;
			$total_reviews = 0;
			
			if (isset($results['completed']) && $results['completed']) {
				// Completed at top level
				$completed = true;
				$business_info = isset($results['business_info']) ? $results['business_info'] : array();
				$daily_remaining = isset($results['daily_remaining']) ? $results['daily_remaining'] : 100;
				$total_reviews = isset($results['total_reviews']) ? $results['total_reviews'] : 0;
			} elseif (isset($results['result']['completed']) && $results['result']['completed']) {
				// Completed nested in result
				$completed = true;
				$business_info = isset($results['result']['business_info']) ? $results['result']['business_info'] : array();
				$daily_remaining = isset($results['result']['daily_remaining']) ? $results['result']['daily_remaining'] : 100;
				$total_reviews = isset($results['result']['total_reviews']) ? $results['result']['total_reviews'] : 0;
			}
			
			if ($completed) {
				// Task completed successfully - save reviews to database
				$reviews = array();
				if (isset($results['reviews']) && is_array($results['reviews'])) {
					$reviews = $results['reviews'];
				} elseif (isset($results['result']['reviews']) && is_array($results['result']['reviews'])) {
					$reviews = $results['result']['reviews'];
				}
				
				// Save reviews to database if we have them
				$saved_count = 0;
				$first_download_upsell = false;
				$count_before = $this->wprev_get_google_review_count();
				if (!empty($reviews)) {
					// Extract place_id and business name from business_info
					$place_id = isset($business_info['foundplaceid']) ? $business_info['foundplaceid'] : '';
					$business_name = isset($business_info['businessname']) ? $business_info['businessname'] : '';
					$business_rating = isset($business_info['rating']) ? $business_info['rating'] : '';
					$business_totalreviews = isset($business_info['totalreviews']) ? $business_info['totalreviews'] : '';
					
					
					$saved_count = $this->save_dataforseo_reviews($reviews, $place_id, $business_name);

					if ( $saved_count > 0 && $this->wprev_should_show_first_download_upsell( $count_before ) ) {
						$first_download_upsell = true;
					}

				}
				
				// Save business info to wprev_google_crawls option
				if (!empty($business_info) && !empty($business_name)) {
					$this->save_dataforseo_business_info($task_id, $business_info);
				}

				// Update totals/averages table for badge usage (always, even if no reviews saved this run)
				if (!empty($business_info)) {
					$place_id = isset($business_info['foundplaceid']) ? $business_info['foundplaceid'] : '';
					$business_name = isset($business_info['businessname']) ? $business_info['businessname'] : '';
					$business_rating = isset($business_info['rating']) ? $business_info['rating'] : '';
					$business_totalreviews = isset($business_info['totalreviews']) ? $business_info['totalreviews'] : '';
					if (!empty($place_id) && !empty($business_name)) {
						$valuearray = array();
						$valuearray['btp_id'] = $place_id;
						$valuearray['btp_name'] = $business_name;
						$valuearray['pagetype'] = 'Google';
						$valuearray['total'] = is_numeric($business_totalreviews) ? (string)$business_totalreviews : '';
						$valuearray['total_indb'] = '';
						$valuearray['avg'] = is_numeric($business_rating) ? (string)$business_rating : '';
						$valuearray['avg_indb'] = '';
						$valuearray['numr1'] = 0;
						$valuearray['numr2'] = 0;
						$valuearray['numr3'] = 0;
						$valuearray['numr4'] = 0;
						$valuearray['numr5'] = 0;
						$this->updatetotalavgreviewstableinsert('page', $valuearray);
					}
				}
				
				/**
				 * Fires when a DataForSEO task has finished and its reviews are saved.
				 *
				 * @since 18.13
				 * @param string $task_id       DataForSEO task id.
				 * @param array  $business_info Business found: businessname, foundplaceid, rating, totalreviews, address, ...
				 * @param int    $saved_count   New reviews saved by this check.
				 */
				do_action( 'wpgoogle_dfs_task_completed', $task_id, is_array( $business_info ) ? $business_info : array(), $saved_count );

				return array('success' => true, 'data' => array(
					'completed' => true,
					'business_info' => $business_info,
					'daily_remaining' => $daily_remaining,
					'total_reviews' => $total_reviews,
					'saved_reviews' => $saved_count,
					'first_download_upsell' => $first_download_upsell,
					'first_download_upsell_html' => $first_download_upsell ? $this->wprev_first_download_upsell_html() : '',
				));
			} else {
				// Task still processing
				return array('success' => true, 'data' => array(
					'completed' => false,
					'status' => isset($results['status']) ? $results['status'] : 'Processing...'
				));
			}
		} else {
			// Handle JSON parsing failure or other errors
			if ($results === null) {
				$error_msg = 'Invalid response format from server. Please try again.';
			} else {
				$error_msg = isset($results['ackmsg']) ? $results['ackmsg'] : 'Unknown error occurred';
			}
			return array('success' => false, 'data' => array('error' => $error_msg));
		}
	}

	/**
	 * WP-Cron hook that finishes DataForSEO tasks in the background.
	 */
	const DFS_TASK_CRON = 'wpgoogle_check_dfs_tasks';

	/**
	 * Seconds to keep checking a DataForSEO task before giving up (one day).
	 */
	const DFS_TASK_MAX_AGE = 86400;

	/**
	 * Saved Google sources (the wprev_google_crawls option), keyed by the search terms or place ID entered.
	 *
	 * @since 18.13
	 * @return array
	 */
	public function wpfbr_dfs_get_crawls() {
		$crawls = json_decode( (string) get_option( 'wprev_google_crawls' ), true );
		return is_array( $crawls ) ? $crawls : array();
	}

	/**
	 * Save a source's task status, and the reason when it failed.
	 *
	 * @since 18.13
	 * @param string $key    Source key in wprev_google_crawls.
	 * @param string $status processing, completed or error.
	 * @param string $error  Error message ('' to clear).
	 */
	public function wpfbr_dfs_set_task_status( $key, $status, $error = '' ) {
		// Read again: the check that just ran may have saved business info for this source.
		$crawls = $this->wpfbr_dfs_get_crawls();
		if ( ! isset( $crawls[ $key ] ) || ! is_array( $crawls[ $key ] ) ) {
			return;
		}
		$crawls[ $key ]['task_status'] = $status;
		if ( '' === (string) $error ) {
			unset( $crawls[ $key ]['task_error'] );
		} else {
			$crawls[ $key ]['task_error'] = sanitize_text_field( (string) $error );
		}
		update_option( 'wprev_google_crawls', json_encode( $crawls ) );
	}

	/**
	 * Whether a poll error only means "not ready yet" (or one missed check), so checking again later is right.
	 *
	 * @param string $message Error from wpfbr_dfs_poll_task().
	 * @return bool
	 */
	private function wpfbr_dfs_is_waiting_error( $message ) {
		$message = strtolower( (string) $message );
		foreach ( array( 'task in queue', 'task handed', 'failed to contact crawler server', 'invalid response format' ) as $waiting ) {
			if ( false !== strpos( $message, $waiting ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Check once on the task of one saved source.
	 *
	 * DataForSEO can take from seconds to many minutes. The Get Reviews page and
	 * the setup wizard check while they are open; WP-Cron checks every five
	 * minutes until the task is done, so closing the page doesn't lose it.
	 *
	 * @since 18.13
	 * @param string $key Source key in wprev_google_crawls.
	 * @return array ack ('success', 'pending' or 'error'), ackmsg, status, started, saved, business_info
	 */
	public function wpfbr_dfs_check_task( $key ) {
		$crawls  = $this->wpfbr_dfs_get_crawls();
		$entry   = ( isset( $crawls[ $key ] ) && is_array( $crawls[ $key ] ) ) ? $crawls[ $key ] : array();
		$task_id = ! empty( $entry['task_id'] ) ? (string) $entry['task_id'] : '';
		$status  = isset( $entry['task_status'] ) ? (string) $entry['task_status'] : '';
		$started = ! empty( $entry['task_started'] ) ? (int) $entry['task_started'] : 0;

		if ( '' === $task_id || 'processing' !== $status ) {
			// Nothing waiting: finished earlier (here, in another tab, or in the background), or never started.
			if ( '' !== $task_id && 'completed' === $status ) {
				return array( 'ack' => 'success', 'ackmsg' => '', 'saved' => 0 );
			}
			if ( ! empty( $entry['task_error'] ) ) {
				return array( 'ack' => 'error', 'ackmsg' => (string) $entry['task_error'] );
			}
			return array( 'ack' => 'error', 'ackmsg' => __( 'This download is no longer running. Start it again.', 'wp-google-reviews' ) );
		}

		$pending = array(
			'ack'     => 'pending',
			'ackmsg'  => '',
			'status'  => '',
			'started' => $started ? $started : time(),
		);

		if ( $started && ( time() - $started ) > self::DFS_TASK_MAX_AGE ) {
			$message = __( 'Google didn\'t send the reviews within a day. Start the download again.', 'wp-google-reviews' );
			$this->wpfbr_dfs_set_task_status( $key, 'error', $message );
			return array( 'ack' => 'error', 'ackmsg' => $message );
		}

		$poll = $this->wpfbr_dfs_poll_task( $task_id );
		$data = ( isset( $poll['data'] ) && is_array( $poll['data'] ) ) ? $poll['data'] : array();

		if ( ! empty( $poll['success'] ) ) {
			if ( empty( $data['completed'] ) ) {
				$pending['status'] = isset( $data['status'] ) ? sanitize_text_field( (string) $data['status'] ) : '';
				return $pending;
			}
			$this->wpfbr_dfs_set_task_status( $key, 'completed' );
			return array(
				'ack'           => 'success',
				'ackmsg'        => '',
				'saved'         => isset( $data['saved_reviews'] ) ? (int) $data['saved_reviews'] : 0,
				'business_info' => isset( $data['business_info'] ) && is_array( $data['business_info'] ) ? $data['business_info'] : array(),
			);
		}

		$message = isset( $data['error'] ) ? (string) $data['error'] : ( isset( $data['message'] ) ? (string) $data['message'] : '' );
		if ( $this->wpfbr_dfs_is_waiting_error( $message ) ) {
			return $pending;
		}
		$this->wpfbr_dfs_set_task_status( $key, 'error', $message );
		return array( 'ack' => 'error', 'ackmsg' => $message );
	}

	/**
	 * Keys of sources whose task the background check follows.
	 *
	 * Only tasks started by this version (they have task_started), so older
	 * abandoned tasks are not imported by surprise.
	 *
	 * @since 18.13
	 * @return string[]
	 */
	public function wpfbr_dfs_waiting_tasks() {
		$keys = array();
		foreach ( $this->wpfbr_dfs_get_crawls() as $key => $entry ) {
			if ( is_array( $entry ) && ! empty( $entry['task_id'] ) && ! empty( $entry['task_started'] ) && isset( $entry['task_status'] ) && 'processing' === $entry['task_status'] ) {
				$keys[] = (string) $key;
			}
		}
		return $keys;
	}

	/**
	 * Make sure the background check runs while any task is waiting.
	 *
	 * @since 18.13
	 */
	public function wpfbr_dfs_schedule_check() {
		if ( ! wp_next_scheduled( self::DFS_TASK_CRON ) ) {
			wp_schedule_single_event( time() + 5 * MINUTE_IN_SECONDS, self::DFS_TASK_CRON );
		}
	}

	/**
	 * WP-Cron: check every waiting DataForSEO task, save the ones that finished,
	 * and check again in five minutes while any are still waiting.
	 *
	 * @since 18.13
	 */
	public function wpfbr_check_dfs_tasks() {
		foreach ( $this->wpfbr_dfs_waiting_tasks() as $key ) {
			$this->wpfbr_dfs_check_task( $key );
		}
		if ( $this->wpfbr_dfs_waiting_tasks() ) {
			$this->wpfbr_dfs_schedule_check();
		}
	}
	
	/**
	 * Save DataForSEO reviews to database
	 */
	private function save_dataforseo_reviews($reviews, $place_id = '', $business_name = '') {
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpfb_reviews';
		$saved_count = 0;
		
		// Use provided place_id and business name, or fallback to defaults
		$pageid = !empty($place_id) ? $place_id : 'dataforseo_' . time();
		$pagename = !empty($business_name) ? $business_name : 'DataForSEO Import';
		
		foreach ($reviews as $review) {
			// Check if review already exists
			$existing = $wpdb->get_var($wpdb->prepare(
				"SELECT id FROM $table_name WHERE unique_id = %s",
				$review['unique_id']
			));
			
			if (!$existing) {
				// Sanitize and truncate long fields to prevent database errors
				$meta_data = isset($review['meta_data']) ? $review['meta_data'] : '';
				if (strlen($meta_data) > 10000) { // Truncate if too long
					$meta_data = substr($meta_data, 0, 20000);
				}
				
				$mediaurls = isset($review['mediaurlsarrayjson']) ? $review['mediaurlsarrayjson'] : '';
				if (strlen($mediaurls) > 5000) { // Truncate if too long
					$mediaurls = substr($mediaurls, 0, 10000);
				}
				
				$mediathumburls = isset($review['mediathumburlsarrayjson']) ? $review['mediathumburlsarrayjson'] : '';
				if (strlen($mediathumburls) > 5000) { // Truncate if too long
					$mediathumburls = substr($mediathumburls, 0, 10000);
				}
				$data = array(
					'pageid' => sanitize_text_field($pageid),
					'pagename' => sanitize_text_field($pagename),
					'created_time' => sanitize_text_field($review['created_time']),
					'created_time_stamp' => intval(strtotime($review['created_time'])),
					'reviewer_name' => sanitize_text_field($review['reviewer_name']),
					'reviewer_email' => '',
					'company_name' => '',
					'company_title' => '',
					'company_url' => '',
					'reviewer_id' => sanitize_text_field($review['reviewer_id']),
					'rating' => intval($review['rating']),
					'recommendation_type' => '',
					'review_text' => sanitize_textarea_field($review['review_text']),
					'hide' => 'no',
					'review_length' => intval($review['review_length']),
					'review_length_char' => intval($review['review_length_char']),
					'type' => sanitize_text_field($review['type']),
					'userpic' => esc_url_raw($review['userpic']),
					'userpic_small' => esc_url_raw($review['userpic']),
					'from_name' => sanitize_text_field($review['from_name']),
					'from_url' => esc_url_raw($review['from_url']),
					'from_logo' => '',
					'from_url_review' => esc_url_raw($review['from_url']),
					'review_title' => sanitize_text_field($review['review_title']),
					'categories' => '',
					'posts' => '',
					'consent' => sanitize_text_field($review['consent']),
					'userpiclocal' => '',
					'hidestars' => sanitize_text_field($review['hidestars']),
					'miscpic' => '',
					'location' => '',
					'verified_order' => '',
					'language_code' => sanitize_text_field($review['language_code']),
					'unique_id' => sanitize_text_field($review['unique_id']),
					'meta_data' => sanitize_textarea_field($meta_data),
					'custom_data' => sanitize_textarea_field($review['custom_data']),
					'custom_stars' => sanitize_text_field($review['custom_stars']),
					'owner_response' => sanitize_textarea_field($review['owner_response']),
					'sort_weight' => intval($review['sort_weight']),
					'tags' => sanitize_text_field($review['tags']),
					'mediaurlsarrayjson' => sanitize_textarea_field($mediaurls),
					'mediathumburlsarrayjson' => sanitize_textarea_field($mediathumburls),
					'reviewfunnel' => sanitize_text_field($review['reviewfunnel'])
				);
				
				$format = array(
					'%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'
				);
				
				$result = $wpdb->insert($table_name, $data, $format);
				
				if ($result) {
					$saved_count++;
					$inserted_id = $wpdb->insert_id;
					
					// Download images from mediaurlsarrayjson and mediathumburlsarrayjson
					$updated_mediaurls = $mediaurls;
					$updated_mediathumburls = $mediathumburls;
					
					// Process mediaurlsarrayjson
					if (!empty($mediaurls)) {
						$decoded_mediaurls = json_decode($mediaurls, true);
						if (is_array($decoded_mediaurls) && !empty($decoded_mediaurls)) {
							$downloaded_mediaurls = $this->download_review_images($decoded_mediaurls);
							if (!empty($downloaded_mediaurls)) {
								$updated_mediaurls = json_encode($downloaded_mediaurls);
							}
						}
					}
					
					// Process mediathumburlsarrayjson
					if (!empty($mediathumburls)) {
						$decoded_mediathumburls = json_decode($mediathumburls, true);
						if (is_array($decoded_mediathumburls) && !empty($decoded_mediathumburls)) {
							$downloaded_mediathumburls = $this->download_review_images($decoded_mediathumburls);
							if (!empty($downloaded_mediathumburls)) {
								$updated_mediathumburls = json_encode($downloaded_mediathumburls);
							}
						}
					}
					
					// Update the database record with local URLs if they changed
					if ($updated_mediaurls !== $mediaurls || $updated_mediathumburls !== $mediathumburls) {
						$update_data = array(
							'mediaurlsarrayjson' => sanitize_textarea_field($updated_mediaurls),
							'mediathumburlsarrayjson' => sanitize_textarea_field($updated_mediathumburls)
						);
						$update_format = array('%s', '%s');
						$wpdb->update(
							$table_name,
							$update_data,
							array('id' => $inserted_id),
							$update_format,
							array('%d')
						);
					}
				} else {
					error_log('DataForSEO Save Reviews: Failed to save review ID ' . $review['unique_id'] . ' - ' . $wpdb->last_error);
				}
			}
		}
		
		return $saved_count;
	}
	
	/**
	 * Save DataForSEO business info to wprev_google_crawls option
	 * 
	 * @param string $task_id - Task ID
	 * @param array $business_info - Business information from DataForSEO
	 */
	private function save_dataforseo_business_info($task_id, $business_info) {
		// Get current crawls array
		$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'), true);
		if (!is_array($googlecrawlsarray)) {
			$googlecrawlsarray = array();
		}
		
		// Find the entry with this task_id
		$found_key = null;
		foreach ($googlecrawlsarray as $key => $savedplace) {
			if (isset($savedplace['task_id']) && $savedplace['task_id'] === $task_id) {
				$found_key = $key;
				break;
			}
		}
		
		if ($found_key !== null) {
			// Update the existing entry with business info
			$googlecrawlsarray[$found_key]['crawl_check'] = array(
				'businessname' => isset($business_info['businessname']) ? $business_info['businessname'] : '',
				'foundplaceid' => isset($business_info['foundplaceid']) ? $business_info['foundplaceid'] : '',
				'rating' => isset($business_info['rating']) ? $business_info['rating'] : '',
				'totalreviews' => isset($business_info['totalreviews']) ? $business_info['totalreviews'] : '',
				'website' => isset($business_info['website']) ? $business_info['website'] : '',
				'img' => isset($business_info['img']) ? $business_info['img'] : '',
				'googleurl' => isset($business_info['googleurl']) ? $business_info['googleurl'] : '',
				'phone' => isset($business_info['phone']) ? $business_info['phone'] : '',
				'address' => isset($business_info['address']) ? $business_info['address'] : ''
			);
			
			// Update task status to completed
			$googlecrawlsarray[$found_key]['task_status'] = 'completed';
			
			// Save the updated array
			update_option('wprev_google_crawls', json_encode($googlecrawlsarray));
		}
	}
	
	/**
	 * Save DataForSEO business info to wprev_google_crawls option by place_id
	 * 
	 * @param string $place_id - Place ID
	 * @param array $business_info - Business information from DataForSEO
	 */
	private function save_dataforseo_business_info_by_place_id($place_id, $business_info) {
		// Get current crawls array
		$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'), true);
		if (!is_array($googlecrawlsarray)) {
			$googlecrawlsarray = array();
		}
		
		// Find the entry with this place_id
		$found_key = null;
		foreach ($googlecrawlsarray as $key => $savedplace) {
			if (isset($savedplace['enteredidorterms']) && $savedplace['enteredidorterms'] === $place_id) {
				$found_key = $key;
				break;
			}
		}
		
		if ($found_key !== null) {
			// Update the existing entry with business info
			$googlecrawlsarray[$found_key]['crawl_check'] = array(
				'businessname' => isset($business_info['businessname']) ? $business_info['businessname'] : '',
				'foundplaceid' => isset($business_info['foundplaceid']) ? $business_info['foundplaceid'] : '',
				'rating' => isset($business_info['rating']) ? $business_info['rating'] : '',
				'totalreviews' => isset($business_info['totalreviews']) ? $business_info['totalreviews'] : '',
				'website' => isset($business_info['website']) ? $business_info['website'] : '',
				'img' => isset($business_info['img']) ? $business_info['img'] : '',
				'googleurl' => isset($business_info['googleurl']) ? $business_info['googleurl'] : '',
				'phone' => isset($business_info['phone']) ? $business_info['phone'] : '',
				'address' => isset($business_info['address']) ? $business_info['address'] : ''
			);
			
			// Update task status to completed
			$googlecrawlsarray[$found_key]['task_status'] = 'completed';
			
			// Save the updated array
			update_option('wprev_google_crawls', json_encode($googlecrawlsarray));
		}
	}
	
	/**
	 * Clean up old daily usage data (called by cron)
	 */
	public function cleanup_daily_usage() {
		global $wpdb;
		
		// Get all users with daily usage data older than 7 days
		$seven_days_ago = date('Y-m-d', strtotime('-7 days'));
		
		$users = $wpdb->get_results($wpdb->prepare(
			"SELECT user_id, meta_key FROM {$wpdb->usermeta} 
			 WHERE meta_key LIKE 'dfs_daily_reviews_%' 
			 AND meta_key < %s",
			'dfs_daily_reviews_' . $seven_days_ago
		));
		
		foreach ($users as $user) {
			delete_user_meta($user->user_id, $user->meta_key);
		}
	}

	/**
	 * Save DataForSEO place ID setting
	 */
	public function wpfbr_ajax_dfs_save_place_id() {
		// Verify nonce
		check_ajax_referer('randomnoncestring', 'nonce');
		
		// Check user capabilities
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
		}
		
		$place_id = sanitize_text_field($_POST['place_id']);
		$sort_option = sanitize_text_field($_POST['sort_option']);
		
		// Get current crawls array
		$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'), true);
		if (!is_array($googlecrawlsarray)) {
			$googlecrawlsarray = array();
		}
		
		// Remove empty arrays at numeric indices (like [0] => Array())
		foreach ($googlecrawlsarray as $key => $value) {
			if (is_numeric($key) && is_array($value) && empty($value)) {
				unset($googlecrawlsarray[$key]);
			}
		}
		
		// Update the place ID for the current place
		if (!isset($googlecrawlsarray[$place_id])) {
			$googlecrawlsarray[$place_id] = array();
		}
		$googlecrawlsarray[$place_id]['enteredidorterms'] = $place_id;
		$googlecrawlsarray[$place_id]['nhful'] = $sort_option; // Use selected sort option
		
		// Save the updated array
		update_option('wprev_google_crawls', json_encode($googlecrawlsarray));
		
		wp_send_json_success(array('message' => 'Place ID saved successfully'));
	}

	/**
	 * AJAX handler to save DataForSEO task ID
	 */
	public function wpfbr_ajax_dfs_save_task_id() {
		check_ajax_referer('randomnoncestring', 'nonce');
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
		}
		
		$place_id = sanitize_text_field($_POST['place_id']);
		$task_id = sanitize_text_field($_POST['task_id']);
		
		// Get current crawls array
		$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'), true);
		if (!is_array($googlecrawlsarray)) {
			$googlecrawlsarray = array();
		}
		
		// Update the task ID for the place
		if (!isset($googlecrawlsarray[$place_id])) {
			$googlecrawlsarray[$place_id] = array();
		}
		$googlecrawlsarray[$place_id]['task_id'] = $task_id;
		$googlecrawlsarray[$place_id]['task_status'] = 'processing';
		// When it started, so the background check knows to follow it and when to give up.
		$googlecrawlsarray[$place_id]['task_started'] = time();
		unset($googlecrawlsarray[$place_id]['task_error']);

		// Save the updated array
		update_option('wprev_google_crawls', json_encode($googlecrawlsarray));

		// Finish the task in the background too, in case this page is closed before it's done.
		$this->wpfbr_dfs_schedule_check();

		wp_send_json_success(array('message' => 'Task ID saved successfully'));
	}

	/**
	 * AJAX handler to update DataForSEO task status
	 */
	public function wpfbr_ajax_dfs_update_task_status() {
		check_ajax_referer('randomnoncestring', 'nonce');
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
		}
		
		$place_id = sanitize_text_field($_POST['place_id']);
		$task_status = sanitize_text_field($_POST['task_status']);
		
		// Get current crawls array
		$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'), true);
		if (!is_array($googlecrawlsarray)) {
			$googlecrawlsarray = array();
		}
		
		// Update the task status for the place
		if (isset($googlecrawlsarray[$place_id])) {
			$googlecrawlsarray[$place_id]['task_status'] = $task_status;
			
			// Save the updated array
			update_option('wprev_google_crawls', json_encode($googlecrawlsarray));
			
			wp_send_json_success(array('message' => 'Task status updated successfully'));
		} else {
			wp_send_json_error(array('message' => 'Place ID not found'));
		}
	}

	/**
	 * AJAX handler to check for existing DataForSEO task
	 */
	public function wpfbr_ajax_dfs_check_existing_task() {
		check_ajax_referer('randomnoncestring', 'nonce');
		if (!current_user_can('manage_options')) {
			wp_send_json_error(array('message' => 'Insufficient permissions'));
		}
		
		$place_id = sanitize_text_field($_POST['place_id']);
		
		// Get current crawls array
		$googlecrawlsarray = json_decode(get_option('wprev_google_crawls'), true);
		if (!is_array($googlecrawlsarray)) {
			$googlecrawlsarray = array();
		}
		
		// Check if we have a task for this place ID
		if (isset($googlecrawlsarray[$place_id])) {
			$task_data = $googlecrawlsarray[$place_id];
			$task_id = isset($task_data['task_id']) ? $task_data['task_id'] : '';
			$task_status = isset($task_data['task_status']) ? $task_data['task_status'] : '';
			
			wp_send_json_success(array(
				'task_id' => $task_id,
				'task_status' => $task_status
			));
		} else {
			wp_send_json_success(array(
				'task_id' => '',
				'task_status' => ''
			));
		}
	}

	/**
	 * Download review images from URLs and save locally
	 * 
	 * @param array $image_urls Array of image URLs to download
	 * @return array Array of local URLs (or original URLs if download fails)
	 */
	private function download_review_images($image_urls) {
		if (empty($image_urls) || !is_array($image_urls)) {
			return array();
		}
		
		// Get upload directory info
		$upload = wp_upload_dir();
		$upload_dir = $upload['basedir'];
		$upload_url = $upload['baseurl'];
		
		// Create plugin subdirectory if it doesn't exist
		$plugin_upload_dir = $upload_dir . '/wp-google-reviews/images';
		if (!is_dir($plugin_upload_dir)) {
			wp_mkdir_p($plugin_upload_dir);
		}
		
		// Handle SSL URLs
		if (is_ssl()) {
			$upload_url = str_replace('http://', 'https://', $upload_url);
		}
		
		$downloaded_images = array();
		
		foreach ($image_urls as $image_url) {
			if (empty($image_url)) {
				continue;
			}
			
			// Generate unique filename
			$filename = $this->generate_unique_filename($image_url, $plugin_upload_dir);
			$local_path = $plugin_upload_dir . '/' . $filename;
			
			// Download the image
			$downloaded = $this->download_single_image($image_url, $local_path);
			
			if ($downloaded) {
				// Convert local path to URL
				$local_url = $upload_url . '/wp-google-reviews/images/' . $filename;
				$downloaded_images[] = $local_url;
			} else {
				// Keep original URL if download fails
				$downloaded_images[] = $image_url;
			}
		}
		
		return $downloaded_images;
	}

	/**
	 * Download a single image from remote URL to local path
	 * 
	 * @param string $remote_url Remote image URL
	 * @param string $local_path Local file path to save the image
	 * @return bool True if successful, false otherwise
	 */
	private function download_single_image($remote_url, $local_path) {
		// Use WordPress HTTP API
		$response = wp_remote_get($remote_url, array(
			'timeout' => 30,
			'sslverify' => false, // Some review sites may have SSL issues
			'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
		));
		
		if (is_wp_error($response)) {
			return false;
		}
		
		$response_code = wp_remote_retrieve_response_code($response);
		if ($response_code !== 200) {
			return false;
		}
		
		$image_data = wp_remote_retrieve_body($response);
		if (empty($image_data)) {
			return false;
		}
		
		// Save image to local file
		$result = file_put_contents($local_path, $image_data);
		if ($result === false) {
			return false;
		}
		
		return true;
	}

	/**
	 * Generate unique filename for downloaded image
	 * 
	 * @param string $image_url Original image URL
	 * @param string $upload_dir Upload directory path
	 * @return string Unique filename
	 */
	private function generate_unique_filename($image_url, $upload_dir) {
		// Get file extension from URL
		$path_info = pathinfo($image_url);
		$extension = isset($path_info['extension']) ? $path_info['extension'] : 'jpg';
		
		// Clean extension - remove query strings
		$extension = preg_replace('/\?.*$/', '', $extension);
		$extension = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $extension));
		if (!in_array($extension, array('jpg', 'jpeg', 'png', 'gif', 'webp'))) {
			$extension = 'jpg'; // Default fallback
		}
		
		// Generate unique filename
		$counter = 0;
		do {
			$filename = 'review-image-' . uniqid() . '-' . $counter . '.' . $extension;
			$full_path = $upload_dir . '/' . $filename;
			$counter++;
		} while (file_exists($full_path));
		
		return $filename;
	}

	/**
	 * Delete local image files referenced in review media JSON arrays
	 * 
	 * @param string $mediaurls_json JSON string of media URLs
	 * @param string $mediathumburls_json JSON string of thumbnail URLs
	 * @return void
	 */
	private function delete_review_images($mediaurls_json, $mediathumburls_json) {
		$upload_info = wp_upload_dir();
		if (!is_array($upload_info) || !isset($upload_info['basedir'], $upload_info['baseurl'])) {
			return;
		}
		
		$base_dir = trailingslashit($upload_info['basedir']);
		$base_url = trailingslashit($upload_info['baseurl']);
		
		// Handle SSL URLs
		if (is_ssl()) {
			$base_url = str_replace('http://', 'https://', $base_url);
		}
		
		$review_images_url_prefix = $base_url . 'wp-google-reviews/images/';
		$review_images_dir_prefix = $base_dir . 'wp-google-reviews/images/';
		
		// Process both JSON arrays
		$json_arrays = array($mediaurls_json, $mediathumburls_json);
		
		foreach ($json_arrays as $json_string) {
			if (empty($json_string)) {
				continue;
			}
			
			$urls = json_decode($json_string, true);
			if (!is_array($urls)) {
				continue;
			}
			
			foreach ($urls as $url) {
				if (!is_string($url) || $url === '') {
					continue;
				}
				
				// Only delete files that live under our plugin's images directory
				if (strpos($url, $review_images_url_prefix) === 0) {
					$relative = substr($url, strlen($review_images_url_prefix));
					$filepath = $review_images_dir_prefix . $relative;
					if (is_file($filepath)) {
						@unlink($filepath);
					}
				}
			}
		}
	}

	/**
	 * Ask for a WordPress.org review in the admin footer on this plugin's screens.
	 *
	 * @param string $footer_text Footer text to be rendered.
	 * @return string
	 */
	public function admin_footer_text( $footer_text ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return $footer_text;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only admin screen check.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( '' === $page || 0 !== strpos( $page, 'wp_google-' ) ) {
			return $footer_text;
		}

		if ( get_option( 'wpgoogle_admin_footer_text_rated' ) ) {
			return '<span id="footer-thankyou">' . esc_html__( 'Thank you for using WP Google Review Slider.', 'wp-google-reviews' ) . '</span>';
		}

		$footer_text = sprintf(
			/* translators: 1: plugin name, 2: five star rating link. */
			__( 'If you like %1$s please leave us a %2$s rating. A huge thanks in advance!', 'wp-google-reviews' ),
			'<strong>' . esc_html__( 'WP Google Review Slider', 'wp-google-reviews' ) . '</strong>',
			'<a href="' . esc_url( 'https://wordpress.org/support/plugin/wp-google-reviews/reviews?rate=5#new-post' ) . '" target="_blank" rel="noopener noreferrer" class="wprev-rating-link" style="color:#2271b1" aria-label="' . esc_attr__( 'five star', 'wp-google-reviews' ) . '" data-rated="' . esc_attr__( 'Thanks :)', 'wp-google-reviews' ) . '">&#9733;&#9733;&#9733;&#9733;&#9733;</a>'
		);

		wp_register_script( 'wpgoogle-admin-footer-rating', '', array(), $this->version, true );
		wp_enqueue_script( 'wpgoogle-admin-footer-rating' );
		wp_add_inline_script(
			'wpgoogle-admin-footer-rating',
			"(function(){'use strict';var ratingLink=document.querySelector('a.wprev-rating-link');if(!ratingLink){return;}ratingLink.addEventListener('click',function(){var formData=new FormData();formData.append('action','wpgoogle_footer_rated');formData.append('_ajax_nonce','" . esc_js( wp_create_nonce( 'wpgoogle_footer_rated' ) ) . "');fetch('" . esc_js( admin_url( 'admin-ajax.php' ) ) . "',{method:'POST',body:formData,credentials:'same-origin'});var parent=ratingLink.parentElement;if(parent){parent.textContent=ratingLink.getAttribute('data-rated');}});})();"
		);

		return '<span id="footer-thankyou">' . $footer_text . '</span>';
	}

	/**
	 * Remember that the footer review link was clicked.
	 */
	public function ajax_footer_rated() {
		check_ajax_referer( 'wpgoogle_footer_rated' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1 );
		}
		update_option( 'wpgoogle_admin_footer_text_rated', '1' );
		wp_die();
	}


}
