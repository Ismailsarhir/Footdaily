<?php

class Jobs
{
	private static $instance;
    public $job_custom_fields = array(
        array(
            'label' => 'نوع الوظيفة',
            'key' => "job_type",
            'type' => 'select',
            "options" => [
                "i" => "اعلان",
                "ii" => "اعادة الاعلان",
                "il" => "الغاء المباراة",
                "ik" => "استدعاء كتابي",
                "ic" => "استدعاء شفوي",
                "n" => "نتيجة المباراة",
            ],
            'placeholder' => 'نوع الوظيفة',
        ),
        array(
            'label' => 'المستوي المطلوب',
            'key' => "job_level",
            'type' => 'select',
            "options" => [
                'MT3' => 'مساعد تقني من الدرجة الثالثة',
                'MT2' => 'مساعد تقني من الدرجة الثانية',
                'T4' => 'تقني من الدرجة الرابعة',
                'T3' => 'تقني من الدرجة الثالثة',
                'T2' => 'تقني من الدرجة الثانية',
                'T1' => 'تقني من الدرجة الأولى',
                'M3' => 'متصرف من الدرجة الثالثة',
                'M2' => 'متصرف من الدرجة الثانية',
                'M1' => 'متصرف من الدرجة الأولى',
                'IE1' => 'مهندس دولة من الدرجة الأولى',
                'IA' => 'مهندس معماري',
                'D1' => 'طبيب من الدرجة الأولى',
                'D2' => 'طبيب من الدرجة الثانية',
                'P2' => 'أستاذ التعليم الابتدائي من الدرجة الثانية',
                'S1' => 'أستاذ التعليم الثانوي التأهيلي من الدرجة الأولى',
                'A3' => 'مساعد إداري من الدرجة الثالثة',
                'A2' => 'مساعد إداري من الدرجة الثانية',
                'N1' => 'ممرض من الدرجة الأولى',
                'TS1' => 'تقني صحة من الدرجة الأولى',
            ],
            'placeholder' => 'المستوي المطلوب',
        ),
        array(
            'label' =>  'الدرجة',
            'key' => "job_sub_level_nb",
            'type' => 'input_int',
            'placeholder' => 'الدرجة',
        ),
        array(
            'label' => 'عدد المناصب',
            'key' => "job_offers_nb",
            'type' => 'input_int',
            'placeholder' => 'عدد المناصب',
        ),
        array(
            'label' => 'اخر اجل للتسجيل',
            'key' => "job_offers_end_date",
            'type' => 'input_date',
            'placeholder' => 'اخر اجل للتسجيل',
        ),
        array(
            'label' => ' رابط التسجيل في المباراة',
            'key' => "job_pub_register_url",
            'type' => 'input_text',
            'placeholder' => 'رابط التسجيل',
        ),
        array(
            'label' => 'رابط وصف الاعلان',
            'key' => "job_pub_pdf",
            'type' => 'input_text',
            'placeholder' => 'رابط PDF',
        ),
        array(
            'label' => '(نتيجة / الكتابي / الشفوي)  PDF رابط ملف',
            'key' => "job_result_interview",
            'type' => 'input_text',
            'placeholder' => 'رابط PDF',
        ),


        array(
            'label' => 'معلومات متقدمىة',
            'type' => 'bloc_title',
        ),
        array(
            'label' => 'منشور الاعلان',
            'key' => "job_pub_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        array(
            'label' => 'منشور الغاء المباراة',
            'key' => "rejob_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        array(
            'label' => 'منشور اعادة الاعلان',
            'key' => "cancelled_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        array(
            'label' => 'منشور الااستدعاء الشفوي',
            'key' => "job_interview1_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        array(
            'label' => 'منشور الااستدعاء الكتابي',
            'key' => "interview2_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        array(
            'label' => 'منشور نتيجة المباراة',
            'key' => "result_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
    );
    private $front_labels = [];

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}

    public function __construct()
    {
        $posts_custom_fields = new Posts_custom_fields($this->job_custom_fields,"jobs","معلومات عن المباراة");
        $posts_custom_fields->run();
        add_action('init', [$this,'custom_post_type_jobs']);
        add_action("init_post_content",[$this,'shwo_bloc_job_info']);
    }

