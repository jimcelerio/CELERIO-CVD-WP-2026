<?php get_header(); ?>

<?php if(have_posts()) : while(have_posts()) : the_post(); ?>

<section class="update">
  <div class="container">
    <div class="stitle">
      <h2><?php the_title(); ?></h2>
    </div>

    <div class="supdate__wrapper">
      <div class="update__left">

        <div class="update__post">

          <div class="supdimg"><?php if(has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large'); ?></div>
          <?php endif; ?>

          <ul class="update__meta">
            <li><i class="fa-solid fa-user"></i> <?php the_author(); ?></li>
            <li><i class="fa-solid fa-calendar"></i> <?php echo get_the_date('F j, Y'); ?></li>
            <li><i class="fa-solid fa-tags"></i> Web Design | Wire Frame</li>
          </ul>

          <h3><?php the_title(); ?></h3>

          <?php the_content(); ?>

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