<?php get_header(); ?>

<div class="komik-wrapper">
    <h1>Daftar Komik</h1>

    <?php
    // Ambil semua genre
    $genres = get_terms( [
        'taxonomy'   => 'genre',
        'hide_empty' => false,
    ] );

    // Genre aktif dari query (jika ada ?genre=slug di URL)
    $active_genre_slug = get_query_var( 'genre' );
    ?>

    <?php if ( ! is_wp_error( $genres ) && ! empty( $genres ) ) : ?>
        <div class="komik-genre-filter" style="margin:15px 0;">
            <strong>Filter Genre:</strong>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'komik' ) ); ?>"
               style="margin-left:8px;<?php echo $active_genre_slug ? '' : ' font-weight:bold;'; ?>">
                Semua
            </a>
            <?php foreach ( $genres as $genre ) : ?>
                <?php
                $is_active = ( $active_genre_slug === $genre->slug );
                $url       = add_query_arg(
                    [ 'genre' => $genre->slug ],
                    get_post_type_archive_link( 'komik' )
                );
                ?>
                <a href="<?php echo esc_url( $url ); ?>"
                   style="margin-left:8px;<?php echo $is_active ? ' font-weight:bold;' : ''; ?>">
                    <?php echo esc_html( $genre->name ); ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>
        <ul class="komik-archive-list">
            <?php while ( have_posts() ) : the_post();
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
                            // Tampilkan genre kecil di bawah tahun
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

        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <p>Belum ada komik.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
