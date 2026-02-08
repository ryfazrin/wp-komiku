<?php get_header(); ?>

<div class="chapter-wrapper">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            $chapter_number = get_post_meta( get_the_ID(), '_chapter_number', true );
            $komik_id       = get_post_meta( get_the_ID(), '_chapter_komik_id', true );
            $komik_link     = $komik_id ? get_permalink( $komik_id ) : '';
            $komik_title    = $komik_id ? get_the_title( $komik_id ) : '';
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="chapter-header">
                    <?php if ( $komik_id ) : ?>
                        <p class="chapter-breadcrumb">
                            <a href="<?php echo esc_url( $komik_link ); ?>">
                                <?php echo esc_html( $komik_title ); ?>
                            </a>
                            ›
                            <?php if ( $chapter_number ) : ?>
                                Chapter <?php echo esc_html( $chapter_number ); ?>
                            <?php else : ?>
                                <?php the_title(); ?>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>

                    <h1 class="chapter-title">
                        <?php
                        if ( $chapter_number ) {
                            echo 'Chapter ' . esc_html( $chapter_number ) . ' - ';
                        }
                        the_title();
                        ?>
                    </h1>
                </div>

                <div class="chapter-content">
                    <?php the_content(); ?>
                </div>

                <div class="chapter-navigation">
                    <?php
                    if ( $komik_id && $chapter_number ) {

                        $current_number = intval( $chapter_number );

                        // Chapter sebelumnya
                        $prev_chapter = new WP_Query( [
                            'post_type'      => 'chapter',
                            'posts_per_page' => 1,
                            'meta_query'     => [
                                'relation' => 'AND',
                                [
                                    'key'   => '_chapter_komik_id',
                                    'value' => $komik_id,
                                ],
                                [
                                    'key'     => '_chapter_number',
                                    'value'   => $current_number,
                                    'type'    => 'NUMERIC',
                                    'compare' => '<',
                                ],
                            ],
                            'orderby'        => 'meta_value_num',
                            'order'          => 'DESC',
                        ] );

                        // Chapter berikutnya
                        $next_chapter = new WP_Query( [
                            'post_type'      => 'chapter',
                            'posts_per_page' => 1,
                            'meta_query'     => [
                                'relation' => 'AND',
                                [
                                    'key'   => '_chapter_komik_id',
                                    'value' => $komik_id,
                                ],
                                [
                                    'key'     => '_chapter_number',
                                    'value'   => $current_number,
                                    'type'    => 'NUMERIC',
                                    'compare' => '>',
                                ],
                            ],
                            'orderby'        => 'meta_value_num',
                            'order'          => 'ASC',
                        ] );
                        ?>

                        <div class="chapter-nav-links">
                            <div class="chapter-prev">
                                <?php if ( $prev_chapter->have_posts() ) : $prev_chapter->the_post(); ?>
                                    &laquo; <a href="<?php the_permalink(); ?>">Chapter Sebelumnya</a>
                                <?php endif; wp_reset_postdata(); ?>
                            </div>

                            <div class="chapter-back">
                                <?php if ( $komik_id ) : ?>
                                    <a href="<?php echo esc_url( $komik_link ); ?>">Kembali ke daftar chapter</a>
                                <?php endif; ?>
                            </div>

                            <div class="chapter-next">
                                <?php if ( $next_chapter->have_posts() ) : $next_chapter->the_post(); ?>
                                    <a href="<?php the_permalink(); ?>">Chapter Berikutnya</a> &raquo;
                                <?php endif; wp_reset_postdata(); ?>
                            </div>
                        </div>

                    <?php } ?>
                </div>

            </article>

        <?php endwhile;
    endif;
    ?>
</div>

<?php get_footer(); ?>
