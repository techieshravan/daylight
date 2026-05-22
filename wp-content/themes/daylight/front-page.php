<?php get_header(); ?>

  <div id="front-page" class="container">

       <section class="section intro">
      <h1>Hi, I'm Shravan</h1>
      <h3 class="intro-tagline">solution architecture, automation, and modern web. always building.</h3>
      <div class="intro-grid">
        <div class="intro-text">
           <p>
            I am Shravan Kumar Kasagoni working as a Solution Delivery Manager at Novartis. As part of my daily job, I am responsible for Solution Architecture, Development, and Delivery of enterprise applications with Intelligent Process Automation (Business Process Management, Robotic Process Automation, and Artificial Intelligence), Cloud (AWS, Azure),  and Modern UI frameworks. Before Novartis, I worked with Thomson Reuters, RealPage, and Pramati  Technologies. My expertise includes different low-code platforms, cloud technologies, modern JavaScript frameworks, and many front-end technologies.
            </p>
            <p>
            I have been awarded Microsoft's prestigious Most Valuable Professional (MVP) title for eight years (2012-2020) for my community contributions to modern web technologies using open source and Microsoft technologies.
            </p>
        </div>
        <div class="intro-photo">
          <div class="intro-photo-placeholder" aria-hidden="true"></div>
        </div>
      </div>
    </section>

    <section class="section">
      <h2>Books</h2>
      <a
       class="post" target="_new" href="https://www.goodreads.com/book/show/41005705-building-modern-web-applications-using-angular">
        <div class="post-title">Building Modern Web Applications Using Angular</div>
        <span class="post-date"><time>May 29, 2017</time></span>
    </a>
    </section>

    <section class="section recent-posts">
      <h2>
        <span>Latest Posts</span>
        <span class="dot">&bull;</span>
        <a class="archive-link" href="<?php echo site_url(); ?>/blog-posts">Full archive &rarr;</a>
      </h2>
      <p class="section-subtitle">Things I have written recently.</p>
      <ul class="post-list">
        <?php $args = array(
          'order' => 'desc',
          'orderby' => 'publish_date',
          'posts_per_page' => '10',
        );

        $latest = new WP_Query($args);

        if ($latest->have_posts()) :
          while ($latest->have_posts()) :
            $latest->the_post(); ?>
            <li>
              <span class="post-date"><?php the_time('M j, Y'); ?>:</span>
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </li>
          <?php endwhile;
        endif;
        wp_reset_postdata(); ?>
      </ul>
    </section>
  </div>

<?php get_footer();
