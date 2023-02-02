<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <meta name=description content="<?php bloginfo('description'); ?>">
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon/favicon.ico" type="image/x-icon">
    <?php wp_head(); ?>
</head>
<div id="container">
<div class="container">
    <div class="row">
        <div class="user-info col-xl-6 col-md-6 col-sm-12">
            hi
        </div>
        <div class="user-info col-xl-6 col-md-6 col-sm-12">
            hi
        </div>
    </div>
</div>
</div>

<body>
</body>

<?php
do_action("before_footer");
get_footer();
?>