<?php
get_header();
$term = get_queried_object();

?>
<section class="section">
    <main class="container">
        <?php
        get_breadcrumb('Footdaily');
        get_template_part('include/templates/blocs/grid_card');
        ?>
    </main>

</section>
<?php
do_action('before_footer');
get_footer();
?>