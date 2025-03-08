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
        $this->accessToken = "EAAZAnJ5hUFCwBO71ZCZCrG6MXZAZB7WCKVWWfitBtZAnbxw5DDaXlnCZADepIZAVRC5qWvElv3EeCUMMZCmnGLvseWXeWx4ucAbUwAKj6oYs3NsUQhnZAlW7pCdmGimosS0f8ZCB6S5GKSwOdXy7myzTWHZBH0MEDKl6tQ8ZC58cpBl1aeKlfPeXRNZCtBvfAwx3MTV1n247jRVu5ZBw1OaVsnbZBAZDZD";   
        $this->appId = "1802269617296428";   
        $this->appSecret = "db28bab9bab6d78701a9969c6c701a59";
   //     $this->init();
    }
}
