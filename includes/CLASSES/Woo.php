<?php

    namespace OUPSAFEED;

    class Woo {
        public function __construct() {
            $this->register_actions();
            $this->register_filters();
        }

        /**
         * Create an instance of the Woo class.
         *
         * @return static
         */
        public static function create(): static {
            return new static();
        }

        /**
         * Register WooCommerce actions
         *
         * @return void
         */
        private function register_actions(): void {

        }

        /**
         *  Register WooCommerce filters
         *
         * @return void
         */
        private function register_filters(): void {
            add_filter( 'woocommerce_product_tabs',  [ $this, 'more_info_product_tab' ] );
        }

        public function more_info_product_tab ( $tabs ) {
            global $product;
            if ( ! $product ) return;

            $product_id = $product->get_id();
            $more_info = get_field( 'more_info', $product_id );

            if ( ! empty( trim( wp_strip_all_tags( $more_info ) ) ) )
                $tabs[ 'more_info' ] = [
                    'title' => __( 'Resources', 'OUPSA-product-feed' ),
                    'priority' => 50,
                    'callback' => [ $this, 'more_info_product_tab_content' ]
                ];

            return  $tabs;
        }

        public function more_info_product_tab_content ( ) {
            global $product;
            if ( ! $product ) return;

            $product_id = $product->get_id();
            $more_info = get_field( 'more_info', $product_id );

            echo wp_kses_post( $more_info );
        }

    }
