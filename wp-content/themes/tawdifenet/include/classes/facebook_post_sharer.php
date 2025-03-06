<?php

class Facebook_post_sharer extends Core_facebook_post_sharer
{
    private static $instance;

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}

    public function __construct() {
        $this->pageId = "537463916121267";
        $this->accessToken = "EAAZAnJ5hUFCwBO9aT8SWVXJhvgLVrkJFuWYRmwIoWAK8G7HyMmMZCcxWLTye3iXg3vvi0XwyzU9d6HJLoW7CwXR85WxKcCJRGWvzm4dY4ZBrIiOanuFJZBPAPpZCyHMpXzS1q4Tblr3icxZC9zQexi5hYTLzlBRZAb3apN29Sx11XEPfMZC8IXiCZCUwFyXyZBG4Ksm3pxZAShaDIBzEOoB0KLIXnPB";   
        $this->appId = "1802269617296428";   
        $this->appSecret = "db28bab9bab6d78701a9969c6c701a59";
        $this->init();
    }
}
