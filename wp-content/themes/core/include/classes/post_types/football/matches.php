<?php

class core_matches
{
    protected $slug = 'matches';
    protected $tax_slug = 'competition'; // Taxonomy slug for matche
    public static $_instance;

    static function get_instance(){
        if(is_null(self::$_instance)){
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    function limit_team_taxonomy_selection() {
        global $post_type;
        if ($post_type === 'matche') {
            ?>
            <script>
            jQuery(document).ready(function($) {
                function setupTagLimit(containerId, inputId, maxCount, alertMessage) {
                    var container = $(containerId);
                    var button = container.find('input[type="button"]');
                    var inputBox = container.find(inputId);

                    button.on('click', limitTags);
                    inputBox.on('keypress', function(e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            limitTags(e);
                        }
                    });

                    function limitTags(e) {
                        if (container.find('ul.tagchecklist li').length >= maxCount) {
                            inputBox.val('');
                            alert(alertMessage);
                            if (e) e.preventDefault();
                        }
                    }
                }

            //    setupTagLimit('#referees', '#new-tag-referees', 1, 'You can select only 1 referee.');
                setupTagLimit('#team', '#new-tag-team', 2, 'You can select only 2 teams.');

            });
            </script>
            <?php
        }
    }

    function show_team_meta_fields($tag,$tax = 0){
        $value = "";
        if(!empty($tag) & !empty($tag->term_id)){
            $value = get_term_meta($tag->term_id,'tla',true);
        }
        ?>
        <tr class="form-field term-tla-wrap">
			<th scope="row"><label for="tla">TLA</label></th>
			<td><input name="tla" id="tla" type="text" value="<?php echo $value; ?>" size="40">
		</tr>
        <?php
    }

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_matche']);
        add_action('init', [$this, 'create_competitions_taxonomies']);
        add_action('init', [$this, 'register_team_taxonomy']);
        add_action('init', [$this, 'register_referees_taxonomy']);
        
        add_action('admin_footer', [$this,'limit_team_taxonomy_selection']);

        // permalink
        add_action('init', [$this,'add_rewrite_rule_to_make_URL']);
        add_filter('post_type_link',[$this,'modify_the_permalink'] , 10, 4);
       
        // tax team
        add_action('team_add_form_fields', array($this , 'show_team_meta_fields'));
        add_action('team_edit_form_fields',array($this , 'show_team_meta_fields'), 10, 2);
        add_action('created_term', array($this , 'show_team_save_taxonomy_meta'));
        add_action('edited_terms', array($this , 'show_team_save_taxonomy_meta'));
        
        // Admin columns
        add_filter('manage_matche_posts_columns', [$this, 'add_utc_date_column']);
        add_action('manage_matche_posts_custom_column', [$this, 'display_utc_date_column'], 10, 2);
        
        $fields = [
            'keywords_meta' => array(
                'label' => 'Tags SEO',
                'key' => 'keywords_meta',
                'type' => 'textarea',
            ),
            'winner' => array(
                'label' => 'Winner',
                'key' => 'winner',
                'type' => 'input_int',
                'default' => 0,
            ),
            'utc_date' => array(
                'label' => 'Date',
                'key' => 'utc_date',
                'type' => 'input_datetime',
            ),
            'match_status' => array(
                'label' => 'Status',
                'key' => 'match_status',
                'type' => 'select',
                'options' => [
                    'SCHEDULED' => 'Coming',
                    'TIMED' => 'Timed',
                    'LIVE' =>  'Live',
                    'IN_PLAY' =>  'Direct',
                    'FINISHED' =>  'Finished',
                    'CANCELLED' =>  'CANCELLED',
                    // TIMED
                ],
            ),
            'live_link' => array(
                'label' => 'Live link',
                'key' => 'live_link',
                'type' => 'input_text',
            ),
        ];
        $custom_fields = new Posts_custom_fields($fields,'matche','Info');
        $custom_fields->run();
    }

    function add_rewrite_rule_to_make_URL() {
        add_rewrite_rule(
            '^matche/([^/]+)-([0-9]+)\.html/?$',
            'index.php?post_type=matche&name=$matches[1]',
            'top'
        );
    }
    
    function show_team_save_taxonomy_meta($term_id){
        if (isset($_POST['tla'])) {
            update_term_meta($term_id, 'tla', $_POST['tla']);
        }
    }
    function modify_the_permalink($post_link, $post, $leavename, $sample) {
        if ($post->post_type == 'matche') {
            $slug = $post->post_name;
            $post_link = home_url("matche/{$slug}-{$post->ID}.html");
        }
        return $post_link;
    }

    function register_referees_taxonomy() {
        register_taxonomy(
            'referees',
            'matche',
            array(
                'labels' => array(
                    'name' => 'Referees',
                    'singular_name' => 'Refere',
                ),
                'rewrite' => array('slug' => 'refere'),
                'hierarchical' => false,
                'show_in_rest' => true,
            )
        );
    }

    function register_team_taxonomy() {
        register_taxonomy(
            'team',
            'matche',
            array(
                'labels' => array(
                    'name' => 'Teams',
                    'singular_name' => 'Team',
                ),
                'rewrite' => array('slug' => 'team'),
                'hierarchical' => false,
                'show_in_rest' => true,
            )
        );
    }

    function custom_post_type_matche() {
        $labels = array(
            'name'               => 'matche',
            'singular_name'      => 'matche',
            'menu_name'          => 'matche',
            'name_admin_bar'     => 'matche',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New matche',
            'new_item'           => 'New matche',
            'edit_item'          => 'Edit matche',
            'view_item'          => 'View matche',
            'all_items'          => 'All matches',
            'search_items'       => 'Search matche',
            'not_found'          => 'No matche found',
            'not_found_in_trash' => 'No matche found in Trash'
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => 7,
            'supports'           => array('title', 'editor', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('competitions','team','referees'),
            'menu_icon'          => 'dashicons-networking',
        );

        register_post_type('matche', $args);
    }

    // Function to create taxonomy for matche
    function create_competitions_taxonomies() {
        register_taxonomy(
            'competitions',
            'matche',
            array(
                'label' => __('Competitions'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }

    /**
     * Add UTC date column to matches list
     */
    function add_utc_date_column($columns) {
        // Insert UTC Date column before Date column
        $new_columns = array();
        foreach ($columns as $key => $value) {
            if ($key === 'date') {
                $new_columns['utc_date'] = 'UTC Date';
            }
            $new_columns[$key] = $value;
        }
        return $new_columns;
    }

    /**
     * Display UTC date value in the column
     */
    function display_utc_date_column($column_name, $post_id) {
        if ($column_name === 'utc_date') {
            $utc_date = get_post_meta($post_id, 'utc_date', true);
            if (!empty($utc_date)) {
                // Try to format the date nicely
                $date_obj = DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $utc_date);
                if (!$date_obj) {
                    $date_obj = DateTime::createFromFormat('Y-m-d H:i:s', $utc_date);
                }
                if ($date_obj) {
                    echo esc_html($date_obj->format('Y-m-d H:i:s'));
                } else {
                    echo esc_html($utc_date);
                }
            } else {
                echo '—';
            }
        }
    }
}
