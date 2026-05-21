<?php

get_header();

?>

<!-- Slider featured posts -->
<?php
$args = array(
    'tag' => 'featured',
    'posts_per_page' => 5,
    'lang' => 'vi'
);

$recent_posts = new WP_Query($args);
$count_slides = $recent_posts->post_count;
$current_slide = 1;
if ($recent_posts->have_posts()) :
?>
    <div class="home-featured-posts-slider-section">
        <div id="homeFeaturedPostsSlider" class="crd-carousel-control carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $isActive = true;
                while ($recent_posts->have_posts()) : $recent_posts->the_post();
                    $title_bg_url = 'https://placehold.co/1296x320/EEE/31343C';


                    if (function_exists('get_field') && get_field('home_slider_banner')) {
                        $slide_img_id = get_field('home_slider_banner');
                        $size = 'home-featured-banner'; // (thumbnail, medium, large, full or custom size)
                        $title_bg_url = wp_get_attachment_image_url($slide_img_id, $size);
                        // echo '<img src="' . esc_url($slide_img) . '"/>';
                    } else if (has_post_thumbnail()) {
                        $title_bg_url = get_the_post_thumbnail_url(get_the_ID(), 'home_slider_banner');
                    }

                    if (function_exists('get_field')) {
                        $home_slider_banner = get_field('home_slider_banner');
                        if ($home_slider_banner) {
                            $title_bg_url = wp_get_attachment_image_url($home_slider_banner, 'home_slider_banner');
                        }
                    }

                ?>
                    <a href="<?php the_permalink(); ?>">
                        <div class="carousel-item<?php echo ($isActive) ? ' active' : ''; ?>">
                            <img src="<?php echo $title_bg_url; ?>" class="d-block w-100" alt="<?php echo get_the_title(); ?>">

                            <div class="carousel-details">
                                <div class="post-cats">
                                    <?php
                                    $categories = get_the_category();

                                    if (! empty($categories)) {
                                        echo esc_html($categories[0]->name);
                                    }
                                    ?>

                                </div>
                                <h3 class="post-title"><?php the_title(); ?></h3>
                                <span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>

                            </div>

                            <span class="carousel-index"><?php echo $current_slide . '/' . $count_slides; ?></span>
                        </div>
                    </a>

                <?php
                    $isActive = false;
                    $current_slide++;
                endwhile;
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#homeFeaturedPostsSlider" data-bs-slide="prev">
                <i class="bi bi-arrow-left"></i>
                <span class="visually-hidden">Prev</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#homeFeaturedPostsSlider" data-bs-slide="next">
                <i class="bi bi-arrow-right"></i>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
<?php
else :
    echo "";
endif;
wp_reset_postdata(); ?>
<!-- End Slider featured posts -->

<!-- Lastest News posts -->
<?php
$featured_tag = get_term_by('slug', 'featured', 'post_tag');
$tag_id = $featured_tag ? $featured_tag->term_id : 0;

$args = array(
    'post_type' => 'post',
    'posts_per_page' => 12,
    'category_name'  => 'tin-tuc',
//     'tag__not_in'    => [$tag_id],
    'lang' => 'vi'
);
$untagged = new WP_Query($args);
?>
<?php if ($untagged->have_posts()) : ?>
    <div class="news-section container">
        <h2 class="crd-home-section-title">
            Tin tức
        </h2>
        <div id="newsCarousel" class="crd-carousel-control carousel slide">
            <div class="carousel-inner">
                <?php
                $count = 0;
                $total = $untagged->post_count;

                while ($untagged->have_posts()) :
                    $untagged->the_post();

                    // Bắt đầu một slide mới
                    if ($count % 6 === 0) :
                        $active = ($count === 0) ? 'active' : '';
                        echo '<div class="carousel-item ' . $active . '">';
                        echo '<div class="posts-list">';
                    endif;
                ?>
                    <div class="">
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                            <?php
                            if (has_post_thumbnail()) {
                                echo get_the_post_thumbnail(get_the_ID(), 'post-list-item-thumbnail');
                            } else {
                                echo '<img src="https://placehold.co/420x280/EEE/31343C"/>';
                            }
                            ?>
                            </a>
                            <span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>
                        </div>
                        <a class="post-title" href="<?php the_permalink() ?>" rel="bookmark" title="<?php the_title(); ?>"><?php the_title(); ?></a>
                        <?php the_excerpt(); ?>
                    </div>
                <?php
                    $count++;

                    // Kết thúc slide
                    if ($count % 6 === 0 || $count === $total) :
                        echo '</div></div>';
                    endif;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>

            <!-- Carousel controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev">
                <i class="bi bi-arrow-left"></i>
                <span class="visually-hidden">Prev</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#newsCarousel" data-bs-slide="next">
                <i class="bi bi-arrow-right"></i>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <div class="d-flex justify-content-center">
            <?php
            // Get the ID of a given category
            $tin_tuc_cat = get_category_by_slug('tin-tuc');
            // Get the URL of this category
            $category_link = get_category_link($tin_tuc_cat->term_id);
            ?>
            <a class="crd-home-section-view-more-link" href="<?php echo esc_url($category_link); ?>" title="<?php echo esc_html($tin_tuc_cat->name); ?>">Xem thêm</a>
        </div>
    </div>
