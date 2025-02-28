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
<<<<<<< HEAD
    {   
        // title / desc
        add_filter('wp_title_rss', array($this, 'remove_date_from_wp_title_rss'));
        add_filter('wpseo_metadesc', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_og_description', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_opengraph_desc', array($this, 'adapter_content_meta_description'));

        // meta robots
        add_filter('wpseo_robots', array($this, 'custom_meta_robots_for_all_pages'));

        // next and previous
        add_filter("wpseo_disable_adjacent_rel_links", "__return_false");
        add_filter('wpseo_next_rel_link', '__return_false');
        add_filter('wpseo_prev_rel_link', '__return_false');
        add_filter('wp_head', array($this, 'link_next_prev_for_all_pages'));

        // add rol nofollow all links for articles
        add_filter('the_content', array($this, 'add_rol_nofollow_all_link_in_content'));


        // canonical
        add_filter( 'wpseo_canonical',  array($this,'custom_rewrite_page_canonical_url'), 11);
        add_filter( 'wpseo_opengraph_url',  array($this,'custom_rewrite_page_canonical_url'));
        add_filter('wpseo_canonical', array($this,'fix_wpseo_canonical_url'));

        // images
        add_filter( 'wpseo_opengraph_image',  array($this,'custom_wpseo_image_url'), 11);
        add_filter( 'wpseo_twitter_image',  array($this,'custom_yoast_twitter_image') );

        add_filter('wpseo_locale', array($this,'custom_wpseo_locale'));
        add_filter('wpseo_opengraph_type', array($this,'custom_wpseo_opengraph_type'));
        add_filter('wpseo_twitter_metatags', array($this,'custom_wpseo_twitter_metatags'));


        // job
=======
    {
        $this->site_name = "tawdifenet";
        $this->default_description = "توفر منصة توظيف نت أفضل الفرص في المغرب للباحثين عن عمل وللطلبة الراغبين في الالتحاق بالمدارس والمعاهد. اكتشف وظائف جديدة، وفرص تعليمية، وكل ما تحتاجه لتحقيق أهدافك المهنية والتعليمية في مكان واحد";
        parent::__construct();
>>>>>>> 6df10621d4b12c59202327a5e927ebfe879421a7
        #TODO
        //add_action('wp_head', 'custom_job_posting_schema');

    }

    function fix_wpseo_canonical_url($canonical) {
        return urldecode($canonical);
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
