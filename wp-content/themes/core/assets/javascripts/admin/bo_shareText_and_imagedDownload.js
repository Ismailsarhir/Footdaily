var cache_data = [];

function click_btn_share_text(post_id) {
    if (typeof cache_data[post_id] != "undefined") {
        copy_text(cache_data[post_id]);
        alert('Text has been copied to the clipboard!');
    } else {
        jQuery.ajax({
            type: 'POST',
            url: custom_ajax.ajax_url,
            data: {
                action: 'get_data_share_post',
                post_id: post_id
            },
            success: function(response) {
                if (response.status === 200) {
                    var textToCopy = response.message;
                    copy_text(textToCopy)
                    alert('Text has been copied to the clipboard!');
                    cache_data[post_id] = textToCopy;
                } else {
                    alert('An error occurred: ' + response.error);
                }
            },
            error: function() {
                alert('An error occurred while fetching the data.');
            }
        });
    }

}

function copy_text(textToCopy) {
    // Create a temporary textarea to hold the text
    var tempTextarea = jQuery('<textarea>');
    jQuery('body').append(tempTextarea);
    tempTextarea.val(textToCopy).select();
    document.execCommand('copy');
    tempTextarea.remove();
}

function click_btn_download_thumb_post(thumb_url, post_id) {
    if (!thumb_url) {
        alert("Thumbnail URL is missing.");
        return;
    }

    // Extract file extension from the URL
    var urlParts = thumb_url.split('.');
    var fileExtension = urlParts.length > 1 ? urlParts[urlParts.length - 1].split('?')[0] : 'jpg';

    // Create a hidden <a> element
    var link = document.createElement("a");
    link.href = thumb_url;
    link.download = post_id ? `thumbnail-${post_id}.${fileExtension}` : `thumbnail.${fileExtension}`;

    // Append to body, trigger click, and remove
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}