<?php get_header(); ?>

<!-- banner -->
    <section class="aboutme">
      <div class="container">
        <div class="aboutme__wrapper">
          <div class="aboutme__text">
            <span><?php echo the_field("small_title_about")?></span>
            <h1><?php echo the_field("big_title_about")?></h1>
            <p>
              <?php echo the_field("about_description")?>
            </p>
            <p>
              <?php echo the_field("about_description_2")?>
            </p>
            <ul class="aboutme__social">
              <li>
                <a href="#"><i class="<?php echo get_field('social_icon_facebook'); ?>"></i></a>
              </li>
              <li>
                <a href="#"><i class="<?php echo get_field('social_icon_twitter'); ?>"></i></a>
              </li>
              <li>
                <a href="#"><i class="<?php echo get_field('social_icon_instagram'); ?>"></i></a>
              </li>
              <li>
                <a href="#"><i class="<?php echo get_field('social_icon_youtube'); ?>"></i></a>
              </li>
            </ul>
          </div>
          <div class="aboutme__img">
            <?php $about_image = get_field("about_image"); ?>
            <img src="  " />
          </div>
        </div>
        <a id="scrolldown" href="#proj">
          <i class="<?php echo get_field('chevron'); ?>"></i>
        </a>
      </div>
    </section>

    <section class="recentproj" id="proj">
      <div class="container">
        <div class="title">
          <h2><?php echo the_field("recent_title")?></h2>
          <p><?php echo the_field("recent_description")?></p>
        </div>
        <div class="recentproj__wrapper">
            <?php
          $projects = new WP_Query(array(
            'post_type' => 'projects',
            'posts_per_page' => -1,
          ));
          ?>
          <?php if($projects->have_posts()) :  ?>
            <?php while($projects->have_posts()) : 
              $projects->the_post() ?>
          <div class="cards">
            <?php if(has_post_thumbnail()) : ?>
  <?php the_post_thumbnail('large') ?>
  <?php endif; ?>
            <!-- <img src="./img/latest1.png" alt="latest" /> -->
            <div class="cards__details">
              <h5><?php the_title() ?></h5>
                <?php the_excerpt() ?>
            </div>
          </div>
          <?php endwhile; ?>
          <?php endif; wp_reset_postdata(); ?>
        </div>
      </div>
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