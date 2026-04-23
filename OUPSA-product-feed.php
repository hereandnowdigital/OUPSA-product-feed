<?php
  /**
   * Plugin Name: OUPSA Product Feed
   * Description: Custom functions and constants for use with OUPSA Product feed import
   * Version: 0.0.13
   * Requires at least: 6.0
   * Tested up to:      6.9
   * Requires PHP: 8.2
   * Author: Private Label
   * Contributors: Elizabeth Meyer <elizabeth@hereandnowdigital.co.za>
   * Text Domain: OUPSA-product-feed
   *
   * @author  Elizabeth Meyer <elizabeth@privatelabel.co.za>
   * @package OUPSA-product-feed
   *
   **/

  /* == Changelog ==
  *
  *  * = 0.0.14 - 20260422
  * * - Update: Updated MG_3 mapping for Higher Education:
  * * - - Add 'PSY' => 'Social Sciences',
  *
  * = 0.0.13 - 20260210
  * * - Update: New MG_4 mapping:
  * * - - CAT is treated the same as YES
  * * - - NCF is treated the same as FEATURED
  *  
  * = 0.0.12 - 20260105
  * * - Feature: Add setting for "Enable XML timestamp checking"
  *
  * = 0.0.11 - 20251030
  * * - Bug fix: Add function OUPSA_sanitise() to sanitise description field
  * * - To use update WPAI import template to all [OUPSA_sanitise(<description_field>)] on the description field
  *
  * = 0.0.10 - 20250715
  * * - Import check: Don't import (create or update) product if qlickview/long_title is empty
  *
  * = 0.0.9 - 20250602
  * * - New MG_4 mapping:
  * * - - "NO" > trash product
  * * - - "YES" > Import and map to categories based on criteria
  * * - - "Featured" > Map to Featured category, as well as other categories based on criteria
  *
  * = 0.0.8 - 20250522
  * * - Add function  OUPSA_trigger_facetwp_reindex(). Trigger FacetWP index rebuild after WP All Import completes.
  *
  * = 0.0.7 - 20250410
  * * - Update products with XML feed timestamp (custom field)
  * * - Only process product import if XML feed timestamp  is more recent than product last XML feed timestamp saved to the product.
  *
  * = 0.0.6 - 20250305
  * * Change label of "More Info" tab to "Resources"
  *
  * = 0.0.5 - 20250223
  * * Add class Woo
  * * Add "More Info" tab to single product if the ACF field "more_info" has content
  *
  * = 0.0.4 - 20250209
  * * Map products with <Material_group_4>Featured</Material_group_4> value to the featured category
  *
  * = 0.0.3 - 20250116
  * * Change the way OUPSA_XML_features() functions parses the <features> node in the product XML file
  * - Remove  "{'feature': " and "}" from feature node string
  *
  * = 0.0.2 - 20250114
  * * Add admin screen to select categories to keep products linked to when running product feed updates
  *
  * = 0.0.1 =
  * * Initial development
  *
  */

  if ( ! defined( 'ABSPATH' ) )
    exit; // Exit if accessed directly.

  if ( ! defined( 'OUPSA_PRODUCT_FEED_PLUGIN' ) )
    define( 'OUPSA_PRODUCT_FEED_PLUGIN', 'OUPSA-product-feed' );

  if ( ! defined( 'OUPSA_PRODUCT_FEED_BASENAME' ) )
    define( 'OUPSA_PRODUCT_FEED_BASENAME', plugin_basename( __FILE__ ) );

  if ( ! defined( 'OUPSA_PRODUCT_FEED_PATH' ) )
    define( 'OUPSA_PRODUCT_FEED_PATH', plugin_dir_path( __FILE__ ) );

    if ( ! defined( 'OUPSA_PRODUCT_FEED_URL' ) )
        define( 'OUPSA_PRODUCT_FEED_URL', plugin_dir_url( __FILE__ ) );

    require_once OUPSA_PRODUCT_FEED_PATH . '/includes/' . 'functions.php';

    add_action('plugins_loaded', 'load_oupsafeed_plugin');
    function load_oupsafeed_plugin() {
        require_once   OUPSA_PRODUCT_FEED_PATH . 'includes/' . 'autoloader.php';
        OUPSAFEED\Plugin::create();
    }
