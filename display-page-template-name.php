<?php
/*
Plugin Name: Display Page Template Name
Plugin URI: https://github.com/maddisondesigns/display-page-template-name
Description: A simple plugin to display the name of the template currently in use for the page/post.
Version: 1.0.1
Author: Anthony Hortin
Author URI: http://maddisondesigns.com
Text Domain: display-page-template-name
License: GPLv2
License URI: http://www.gnu.org/licenses/gpl-2.0.html

This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, see http://www.gnu.org/licenses/gpl-2.0.html.
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class dptn_display_page_template_name {

	const SETTINGS_NAMESPACE = 'display-page-template-name';

	/**
	 * Add the necessary filters & actions to display the Page/Post template name
	 */
	public function __construct() {
		if ( is_admin() ) {
			// Add Filter for adding the page template column on the Posts/Pages screen
			add_filter( 'manage_posts_columns', array( $this, 'dptn_add_template_column' ) );
			add_filter( 'manage_pages_columns', array( $this, 'dptn_add_template_column' ) );

			// Add Action for injecting the page template name on the Posts/Pages screen
			add_action( 'manage_posts_custom_column', array( $this, 'dptn_display_template_name' ), 10, 2 );
			add_action( 'manage_pages_custom_column', array( $this, 'dptn_display_template_name' ), 10, 2 );
		}
	}

	/**
	 * Add Page Template Column to page/post screen
	 */
	public function dptn_add_template_column( $columns ) {
		$columns['page_template'] = 'Page Template';
		return $columns;
	}

	/**
	 * Add Page Template name into column on page/post screen
	 */
	public function dptn_display_template_name( $column, $post_id ) {
		$template_path = "";
		$templates = "";
		$templateName = "";

		if ( $column == 'page_template' ) {
			$template_path = get_post_meta( get_the_ID(), '_wp_page_template', true );
			if( strpos( $template_path, "/" ) !== false ) {
				$template_path = substr( $template_path, strpos( $template_path, "/" ) + 1 );
			}
			$currentTheme = wp_get_theme();
			$templates = $currentTheme->get_page_templates();
			if ( !empty( $template_path ) && $template_path !== "default" ) {
				if ( !array_key_exists( $template_path, $templates) ) {
					$templateName = "";
				} else {
					$templateName = $templates[$template_path];
				}
			} else {
				$templateName = "Default";
			}
			echo esc_html( $templateName );
		}
	}
}

$dptn_display_template_name = new dptn_display_page_template_name();
