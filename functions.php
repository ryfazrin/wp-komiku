<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Setup dasar theme
 */
function komiku_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
}
add_action( 'after_setup_theme', 'komiku_theme_setup' );

/**
 * Enqueue CSS utama theme
 */
function komiku_enqueue_assets() {
    wp_enqueue_style( 'komiku-style', get_stylesheet_uri(), [], '1.0' );
}
add_action( 'wp_enqueue_scripts', 'komiku_enqueue_assets' );

/**
 * Kelas utama untuk CPT Komik & Chapter
 */
class Komiku_Content {
    public function __construct() {
        add_action( 'init', [ $this, 'register_post_types' ] );
        add_action( 'add_meta_boxes', [ $this, 'register_meta_boxes' ] );
        add_action( 'save_post_komik', [ $this, 'save_komik_meta' ] );
        add_action( 'save_post_chapter', [ $this, 'save_chapter_meta' ] );
    }

    /**
     * Register post type: komik & chapter
     */
    public function register_post_types() {
        // Post Type: Komik
        register_post_type( 'komik', [
            'labels' => [
                'name'               => 'Komik',
                'singular_name'      => 'Komik',
                'add_new'            => 'Tambah Komik',
                'add_new_item'       => 'Tambah Komik Baru',
                'edit_item'          => 'Edit Komik',
                'new_item'           => 'Komik Baru',
                'view_item'          => 'Lihat Komik',
                'search_items'       => 'Cari Komik',
                'not_found'          => 'Tidak ada komik',
                'not_found_in_trash' => 'Tidak ada komik di trash',
                'all_items'          => 'Semua Komik',
            ],
            'public'             => true,
            'has_archive'        => true,
            'rewrite'            => [ 'slug' => 'komik' ],
            'menu_icon'          => 'dashicons-book-alt',
            'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
            'show_in_rest'       => true,
        ] );

        // Post Type: Chapter
        register_post_type( 'chapter', [
            'labels' => [
                'name'               => 'Chapter',
                'singular_name'      => 'Chapter',
                'add_new'            => 'Tambah Chapter',
                'add_new_item'       => 'Tambah Chapter Baru',
                'edit_item'          => 'Edit Chapter',
                'new_item'           => 'Chapter Baru',
                'view_item'          => 'Lihat Chapter',
                'search_items'       => 'Cari Chapter',
                'not_found'          => 'Tidak ada chapter',
                'not_found_in_trash' => 'Tidak ada chapter di trash',
                'all_items'          => 'Semua Chapter',
            ],
            'public'             => true,
            'has_archive'        => false,
            'rewrite'            => [ 'slug' => 'chapter' ],
            'menu_icon'          => 'dashicons-media-default',
            'supports'           => [ 'title', 'editor' ],
            'show_in_rest'       => true,
        ] );

        // Taxonomy: Genre untuk Komik
        register_taxonomy(
            'genre',
            [ 'komik' ],
            [
                'labels' => [
                    'name'              => 'Genre',
                    'singular_name'     => 'Genre',
                    'search_items'      => 'Cari Genre',
                    'all_items'         => 'Semua Genre',
                    'edit_item'         => 'Edit Genre',
                    'update_item'       => 'Update Genre',
                    'add_new_item'      => 'Tambah Genre Baru',
                    'new_item_name'     => 'Nama Genre Baru',
                    'menu_name'         => 'Genre',
                ],
                'public'            => true,
                'hierarchical'      => true, // seperti kategori (bisa parent/child)
                'show_admin_column' => true, // kolom Genre di list Komik
                'show_in_rest'      => true, // supaya bisa dipakai di editor modern/API
                'rewrite'           => [
                    'slug'         => 'genre',
                    'with_front'   => true,
                    'hierarchical' => true,
                ],
            ]
        );
    }


    /**
     * Meta Box untuk Komik & Chapter
     */
    public function register_meta_boxes() {
        // Info Komik
        add_meta_box(
            'komik_info',
            'Info Komik',
            [ $this, 'komik_meta_box_html' ],
            'komik',
            'normal',
            'high'
        );

        // Info Chapter
        add_meta_box(
            'chapter_info',
            'Info Chapter',
            [ $this, 'chapter_meta_box_html' ],
            'chapter',
            'normal',
            'high'
        );
    }

    /**
     * Tampilan meta box di Komik
     */
    public function komik_meta_box_html( $post ) {
        wp_nonce_field( 'komik_info_nonce', 'komik_info_nonce' );

        $author = get_post_meta( $post->ID, '_komik_author', true );
        $status = get_post_meta( $post->ID, '_komik_status', true ); // ongoing / completed
        $year   = get_post_meta( $post->ID, '_komik_year', true );
        ?>

        <p>
            <label for="komik_author"><strong>Author / Artist</strong></label><br>
            <input type="text" name="komik_author" id="komik_author" value="<?php echo esc_attr( $author ); ?>" class="widefat">
        </p>

        <p>
            <label for="komik_status"><strong>Status</strong></label><br>
            <select name="komik_status" id="komik_status">
                <option value="">- Pilih Status -</option>
                <option value="ongoing" <?php selected( $status, 'ongoing' ); ?>>Ongoing</option>
                <option value="completed" <?php selected( $status, 'completed' ); ?>>Completed</option>
            </select>
        </p>

        <p>
            <label for="komik_year"><strong>Tahun Rilis</strong></label><br>
            <input type="number" name="komik_year" id="komik_year" value="<?php echo esc_attr( $year ); ?>" min="1900" max="2100">
        </p>

        <?php
    }

