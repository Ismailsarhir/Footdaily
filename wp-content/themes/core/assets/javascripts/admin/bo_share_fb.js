var cache_ids = [];

function click_btn_share_fb(post_id) {
    if (typeof cache_ids[post_id] != "undefined") {
        if (cache_ids[post_id] == "done") {
            alert('Post already published !');
        } else {
            alert('Error publishing post !');
        }
    } else {
        jQuery.ajax({
            type: 'POST',
            url: custom_ajax.ajax_url,
            data: {
                action: 'share_post_to_fb',
                post_id: post_id
            },
            success: function(response) {
                if (response.status === 200) {
                    alert(response.message);
                    cache_ids[post_id] = "done";
                } else {
                    alert(response.message);
                    cache_ids[post_id] = "error";
                }
            },
            error: function() {
                alert('An error occurred while fetching the data.');
            }
        });
    }

}