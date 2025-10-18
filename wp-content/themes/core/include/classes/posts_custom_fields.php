<?php

class Posts_custom_fields
{
    public $post_custom_fields = [];
    public $post_type = 'post';
    public $label = 'Custom fields';
    public function __construct($post_custom_fields,$post_type,$label)
    {
        if(!empty($post_custom_fields) || !empty($post_type) || !empty($label) ){
            $this->post_custom_fields = $post_custom_fields;
            $this->post_type = $post_type;
            $this->label = $label;
        }
    }

    public function run(){
        if(!empty($this->post_custom_fields) || !empty($this->post_type) || !empty($this->label) ){
            add_action('add_meta_boxes', array($this, 'custom_fields_meta_box'));
            add_action('save_post', array($this, 'save_custom_fields_meta_box_data'));
        }
    }

    function custom_fields_meta_box()
    {
        add_meta_box(
            'custom-fields',
            __($this->label, 'sitepoint'),
            array($this, 'custom_fields_meta_box_callback'),
            $this->post_type
        );
    }

    function custom_fields_meta_box_callback($post)
    {
        $html = '';
        if (empty($this->post_custom_fields)) {
            return $html;
        }
        $html .= '<div class="custom-post-fields" >';

        foreach ($this->post_custom_fields as $custom_field) {
            // Add a nonce field so we can check for it later.
            $meta_key = !empty($custom_field['key']) ? $custom_field['key'] : false;
            $value = false;
            if(!empty($meta_key)){
                wp_nonce_field($meta_key . '_nonce', $meta_key . '_nonce');
                $value = get_post_meta($post->ID, $meta_key, true);
            }
            switch ($custom_field['type']) {
                case 'bloc_title':
                    $lebel = $custom_field['label'] ;
                    $html .= "<div class='post-field bloc_title'><h4>$lebel</h4></div>";
                    break;
                case 'select':
                    $options = $custom_field['options'];
                    $html .= '<div class="post-field">';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $html .= "<select name='$meta_key'>";
                    $selected = empty($value) ? 'selected' : '';
                    $html .= "<option value='0' $selected >غير محدد</option>";  
                    foreach($options as $key => $option){
                        $selected = $value == $key ? 'selected' : '';
                        $html .= "<option value='$key' $selected >$option</option>";  
                    }
                    $html .= '</select>';
                    $html .= '</div>';
                    $html .= '</div>';
                    break;
                case 'textarea':
                    $html .= '<div class="post-field">';
                    $placeholder = isset($custom_field['placeholder']) ? $custom_field['placeholder'] : '';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $html .= '<textarea placeholder="'.$placeholder.'" style="width:100%;height: min-content;" id="' . $meta_key . '" name="' . $meta_key . '">' . esc_attr($value) . '</textarea>';
                    $html .= '</div></div>';
                    break;
                case 'input_int' || 'input_date' || 'input_text' || 'input_datetime':
                    $input_type = 'text';
                    if($custom_field['type'] == 'input_date'){
                        $input_type = 'date';
                    }elseif($custom_field['type'] == 'input_int'){
                        $input_type = 'number';
                    }elseif($custom_field['type'] == 'input_datetime'){
                        $input_type = 'datetime-local';
                        $date = new DateTime($value);
                        $value = $date->format('Y-m-d\TH:i');
                    }

                    $html .= '<div class="post-field">';
                    $placeholder = isset($custom_field['placeholder']) ? $custom_field['placeholder'] : '';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $html .= '<input placeholder="'.$placeholder.'" type="'.$input_type.'" style="width:100%" id="' . $meta_key . '" name="' . $meta_key . '" value="'.$value.'" />';
                    $html .= '</div></div>';
                    break;
                case 'checkbox':
                    $html .= '<div class="post-field">';
                    $html .= '<div class="field-label">' . $custom_field['label'] . '</div>';
                    $html .= '<div class="field-input">';
                    $checked = $value == "on" ? 'checked' : '';
                    $html .= '<input type="checkbox" id="' . $meta_key . '" name="' . $meta_key . '" '.$checked.' />';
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
                .post-field.bloc_title h3{
                    width: 100%;
                    text-align: center;
                }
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
            if(empty($field['key'])){
                continue;
            }
            $key = $field['key'] . '_nonce';
            // Check if our nonce is set.
            if (!isset($_POST[$key])) {
                continue;
            }

            // Verify that the nonce is valid.
            if (!wp_verify_nonce($_POST[$key], $key)) {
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
