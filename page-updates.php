<?php get_header(); ?>

<!-- Banner -->
    <section class="update">
      <div class="container">
        <div class="title">
          <h2><?php echo the_field("update_title")?></h2>
          <p><?php echo the_field("title_description")?></p>
        </div>
        <div class="update__wrapper">
          <div class="update__left">
            <?php
          $updates = new WP_Query(array(
            'post_type' => 'updates',
            'posts_per_page' => 2,
          ));
          ?>
          <?php if($updates->have_posts()) :  ?>
            <?php while($updates->have_posts()) : 
              $updates->the_post() ?>
            <div class="update__post">
                <?php if(has_post_thumbnail()) : ?>
  <?php the_post_thumbnail('large') ?>
  <?php endif; ?>
              <!-- <img src="./img/update1.png" alt="" /> -->
              <ul class="update__meta">
                <li><i class="fa-solid fa-user"></i><?php the_author() ?></li>
                <li><i class="fa-solid fa-calendar"></i><?php echo get_the_date('F j, Y'); ?></li>
                <li>
                  <i class="fa-solid fa-tags"></i> Web Design | Wire Frame
                </li>
              </ul>
              <h3><?php the_title() ?></h3>
              <?php the_content() ?>
              <a class="no-bg-btn" href="<?php the_permalink() ?>">Read more ...</a>
            </div>
            <?php endwhile; ?>
          <?php endif; wp_reset_postdata(); ?>
          </div>

<!-- right -->

          <div class="update__right">
            <div class="update__box">
              <h4>Categories</h4>
              <ul>
                <li>Web Design <span>(2)</span></li>
                <li>Web Development <span>(3)</span></li>
                <li>Wire Frame <span>(1)</span></li>
                <li>Vector & Logo <span>(5)</span></li>
                <li>Social Media <span>(2)</span></li>
              </ul>
            </div>
            <div class="update__box">
              <h4><?php echo the_field("recent_title")?></h4>
              
                <?php
          $updates = new WP_Query(array(
            'post_type' => 'updates',
            'posts_per_page' => 3,
            'offset' => 2,
          ));
          ?>
          <?php if($updates->have_posts()) :  ?>
            <?php while($updates->have_posts()) : 
              $updates->the_post() ?>

              <div class="update__recent">
                <!-- images -->
                <?php if(has_post_thumbnail()) : ?>
  <?php the_post_thumbnail('large') ?>
  <?php endif; ?>
                <!-- <img src="./img/recent-1.png" alt="" /> -->
                <div>
                  <?php the_content() ?>
                  <small><?php the_excerpt() ?></small>
                </div>
              </div>
              <?php endwhile; ?>
          <?php endif; wp_reset_postdata(); ?>
            </div>
            <div class="update__box">
              <h4>Tags</h4>
              <div class="update__tags">
                <span>Web Design</span>
                <span>Wire Frame</span>
                <span class="tag--active">Web Development</span>
                <span>Logo</span>
                <span>Vector</span>
                <span>Social Media</span>
              </div>
            </div>
          </div>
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