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
        $this->domain_name = "docti.online";
        $this->author = "Amine";

        $this->default_description = "تقدم لك أحدث النصائح والمعلومات في مجالات الصحة والجمال والعناية بالجسم. اكتشف نصائح طبية، طرق العناية الذاتية، وأحدث الاتجاهات لتحسين حياتك الصحية والجمالية في مكان واحد Docti منصة";
        $this->classification = array(
            'arabic' => array(
                "الصحة العامة", 
                "العناية بالجسم", 
                "الجمال والعناية بالبشرة", 
                "نصائح طبية", 
                "مستحضرات التجميل والمكياج", 
                "أكل صحي", 
                "الأمراض والحماية منها", 
                "التغذية الصحية في رمضان", 
                "مشروبات صحية"
            ),
            'english' => array(
                "General Health", 
                "Body Care", 
                "Beauty and Skin Care", 
                "Medical Tips", 
                "Cosmetics and Makeup", 
                "Healthy Food", 
                "Diseases and Protection", 
                "Healthy Nutrition in Ramadan", 
                "Healthy Drinks"
            ),
            'french' => array(
                "Santé générale", 
                "Soins du corps", 
                "Beauté et soins de la peau", 
                "Conseils médicaux", 
                "Cosmétiques et maquillage", 
                "Nourriture saine", 
                "Maladies et prévention", 
                "Nutrition saine pendant le Ramadan", 
                "Boissons saines"
            )
        );
        
        parent::__construct();
    }
}
