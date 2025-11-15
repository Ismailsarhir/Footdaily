<?php
get_header();
$term = get_queried_object();

?>
<section class="section">
    <main class="container">
        <?php
        get_breadcrumb('Footdaily');
        ?>
    </main>

</section>
<?php
do_action('before_footer');
get_footer();
?>