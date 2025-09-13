<?php

class core_jobs
{
    protected $post_slug = "jobs";
    protected $job_post_data = [];
    protected $job_custom_fields = array(
        "job_type" => array(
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
        "job_level" => array(
            'label' => 'المستوى المطلوب',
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
            'placeholder' => 'المستوى المطلوب',
        ),
        "job_sub_level_nb" => array(
            'label' =>  'السلم',
            'key' => "job_sub_level_nb",
            'type' => 'input_int',
            'placeholder' => 'السلم',
        ),
        "job_offers_nb" => array(
            'label' => 'عدد المناصب',
            'key' => "job_offers_nb",
            'type' => 'input_int',
            'placeholder' => 'عدد المناصب',
        ),
        "job_end_date" =>  array(
            'label' => 'اخر اجل للتسجيل',
            'key' => "job_end_date",
            'type' => 'input_date',
            'placeholder' => 'اخر اجل للتسجيل',
        ),
        "job_start_date" => array(
            'label' => 'تاريخ إجراء المباراة',
            'key' => "job_start_date",
            'type' => 'input_date',
            'placeholder' => 'تاريخ إجراء المباراة'
        ),
        "job_pub_register_url" => array(
            'label' => ' رابط التسجيل في المباراة',
            'key' => "job_pub_register_url",
            'type' => 'input_text',
            'placeholder' => 'رابط التسجيل',
        ),
        "job_pub_pdf" => array(
            'label' => 'رابط وصف الاعلان',
            'key' => "job_pub_pdf",
            'type' => 'input_text',
            'placeholder' => 'رابط PDF',
        ),
        "job_result_interview" => array(
            'label' => '(نتيجة / الكتابي / الشفوي)  PDF رابط ملف',
            'key' => "job_result_interview",
            'type' => 'input_text',
            'placeholder' => 'رابط PDF',
        ),


        "bloc_title_1" =>  array(
            'label' => 'معلومات متقدمىة',
            'type' => 'bloc_title',
        ),
        "job_pub_id" =>  array(
            'label' => 'منشور الاعلان',
            'key' => "job_pub_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        "interview2_job_id" =>  array(
            'label' => 'منشور الاستدعاء الكتابي',
            'key' => "interview2_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        "job_interview1_job_id" => array(
            'label' => 'منشور الاستدعاء الشفوي',
            'key' => "job_interview1_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        "result_job_id" => array(
            'label' => 'منشور نتيجة المباراة',
            'key' => "result_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        "rejob_id" => array(
            'label' => 'منشور الغاء المباراة',
            'key' => "rejob_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        "cancelled_job_id" => array(
            'label' => 'منشور اعادة الاعلان',
            'key' => "cancelled_job_id",
            'type' => 'input_int',
            'placeholder' => 'ضع رقم المقال',
        ),
        "bloc_title_2" =>  array(
            'label' => 'Config Thumbnail',
            'type' => 'bloc_title',
        ),
        "disable_auto_thumbnail" => array(
            'label' => 'Disable Auto thumbnail',
            'key' => "disable_auto_thumbnail",
            'type' => 'select',
            "options" => [
                "off" => "No",
                "on" =>  "Yes",
            ],
            'placeholder' => 'Disable thumbnail thumbnail',
        ),
        "short_title" => array(
            'label' => 'Short title',
            'key' => "short_title",
            'type' => 'input_text',
            'placeholder' => 'Title',
        ),
    );
    protected $front_labels = [];

    public function __construct()
    {
        global $web_config;
        $text = !empty($web_config["is_tawdife"]) ? 'معلومات عن المباراة' : 'Job information';
        $posts_custom_fields = new Posts_custom_fields($this->job_custom_fields,"jobs",$text);
        $posts_custom_fields->run();
        
        add_action('init', [$this,'custom_post_type_jobs']);
        add_action('init_post_content',[$this,'shwo_bloc_job_info']);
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
            'rewrite'            => array('slug' => $this->post_slug),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array( 'category', 'post_tag'),
            'menu_icon' => 'dashicons-id-alt',

        );
    
        register_post_type('jobs', $args);
    }

    function shwo_bloc_job_info(){
        global $post;
        if($post->post_type == "jobs"){
            $metas = $this->get_job_post_data($post->ID);
            echo $this->show_info_job($metas);
        }
    }

