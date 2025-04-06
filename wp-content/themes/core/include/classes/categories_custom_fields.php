<?php

class Categories_custom_fields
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
        global $taxonomy_supported;
        $taxonomy_exclude = ["post_tag"];
        foreach($taxonomy_supported as $taxonomy){
            if(!in_array($taxonomy,$taxonomy_exclude)){
                add_action("{$taxonomy}_add_form_fields", array($this , 'show_category_in_hp_meta_fields'), 10, 2);
                add_action("{$taxonomy}_category_edit_form_fields",array($this , 'show_category_in_hp_edit_meta_fields'), 10, 2);
                add_action("created_{$taxonomy}", array($this , 'show_category_in_hp_save_taxonomy_meta'), 10, 2);
                add_action("edited_{$taxonomy}", array($this , 'show_category_in_hp_save_taxonomy_meta'), 10, 2);
                add_filter("manage_edit-{$taxonomy}_columns",array($this , 'manage_my_category_columns'));
                add_filter("manage_{$taxonomy}_custom_column",array($this , 'manage_category_custom_fields'),10,3);
            }
        }
    }

    /*  Custom Field for Categories.
    ======================================== */

    // Add new term page
    function show_category_in_hp_meta_fields($taxonomy)
    { 
        ?>
        <div class="form-field term-group">
            <label for="show_category_in_hp">
                <input type="checkbox" id="show_category_in_hp" name="show_category_in_hp" value="yes" />
                <?php _e('Show Category in home page', 'codilight-lite'); ?>
            </label>

        </div>
            
        <div class="form-field term-group">
            <label for="category_order">
                <?php _e('Category order in home page', 'codilight-lite'); ?>
                <select id="category_order" name="category_order">
                    <option value=""><?php _e('Choose an order', 'codilight-lite'); ?></option>
                    <?php for ($i = 1 ; $i <= 12 ; $i++): ?>
                        <option value="<?php echo $i ?>"><?php echo $i ?></option>
                    <?php endfor;?>
                </select>
            </label>
        </div>      
        <?php
    }


    // Edit term page
    function show_category_in_hp_edit_meta_fields($term, $taxonomy)
    {
        $show_category_in_hp = get_term_meta($term->term_id, 'show_category_in_hp', true); 
        $category_order = get_term_meta($term->term_id, 'category_order', true); 

        ?>

        <tr class="form-field term-group-wrap">
            <th scope="row">
                <label for="show_category_in_hp"><?php _e('Show Category in home page', 'codilight-lite'); ?></label>
            </th>
            <td>
                <input type="checkbox" id="show_category_in_hp" name="show_category_in_hp" value="yes" <?php echo ($show_category_in_hp) ? checked($show_category_in_hp, 'yes') : ''; ?> />
            </td>
        </tr>
        <tr class="form-field term-group-wrap">
            <th scope="row">
                <label for="category_order"><?php _e('Category order', 'codilight-lite'); ?></label>
            </th>
            <td>
                <select id="category_order" name="category_order">
                    <option value=""><?php _e('Choose an order', 'codilight-lite'); ?></option>
                    <?php for ($i = 1 ; $i <= 12 ; $i++): ?>
                        <?php $checked = intval($category_order) == $i ? "selected":"" ?>
                        <option value="<?php echo $i ?>" <?php echo $checked ?> ><?php echo $i ?></option>
                    <?php endfor;?>
                </select>
            </td>
        </tr>
        <?php
    }


    // Save custom meta
    function show_category_in_hp_save_taxonomy_meta($term_id, $tag_id)
    {
        if (isset($_POST['show_category_in_hp'])) {
            update_term_meta($term_id, 'show_category_in_hp', 'yes');
        } else {
            update_term_meta($term_id, 'show_category_in_hp', '');
        }
        if(isset($_POST['category_order'])){
            update_term_meta($term_id, 'category_order', $_POST['category_order']);
        }
    }

    function manage_my_category_columns($columns)
    {
        // add 'show_in_hp'
        $columns['show_in_hp'] = 'Show in HP';
        $columns['order_in_hp'] = 'Order in HP';

        return $columns;
    }

    function manage_category_custom_fields($deprecated,$column_name,$term_id)
    {
        if ($column_name == 'show_in_hp') {
            $show_category_in_hp = get_term_meta($term_id, 'show_category_in_hp', true); 
            echo $show_category_in_hp;
        }elseif($column_name == 'order_in_hp'){
            $category_order = get_term_meta($term_id, 'category_order', true); 
            echo $category_order;
        }
    }
}
