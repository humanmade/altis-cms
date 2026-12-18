<?php
/**
 * Test the admin bar greeting replacement.
 *
 * phpcs:disable WordPress.Files, HM.Files, HM.Functions.NamespacedFunctions, WordPress.NamingConventions
 */

namespace Branding;

use WP_Admin_Bar;

use function Altis\CMS\Branding\remove_howdy_greeting;

/**
 * Test the admin bar greeting replacement.
 */
class RemoveHowdyGreetingTest extends \Codeception\TestCase\WPTestCase {
	/**
	 * Tester
	 *
	 * @var \IntegrationTester
	 */
	protected $tester;

	/**
	 * The account nodes greet the user with "Welcome", never "Howdy".
	 */
	public function testAdminBarHasNoHowdy() {
		require_once ABSPATH . WPINC . '/class-wp-admin-bar.php';

		wp_set_current_user( self::factory()->user->create( [ 'role' => 'administrator' ] ) );

		$wp_admin_bar = new WP_Admin_Bar();
		wp_admin_bar_my_account_menu( $wp_admin_bar );
		wp_admin_bar_my_account_item( $wp_admin_bar );
		remove_howdy_greeting( $wp_admin_bar );

		$my_account = $wp_admin_bar->get_node( 'my-account' );
		$user_info = $wp_admin_bar->get_node( 'user-info' );
		$this->assertNotNull( $my_account, 'Admin bar node my-account is missing.' );
		$this->assertNotNull( $user_info, 'Admin bar node user-info is missing.' );

		// WP 7.2 shows only the display name in my-account; the greeting is in user-info.
		$this->assertStringNotContainsString( 'Howdy', $my_account->title );
		$this->assertStringNotContainsString( 'Howdy', $user_info->title );
		$this->assertStringContainsString( 'Welcome,', $user_info->title );
	}
}