    function custom_post_type_jobs() {
        $labels = array(
            'name'               => 'Jobs',
            'singular_name'      => 'Job',
            'menu_name'          => 'Jobs',
            'name_admin_bar'     => 'Job',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Job',
            'new_item'           => 'New Job',
            'edit_item'          => 'Edit Job',
            'view_item'          => 'View Job',
            'all_items'          => 'All Jobs',
            'search_items'       => 'Search Jobs',
            'not_found'          => 'No jobs found',
            'not_found_in_trash' => 'No jobs found in Trash'
        );
    
        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => 'وظائف'),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
        );
    
        register_post_type('jobs', $args);
    }

    function shwo_bloc_job_info(){
        global $post;
        $metas = $this->get_job_post_data($post->ID);
        echo $this->show_info_job($metas);
    }

    function get_front_labels($job_type){
        if(!empty($this->front_labels)){
            return $this->front_labels;
        }
        $labels = array(
            'job_level' => 'المستوي المطلوب',
            'job_sub_level_nb' => 'الدرجة',
            'job_offers_nb' => 'عدد المناصب',
            
            'job_pub_id' => 'منشور الاعلان',
            'rejob_id' => 'منشور الغاء المباراة',
            'cancelled_job_id' => 'منشور اعادة الاعلان',
            'job_interview1_job_id' => 'منشور الااستدعاء الشفوي',
            'interview2_job_id' => 'منشور الااستدعاء الكتابي',
            'result_job_id' => 'منشور نتيجة المباراة',
        );
        if($job_type == "i" || $job_type == "ii"){
            $labels['job_pub_pdf']  = 'رابط وصف الاعلان';
            $labels['job_offers_end_date'] = 'اخر اجل للتسجيل';
            $labels['job_pub_register_url'] = ' رابط التسجيل في المباراة';

        } elseif ($job_type == "n") {
            $labels['job_result_interview'] = 'رابط ملف PDF لنتيجة المباراة';
        } elseif ($job_type == "ik") {
            $labels['job_result_interview'] = 'رابط ملف PDF للاستدعاء الكتابي';
        } elseif ($job_type == "is") {
            $labels['job_result_interview'] = 'رابط ملف PDF للاستدعاء الشفوي';
        }
        $this->front_labels = $labels;
        return $this->front_labels;
    }

    function get_job_post_data($post_id) {
        $job_type = get_post_meta($post_id, "job_type", true);
        $job_data = array(
            "job_type" => $job_type,
        );
        $labels = $this->get_front_labels($job_type);
    
        foreach ($this->job_custom_fields as $field) {
            if (!empty($field['key']) && isset($labels[$field['key']])) {
                $job_data[$field['key']] = get_post_meta($post_id, $field['key'], true);
            }
        }
    
        return $job_data;
    }

    function show_info_job($metas){
        $html = "<ul>";
        $job_type = !empty($metas["job_type"]) ? $metas["job_type"] : ""; 

        $labels = $this->get_front_labels($job_type);
        
        foreach($metas as $meta_key => $value){
            $label = !empty($labels[$meta_key]) ? $labels[$meta_key] : "";
            if(empty($label) || empty($value)){
                continue;
            }
            switch ($meta_key) {
                case 'job_type':
                case 'job_level':
                    $html .= "<li class='job-field'><strong>$label : </strong> <span>$value</span></li>";
                    break;
                case 'job_offers_end_date':
                    $html .= "<li class='job-field'><strong>$label : </strong> <time datetime='" . date('c', strtotime($value)) . "'>$value</time></li>";
                    break;
                case 'job_pub_register_url':
                case 'job_pub_pdf':
                case 'job_result_interview':
                    $tag_a = "<a href='$value'>رابط</a>";
                    $tag_a = seo_link($tag_a,true);
                    $html .= "<li class='job-field'><strong>$label : </strong>📄 $tag_a</li>";
                    break;
                default:
                    $html .= "<li class='job-field'><strong>$label : </strong> <span>$value</span></li>";
                    break;
            }
        }
        $html .= "</ul>";
        return $html;
    }

}