<?php endif; ?>
<!-- End Lastest News posts -->

<!-- Swiper Image galleries -->
<?php
$args = array(
    'post_type' => 'post',
    'posts_per_page' => 16,
    'category_name'  => 'thu-vien-anh',
    'lang' => 'vi'
);
$album_anh = new WP_Query($args);
?>
<?php if ($album_anh->have_posts()) : ?>
    <div class="galleries-carousel-section container">
        <h2 class="crd-home-section-title">
            Hình ảnh nổi bật
        </h2>
        <div class="swiper galleries-carousel crd-custom-controls">
            <div class="swiper-wrapper">
                <?php
                $count = 0;
                $total = $album_anh->post_count;

                while ($album_anh->have_posts()) :
                    $album_anh->the_post();
                ?>
                    <div class="swiper-slide">
                        <a href="<?php the_permalink() ?>" rel="bookmark" title="<?php the_title(); ?>">

                            <?php
                            if (has_post_thumbnail()) {
                                echo '<img class="slide-image" src="' . get_the_post_thumbnail_url(get_the_ID(), 'post-list-item-thumbnail') . '"/>';
                            } else {
                                echo '<img class="slide-image" src="https://placehold.co/420x280/EEE/31343C"/>';
                            }
                            ?>
                            <div class="post-details">
                                <h3 class="post-title"><?php the_title(); ?></h3>
                                <span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>
                            </div>
                            <?php

                            $images = get_field('gallery');
                            if ($images && count($images) > 0) : ?>
                                <div class="post-count-items"><?php echo esc_html(count($images)); ?> <i class="bi bi-card-image"></i></div>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
            <div class="swiper-button-prev">
                <i class="bi bi-arrow-left"></i>
                <span class="visually-hidden">Prev</span>
            </div>
            <div class="swiper-button-next">
                <i class="bi bi-arrow-right"></i>
                <span class="visually-hidden">Next</span>
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <!-- Section view more link -->
        <div class="d-flex justify-content-center">
            <?php
            // Get the ID of a given category
            $album_anh_cat = get_category_by_slug('thu-vien-anh');
            // Get the URL of this category
            $category_link = get_category_link($album_anh_cat->term_id);
            ?>
            <a class="crd-home-section-view-more-link" href="<?php echo esc_url($category_link); ?>" title="<?php echo esc_html($album_anh_cat->name); ?>">Xem thêm</a>
        </div>
        <!-- End Section view more link -->
    </div>
<?php endif; ?>
<!-- End Swiper Image galleries -->


<!-- Video Galleries -->
<?php
$args = array(
    'post_type' => 'post',
    'posts_per_page' => 16,
    'category_name'  => 'thu-vien-phim',
    'lang' => 'vi'
);
$album_video = new WP_Query($args);

