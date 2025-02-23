<?php


class Google_tag_manager
{
	private static $instance;

  public static function get_instance()
  {
      if (is_null(self::$instance)) {
        self::$instance = new self();
      }
      return self::$instance;
  }

  public function __construct()
  {
    if(IS_PROD){
      add_action("wp_head",[$this,"add_script_gtag_to_head"]);
      add_action("wp_head",[$this,"add_script_gtm_to_head"]);
      add_action("init_body",[$this,"add_script_gtm_to_body"]);
    }
  }
  
  function add_script_gtm_to_head(){
    $script_gtm = <<<GTM
      <!-- Google Tag Manager -->
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-T2BQZ8TW');</script>
      <!-- End Google Tag Manager -->
  GTM;
    echo $script_gtm;
  }
  
  function add_script_gtm_to_body(){
    $script_gtm = <<<GTM
      <!-- Google Tag Manager (noscript) -->
      <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T2BQZ8TW"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
      <!-- End Google Tag Manager (noscript) -->
    GTM;
    echo $script_gtm;
  }
  
  function add_script_gtag_to_head(){
    $script_gtm = <<<GTA
      <!-- Google tag (gtag.js) -->
      <script async src="https://www.googletagmanager.com/gtag/js?id=G-4V7WX5YHCX"></script>
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-4V7WX5YHCX');
      </script>
      GTA;
    echo $script_gtm;
  }

}
