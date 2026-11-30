<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    WP_Google_Reviews
 * @subpackage WP_Google_Reviews/public/partials
 */

 	//db function variables
	global $wpdb;
	$table_name = $wpdb->prefix . 'wpfb_post_templates';
	
 //use the template id to find template in db, echo error if we can't find it or just don't display anything
 	//Get the form--------------------------
	$tid = htmlentities($a['tid']);
	$tid = intval($tid);
	$currentform = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name WHERE id = %d", $tid ) );
	
	//check to make sure template found
	if(isset($currentform[0])){
		$template_misc_array = json_decode($currentform[0]->template_misc, true);
		if ( ! is_array( $template_misc_array ) ) {
			$template_misc_array = array();
		}
		
		//use values from currentform to get reviews from db
		$table_name = $wpdb->prefix . 'wpfb_reviews';
		
		if($currentform[0]->hide_no_text=="yes"){
			$rlength = 1;
		} else {
			$rlength = 0;
		}
		
		if($currentform[0]->display_order=="random"){
			$sorttable = "RAND() ";
			$sortdir = "";
		} else {
			$sorttable = "created_time_stamp ";
			$sortdir = "DESC";
		}
		$rtype = "Google";
		if($currentform[0]->rtype=='["fb"]'){
			$rtype = "Facebook";
		}
		if($currentform[0]->rtype=='["google"]'){
			$rtype = "Google";
		}

		$reviewsperpage= $currentform[0]->display_num*$currentform[0]->display_num_rows;
		$tablelimit = $reviewsperpage;
		//change limit for slider
		if($currentform[0]->createslider == "yes"){
			$tablelimit = $tablelimit*$currentform[0]->numslides;
		}
		
				//min_rating filter----
		if($currentform[0]->min_rating>0){
			$min_rating = intval($currentform[0]->min_rating);
			//grab positive recommendations as well
			if($min_rating==1){
				$min_rating=0;
			}
			if($min_rating<3){
				//show positive and negative
				$ratingquery = " AND rating >= '".$min_rating."' ";
			} else {
				//only show positive
				$ratingquery = " AND (rating >= '".$min_rating."' OR recommendation_type = 'positive' ) ";
			}
			
		} else {
			$min_rating ="";
			$ratingquery ="";
		}
		
		// Location filter if set — always bound via prepare (never concatenated).
		$filtersource = '';
		if ( isset( $template_misc_array['filtersource'] ) && $template_misc_array['filtersource'] !== '' ) {
			$filtersource = sanitize_text_field( $template_misc_array['filtersource'] );
		}

		//if we are hiding all reviews in badge settings then do not even look for them.
		//hide all the reviews!
		if(!isset($template_misc_array['bhreviews'])){
			$template_misc_array['bhreviews']='';
		}
		if($template_misc_array['bhreviews']=="yes"){
			$totalreviews = Array();
		} else {
			// Whitelist ORDER BY clause (display_order is an admin select, not free text).
			if ( $currentform[0]->display_order == 'random' ) {
				$order_by_sql = 'RAND()';
			} else {
				$order_by_sql = 'created_time_stamp DESC';
			}
			$tablelimit = absint( $tablelimit );

			if ( $filtersource !== '' ) {
				$totalreviews = $wpdb->get_results(
					$wpdb->prepare(
						"SELECT * FROM {$table_name}
						WHERE id > %d AND review_length >= %d AND type = %s AND hide != %s" . $ratingquery . " AND pageid = %s
						ORDER BY {$order_by_sql}
						LIMIT %d",
						0,
						$rlength,
						$rtype,
						'yes',
						$filtersource,
						$tablelimit
					)
				);
			} else {
				$totalreviews = $wpdb->get_results(
					$wpdb->prepare(
						"SELECT * FROM {$table_name}
						WHERE id > %d AND review_length >= %d AND type = %s AND hide != %s" . $ratingquery . "
						ORDER BY {$order_by_sql}
						LIMIT %d",
						0,
						$rlength,
						$rtype,
						'yes',
						$tablelimit
					)
				);
			}
		}

		/**
		 * Filters the reviews a template shows. The setup wizard uses it to preview
		 * a template with sample reviews before the real ones have downloaded.
		 *
		 * @since 18.13
		 * @param array  $totalreviews Review rows.
		 * @param int    $tid          Template id.
		 * @param string $filtersource Source page id the template is filtered to ('' for all).
		 */
		$totalreviews = apply_filters( 'wpgoogle_template_reviews', $totalreviews, $tid, $filtersource );
		if ( ! is_array( $totalreviews ) ) {
			$totalreviews = array();
		}

		//if we are adding a badge then wrap the slider in another outer div with flex box and add another div beside slider.
		if(!isset($template_misc_array['blocation'])){$template_misc_array['blocation']="";}
		
		if($template_misc_array['blocation']!=""){
			
			//preset in case this is an old template
			if(!isset($template_misc_array['bname'])){$template_misc_array['bname']='';}
			if(!isset($template_misc_array['bimgurl'])){$template_misc_array['bimgurl']='';}
			if(!isset($template_misc_array['bbtnurl'])){$template_misc_array['bbtnurl']='';}
			if(!isset($template_misc_array['bnameurl'])){$template_misc_array['bnameurl']='';}
			if(!isset($template_misc_array['bbtncolor'])){$template_misc_array['bbtncolor']='';}
			if(!isset($template_misc_array['bbkcolor'])){$template_misc_array['bbkcolor']='';}
			if(!isset($template_misc_array['bbradius'])){$template_misc_array['bbradius']='';}
			if(!isset($template_misc_array['bdropsh'])){$template_misc_array['bdropsh']='';}
			if(!isset($template_misc_array['bcenter'])){$template_misc_array['bcenter']='';}
			if(!isset($template_misc_array['bhname'])){$template_misc_array['bhname']='';}
			if(!isset($template_misc_array['bhphoto'])){$template_misc_array['bhphoto']='';}
			if(!isset($template_misc_array['bhbased'])){$template_misc_array['bhbased']='';}
			if(!isset($template_misc_array['bhbtn'])){$template_misc_array['bhbtn']='';}
			if(!isset($template_misc_array['filtersource'])){$template_misc_array['filtersource']='';}
			if(!isset($template_misc_array['bhpow'])){$template_misc_array['bhpow']='';}
			if(!isset($template_misc_array['bshape'])){$template_misc_array['bshape']='';}
			if(!isset($template_misc_array['bobasedon'])){$template_misc_array['bobasedon']='';}
			if(!isset($template_misc_array['borevus'])){$template_misc_array['borevus']='';}
			
			//get badge info
			$businessname = $template_misc_array['bname'];
			$imageurl = $template_misc_array['bimgurl'];
			$butnlinkurl = $template_misc_array['bbtnurl'];
			$bnameurl = $template_misc_array['bnameurl'];
			
			$bbtncolor = WP_Google_Reviews_Sanitize::sanitize_css_color($template_misc_array['bbtncolor']);
			$bbackgroundcolor = WP_Google_Reviews_Sanitize::sanitize_css_color($template_misc_array['bbkcolor']);
			$bborderradius = intval($template_misc_array['bbradius']);
			$bborderwidth = isset($template_misc_array['bbwidth']) ? absint($template_misc_array['bbwidth']) : 0;
			$bbordercolor = '';
			if(isset($template_misc_array['bbcolor']) && $template_misc_array['bbcolor'] !== ''){
				$bbordercolor = WP_Google_Reviews_Sanitize::sanitize_css_color($template_misc_array['bbcolor']);
			}
			$bdropsh = esc_html($template_misc_array['bdropsh']);
			$bcenter = esc_html($template_misc_array['bcenter']);	//center the image above and center text below.
			$bshape = esc_html($template_misc_array['bshape']);	//round or square
			
			$bhname = esc_html($template_misc_array['bhname']);	//hide the name
			$bhnameclass = "";
			if($bhname =="yes"){$bhnameclass = "badgehideclass";}
			
			$bhphoto = esc_html($template_misc_array['bhphoto']);	//hide the photo
			$bhphotoclass = "";
			if($bhphoto =="yes"){$bhphotoclass = "badgehideclass";}
			
			$bhbased = esc_html($template_misc_array['bhbased']);	//hide the based on text
			$bhbasedclass = "";
			if($bhbased =="yes"){$bhbasedclass = "badgehideclass";}
			
			$bhbtn = esc_html($template_misc_array['bhbtn']);	//hide the review us button
			$bhbtnclass = "";
			if($bhbtn =="yes"){$bhbtnclass = "badgehideclass";}
			
			$bhpow = esc_html($template_misc_array['bhpow']);	//hide the powered by
			$bhpowclass = "";
			if($bhpow =="yes"){$bhpowclass = "badgehideclass";}
			
		
			$badge_scope_class = 'wprev-badge-scope-' . intval( $currentform[0]->id );
			$bs = '.' . $badge_scope_class;
			$badge_style = "";
			$badge_style = $badge_style . $bs.' a.wprev-google-wr-a {background: '.$bbtncolor.' !important;}';
			$badge_style = $badge_style . $bs.' a.wprev-google-wr-a:hover {background: '.$bbtncolor.'de !important;}';

			$badge_place_style = 'background: '.$bbackgroundcolor.' !important;border-radius:'.$bborderradius.'px !important;';
			if($bborderwidth > 0){
				if($bbordercolor === ''){
					$bbordercolor = '#eeeeee';
				}
				$badge_place_style .= 'border:'.$bborderwidth.'px solid '.$bbordercolor.' !important;';
			} else {
				$badge_place_style .= 'border:none !important;';
			}
			$badge_style = $badge_style . $bs.' .wprev-google-place {'.$badge_place_style.'}';
			if($bdropsh=="yes"){
				$badge_style = $badge_style . $bs.' .wprev-google-place {box-shadow: rgba(0, 0, 0, .08) 2px 2px 3px 0px !important;}';
			} else {
				$badge_style = $badge_style . $bs.' .wprev-google-place {box-shadow: none !important;}';
			}
			if($bcenter=="yes" && $template_misc_array['blocation']!="abovewide"){
				$badge_style = $badge_style . $bs.' .wprev-google-place {flex-direction: column !important;align-items: center !important;}';
				$badge_style = $badge_style . $bs.' .wprev-google-right {display: flex!important;align-items: center!important;flex-direction: column!important;}';
				$badge_style = $badge_style . $bs.' .wprev-google-name{margin-bottom: 3px !important;}';
			}
			if($bshape=="round"){
				$badge_style = $badge_style . $bs.' img.sprev-google-left-src {border-radius: 50% !important;}';
			}
			
			//finally getting average and total here.
			$templaceid = $template_misc_array['filtersource'];
			$badgeavg = "";
			$badgetotal = "";
			if($templaceid!=""){
				//grab average and total for each from avg total
				$table_name_avg = $wpdb->prefix . 'wpfb_total_averages';
				$currentlocation = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name_avg WHERE `pagetype` = 'Google' AND `btp_id` = %s LIMIT 1", $templaceid ) );

				if ( ! empty( $currentlocation ) ) {
					$badgeavg = $currentlocation[0]->avg;
					$badgetotal = intval($currentlocation[0]->total);
				}
			}

			/**
			 * Filters the badge's average rating and total. The setup wizard uses it to
			 * preview a badge with sample numbers before the real reviews have downloaded.
			 *
			 * @since 18.13
			 * @param array  $avg_total  array( average, total ).
			 * @param string $templaceid Source page id the template is filtered to.
			 */
			list( $badgeavg, $badgetotal ) = apply_filters( 'wpgoogle_badge_avg_total', array( $badgeavg, $badgetotal ), $templaceid );

			//if this is left mid then add a style
			if($template_misc_array['blocation']=="leftmid" || $template_misc_array['blocation']=="rightmid" ){
				$badge_style = $badge_style . $bs.'.wprev_outer_wb {align-items: center !important;}';
			}
			// Style 6 adds 15px outer margin on the review row; normalize when badge is beside slider.
			$wprev_outer_wb_class = 'wprev_outer_wb ' . $badge_scope_class;
			if($currentform[0]->style == "6"){
				$badge_side_locations = array( 'left', 'right', 'leftmid', 'rightmid' );
				if(in_array($template_misc_array['blocation'], $badge_side_locations, true)){
					$wprev_outer_wb_class .= ' wprev_badge_style6_side';
				}
			}
			//if this is above then we slightly change html again
			if($template_misc_array['blocation']=="above"){
				$badge_style = $badge_style . $bs.'.wprev_outer_wb {flex-direction: column !important;}'.$bs.' .wprev_badge_div.badgeleft {margin-left: auto !important;margin-right: auto !important;}';
			}
			//if this is above and wide then we change html again
			$badgeabovewide1 = '';
			$badgeabovewide2 = '';
			$badgeabovewideclose ='';
			if($template_misc_array['blocation']=="abovewide"){
				$wprev_outer_wb_class .= ' wprev_badge_abovewide';
				$badge_style = $badge_style . $bs.'.wprev_outer_wb {flex-direction: column !important;}'.$bs.' .wprev-google-place {justify-content: space-between !important;align-items: center !important;}'.$bs.' .wprev-google-leftboth {display: flex !important;}  @media only screen and (max-width: 600px) {'.$bs.' .wprev-google-place {flex-direction: column;}}';
				$badgeabovewide1 = '<div class="wprev-google-leftboth">';
				$badgeabovewide2 = '<div class="wprev-google-right">';
				$badgeabovewideclose = '</div>'; 
				// Wide badge: right-align the logo above the button.
				$badge_style = $badge_style . $bs.'.wprev_badge_abovewide .wprev-google-place > .wprev-google-right {display: flex !important;flex-direction: column !important;align-items: flex-end !important;}';
			}
			
			$bimgsize = 50;
			if(isset($template_misc_array['bimgsize']) &&  $template_misc_array['bimgsize']>0){
				$bimgsize = absint($template_misc_array['bimgsize']);
				$badge_style = $badge_style . $bs.' img.sprev-google-left-src {min-width: '.$bimgsize.'px !important;min-height: '.$bimgsize.'px !important;}';
			}
			
			echo "<style>".$badge_style."</style>";
			if(!isset($wprev_outer_wb_class)){
				$wprev_outer_wb_class = 'wprev_outer_wb ' . $badge_scope_class;
			}
			echo '<div class="'.esc_attr($wprev_outer_wb_class).'">'; 
			
			//print_r($template_misc_array);
			
			//change based on text if set
			$basedontext = 'Based on <span class="wprev_btot">'.$badgetotal.'</span> reviews';
			if($template_misc_array['bobasedon']!=""){
				$basedontext = esc_html( $template_misc_array['bobasedon'] );
			}
			$basedontext = str_replace("#",'<span class="wprev_btot">'.$badgetotal.'</span>',$basedontext);
			
			require_once plugin_dir_path( __FILE__ ) . 'wprev-badge-compat.php';
			$badge_source = wprev_free_badge_source_from_rtype( $currentform[0]->rtype );
			if ( $badge_source === '' ) {
				$badge_source = 'google';
			}
			$badge_branding = wprev_free_badge_branding( $badge_source );

			//change review us on text
			$reviewusontext = $badge_branding['default_reviewus'];
			if($template_misc_array['borevus']!=""){
				$reviewusontext = esc_html( $template_misc_array['borevus'] );
			}


			$badgehtml = '<div class="wprev-google-place wprev-badge-src-'.esc_attr($badge_source).'">'.$badgeabovewide1.'<div class="wprev-google-left '.$bhphotoclass.'"><img class="sprev-google-left-src" src="'.esc_url($imageurl).'" alt="'.esc_attr($businessname).'" width="'.$bimgsize.'" height="'.$bimgsize.'" title="'.esc_attr($businessname).'"></div><div class="wprev-google-right"><div class="wprev-google-name '.$bhnameclass.'"><a href="'.esc_url($bnameurl).'" target="_blank" rel="nofollow noopener"><span class="wprev-businessname">'.esc_html($businessname).'</span></a></div><div class="wprevstardiv"><span class="wprev-google-rating">'.$badgeavg.'</span><span class="wprevpro_star_imgs_T1"><span class="starloc1 wprevpro_star_imgs wprevpro_star_imgsloc1"><span class="svgicons svg-wprsp-star"></span><span class="svgicons svg-wprsp-star"></span><span class="svgicons svg-wprsp-star"></span><span class="svgicons svg-wprsp-star"></span><span class="svgicons svg-wprsp-star"></span></span></span></div><div class="wprev-google-basedon '.$bhbasedclass.'">'.$basedontext.'</div>'.$badgeabovewideclose.$badgeabovewideclose.$badgeabovewide2.'<div class="wprev-google-powered '.$bhpowclass.'">'.$badge_branding['powered'].'</div><div class="wprev-google-wr '.$bhbtnclass.'"><a class="wprev-google-wr-a" target="_blank" rel="nofollow noopener" href="'.esc_url($butnlinkurl).'" onclick="">'.$reviewusontext.' '.$badge_branding['icon'].'</a></div></div></div>';
			
							
		}
			//actually adding badge html here for left and top
			if($template_misc_array['blocation']=="left" || $template_misc_array['blocation']=="leftmid" || $template_misc_array['blocation']=="above" || $template_misc_array['blocation']=="abovewide"){

				echo '<div class="wprev_badge_div badgeleft">';
				//this is where we could load badge styles in Pro version.
				
				echo $badgehtml;
					
				echo '</div>';
			}
			
	//only continue if some reviews found
	$makingslideshow=false;
	if(count($totalreviews)>0){
		
		//are we setting same height
		//need to pass this to javascript file
		$revsameheight = 'no';
		$notsameheight="revnotsameheight";
		if(isset($currentform[0]->review_same_height) && $currentform[0]->review_same_height!=""){
			if($currentform[0]->review_same_height=='yes'){
				$revsameheight = 'yes';
				$notsameheight="";
			}
		}
		
		//if creating a slider than we need to split into chunks for each slider
		$totalreviewschunked = array_chunk($totalreviews, $reviewsperpage);
		
		
//add styles from template misc here (all color/number values sanitized for CSS context)
			if(is_array($template_misc_array)){
				$misc_style = WP_Google_Reviews_Sanitize::build_template_misc_style( $currentform[0]->id, $currentform[0]->style, $template_misc_array, '', true );

				//------------------------
				echo "<style>".$misc_style."</style>";
			}
			//--------------------------
			

			//print out user style added
			echo "<style>".esc_html($currentform[0]->template_css)."</style>";
		
		
		
		
		
		//if making slide show then add it here
		if($currentform[0]->createslider == "yes"){
			//make sure we have enough to create a show here
			if($totalreviews>$reviewsperpage){
				$makingslideshow = true;
				$oneonmobile = "";
				if($currentform[0]->slidermobileview == "one"){
					$oneonmobile = "yes";
					//hide slider dots on mobile view.
					echo "<style>@media only screen and (max-width: 600px) {nav.wprs_unslider-nav {display: none;}}</style>";
				}
				$sliderautoplay = "";
				$slidespeed = "";
				$slideautodelay = "";
				$sliderhideprevnext = "";
				$sliderhidedots = "";
				$sliderfixedheight = "";
				
				
				
				if(isset($template_misc_array['sliderautoplay'])){ $sliderautoplay = $template_misc_array['sliderautoplay'];}
				if(isset($template_misc_array['slidespeed'])){ $slidespeed = $template_misc_array['slidespeed'];}
				if(isset($template_misc_array['slideautodelay'])){ $slideautodelay = $template_misc_array['slideautodelay'];}
				if(isset($template_misc_array['sliderhideprevnext'])){ $sliderhideprevnext = $template_misc_array['sliderhideprevnext'];}
				if(isset($template_misc_array['sliderhidedots'])){ $sliderhidedots = $template_misc_array['sliderhidedots'];}
				if(isset($template_misc_array['sliderfixedheight'])){ $sliderfixedheight = $template_misc_array['sliderfixedheight'];}
				
				//force static height if we are setting reviews same height
				if($revsameheight=="yes"){
					$sliderfixedheight = "yes";
				}
				
				//sliderautoplay,slidespeed,slideautodelay
				echo '<div class="wprev-slider '.$notsameheight.'" id="wprev-slider-'.esc_html($currentform[0]->id).'" data-revsameheight="'.$revsameheight.'" data-onemobil="'.$oneonmobile.'" data-sliderautoplay="'.esc_html($sliderautoplay).'"  data-slidespeed="'.esc_html($slidespeed).'" data-slideautodelay="'.esc_html($slideautodelay).'" data-sliderhideprevnext="'.esc_html($sliderhideprevnext).'" data-sliderhidedots="'.esc_html($sliderhidedots).'" data-sliderfixedheight="'.esc_html($sliderfixedheight).'"><ul>';
			}
		} else {
			echo '<div class="wprev-no-slider '.$notsameheight.'" id="wprev-slider-'.esc_html($currentform[0]->id).'">';
		}
		
					
			
		
		$loopnum = 1;
		foreach ( $totalreviewschunked as $reviewschunked ){
			$rowarray = array(); // Start each slide with empty rows.
			//echo "loop1";
			$totalreviewstemp = $reviewschunked;
			
			//need to break $totalreviewstemp up based on how many rows, create an multi array containing them
			if($currentform[0]->display_num_rows>1 && count($totalreviewstemp)>$currentform[0]->display_num){
				//count of reviews total is greater than display per row then we need to break in to multiple rows
				for ($row = 0; $row < $currentform[0]->display_num_rows; $row++) {
					$n=1;
					foreach ( $totalreviewstemp as $tempreview ){
						//echo "<br>".$tempreview->reviewer_name;
						//echo $n."-".$row."-".$currentform[0]->display_num;
						if($n>($row*$currentform[0]->display_num) && $n<=(($row+1)*$currentform[0]->display_num)){
							$rowarray[$row][$n]=$tempreview;
						}
						$n++;
					}
				}
			} else {
				//everything on one row so just put in multi array
				$rowarray[0]=$totalreviewstemp;
			}
			
			 
			//if making slide show
			if($makingslideshow){
				if($loopnum==1){
					echo '<li>';
				} else {
					echo '<li class="wprevnextslide">';
				}
			}
		 
				//include the correct tid here
				if($currentform[0]->style=="1"){
				$iswidget=false;
					include(plugin_dir_path( __FILE__ ) . '/template_style_1.php');
				} else if($currentform[0]->style=="6"){
				$iswidget=false;
					include(plugin_dir_path( __FILE__ ) . '/template_style_6.php');
				}
			
			//if making slide show then end loop here
			if($makingslideshow){
					echo '</li>';
			}
			$loopnum++;
		
		}	//end loop chunks
		//if making slide show then end it
		if($makingslideshow){
				echo '</ul></div>';

		} else {
		echo '</div>';
		}
	 
	}
				//actually adding badge html here for right side
			if($template_misc_array['blocation']=="right" || $template_misc_array['blocation']=="rightmid"){

				echo '<div class="wprev_badge_div badgeright">';
				//this is where we could load badge styles in Pro version.
				
				echo $badgehtml;
					
				echo '</div>';
			}
			
			//end badge div if we are adding one.
		if(isset($template_misc_array['blocation']) && $template_misc_array['blocation']!=""){
			echo '</div>';
		}
}
?>

