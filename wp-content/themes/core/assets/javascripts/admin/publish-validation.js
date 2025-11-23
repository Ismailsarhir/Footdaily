jQuery(document).ready(function ($) {
    // Configuration object for validation rules
    const validationRules = [
   /*     {
            selector: '#_thumbnail_id',
            condition: value => !value || value === '-1',
            message: "Please set a Featured Image before saving or publishing this post."
        }, */
        {
            selector: '#title',
            condition: value => value === "",
            message: "Please enter a Title before saving or publishing this post."
        },
  /*        {
            selector: '#excerpt',
            condition: value => value === "",
            message: "Please enter an Excerpt before saving or publishing this post."
        },  */
        {
            selector: '#_keywords_meta',
            condition: value => value === "",
            message: "Please enter Keywords before saving or publishing this post."
        }
    ];

    // Main validation function
    function validateForm(e) {
        // Check if we're in the context of saving/publishing
        if ($(this).attr('id') !== 'publish' && $(this).attr('name') !== 'save') {
            return true;
        }

        for (const rule of validationRules) {
            const $element = $(rule.selector);
            
            // Only validate if the element exists
            if ($element.length > 0) {
                const value = $element.val();
                
                if (rule.condition(value)) {
                    alert(rule.message);
                    e.preventDefault();
                    return false; // Stop further validation
                }
            }
        }
        
        return true; // All validations passed
    }

    $(document).on('click', '#publish, #save-post', validateForm);
});