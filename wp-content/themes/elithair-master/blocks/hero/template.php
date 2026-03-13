<section class="hero <?php the_field('layoutClass'); ?>">

  <div class="container">

    <h1><?php the_field('title'); ?></h1>

    <p><?php the_field('description'); ?></p>

    <a href="<?php the_field('button_url'); ?>" class="btn">
      <?php the_field('button_text'); ?>
    </a>

  </div>

</section>