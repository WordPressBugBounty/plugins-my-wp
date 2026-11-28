<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if( ! class_exists( 'MywpAbstractSettingModule' ) ) {
  return false;
}

if ( ! class_exists( 'MywpSettingScreenDebugRestApi' ) ) :

final class MywpSettingScreenDebugRestApi extends MywpAbstractSettingModule {

  static protected $id = 'debug_rest_api';

  static protected $priority = 140;

  static private $menu = 'debug';

  public static function mywp_setting_screens( $setting_screens ) {

    $setting_screens[ self::$id ] = array(
      'title' => __( 'Rest API' , 'my-wp' ),
      'menu' => self::$menu,
      'use_form' => false,
    );

    return $setting_screens;

  }

  public static function mywp_current_setting_screen_content() {

    $called_text = sprintf( '%s::%s()' , __CLASS__ , __FUNCTION__ );

    $rest_server = rest_get_server();

    $rest_routes = $rest_server->get_routes();

    if( empty( $rest_routes ) ) {

      MywpHelper::error_not_found_message( '$rest_routes' , $called_text );

      return false;

    }

    ?>

    <table class="form-table">
      <thead>
        <tr>
          <td><?php echo esc_html( __( 'Endpoint' , 'my-wp' ) ); ?></td>
          <td><?php echo esc_html( __( 'Handlers' , 'my-wp' ) ); ?></td>
        </tr>
      </thead>
      <tbody>

        <?php foreach( $rest_routes as $rest_route_key => $rest_route_handlers ) : ?>

          <tr>
            <td>
              [<?php echo esc_html( $rest_route_key ); ?>]
            </td>
            <td>
              <ul>
                <?php foreach( $rest_route_handlers as $index => $handler ) : ?>

                  <li>
                    [<?php echo esc_html( $index ); ?>]
                    <br />
                    methods:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['methods'] ) ) : ?>

                      <?php if( is_array( $handler['methods'] ) ) : ?>

                        <?php $value = implode( ',' , array_keys( $handler['methods'] ) ); ?>

                      <?php endif; ?>

                    <?php endif; ?>
                    <?php echo esc_html( $value ); ?>
                    <br />

                    <?php
                    /*
                    accept_json:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['accept_json'] ) ) : ?>

                      <?php $value = $handler['accept_json']; ?>

                    <?php endif; ?>
                    <input type="text" class="large-text" readonly value="<?php echo esc_attr( $value ); ?>" />
                    <br />

                    accept_raw:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['accept_raw'] ) ) : ?>

                      <?php $value = $handler['accept_raw']; ?>

                    <?php endif; ?>
                    <input type="text" class="large-text" readonly value="<?php echo esc_attr( $value ); ?>" />
                    <br />

                    show_in_index:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['show_in_index'] ) ) : ?>

                      <?php $value = $handler['show_in_index']; ?>

                    <?php endif; ?>
                    <input type="text" class="large-text" readonly value="<?php echo esc_attr( $value ); ?>" />
                    <br />

                    args:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['args'] ) ) : ?>

                      <?php if( is_array( $handler['args'] ) ) : ?>

                        <?php $value = print_r( $handler['args'] , true ); ?>

                      <?php endif; ?>

                    <?php endif; ?>
                    <textarea class="large-text" readonly><?php echo esc_textarea( $value ); ?></textarea>
                    <br />
                    */
                    ?>

                    callback:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['callback'] ) ) : ?>

                      <?php if( $handler['callback'] instanceof Closure ) : ?>

                        <?php $value = 'Closure'; ?>

                      <?php elseif( is_string( $handler['callback'] ) ) : ?>

                        <?php $value = $handler['callback']; ?>

                      <?php elseif( is_array( $handler['callback'] ) ) : ?>

                        <?php if( is_object( $handler['callback'][0] ) ) : ?>

                          <?php $value = sprintf( '%s::%s' , get_class( $handler['callback'][0] ) , $handler['callback'][1] ); ?>

                        <?php else : ?>

                          <?php $value = sprintf( '%s::%s' , $handler['callback'][0] , $handler['callback'][1] ); ?>

                        <?php endif; ?>

                      <?php endif; ?>

                    <?php endif; ?>
                    <?php echo esc_html( $value ); ?>
                    <br />

                    permission_callback:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['permission_callback'] ) ) : ?>

                      <?php if( $handler['permission_callback'] instanceof Closure ) : ?>

                        <?php $value = 'Closure'; ?>

                      <?php elseif( is_string( $handler['permission_callback'] ) ) : ?>

                        <?php $value = $handler['permission_callback']; ?>

                      <?php elseif( is_array( $handler['permission_callback'] ) ) : ?>

                        <?php if( is_object( $handler['permission_callback'][0] ) ) : ?>

                          <?php $value = sprintf( '%s::%s' , get_class( $handler['permission_callback'][0] ) , $handler['permission_callback'][1] ); ?>

                        <?php else : ?>

                          <?php $value = sprintf( '%s::%s' , $handler['permission_callback'][0] , $handler['permission_callback'][1] ); ?>

                        <?php endif; ?>

                      <?php endif; ?>

                    <?php endif; ?>
                    <?php echo esc_html( $value ); ?>
                    <br />

                    <?php
                    /*
                    schema:
                    <?php $value = ''; ?>
                    <?php if( ! empty( $handler['schema'] ) ) : ?>

                      <?php if( is_string( $handler['schema'] ) ) : ?>

                        <?php $value = $handler['schema']; ?>

                      <?php elseif( is_array( $handler['schema'] ) ) : ?>

                        <?php if( is_object( $handler['schema'][0] ) ) : ?>

                          <?php $value = sprintf( '%s::%s' , get_class( $handler['schema'][0] ) , $handler['schema'][1] ); ?>

                        <?php else : ?>

                          <?php $value = sprintf( '%s::%s' , $handler['schema'][0] , $handler['schema'][1] ); ?>

                        <?php endif; ?>

                      <?php endif; ?>

                    <?php endif; ?>
                    <input type="text" class="large-text" readonly value="<?php echo esc_attr( $value ); ?>" />
                    */
                    ?>
                  </li>

                <?php endforeach; ?>
              </ul>
            </td>
          </tr>

        <?php endforeach; ?>

      </tbody>
    </table>

    <p>&nbsp;</p>

    <?php

  }

  public static function mywp_current_admin_print_footer_scripts() {

    ?>
    <style>
    .form-table ul {
      margin: 0 auto;
      padding: 0;
    }
    .form-table ul li {
      margin: 0 auto 20px auto;
      padding: 0;
    }
    </style>
    <?php

  }

}

MywpSettingScreenDebugRestApi::init();

endif;
