<?php
namespace Bitweaver\Plugins;

/**
 * Smarty plugin
 * @package Smarty
 * @subpackage plugins
 */

/**
 * smarty_modifier_menu_visible
 *
 * Whether the current user may see a registered application menu (the top bar's dropdowns). Use it as a condition: {if $menu|menu_visible}.
 *
 * A menu is judged by its package's view permission, p_<package>_view - the permission the package's own pages use to decide whether
 * someone is let in - so the bar and the pages agree. A package that defines no such permission is always shown. This leaves the admin
 * Menus page's choices (switched off, renamed, ordered) alone: they are applied when the menu is registered, and a template combines
 * them with this test.
 *
 * @param array $pMenu a menu hash as registered with BitSystem::registerAppMenu() (it carries 'package_name')
 * @return bool true when the menu should be shown
 */
function smarty_modifier_menu_visible( $pMenu ) {
	global $gBitUser;
	static $defined = null;
	$package = strtolower( (string)( is_array( $pMenu ) ? ( $pMenu['package_name'] ?? '' ) : '' ) );
	if( $package === '' || !method_exists( $gBitUser, 'getRolePermissions' ) ) {
		return true;
	}
	if( $defined === null ) {
		// every permission the active packages define, read once
		$defined = array_keys( $gBitUser->getRolePermissions() );
	}
	$view = 'p_'.$package.'_view';
	return !in_array( $view, $defined, true ) || $gBitUser->hasPermission( $view );
}
