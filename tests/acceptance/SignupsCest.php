<?php
/**
 * Tests for core module's signups features.
 *
 * phpcs:disable WordPress.Files, WordPress.NamingConventions, PSR1.Classes.ClassDeclaration.MissingNamespace, HM.Functions.NamespacedFunctions
 */

/**
 * Test core module admin features.
 */
class SignupsCest {

	/**
	 * Test signups management actions.
	 *
	 * @param AcceptanceTester $I Tester
	 *
	 * @return void
	 */
	public function testSitesManagementActions( AcceptanceTester $I ) {
		$I->wantToTest( 'I want to manage my network signups.' );
		$I->loginAsAdmin();

		// Add a new site as subdomain.
		$I->amOnAdminPage( 'network/admin.php?page=signup_edit' );
		$I->fillField( '#user_login', 'signo' );
		$I->fillField( '#user_email', 'signo@know.where' );
		$I->click( 'Add Signup' );
		$I->waitForText( 'Added signo@know.where.' );

		// Activate the signup.
		$I->moveMouseOver( '#the-list tr' );
		$I->seeLink( 'Activate' );
		$I->click( 'Activate' );
		$I->waitForText( 'Activated signo@know.where.' );

		// Update user password to try login.
		$I->amOnAdminPage( '/network/users.php' );
		$I->click( 'signo' );
		$I->click( 'Set New Password' );
		$pass = $I->grabValueFrom( '#pass1' );
		$I->click( 'Update User' );
		$I->waitForText( 'User updated.' );

		// Login with that user.
		$I->amOnPage( '/wp-login.php?action=logout' );
		// Target the confirmation link, not the admin bar's hidden Log Out link.
		$I->waitForElementVisible( '#error-page a[href*="action=logout"]' );
		$I->click( '#error-page a[href*="action=logout"]' );

		// Log in manually rather than with loginAs(), which checks for the login cookie straight
		// after submitting and retries if it isn't set yet. A slow response makes that retry
		// collide with the original login and time out (lucatume/wp-browser#826).
		$I->amOnPage( '/wp-login.php' );
		$I->waitForElement( '#user_login' );
		// WordPress focuses the username field after a short delay; typing before that can land in the wrong field.
		$I->waitForJS( "return document.activeElement && document.activeElement.id === 'user_login';", 10 );
		$I->fillField( '#user_login', 'signo' );
		$I->fillField( '#user_pass', $pass );
		$I->click( '#wp-submit' );
		$I->waitForElement( '#wpadminbar', 20 );
	}
}
