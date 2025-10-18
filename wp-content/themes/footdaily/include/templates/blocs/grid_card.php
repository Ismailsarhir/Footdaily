<?php
// Static data (can later come from ACF, WP_Query, etc.)
$articles = [
    [
        'title' => 'How to design modern, accessible article cards',
        'image' => 'https://picsum.photos/800/500?random=1',
        'tag'   => 'Design',
        'link'  => '#',
    ],
    [
        'title' => 'Small CSS tricks that make big improvements',
        'image' => 'https://picsum.photos/800/500?random=2',
        'tag'   => 'CSS',
        'link'  => '#',
    ],
    [
        'title' => 'Mastering PHP Loops for Dynamic Content',
        'image' => 'https://picsum.photos/800/500?random=3',
        'tag'   => 'PHP',
        'link'  => '#',
    ],
    [
        'title' => '10 Tips for Faster Frontend Development',
        'image' => 'https://picsum.photos/800/500?random=4',
        'tag'   => 'Frontend',
        'link'  => '#',
    ],
];
?>

<div class="row">
    <?php foreach ($articles as $article): ?>
        <div class="col-xs-12 col-md-6">
            <?php get_template_part('include/templates/editorial/card', null, ['article' => $article]); ?>
        </div>
    <?php endforeach; ?>
</div>