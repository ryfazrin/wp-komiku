<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$current_s = get_search_query();
?>

<form role="search" method="get" class="komiku-search-form-simple" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin: 0;">
    <input
        type="search"
        class="komiku-search-input-simple"
        placeholder="Cari komik..."
        value="<?php echo esc_attr( $current_s ); ?>"
        name="s"
        style="padding:4px 8px;min-width:200px;"
    >
    <input type="hidden" name="post_type" value="komik">
    <button type="submit" style="padding:4px 10px;border:0;border-radius:4px;background:#111827;color:#f9fafb;cursor:pointer;font-size:13px;">
        Cari
    </button>
</form>