?>
<?php if ($album_video->have_posts()) : ?>
    <div class="album-videos-section">
        <div class="container">
            <h2 class="crd-home-section-title">
                Video nổi bật
            </h2>
            <div class="album-videos row">
                <?php
                $count = 0;
                $total = $album_anh->post_count;
                while ($album_video->have_posts()) :
                    $album_video->the_post();
                    if (!$count):
                        $thumbnail_url = 'https://placehold.co/1296x320/EEE/31343C';
                        $youtube_video_id = get_field('youtube_video_id');
                        if ($youtube_video_id) {
                            $thumbnail_url = 'https://img.youtube.com/vi/' . $youtube_video_id . '/hqdefault.jpg';
                        }
                        if (has_post_thumbnail()) {
                            $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'header-title-banner');
                        }
                ?>
                        <!-- Post đầu tiên - bên trái -->
                        <div class="col-md-6 col-lg-6 mb-3">
                            <div class="featured-post">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="post-thumbnail-wrapper">
                                        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="" class="post-thumbnail">
                                        <i class="bi bi-triangle-fill"></i>
                                    </div>
                                    <h3 class="post-title"><?php the_title(); ?></h3>
                                    <span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6">
                            <div class="posts-list">
                            <?php else :
                            $thumbnail_url = 'https://placehold.co/1296x320/EEE/31343C';
                            $youtube_video_id = get_field('youtube_video_id');
                            if ($youtube_video_id) {
                                $thumbnail_url = 'https://img.youtube.com/vi/' . $youtube_video_id . '/mqdefault.jpg';
                            }
                            if (has_post_thumbnail()) {
                                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'header-title-banner');
                            }
                            ?>
                                <!-- Các bài còn lại - danh sách bên phải -->
                                <div class="posts-list-item">
                                    <a href="<?php the_permalink(); ?>" class="">
                                        <div class="post-thumbnail-wrapper">
                                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="" class="post-thumbnail">
                                            <i class="bi bi-triangle-fill"></i>
                                        </div>
                                        <div class="post-details">
                                            <h3 class="post-title"><?php the_title(); ?></h6>
                                                <span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>
                                        </div>
                                    </a>
                                </div>
                        <?php
                        endif;
                        $count++;
                    endwhile; ?>
                            </div>
                        </div> <!-- end col-md-6 -->
            </div> <!-- end row -->
            <?php
            wp_reset_postdata();
            ?>

            <!-- Section view more link -->
            <div class="d-flex justify-content-center">
                <?php
                // Get the ID of a given category
                $album_video_cat = get_category_by_slug('thu-vien-phim');
                // Get the URL of this category
                $category_link = get_category_link($album_video_cat->term_id);
                ?>
                <a class="crd-home-section-view-more-link" href="<?php echo esc_url($category_link); ?>" title="<?php echo esc_html($album_video_cat->name); ?>">Xem thêm</a>
            </div>
            <!-- End Section view more link -->
        </div>
    </div>
<?php endif; ?>
<!-- End Video Galleries -->

<!-- Highlight numbers -->
<div class="highlight-numbers-section">
    <div class="container">
        <h2 class="crd-home-section-title">
            Con số nổi bật
        </h2>
        <div class="highlight-numbers row  justify-content-center row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-3">
            <?php
            $highlight_numbers = get_field('highlight_numbers');
            // var_dump($highlight_numbers);
            if ($highlight_numbers) :
                foreach ($highlight_numbers as $key => $number):
            ?>
                    <div class="highlight-number-item col">
                        <div class="highlight-number-icon">
                            <img src="<?php echo esc_url($number['icon']); ?>" alt="">
                        </div>
                        <div class="highlight-number-digits">
                            <span><?php echo esc_html(number_format($number['number'], 0, ',', '.')); ?></span>
                        </div>
                        <div class="highlight-number-description">
                            <span><?php echo esc_html($number['short_description']); ?></span>
                        </div>
                    </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>
<!-- End Highlight numbers -->

<!-- Partner Logos Showcase -->
<div class="partner-logos-showcase-section">
    <div class="container">
        <h2 class="crd-home-section-title">
            Đối tác
        </h2>
        <div>
            <?php
            $partner_logos = get_field('partner_logos');

            if ($partner_logos) :
            ?>
                <div class="swiper partner-logos-showcase crd-custom-controls">
                    <div class="swiper-wrapper">
                        <?php foreach ($partner_logos as $key => $logo): ?>
                            <div class="swiper-slide">
                                <a href="<?php echo esc_url($logo['link']); ?>" title="<?php echo esc_html($logo['title']); ?>">
                                    <img src="<?php echo esc_url($logo['image']); ?>" alt="<?php echo esc_html($logo['title']); ?>">
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="swiper-button-prev">
                        <i class="bi bi-arrow-left"></i>
                        <span class="visually-hidden">Prev</span>
                    </div>
                    <div class="swiper-button-next">
                        <i class="bi bi-arrow-right"></i>
                        <span class="visually-hidden">Next</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- End Partner Logos Showcase -->
<?php
get_footer();
