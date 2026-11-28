<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if( ! class_exists( 'MywpAbstractSettingModule' ) ) {
  return false;
}

if ( ! class_exists( 'MywpSettingScreenSiteRestapi' ) ) :

final class MywpSettingScreenSiteRestapi extends MywpAbstractSettingModule {

  static protected $id = 'site_rest_api';

  static protected $priority = 110;

  static private $menu = 'site';

  public static function mywp_setting_screens( $setting_screens ) {

    $setting_screens[ self::$id ] = array(
      'title' => __( 'Rest API' , 'my-wp' ),
      'menu' => self::$menu,
      'controller' => 'site_rest_api',
    );

    return $setting_screens;

  }

  public static function mywp_current_setting_screen_content() {

    $setting_data = self::get_setting_data();

    $rest_server = rest_get_server();

    $rest_routes = $rest_server->get_routes();

    $rest_url = rest_url( '/wp/v2/users/' );

    $rest_url2 = rest_url( '/wp/v2/users/' . get_current_user_id() );

    ?>
    <table class="form-table">
      <tbody>
        <tr>
          <th><?php echo esc_html( __( 'Restrict User Data Access' , 'my-wp' ) ); ?></th>
          <td>
            <label>
              <input type="checkbox" name="mywp[data][restrict_users]" class="restrict_users" value="1" <?php checked( $setting_data['restrict_users'] , true ); ?> />
              <?php echo esc_html( __( 'Restrict' , 'my-wp' ) ); ?>
            </label>
            &nbsp;
            <?php if( isset( $rest_routes['/wp/v2/users'] ) ) : ?>

              <a target="_blank" href="<?php echo esc_url( $rest_url ); ?>">
                <?php echo esc_html( '/wp/v2/users' ); ?>
              </a>

            <?php endif; ?>
            &nbsp;
            <?php if( isset( $rest_routes['/wp/v2/users/(?P<id>[\d]+)'] ) ) : ?>

              <a target="_blank" href="<?php echo esc_url( $rest_url2 ); ?>">
                <?php echo esc_html( '/wp/v2/users/*** user ID ***' ); ?>
              </a>

            <?php endif; ?>
          </td>
        </tr>
      </tbody>
    </table>
    <p>&nbsp;</p>
    <?php

  }

  public static function mywp_current_setting_post_data_format_update( $formatted_data ) {

    $mywp_model = self::get_model();

    if( empty( $mywp_model ) ) {

      return $formatted_data;

    }

    $new_formatted_data = $mywp_model->get_initial_data();

    $new_formatted_data['advance'] = $formatted_data['advance'];

    if( ! empty( $formatted_data['restrict_users'] ) ) {

      $new_formatted_data['restrict_users'] = true;

    }

    return $new_formatted_data;

  }

}

MywpSettingScreenSiteRestapi::init();

endif;
