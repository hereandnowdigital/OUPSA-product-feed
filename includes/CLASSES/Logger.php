<?php

  namespace OUPSAFEED;

  // Exit if accessed directly.
  if ( ! defined( 'ABSPATH' ) )
    exit;

  if (  class_exists( '\OUPSAFEED\Logger') )
    return;

  class Logger {

  /**
   * Create an instance of the Logger class.
   *
   * @return static
   */
  public static function create(): static {
      return new static();
  }

    private static $log_name = 'oupsa-feed';

    private static function format_message ( mixed $message ) {
      if ( is_array( $message ) )
        $formatted_message = json_encode( $message );
      elseif ( is_wp_error( $message ) )
        $formatted_message = $message->get_error_message();
      else
        $formatted_message = $message;
      return $formatted_message;
    }

    public static function log ( mixed $message, string $prepend = '' ): void {
      $prepend = $prepend ? trim( $prepend ) . ' ' : '';
      wc_get_logger()->debug(
        $prepend .
        self::format_message( $message ),
        [ 'source' => self::$log_name ]
      );
    }

    public static function info( mixed $message, string $prepend = ''): void {
      $prepend = $prepend ? trim( $prepend ) . ' ' : '';
      wc_get_logger()->info(
        $prepend .
        self::format_message( $message ),
        [ 'source' => self::$log_name ]
      );
    }

    public static function error( mixed $message, string $prepend = ''): void {
      $prepend = $prepend ? trim( $prepend ) . ' ' : '';
      wc_get_logger()->error(
        $prepend .
        self::format_message( $message ),
        [ 'source' => self::$log_name ]
      );
    }

    public static function log_voucher( array $voucher_data) {
      wc_get_logger()->info(
        date('Y-m-d H:i:s') . ' - ' . json_encode($voucher_data),
        [ 'source' => self::$voucher_log ]
      );
    }

  }
