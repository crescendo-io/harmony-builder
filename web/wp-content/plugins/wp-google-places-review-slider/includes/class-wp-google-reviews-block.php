<?php
/**
 * Gutenberg block for inserting a saved Google review template.
 *
 * @package WP_Google_Reviews
 */

/**
 * Registers the Google Reviews block and renders the selected template.
 *
 * @since 18.12
 */
class WP_Google_Reviews_Block {

	/**
	 * Editor script handle generated from the block name.
	 *
	 * @var string
	 */
	const EDITOR_SCRIPT_HANDLE = 'wp-google-reviews-template-editor-script';

	/**
	 * Register the block from block.json.
	 *
	 * @since 18.12
	 */
	public function register_block() {
		if ( ! function_exists( 'register_block_type_from_metadata' ) ) {
			return;
		}

		register_block_type_from_metadata(
			WPREV_GOOGLE_PLUGIN_DIR . 'blocks/template',
			array(
				'render_callback' => array( $this, 'render_block' ),
			)
		);

		$style_handle = 'wp-google-reviews-template-editor-style';
		if ( wp_style_is( $style_handle, 'registered' ) ) {
			wp_styles()->registered[ $style_handle ]->ver = $this->asset_version( 'blocks/template/editor.css' );
		}
	}

	/**
	 * Pass the saved Google templates to the block editor.
	 *
	 * @since 18.12
	 */
	public function enqueue_editor_data() {
		static $added = false;

		if ( $added || ! wp_script_is( self::EDITOR_SCRIPT_HANDLE, 'registered' ) ) {
			return;
		}

		$added = true;

		wp_add_inline_script(
			self::EDITOR_SCRIPT_HANDLE,
			'window.wprevGoogleReviewsBlock = ' . wp_json_encode( $this->editor_config() ) . ';',
			'before'
		);
	}

	/**
	 * Load the front-end template assets in the editor canvas.
	 *
	 * The iframed editor only receives assets enqueued on enqueue_block_assets.
	 * The same handles are used on the front end, so a second enqueue does not
	 * print them twice.
	 *
	 * @since 18.12
	 */
	public function enqueue_preview_assets() {
		$style_handle  = 'wp-review-slider-pro-public_combine';
		$script_handle = 'wp-google-reviews_plublic_comb';

		if ( ! wp_style_is( $style_handle, 'registered' ) ) {
			wp_register_style(
				$style_handle,
				WPREV_GOOGLE_PLUGIN_URL . '/public/css/wprev-public_combine.css',
				array(),
				$this->asset_version( 'public/css/wprev-public_combine.css' )
			);
		}
		wp_enqueue_style( $style_handle );

		if ( ! wp_script_is( $script_handle, 'registered' ) ) {
			wp_register_script(
				$script_handle,
				WPREV_GOOGLE_PLUGIN_URL . '/public/js/wprev-public-com-min.js',
				array( 'jquery' ),
				$this->asset_version( 'public/js/wprev-public-com-min.js' ),
				true
			);
			wp_localize_script(
				$script_handle,
				'wprevpublicjs_script_vars',
				array(
					'wpfb_nonce'      => wp_create_nonce( 'randomnoncestring' ),
					'wpfb_ajaxurl'    => admin_url( 'admin-ajax.php' ),
					'wprevpluginsurl' => WPREV_GOOGLE_PLUGIN_URL,
				)
			);
		}
		wp_enqueue_script( $script_handle );

		// The editor page and its canvas iframe are both admin requests.
		// The front end already initializes sliders from the public script.
		if ( is_admin() ) {
			if ( ! wp_script_is( 'wp-google-reviews-fslightbox', 'registered' ) ) {
				wp_register_script(
					'wp-google-reviews-fslightbox',
					WPREV_GOOGLE_PLUGIN_URL . '/public/js/fslightbox.js',
					array(),
					$this->asset_version( 'public/js/fslightbox.js' ),
					true
				);
			}
			wp_enqueue_script( 'wp-google-reviews-fslightbox' );

			wp_enqueue_script(
				'wp-google-reviews-block-preview',
				WPREV_GOOGLE_PLUGIN_URL . '/public/js/wprev-block-preview.js',
				array( 'jquery', $script_handle, 'wp-google-reviews-fslightbox' ),
				$this->asset_version( 'public/js/wprev-block-preview.js' ),
				true
			);
		}
	}

