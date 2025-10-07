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
        $this->site_name = "Footdaily";
        $this->domain_name = "footdaily.com";
        $this->author = "X one";

        $this->default_description = "Follow the latest sports news, live matches, instant results, and team and player analysis. A comprehensive platform for sports fans covering football, tournaments, and real-time statistics.";
        $this->classification = array(
            'arabic' => array(
                "الأخبار الرياضية",
                "المباريات المباشرة",
                "نتائج المباريات",
                "الدوريات والبطولات",
                "إحصائيات الفرق واللاعبين",
                "مقابلات وتحليلات",
                "انتقالات اللاعبين",
                "الفيديوهات والملخصات",
                "جدول المباريات"
            ),
            'english' => array(
                "Sports News",
                "Live Matches",
                "Match Results",
                "Leagues and Tournaments",
                "Team and Player Statistics",
                "Interviews and Analysis",
                "Player Transfers",
                "Videos and Highlights",
                "Match Schedule"
            ),
            'french' => array(
                "Actualités sportives",
                "Matchs en direct",
                "Résultats des matchs",
                "Ligues et tournois",
                "Statistiques des équipes et joueurs",
                "Interviews et analyses",
                "Transferts des joueurs",
                "Vidéos et résumés",
                "Calendrier des matchs"
            )
        );
        
        parent::__construct();
    }
}
