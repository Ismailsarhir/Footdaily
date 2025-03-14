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
        $this->site_name = "sport";
        $this->domain_name = "sport.online";
        
        $this->default_description = "تابع آخر الأخبار الرياضية، التحليلات الحصرية، ونتائج المباريات لحظة بلحظة. اكتشف تقارير مفصلة عن البطولات العالمية، وأخبار الأندية واللاعبين، وكل ما يخص عالم الرياضة في مكان واحد";
        parent::__construct();
    }
}
