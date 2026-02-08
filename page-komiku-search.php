<?php
/**
 * Template Name: Komiku Search
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Ambil parameter dari URL (GET)
$keyword       = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$current_year  = isset( $_GET['komiku_year'] ) ? intval( $_GET['komiku_year'] ) : '';
$current_genre = isset( $_GET['komiku_genre'] ) ? (array) $_GET['komiku_genre'] : [];

// Ambil semua genre untuk pilihan advanced
$all_genres = get_terms( [
    'taxonomy'   => 'genre',
    'hide_empty' => false,
] );

// Ambil nama genre aktif untuk ringkasan
$active_genre_terms = [];
if ( ! empty( $current_genre ) ) {
    $active_genre_terms = get_terms( [
        'taxonomy'   => 'genre',
        'hide_empty' => false,
        'slug'       => $current_genre,
    ] );
}

// Pagination (pakai query param "paged")
$paged = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;

// Bangun query komik
$args = [
    'post_type'      => 'komik',
    'posts_per_page' => 10,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'paged'          => $paged,
];

if ( $keyword ) {
    $args['s'] = $keyword;
}

// Filter taxonomy genre
if ( ! empty( $current_genre ) ) {
    $clean_genres = array_map( 'sanitize_text_field', $current_genre );
    $clean_genres = array_filter( $clean_genres );

    if ( ! empty( $clean_genres ) ) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'genre',
                'field'    => 'slug',
                'terms'    => $clean_genres,
                'operator' => 'IN',
            ],
        ];
    }
}

// Filter tahun (meta _komik_year)
$meta_query = [];
if ( $current_year ) {
    $meta_query[] = [
        'key'     => '_komik_year',
        'value'   => $current_year,
        'compare' => '=',
        'type'    => 'NUMERIC',
    ];
}
if ( ! empty( $meta_query ) ) {
    $args['meta_query'] = $meta_query;
}

$search_query = new WP_Query( $args );
?>

<div class="komik-wrapper">
    <h1><?php the_title(); ?></h1>

    <!-- FORM PENCARIAN + ADVANCED DI HALAMAN INI -->
    <form role="search" method="get" class="komiku-search-form" action="<?php echo esc_url( get_permalink() ); ?>" style="margin: 15px 0;">
        <div style="margin-bottom:8px;">
            <label for="komiku-search-input"><strong>Cari Komik</strong></label><br>
            <input
                type="search"
                id="komiku-search-input"
                class="komiku-search-input"
                placeholder="Judul atau kata kunci..."
                value="<?php echo esc_attr( $keyword ); ?>"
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

        <!-- untuk pagination, tetap pakai GET "paged", jadi tidak perlu hidden khusus di sini -->
        <button type="submit" style="padding:6px 14px;border:0;border-radius:4px;background:#1f2937;color:#f9fafb;cursor:pointer;">
            Cari
        </button>
    </form>

    <!-- Ringkasan kriteria -->
    <div class="komiku-search-summary" style="margin:10px 0 15px;font-size:13px;color:#4b5563;">
        <strong>Kriteria:</strong>
        <?php if ( $keyword ) : ?>
            <span> Kata kunci = "<em><?php echo esc_html( $keyword ); ?></em>"</span>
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

        <?php if ( ! $keyword && empty( $active_genre_terms ) && ! $current_year ) : ?>
            <span> Tidak ada filter khusus (menampilkan semua komik).</span>
        <?php endif; ?>
    </div>

    <!-- HASIL PENCARIAN -->
    <?php if ( $search_query->have_posts() ) : ?>
        <ul class="komik-archive-list">
            <?php while ( $search_query->have_posts() ) : $search_query->the_post();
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
        // Pagination khusus halaman ini (pakai query arg "paged")
        $big  = 999999999;
        $base = str_replace( $big, '%#%', esc_url( add_query_arg( 'paged', $big, get_permalink() ) ) );

        // Tambah juga parameter lain agar tetap terbawa di pagination
        $add_args = [];
        if ( $keyword ) {
            $add_args['s'] = rawurlencode( $keyword );
        }
        if ( $current_year ) {
            $add_args['komiku_year'] = $current_year;
        }
        if ( ! empty( $current_genre ) ) {
            foreach ( $current_genre as $g ) {
                $add_args['komiku_genre[]'][] = $g;
            }
        }

        $pagination = paginate_links( [
            'base'      => $base,
            'format'    => false, // kita sudah pakai base + add_args
            'current'   => max( 1, $paged ),
            'total'     => $search_query->max_num_pages,
            'type'      => 'list',
            'prev_text' => '&laquo; Sebelumnya',
            'next_text' => 'Berikutnya &raquo;',
            'add_args'  => $add_args,
        ] );

        if ( $pagination ) : ?>
            <div class="pagination" style="margin-top:15px;">
                <?php echo $pagination; ?>
            </div>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p>Tidak ditemukan komik sesuai kriteria pencarian.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
