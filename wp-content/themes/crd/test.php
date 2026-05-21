<?php 
$string = file_get_contents("./articles_topics.json");
$json_a = json_decode($string, true);
// var_dump($json_a);
require_once('../../../wp-load.php');

$args = array(
    'posts_per_page' => -1,
    'pos_type' => 'post',
    'date_query'     => array(
        'after' => array(
            'year'  => 2019,
            'month' => 12,
            'day'   => 30,
        ),
    ),
    'lang' => 'en'
);
$custom_query = new WP_Query( $args );
if ($custom_query->have_posts()) :
    echo $custom_query->post_count;
    echo '<br>';

while ($custom_query->have_posts()) : $custom_query->the_post();
    
    echo get_the_title() . get_the_category_list( __( ', ', 'crd' ) ). '<br>';
endwhile;
endif;
