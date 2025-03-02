<?php

class Feed_and_IA_posts
{
    private static $instance;
    private $feeds = array(
        [
            "feed_url" => "https://www.hespress.com/economie/feed",
            "max_pages" => 3,
            "category_slug" => "أخبار",
            "author_slug" => "Mohamed_AI",
            "from_feed" => "hespress.com/economie",
            "run" => "on",
            'get_thumbnail' => true,
            "AI_prompt" => '
                {
                "instructions": {
                    "step_1": "استخدم كلمات جيدة لتحسين محركات البحث (SEO) مع التركيز على الكلمات المفتاحية المناسبة.",
                    "step_2": "قم بتنسيق النص باستخدام وسوم HTML مثل <h2> إلى <h5> للعناوين و <p> للفقرات.",
                    "step_3": "احذف أي جمل تحتوي على روابط إلى مواقع خارجية مثل "hespress" أو أي روابط أخرى."
                },
                "input": {
                    "title": "%%Title%%",
                    "content": "%%Content%%",
                    "description": "%%Description%%"
                },
                "output_format": {
                    "post_title": "عنوان المقال المحسن",
                    "post_description": "وصف المقال المحسن",
                    "post_content": "محتوى المقال المحسن مع وسوم HTML"
                }
                }
            ',
        ]
    );

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}
    
    public function __construct()
    {
        foreach($this->feeds as $key => $feed) {
            if($feed["run"] != "on"){
                continue;
            }

            $cat = get_category_by_slug($feed["category_slug"]);
            if(!empty($cat)){
                $this->feeds[$key]["category_id"] = $cat->term_id;
            }

            $author = get_user_by("slug", $feed["author_slug"]);
            if(!empty($author)){
                $this->feeds[$key]["author_id"] = $author->ID;
            }
        }
        if(!empty($_GET["run_j"])){
            add_action('wp', [$this,'run_rss_import']);
        }
    }


    function run_rss_import() {
        
        foreach($this->feeds as $feed_data) {
            if(isset($feed_data["category_id"]) && isset($feed_data["author_id"])){
                $importer = new RSSFeedImporter($feed_data);
                $importer->import();
            //    sleep(3);           
            }
        }
    }
}



