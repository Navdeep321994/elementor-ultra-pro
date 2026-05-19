<?php
/**
 * WPML / Polylang integration.
 * Registers widget string groups so translators can localise them.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Register a string for WPML/Polylang translation.
 *
 * @param string $context  e.g. 'CEP Card Widget'
 * @param string $name     e.g. 'Button Text'
 * @param string $value    The default string value
 */
function cep_register_string( $context, $name, $value ) {
    if ( function_exists( 'icl_register_string' ) ) {
        // WPML
        icl_register_string( $context, $name, $value );
    } elseif ( function_exists( 'pll_register_string' ) ) {
        // Polylang
        pll_register_string( $name, $value, $context );
    }
}

/**
 * Translate a string (front-end output).
 *
 * @param string $context
 * @param string $name
 * @param string $value
 * @return string
 */
function cep_translate_string( $context, $name, $value ) {
    if ( function_exists( 'icl_t' ) ) {
        return icl_t( $context, $name, $value );
    }
    if ( function_exists( 'pll__' ) ) {
        return pll__( $value );
    }
    return $value;
}

/**
 * On widgets init, register common strings.
 * Widget-specific strings are registered inside each widget's render().
 */
add_action( 'init', 'cep_register_common_strings', 20 );
function cep_register_common_strings() {
    $strings = [
        'Card Widget'     => [ 'Card Title', 'Card Description', 'Button Text' ],
        'Hero Widget'     => [ 'Badge Text', 'Subtitle' ],
        'Pricing Widget'  => [ 'Plan Name', 'Button Text', 'Description' ],
        'Counter Widget'  => [ 'Label' ],
        'FAQ Widget'      => [ 'Question', 'Answer' ],
        'Tabs Widget'     => [ 'Tab Label' ],
        'Team Widget'     => [ 'Name', 'Role', 'Bio' ],
        'Timeline Widget' => [ 'Title', 'Description' ],
        'Progress Widget' => [ 'Skill Label' ],
    ];
    foreach ( $strings as $context => $names ) {
        foreach ( $names as $name ) {
            cep_register_string( 'Elementor Ultra Pro – ' . $context, $name, '' );
        }
    }
}

/**
 * Filter Elementor widget settings for WPML language switcher compatibility.
 */
add_filter( 'elementor/frontend/the_content', function( $content ) {
    return $content;
} );
