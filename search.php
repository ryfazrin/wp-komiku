<?php
get_header();

$current_s     = get_search_query();
$current_year  = isset( $_GET['komiku_year'] ) ? intval( $_GET['komiku_year'] ) : '';
$current_genre = isset( $_GET['komiku_genre'] ) ? (array) $_GET['komiku_genre'] : [];

// Ambil semua genre untuk pilihan advanced
$all_genres = get_terms( [
    'taxonomy'   => 'genre',
    'hide_empty' => false,
] );

$active_genre_terms = [];
if ( ! empty( $current_genre ) ) {
    $active_genre_terms = get_terms( [
        'taxonomy'   => 'genre',
        'hide_empty' => false,
        'slug'       => $current_genre,
    ] );
}
?>

<div class="komik-wrapper">
    <h1>Hasil Pencarian Komik</h1>

    <!-- FORM PENCARIAN + ADVANCED HANYA DI HALAMAN INI -->
    <form role="search" method="get" class="komiku-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin: 15px 0;">
        <div style="margin-bottom:8px;">
            <label for="komiku-search-input"><strong>Cari Komik</strong></label><br>
            <input
                type="search"
                id="komiku-search-input"
                class="komiku-search-input"
                placeholder="Judul atau kata kunci..."
                value="<?php echo esc_attr( $current_s ); ?>"
                name="s"
                style="width:100%;max-width:400px;padding:6px 8px;"
            >
        </div>

        <div class="komiku-search-advanced" style="margin-bottom:8px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:4px;background:#f9fafb;">
            <div style="margin-bottom:8px;">
                <strong>Mode Advanced</strong>
            </div>

            <?php if ( ! is_wp_error( $all_genres ) && ! empty( $all_genres ) ) : ?>
                <div style="margin-bottom:8px;">
                    <label for="komiku-genre-select"><strong>Genre (bisa pilih lebih dari satu)</strong></label><br>
                    <select
                        id="komiku-genre-select"
                        name="komiku_genre[]"
                        multiple
                        style="width:100%;max-width:400px;min-height:90px;padding:4px;"
                    >
                        <?php foreach ( $all_genres as $genre ) : ?>
                            <option value="<?php echo esc_attr( $genre->slug ); ?>"
                                <?php selected( in_array( $genre->slug, $current_genre, true ) ); ?>>
                                <?php echo esc_html( $genre->name ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div style="font-size:11px;color:#6b7280;margin-top:4px;">
                        Tekan Ctrl (Windows) / Cmd (Mac) untuk memilih lebih dari satu genre.
                    </div>
                </div>
            <?php endif; ?>

            <div style="margin-bottom:8px;">
                <label for="komiku-year-input"><strong>Tahun Rilis</strong></label><br>
                <input
                    type="number"
                    id="komiku-year-input"
                    name="komiku_year"
                    value="<?php echo $current_year ? esc_attr( $current_year ) : ''; ?>"
                    min="1900"
                    max="2100"
                    style="width:120px;padding:4px 6px;"
                >
            </div>
        </div>

        <!-- pastikan search hanya untuk post_type komik -->
        <input type="hidden" name="post_type" value="komik">

        <button type="submit" style="padding:6px 14px;border:0;border-radius:4px;background:#1f2937;color:#f9fafb;cursor:pointer;">
            Cari
        </button>
    </form>

    <!-- Ringkasan kriteria -->
    <div class="komiku-search-summary" style="margin:10px 0 15px;font-size:13px;color:#4b5563;">
        <strong>Kriteria:</strong>
        <?php if ( $current_s ) : ?>
            <span> Kata kunci = "<em><?php echo esc_html( $current_s ); ?></em>"</span>
        <?php endif; ?>

        <?php
        if ( ! empty( $active_genre_terms ) && ! is_wp_error( $active_genre_terms ) ) :
            $names = wp_list_pluck( $active_genre_terms, 'name' );
            ?>
            <span> · Genre = <?php echo esc_html( implode( ', ', $names ) ); ?></span>
        <?php endif; ?>

        <?php if ( $current_year ) : ?>
            <span> · Tahun = <?php echo esc_html( $current_year ); ?></span>
        <?php endif; ?>

        <?php if ( ! $current_s && empty( $active_genre_terms ) && ! $current_year ) : ?>
            <span> Tidak ada filter khusus (menampilkan semua komik).</span>
        <?php endif; ?>
    </div>

    <!-- HASIL PENCARIAN -->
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
        <p>Tidak ditemukan komik sesuai kriteria pencarian.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
