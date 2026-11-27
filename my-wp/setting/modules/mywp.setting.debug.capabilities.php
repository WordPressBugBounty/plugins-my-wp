<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if( ! class_exists( 'MywpAbstractSettingModule' ) ) {
  return false;
}

if ( ! class_exists( 'MywpSettingScreenDebugCapabilities' ) ) :

final class MywpSettingScreenDebugCapabilities extends MywpAbstractSettingModule {

  static protected $id = 'debug_capabilities';

  static protected $priority = 110;

  static private $menu = 'debug';

  public static function mywp_setting_screens( $setting_screens ) {

    $setting_screens[ self::$id ] = array(
      'title' => __( 'Capabilities' , 'default' ),
      'menu' => self::$menu,
      'use_form' => false,
    );

    return $setting_screens;

  }

  public static function mywp_current_setting_screen_content() {

    $called_text = sprintf( '%s::%s()' , __CLASS__ , __FUNCTION__ );

    $user_roles = MywpApi::get_all_user_roles();

    if( empty( $user_roles ) ) {

      MywpHelper::error_not_found_message( '$user_roles' , $called_text );

      return false;

    }

    ?>
    <p><?php echo esc_html( __( 'Count' , 'my-wp' ) ); ?>: <?php echo count( $user_roles ); ?></p>

    <table class="form-table">
      <thead>
        <tr>
          <th><?php echo esc_html( __( 'User Roles' , 'default' ) ); ?></th>
          <td><?php echo esc_html( __( 'Capabilities' , 'default' ) ); ?></td>
        </tr>
      </thead>
      <tbody>
        <?php foreach( $user_roles as $user_role_name => $user_role ) : ?>

          <tr>
            <th>
              [<?php echo esc_html( $user_role_name ); ?>]<br />
              <?php echo esc_html( $user_role['label'] ); ?>
            </th>
            <td>
              <textarea readonly="readonly" class="large-text" style="height: 200px;"><?php echo esc_textarea( print_r( $user_role['capabilities'] , true ) ); ?></textarea>
            </td>
          </tr>

        <?php endforeach; ?>
      </tbody>
    </table>
    <p>&nbsp;</p>
    <?php

  }

}

MywpSettingScreenDebugCapabilities::init();

endif;