    /**
     * Tampilan meta box di Chapter
     */
    public function chapter_meta_box_html( $post ) {
        wp_nonce_field( 'chapter_info_nonce', 'chapter_info_nonce' );

        $chapter_number = get_post_meta( $post->ID, '_chapter_number', true );
        $parent_komik   = get_post_meta( $post->ID, '_chapter_komik_id', true );

        // Ambil semua Komik untuk dropdown
        $komik_list = get_posts( [
            'post_type'      => 'komik',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        ] );
        ?>

        <p>
            <label for="chapter_number"><strong>Nomor Chapter</strong></label><br>
            <input type="number" name="chapter_number" id="chapter_number" value="<?php echo esc_attr( $chapter_number ); ?>" min="1" step="1">
        </p>

        <p>
            <label for="chapter_komik_id"><strong>Komik Induk</strong></label><br>
            <select name="chapter_komik_id" id="chapter_komik_id" class="widefat">
                <option value="">- Pilih Komik -</option>
                <?php if ( $komik_list ) : ?>
                    <?php foreach ( $komik_list as $komik ) : ?>
                        <option value="<?php echo esc_attr( $komik->ID ); ?>" <?php selected( $parent_komik, $komik->ID ); ?>>
                            <?php echo esc_html( $komik->post_title ); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </p>

        <?php
    }

