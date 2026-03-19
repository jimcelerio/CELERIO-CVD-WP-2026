<?php get_header(); ?>

<!-- Services -->
<section class="services">
<?php $count = 1; ?>
<?php
$servicespg = new WP_Query(array(
  'post_type' => 'servicespg',
  'posts_per_page' => -1, 
));?>
<?php if($servicespg->have_posts()) : ?>
<?php while($servicespg->have_posts()) : $servicespg->the_post(); ?>
<div id="service-<?php echo $count; ?>" class="services__wrapper">
  <div class="container">
    <div class="services__text">
      <h2><?php the_title() ?></h2>
      <?php the_content() ?>
      <p>Price may Starts at</p>
      <h5 class="service-price"><?php the_excerpt() ?></h5>
      <h6>
        <i>price may vary depending on the design and development</i>
      </h6>
    </div>
    <div class="services__img">
      <?php if(has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large'); ?>
      <?php endif; ?>
    </div>
    <div class="chevron">
      <a id="scrolldown" href="#service-<?php echo $count + 1; ?>">
        <i class="fa-solid fa-angle-down"></i>
      </a>
    </div>
  </div>
</div>
<?php $count++; ?>
<?php endwhile; ?>
<?php endif; wp_reset_postdata(); ?>
</section>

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