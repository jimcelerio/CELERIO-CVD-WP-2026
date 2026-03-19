<?php get_header(); ?>

<?php if(have_posts()) : while(have_posts()) : the_post(); ?>

<section class="trends">
  <div class="container">
    <div class="trends__wrapper">
      <div class="scards">
        <?php if(has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large'); ?>
        <?php endif; ?>

        <div class="cards__details">
          <h5><?php the_title(); ?></h5>
          <p><?php the_excerpt(); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php endwhile; endif; ?>

<section class="cta">
  <div class="container">
    <div class="cta__info">
      <h3>Feel free to talk to us about your projects</h3>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
      <a class="btn bg--dark" href="#">CONTACT US</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>