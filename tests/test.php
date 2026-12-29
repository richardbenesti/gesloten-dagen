<?php
/** Run: php tests/test.php  (no WordPress needed; WordPress functions are stubbed) */
error_reporting( E_ALL );
set_error_handler( function ( $no, $msg, $f, $l ) { echo "PHP WARNING: $msg ($f:$l)\n"; exit( 1 ); } );
define( 'ABSPATH', __DIR__ );
class WooCommerce {}
$GLOBALS['now'] = '2026-12-25'; $GLOBALS['page'] = 'menu'; $GLOBALS['nocache'] = 0; $GLOBALS['opt'] = array(); $GLOBALS['hooks'] = array(); $GLOBALS['errors'] = array();
function current_time( $f ) { return gmdate( $f, strtotime( $GLOBALS['now'] . ' 12:00 UTC' ) ); }
function get_option( $k, $d = false ) { return $k === ( $GLOBALS['key'] ?? 'gesloten_dagen' ) && $GLOBALS['opt'] ? $GLOBALS['opt'] : $d; }
function wp_parse_args( $a, $d ) { return array_merge( $d, $a ); }
function __( $s ) { return $s; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_textarea( $s ) { return esc_html( $s ); }
function esc_html__( $s ) { return esc_html( $s ); }
function esc_html_e( $s ) { echo esc_html( $s ); }
function esc_attr_e( $s ) { echo esc_html( $s ); }
function wp_json_encode( $v, $f = 0 ) { return json_encode( $v, $f ); }
function sanitize_text_field( $s ) { return is_string( $s ) ? trim( strip_tags( $s ) ) : ''; }
function sanitize_hex_color( $s ) { return preg_match( '/^#([a-f0-9]{3}){1,2}$/i', $s ) ? $s : ''; }
function add_action( $h, $c, $p = 10 ) { $GLOBALS['hooks'][] = $h; $GLOBALS['actions'][ $h ] = $c; }
function add_filter( $h, $c, $p = 10 ) { $GLOBALS['hooks'][] = $h; }
function remove_action() {}
function add_settings_error( $a, $b, $m ) { $GLOBALS['errors'][] = $m; }
function esc_url( $s ) { return esc_html( $s ); }
function get_site_transient() { return $GLOBALS['transient'] ?? false; }
function wp_remote_get( $u ) { $GLOBALS['url'] = $u; return $GLOBALS['http']; }
function is_wp_error( $r ) { return null === $r; }
function wp_remote_retrieve_response_code( $r ) { return $r[0]; }
function wp_remote_retrieve_body( $r ) { return $r[1]; }
function settings_errors() {} function settings_fields() {} function submit_button() {} function wp_dropdown_pages() {}
function checked( $v ) { echo $v ? 'checked' : ''; }
function is_page() { return 'menu' === $GLOBALS['page']; } function is_shop() { return 'shop' === $GLOBALS['page']; }
function is_product() { return 'product' === $GLOBALS['page']; } function is_product_category() { return 'category' === $GLOBALS['page']; }
function is_checkout() { return 'checkout' === $GLOBALS['page']; }
function get_posts() { return array( (object) array( 'ID' => 7, 'post_title' => 'Cola' ), (object) array( 'ID' => 9, 'post_title' => 'Wijn <b>' ) ); }
function get_the_terms( $id ) { return 9 === $id ? array( (object) array( 'name' => 'Dranken' ) ) : false; }
function wp_specialchars_decode( $s, $f ) { return htmlspecialchars_decode( $s, $f ); }
class Cart { public $ids = array(); function get_cart() { return array_map( function ( $id ) { return array( 'product_id' => $id, 'variation_id' => 0 ); }, $this->ids ); } }
$GLOBALS['wc'] = (object) array( 'cart' => new Cart() );
function WC() { return $GLOBALS['wc']; }
function wc_add_notice( $m, $type ) { $GLOBALS['notices'][] = array( $m, $type ); }
function nocache_headers() { $GLOBALS['nocache']++; } function is_admin() { return false; }
function admin_url( $p ) { return 'https://example.com/wp-admin/' . $p; }
function current_user_can( $c ) { return 'manage_woocommerce' === $c && $GLOBALS['can']; }
require dirname( __DIR__ ) . '/gesloten-dagen.php';

$C = 'Gesloten_Dagen'; $n = 0;
function call( $m, ...$a ) { $r = new ReflectionMethod( 'Gesloten_Dagen', $m ); return $r->invokeArgs( null, $a ); }
function out( $m ) { ob_start(); call( $m ); return ob_get_clean(); }
function ok( $what, $got, $want ) { global $n; $n++; if ( $got !== $want ) { echo "FAIL $what\n got: " . var_export( $got, true ) . "\nwant: " . var_export( $want, true ) . "\n"; exit( 1 ); } }
function save( $holidays, $extra = array() ) {
    $GLOBALS['errors'] = array();
    $GLOBALS['opt'] = Gesloten_Dagen::sanitize_settings( $extra + array( 'closed_days' => array( '1' ), 'banner_title' => 'Op maandag gesloten.', 'banner_text' => 'Bestellen kan morgen weer!', 'banner_color' => '#b71c1c', 'menu_page_id' => '5', 'alcohol_check' => '1', 'holidays' => $holidays ) );
}
function closed( $d ) { return call( 'is_closed_on', $d ); }

// Settings of the old plugin (old option name, no 'holidays' key) keep working.
$GLOBALS['key'] = 'ciloo_gesloten_dagen';
$GLOBALS['opt'] = array( 'closed_days' => array( 1 ), 'banner_title' => 'Op maandag gesloten.', 'banner_text' => 'Bestellen kan morgen weer!', 'banner_color' => '#b71c1c', 'menu_page_id' => 5 );
ok( 'friday open', $C::is_closed(), false );
ok( 'monday closed', closed( '2026-12-28' ), true );
ok( 'monday text', call( 'closure', '2026-12-28' ), array( 'title' => 'Op maandag gesloten.', 'text' => 'Bestellen kan morgen weer!', 'next' => '2026-12-29' ) );
$C::init(); ok( 'no block when open', in_array( 'woocommerce_is_purchasable', $hooks, true ), false );
ok( 'caching unchanged when open', in_array( 'template_redirect', $hooks, true ), false );
ok( 'age check still on', in_array( 'woocommerce_checkout_process', $hooks, true ), true );

$GLOBALS['key'] = 'gesloten_dagen';
save( array(
    array( 'start' => '2026-12-31', 'end' => '2027-01-01', 'name' => 'Oud en Nieuw', 'text' => '', 'yearly' => '1' ),
    array( 'start' => '2026-12-25', 'end' => '', 'name' => 'Eerste Kerstdag', 'text' => '' ),
    array( 'start' => '2027-07-05', 'end' => '2027-07-18', 'name' => 'Vakantie', 'text' => 'Tot 20 juli!' ),
    array( 'start' => '', 'end' => '', 'name' => '', 'text' => '' ),
) );
ok( 'saved + sorted', array_column( $opt['holidays'], 'start' ), array( '2026-12-25', '2026-12-31', '2027-07-05' ) );
$before = $opt; $opt = $C::sanitize_settings( $opt ); ok( 'sanitize twice is stable', $opt, $before );
ok( 'christmas closed', $C::is_closed(), true );
ok( 'christmas text', call( 'closure', '2026-12-25' )['text'], 'Bestellen kan weer op zaterdag 26 december.' );
ok( 'one-off does not repeat', closed( '2027-12-25' ), false );
foreach ( array( '2026-12-30' => false, '2026-12-31' => true, '2027-01-01' => true, '2027-01-02' => false, '2027-12-31' => true, '2028-01-01' => true, '2028-01-02' => false, '2025-12-31' => false, '2026-01-01' => false ) as $d => $w ) ok( "new year $d", closed( $d ), $w );
ok( 'own text', call( 'closure', '2027-07-06' )['text'], 'Tot 20 juli!' );
ok( 'next open skips monday', call( 'closure', '2027-07-06' )['next'], '2027-07-20' );
$hooks = array(); $C::init(); foreach ( array( 'woocommerce_is_purchasable', 'template_redirect', 'the_content' ) as $h ) ok( "blocks via $h", in_array( $h, $hooks, true ), true );
// Closed days: pages without order buttons are not cached
$page = 'other'; $C::prevent_caching(); ok( 'other pages stay cached', array( $nocache, defined( 'DONOTCACHEPAGE' ) ), array( 0, false ) );
foreach ( array( 'menu', 'shop', 'product', 'category' ) as $page ) { $nocache = 0; $C::prevent_caching(); ok( "$page page not cached", array( $nocache, DONOTCACHEPAGE ), array( 1, true ) ); }
$page = 'menu';

save( array( array( 'start' => '2026-12-29', 'name' => 'Test' ) ) );
ok( 'monday before holiday', call( 'closure', '2026-12-28' )['text'], 'Bestellen kan weer op woensdag 30 december.' );
save( array( array( 'start' => '2028-02-29', 'yearly' => '1' ) ) );
ok( 'leap day', array( closed( '2029-02-28' ), closed( '2032-02-29' ) ), array( false, true ) );
save( array( array( 'start' => '2026-02-30', 'name' => 'x' ), array( 'start' => '2026-05-05', 'end' => '2026-05-01' ), array( 'start' => '2026-01-01', 'end' => '2027-01-01', 'yearly' => '1' ), 'junk' ) );
ok( 'bad input warns', array( count( $errors ), count( $opt['holidays'] ) ), array( 3, 2 ) );
save( array(), array( 'closed_days' => array( 1, 2, 3, 4, 5, 6, 7 ) ) );
ok( 'always closed does not hang', call( 'closure', '2026-12-28' )['next'], '' );

save( array( array( 'start' => '2026-12-25', 'name' => '</script><b>"Kerst" & \'co' ) ) );
ok( 'js output escaped', substr_count( out( 'cache_safe_js' ), '</script>' ), 1 );
ok( 'notice', (bool) strpos( $C::inject_closed_notice( 'MENU' ), 'Volgende openingsdag' ), false );
ok( 'admin page rows', substr_count( out( 'render_settings_page' ), 'type="date"' ), 4 );
out( 'admin_notice' );
// Closed day CSS, both from the server and added by JS on a cached page
/** Declarations of every rule that has exactly this selector in its list. */
function css_for( $css, $selector ) {
    $found = array();
    preg_match_all( '/([^{}]+)\{([^{}]*)\}/', preg_replace( '~/\*.*?\*/~s', '', $css ), $rules, PREG_SET_ORDER );
    foreach ( $rules as $r ) if ( in_array( $selector, array_map( 'trim', explode( ',', $r[1] ) ), true ) ) $found[] = trim( $r[2] );
    return implode( ' ', $found );
}
preg_match( '/s\.textContent = (".*");/', out( 'cache_safe_js' ), $m );
foreach ( array( 'server' => strip_tags( out( 'closed_css' ) ), 'js' => json_decode( $m[1] ) ) as $from => $css ) {
    preg_match( '/z-index: *(\d+)/', css_for( $css, '.gesloten-dagen-closed-banner' ), $z );
    ok( "banner below the open menu ($from)", $z[1] ?? '', '1' );
    ok( "menu links not greyed out ($from)", strpos( $css, '.menu-item' ), false );
    ok( "dish name visible, not clickable ($from)", css_for( $css, '.exfd-list-name a.exfd_modal_click' ), 'display: inline !important; pointer-events: none; cursor: default;' );
    foreach ( array( '.exfd_modal_click', 'button.exfd_modal_click', '.exwf-order-method', '.exfd-shopping-cart', '.exfd-cart-parent', '.exwf-mbnav', '#et-top-navigation .et-cart-info' ) as $sel ) ok( "$sel hidden ($from)", css_for( $css, $sel ), 'display: none !important;' );
}
// Changed settings clear the page cache
/** Like WordPress: no hook when the value is the same, "add" when the option is new. */
function save_option( $new ) {
    $old = $GLOBALS['opt']; $GLOBALS['opt'] = $new;
    if ( $old === $new ) return;
    if ( $old ) call_user_func( $GLOBALS['actions']['update_option_gesloten_dagen'], $old, $new, 'gesloten_dagen' );
    else        call_user_func( $GLOBALS['actions']['add_option_gesloten_dagen'], 'gesloten_dagen', $new );
}
$keep = $opt; $changed = array( 'banner_text' => 'Nieuw' ) + $opt;
save_option( $changed ); ok( 'saving works without a cache plugin', $opt, $changed );
if ( true ) { function wp_cache_clear_cache( ...$args ) { $GLOBALS['cleared'][] = $args; } } // Defined only from here on
$cleared = array(); save_option( $keep ); ok( 'changed setting clears the cache once, no arguments', $cleared, array( array() ) );
$cleared = array(); save_option( $C::sanitize_settings( $opt ) ); ok( 'unchanged save keeps the cache', $cleared, array() );
$opt = array(); save_option( $keep ); ok( 'first save clears the cache once', $cleared, array( array() ) );
$cleared = array(); $C::init(); out( 'closed_css' ); out( 'cache_safe_js' ); ok( 'page view keeps the cache', $cleared, array() );
// 18+ box only with alcohol in the cart
/** Is the box on the page, and does the server stop an order with and without the tick? */
function age_check( $ids ) {
    $GLOBALS['wc']->cart->ids = $ids;
    $result = array( false !== strpos( out( 'alcohol_checkbox_html' ), 'name="gesloten_dagen_alcohol_age_check"' ) );
    foreach ( array( array(), array( 'gesloten_dagen_alcohol_age_check' => 'on' ) ) as $_POST ) {
        $GLOBALS['notices'] = array(); Gesloten_Dagen::alcohol_checkbox_validate(); $result[] = count( $GLOBALS['notices'] );
    }
    return $result;
}
$required = array( true, 1, 0 ); $not_required = array( false, 0, 0 );
$old = $opt; unset( $old['alcohol_products'] ); $opt = $old; ok( 'settings from before 3.0.8: always ask', age_check( array( 7 ) ), $required );
save( array() ); ok( 'no products selected: always ask', age_check( array( 7 ) ), $required );
save( array(), array( 'alcohol_products' => array( '9', '9', 'x', '-3', '12' ) ) );
ok( 'products cleaned', $opt['alcohol_products'], array( 9, 12 ) );
$before = $opt; ok( 'products stable', $C::sanitize_settings( $opt ), $before );
ok( 'cart with alcohol', age_check( array( 9 ) ), $required );
ok( 'cart without alcohol', age_check( array( 7, 8 ) ), $not_required );
ok( 'mixed cart', age_check( array( 7, 12, 8 ) ), $required );
$_POST = array(); $notices = array(); $C::alcohol_checkbox_validate(); ok( 'order without the tick', $notices, array( array( $opt['alcohol_check_error'], 'error' ) ) );
$cart = $wc->cart; $wc->cart = null; $notices = array(); $C::alcohol_checkbox_validate(); ok( 'unknown cart: ask', count( $notices ), 1 ); $wc->cart = $cart;
ok( 'error script only on checkout', out( 'alcohol_error_js' ), '' );
$page = 'checkout'; ok( 'error script', (bool) strpos( out( 'alcohol_error_js' ), 'checkout_error' ), true ); $page = 'menu';
$html = out( 'render_settings_page' );
ok( 'product list, selected first, escaped', array( strpos( $html, 'Wijn &lt;b&gt; (Dranken)' ) < strpos( $html, 'Cola' ), (bool) preg_match( '/alcohol_products\]\[\]"\s+value="9"\s+checked/', $html ), (bool) preg_match( '/value="7"\s+checked/', $html ) ), array( true, true, false ) );
// Settings link on the plugins page
ok( 'settings link hook', in_array( 'plugin_action_links_gesloten-dagen/gesloten-dagen.php', $hooks, true ), true );
$links = array( 'deactivate' => 'x' );
$can = true; ok( 'settings link first', $C::settings_link( $links ), array( 'settings' => '<a href="https://example.com/wp-admin/admin.php?page=gesloten-dagen">Instellingen</a>', 'deactivate' => 'x' ) );
$can = false; ok( 'no settings link without access', $C::settings_link( $links ), $links );
// Updates
$file = 'gesloten-dagen/gesloten-dagen.php';
$http = array( 200, "9.8.7\n" ); $u = $C::check_update( false, array(), $file );
ok( 'update zip', $u['package'], 'https://github.com/richardbenesti/gesloten-dagen/releases/download/v9.8.7/gesloten-dagen-9.8.7.zip' );
$icon = 'https://raw.githubusercontent.com/richardbenesti/gesloten-dagen/main/';
ok( 'tested WordPress version', $u['tested'], '7.2' );
ok( 'update icon url', strpos( $u['icons']['default'], $icon ), 0 );
ok( 'update icon file', array_slice( getimagesize( dirname( __DIR__ ) . '/' . substr( $u['icons']['default'], strlen( $icon ) ) ), 0, 3 ), array( 256, 256, IMAGETYPE_PNG ) );
ok( 'other plugins untouched', $C::check_update( false, array(), 'other/other.php' ), false );
foreach ( array( null, array( 404, 'Not Found' ), array( 200, '../evil' ), array( 200, '' ) ) as $http ) ok( 'bad update answer', $C::check_update( false, array(), $file ), false );
ok( 'details other plugin', $C::update_details( false, 'plugin_information', (object) array( 'slug' => 'x' ) ), false );
ok( 'details', $C::update_details( false, 'plugin_information', (object) array( 'slug' => 'gesloten-dagen' ) )->slug, 'gesloten-dagen' );
// Changelog in the details popup
function changelog() { return Gesloten_Dagen::update_details( false, 'plugin_information', (object) array( 'slug' => 'gesloten-dagen' ) )->sections['changelog']; }
$http = array( 200, "v9.8.7 - Titel\n\n- Een <b>\n- Twee\n" );
$url = ''; ok( 'no version, only the link', array( strpos( changelog(), '<p><a ' ), $url ), array( 0, '' ) );
foreach ( array( 'response', 'no_update' ) as $list ) {
    $transient = (object) array( $list => array( $file => (object) array( 'new_version' => '9.8.7' ) ) );
    ok( "changelog shown ($list)", strpos( changelog(), '<h4>v9.8.7 - Titel</h4><ul><li>Een &lt;b&gt;</li><li>Twee</li></ul><p><a ' ), 0 );
}
ok( 'changelog url', $url, 'https://github.com/richardbenesti/gesloten-dagen/releases/download/v9.8.7/changelog.txt' );
foreach ( array( null, array( 404, 'Not Found' ) ) as $http ) ok( 'changelog missing, only the link', strpos( changelog(), '<p><a ' ), 0 );

if ( in_array( '--dump', $argv, true ) ) {
    save( array( array( 'start' => '2026-12-25', 'name' => "Kerst & 'co" ) ) );
    file_put_contents( $argv[2] . '/front.html', '<html><head></head><body><header>h</header><div class="gesloten-dagen-closed-inline" data-date="2026-12-21">old</div><a class="x" href="/?add-to-cart=1">b</a><main>m</main>' . out( 'cache_safe_js' ) . '</body></html>' );
    file_put_contents( $argv[2] . '/admin.html', '<html><body>' . out( 'render_settings_page' ) . '</body></html>' );
}
echo "OK: $n checks passed\n";
