<?php

class Posts_custom_fields
{
	private static $instance;

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}
    private $post_custom_fields = array(
        /*
        array(
            'key' => "hello1",
            'label' => 'label label label labellabel 1',
            'type' => 'checkbox',
        ),
        array(
            'label' => 'label 2',
            'key' => "hello2",
            'type' => 'input_text',
            'placeholder' => 'Heloo world',
        ),
        array(
            'label' => 'Direction LTR (FR)',
            'key' => "is_ltr",
            'type' => 'checkbox',
            'placeholder' => 'Heloo world',
        ),
        */
    );

    public function __construct()
    {
        add_action('add_meta_boxes', array($this, 'custom_fields_meta_box'));
        add_action('save_post', array($this, 'save_custom_fields_meta_box_data'));
    }

    function custom_fields_meta_box()
    {
        // custom fields
        add_meta_box(
            'custom-fields',
            __('Custom fields', 'sitepoint'),
            array($this, 'custom_fields_meta_box_callback'),
            'post'
        );
    }

    function custom_fields_meta_box_callback($post)
    {
        $html = "";
        if (empty($this->post_custom_fields)) {
            return $html;
        }
        $html .= '<div class="custom-post-fields" >';

        foreach ($this->post_custom_fields as $custom_field) {
            // Add a nonce field so we can check for it later.
            wp_nonce_field($custom_field['key'] . '_nonce', $custom_field['key'] . '_nonce');
            $value = get_post_meta($post->ID, $custom_field['key'], true);
            switch ($custom_field['type']) {

                case 'textarea':
                    $html .= '<div class="post-field">';
                    $placeholder = isset($custom_field['placeholder']) ? $custom_field['placeholder'] : '';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $html .= '<textarea placeholder="'.$placeholder.'" style="width:100%" id="' . $custom_field['key'] . '" name="' . $custom_field['key'] . '">' . esc_attr($value) . '</textarea>';
                    $html .= '</div></div>';
                    break;

                case 'input_text':
                    $html .= '<div class="post-field">';
                    $placeholder = isset($custom_field['placeholder']) ? $custom_field['placeholder'] : '';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $html .= '<input placeholder="'.$placeholder.'" type="text" style="width:100%" id="' . $custom_field['key'] . '" name="' . $custom_field['key'] . '" value="'.esc_attr($value).'" />';
                    $html .= '</div></div>';
                    break;

                case 'checkbox':
                    $html .= '<div class="post-field">';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $checked = $value == "on" ? 'checked' : '';
                    $html .= '<input type="checkbox" id="' . $custom_field['key'] . '" name="' . $custom_field['key'] . '" '.$checked.' />';
                    $html .= '</div></div>';
                    break;

                default:
                    break;
            }
        }
        $html .= '</div>';
        $html .= '
            <style>
                .post-field {display: flex;flex-wrap: nowrap;align-items: center;border-bottom: 1px solid #bbbbbb;padding: 8px 10px;}
                .field-label{width: 50%;font-size: 15px;font-weight: 500;}.field-input{width: 50%;}.field-input 
                input[type=text]{height: 35px;width: 100%;}.field-input textarea{height: 40px;width: 100%;padding: 8px;
                }.post-field:last-child {border: none;}
            </style>
        ';
        echo $html;
    }

    /**
     * When the post is saved, saves our custom data.
     *
     * @param int $post_id
     */
    function save_custom_fields_meta_box_data($post_id)
    {

        // Check the user's permissions.
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        if (empty($this->post_custom_fields)) {
            return;
        }

        foreach ($this->post_custom_fields as $field) {

            // Check if our nonce is set.
            if (!isset($_POST[$field['key'] . '_nonce'])) {
                continue;
            }

            // Verify that the nonce is valid.
            if (!wp_verify_nonce($_POST[$field['key'] . '_nonce'], $field['key'] . '_nonce')) {
                continue;
            }

            // If this is an autosave, our form has not been submitted, so we don't want to do anything.
            if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
                continue;
            }

            // Sanitize user input.
            $field_data = sanitize_text_field($_POST[$field['key']]);

            // Update the meta field in the database.
            update_post_meta($post_id, $field['key'], $field_data);
        }
    }
}
