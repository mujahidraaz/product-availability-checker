<?php
namespace PAC;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Plugin {

	public static function init() : void {
		if ( is_admin() ) {
			Admin::init();
		}
		Frontend::init();
	}
}
