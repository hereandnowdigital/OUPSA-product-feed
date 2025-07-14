<?php
  /**
   * Main class for WooCommerce Orders to CSV  plugin
   *
   * @author  Elizabeth Meyer <elizabeth@hereandnowdigital.co.za>
   * @package OUPSA_product_feed
   *
   */

  namespace OUPSAFEED;

  class Plugin {
    public function __construct () {
        $this->load_dependencies();
        $this->register_actions();
        $this->register_filters();
    }

    /**
     * @return static
     */
    public static function create(): static {
      return new static();
    }


    public function load_dependencies(): void {
        Logger::create();

        if ( class_exists( 'WooCommerce' ) )
            Woo::create();

        if ( is_admin() )
            Admin::create();

    }

    /**
     * @return void
     */
    private function register_actions(): void {
    }

    /**
     * @return void
     */
    private function register_filters() {
    }

  }