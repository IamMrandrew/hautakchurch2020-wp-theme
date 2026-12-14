<?php
/**
 *
 * The template for displaying front page
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package hautakchurch
 */

get_header();
?>
    <div class="front-page">
        <section class="hero" style="background-image: url('<?php echo wp_get_attachment_url(get_theme_mod('hero-image')) ?>');">
            <div class="container">
                <div class="text-wrapper">
                    <?php $h1Heading = get_theme_mod('h1-heading'); if ($h1Heading != '') echo '<h1 id="h1Heading">'.$h1Heading.'</h1>' ?>
                    <?php $h1Heading2 = get_theme_mod('h1-heading-2'); if ($h1Heading2 != '') echo '<h1 id="h1Heading-2">'.$h1Heading2.'</h1>' ?>
                    <?php $h1Heading3 = get_theme_mod('h1-heading-3'); if ($h1Heading3 != '') echo '<h1 id="h1Heading-3">'.$h1Heading3.'</h1>' ?>
                    <?php $h2Heading = get_theme_mod('h2-heading'); if ($h2Heading != '') echo '<h2 id="h2Heading">'.$h2Heading.'</h2>' ?>
                    <a class="btn" href="<?php echo get_page_link( get_page_by_title( "加入我們" )->ID ); ?>">加入我們 <i class="fas fa-arrow-circle-right"></i></a>
                    <a class="btn" id="stream-link" href="<?php echo get_theme_mod('stream-link') ?>">觀看直播 <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </section>

        <section class="jumbotron-news jumbotron">
            <div class="container">
                
                <div class="col-lg-4">
                <div class="card card-intro">
                    <h3>最新消息</h3>
                    <p>在此關注教會的最新消息，教會將在此發放最新消息，請時常留意網頁更新</p>
                    <a class="btn" href="<?php echo get_category_link( get_cat_ID('最新消息')); ?>">閱讀更多最新消息 <i class="fas fa-arrow-circle-right"></i></a>
                </div>
                </div>

                <div class="col-lg-8">
                <div class="glider-contain">
                    <div class="glider glider1">
                    <?php 
                        query_posts( array(
                            'category_name'  => '最新消息',
                            'posts_per_page' => 4
                        ) );

                        if (have_posts()) :
                            while (have_posts()):
                                the_post();
                                get_template_part('template-parts/content', 'news');
                            endwhile;
                        endif;
                    ?>
                    </div>
                <div class="glider-arrow-container">
                    <button aria-label="Previous" class="glider-prev glider-prev-1"><i class="fas fa-chevron-circle-left"></i></button>
                    <button aria-label="Next" class="glider-next glider-next-1"><i class="fas fa-chevron-circle-right"></i></button>
                </div>
                </div>
                </div>
            </div>
        </section>
        <?php
            $eventsQuery = new WP_Query( array(
                'post_type'      => 'events',
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
                'posts_per_page' => 8,
                'no_found_rows'  => true,
            ) );

            if ( $eventsQuery->have_posts() ) :
        ?>
        <div id="jumbotron-event"></div>
        <section class="jumbotron-event events-carousel" aria-labelledby="latest-events-heading">
            <div class="container">
                <div class="events-heading">
                    <h3 id="latest-events-heading">最新活動</h3>
                    <div class="events-controls" hidden>
                        <button type="button" class="glider-prev events-prev" aria-label="上一個活動" aria-controls="latest-events-track"><svg class="events-arrow-icon" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) --><path d="M256 504C119 504 8 393 8 256S119 8 256 8s248 111 248 248-111 248-248 248zM142.1 273l135.5 135.5c9.4 9.4 24.6 9.4 33.9 0l17-17c9.4-9.4 9.4-24.6 0-33.9L226.9 256l101.6-101.6c9.4-9.4 9.4-24.6 0-33.9l-17-17c-9.4-9.4-24.6-9.4-33.9 0L142.1 239c-9.4 9.4-9.4 24.6 0 34z"/></svg></button>
                        <button type="button" class="glider-next events-next" aria-label="下一個活動" aria-controls="latest-events-track"><svg class="events-arrow-icon" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) --><path d="M256 8c137 0 248 111 248 248S393 504 256 504 8 393 8 256 119 8 256 8zm113.9 231L234.4 103.5c-9.4-9.4-24.6-9.4-33.9 0l-17 17c-9.4 9.4-9.4 24.6 0 33.9L285.1 256 183.5 357.6c-9.4 9.4-9.4 24.6 0 33.9l17 17c9.4 9.4 24.6 9.4 33.9 0L369.9 273c9.4-9.4 9.4-24.6 0-34z"/></svg></button>
                    </div>
                </div>
                <ul id="latest-events-track" class="events-track" tabindex="0" aria-label="最新活動海報，可左右捲動">
                    <?php while ( $eventsQuery->have_posts() ) : $eventsQuery->the_post(); ?>
                    <li class="event-card">
                        <a class="event-card-link" href="<?php the_permalink(); ?>">
                            <div class="event-poster">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'full', array( 'class' => 'event-poster-image', 'alt' => '', 'loading' => 'lazy' ) ); ?>
                                <?php else : ?>
                                    <span class="event-poster-placeholder">活動詳情</span>
                                <?php endif; ?>
                            </div>
                            <div class="event-details">
                                <h4><?php the_title(); ?></h4>
                                <?php $event_time = get_post_meta( get_the_ID(), '_time_value_key', true ); ?>
                                <?php if ( $event_time ) : ?>
                                    <p class="time"><span>日期：</span><?php echo esc_html( $event_time ); ?></p>
                                <?php endif; ?>
                                <?php $event_location = get_post_meta( get_the_ID(), '_location_value_key', true ); ?>
                                <?php if ( $event_location ) : ?>
                                    <p class="location"><span>地點：</span><?php echo esc_html( $event_location ); ?></p>
                                <?php endif; ?>
                                <span class="event-details-link">查看活動詳情 <span aria-hidden="true">&#8594;</span></span>
                            </div>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
                <a class="btn events-more" href="<?php echo esc_url( get_post_type_archive_link( 'events' ) ); ?>">瀏覽更多活動 <i class="fas fa-arrow-circle-right" aria-hidden="true"></i></a>
            </div>
        </section>
        <?php
            endif;
            wp_reset_postdata();
        ?>
        <section class="jumbotron-verse">
            <div class="text-wrapper">
                <h3>了解我們</h3>
                <h4>「你們要嘗嘗主恩的滋味，便知道祂是美善；投靠祂的人有福了！」<br>( 詩 三十四 8 )</h4>
                <a class="btn" href="<?php echo get_page_link( get_page_by_title( "加入我們" )->ID ); ?>">加入我們 <i class="fas fa-arrow-circle-right"></i></a>
                <a class="btn" href="<?php echo get_page_link( get_page_by_title( "聯絡我們" )->ID ); ?>">聯絡我們 <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </section>
        
        <section class="jumbotron-notice jumbotron">
            <div class="container">
                
                <div class="col-lg-4">
                <div class="card card-intro">
                <h3>其他資訊</h3>
                    <p>在此關注教會的其他資訊，教會將在此發放其他資訊 ，請時常留意網頁更新</p>
                    <a class="btn" href="<?php echo get_category_link( get_cat_ID('其他資訊')); ?>">閱讀更多其他資訊 <i class="fas fa-arrow-circle-right"></i></a>
                </div>
                </div>

                <div class="col-lg-8">
                <div class="glider-contain">
                    <div class="glider glider2">
                    <?php 
                        query_posts( array(
                            'category_name'  => '其他資訊',
                            'posts_per_page' => 4
                        ) );

                        if (have_posts()) :
                            while (have_posts()):
                                the_post();
                                get_template_part('template-parts/content', 'notice');
                            endwhile;
                        endif;
                    ?>
                    </div>
                <div class="glider-arrow-container">
                    <button aria-label="Previous" class="glider-prev glider-prev-2"><i class="fas fa-chevron-circle-left"></i></button>
                    <button aria-label="Next" class="glider-next glider-next-2"><i class="fas fa-chevron-circle-right"></i></button>
                </div>
                </div>
                </div>
            </div>
        </section>
        
        <script>

        new Glider(document.querySelector('.glider1'), {
            slidesToShow: 1,
            draggable: true,
            dragVelocity: 1,
            arrows: {
                prev: '.glider-prev-1',
                next: '.glider-next-1'
            },
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2.2,
                    }
                }, {
                    breakpoint: 1440,
                    settings: {
                        slidesToShow: 2.5,
                    }
                }, {
                    breakpoint: 1700,
                    settings: {
                        slidesToShow: 2.8,
                    }
                }
            ]
        });

        new Glider(document.querySelector('.glider2'), {
            slidesToShow: 1,
            draggable: true,
            dragVelocity: 1,
            arrows: {
                prev: '.glider-prev-2',
                next: '.glider-next-2'
            },
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2.2,
                    }
                }, {
                    breakpoint: 1440,
                    settings: {
                        slidesToShow: 2.5,
                    }
                }, {
                    breakpoint: 1700,
                    settings: {
                        slidesToShow: 2.8,
                    }
                }
            ]
        });
        </script>

        
        <div class="map" id="map"></div>
    </div>
    <script>
        function initMap() { 
            let map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: 22.3177851, lng: 114.2663983 },
                zoom: 17,
                streetViewControl: false,
                fullscreenControl: false,
                // zoomControl: false
            });

            let marker1 = addMarker({ lat: <?php echo get_theme_mod('marker-1-lat', get_theme_default( 'marker-1-lat' )) ?>, lng: <?php echo get_theme_mod('marker-1-lng', get_theme_default( 'marker-1-lng' )) ?> });
            let marker2 = addMarker({ lat: <?php echo get_theme_mod('marker-2-lat', get_theme_default( 'marker-2-lat' )) ?>, lng: <?php echo get_theme_mod('marker-2-lng', get_theme_default( 'marker-2-lng' )) ?> });
            let marker3 = addMarker({ lat: <?php echo get_theme_mod('marker-3-lat', get_theme_default( 'marker-3-lat' )) ?>, lng: <?php echo get_theme_mod('marker-3-lng', get_theme_default( 'marker-3-lng' )) ?> });

            let infoWindow1 = addInfoWindow(
                '<h3 class="title"><?php echo get_theme_mod('marker-1-title', get_theme_default( 'marker-1-title' )) ?></h3>' +
                '<h3><?php echo get_theme_mod('marker-1-name', get_theme_default( 'marker-1-name' )) ?></h3>' +
                '<p><?php echo get_theme_mod('marker-1-address', get_theme_default( 'marker-1-address' )) ?></p>' + 
                '<p> <i class="fas fa-phone fa-flip-horizontal"></i><?php echo get_theme_mod('marker-1-phone', get_theme_default( 'marker-1-phone' )) ?></p>'
            )
            
            let infoWindow2 = addInfoWindow(
                '<h3 class="title"><?php echo get_theme_mod('marker-2-title', get_theme_default( 'marker-2-title' )) ?></h3>' +
                '<h3><?php echo get_theme_mod('marker-2-name', get_theme_default( 'marker-2-name' )) ?></h3>' +
                '<p><?php echo get_theme_mod('marker-2-address', get_theme_default( 'marker-2-address' )) ?></p>' + 
                '<p> <i class="fas fa-phone fa-flip-horizontal"></i><?php echo get_theme_mod('marker-2-phone', get_theme_default( 'marker-1-phone' )) ?></p>'
            )

            let infoWindow3 = addInfoWindow(
                '<h3 class="title"><?php echo get_theme_mod('marker-3-title', get_theme_default( 'marker-3-title' )) ?></h3>' + 
                "<?php if (get_theme_mod('marker-2-name', get_theme_default( 'marker-3-name' )) != '')echo '<h3>'.get_theme_mod('marker-3-name', get_theme_default( 'marker-3-name' )).'</h3>'?>" +
                '<p><?php echo get_theme_mod('marker-3-address', get_theme_default( 'marker-3-address' )) ?></p>' + 
                '<p> <i class="fas fa-phone fa-flip-horizontal"></i><?php echo get_theme_mod('marker-3-phone', get_theme_default( 'marker-3-phone' )) ?></p>'
            )

            infoWindow1.open(map, marker1);
            infoWindow2.open(map, marker2);
            infoWindow3.open(map, marker3);

            marker1.addListener('click', function() {
                infoWindow1.open(map, marker1);
            });


            marker2.addListener('click', function() {
                infoWindow2.open(map, marker2);
            });


            marker3.addListener('click', function() {
                infoWindow3.open(map, marker3);
            });

            function addInfoWindow(content) {
                let infoWindow = new google.maps.InfoWindow({
                content: content
                });

                return infoWindow;
            }
            
            function addMarker(coord) {
                let marker = new google.maps.Marker({
                    position: coord,
                    map: map,
                    icon: '<?php echo get_template_directory_uri() ?>/img/marker.svg'
                });

                return marker;
            }
        }
    </script>
    <script defer
        src="https://maps.googleapis.com/maps/api/js?key=<?php echo $apikey ?>&callback=initMap">
    </script>

<?php
get_footer();
