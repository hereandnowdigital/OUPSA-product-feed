<?php

    namespace OUPSAFEED;

    class Admin {
        public function __construct() {
            $this->register_actions();
            $this->register_filters();
        }

        /**
         * Create an instance of the Admin class.
         *
         * @return static
         */
        public static function create(): static {
            return new static();
        }

        /**
         * Register actions with WordPress.
         *
         * @return void
         */
        private function register_actions(): void {
            add_action('admin_menu', [$this, 'add_options_page']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_styles']);
            add_action( 'wp_ajax_fetch_wc_categories', [$this, 'fetch_wc_categories' ] );
            add_action('admin_init', [$this, 'register_settings']);
        }

        /**
         * Register filters with WordPress.
         *
         * @return void
         */
        private function register_filters() {

        }

        /**
         * Enqueue admin JavaScript files.
         *
         * @return void
         */
        public function enqueue_admin_styles(): void {
            $script_path = OUPSA_PRODUCT_FEED_PATH . 'includes/assets/css/admin.css';
            $script_version = file_exists($script_path) ? filemtime($script_path) : null;
            $script_url = OUPSA_PRODUCT_FEED_URL . 'includes/assets/css/admin.css';

            wp_enqueue_style(
                'oupsa-product-feed-admin',
                $script_url,
                [  ],
                $script_version,
                'all'
            );
        }

        /**
         * Enqueue admin JavaScript files.
         *
         * @return void
         */
        public function enqueue_admin_scripts(): void {
            $script_path = OUPSA_PRODUCT_FEED_PATH . 'includes/assets/js/admin.js';
            $script_version = file_exists($script_path) ? filemtime($script_path) : null;
            $script_url = OUPSA_PRODUCT_FEED_URL . 'includes/assets/js/admin.js';

            wp_enqueue_script(
                'oupsa-product-feed-admin',
                $script_url,
                [ 'jquery', 'jquery-ui-autocomplete' ],
                $script_version,
                true
            );
        }

    /**
    * Register plugin settings.
    *
    * @return void
    */
        public function register_settings(): void {
            register_setting( 'oxford_product_import_settings', 'oxford-import-keep-cats', [
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default' => '[]',
            ] );
            register_setting( 'oxford_product_import_settings', 'OUPSA_productfeed_check_timestamp', [
                'type' => 'boolean',
                'sanitize_callback' => [$this, 'sanitize_checkbox'],
                'default' => false,
            ] );
            add_settings_section(
                'oxford_product_import_main_section',
                __('Oxford Product Import Settings', 'OUPSA-product-feed'),
                null,
                'oxford_product_import_settings',
                [
                        'before_section' => 'Keep products linked to these category when running product imports:',
                        'section_class' => 'oxford_keep_import_cats'
                ]
            );
            add_settings_field(
                'OUPSA_productfeed_check_timestamp',
                __('Check XML timestamp', 'OUPSA-product-feed'),
                [$this, 'render_check_timestamp_field'],
                'oxford_product_import_settings',
                'oxford_product_import_main_section'
            );
        }

        /**
         * Add options page under the WordPress Settings menu.
         *
         * @return void
         */
        public function add_options_page(): void {
            add_menu_page(
                __('Oxford Product Import Settings', 'OUPSA-product-feed'),
                __('Oxford Product Import', 'OUPSA-product-feed'),
                'manage_options',
                'oxford-product-import-settings',
                [$this, 'render_options_page'],
                'dashicons-admin-generic',
                90
            );
        }
        /**
         * Render the checkbox field for XML timestamp checking.
         *
         * @return void
         */
        public function render_check_timestamp_field(): void {
            $check_timestamp = get_option('OUPSA_productfeed_check_timestamp', false);
            ?>
            <fieldset>
                <legend class="screen-reader-text">
                    <span><?php esc_html_e('Check XML timestamp', 'OUPSA-product-feed'); ?></span>
                </legend>
                <label for="OUPSA_productfeed_check_timestamp">
                    <input type="checkbox" id="OUPSA_productfeed_check_timestamp" name="OUPSA_productfeed_check_timestamp" value="1" <?php checked($check_timestamp, true); ?> />
                    <?php esc_html_e('Enable XML timestamp checking', 'OUPSA-product-feed'); ?>
                </label>
                <p class="description">
                    <?php esc_html_e('When enabled, the plugin will check XML feed timestamps and only process products if the XML feed timestamp is more recent than the product\'s last saved timestamp.', 'OUPSA-product-feed'); ?>
                </p>
            </fieldset>
            <?php
        }

        /**
         * Sanitize checkbox value before saving.
         *
         * @param mixed $input The input value to sanitize.
         * @return bool Sanitized boolean value.
         */
        public function sanitize_checkbox($input): bool {
            return filter_var($input, FILTER_VALIDATE_BOOLEAN);
        }

        /**
         * Sanitize category values before saving.
         *
         * @param mixed $input The input value to sanitize.
         * @return array Sanitized array of category IDs.
         */
        public function sanitize_category_values($input): array {
            if (!is_array($input)) {
                return [];
            }
            return array_filter(array_map('intval', $input));
        }

        /**
         * Render the options page for the plugin.
         *
         * @return void
         */
        public function render_options_page_bak(): void {
            ?>
            <div class="wrap">
                <h1><?php esc_html_e('Oxford Product Import Settings', 'OUPSA-product-feed'); ?></h1>
                <form method="post" action="options.php">
                    <?php
                        settings_fields('oxford_product_import_settings');
                        do_settings_sections('oxford_product_import');
                        submit_button('Save');
                    ?>
                </form>
            </div>
            <?php
        }


        public function render_options_page() {
            $saved_categories = get_option( 'oxford-import-keep-cats', '[]' );
            $categories = json_decode( $saved_categories, true );
            $category_ids = array_keys( $categories ); // Get term IDs from the saved array
            $product_to_category_map = get_option( 'oxford_product_category_map', [] );

            ?>
            <div class="wrap">
                <h1><?php esc_html_e( 'Oxford Product Import Settings', 'OUPSA-product-feed' ); ?></h1>
                <form method="post" action="options.php">
                    <?php
                        settings_fields( 'oxford_product_import_settings' ); // Match the registered setting group
                        do_settings_sections( 'oxford_product_import_settings' );
                    ?>
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="oxford-product-categories">
                                    <?php esc_html_e( 'Product Categories to Retain', 'OUPSA-product-feed' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="text" id="oxford-product-categories" class="regular-text" placeholder="<?php esc_attr_e( 'Start typing...', 'OUPSA-product-feed' ); ?>" />
                                <input type="hidden" id="oxford-selected-categories" name="oxford-import-keep-cats" value="<?php echo esc_attr( $saved_categories ); ?>" />
                                <p class="description">
                                    <?php esc_html_e( 'Keep products linked to these categories when running product import.', 'OUPSA-product-feed' ); ?>
                                </p>
                                <ul id="selected-category-list">
                                    <?php
                                        if ( ! empty( $categories ) ) {
                                            foreach ( $categories as $category_id => $category_name ) {
                                                echo '<li data-id="' . esc_attr( $category_id ) . '">';
                                                echo esc_html( $category_name );
                                                echo ' <button type="button" class="remove-category button-link">(delete)</button>';
                                                echo '</li>';
                                            }
                                        }
                                    ?>
                                </ul>
                            </td>
                        </tr>
                    </table>
                    <?php submit_button(); ?>
                </form>
            </div>
            <?php /*
            <details>
                <h4>Products:</h4>
                <summary>
                  <span>Products linked to these categories on the previous import run.</span>
                </summary>
                <ul>
                    <?php
                        if ( ! empty( $product_to_category_map ) ) {
                            foreach ( $product_to_category_map as $product_id => $category_ids ) {
                                $product = wc_get_product( $product_id );


                                echo '<li>' . $product_id . ' - '. $product->get_name()  . ' - '. $product->get_sku() . "(";
                                foreach ( $category_ids as $category_id) {
                                    $term = get_term_by( 'id', $category_id, 'product_cat' );
                                    echo $term->name . ', ';
                                }
                                echo ')<li>';

                            }
                        }
                    ?>
                </ul>
            </details>
                   */?>
            <?php
        }



        function fetch_wc_categories() {
            if ( ! current_user_can( 'manage_options' ) ) {
                wp_send_json_error( 'Unauthorised' );
                return;
            }

            $search_term = isset( $_POST['term'] ) ? sanitize_text_field( $_POST['term'] ) : '';
            $categories = get_terms( [
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
                'name__like' => $search_term,
            ] );

            $results = [];
            foreach ( $categories as $category ) {
                $name_hierarchy = $this->format_get_category_hierarchy( $category );
                $results[] = [
                    'id'    => $category->term_id,
                    'label' => $name_hierarchy,
                ];
            }

            wp_send_json( $results );
        }

        private function format_get_category_hierarchy( $category ): string {
            $ancestors = get_ancestors( $category->term_id, 'product_cat', 'taxonomy' );
            $ancestors = array_reverse( $ancestors ); // Start from the top-level parent

            $hierarchy = [];
            foreach ( $ancestors as $ancestor_id ) {
                $ancestor = get_term( $ancestor_id, 'product_cat' );
                if ( $ancestor && ! is_wp_error( $ancestor ) ) {
                    $hierarchy[] = $ancestor->name;
                }
            }

            $hierarchy[] = $category->name; // Add the current category at the end

            return implode( ' > ', $hierarchy );
        }

    }
