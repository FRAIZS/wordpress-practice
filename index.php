<?php get_header(); ?>
    <main class="container" style="padding:60px 20px;">
        <h1>Страница</h1>
        <?php while(have_posts()): the_post(); the_content(); endwhile; ?>
    </main>
<?php get_footer(); ?>