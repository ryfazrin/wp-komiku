<?php get_header(); ?>

<div class="komik-wrapper">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            $author = get_post_meta( get_the_ID(), '_komik_author', true );
            $status = get_post_meta( get_the_ID(), '_komik_status', true );
            $year   = get_post_meta( get_the_ID(), '_komik_year', true );
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1 class="komik-title"><?php the_title(); ?></h1>

                <div class="komik-meta">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="komik-cover">
                            <?php the_post_thumbnail( 'medium' ); ?>
                        </div>
                    <?php endif; ?>

                    <ul class="komik-info">
                        <?php if ( $author ) : ?>
                            <li><strong>Author:</strong> <?php echo esc_html( $author ); ?></li>
                        <?php endif; ?>
                        <?php if ( $status ) : ?>
                            <li><strong>Status:</strong>
                                <span class="badge <?php echo esc_attr( $status ); ?>">
                                    <?php echo esc_html( ucfirst( $status ) ); ?>
                                </span>
                            </li>
                        <?php endif; ?>
                        <?php if ( $year ) : ?>
                            <li><strong>Tahun Rilis:</strong> <?php echo esc_html( $year ); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="komik-sinopsis">
                    <?php the_content(); ?>
                </div>

                <hr>

                <h2>Daftar Chapter</h2>

                <?php
                $chapters = new WP_Query( [
                    'post_type'      => 'chapter',
                    'posts_per_page' => -1,
                    'meta_key'       => '_chapter_komik_id',
                    'meta_value'     => get_the_ID(),
                    'orderby'        => 'meta_value_num',
                    'order'          => 'ASC',
                ] );

                if ( $chapters->have_posts() ) : ?>
                    <ul class="chapter-list">
                        <?php while ( $chapters->have_posts() ) : $chapters->the_post();
                            $chapter_number = get_post_meta( get_the_ID(), '_chapter_number', true );
                            ?>
                            <li>
                                <a href="<?php the_permalink(); ?>">
                                    <?php
                                    if ( $chapter_number ) {
                                        echo 'Chapter ' . esc_html( $chapter_number ) . ': ';
                                    }
                                    the_title();
                                    ?>
                                </a>
                                <span>
                                    <?php echo get_the_date(); ?>
                                </span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p>Belum ada chapter untuk komik ini.</p>
                <?php endif; ?>

            </article>

        <?php endwhile;
    endif;
    ?>
</div>

<?php get_footer(); ?>
