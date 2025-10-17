<?php

class core_matches
{
    protected $slug = 'matches';
    protected $tax_slug = 'matche-category'; // Taxonomy slug for matche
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
                var button = $('#team input[type="button"]');
                var teamBox = $('#team input[id="new-tag-team"]');
                button.on('click',limit_teams );
                teamBox.on('keypress', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        limit_teams();
                    }
                });
                function limit_teams(e) {
                    if ($('#team ul.tagchecklist li').length >= 2) {
                        teamBox[0].value = '';
                        alert('You can select only 2 teams.');
                        e.preventDefault();
                    }
                }
            });
            </script>
            <?php
        }
    }

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_matche']);
        add_action('init', [$this, 'create_matche_taxonomies']);
        add_action('init', [$this, 'register_team_taxonomy']);
        add_action('admin_footer', [$this,'limit_team_taxonomy_selection']);

        $fields = [
            'keywords_meta' => array(
                'label' => 'Tags SEO',
                'key' => 'keywords_meta',
                'type' => 'textarea',
            ),
            'team1_result' => array(
                'label' => 'Team 1 result',
                'key' => 'team1_result',
                'type' => 'input_int',
                'default' => 0,
            ),
            'team1_result' => array(
                'label' => 'Team 1 result',
                'key' => 'team1_result',
                'type' => 'input_int',
                'default' => 0,
            ),
            'team2_result' => array(
                'label' => 'Team 2 result',
                'key' => 'team2_result',
                'type' => 'input_int',
                'default' => 0,
            ),
            'datetime' => array(
                'label' => 'Date',
                'key' => 'datetime',
                'type' => 'input_datetime',
            ),
            'status' => array(
                'label' => 'Status',
                'key' => 'status',
                'type' => 'select',
                'options' => [
                    'coming' => 'Coming',
                    'direct' =>  'Direct',
                    'finished' =>  'Finished',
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
            'rewrite'            => array('slug' => $this->slug),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 7,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('matche_category','team'),
            'menu_icon'          => 'dashicons-networking',
        );

        register_post_type('matche', $args);
    }

    // Function to create taxonomy for matche
    function create_matche_taxonomies() {
        register_taxonomy(
            'matche_category',
            'matche',
            array(
                'label' => __('matche Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
