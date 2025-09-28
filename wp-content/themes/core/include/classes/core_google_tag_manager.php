<?php


class Core_google_tag_manager
{
  protected $gtm_id;
  protected $gtag_id;

  public function __construct()
  {
    if(IS_PROD && !is_admin()){
      add_action('wp_head',[$this,'add_script_gtag_to_head']);
      add_action('wp_head',[$this,'add_script_gtm_to_head']);
      add_action('init_body',[$this,'add_script_gtm_to_body']);
      remove_filter( 'cmplz_known_script_tags', 'cmplz_wp_google_analytics_script' );

    }
  }
  
  function add_script_gtm_to_head(){
    $gtm_id = $this->gtm_id;
    if(!empty($gtm_id)){
      $script_gtm = <<<GTM
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','$gtm_id');</script>
        <!-- End Google Tag Manager -->
      GTM;
      echo $script_gtm;

    }
  }
  
  function add_script_gtm_to_body(){
    $gtm_id = $this->gtm_id;
    if(!empty($gtm_id)){
      $script_gtm = <<<GTM
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=$gtm_id"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
      GTM;
      echo $script_gtm;
    }
  }
  
  function add_script_gtag_to_head(){
    $gtag_id = $this->gtag_id;
    if(!empty($gtag_id)){
      $script_gtm = <<<GTA
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=$gtag_id"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', '$gtag_id');
        </script>
      GTA;
      echo $script_gtm;
    }
  }

}
