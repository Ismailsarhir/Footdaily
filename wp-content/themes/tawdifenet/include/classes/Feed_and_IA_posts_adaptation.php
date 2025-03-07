<?php

class Feed_and_IA_posts
{
    private static $instance;
    private $feeds = array(
        [
            "feed_url" => "https://www.hespress.com/economie/feed",
            "max_pages" => 3,
            'post_type' => "news",
            "category_slug" => "أخبار",
            "author_slug" => "Mohamed_AI",
            "from_feed" => "hespress.com/economie",
            "run" => "on",
            'get_thumbnail' => true,
            "AI_prompt" => [],
            "AI_prompt_" => '
                    Rewrite the input text while preserving all key information and meaning. Focus on clarity, readability, and coherence without altering the original intent or critical details. Use formal Arabic and ensure logical flow. \n
                    Input Text: \n
                    {%%original_text%%} \n

                    Output Requirements: \n
                    1. The transformed text should maintain the original article s critical information and meaning. \n
                    2. Use formal and clear Arabic language. \n
                    3. Ensure logical flow and coherence in the transformed text. \n
                    4. Do not add, remove, or alter any critical facts or details. \n
                    5. The transformed text should be well-structured with appropriate paragraphing. \n
                    6. Do not include any notes, summaries, or comments about the response. \n

                    End of Prompt \n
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
        if(!empty($_GET["run_j"]) && $_GET["run_j"] == "16"){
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



