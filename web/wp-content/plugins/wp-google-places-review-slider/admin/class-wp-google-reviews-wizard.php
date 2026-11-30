<?php
/**
 * Setup wizard: from a Google business to reviews on a page.
 *
 * Steps: get reviews, choose a look, add to the site, finish. Every step uses
 * the same code as the regular screens (the DataForSEO download of the Get
 * Google Reviews page, the template save, the block), so a wizard-made
 * template is an ordinary template.
 *
 * @package    WP_Google_Reviews
 * @subpackage WP_Google_Reviews/admin
 * @since      18.13
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Setup wizard screen and its ajax actions.
 */
class WP_Google_Reviews_Wizard {

	const PAGE         = 'wp_google-setup';
	const STATE_OPTION = 'wpgoogle_wizard_state';
	const DONE_OPTION  = 'wpgoogle_setup_done';
	const NONCE        = 'wpgoogle_wizard';
	const TEXT_DOMAIN  = 'wp-google-reviews';

	/**
	 * Templates the wizard saved before Google said which place a source is,
	 * keyed by source key: array( key => array( template id, ... ) ).
	 */
	const FIXUP_OPTION = 'wpgoogle_wizard_fixups';

	/**
	 * Google businesses the free version keeps (the Get Google Reviews page stops offering more at 15).
	 */
	const SOURCE_LIMIT = 15;

	/**
	 * Reviews one free download saves (the crawl server's limit for the free version).
	 */
	const FREE_DOWNLOAD = 40;

	/**
	 * Admin class, for its source and template helpers.
	 *
	 * @var WP_Google_Reviews_Admin
	 */
	private $admin;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * @param WP_Google_Reviews_Admin $admin   Admin class instance.
	 * @param string                  $version Plugin version.
	 */
	public function __construct( $admin, $version ) {
		$this->admin   = $admin;
		$this->version = $version;
	}

	/**
	 * Wizard URL.
	 *
	 * @return string
	 */
	public static function url() {
		return admin_url( 'admin.php?page=' . self::PAGE );
	}

	/**
	 * Whether the wizard has been finished at least once.
	 *
	 * @return bool
	 */
	public static function is_done() {
		return (bool) get_option( self::DONE_OPTION );
	}

	/**
	 * Hidden admin page (no menu item; opened from the Welcome screen).
	 */
	public function menu() {
		add_submenu_page( '', __( 'Set up WP Google Review Slider', self::TEXT_DOMAIN ), '', 'manage_options', self::PAGE, array( $this, 'render' ) );
	}

	/**
	 * Hidden pages have no menu title, so give the browser tab one.
	 *
	 * @param string $admin_title Full title.
	 * @param string $title       Page title.
	 * @return string
	 */
	public function admin_title( $admin_title, $title ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only screen check.
		if ( isset( $_GET['page'] ) && self::PAGE === $_GET['page'] && '' === (string) $title ) {
			return __( 'Set up WP Google Review Slider', self::TEXT_DOMAIN ) . $admin_title;
		}
		return $admin_title;
	}

