<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
</div><!-- .komiku-container -->

<footer class="site-footer">
    <div class="site-footer-inner" style="flex-direction:column;align-items:flex-start;gap:12px;">
      
        <div class="footer-latest-komik" style="width:100%;">
            <h2 style="font-size:14px;margin:0 0 6px;">Komik Terbaru</h2>
            <?php
            // Tampilkan 5 komik terbaru di footer
            echo do_shortcode( '[komiku_latest limit="5"]' );
            ?>
        </div>

        <div style="width:100%;display:flex;justify-content:space-between;align-items:center;gap:8px;">
            <div>
                &copy; <?php echo date_i18n( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. Semua hak dilindungi.
            </div>
            <div>
                Theme: Komiku.
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
