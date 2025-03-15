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
        $this->site_name = "tawdifenet";
        $this->domain_name = "tawdife.net";
        $this->default_description = "توفر منصة توظيف نت أفضل الفرص في المغرب للباحثين عن عمل وللطلبة الراغبين في الالتحاق بالمدارس والمعاهد. اكتشف وظائف جديدة، وفرص تعليمية، وكل ما تحتاجه لتحقيق أهدافك المهنية والتعليمية في مكان واحد";
        $this->author = "Sanaa";
        $this->classification = array(
            'arabic' => array(
                "قطاع حكومي", 
                "قطاع خاص", 
                "وظائف دولية", 
                "الوظائف عن بُعد", 
                "أخبار", 
                "توجيه", 
            ),
            'english' => array(
                "Government Sector", 
                "Private Sector", 
                "International Jobs", 
                "Remote Jobs", 
                "News", 
                "Guidance", 
            ),
            'french' => array(
                "Secteur public", 
                "Secteur privé", 
                "Emplois internationaux", 
                "Emplois à distance", 
                "Actualités", 
                "Orientation", 
                "ANAPEC"
            )
        );
        parent::__construct();
        #TODO
        //add_action('wp_head', 'custom_job_posting_schema');

    }

    function custom_job_posting_schema() {
        if (is_singular('jobs')) {
            $job_title = get_the_title();
            $company_name = 'الحكومة المغربية';
            $job_location = 'المغرب';
            
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'JobPosting',
                'title' => $job_title,
                'hiringOrganization' => array(
                    '@type' => 'Organization',
                    'name' => $company_name,
                ),
                'jobLocation' => array(
                    '@type' => 'Place',
                    'address' => array(
                        '@type' => 'PostalAddress',
                        'addressLocality' => $job_location,
                    ),
                ),
            );
            echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
        }
    }
    
}
