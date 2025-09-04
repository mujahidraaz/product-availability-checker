<?php
namespace PAC;

if ( ! defined('ABSPATH') ) { exit; }

class Helpers {

    public static function get_rules()
    {
        $rules = get_option( 'pac_zip_rules', array() );
        if( ! is_array($rules) ) $rules = array();
        return $rules;
    }

    public static function save_rules( array $rules ) 
    {
        update_option( 'pac_zip_rules', $rules );
    }

    public static function sanitize_zip( $zip )
    {
        $zip = sanitize_text_field( wp_strip_all_tags( (string) $zip ) );
        $zip = strtoupper( preg_replace('/\s+/', '', $zip ) );

        if( ! preg_match('/^[A-Z0-9-]{3,10}$/', $zip) ) 
            return '';

        return $zip;
    }

    public static function sanitize_status( $status ) 
    {
        $status = strtolower( sanitize_text_field( $status ) );
        if( ! in_array( $status, ['available','unavailable'], true ) ) 
            $status = 'unavailable';
        return $status;
    }

    public static function get_rule( string $zip ) 
    {
        $rules = self::get_rules();
        $zip   = self::sanitize_zip( $zip );
        if( isset($rules[$zip]) ) return $rules[$zip];
        return null;
    }

}