	/**
	 * Cache-busting version for a plugin file.
	 *
	 * @since 18.12
	 *
	 * @param string $relative Path relative to the plugin root.
	 * @return string
	 */
	private function asset_version( $relative ) {
		$path = WPREV_GOOGLE_PLUGIN_DIR . ltrim( $relative, '/' );
		$time = file_exists( $path ) ? filemtime( $path ) : false;

		return $time ? (string) $time : '18.13';
	}

	/**
	 * Render the selected template on the front end.
	 *
	 * @since 18.12
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render_block( $attributes ) {
		$template_id = isset( $attributes['templateId'] ) ? absint( $attributes['templateId'] ) : 0;
		if ( $template_id < 1 ) {
			return '';
		}

		$html = $this->render_template( $template_id );
		if ( '' === trim( $html ) ) {
			return '';
		}

		$wrapper_attributes = function_exists( 'get_block_wrapper_attributes' )
			? get_block_wrapper_attributes()
			: 'class="wp-block-wp-google-reviews-template"';

		return '<div ' . $wrapper_attributes . '>' . $html . '</div>';
	}

	/**
	 * Build the template markup through the same display file as the shortcode.
	 *
	 * Google and Facebook share the template table. The resolver picks the
	 * display file from the template source.
	 *
	 * @since 18.12
	 *
	 * @param int $template_id Template ID.
	 * @return string
	 */
	private function render_template( $template_id ) {
		require_once WPREV_GOOGLE_PLUGIN_DIR . 'public/partials/wprev-badge-compat.php';

		$own_display = WPREV_GOOGLE_PLUGIN_DIR . 'public/partials/wp-google-reviews-public-display.php';
		if ( function_exists( 'wprev_free_resolve_template_display_file' ) ) {
			$display_file = wprev_free_resolve_template_display_file( $template_id, $own_display, 'google' );
		} else {
			$display_file = $own_display;
		}

		// The display partial reads $a['tid'], the same contract as the shortcode.
		$a = array(
			'tid' => (string) $template_id,
		);

		ob_start();
		include $display_file;
		return (string) ob_get_clean();
	}

	/**
	 * Data used by the editor template dropdown.
	 *
	 * @since 18.12
	 *
	 * @return array{templates:array<int,array{id:int,title:string}>,templatesUrl:string,editUrl:string}
	 */
	private function editor_config() {
		$edit_url = '';
		if ( current_user_can( 'manage_options' ) ) {
			// Keep raw ampersands. wp_nonce_url() HTML-escapes them, which turns taction into amp;taction.
			$edit_url = add_query_arg(
				array(
					'page'     => 'wp_google-templates_posts',
					'taction'  => 'edit',
					'_wpnonce' => wp_create_nonce( 'tedit_' ),
				),
				admin_url( 'admin.php' )
			);
		}

		return array(
			'templates'    => $this->get_templates(),
			'templatesUrl' => admin_url( 'admin.php?page=wp_google-templates_posts' ),
			'editUrl'      => $edit_url,
		);
	}

	/**
	 * Google post/page templates for the editor dropdown.
	 *
	 * Widget templates are omitted. That template type is being phased out.
	 *
	 * @since 18.12
	 *
	 * @return array<int,array{id:int,title:string}>
	 */
	private function get_templates() {
		global $wpdb;

		$table = $wpdb->prefix . 'wpfb_post_templates';
		$rows  = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, title FROM {$table} WHERE rtype LIKE %s AND template_type != %s AND title != %s ORDER BY title ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'%google%',
				'widget',
				''
			)
		);

		if ( ! is_array( $rows ) ) {
			return array();
		}

		$templates = array();
		foreach ( $rows as $row ) {
			$title = trim( wp_strip_all_tags( (string) $row->title ) );
			if ( '' === $title ) {
				continue;
			}
			$templates[] = array(
				'id'    => (int) $row->id,
				'title' => $title,
			);
		}

		return $templates;
	}
}
