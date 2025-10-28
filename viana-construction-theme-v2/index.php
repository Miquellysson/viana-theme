<?php get_header(); ?>

<main>
    <!-- =================== HERO SECTION =================== -->
    <section id="home">
        <div class="container">
            <h1><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_hero_title', true) ?: 'Your Vision, Our Expertise.'); ?></h1>
            <p><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_hero_subtitle', true) ?: 'Viana Designer Construction is your trusted partner for premium remodeling and construction services across California. From concept to completion, we build dreams.'); ?></p>
            <a href="#contact" class="btn">Get a Free Quote</a>
        </div>
    </section>

    <!-- =================== TRUST BAR =================== -->
    <section id="trust-bar">
        <div class="container">
            <span><i class="fas fa-check-circle"></i> Licensed & Insured</span>
            <span><i class="fas fa-star"></i> 5-Star Rated</span>
            <span><i class="fas fa-award"></i> Quality Craftsmanship</span>
            <span><i class="fas fa-calendar-alt"></i> On Time & On Budget</span>
        </div>
    </section>

    <!-- =================== ABOUT SECTION =================== -->
    <section id="about">
        <div class="container">
            <div class="about-content animate-on-scroll">
                <h2 class="animate-on-scroll"><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_about_title', true) ?: 'About Viana Designer Construction'); ?></h2>
                <p><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_about_text1', true) ?: 'At Viana Designer Construction, we believe that every space has the potential to be transformed into something extraordinary. With years of experience serving clients across California, we specialize in delivering high-quality remodeling and construction solutions tailored to your unique needs.'); ?></p>
                <p><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_about_text2', true) ?: 'Our commitment to excellence, attention to detail, and transparent communication set us apart. We work closely with our clients from the initial design phase to the final touches, ensuring a seamless and satisfying experience. Whether it\'s a dream kitchen, a luxurious bathroom, a complete home renovation, or a commercial build-out, our skilled team is dedicated to bringing your vision to life.'); ?></p>
                <p class="license"><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_license_text', true) ?: 'CSLB Licensed Contractor #1055805'); ?></p>
                <a href="#contact" class="btn">Learn More & Get a Quote</a>
            </div>
            <div class="about-image animate-on-scroll">
                <img src="<?php echo esc_url(get_post_meta(get_the_ID(), '_viana_about_image', true) ?: get_template_directory_uri() . '/screenshot.png'); ?>" alt="Viana Designer Construction Team" loading="lazy">
            </div>
        </div>
    </section>

    <!-- =================== SERVICES SECTION =================== -->
    <section id="services">
        <div class="container">
            <h2 class="animate-on-scroll">Our Comprehensive Services</h2>
            <div class="services-grid">
                <?php
                $services = new WP_Query(array(
                    'post_type' => 'viana_service',
                    'posts_per_page' => -1,
                    'post_status' => 'publish'
                ));
                
                if ($services->have_posts()) :
                    while ($services->have_posts()) : $services->the_post();
                ?>
                    <div class="service-card animate-on-scroll">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('service-thumb', array('loading' => 'lazy')); ?>
                        <?php endif; ?>
                        <div class="service-card-content">
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo wp_trim_words(get_the_content(), 20); ?></p>
                        </div>
                    </div>
                <?php 
                    endwhile;
                    wp_reset_postdata();
                endif; 
                ?>
            </div>
        </div>
    </section>

    <!-- =================== GALLERY SECTION =================== -->
    <section id="gallery">
        <div class="container">
            <h2 class="animate-on-scroll">Our Recent Projects</h2>
            <div class="swiper gallery-swiper animate-on-scroll">
                <div class="swiper-wrapper">
                    <?php
                    $projects = new WP_Query(array(
                        'post_type' => 'viana_gallery',
                        'posts_per_page' => -1,
                        'orderby' => 'menu_order',
                        'order' => 'ASC',
                        'post_status' => 'publish'
                    ));
                    
                    if ($projects->have_posts()) :
                        while ($projects->have_posts()) : $projects->the_post();
                            if (has_post_thumbnail()) :
                                $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                                $full_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                                $title = get_the_title();
                    ?>
                        <div class="swiper-slide">
                            <a href="<?php echo esc_url($full_url); ?>" class="gallery-lightbox" data-gallery="projects-gallery" data-title="<?php echo esc_attr($title); ?>">
                                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy" />
                                <!-- REMOVED: <div class="project-title-overlay"><span><?php echo esc_html($title); ?></span></div> -->
                            </a>
                        </div>
                    <?php 
                            endif;
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
            <div class="gallery-button-wrapper animate-on-scroll">
                <a href="#contact" class="btn">Request a Consultation</a>
            </div>
        </div>
    </section>

    <!-- =================== TESTIMONIALS SECTION =================== -->
    <section id="testimonials">
        <div class="container">
            <h2 class="animate-on-scroll">What Our Clients Say</h2>
            <div class="swiper testimonials-swiper animate-on-scroll">
                <div class="swiper-wrapper">
                    <?php
                    $testimonials = new WP_Query(array(
                        'post_type' => 'viana_testimonial',
                        'posts_per_page' => -1,
                        'post_status' => 'publish'
                    ));
                    
                    if ($testimonials->have_posts()) :
                        while ($testimonials->have_posts()) : $testimonials->the_post();
                            $rating = get_post_meta(get_the_ID(), '_viana_testimonial_rating', true) ?: 5;
                            $author = get_post_meta(get_the_ID(), '_viana_testimonial_author', true) ?: 'Cliente Satisfeito';
                            $stars = str_repeat('★', intval($rating));
                    ?>
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div>
                                    <div class="testimonial-rating"><?php echo $stars; ?></div>
                                    <p><?php echo wp_trim_words(get_the_content(), 30); ?></p>
                                </div>
                                <div class="testimonial-author"><?php echo esc_html($author); ?></div>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </section>

    <!-- =================== LOCATION SECTION =================== -->
    <section id="location">
        <div class="container">
            <h2 class="animate-on-scroll">Our Location & Service Area</h2>
            <div class="location-wrapper">
                <div class="map-container animate-on-scroll">
                    <?php 
                    $map_embed = viana_get_option('map_embed', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3141.691948488344!2d-122.2470160846743!3d38.0531509797096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085730a5130137b%3A0x4fca034a7aa38481!2s424%20Coughlan%20St%2C%20Vallejo%2C%20CA%2094590%2C%20USA!5e0!3m2!1sen!2s!4v1662586335358!5m2!1sen!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');
                    echo str_replace('<iframe', '<iframe loading="lazy"', $map_embed);
                    ?>
                </div>
                <div class="service-area-info animate-on-scroll">
                    <h3><?php echo esc_html(viana_get_option('location_title', 'Based in Vallejo, Serving All of California')); ?></h3>
                    <p><?php echo esc_html(viana_get_option('location_text', 'Our headquarters are located in Vallejo, but our team is equipped and ready to manage projects anywhere in the state of California.')); ?></p>
                    <p>From Northern California's wine country to the bustling cities of Southern California, we bring our commitment to quality and excellence to every job site. No project is too far. Contact us to discuss how we can serve you in your city.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- =================== CONTACT SECTION =================== -->
    <section id="contact">
        <div class="container">
            <h2 class="animate-on-scroll">Ready to Start Your Project?</h2>
            <div class="contact-wrapper animate-on-scroll">
                <div class="contact-info">
                    <h3>Get in Touch</h3>
                    <p>Let's build something great together. Contact us for a free, no-obligation quote. We are ready to answer your questions.</p>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone1', '+13417994092')); ?>"><?php echo viana_get_option('phone1', '+1 (341) 799-4092'); ?></a><br>
                            <a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone2', '+14158509979')); ?>"><?php echo viana_get_option('phone2', '+1 (415) 850-9979'); ?></a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?>" style="word-break: break-all;"><?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?></a>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo viana_get_option('address', '424 Coughlan St, Vallejo, CA 94590'); ?></span>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <form action="<?php echo admin_url('admin-post.php'); ?>" method="POST">
                        <input type="hidden" name="action" value="viana_contact_form">
                        <?php wp_nonce_field('viana_contact_form', 'viana_contact_nonce'); ?>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="service">Service of Interest</label>
                            <select id="service" name="service">
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Complete Remodels">Complete Remodels</option>
                                <option value="Electrical Services">Electrical Services</option>
                                <option value="Tile Floor Installation">Tile Floor Installation</option>
                                <option value="Roof Renovation">Roof Renovation</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
                        <button type="submit" class="btn">Send My Request</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>