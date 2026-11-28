<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if( ! class_exists( 'MywpControllerAbstractModule' ) ) {
  return false;
}

if ( ! class_exists( 'MywpControllerModuleSiteRestapi' ) ) :

final class MywpControllerModuleSiteRestapi extends MywpControllerAbstractModule {

  static protected $id = 'site_rest_api';

  public static function mywp_controller_initial_data( $initial_data ) {

    $initial_data['restrict_users'] = '';

    return $initial_data;

  }

  public static function mywp_controller_default_data( $default_data ) {

    $default_data['restrict_users'] = false;

    return $default_data;

  }

  protected static function after_init() {

    if( ! self::is_do_controller() ) {

      return false;

    }

    add_filter( 'rest_request_before_callbacks' , array( __CLASS__ , 'rest_request_before_callbacks' ) , 10 , 3 );

    //add_filter( 'rest_authentication_errors' , array( __CLASS__ , 'restrict_users' ) );

  }

  public static function rest_request_before_callbacks( $response , $handler , $request ) {

    if( ! self::is_do_function( __FUNCTION__ ) ) {

      return $response;

    }

    if( is_wp_error( $response ) ) {

      return $response;

    }

    $route = $request->get_route();

    if( strpos( $route , '/wp/v2/users' ) !== 0 ) {

      return $response;

    }

    if( strpos( $route , '/wp/v2/users/me' ) !== false ) {

      return $response;

    }

    if( strpos( $route , '/application-passwords' ) !== false ) {

      return $response;

    }

    if( current_user_can( 'list_users' ) ) {

      return $response;

    }

    $setting_data = self::get_setting_data();

    if( empty( $setting_data['restrict_users'] ) ) {

      return $response;

    }

    $response = new WP_Error( 'restrict_users' , __( 'No route was found matching the URL and request method.' , 'default' ) , array( 'status' => 404 ) );

    self::after_do_function( __FUNCTION__ );

    return $response;

  }

  /*
  private static function get_rest_route() {

    global $wp;

    $rest_route = '';

    if( isset( $wp->query_vars['rest_route'] ) ) {

      $rest_route = $wp->query_vars['rest_route'];

    }

    return $rest_route;

  }

  public static function restrict_users( $result ) {

    if( ! self::is_do_function( __FUNCTION__ ) ) {

      return $result;

    }

    if( true === $result ) {

      return $result;

    }

    if( is_wp_error( $result ) ) {

      return $result;

    }

    $rest_route = self::get_rest_route();

    if( empty( $rest_route ) ) {

      return $result;

    }

    if( strpos( $rest_route , '/wp/v2/users' ) !== 0 ) {

      return $result;

    }

    if( current_user_can( 'list_users' ) ) {

      return $result;

    }

    $setting_data = self::get_setting_data();

    if( empty( $setting_data['restrict_users'] ) ) {

      return $result;

    }

    $result = new WP_Error( 'restrict_users' , __( 'Sorry, you are not allowed to access user information.' ) , array( 'status' => 403 ) );

    self::after_do_function( __FUNCTION__ );

    return $result;

  }
  */

}

MywpControllerModuleSiteRestapi::init();

endif;
