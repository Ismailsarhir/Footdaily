<?php

if(!function_exists('is_wp_home')){
    function is_wp_home(){
        global $wp_query ;
        return is_home() && empty($wp_query->query);
    }
}

function mini_text($text, $max ,$fin= " ...") {
    $text = trim($text);
    $text = str_replace('&nbsp;&raquo;', '"', $text);
    $text = str_replace('&laquo;&nbsp;', '"', $text);
    $text = html_entity_decode($text, ENT_QUOTES, "utf-8");
    $text = trim($text);
    $return = "" ;
    if ($text != "") {
        $words = explode(" ", $text );
        foreach($words as $word) {
            if ( strlen($return . " " . $word) >$max ) {							
                return $return . $fin ;
            }	
            $return .= " " . $word ;
        }
    }
    return $return;
}

function clear_text_for_mata($text){
    $text = strip_tags($text);
    $text = strip_shortcodes($text);
    $text = str_replace(array("\"","'","<br>","</br>","\n"),"", $text);
    return $text;
}
