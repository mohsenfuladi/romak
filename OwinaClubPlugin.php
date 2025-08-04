<?php
/**
 * Plugin Name: Owina Club Plugin
 * Description: A basic WordPress plugin for a customer loyalty club system.
 * Version: 1.0
 * Author: Your Name
 * Author URI: http://yourwebsite.com
 * License: GPL2
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Your plugin code starts here

function owina_club_init() {
    // Initialization code for the plugin
}
add_action( 'init', 'owina_club_init' );

?>