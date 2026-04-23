<?php
  /**
   * Functions for use in WP All Import product feed XML import templates for Oxford University Press South Africa
   *
   * @author  Elizabeth Meyer <elizabeth@hereandnowdigital.co.za>
   * @package OUPSA-product-feed
   *
   **/

  if ( ! defined( 'ABSPATH' ) )
        exit; // Exit if accessed directly.

  require_once OUPSA_PRODUCT_FEED_PATH . '/includes/' . 'constants.php';

  
  add_filter( 'wp_all_import_is_post_to_create', 'OUPSA_WPAI_create_post', 10, 3 );
  /**
   * @param bool  $continue_import
   * @param array $record_data
   * @param int   $import_id
   *
   * @return bool
   *  Reference: https://www.wpallimport.com/documentation/action-reference/#wp_all_import_is_post_to_create
   */
  function OUPSA_WPAI_create_post( bool $continue_import, array $record_data, int $import_id ) :bool {
    return OUPSA_valid_import( $continue_import, $record_data);
  }

  add_filter( 'wp_all_import_is_post_to_update', 'OUPSA_WPAI_check_timestamp', 9, 4 );
  function OUPSA_WPAI_check_timestamp( bool $continue_import, int $post_id, array $record_data, int $import_id  ) {

    if ( !$post_id  || get_post_status( $post_id ) === 'trash') // if this product is in the trash, let WPAI handle the import processing
      return $continue_import;

    // Check if timestamp checking is enabled in plugin settings
    $check_timestamp_enabled = get_option('OUPSA_productfeed_check_timestamp', false);
    if ( ! $check_timestamp_enabled ) 
      return $continue_import;
    

    $product_update_timestamp = get_post_meta( $post_id, 'product_xml_timestamp', true ) ?: '1970-01-01T00:00:00Z';

    if (!empty( $record_data['timestamp'] )) {

      $xml_timestamp = strtotime($record_data['timestamp']);
      $product_timestamp = strtotime( $product_update_timestamp );

      if ( $product_timestamp && ($xml_timestamp <= $product_timestamp) )
        $continue_import =  false;
//
//      if ( $product_timestamp && ($xml_timestamp <= $product_timestamp) )
//        \OUPSAFEED\Logger::info( 'XML timestamp: ' . $record_data['timestamp'] . 'Product timestamp: ' . $product_update_timestamp,  'Skipped - timestamp' );

    }
    return $continue_import;

  }

  add_filter( 'wp_all_import_is_post_to_update', 'OUPSA_WPAI_is_post_to_trash', 20, 8 );
  /**
   * @param bool  $continue_import
   * @param int $post_id
   * @param array $record_data
   * @param int   $import_id
   *
   * @return bool
   *  Reference: //https://www.wpallimport.com/documentation/action-reference/#wp_all_import_is_post_to_create
   */
  function OUPSA_WPAI_is_post_to_trash( bool $continue_import, int $post_id, array $record_data, int $import_id ): bool {

      if ( !$continue_import ) //No need to check further
        return false;

      if ( !OUPSA_valid_import( $continue_import, $record_data) ) {
          wp_trash_post( $post_id );
          $continue_import =  false;
      }

      return $continue_import;
  }


    /**
     * @param bool  $continue_import
     * @param array $record_data
     *
     * @return bool
     */
    function OUPSA_valid_import( bool $continue_import, array $record_data ): bool {
      if ($continue_import === false )
        return false;


      $product = [];
      $product['material_group_4'] = empty( $record_data[ 'qlikview_product'][ 'Material_group_4'] )  ? '' : $record_data[ 'qlikview_product'][ 'Material_group_4'];
      $product['Long_Title'] = empty( $record_data[ 'qlikview_product'][ 'Long_Title'] )  ? '' : trim( $record_data[ 'qlikview_product'][ 'Long_Title'] );

      if ( strtoupper( $product['material_group_4'] ) === 'NO' || empty( $product['Long_Title'] ) )
            $continue_import = false;

//      if ( strtoupper( $product['material_group_4'] ) === 'NO' )
//        \OUPSAFEED\Logger::info( $record_data[ 'qlikview_product'][ 'ISBN'] ,  'Skipped - MG_4 = NO' );

//      if ( strtoupper( $product['material_group_4'] ) === 'NO' )
//        \OUPSAFEED\Logger::info( $record_data[ 'qlikview_product'][ 'Long_Title'] ,  'Skipped - Long_Title empty' );

      return $continue_import;

    }

    /**
     * Retrieves the corresponding value for a given code from a specified constant array.
     *
     * @param string $constantName
     * @param string $code
     *
     * @return string|false
     */
    if ( !function_exists('OUPSA_code_value') ) :
      function OUPSA_code_value( ?string $constantName, ?string $code, $empty_return_code = true ): mixed {
        if (empty($constantName) || empty($code) )
          return false;

        $value = $code;

        if ( defined( $constantName ) ) :
          $constantArray = constant( $constantName );
          $value = $constantArray[ $code ] ?? $code;
        endif;

        if ( $value !== $code || !$empty_return_code)
          return $value;

        return NULL;
      }

    endif; //function_exists('OUPSA_code_value')

    if ( !function_exists('OUPSA_tier1_cat') ) :
      /**
       * @param $division_code
       * @param $DChain_spec_status_code
       *
       * @return string
       */
      function OUPSA_tier1_cat( $division_code, $DChain_spec_status_code ) {
        return match ( $division_code . $DChain_spec_status_code ) {
          '21IP' , '21MD' , '21RF' , '22IP' , '23IP' => OUPSA_MAIN_CATS['SCHOOL'],
          '11IP' , '11MD' , '11RF' , '12IP' , '13IP' => OUPSA_MAIN_CATS['HE'],
          '51IP' , '51MD' , '51RF' => OUPSA_MAIN_CATS['TVET'],
          '31IP' , '31MD' , '31RF' , '32IP' , '33IP' => OUPSA_MAIN_CATS['DICT'],
          default => '',
        };
      }
    endif;

  if ( !function_exists('OUPSA_has_resource_cat') ) :
    /**
     * @param $material_group_2
     *
     * @return bool
     */
    function OUPSA_has_resource_cat( $material_group_2 ) {
      return !empty( OUPSA_resource_cat( $material_group_2 ) );
    }
  endif;
  
  if ( !function_exists('OUPSA_resource_cat') ) :
    /**
     * @param $material_group_2
     *
     * @return string
     */
    function OUPSA_resource_cat( $material_group_2 ) {
      if (!empty( $material_group_2 )  && in_array($material_group_2, OUPSA_CODES_MG2_RESEARCH_AND_HOME_LEARNING, true))
        return 'Resources and Home Learning' . OUPSA_CATS_HIERARCHY_DIVIDER  . OUPSA_code_value( 'OUPSA_CODES_MATERIAL_GROUP_2', $material_group_2 );

      return '';
    }
  endif;

  if ( !function_exists('OUPSA_XML_cats') ) :
    function OUPSA_XML_cats( $division = '', $DChain_spec_status = '', $material_group_1 = '',  $material_group_2 = '', $material_group_3 = '', $language = '', $product_hierarchy_code = '',  $material_group_4 = '') {
      // Usage: [ OUPSA_XML_cats( {qlikview_product[1]/product[1]/Division[1]}, {qlikview_product[1]/product[1]/DChain-spec_status[1]}, {qlikview_product[1]/product[1]/Material_group_1[1]}, {qlikview_product[1]/product[1]/Material_group_2[1]}, {qlikview_product[1]/product[1]/Material_group_3[1]}, {qlikview_product[1]/product[1]/Languages[1]}, {qlikview_product[1]/product[1]/Product_hierarchy[1]} ), {qlikview_product[1]/product[1]/Material_group_4[1]}   ]
      // Products with Material_group_4 value of  'Featured' or 'NCF', gets mapped to the "hp_featured" category.
      // A product can belong to ("Schools", "Higher Education", "TVET" or "Dictionaries and Thesauruses") AND "Resources and Home Learning"

      $product_data =  get_defined_vars();
      $cats_arr = [];
      $tier1_cat = OUPSA_tier1_cat( $division,  $DChain_spec_status);

      switch ($tier1_cat):

        case (OUPSA_MAIN_CATS['SCHOOL']):
          //$material_group_3 -> subject (tier 2 cat)
          //$material_group_1 -> education level  (tier 3 cat)
          $cats_string =  $tier1_cat;

          //Cater for the fact to $material_group_1 codes for 'A10', 'A12', 'AB' have multiple corresponding levels
          if ( array_key_exists( $material_group_1, OUPSA_CODES_MATERIAL_GROUP_1 ) )
            foreach( (array) OUPSA_CODES_MATERIAL_GROUP_1[ $material_group_1  ] as $school_edulevel_label )  :
              $cats_string =  $tier1_cat;
              $school_cats_arr = OUPSA_CAT_MAP_SCHOOL[ $material_group_3 ] ?? [];
              if ( empty( $school_cats_arr ) ):
                $cats_arr[] = $cats_string;
                break;
              endif;

              $cats_string .= OUPSA_CATS_DIVIDER . OUPSA_code_value( 'OUPSA_SCHOOL_SUBJECTS', $material_group_3 );
              if ( empty(  OUPSA_CAT_MAP_SCHOOL[ $material_group_3 ][ $material_group_1 ]  ) ):
                $cats_arr[] = $cats_string;
                break;
              endif;

              if ( $material_group_3 == 'LAL') :
                //Because freaking exceptions!
                if ( $material_group_1 == 'A12' )
                  $school_edulevel_label =  'Senior Phase';
                if ( $material_group_1 == 'AB' )
                  $school_edulevel_label =   'FET Phase';
              endif;

              $cats_string .= OUPSA_CATS_DIVIDER  .  $school_edulevel_label;
              if ( !in_array(  $language, OUPSA_CAT_MAP_SCHOOL[ $material_group_3 ][ $material_group_1 ] ) ):
                $cats_arr[] = $cats_string;
                break;
              endif;

              $cats_string .= OUPSA_CATS_DIVIDER . OUPSA_code_value( 'OUPSA_CODES_LANGUAGES',  $language );
              $cats_arr[] = $cats_string;
            endforeach;

          break;

        case ( OUPSA_MAIN_CATS['HE'] ):
          $cats_string =  $tier1_cat;
          $cats_string .= OUPSA_CATS_DIVIDER . OUPSA_code_value( 'OUPSA_CODES_MG3_HE', $material_group_3 ) ?? '';
          $cats_arr[] = $cats_string;
          break;

        case ( OUPSA_MAIN_CATS['TVET'] ):
          $cats_string =  $tier1_cat;
          foreach ( OUPSA_CAT_TVET_LEVELS as $main_subject => $main_subjects_array ):
            if ( array_key_exists($material_group_3, $main_subjects_array ) ):
              $sub_subject = $main_subjects_array[ $material_group_3 ];
              $cats_string .= OUPSA_CATS_DIVIDER .  $main_subject;
              $cats_string .= OUPSA_CATS_DIVIDER . $sub_subject;
              if ( !empty($material_group_1) )
                $cats_string .= OUPSA_CATS_DIVIDER .  OUPSA_code_value( 'OUPSA_CODES_MATERIAL_GROUP_1', $material_group_1 );
              break;
            endif;
          endforeach;

          $cats_arr[] = $cats_string;
          break;

        case ( OUPSA_MAIN_CATS['DICT'] ):
          $cats_string =  $tier1_cat;
          if ( !empty( $product_hierarchy_code ) )
            if (!empty( OUPSA_CATS_DICT_THES[ $product_hierarchy_code ] )):
              $cats_string .= OUPSA_CATS_DIVIDER .  OUPSA_CATS_DICT_THES[ $product_hierarchy_code ]['LEVEL_2'] ;
              $cats_string .= OUPSA_CATS_DIVIDER .  OUPSA_CATS_DICT_THES[ $product_hierarchy_code ]['LEVEL_3'] ;
            else:
              $cats_string = '';
            endif;
          if (! empty($cats_string))
            $cats_arr[] = $cats_string;
          break;

      endswitch;

      if (OUPSA_has_resource_cat( $material_group_2 ))
        $cats_arr[] = OUPSA_resource_cat( $material_group_2 );

      $all_categories_string = '';
      foreach ($cats_arr as $categories_hierarchy_string):
        if ( !empty($categories_hierarchy_string ) ):
          if ( !empty( $all_categories_string ) )
            $all_categories_string .=  OUPSA_CATS_GROUPS_DIVIDER;
          $all_categories_string .= $categories_hierarchy_string;
        endif;
      endforeach;

      if ( empty($all_categories_string) )
        $all_categories_string = "Other";

      if ( !empty ( $material_group_4 ) 
            && (strtolower( trim( $material_group_4 ) ) == 'featured') 
            || (strtolower( trim( $material_group_4 ) ) == 'ncf') )
          $all_categories_string .=  OUPSA_CATS_GROUPS_DIVIDER . 'Featured';

      return $all_categories_string;

    }
  endif;

  if ( !function_exists('OUPSA_XML_remove_none') ) :
    function OUPSA_XML_remove_none( $input ) {
      if (  empty($input) || strtoupper( $input ) == 'NONE' )
        return '';
      return $input;
    }
  endif;  //function_exists('OUPSA_XML_remove_none')

  if ( !function_exists('OUPSA_XML_format_pubdate') ) :
     function OUPSA_XML_format_pubdate( $input ) {

       if ( !is_string($input) || empty($input)  )
         return $input;

       $date = DateTime::createFromFormat( 'Ymd', $input );
       if ( empty($date) )
         return $input;

       return $date->format( 'd M Y' );
    }
  endif;  //function_exists('OUPSA_XML_format_pubdate')


  if ( !function_exists('OUPSA_XML_content') ) :
    function OUPSA_XML_content( $input ) : string {
      if ( empty( $input ) || $input == '<div class="star-toc-entry"></div>')
        return '';
      return '<div class="content-wrapper"><h3 class="content-title">Content</h3>' . $input . '</div>';
    }

  endif; //function_exists('OUPSA_XML_content')

  if ( !function_exists('OUPSA_sanitise') ) :
    function OUPSA_sanitise( $input ) : string {

      // Decode HTML entities twice (handles &amp;#197;&amp;#161;)
      $output = html_entity_decode( $input, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
      $output = html_entity_decode( $output, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

      // Fix garbled UTF-8 sequences caused by mis-decoded bytes
      $output = mb_convert_encoding( $output, 'UTF-8', 'UTF-8');

      // Apply a small character map for remaining known garbles for most commons South African diaretics
      $char_map = [
        'Å¡' => 'š',
        'Å¡o' => 'šo',
        'Å¡i' => 'ši',
        'Å¡e' => 'še',
        'Å¡a' => 'ša',
        'Å¡h' => 'šh',
        'Ãª' => 'ê',
        'Ã¨' => 'è',
        'Ã©' => 'é',
        'Ã¢' => 'â',
        'Ã¤' => 'ä',
        'Ã¥' => 'å',
        'Ã¨' => 'è',
        'Ã©' => 'é',
        'Ã«' => 'ë',
        'Ã¢' => 'â',
        'Ã¤' => 'ä',
        'Ã¯' => 'ï',
        'Ã¶' => 'ö',
        'Ã¼' => 'ü',
        'Ã±' => 'ñ',
        'ÃŸ' => 'ß',
        'â€™' => '’',
        'â€“' => '–',
        'â€”' => '—',
        'â€œ' => '“',
        'â€' => '”',
        'â€˜' => '‘',
        'â€¦' => '…',
      ];
      $output = strtr( $output, $char_map );

      $output = wp_kses( $output, [
          'i'      => [],
          'b'      => [],
          'em'     => [],
          'strong' => [],
          'u'      => [],
          'br'     => [],
      ]);

      return trim( $output );
  }
  endif; //function_exists('OUPSA_sanitise')

  if ( !function_exists('OUPSA_XML_features') ) :
    function OUPSA_XML_features( $input ) : string {
//      ["The first comprehensive study of the composer's life and works to appear in nearly a century",
//        'Dispels key aspects of the Schumann "myth" such as the waning of creative powers in the composer\'s last years and his inability to handle larger musical forms',
//        "Draws extensively on Schumann's writings, and nineteenth-century critiques of Schumann's music"
//        "Gives attention to less well-known portions of Schumann's output including dramatic music and large works for chorus and orchestra"
//       ]
      if ( empty( $input ) )
          return '';
      
      $input = str_replace(["{'feature': ", "}"], '', $input);
      $input = trim($input, '[]');
        
      // Split the string into an array, taking care of quoted strings
      $pattern = '/, (?=(?:[^\'"]|\'[^\']*\'|"[^"]*")*$)/';
      $parts = preg_split($pattern, $input);

      // Remove surrounding quotes and unescape inner quotes
      $input_array = array_map(function($item) {
        $item = trim($item, ' "\'');
        return stripslashes($item);
      }, $parts);

      $features = '<div class="features-wrapper"><h3 class="features-title">Features</h3>';
      $feature_type =  (count( $input_array ) > 1) ? 'ul' : 'div';

      if ( $feature_type == 'ul' )
        $features .= '<ul class="features-list">';
      else
        $features .= '<div class="features">';

      foreach ($input_array as $item) :
        $item = esc_html(  $item );
        $item = trim( $item, "" );
        $item = trim( $item,  '", “,‘' );

        if ($feature_type == 'ul')
          $features .= '<li>' . $item . '</li>';
        else
          $features .= $item;

      endforeach;

      if ($feature_type == 'ul')
        $features .= '</ul>';
      else
        $features .= '</div>';

      $features .= '</div>';

      return $features;
    }
  endif; //function_exists('OUPSA_XML_features')

  if ( !function_exists('OUPSA_is_ebook') ):
    function OUPSA_is_ebook( $MPG ) : bool {
      return  $MPG === OUPSA_MPG_EBOOK ;
    }
  endif;

  if ( !function_exists('OUPSA_XML_virtual_product_check') ) :
    function OUPSA_XML_virtual_product_check( $input ) : string {
      //Virtual Product: <MPG>EP</MPG>
      //Virtual products trigger on Snapplify Voucher creation on purchase
      return OUPSA_is_ebook( $input ) ? "yes" : "no";
    }
  endif;

  if ( !function_exists('OUPSA_XML_manage_stock') ) :
    function OUPSA_XML_manage_stock( $input ) : string {
      //Virtual Product: <MPG>EP</MPG>
      //Virtual products trigger on Snapplify Voucher creation on purchase

      return !OUPSA_XML_virtual_product_check( $input ) ? "yes" : "no";
    }
  endif;

  if ( !function_exists('OUPSA_XML_stock_status') ) :
    function OUPSA_XML_stock_status( $stock_available, $MPG ) : string {
      //Virtual Product: <MPG>EP</MPG>
      // Return 'instock' || 'outofstock' || 'onbackorder'
      return  ( OUPSA_is_ebook( $MPG ) || (int) $stock_available > 0) ? 'instock' : 'outofstock';
    }
  endif;

  if ( !function_exists('OUPSA_XML_ACF_ebook') ) :
    function OUPSA_XML_ACF_ebook( $input ) : string {
      //Virtual Product: <MPG>EP</MPG>
      return  OUPSA_is_ebook( $input ) ? 'Ebook' : '';
    }
  endif;

    add_action('pmxi_before_xml_import', 'OUPSA_get_featured_product_ids', 10, 1);

    function OUPSA_get_featured_product_ids($import_id) {
        $keep_categories_json = get_option( 'oxford-import-keep-cats', '[]' );
        $keep_categories_arr = json_decode( $keep_categories_json, true );
        if ( ! empty( $keep_categories_arr ) ) {

            $category_ids = array_keys( $keep_categories_arr ); // Get term IDs from the saved array
            $product_to_category_map = [];

            foreach ( $category_ids as $category_id ) {
                // Query products for each category
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => -1,
                    'fields'         => 'ids',
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'term_id',
                            'terms'    => $category_id,
                            'operator' => 'IN',
                        ),
                    ),
                );

                $query = new WP_Query( $args );
                $product_ids = $query->posts;

                // Map each product to the category
                foreach ( $product_ids as $product_id ) {
                    if ( ! isset( $product_to_category_map[ $product_id ] ) ) {
                        $product_to_category_map[ $product_id ] = [];
                    }
                    $product_to_category_map[ $product_id ][] = $category_id;
                }
            }

            update_option('oxford_product_category_map', $product_to_category_map);
        }
    }

    add_action('pmxi_after_xml_import', 'OUPSA_reassign_featured_categories', 11, 1);

    function OUPSA_reassign_featured_categories($import_id) {
        $product_to_category_map = get_option( 'oxford_product_category_map', [] );

        if ( ! empty( $product_to_category_map ) ) {
            foreach ( $product_to_category_map as $product_id => $category_ids ) {
                wp_set_object_terms( $product_id, $category_ids, 'product_cat' );
            }
        }

    }

    add_action('pmxi_saved_post', 'OUPSA_update_last_import_timestamp', 10, 3);
    function OUPSA_update_last_import_timestamp(  $post_id = null, $data = null, $is_update = null ) {
        $data = json_decode(json_encode((array) $data), 1);
        update_post_meta($post_id, 'product_xml_timestamp', $data['timestamp']);
    }


    add_action( 'add_meta_boxes', 'OUPSA_display_feed_update_metabox' );
    function OUPSA_display_feed_update_metabox() {
        add_meta_box(
            'oup_product_xml_timestamp',
            __( 'Product Feed Last Updated', 'OUPSA-product-feed' ),
            'OUPSA_display_product_xml_timestamp_field',
            'product',
            'side',
            'high'
        );
    }

    function OUPSA_display_product_xml_timestamp_field( $post ) {
        $timestamp = get_post_meta( $post->ID, 'product_xml_timestamp', true );

        if ( ! empty( $timestamp ) ) {
            $display_time = date_i18n( 'Y-m-d H:i', strtotime( $timestamp ) );
        } else {
            $display_time = __( 'Never updated', 'OUPSA-product-feed' );
        }

        echo '<p><strong>' . esc_html__( 'Product Feed Timestamp:', 'OUPSA-product-feed' ) . '</strong></p>';
        echo '<p>' . esc_html( $display_time ) . '</p>';
    }

    add_filter( 'manage_edit-product_columns', 'OUPSA_add_product_feed_column' );
    function OUPSA_add_product_feed_column( $columns ) {
        $columns['oup_product_feed_last_update'] = __( 'XML Timestamp', 'OUPSA-product-feed' );
        return $columns;
    }

    add_action( 'manage_product_posts_custom_column', 'OUPSA_show_product_feed_column_content', 10, 2 );
    function OUPSA_show_product_feed_column_content( $column, $post_id ) {
        if ( 'oup_product_feed_last_update' === $column ) {
            $product_feed_last_update = get_post_meta( $post_id, 'product_xml_timestamp', true );

            if ( ! empty( $product_feed_last_update ) )
                echo '<em>' . esc_html( date_i18n( 'Y-m-d H:i', strtotime( $product_feed_last_update ) ) ) . '</em>';
             else
                echo '<em>' . esc_html__( '-', 'OUPSA-product-feed' ) . '</em>';

        }
    }

    add_action( 'pmxi_after_xml_import', 'OUPSA_trigger_facetwp_reindex', 10, 1 );

    /**
     * Trigger FacetWP index rebuild after WP All Import completes.
     *
     * @param PMXI_Import_Record $import
     */
    function OUPSA_trigger_facetwp_reindex( $import ) {
        if ( class_exists( 'FacetWP' ) && function_exists( 'FWP' ) ) {

            \OUPSAFEED\Logger::info( 'WP All Import completed - triggering FacetWP reindex' );
            FWP()->indexer->index();
            \OUPSAFEED\Logger::info( 'FacetWP reindexed' );
        }
    }