    /**
     * Simpan meta Komik
     */
    public function save_komik_meta( $post_id ) {
        if ( ! isset( $_POST['komik_info_nonce'] ) || ! wp_verify_nonce( $_POST['komik_info_nonce'], 'komik_info_nonce' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( isset( $_POST['komik_author'] ) ) {
            update_post_meta( $post_id, '_komik_author', sanitize_text_field( $_POST['komik_author'] ) );
        }

        if ( isset( $_POST['komik_status'] ) ) {
            update_post_meta( $post_id, '_komik_status', sanitize_text_field( $_POST['komik_status'] ) );
        }

        if ( isset( $_POST['komik_year'] ) ) {
            update_post_meta( $post_id, '_komik_year', intval( $_POST['komik_year'] ) );
        }
    }

    /**
     * Simpan meta Chapter
     */
    public function save_chapter_meta( $post_id ) {
        if ( ! isset( $_POST['chapter_info_nonce'] ) || ! wp_verify_nonce( $_POST['chapter_info_nonce'], 'chapter_info_nonce' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( isset( $_POST['chapter_number'] ) ) {
            update_post_meta( $post_id, '_chapter_number', intval( $_POST['chapter_number'] ) );
        }

        if ( isset( $_POST['chapter_komik_id'] ) ) {
            update_post_meta( $post_id, '_chapter_komik_id', intval( $_POST['chapter_komik_id'] ) );
        }
    }
}

new Komiku_Content();

/**
 * Nonaktifkan Gutenberg (block editor) untuk post type "chapter"
 */
function komiku_disable_gutenberg_for_chapter( $use_block_editor, $post_type ) {
    if ( $post_type === 'chapter' ) {
        return false; // pakai editor klasik
    }

    return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'komiku_disable_gutenberg_for_chapter', 10, 2 );

/**
 * Shortcode: [komiku_genre genre="action" limit="10"]
 * - genre: slug genre (optional). Jika kosong, tampilkan semua komik.
 * - limit: jumlah komik (default 10).
 */
function komiku_genre_shortcode( $atts ) {
    $atts = shortcode_atts(
        [
            'genre' => '',
            'limit' => 10,
        ],
        $atts,
        'komiku_genre'
    );

    $genre_slug = sanitize_text_field( $atts['genre'] );
    $limit      = intval( $atts['limit'] );
    if ( $limit <= 0 ) {
        $limit = 10;
    }

    $args = [
        'post_type'      => 'komik',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if ( $genre_slug ) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'genre',
                'field'    => 'slug',
                'terms'    => $genre_slug,
            ],
        ];
    }

    $q = new WP_Query( $args );

    if ( ! $q->have_posts() ) {
        return '<p>Tidak ada komik untuk genre ini.</p>';
    }

    ob_start();
    ?>
    <div class="komiku-shortcode-wrapper">
        <ul class="komik-archive-list">
            <?php while ( $q->have_posts() ) : $q->the_post();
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
            <?php endwhile; wp_reset_postdata(); ?>
        </ul>
    </div>
    <?php

    return ob_get_clean();
}
add_shortcode( 'komiku_genre', 'komiku_genre_shortcode' );

/**
 * Modifikasi query search:
 * - Batasi hanya ke post_type "komik"
 * - Tambahkan filter komiku_genre[] dan komiku_year (meta _komik_year)
 */
function komiku_modify_search_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( $query->is_search() ) {

        // Selalu cari di post_type "komik"
        $query->set( 'post_type', 'komik' );

        // ====== Filter genre (taxonomy) dari GET komiku_genre[] ======
        $tax_query = [];

        if ( ! empty( $_GET['komiku_genre'] ) ) {
            $genres = $_GET['komiku_genre'];

            if ( ! is_array( $genres ) ) {
                $genres = [ $genres ];
            }

            // bersihkan slug
            $genres = array_map( 'sanitize_text_field', $genres );
            $genres = array_filter( $genres );

            if ( ! empty( $genres ) ) {
                $tax_query[] = [
                    'taxonomy' => 'genre',
                    'field'    => 'slug',
                    'terms'    => $genres,
                    'operator' => 'IN', // salah satu genre yang dipilih
                ];
            }
        }

        if ( ! empty( $tax_query ) ) {
            $query->set( 'tax_query', $tax_query );
        }

        // ====== Filter tahun (meta _komik_year) dari GET komiku_year ======
        $meta_query = [];

        if ( ! empty( $_GET['komiku_year'] ) ) {
            $year = intval( $_GET['komiku_year'] );
            if ( $year > 0 ) {
                $meta_query[] = [
                    'key'     => '_komik_year',
                    'value'   => $year,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ];
            }
        }

        if ( ! empty( $meta_query ) ) {
            $query->set( 'meta_query', $meta_query );
        }
    }
}
add_action( 'pre_get_posts', 'komiku_modify_search_query' );

/**
 * Shortcode: [komiku_latest limit="10"]
 * Menampilkan daftar komik terbaru.
 * - limit: jumlah komik (default 10)
 */
function komiku_latest_shortcode( $atts ) {
    $atts = shortcode_atts(
        [
            'limit' => 10,
        ],
        $atts,
        'komiku_latest'
    );

    $limit = intval( $atts['limit'] );
    if ( $limit <= 0 ) {
        $limit = 10;
    }

    $args = [
        'post_type'      => 'komik',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    $q = new WP_Query( $args );

    if ( ! $q->have_posts() ) {
        return '<p>Belum ada komik.</p>';
    }

    ob_start();
    ?>
    <div class="komiku-shortcode-latest">
        <ul class="komik-archive-list">
            <?php while ( $q->have_posts() ) : $q->the_post();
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
            <?php endwhile; wp_reset_postdata(); ?>
        </ul>
    </div>
    <?php

    return ob_get_clean();
}
add_shortcode( 'komiku_latest', 'komiku_latest_shortcode' );

/**
 * Widget: Latest Komik
 */
class Komiku_Latest_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'komiku_latest_widget',
            'Komiku – Latest Komik',
            [ 'description' => 'Menampilkan daftar komik terbaru.' ]
        );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget'];

        $title = ! empty( $instance['title'] ) ? $instance['title'] : 'Komik Terbaru';
        $limit = ! empty( $instance['limit'] ) ? intval( $instance['limit'] ) : 5;
        if ( $limit <= 0 ) {
            $limit = 5;
        }

        echo $args['before_title'] . apply_filters( 'widget_title', $title ) . $args['after_title'];

        $q = new WP_Query( [
            'post_type'      => 'komik',
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );

        if ( $q->have_posts() ) {
            echo '<ul class="komik-archive-list">';
            while ( $q->have_posts() ) {
                $q->the_post();
                $year = get_post_meta( get_the_ID(), '_komik_year', true );
                echo '<li class="komik-archive-item">';
                echo '<div>';
                echo '<a href="' . esc_url( get_permalink() ) . '"><strong>' . esc_html( get_the_title() ) . '</strong></a>';
                if ( $year ) {
                    echo '<div class="komik-archive-meta"><span>' . esc_html( $year ) . '</span></div>';
                }
                echo '</div>';
                echo '</li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p>Belum ada komik.</p>';
        }

        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = isset( $instance['title'] ) ? $instance['title'] : 'Komik Terbaru';
        $limit = isset( $instance['limit'] ) ? intval( $instance['limit'] ) : 5;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">Judul:</label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>">Jumlah komik ditampilkan:</label>
            <input class="small-text"
                   id="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'limit' ) ); ?>"
                   type="number"
                   value="<?php echo esc_attr( $limit ); ?>"
                   min="1">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance          = [];
        $instance['title'] = sanitize_text_field( $new_instance['title'] );
        $instance['limit'] = intval( $new_instance['limit'] );
        return $instance;
    }
}

/**
 * Register widget
 */
function komiku_register_widgets() {
    register_widget( 'Komiku_Latest_Widget' );
}
add_action( 'widgets_init', 'komiku_register_widgets' );
