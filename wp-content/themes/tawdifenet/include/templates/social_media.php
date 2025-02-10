<?php 

$social_media = ['facebook','instagram','linkedin','twitter','whatsapp','youtube','telegram','paypal'];

$social_media_content = '<div class="social-media-links col-xs-12">';
$social_media_content .= '<ul class="list-inline">';

foreach ($social_media as $sm_key) {
    $sm_url = get_option($sm_key);
    if(!empty($sm_url)){
        $social_media_content .= '<li class="social-media-link list-inline-item '.$sm_key.'">';
        $social_media_content .= '<a  href="'.$sm_url.'" rel="nofollow" target="_blank" title="tawdifenet '.$sm_key.'">'.$sm_key.'</a></li>';
    }
}

$social_media_content .= '</ul></div>';
echo  $social_media_content;