	/**
	 * Keep the plugin's menu open, with Welcome highlighted, on the wizard screen.
	 *
	 * @param string $parent_file Parent menu slug.
	 * @return string
	 */
	public function parent_file( $parent_file ) {
		global $plugin_page, $submenu_file, $submenu;
		if ( self::PAGE === $plugin_page ) {
			// Core looks up the parent again right after this filter and finds this page under ''
			// (hidden pages live there), which would undo the highlight. Access is already checked.
			if ( isset( $submenu[''] ) ) {
				foreach ( $submenu[''] as $i => $item ) {
					if ( isset( $item[2] ) && self::PAGE === $item[2] ) {
						unset( $submenu[''][ $i ] ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					}
				}
			}
			$submenu_file = 'wp_google-welcome'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Core's way to pick the highlighted submenu item.
			return 'wp_google-welcome';
		}
		return $parent_file;
	}

	/**
	 * Assets on the wizard screen only.
	 *
	 * @param string $hook Hook suffix.
	 */
	public function assets( $hook ) {
		if ( 'admin_page_' . self::PAGE !== $hook ) {
			return;
		}

		// Front-end template CSS/JS, the lightbox, and window.wprevInitReviewSliders for the live preview.
		// The combined public stylesheet holds both free styles (1 and 6) and the badge, so the preview can show either.
		$block = new WP_Google_Reviews_Block();
		$block->enqueue_preview_assets();

		wp_enqueue_style( 'wpgoogle-setup-wizard', plugin_dir_url( __FILE__ ) . 'css/wpgoogle_setup_wizard.css', array(), $this->asset_version( 'css/wpgoogle_setup_wizard.css' ) );
		wp_enqueue_script( 'wpgoogle-setup-wizard', plugin_dir_url( __FILE__ ) . 'js/wpgoogle_setup_wizard.js', array( 'jquery', 'wp-google-reviews-block-preview' ), $this->asset_version( 'js/wpgoogle_setup_wizard.js' ), true );
		wp_localize_script(
			'wpgoogle-setup-wizard',
			'wpgoogleWizard',
			array(
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( self::NONCE ),
				// The Get Google Reviews page's download actions, which step 1 uses, check this one.
				'dfsNonce' => wp_create_nonce( 'randomnoncestring' ),
				'state'    => $this->js_state(),
				'i18n'     => array(
					'stepOf'          => __( 'Step %1$d of %2$d', self::TEXT_DOMAIN ),
					'continue'        => __( 'Continue', self::TEXT_DOMAIN ),
					'finish'          => __( 'Finish', self::TEXT_DOMAIN ),
					'needQuery'       => __( 'Type your business name and city, or paste its Place ID, first.', self::TEXT_DOMAIN ),
					'needCity'        => __( 'Add the city to the business name (for example: Joe\'s Pizza Austin TX), or paste the full Place ID.', self::TEXT_DOMAIN ),
					'notALink'        => __( 'Type the business name and city, or paste a Place ID, instead of a link.', self::TEXT_DOMAIN ),
					'atLimit'         => __( 'The free version keeps up to 15 Google businesses. Delete one on the Get Google Reviews page first, or pick one you already have.', self::TEXT_DOMAIN ),
					'needReviews'     => __( 'Get your reviews first, or pick a Google business that already has reviews.', self::TEXT_DOMAIN ),
					/* translators: %s: search terms. */
					'confirmSearch'   => __( 'The plugin searches Google for “%s” and downloads the reviews of the first business it finds.', self::TEXT_DOMAIN ),
					/* translators: %s: Google Place ID. */
					'confirmPlace'    => __( 'The plugin downloads the reviews of the Google place with the Place ID %s.', self::TEXT_DOMAIN ),
					'checkSearch'     => __( 'See what Google finds', self::TEXT_DOMAIN ),
					'checkPlace'      => __( 'Open the place on Google', self::TEXT_DOMAIN ),
					'starting'        => __( 'Asking Google for your reviews…', self::TEXT_DOMAIN ),
					'noTask'          => __( 'Google didn\'t start the download this time. Wait a few minutes, then try again.', self::TEXT_DOMAIN ),
					/* translators: %s: time since the download started. */
					'downloading'     => __( 'Downloading your reviews from Google (%s).', self::TEXT_DOMAIN ),
					'canContinue'     => __( 'Google can take from a few seconds to several minutes. You can keep going with setup now: your reviews show up on your site by themselves as soon as they arrive, even if you close this page.', self::TEXT_DOMAIN ),
					'previewWaiting'  => __( 'Your reviews are still downloading from Google. This preview fills in when they arrive, and you can keep going in the meantime.', self::TEXT_DOMAIN ),
					'sampleNote'      => __( 'Sample reviews. Your own Google reviews take their place as soon as they arrive.', self::TEXT_DOMAIN ),
					'downloadingNote' => __( 'Reviews are downloading', self::TEXT_DOMAIN ),
					/* translators: %s: number of reviews. */
					'savedNote'       => __( '%s reviews saved', self::TEXT_DOMAIN ),
					'requestFailed'   => __( 'The request failed. Check your connection and try again.', self::TEXT_DOMAIN ),
					'saving'          => __( 'Updating the preview…', self::TEXT_DOMAIN ),
					'noTemplate'      => __( 'The preview is still being made. Try again in a moment.', self::TEXT_DOMAIN ),
					'creatingPage'    => __( 'Creating the page…', self::TEXT_DOMAIN ),
					'copied'          => __( 'Copied', self::TEXT_DOMAIN ),
					'copy'            => __( 'Copy', self::TEXT_DOMAIN ),
				),
			)
		);
	}

	/**
	 * Cache-busting version for a file in admin/.
	 *
	 * @param string $relative Path relative to admin/.
	 * @return string
	 */
	private function asset_version( $relative ) {
		$path = plugin_dir_path( __FILE__ ) . $relative;
		return file_exists( $path ) ? (string) filemtime( $path ) : $this->version;
	}

	/* ---------- Facts the steps use ---------- */

	/**
	 * Saved wizard progress.
	 *
	 * @return array{source:string,tid:int,page_id:int}
	 */
	private function state() {
		$state = get_option( self::STATE_OPTION, array() );
		if ( ! is_array( $state ) ) {
			$state = array();
		}
		return array(
			'source'  => isset( $state['source'] ) ? (string) $state['source'] : '',
			'tid'     => isset( $state['tid'] ) ? absint( $state['tid'] ) : 0,
			'page_id' => isset( $state['page_id'] ) ? absint( $state['page_id'] ) : 0,
		);
	}

	/**
	 * Merge values into the saved wizard progress.
	 *
	 * @param array $values Keys of state().
	 */
	private function update_state( $values ) {
		update_option( self::STATE_OPTION, array_merge( $this->state(), $values ), false );
	}

	/**
	 * Whether a value is a Place ID rather than search terms.
	 *
	 * The crawl server sends text with a space to DataForSEO as search terms
	 * and text without one as a place ID.
	 *
	 * @param string $value Search terms or Place ID.
	 * @return bool
	 */
	private static function is_place_id( $value ) {
		$value = (string) $value;
		return '' !== $value && ! preg_match( '/\s/', $value ) && strlen( $value ) >= 20;
	}

	/**
	 * Saved Google reviews per place: page id => name and count.
	 *
	 * @return array<string,array{name:string,count:int}>
	 */
	private function review_counts() {
		global $wpdb;
		$table = $wpdb->prefix . 'wpfb_reviews';
		// The reviews table is shared with the Facebook plugin, so count Google rows only.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Small count for the setup screen.
		$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT pageid, MAX(pagename) AS pagename, COUNT(*) AS n FROM {$table} WHERE type = %s GROUP BY pageid", 'Google' ) );
		$counts = array();
		foreach ( (array) $rows as $row ) {
			$counts[ (string) $row->pageid ] = array(
				'name'  => (string) $row->pagename,
				'count' => (int) $row->n,
			);
		}
		return $counts;
	}

	/**
	 * When a source's download started, or 0 when none is waiting.
	 *
	 * Only downloads started by this version count (they have task_started);
	 * older ones are finished from the Get Google Reviews page as before.
	 *
	 * @param array $entry Entry of wprev_google_crawls.
	 * @return int
	 */
	private function pending_since( $entry ) {
		if ( empty( $entry['task_id'] ) || empty( $entry['task_started'] ) || ! isset( $entry['task_status'] ) || 'processing' !== $entry['task_status'] ) {
			return 0;
		}
		$started = (int) $entry['task_started'];
		return ( time() - $started ) > WP_Google_Reviews_Admin::DFS_TASK_MAX_AGE ? 0 : $started;
	}

	/**
	 * Saved Google sources with their review counts.
	 *
	 * A source added on the Get Google Reviews page (or here) has the id
	 * "c:<key>", where key is the search terms or Place ID it was saved under.
	 * Reviews from anywhere else (the Places API) are grouped by place as "p:<page id>".
	 * The page id (Google place) of a source added by search terms is known
	 * once its first download finishes.
	 *
	 * @return array<int,array{id:string,key:string,pageid:string,name:string,query:string,address:string,avg:string,total:string,count:int,pending:int}>
	 */
	private function sources() {
		$counts  = $this->review_counts();
		$sources = array();
		$used    = array();
		foreach ( $this->admin->wpfbr_dfs_get_crawls() as $key => $entry ) {
			$key = (string) $key;
			if ( ! is_array( $entry ) || ! $entry || '' === $key || '0' === $key ) {
				continue;
			}
			$check  = ( isset( $entry['crawl_check'] ) && is_array( $entry['crawl_check'] ) ) ? $entry['crawl_check'] : array();
			$pageid = ! empty( $check['foundplaceid'] ) ? (string) $check['foundplaceid'] : ( self::is_place_id( $key ) ? $key : '' );
			$count  = ( '' !== $pageid && isset( $counts[ $pageid ] ) ) ? $counts[ $pageid ]['count'] : 0;
			if ( ! empty( $check['businessname'] ) ) {
				$name = (string) $check['businessname'];
			} elseif ( $count && '' !== $counts[ $pageid ]['name'] ) {
				$name = $counts[ $pageid ]['name'];
			} else {
				$name = $key;
			}
			$sources[] = array(
				'id'      => 'c:' . $key,
				'key'     => $key,
				'pageid'  => $pageid,
				'name'    => wp_unslash( $name ),
				'query'   => wp_unslash( $key ),
				'address' => isset( $check['address'] ) ? wp_unslash( (string) $check['address'] ) : '',
				'avg'     => isset( $check['rating'] ) && is_numeric( $check['rating'] ) ? (string) round( (float) $check['rating'], 1 ) : '',
				'total'   => isset( $check['totalreviews'] ) && is_numeric( $check['totalreviews'] ) ? (string) (int) $check['totalreviews'] : '',
				'count'   => $count,
				'pending' => $this->pending_since( $entry ),
			);
			if ( '' !== $pageid ) {
				$used[ $pageid ] = true;
			}
		}
		foreach ( $counts as $pageid => $row ) {
			$pageid = (string) $pageid;
			if ( '' === $pageid || isset( $used[ $pageid ] ) ) {
				continue;
			}
			$sources[] = array(
				'id'      => 'p:' . $pageid,
				'key'     => '',
				'pageid'  => $pageid,
				'name'    => wp_unslash( '' !== $row['name'] ? $row['name'] : $pageid ),
				'query'   => '',
				'address' => '',
				'avg'     => '',
				'total'   => '',
				'count'   => $row['count'],
				'pending' => 0,
			);
		}
		return $sources;
	}

	/**
	 * One source by id.
	 *
	 * @param string     $id      Source id.
	 * @param array|null $sources Sources, when already loaded.
	 * @return array|null
	 */
	private function find_source( $id, $sources = null ) {
		foreach ( null === $sources ? $this->sources() : $sources as $source ) {
			if ( $source['id'] === $id ) {
				return $source;
			}
		}
		return null;
	}

	/**
	 * Whether the free version's number of Google businesses is used up.
	 *
	 * @return bool
	 */
	private function at_limit() {
		$count = 0;
		foreach ( $this->admin->wpfbr_dfs_get_crawls() as $key => $entry ) {
			if ( is_array( $entry ) && $entry && '' !== (string) $key && '0' !== (string) $key ) {
				++$count;
			}
		}
		return $count >= self::SOURCE_LIMIT;
	}

	/**
	 * A saved template's title, or '' when it no longer exists.
	 *
	 * @param int $tid Template id.
	 * @return string
	 */
	private function template_title( $tid ) {
		if ( $tid < 1 ) {
			return '';
		}
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$title = $wpdb->get_var( $wpdb->prepare( "SELECT title FROM {$wpdb->prefix}wpfb_post_templates WHERE id = %d", $tid ) );
		// The Templates page stores titles with HTML entities (Joe&#039;s).
		return null === $title ? '' : html_entity_decode( (string) $title, ENT_QUOTES, 'UTF-8' );
	}

	/**
	 * Links for a page the wizard created, if it still exists.
	 *
	 * @param int $page_id Page id.
	 * @return array{id:int,title:string,edit:string,view:string,status:string}|null
	 */
	private function page_info( $page_id ) {
		$post = $page_id ? get_post( $page_id ) : null;
		if ( ! $post || 'page' !== $post->post_type || 'trash' === $post->post_status ) {
			return null;
		}
		return array(
			'id'     => (int) $post->ID,
			'title'  => get_the_title( $post ),
			'edit'   => (string) get_edit_post_link( $post->ID, 'raw' ),
			'view'   => 'publish' === $post->post_status ? (string) get_permalink( $post ) : (string) get_preview_post_link( $post ),
			'status' => (string) $post->post_status,
		);
	}

	/**
	 * State handed to the wizard script.
	 *
	 * @return array
	 */
	private function js_state() {
		$state   = $this->state();
		$sources = $this->sources();
		$source  = $state['source'];
		$known   = wp_list_pluck( $sources, 'id' );
		if ( '' === $source || ! in_array( $source, $known, true ) ) {
			$source = '';
			foreach ( $sources as $item ) {
				if ( $item['count'] > 0 || $item['pending'] ) {
					$source = $item['id'];
					break;
				}
			}
		}
		$title = $this->template_title( $state['tid'] );
		return array(
			'sources' => $sources,
			'source'  => $source,
			'tid'     => '' === $title ? 0 : $state['tid'],
			'title'   => $title,
			'page'    => $this->page_info( $state['page_id'] ),
			'atLimit' => $this->at_limit(),
		);
	}

	/* ---------- Screen ---------- */

	/**
	 * Render the wizard.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$d        = self::TEXT_DOMAIN;
		$state    = $this->js_state();
		$sources  = $state['sources'];
		$with     = array_filter(
			$sources,
			static function ( $source ) {
				return $source['count'] > 0 || $source['pending'];
			}
		);
		// A business added before whose download didn't work: offer it again.
		$prefill  = '';
		foreach ( $sources as $source ) {
			if ( 0 === $source['count'] && ! $source['pending'] && '' !== $source['query'] ) {
				$prefill = $source['query'];
				break;
			}
		}
		$steps    = array(
			'source' => __( 'Get reviews', $d ),
			'look'   => __( 'Choose a look', $d ),
			'place'  => __( 'Add to your site', $d ),
			'finish' => __( 'Finish', $d ),
		);
		$welcome  = admin_url( 'admin.php?page=wp_google-welcome' );
		$get_page = admin_url( 'admin.php?page=wp_google-googlesettings' );
		$pro_url  = 'https://wpreviewslider.com/';
		?>
		<div class="wrap wpgoogle-wiz" data-wpgoogle-wizard>
			<hr class="wp-header-end">
			<div class="wpgoogle-wiz__header">
				<img class="wpgoogle-wiz__logo" src="<?php echo esc_url( plugin_dir_url( __FILE__ ) . 'partials/logo.png?v=' . $this->version ); ?>" alt="">
				<div class="wpgoogle-wiz__titles">
					<h1><?php esc_html_e( 'Set up WP Google Review Slider', $d ); ?></h1>
					<p><?php esc_html_e( 'About three minutes. You can change all of it later.', $d ); ?></p>
				</div>
				<a class="button wpgoogle-wiz__exit" href="<?php echo esc_url( $welcome ); ?>"><?php esc_html_e( 'Exit setup', $d ); ?></a>
			</div>

			<ol class="wpgoogle-wiz__steps" aria-label="<?php esc_attr_e( 'Setup steps', $d ); ?>">
				<?php
				$number = 0;
				foreach ( $steps as $key => $label ) :
					++$number;
					?>
					<li class="wpgoogle-wiz__stepitem" data-step-item="<?php echo esc_attr( $key ); ?>">
						<button type="button" class="wpgoogle-wiz__stepbtn" data-goto="<?php echo esc_attr( $key ); ?>" disabled>
							<span class="wpgoogle-wiz__stepnum" aria-hidden="true"><span class="wpgoogle-wiz__n"><?php echo esc_html( number_format_i18n( $number ) ); ?></span><span class="dashicons dashicons-yes"></span></span>
							<span class="wpgoogle-wiz__steplabel"><?php echo esc_html( $label ); ?></span>
						</button>
					</li>
				<?php endforeach; ?>
			</ol>

			<?php /* ---- Step 1: get reviews ---- */ ?>
			<section class="wpgoogle-wiz__card" data-step="source" aria-labelledby="wpgoogle-wiz-h-source">
				<h2 id="wpgoogle-wiz-h-source" tabindex="-1"><?php esc_html_e( 'Get your Google reviews', $d ); ?></h2>
				<p class="wpgoogle-wiz__lead"><?php esc_html_e( 'Find your business on Google. The plugin downloads your reviews and saves them on your site, so they load fast and keep showing even if Google is slow.', $d ); ?></p>

				<?php if ( $with ) : ?>
					<fieldset class="wpgoogle-wiz__sources">
						<legend><?php esc_html_e( 'Which reviews do you want to show?', $d ); ?></legend>
						<?php foreach ( $with as $source ) : ?>
							<label class="wpgoogle-wiz__source">
								<input type="radio" name="wpgoogle-wiz-source" value="<?php echo esc_attr( $source['id'] ); ?>" <?php checked( $state['source'], $source['id'] ); ?>>
								<span>
									<strong><?php echo esc_html( $source['name'] ); ?></strong>
									<span class="wpgoogle-wiz__muted" data-source-note="<?php echo esc_attr( $source['id'] ); ?>">
										<?php
										if ( $source['count'] > 0 ) {
											/* translators: %s: number of reviews. */
											echo esc_html( sprintf( _n( '%s review saved', '%s reviews saved', $source['count'], $d ), number_format_i18n( $source['count'] ) ) );
										} else {
											esc_html_e( 'Reviews are downloading', $d );
										}
										?>
									</span>
								</span>
							</label>
						<?php endforeach; ?>
						<label class="wpgoogle-wiz__source">
							<input type="radio" name="wpgoogle-wiz-source" value="new" <?php checked( '', $state['source'] ); ?>>
							<span><strong><?php esc_html_e( 'Add a different Google business', $d ); ?></strong></span>
						</label>
					</fieldset>
				<?php endif; ?>

				<div class="wpgoogle-wiz__newsource" data-new-source <?php echo $with && '' !== $state['source'] ? 'hidden' : ''; ?>>
					<div data-query-form>
						<p>
							<label for="wpgoogle-wiz-query"><strong><?php esc_html_e( 'Business name and city, or Place ID', $d ); ?></strong></label><br>
							<input type="text" id="wpgoogle-wiz-query" class="wpgoogle-wiz__input" placeholder="<?php esc_attr_e( 'Joe\'s Pizza Austin TX', $d ); ?>" value="<?php echo esc_attr( $prefill ); ?>" autocomplete="off" spellcheck="false">
							<span class="description">
								<?php esc_html_e( 'Type it the way you would search for your business on Google, or paste its Place ID (it usually starts with ChIJ).', $d ); ?>
								<a href="https://ljapps.com/two-methods-to-find-your-google-place-id/" target="_blank" rel="noopener"><?php esc_html_e( 'How to find your Place ID', $d ); ?></a>
							</span>
						</p>
						<fieldset class="wpgoogle-wiz__group wpgoogle-wiz__sort">
							<legend><?php esc_html_e( 'Which reviews?', $d ); ?></legend>
							<div class="wpgoogle-wiz__segmented">
								<label><input type="radio" name="wpgoogle-wiz-sort" value="newest" checked><span><?php esc_html_e( 'Newest', $d ); ?></span></label>
								<label><input type="radio" name="wpgoogle-wiz-sort" value="relevant"><span><?php esc_html_e( 'Most relevant', $d ); ?></span></label>
							</div>
							<span class="description"><?php esc_html_e( 'Google doesn\'t always allow the newest reviews. The plugin then downloads the most relevant ones.', $d ); ?></span>
						</fieldset>
						<p class="wpgoogle-wiz__actions">
							<button type="button" class="button button-primary" data-find><?php esc_html_e( 'Get my reviews', $d ); ?></button>
						</p>
					</div>

					<div class="wpgoogle-wiz__confirm" data-confirm hidden>
						<p><strong><?php esc_html_e( 'Check that this is your business', $d ); ?></strong></p>
						<p data-confirm-text></p>
						<p><a data-confirm-link href="#" target="_blank" rel="noopener"></a></p>
						<p class="wpgoogle-wiz__muted"><?php esc_html_e( 'Each download counts toward the free version\'s daily limit, so it\'s worth a quick look first.', $d ); ?></p>
						<p class="wpgoogle-wiz__actions">
							<button type="button" class="button button-primary" data-get-reviews><?php esc_html_e( 'Yes, download the reviews', $d ); ?></button>
							<button type="button" class="button" data-change-query><?php esc_html_e( 'Change', $d ); ?></button>
							<span class="spinner" data-get-spinner></span>
						</p>
					</div>
				</div>

				<div class="wpgoogle-wiz__status" data-source-status role="status" aria-live="polite" hidden></div>

				<p class="wpgoogle-wiz__note">
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: %s: link to the Pro version. */
							__( 'The free version downloads up to 40 of your newest or most relevant Google reviews for each business. %s downloads all of them and checks for new reviews every day.', $d ),
							'<a href="' . esc_url( $pro_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'WP Review Slider Pro', $d ) . '</a>'
						)
					);
					?>
				</p>
			</section>

			<?php /* ---- Step 2: choose a look ---- */ ?>
			<section class="wpgoogle-wiz__card" data-step="look" aria-labelledby="wpgoogle-wiz-h-look" hidden>
				<h2 id="wpgoogle-wiz-h-look" tabindex="-1"><?php esc_html_e( 'Choose how your reviews look', $d ); ?></h2>
				<p class="wpgoogle-wiz__lead"><?php esc_html_e( 'The preview uses your own reviews and updates as you choose.', $d ); ?></p>

				<div class="wpgoogle-wiz__controls">
					<fieldset class="wpgoogle-wiz__group">
						<legend><?php esc_html_e( 'Style', $d ); ?></legend>
						<div class="wpgoogle-wiz__segmented">
							<label><input type="radio" name="wpgoogle-wiz-style" value="1" checked><span><?php esc_html_e( 'Speech bubble', $d ); ?></span></label>
							<label><input type="radio" name="wpgoogle-wiz-style" value="6"><span><?php esc_html_e( 'Card', $d ); ?></span></label>
						</div>
					</fieldset>
					<fieldset class="wpgoogle-wiz__group">
						<legend><?php esc_html_e( 'Layout', $d ); ?></legend>
						<div class="wpgoogle-wiz__segmented">
							<label><input type="radio" name="wpgoogle-wiz-layout" value="slider" checked><span><?php esc_html_e( 'Slider', $d ); ?></span></label>
							<label><input type="radio" name="wpgoogle-wiz-layout" value="grid"><span><?php esc_html_e( 'Grid', $d ); ?></span></label>
						</div>
					</fieldset>
					<fieldset class="wpgoogle-wiz__group">
						<legend><?php esc_html_e( 'Reviews per row', $d ); ?></legend>
						<div class="wpgoogle-wiz__segmented">
							<?php foreach ( array( 1, 2, 3, 4 ) as $n ) : ?>
								<label><input type="radio" name="wpgoogle-wiz-perrow" value="<?php echo esc_attr( $n ); ?>" <?php checked( 3, $n ); ?>><span><?php echo esc_html( number_format_i18n( $n ) ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
					<fieldset class="wpgoogle-wiz__group">
						<legend><?php esc_html_e( 'Number of rows', $d ); ?></legend>
						<div class="wpgoogle-wiz__segmented">
							<?php foreach ( array( 1, 2, 3, 4 ) as $n ) : ?>
								<label><input type="radio" name="wpgoogle-wiz-rows" value="<?php echo esc_attr( $n ); ?>" <?php checked( 1, $n ); ?>><span><?php echo esc_html( number_format_i18n( $n ) ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
					<fieldset class="wpgoogle-wiz__group">
						<legend><?php esc_html_e( 'Rating badge', $d ); ?></legend>
						<div class="wpgoogle-wiz__segmented">
							<?php
							foreach ( array(
								'left'  => __( 'Left', $d ),
								'above' => __( 'Above', $d ),
								'right' => __( 'Right', $d ),
								'none'  => __( 'None', $d ),
							) as $value => $label ) :
								?>
								<label><input type="radio" name="wpgoogle-wiz-badge" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'above', $value ); ?>><span><?php echo esc_html( $label ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
					<fieldset class="wpgoogle-wiz__group">
						<legend><?php esc_html_e( 'Read more', $d ); ?></legend>
						<div class="wpgoogle-wiz__segmented">
							<?php
							// Long reviews are cut after this many words with a "read more" link. 30 keeps the cards even.
							foreach ( array( 'off', '20', '30', '50' ) as $value ) :
								/* translators: %s: number of words. */
								$label = 'off' === $value ? __( 'Off', $d ) : sprintf( __( '%s words', $d ), number_format_i18n( (int) $value ) );
								?>
								<label><input type="radio" name="wpgoogle-wiz-readmore" value="<?php echo esc_attr( $value ); ?>" <?php checked( '30', $value ); ?>><span><?php echo esc_html( $label ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				</div>
				<p class="wpgoogle-wiz__hint" data-badge-hint hidden><?php esc_html_e( 'Tip: with the badge beside the reviews, 1 or 2 reviews per row fit best.', $d ); ?></p>

				<div class="wpgoogle-wiz__preview" data-preview-wrap>
					<div class="wpgoogle-wiz__previewbar">
						<strong><?php esc_html_e( 'Preview', $d ); ?></strong>
						<span class="spinner" data-preview-spinner></span>
						<span class="wpgoogle-wiz__muted" data-preview-msg></span>
					</div>
					<div class="wpgoogle-wiz__previewbody" data-preview></div>
				</div>
				<p class="wpgoogle-wiz__note"><?php esc_html_e( 'More colors, filters, and settings are on the Templates page after setup. Pro adds 15 more styles.', $d ); ?></p>
			</section>

			<?php /* ---- Step 3: add to the site ---- */ ?>
			<section class="wpgoogle-wiz__card" data-step="place" aria-labelledby="wpgoogle-wiz-h-place" hidden>
				<h2 id="wpgoogle-wiz-h-place" tabindex="-1"><?php esc_html_e( 'Add the reviews to your site', $d ); ?></h2>
				<p class="wpgoogle-wiz__lead">
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: %s: template name. */
							__( 'Your reviews are saved as the template %s. Put it on a new page, or add it to a page you already have.', $d ),
							'<strong data-template-title></strong>'
						)
					);
					?>
				</p>

				<div class="wpgoogle-wiz__choices">
					<div class="wpgoogle-wiz__choice">
						<h3><?php esc_html_e( 'Create a new page', $d ); ?></h3>
						<p><?php esc_html_e( 'Makes a draft page with your reviews on it. Nothing is public until you publish it.', $d ); ?></p>
						<div data-page-form>
							<p>
								<label for="wpgoogle-wiz-pagetitle"><strong><?php esc_html_e( 'Page title', $d ); ?></strong></label><br>
								<input type="text" id="wpgoogle-wiz-pagetitle" class="wpgoogle-wiz__input wpgoogle-wiz__input--short" value="<?php esc_attr_e( 'Reviews', $d ); ?>">
							</p>
							<p class="wpgoogle-wiz__actions">
								<button type="button" class="button button-primary" data-create-page><?php esc_html_e( 'Create the page', $d ); ?></button>
								<span class="spinner" data-page-spinner></span>
							</p>
						</div>
						<div class="wpgoogle-wiz__status" data-page-status role="status" aria-live="polite" hidden></div>
						<p class="wpgoogle-wiz__actions" data-page-links hidden>
							<a class="button button-primary" data-page-edit href="#" target="_blank" rel="noopener"><?php esc_html_e( 'Edit and publish the page', $d ); ?></a>
							<a class="button" data-page-view href="#" target="_blank" rel="noopener"><?php esc_html_e( 'Preview', $d ); ?></a>
						</p>
					</div>

					<div class="wpgoogle-wiz__choice">
						<h3><?php esc_html_e( 'Add to a page you already have', $d ); ?></h3>
						<p>
							<?php
							echo wp_kses_post(
								sprintf(
									/* translators: 1: block name, 2: template name. */
									__( 'In the block editor, click the + button, search for %1$s, and pick %2$s from the block toolbar.', $d ),
									'<strong>' . esc_html__( 'WP Google Review Slider', $d ) . '</strong>',
									'<strong data-template-title></strong>'
								)
							);
							?>
						</p>
						<p><?php esc_html_e( 'Using the classic editor, a page builder, or a text widget? Paste this shortcode:', $d ); ?></p>
						<p class="wpgoogle-wiz__shortcode">
							<code data-shortcode></code>
							<button type="button" class="button" data-copy-shortcode><?php esc_html_e( 'Copy', $d ); ?></button>
						</p>
					</div>
				</div>
			</section>

			<?php /* ---- Step 4: finish ---- */ ?>
			<section class="wpgoogle-wiz__card" data-step="finish" aria-labelledby="wpgoogle-wiz-h-finish" hidden>
				<h2 id="wpgoogle-wiz-h-finish" tabindex="-1"><?php esc_html_e( 'You\'re all set', $d ); ?></h2>
				<p class="wpgoogle-wiz__status is-info" data-finish-pending hidden>
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: %s: link to the Get Google Reviews page. */
							__( 'Your Google reviews are still downloading. They\'ll show on your site as soon as Google sends them, even if you close this page. You can check on them on the %s page.', $d ),
							'<a href="' . esc_url( $get_page ) . '">' . esc_html__( 'Get Google Reviews', $d ) . '</a>'
						)
					);
					?>
				</p>
				<ul class="wpgoogle-wiz__list">
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %s: link to the Templates page. */
								__( 'Change the colors, filters, and other settings of your template on the %s page.', $d ),
								'<a href="' . esc_url( admin_url( 'admin.php?page=wp_google-templates_posts' ) ) . '">' . esc_html__( 'Templates', $d ) . '</a>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %s: link to the Review List page. */
								__( 'Hide any review you don\'t want to show on the %s page.', $d ),
								'<a href="' . esc_url( admin_url( 'admin.php?page=wp_google-reviews' ) ) . '">' . esc_html__( 'Review List', $d ) . '</a>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %s: link to the Get Google Reviews page. */
								__( 'When you get new Google reviews, download them again on the %s page. Pro does this for you every day.', $d ),
								'<a href="' . esc_url( $get_page ) . '">' . esc_html__( 'Get Google Reviews', $d ) . '</a>'
							)
						);
						?>
					</li>
				</ul>
				<p class="wpgoogle-wiz__note">
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: 1: link to the Pro version, 2: promo code. */
							__( 'Want reviews from Facebook, Yelp, and 100+ other sites, more styles, and badges? Try %1$s and use code %2$s for 15%% off.', $d ),
							'<a href="' . esc_url( $pro_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'WP Review Slider Pro', $d ) . '</a>',
							'<code>WPPRO15</code>'
						)
					);
					?>
				</p>
			</section>

			<div class="wpgoogle-wiz__nav">
				<button type="button" class="button" data-prev><?php esc_html_e( 'Back', $d ); ?></button>
				<span class="wpgoogle-wiz__count" data-count aria-live="polite"></span>
				<span class="wpgoogle-wiz__navmsg" data-nav-msg role="alert"></span>
				<button type="button" class="button button-primary" data-next><?php esc_html_e( 'Continue', $d ); ?></button>
			</div>
		</div>
		<?php
	}

	/* ---------- Ajax ---------- */

	/**
	 * Common checks for the wizard's ajax actions.
	 */
	private function check_request() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You don\'t have permission to do this.', self::TEXT_DOMAIN ) ), 403 );
		}
		check_ajax_referer( self::NONCE, 'nonce' );
	}

	/**
	 * Check once on a source's download.
	 *
	 * The script starts a download with the Get Google Reviews page's own
	 * actions (wpfbr_dfs_save_place_id, wpfbr_dfs_test_search,
	 * wpfbr_dfs_save_task_id), then follows it here. Pass "query" right after
	 * starting one, or "source" for a source from the list.
	 */
	public function ajax_poll_reviews() {
		$this->check_request();
		// phpcs:disable WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Deliberately like wpfbr_dfs_save_place_id, so the key matches the one it saved.
		if ( isset( $_POST['query'] ) && '' !== $_POST['query'] ) {
			$id = 'c:' . sanitize_text_field( $_POST['query'] );
		} else {
			$id = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : '';
		}
		// phpcs:enable
		$key    = 0 === strpos( $id, 'c:' ) ? substr( $id, 2 ) : '';
		$crawls = $this->admin->wpfbr_dfs_get_crawls();
		if ( '' === $key || ! isset( $crawls[ $key ] ) || ! is_array( $crawls[ $key ] ) ) {
			wp_send_json_error( array( 'message' => __( 'Pick your Google business again.', self::TEXT_DOMAIN ) ) );
		}
		$entry = $crawls[ $key ];
		if ( ! empty( $_POST['just_started'] ) && ! empty( $entry['task_id'] ) && isset( $entry['task_status'] ) && 'processing' === $entry['task_status'] ) {
			// Just handed to DataForSEO, which needs a few seconds before it can be asked (the Get Reviews page waits too).
			$this->download_reply(
				$id,
				array(
					'ack'     => 'pending',
					'started' => ! empty( $entry['task_started'] ) ? (int) $entry['task_started'] : time(),
					'status'  => '',
				)
			);
		}
		$this->download_reply( $id, $this->admin->wpfbr_dfs_check_task( $key ) );
	}

	/**
	 * Answer a download check: still running, saved, or failed.
	 *
	 * @param string $id     Source id.
	 * @param array  $result Result from wpfbr_dfs_check_task().
	 */
	private function download_reply( $id, $result ) {
		$d = self::TEXT_DOMAIN;
		if ( isset( $result['ack'] ) && 'pending' === $result['ack'] ) {
			$this->update_state( array( 'source' => $id ) );
			wp_send_json_success(
				array(
					'pending' => true,
					'source'  => $id,
					'sources' => $this->sources(),
					'started' => isset( $result['started'] ) ? (int) $result['started'] : time(),
					'status'  => isset( $result['status'] ) ? (string) $result['status'] : '',
				)
			);
		}

		$sources = $this->sources();
		$source  = $this->find_source( $id, $sources );
		$count   = $source ? $source['count'] : 0;
		$failed  = isset( $result['ack'] ) && 'error' === $result['ack'] && ! empty( $result['ackmsg'] );
		$data    = array(
			'source'  => $id,
			'sources' => $sources,
			'count'   => $count,
		);

		if ( $count < 1 ) {
			$data['message'] = $failed
				? sprintf(
					/* translators: %s: error message. */
					__( 'Google didn\'t send your reviews this time (%s). Check the business name and city, or wait a few minutes and try again.', $d ),
					wp_strip_all_tags( (string) $result['ackmsg'] )
				)
				: __( 'No reviews were found for that business. Check the name and city, or use its Place ID.', $d );
			wp_send_json_error( $data );
		}

		// Name the business Google matched, so a wrong match is easy to spot.
		$business = '' !== $source['address'] ? $source['name'] . ' (' . $source['address'] . ')' : $source['name'];
		$message  = sprintf(
			/* translators: 1: number of reviews, 2: business name. */
			_n( '%1$s review from %2$s is saved on your site.', '%1$s reviews from %2$s are saved on your site.', $count, $d ),
			number_format_i18n( $count ),
			$business
		);
		if ( '' !== $source['avg'] && '' !== $source['total'] ) {
			$message .= ' ' . sprintf(
				/* translators: 1: average rating, 2: total number of reviews on Google. */
				__( 'Google shows %1$s stars from %2$s reviews.', $d ),
				number_format_i18n( (float) $source['avg'], 1 ),
				number_format_i18n( (int) $source['total'] )
			);
		}
		if ( $failed ) {
			// Reviews saved earlier are still there, so the wizard can go on with them.
			$message = sprintf(
				/* translators: 1: error message, 2: the saved reviews sentence. */
				__( 'This download didn\'t finish (%1$s). %2$s', $d ),
				wp_strip_all_tags( (string) $result['ackmsg'] ),
				$message
			);
		} elseif ( ! self::is_place_id( $source['query'] ) ) {
			$message .= ' ' . __( 'Not the right business? Search again with the street or city added, or use its Place ID.', $d );
		}
		$data['message'] = $message;

		$this->update_state( array( 'source' => $id ) );
		wp_send_json_success( $data );
	}

	/**
	 * Create or update the wizard's template and return its preview.
	 */
	public function ajax_save_template() {
		$this->check_request();
		$d = self::TEXT_DOMAIN;

		$id      = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : '';
		$style   = isset( $_POST['style'] ) && '6' === $_POST['style'] ? '6' : '1';
		$slider  = ! isset( $_POST['layout'] ) || 'grid' !== $_POST['layout'];
		$per_row = isset( $_POST['per_row'] ) ? min( 4, max( 1, absint( $_POST['per_row'] ) ) ) : 3;
		$rows    = isset( $_POST['rows'] ) ? min( 4, max( 1, absint( $_POST['rows'] ) ) ) : 1;
		// Read more: 'off', or the number of words shown before the "read more" link.
		$readmore = isset( $_POST['read_more'] ) && in_array( $_POST['read_more'], array( 'off', '20', '30', '50' ), true ) ? $_POST['read_more'] : '30';
		// Badge position. "Above" is the full-width bar, which leaves every review card its full width.
		$badges  = array(
			'left'  => 'left',
			'above' => 'abovewide',
			'right' => 'right',
			'none'  => '',
		);
		$badge   = ( isset( $_POST['badge'] ) && isset( $badges[ $_POST['badge'] ] ) ) ? $badges[ $_POST['badge'] ] : 'abovewide';
		$tid     = isset( $_POST['tid'] ) ? absint( $_POST['tid'] ) : 0;

		$source = $this->find_source( $id );
		if ( ! $source ) {
			wp_send_json_error( array( 'message' => __( 'Pick your Google business in the first step.', $d ) ) );
		}
		if ( $tid && '' === $this->template_title( $tid ) ) {
			$tid = 0; // Deleted since; make a new one.
		}

		$name   = '' !== $source['name'] ? $source['name'] : $source['query'];
		$pageid = $source['pageid'];
		$count  = $source['count'];
		// Until Google has sent the reviews of a business added by search terms, its place isn't known yet.
		$reviews_url = '' !== $pageid ? 'https://search.google.com/local/reviews?placeid=' . rawurlencode( $pageid ) : '';
		$write_url   = '' !== $pageid ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $pageid ) : '';
		// Size the slider/grid for the reviews saved, or for the 40 a free download saves while they're still on their way.
		$shown  = $count > 0 ? min( self::FREE_DOWNLOAD, $count ) : self::FREE_DOWNLOAD;
		// A slide (or the grid) holds per_row x rows reviews; a slider gets enough slides for the rest (10 at most in the free version).
		$slides = (int) ceil( $shown / ( $per_row * $rows ) );

		// Colors match what the Templates page fills in for a new template of each style.
		$colors = '6' === $style
			? array( 'bradius' => '0', 'bg1' => '#fdfdfd', 'bg2' => '#eeeeee', 't1' => '#555555', 't2' => '#555555' )
			: array( 'bradius' => '0', 'bg1' => '#ffffff', 'bg2' => '#ffffff', 't1' => '#777777', 't2' => '#555555' );

		$fields = array(
			'edittid'                          => $tid ? (string) $tid : '',
			/* translators: %s: business name. */
			'wpfbr_template_title'             => sprintf( __( '%s Google Reviews', $d ), $name ),
			'wpfbr_template_type'              => 'post',
			'wprevpro_template_style'          => $style,
			'wpfbr_t_display_num'              => (string) $per_row,
			'wpfbr_t_display_num_rows'         => (string) $rows,
			'wpfbr_t_display_order'            => 'newest',
			'wpfbr_t_hidenotext'               => 'yes',
			'wpfbr_template_css'               => '',
			'wpfbr_t_createslider'             => $slider ? 'yes' : 'no',
			'wpfbr_t_numslides'                => (string) min( 10, max( 2, $slides ) ),
			'wprevpro_sliderautoplay'          => 'no',
			'wpfbr_t_slideautodelay'           => '5',
			'wpfbr_t_slidespeed'               => '1',
			'wprevpro_sliderarrows'            => 'yes',
			'wprevpro_sliderdots'              => 'yes',
			'wprevpro_sliderheight'            => 'yes',
			'wprevpro_slidermobileview'        => 'stack',
			'wprevpro_t_read_more'             => 'off' === $readmore ? 'no' : 'yes',
			'wprevpro_t_read_more_text'        => __( 'read more', $d ),
			'wprevpro_t_read_more_num'         => 'off' === $readmore ? '30' : $readmore,
			'wprevpro_t_read_more_color'       => '',
			'wprevpro_t_review_same_height'    => 'no',
			'wprevpro_t_showmedia'             => 'yes',
			'wpfbr_t_min_rating'               => '1',
			// Checked against the saved reviews: stays '' until the reviews of this place have arrived.
			'wprevpro_t_filtersource'          => $pageid,
			'wprevpro_template_misc_showstars' => 'yes',
			'wprevpro_template_misc_verified'  => 'yes1',
			'wprevpro_template_misc_showdate'  => 'yes',
			'wprevpro_template_misc_lastname'  => 'show',
			'wprevpro_template_misc_avataropt' => 'show',
			'wprevpro_template_misc_showicon'  => 'yes',
			'wprevpro_template_misc_bradius'   => $colors['bradius'],
			'wprevpro_template_misc_bgcolor1'  => $colors['bg1'],
			'wprevpro_template_misc_bgcolor2'  => $colors['bg2'],
			'wprevpro_template_misc_tcolor1'   => $colors['t1'],
			'wprevpro_template_misc_tcolor2'   => $colors['t2'],
			'wprevpro_template_misc_tcolor3'   => '',
			'wprevpro_template_misc_tfont1'    => '',
			'wprevpro_template_misc_tfont2'    => '',
			'wprevpro_t_blocation'             => $badge,
			'wprevpro_t_bname'                 => $name,
			'wprevpro_t_bnameurl'              => $reviews_url,
			'wprevpro_t_bimgurl'               => WPREV_GOOGLE_PLUGIN_URL . '/public/partials/imgs/google-my-business-icon-300x300.png',
			'wprevpro_t_bshape'                => '',
			'wprevpro_t_bimgsize'              => '50',
			'wprevpro_t_bbtncolor'             => '#0a6cff',
			'wprevpro_t_bbtnurl'               => $write_url,
			'wprevpro_t_bbkcolor'              => '#ffffff',
			'wprevpro_t_bbradius'              => '0',
			'wprevpro_t_bbwidth'               => '0',
			'wprevpro_t_bbcolor'               => '#eeeeee',
			'wprevpro_t_bdropsh'               => 'yes',
			/* translators: Keep the # sign: it is replaced by the number of reviews. */
			'wprevpro_t_bobasedon'             => __( 'Based on # reviews', $d ),
			// The badge adds the Google logo after this text.
			'wprevpro_t_borevus'               => __( 'Review us on', $d ),
		);

		// No reviews saved yet (Google is still sending them): preview the template with sample reviews.
		// The filters only last for this request, so the real template on the site is never affected.
		$sample = $count < 1;
		if ( $sample ) {
			// The filter runs after the renderer's LIMIT, so cap the samples to what the template shows.
			$shown   = $per_row * $rows * ( $slider ? (int) $fields['wpfbr_t_numslides'] : 1 );
			$samples = array_slice( $this->sample_reviews( $pageid, $name, $reviews_url ), 0, $shown );
			add_filter(
				'wpgoogle_template_reviews',
				static function () use ( $samples ) {
					// The template isn't filtered to this place yet, so it would show every saved Google review.
					return $samples;
				}
			);
			add_filter(
				'wpgoogle_badge_avg_total',
				static function ( $avg_total ) {
					return ( '' === (string) $avg_total[0] ) ? array( '4.8', 126 ) : $avg_total;
				}
			);
		}

		$result = $this->admin->wprp_save_template_fields( $fields );
		if ( empty( $result['ack'] ) || 'success' !== $result['ack'] || empty( $result['t_id'] ) ) {
			wp_send_json_error( array( 'message' => ! empty( $result['ackmessage'] ) ? $result['ackmessage'] : __( 'Couldn\'t save the template.', $d ) ) );
		}

		$tid = absint( $result['t_id'] );
		$this->remember_fixup( $source['key'], $tid, $sample );
		$this->update_state( array( 'source' => $id, 'tid' => $tid ) );
		wp_send_json_success(
			array(
				'tid'       => $tid,
				'title'     => $this->template_title( $tid ),
				'html'      => isset( $result['templatehtml'] ) ? $result['templatehtml'] : '',
				'shortcode' => '[wprevpro_usetemplate tid="' . $tid . '"]',
				'count'     => $count,
				'sample'    => $sample,
			)
		);
	}

	/**
	 * Remember (or forget) that a template waits for its source's reviews.
	 *
	 * @param string $key     Source key in wprev_google_crawls ('' for a Places API source).
	 * @param int    $tid     Template id.
	 * @param bool   $waiting Whether the template was saved before the reviews arrived.
	 */
	private function remember_fixup( $key, $tid, $waiting ) {
		$fixups = get_option( self::FIXUP_OPTION, array() );
		if ( ! is_array( $fixups ) ) {
			$fixups = array();
		}
		foreach ( $fixups as $fixup_key => $tids ) {
			$fixups[ $fixup_key ] = array_values( array_diff( array_map( 'absint', (array) $tids ), array( $tid ) ) );
			if ( ! $fixups[ $fixup_key ] ) {
				unset( $fixups[ $fixup_key ] );
			}
		}
		if ( $waiting && '' !== (string) $key ) {
			$fixups[ (string) $key ][] = $tid;
		}
		update_option( self::FIXUP_OPTION, $fixups, false );
	}

	/**
	 * When a download finishes (here, on the Get Google Reviews page, or in the
	 * background), point the templates saved while it was running at the place
	 * Google found. Until then they couldn't be filtered to it.
	 *
	 * Hooked to wpgoogle_dfs_task_completed on every request, so WP-Cron runs it too.
	 *
	 * @param string $task_id       DataForSEO task id.
	 * @param array  $business_info Business found (foundplaceid, businessname, ...).
	 */
	public static function task_completed( $task_id, $business_info = array() ) {
		$fixups = get_option( self::FIXUP_OPTION, array() );
		if ( ! is_array( $fixups ) || ! $fixups || ! is_array( $business_info ) || empty( $business_info['foundplaceid'] ) ) {
			return;
		}
		$crawls = json_decode( (string) get_option( 'wprev_google_crawls' ), true );
		if ( ! is_array( $crawls ) ) {
			return;
		}
		$key = null;
		foreach ( $crawls as $crawl_key => $entry ) {
			if ( is_array( $entry ) && isset( $entry['task_id'] ) && (string) $entry['task_id'] === (string) $task_id ) {
				$key = (string) $crawl_key;
				break;
			}
		}
		if ( null === $key || empty( $fixups[ $key ] ) ) {
			return;
		}
		// Only a place that has saved reviews can be a template's source.
		$pageid = WP_Google_Reviews_Sanitize::sanitize_filtersource( $business_info['foundplaceid'] );
		if ( '' === $pageid ) {
			return;
		}
		$name = ! empty( $business_info['businessname'] ) ? sanitize_text_field( (string) $business_info['businessname'] ) : '';

		global $wpdb;
		$table = $wpdb->prefix . 'wpfb_post_templates';
		foreach ( array_unique( array_map( 'absint', (array) $fixups[ $key ] ) ) as $tid ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$misc_json = $wpdb->get_var( $wpdb->prepare( "SELECT template_misc FROM {$table} WHERE id = %d", $tid ) );
			$misc      = json_decode( (string) $misc_json, true );
			if ( ! is_array( $misc ) || ! empty( $misc['filtersource'] ) ) {
				continue; // Gone, or given a source on the Templates page since.
			}
			$misc['filtersource'] = $pageid;
			if ( '' !== $name && ( empty( $misc['bname'] ) || sanitize_text_field( wp_unslash( $key ) ) === $misc['bname'] ) ) {
				$misc['bname'] = $name; // Was the search terms.
			}
			if ( empty( $misc['bnameurl'] ) ) {
				$misc['bnameurl'] = 'https://search.google.com/local/reviews?placeid=' . rawurlencode( $pageid );
			}
			if ( empty( $misc['bbtnurl'] ) ) {
				$misc['bbtnurl'] = 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $pageid );
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->update( $table, array( 'template_misc' => wp_json_encode( $misc ) ), array( 'id' => $tid ), array( '%s' ), array( '%d' ) );
		}
		unset( $fixups[ $key ] );
		update_option( self::FIXUP_OPTION, $fixups, false );
	}

	/**
	 * Sample reviews for the preview while the real ones are still downloading.
	 *
	 * Same fields as rows of the wpfb_reviews table, so the real template code
	 * draws them. Google's template helper has no initials avatar (and the
	 * templates pass avatars through esc_url(), which drops data: URLs), so
	 * the samples use the plugin's plain Google avatar.
	 *
	 * @param string $pageid Page id the template is filtered to ('' while unknown).
	 * @param string $name   Business name.
	 * @param string $url    The business's Google reviews URL ('' while unknown).
	 * @return object[]
	 */
	private function sample_reviews( $pageid, $name, $url ) {
		$avatar  = WPREV_GOOGLE_PLUGIN_URL . '/public/partials/imgs/google_mystery_man.png';
		$d       = self::TEXT_DOMAIN;
		$samples = array(
			array( 'Sarah M.', 5, 6, __( 'Friendly staff and quick, careful service. They explained everything up front and the price matched the quote. We\'ll definitely be back.', $d ) ),
			array( 'David R.', 5, 13, __( 'Great experience from start to finish. Easy to book, right on time, and the result was even better than we hoped.', $d ) ),
			array( 'Priya K.', 4, 21, __( 'Really good overall. It was busy when we came in, but the team kept us updated and took good care of us.', $d ) ),
			array( 'Marcus T.', 5, 34, __( 'Everyone here is so welcoming. You can tell they care about doing things right. Highly recommend!', $d ) ),
			array( 'Emily W.', 5, 48, __( 'Clean, organized, and professional. They went the extra mile to make sure we were happy.', $d ) ),
			array( 'Jordan L.', 4, 63, __( 'Solid service at a fair price. A couple of small hiccups, but they fixed them right away.', $d ) ),
		);

		$rows = array();
		foreach ( $samples as $i => $sample ) {
			list( $reviewer, $rating, $days_ago, $review_text ) = $sample;
			$time   = time() - $days_ago * DAY_IN_SECONDS;
			$rows[] = (object) array(
				'id'                      => -1 - $i,
				'pageid'                  => $pageid,
				'pagename'                => $name,
				'reviewer_name'           => $reviewer,
				'reviewer_id'             => '',
				'userpic'                 => $avatar,
				'userpic_small'           => $avatar,
				'rating'                  => $rating,
				'recommendation_type'     => '',
				'created_time'            => gmdate( 'Y-m-d H:i:s', $time ),
				'created_time_stamp'      => $time,
				'review_text'             => $review_text,
				'review_title'            => '',
				'hide'                    => '',
				'review_length'           => str_word_count( $review_text ),
				'review_length_char'      => strlen( $review_text ),
				'type'                    => 'Google',
				'location'                => '',
				'owner_response'          => '',
				'meta_data'               => '',
				'mediaurlsarrayjson'      => '',
				'mediathumburlsarrayjson' => '',
				'from_url'                => $url,
				'from_url_review'         => $url,
			);
		}
		return $rows;
	}

	/**
	 * Create a draft page that shows the template with the block.
	 */
	public function ajax_create_page() {
		$this->check_request();
		$d = self::TEXT_DOMAIN;

		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_send_json_error( array( 'message' => __( 'You don\'t have permission to create pages.', $d ) ), 403 );
		}
		$tid   = isset( $_POST['tid'] ) ? absint( $_POST['tid'] ) : 0;
		$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		if ( '' === $this->template_title( $tid ) ) {
			wp_send_json_error( array( 'message' => __( 'The template is missing. Go back a step to make it again.', $d ) ) );
		}
		if ( '' === $title ) {
			$title = __( 'Reviews', $d );
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $title,
				'post_content' => '<!-- wp:wp-google-reviews/template ' . wp_json_encode( array( 'templateId' => $tid ) ) . ' /-->',
			),
			true
		);
		if ( is_wp_error( $page_id ) ) {
			wp_send_json_error( array( 'message' => $page_id->get_error_message() ) );
		}

		$this->update_state( array( 'page_id' => (int) $page_id ) );
		wp_send_json_success(
			array(
				'page'    => $this->page_info( (int) $page_id ),
				'message' => __( 'Draft page created. Open it to check it and publish it when you\'re ready.', $d ),
			)
		);
	}

	/**
	 * Mark setup as done. A later run starts a new template instead of changing this one.
	 */
	public function ajax_finish() {
		$this->check_request();
		update_option( self::DONE_OPTION, time(), false );
		$state = $this->state();
		update_option( self::STATE_OPTION, array( 'source' => $state['source'] ), false );
		wp_send_json_success( array( 'redirect' => admin_url( 'admin.php?page=wp_google-templates_posts' ) ) );
	}
}
