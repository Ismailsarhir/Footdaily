<?php


class Google_tag_manager extends Core_google_tag_manager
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
    $this->gtm_id = "GTM-PCSZXCGT";
    $this->gtag_id = "G-X03WSRPERY";
    parent::__construct();
  }
  
}
