<?php get_header(); ?>

<section class="contact">
      <div class="container">
        <div class="contact__wrapper">
          <!-- LEFT SIDE -->
          <div class="contact__left">
            <h2><?php echo the_field("title")?></h2>
            <p><?php echo the_field("contact_description")?></p>
            <ul class="contact__info">
              <li>
                <i class="<?php echo get_field('contact_info_icon_1'); ?>"></i>
                <span><?php echo the_field("contact_info_text_1")?> </span>
              </li>

              <li>
                <i class="<?php echo get_field('contact_info_icon_2'); ?>"></i>
                <span><?php echo the_field("contact_info_text_2")?></span>
              </li>

              <li>
                <i class="<?php echo get_field('contact_info_icon_3'); ?>"></i>
                <span class="cit3">
                  <?php echo the_field("contact_info_text_3")?>
                </span>
              </li>
            </ul>

            <div class="contact__social">
              <a href="#"><i class="<?php echo get_field('social_icons_1'); ?>"></i></a>
              <a href="#"><i class="<?php echo get_field('social_icons_2'); ?>"></i></a>
              <a href="#"><i class="<?php echo get_field('social_icons_3'); ?>"></i></a>
              <a href="#"><i class="<?php echo get_field('social_icons_4'); ?>"></i></a>
            </div>
          </div>

          <!-- RIGHT SIDE -->
          <div class="contact__right">
            <?php echo do_shortcode('[contact-form-7 id="2b2b903" title="contacts"]'); ?>
          </div>
        </div>
      </div>
    </section>

<?php get_footer(); ?>