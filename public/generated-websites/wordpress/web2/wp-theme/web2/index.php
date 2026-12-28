<?php get_header(); ?>
<main style="max-width:1100px;margin:40px auto;padding:0 20px;font-family:Inter,sans-serif;"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article style="margin-bottom:32px;"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div><?php the_excerpt(); ?></div></article><?php endwhile; endif; ?></main>
<?php get_footer(); ?>