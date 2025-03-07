function click_btn_run_job() {
    jQuery.ajax({
        type: 'POST',
        url: custom_ajax.ajax_url,
        data: {
            action: 'run_job_import_feed',
        },
        success: function(response) {
            if (response.status === 200) {
                alert(response.message);
            } else {
                alert(response.message);
            }
        },
        error: function() {
            alert('An error occurred while fetching the data.');
        }
    });
}