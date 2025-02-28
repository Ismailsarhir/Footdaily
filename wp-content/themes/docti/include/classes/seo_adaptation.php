<?php

class Seo_adaptation extends Core_seo_adaptation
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
        $this->site_name = "Docti";
        $this->default_description = "تقدم لك أحدث النصائح والمعلومات في مجالات الصحة والجمال والعناية بالجسم. اكتشف نصائح طبية، طرق العناية الذاتية، وأحدث الاتجاهات لتحسين حياتك الصحية والجمالية في مكان واحد Docti منصة";
        parent::__construct();
    }
}