    function get_front_labels($job_type){
        if(!empty($this->front_labels)){
            return $this->front_labels;
        }
        $labels = array(
            'job_level' => 'المستوى المطلوب',
            'job_sub_level_nb' => 'السلم',
            'job_offers_nb' => 'عدد المناصب',
            
            'job_pub_id' => 'منشور الاعلان',
            'rejob_id' => 'منشور الغاء المباراة',
            'cancelled_job_id' => 'منشور اعادة الاعلان',
            'job_interview1_job_id' => 'منشور الاستدعاء للاختبار الشفوي',
            'interview2_job_id' => 'منشور الاستدعاء للاختبار الكتابي',
            'result_job_id' => 'منشور نتيجة المباراة',
        );
        if($job_type == "i" || $job_type == "ii"){
            $labels['job_pub_pdf']  = 'رابط وصف الاعلان';
            $labels['job_end_date'] = 'آخر أجل لإيداع الترشيحات';
            $labels['job_start_date'] = 'تاريخ إجراء المباراة';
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
        if(!empty($this->job_post_data)){
            return $this->job_post_data;
        }
        $job_type = get_post_meta($post_id, "job_type", true);
        $this->job_post_data = array(
            "job_type" => $job_type,
        );
        $labels = $this->get_front_labels($job_type);
    
        foreach ($this->job_custom_fields as $field) {
            if (!empty($field['key']) && isset($labels[$field['key']])) {
                $this->job_post_data[$field['key']] = get_post_meta($post_id, $field['key'], true);
            }
        }
    
        return $this->job_post_data;
    }

    function show_info_job($metas){
        global $web_config;
        $text = !empty($web_config["is_tawdife"]) ? 'معلومات عن المباراة' : 'Job information';
        $html = "<h2>$text</h2>";
        $html .= "<ul>";
        $job_type = !empty($metas["job_type"]) ? $metas["job_type"] : ""; 

        $labels = $this->get_front_labels($job_type);
        foreach($metas as $meta_key => $value){
            $label = !empty($labels[$meta_key]) ? $labels[$meta_key] : "";
            if(empty($label) || empty($value)){
                continue;
            }
            switch ($meta_key) {
                case 'job_level':
                    $value = !empty($this->job_custom_fields["job_level"]["options"][$value]) ? $this->job_custom_fields["job_level"]["options"][$value] : false;
                    if(!empty($value)){
                        $html .= "<li class='job-field'><strong>$label : </strong> <span>$value</span></li>";
                    }
                    break;
                case 'job_end_date' :
                case 'job_start_date' :
                    $html .= "<li class='job-field'><strong>$label : </strong> <time datetime='" . date('c', strtotime($value)) . "'>$value</time></li>";
                    break;
                case 'job_pub_register_url':
                case 'job_pub_pdf':
                case 'job_result_interview':
                    $tag_a = "<a href='$value'>رابط الملف</a>";
                    $tag_a = seo_link($tag_a,true);
                    $html .= "<li class='job-field'><strong>$label : </strong>📄 $tag_a</li>";
                    break;
                case 'job_pub_id' :
                case 'rejob_id' :
                case 'cancelled_job_id' :
                case 'job_interview1_job_id' :
                case 'interview2_job_id' :
                case 'result_job_id' :
                    if(!empty($value) && is_numeric($value)){
                        $value = get_permalink($value);
                        if(!empty($value)){
                            $tag_a = "<a href='$value'>رابط المنشور</a>";
                            $tag_a = seo_link($tag_a,true);
                            $html .= "<li class='job-field'><strong>$label : </strong>📄 $tag_a</li>";
                        }
                    }
                    break;
                default:
                    $html .= "<li class='job-field'><strong>$label : </strong> <span>$value</span></li>";
                    break;
            }
        }
        $html .= "</ul>";
        return $html;
    }

    public function get_estimated_salary($key){
        $salaryMap = [
            'MT3' => 6000,  // مساعد تقني من الدرجة الثالثة
            'MT2' => 7000,  // مساعد تقني من الدرجة الثانية
            'T4' => 8000,    // تقني من الدرجة الرابعة
            'T3' => 9000,    // تقني من الدرجة الثالثة
            'T2' => 10000,   // تقني من الدرجة الثانية
            'T1' => 11000,   // تقني من الدرجة الأولى
            'M3' => 12000,   // متصرف من الدرجة الثالثة
            'M2' => 13000,   // متصرف من الدرجة الثانية
            'M1' => 14000,   // متصرف من الدرجة الأولى
            'IE1' => 15000,  // مهندس دولة من الدرجة الأولى
            'IA' => 16000,   // مهندس معماري
            'D1' => 17000,   // طبيب من الدرجة الأولى
            'D2' => 16000,   // طبيب من الدرجة الثانية
            'P2' => 9000,    // أستاذ التعليم الابتدائي من الدرجة الثانية
            'S1' => 10000,   // أستاذ التعليم الثانوي التأهيلي من الدرجة الأولى
            'A3' => 6000,    // مساعد إداري من الدرجة الثالثة
            'A2' => 7000,    // مساعد إداري من الدرجة الثانية
            'N1' => 8000,    // ممرض من الدرجة الأولى
            'TS1' => 8500,   // تقني صحة من الدرجة الأولى
        ];
        return !empty($salaryMap[$key]) ? $salaryMap[$key] : 7000;
    }

}
