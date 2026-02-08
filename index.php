<?php get_header(); ?>

<div class="komik-wrapper">
    <h1>Komik Terbaru</h1>

    <?php
    // Ambil nomor halaman saat ini
    $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;

    // Query komik dengan pagination
    $komik_query = new WP_Query( [
        'post_type'      => 'komik',
        'posts_per_page' => 1, // jumlah per halaman
        // 'posts_per_page' => get_option( 'posts_per_page' ),
        'orderby'        => 'date',
        'order'          => 'DESC',
        'paged'          => $paged,
    ] );

    if ( $komik_query->have_posts() ) : ?>
        <ul class="komik-archive-list">
            <?php while ( $komik_query->have_posts() ) : $komik_query->the_post();
                $status = get_post_meta( get_the_ID(), '_komik_status', true );
                $year   = get_post_meta( get_the_ID(), '_komik_year', true );
                ?>
                <li class="komik-archive-item">
                    <div>
                        <a href="<?php the_permalink(); ?>"><strong><?php the_title(); ?></strong></a>
                        <div class="komik-archive-meta">
                            <?php if ( $year ) : ?>
                                <span><?php echo esc_html( $year ); ?></span>
                            <?php endif; ?>

                            <?php
                            $item_genres = get_the_terms( get_the_ID(), 'genre' );
                            if ( ! is_wp_error( $item_genres ) && ! empty( $item_genres ) ) :
                                ?>
                                <span> ·
                                    <?php
                                    $names = wp_list_pluck( $item_genres, 'name' );
                                    echo esc_html( implode( ', ', $names ) );
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <?php if ( $status ) : ?>
                            <span class="badge <?php echo esc_attr( $status ); ?>">
                                <?php echo esc_html( ucfirst( $status ) ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>

        <?php
        // Pagination
        $big = 999999999; // angka dummy untuk base
        $pagination = paginate_links( [
            'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format'    => '?paged=%#%',
            'current'   => max( 1, $paged ),
            'total'     => $komik_query->max_num_pages,
            'type'      => 'list',
            'prev_text' => '&laquo; Sebelumnya',
            'next_text' => 'Berikutnya &raquo;',
        ] );

        if ( $pagination ) : ?>
            <div class="pagination" style="margin-top:15px;">
                <?php echo $pagination; ?>
            </div>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p>Belum ada komik.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
