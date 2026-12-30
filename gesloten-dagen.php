<?php
/**
 * Plugin Name: Horeca instellingen
 * Description: Blokkeert WooCommerce bestellingen op vaste sluitingsdagen en feestdagen en biedt leeftijdscontrole voor alcoholverkoop conform de Alcoholwet. Instelbaar via WooCommerce > Instellingen.
 * Version: 3.2.0
 * Author: Richard Benesti
 * License: GPL v2 or later
 * Text Domain: gesloten-dagen
 * Update URI: https://github.com/richardbenesti/gesloten-dagen
 *
 * ============================================================================
 * CHANGELOG
 * ============================================================================
 *
 * v1.0.0 - Initial: hardcoded Monday-only blocking, no admin settings
 *
 * v2.0.0 - Admin settings + multi-day support
 *   [CHANGE] Settings page at WooCommerce > Gesloten Dagen
 *   [CHANGE] Selectable closed days, editable banner text/color
 *   [CHANGE] Yellow inline notice on bestel page with next open day
 *   [CHANGE] Greyed out Afrekenen nav link, hidden floating cart
 *
 * v2.1.0 - Code review fixes
 *   [FIX]    Cache-safe JS checks day client-side on every page load
 *   [FIX]    Dynamic menu page URL from settings (no hardcoded /bestel/)
 *   [FIX]    Cart emptying moved to template_redirect
 *   [FIX]    Safari/iOS: Intl.DateTimeFormat for timezone detection
 *   [FIX]    Removed MutationObserver, added i18n, DONOTCACHEPAGE
 *
 * v2.2.0 - UX fixes from live testing
 *   [FIX]    Banner placed by JS after header (Divi sticky nav fix)
 *   [FIX]    Expanded CSS selectors for + buttons
 *   [FIX]    No double messaging on bestel page
 *
 * v2.2.1 - Review fixes
 *   [FIX]    Removed #et-main-area from header querySelector
 *   [FIX]    Removed DONOTCACHEPAGE (JS handles cache correction)
 *
 * v2.2.2 - Fix + button visibility
 *   [FIX]    WooCommerce Food uses "exfd-" prefix. Added .exfd-icon-plus,
 *            button.exfd-choice, button.exfd_modal_click to hiding CSS.
 *
 * v2.3.0 - Alcohol age verification (NVWA compliance)
 *   [NEW]    Required age verification checkbox at WooCommerce checkout
 *   [NEW]    Toggle on/off via settings (Leeftijdscontrole section)
 *   [NEW]    Customizable checkbox text with NVWA-compliant default
 *   [NEW]    Blocks checkout if checkbox is not checked
 *   [NEW]    Works on every order (no cookie/session bypass)
 *
 * v2.4.0 - Holidays
 *   [NEW]    Holidays: single dates or periods, own message, optional yearly repeat
 *   [NEW]    Holiday message shows the next day that is really open
 *   [CHANGE] closure() is the only place that decides if a date is closed;
 *            the cache-safe JS gets a list of closed dates from it
 *   [FIX]    Hiding CSS was invalid when added by JS on a cached page
 *            (esc_js turned quotes into &quot;)
 *   [FIX]    Banner had no styling when added by JS on a cached page
 *
 * v3.0.0 - New name and updates from GitHub
 *   [CHANGE] Renamed (was ciloo-gesloten-dagen). Settings of the old plugin are
 *            read until the settings page is saved for the first time.
 *   [CHANGE] Stays idle while the old plugin is still active
 *   [NEW]    New GitHub releases show up as a normal plugin update in WordPress
 *
 * v3.0.1 - Display fixes for closed days
 *   [FIX]    Dish names stay visible (not clickable); they share the class
 *            .exfd_modal_click with the order buttons
 *   [FIX]    Order method popup and floating cart (exfd-) are hidden
 *
 * v3.0.2 - Plugin icon and settings link
 *   [NEW]    Icon on the WordPress updates page (loaded from GitHub)
 *   [NEW]    "Instellingen" link on the plugins page
 *
 * v3.0.3 - Wijzigingen zichtbaar in WordPress
 *   [NEW]    "Details bekijken" toont wat er in de nieuwste versie is gewijzigd
 *
 * v3.0.4 - Mobiele balk verborgen op gesloten dagen
 *   [FIX]    De vaste balk onderaan op mobiel (winkelwagen, afrekenen, mijn
 *            bestellingen) is verborgen op gesloten dagen
 *   [NEW]    WordPress toont dat de plugin is getest met versie 7.2
 *
 * v3.0.5 - Menu en winkelwagen op gesloten dagen
 *   [FIX]    De gesloten-melding valt op mobiel niet meer over het geopende menu
 *   [CHANGE] Links naar winkelwagen en afrekenen in het menu worden niet meer
 *            grijs gemaakt
 *   [FIX]    Het winkelwagen-icoon bovenaan is verborgen op gesloten dagen
 *
 * v3.0.6 - Bestelknoppen direct terug na een gesloten dag
 *   [FIX]    Menu-, winkel-, product- en categoriepagina's worden op gesloten
 *            dagen niet meer in de cache bewaard. Daardoor konden de
 *            bestelknoppen op de volgende open dag nog ontbreken
 *
 * v3.0.7 - Gewijzigde instellingen direct zichtbaar
 *   [NEW]    De paginacache van WP Super Cache wordt geleegd als de
 *            instellingen wijzigen. Een nieuwe sluitingsdag of tekst is
 *            daardoor direct zichtbaar
 *
 * v3.0.8 - 18+ controle alleen bij alcohol
 *   [NEW]    Instelling "Alcoholhoudende producten": het 18+ vakje verschijnt en
 *            is verplicht als een van deze producten in de winkelwagen zit.
 *            Zonder selectie blijft het vakje bij elke bestelling verplicht
 *   [CHANGE] Een vergeten 18+ vakje wordt rood, met de foutmelding eronder. Is
 *            het de enige fout, dan scrolt de pagina ernaartoe
 *
 * v3.1.0 - Nieuwe naam en instellingen bij WooCommerce
 *   [CHANGE] De plugin heet nu "Horeca instellingen"
 *   [CHANGE] De instellingen staan nu onder WooCommerce > Instellingen, met de
 *            tabs "Gesloten dagen" en "18+ controle"
 *   [CHANGE] Het voorbeeld van de melding staat direct onder de teksten en
 *            verandert mee tijdens het typen. Het 18+ vakje heeft ook een voorbeeld
 *   [FIX]    Winkelmanagers kunnen de instellingen nu ook opslaan
 *
 * v3.2.0 - Tab "Bestellen"
 *   [NEW]    Instelling "Klant moet zelf een tijd kiezen": bij het afrekenen
 *            staat eerst "Kies een tijd" in plaats van het eerste tijdvak
 *   [NEW]    Instelling "Verberg de kortingscode bij het afrekenen". Kortingen
 *            blijven werken
 *   [NEW]    Instelling "Vang een verlopen winkelwagen op": een duidelijke
 *            melding als een gerecht niet meer in de winkelwagen staat
 *   [CHANGE] De drie nieuwe instellingen staan uit na de update
 *
 * ============================================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Gesloten_Dagen {

    const OPTION_KEY = 'gesloten_dagen';
    const OLD_OPTION = 'ciloo_gesloten_dagen';
    const SLUG       = 'gesloten-dagen';
    const REPO_URL   = 'https://github.com/richardbenesti/gesloten-dagen';

    // [v3.1] Tabs in WooCommerce > Settings, with the settings each of them saves
    const TABS = array(
        'gesloten-dagen'    => array( 'closed_days', 'holidays', 'banner_title', 'banner_text', 'banner_color', 'menu_page_id' ),
        'leeftijdscontrole' => array( 'alcohol_check', 'alcohol_products', 'alcohol_check_text', 'alcohol_check_error' ),
        'bestellen'         => array( 'require_time_slot', 'hide_coupon', 'cart_guard' ),
    );

    private static function defaults() {
        return array(
            'closed_days'          => array( 1 ),
            'banner_title'         => 'Wij zijn vandaag gesloten',
            'banner_text'          => 'U kunt wel ons menu bekijken. Bestellen kan weer op de volgende openingsdag!',
            'banner_color'         => '#b71c1c',
            'menu_page_id'         => 0,
            // [v2.4] Rows of start, end (Y-m-d), name, text, yearly
            'holidays'             => array(),
            // [v2.3] Alcohol age verification
            'alcohol_check'        => true,
            // [v3.0.8] Product IDs; empty = ask on every order
            'alcohol_products'     => array(),
            'alcohol_check_text'   => 'Ik bevestig dat ik 18 jaar of ouder ben. Bij bezorging van alcoholhoudende dranken wordt mijn leeftijd gecontroleerd aan de hand van een geldig identiteitsbewijs.',
            'alcohol_check_error'  => 'U moet bevestigen dat u 18 jaar of ouder bent om een bestelling te plaatsen.',
            // [v3.2] Ordering, off until the owner turns it on
            'require_time_slot'    => false,
            'hide_coupon'          => false,
            'cart_guard'           => false,
        );
    }

    private static function get_settings() {
        return wp_parse_args( get_option( self::OPTION_KEY, get_option( self::OLD_OPTION, array() ) ), self::defaults() );
    }

    private static function day_labels() {
        return array(
            1 => __( 'Maandag', 'gesloten-dagen' ),
            2 => __( 'Dinsdag', 'gesloten-dagen' ),
            3 => __( 'Woensdag', 'gesloten-dagen' ),
            4 => __( 'Donderdag', 'gesloten-dagen' ),
            5 => __( 'Vrijdag', 'gesloten-dagen' ),
            6 => __( 'Zaterdag', 'gesloten-dagen' ),
            7 => __( 'Zondag', 'gesloten-dagen' ),
        );
    }

    private static function get_menu_page_url() {
        $settings = self::get_settings();
        $page_id  = (int) $settings['menu_page_id'];
        if ( $page_id > 0 ) {
            $url = get_permalink( $page_id );
            if ( $url ) return $url;
        }
        if ( function_exists( 'wc_get_page_permalink' ) ) {
            return wc_get_page_permalink( 'shop' );
        }
        return home_url( '/' );
    }

    // =========================================================================
    // [v2.4] CLOSURE LOGIC (weekdays + holidays). All dates are Y-m-d strings.
    // =========================================================================

    private static function today() {
        return current_time( 'Y-m-d' );
    }

    private static function add_days( $date, $days ) {
        return gmdate( 'Y-m-d', strtotime( $date . ' 00:00:00 UTC' ) + $days * 86400 );
    }

    private static function weekday( $date ) {
        return (int) gmdate( 'N', strtotime( $date . ' 00:00:00 UTC' ) );
    }

    private static function is_valid_date( $date ) {
        return is_string( $date )
            && preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m )
            && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
    }

    private static function shift_year( $date, $years ) {
        return sprintf( '%04d', (int) substr( $date, 0, 4 ) + $years ) . substr( $date, 4 );
    }

    /** E.g. "dinsdag 29 december". */
    private static function format_date( $date ) {
        $months = array( 1 => 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december' );
        return strtolower( self::day_labels()[ self::weekday( $date ) ] ) . ' ' . (int) substr( $date, 8, 2 ) . ' ' . $months[ (int) substr( $date, 5, 2 ) ];
    }

    /** Returns the holiday row that covers the date, or null. */
    private static function find_holiday( $date ) {
        $settings = self::get_settings();
        foreach ( (array) $settings['holidays'] as $h ) {
            if ( $date >= $h['start'] && $date <= $h['end'] ) return $h;
            if ( empty( $h['yearly'] ) ) continue;
            // Also try the previous year's shift: a period can run past 31 December.
            $years = (int) substr( $date, 0, 4 ) - (int) substr( $h['start'], 0, 4 );
            foreach ( array( $years, $years - 1 ) as $shift ) {
                if ( $shift > 0 && $date >= self::shift_year( $h['start'], $shift ) && $date <= self::shift_year( $h['end'], $shift ) ) {
                    return $h;
                }
            }
        }
        return null;
    }

    private static function is_closed_on( $date ) {
        $settings = self::get_settings();
        return in_array( self::weekday( $date ), (array) $settings['closed_days'], true ) || null !== self::find_holiday( $date );
    }

    /** First open date after $date, or '' if there is none within a year. */
    private static function next_open( $date ) {
        for ( $i = 1; $i <= 366; $i++ ) {
            $check = self::add_days( $date, $i );
            if ( ! self::is_closed_on( $check ) ) return $check;
        }
        return '';
    }

    /**
     * Message for a closed date, or null when open. A holiday goes before a
     * fixed closed weekday, so customers see the real reason.
     */
    private static function closure( $date ) {
        if ( ! self::is_closed_on( $date ) ) return null;

        $settings = self::get_settings();
        $holiday  = self::find_holiday( $date );
        $next     = self::next_open( $date );
        $auto     = $next ? sprintf( __( 'Bestellen kan weer op %s.', 'gesloten-dagen' ), self::format_date( $next ) ) : '';

        if ( $holiday ) {
            return array(
                'title' => '' !== $holiday['name']
                    ? sprintf( __( 'Vandaag gesloten: %s', 'gesloten-dagen' ), $holiday['name'] )
                    : __( 'Wij zijn vandaag gesloten', 'gesloten-dagen' ),
                'text'  => '' !== $holiday['text'] ? $holiday['text'] : $auto,
                'next'  => '' !== $holiday['text'] ? $next : '',
            );
        }

        // "Bestellen kan morgen weer!" would be wrong when tomorrow is a holiday.
        $holiday_next = null !== self::find_holiday( self::add_days( $date, 1 ) );
        return array(
            'title' => $settings['banner_title'],
            'text'  => $holiday_next ? $auto : $settings['banner_text'],
            'next'  => $holiday_next ? '' : $next,
        );
    }

    public static function is_closed() {
        return self::is_closed_on( self::today() );
    }

    // =========================================================================
    // BOOT
    // =========================================================================

    public static function init() {
        // [v3.0] The old plugin does the same work; never run both
        if ( class_exists( 'Ciloo_Gesloten_Dagen' ) ) return;

        // [v3.1] WooCommerce runs these on its settings page
        add_filter( 'woocommerce_settings_tabs_array', array( __CLASS__, 'add_tabs' ), 50 );
        add_action( 'woocommerce_settings_gesloten-dagen', array( __CLASS__, 'render_closed_tab' ) );
        add_action( 'woocommerce_settings_leeftijdscontrole', array( __CLASS__, 'render_age_tab' ) );
        add_action( 'woocommerce_settings_bestellen', array( __CLASS__, 'render_order_tab' ) );
        add_action( 'woocommerce_update_options_gesloten-dagen', array( __CLASS__, 'save_closed_tab' ) );
        add_action( 'woocommerce_update_options_leeftijdscontrole', array( __CLASS__, 'save_age_tab' ) );
        add_action( 'woocommerce_update_options_bestellen', array( __CLASS__, 'save_order_tab' ) );
        add_action( 'admin_menu', array( __CLASS__, 'redirect_old_page' ) );

        // [v3.0.7] Not only in wp-admin: WP-CLI can change the settings too.
        // WordPress runs these only when the saved value is new or different.
        add_action( 'add_option_' . self::OPTION_KEY, array( __CLASS__, 'clear_page_cache' ) );
        add_action( 'update_option_' . self::OPTION_KEY, array( __CLASS__, 'clear_page_cache' ) );

        // [v3.0] Must also run in cron and without WooCommerce
        add_filter( 'update_plugins_github.com', array( __CLASS__, 'check_update' ), 10, 3 );
        add_filter( 'plugins_api', array( __CLASS__, 'update_details' ), 10, 3 );

        if ( ! class_exists( 'WooCommerce' ) ) {
            return;
        }

        // [v3.0.2] After the WooCommerce check: the settings page is in its menu
        add_filter( 'plugin_action_links_' . self::SLUG . '/' . self::SLUG . '.php', array( __CLASS__, 'settings_link' ) );

        // [v2.3] Alcohol age verification (runs on ALL days, not just closed days)
        $settings = self::get_settings();
        if ( ! empty( $settings['alcohol_check'] ) ) {
            add_action( 'woocommerce_review_order_before_submit', array( __CLASS__, 'alcohol_checkbox_html' ) );
            add_action( 'woocommerce_checkout_process', array( __CLASS__, 'alcohol_checkbox_validate' ) );
            add_action( 'wp_footer', array( __CLASS__, 'alcohol_error_js' ), 999 );
        }

        // [v3.2] Ordering (also on all days)
        if ( ! empty( $settings['require_time_slot'] ) ) {
            add_action( 'wp_footer', array( __CLASS__, 'time_slot_js' ), 100 );
        }
        if ( ! empty( $settings['hide_coupon'] ) ) {
            add_action( 'init', array( __CLASS__, 'remove_coupon_form' ) );
            add_filter( 'woocommerce_cart_totals_coupon_html', array( __CLASS__, 'remove_coupon_link' ), 99 );
        }
        if ( ! empty( $settings['cart_guard'] ) ) {
            add_action( 'wp_ajax_exwf_update_quantity', array( __CLASS__, 'guard_update_quantity' ), 1 );
            add_action( 'wp_ajax_nopriv_exwf_update_quantity', array( __CLASS__, 'guard_update_quantity' ), 1 );
        }

        // Cache-safe JS (every page load)
        add_action( 'wp_footer', array( __CLASS__, 'cache_safe_js' ), 999 );

        if ( ! self::is_closed() ) {
            return;
        }

        add_action( 'admin_notices', array( __CLASS__, 'admin_notice' ) );

        add_filter( 'woocommerce_is_purchasable', '__return_false' );
        remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart' );
        add_filter( 'woocommerce_loop_add_to_cart_link', '__return_empty_string' );

        add_action( 'template_redirect', array( __CLASS__, 'prevent_caching' ) );
        add_action( 'template_redirect', array( __CLASS__, 'empty_cart' ) );
        add_action( 'template_redirect', array( __CLASS__, 'block_checkout' ) );

        add_action( 'wp_head', array( __CLASS__, 'closed_css' ) );
        add_filter( 'the_content', array( __CLASS__, 'inject_closed_notice' ) );
    }

    // =========================================================================
    // [v3.0] UPDATES FROM GITHUB RELEASES
    // =========================================================================

    /**
     * WordPress calls this for plugins whose Update URI is on github.com and
     * compares the version itself. The zip address is built here, so the
     * downloaded file can only decide the version number.
     */
    public static function check_update( $update, $plugin_data, $plugin_file ) {
        if ( self::SLUG . '/' . self::SLUG . '.php' !== $plugin_file ) return $update;

        $response = wp_remote_get( self::REPO_URL . '/releases/latest/download/version.txt', array( 'timeout' => 5 ) );
        if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) return $update;

        $version = trim( wp_remote_retrieve_body( $response ) );
        if ( ! preg_match( '/^\d+\.\d+\.\d+$/', $version ) ) return $update;

        return array(
            'slug'    => self::SLUG,
            'version' => $version,
            'url'     => self::REPO_URL,
            // [v3.0.4] Newest WordPress version the plugin was really tested with
            'tested'  => '7.2',
            // [v3.0.2] Shown on Dashboard > Updates
            'icons'   => array( 'default' => 'https://raw.githubusercontent.com/richardbenesti/gesloten-dagen/main/assets/icon-256x256.png' ),
            'package' => self::REPO_URL . '/releases/download/v' . $version . '/' . self::SLUG . '-' . $version . '.zip',
        );
    }

    /** Content of the "View version details" popup. */
    public static function update_details( $result, $action, $args ) {
        if ( 'plugin_information' !== $action || empty( $args->slug ) || self::SLUG !== $args->slug ) return $result;

        $updates = get_site_transient( 'update_plugins' );
        $file    = self::SLUG . '/' . self::SLUG . '.php';
        $item    = $updates->response[ $file ] ?? $updates->no_update[ $file ] ?? null;
        $version = $item->new_version ?? '';
        return (object) array(
            'name'     => 'Horeca instellingen',
            'slug'     => self::SLUG,
            'version'  => $version,
            'author'   => 'Richard Benesti',
            'homepage' => self::REPO_URL,
            'sections' => array(
                'changelog' => self::changelog_html( $version ) . '<p><a href="' . esc_url( self::REPO_URL . '/releases' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Bekijk de wijzigingen op GitHub', 'gesloten-dagen' ) . '</a></p>',
            ),
        );
    }

    /** [v3.0.3] The changelog.txt that build.sh adds to the release: a title and "- " lines. */
    private static function changelog_html( $version ) {
        if ( '' === $version ) return '';
        $response = wp_remote_get( self::REPO_URL . '/releases/download/v' . $version . '/changelog.txt', array( 'timeout' => 5 ) );
        if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) return '';

        $title = '';
        $items = '';
        foreach ( explode( "\n", trim( wp_remote_retrieve_body( $response ) ) ) as $line ) {
            if ( 0 === strpos( $line, '- ' ) ) $items .= '<li>' . esc_html( substr( $line, 2 ) ) . '</li>';
            elseif ( '' !== trim( $line ) )    $title .= '<h4>' . esc_html( trim( $line ) ) . '</h4>';
        }
        return $title . ( $items ? '<ul>' . $items . '</ul>' : '' );
    }

    // =========================================================================
    // [v2.3] ALCOHOL AGE VERIFICATION
    // =========================================================================

    /** [v3.0.8] Used by the page and by the server check. When in doubt: ask. */
    private static function needs_age_check() {
        $products = self::get_settings()['alcohol_products'];
        if ( ! $products || ! function_exists( 'WC' ) || ! WC()->cart ) return true;

        // For a variation, product_id is the product it belongs to
        return (bool) array_intersect( $products, array_column( WC()->cart->get_cart(), 'product_id' ) );
    }

    /**
     * Add age verification checkbox to checkout, before the submit button.
     * Runs regardless of day (Alcoholwet requires it per order with alcohol).
     */
    public static function alcohol_checkbox_html() {
        if ( self::needs_age_check() ) self::age_box( 'name="gesloten_dagen_alcohol_age_check" id="gesloten_dagen_alcohol_age_check"' );
    }

    /** The box itself, also used as example in the settings. $attributes is fixed text, never input. */
    private static function age_box( $attributes ) {
        $text = esc_html( self::get_settings()['alcohol_check_text'] );
        ?>
        <p class="form-row gesloten-dagen-alcohol-check" style="margin: 20px 0; padding: 16px; background: #fff8e1; border: 1px solid #ffe082; border-radius: 6px;">
            <label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox" style="display:flex; align-items:flex-start; gap:10px; cursor:pointer; font-size:14px; line-height:1.5;">
                <input type="checkbox"
                       class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox"
                       <?php echo $attributes; ?>
                       style="margin-top:3px; flex-shrink:0;"
                />
                <span><?php echo $text; ?></span>
            </label>
        </p>
        <?php
    }

    /**
     * Validate the checkbox. Blocks checkout if not checked.
     * Cannot be bypassed by cookies, sessions, or auto-login (NVWA requirement).
     */
    public static function alcohol_checkbox_validate() {
        if ( empty( $_POST['gesloten_dagen_alcohol_age_check'] ) && self::needs_age_check() ) {
            $settings = self::get_settings();
            wc_add_notice( esc_html( $settings['alcohol_check_error'] ), 'error' );
        }
    }

    /** [v3.0.8] After a failed order: mark the missed box and repeat the message below it. */
    public static function alcohol_error_js() {
        if ( ! is_checkout() ) return;
        $message = self::get_settings()['alcohol_check_error'];
        ?>
        <style id="gesloten-dagen-alcohol-css">
            .gesloten-dagen-alcohol-check.gesloten-dagen-missed { background: #ffebee !important; border-color: #b71c1c !important; }
            .gesloten-dagen-missed input { outline: 2px solid #b71c1c; }
            .gesloten-dagen-alcohol-error { display: block; margin-top: 8px; color: #b71c1c; font-size: 14px; font-weight: 700; }
        </style>
        <script id="gesloten-dagen-alcohol-js">
        (function() {
            var message = <?php echo wp_json_encode( $message, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;

            function init() {
                var $ = window.jQuery;
                if (!$) return;

                function clear() {
                    $('.gesloten-dagen-alcohol-error').remove();
                    $('.gesloten-dagen-alcohol-check').removeClass('gesloten-dagen-missed')
                        .find('input').removeAttr('aria-invalid aria-describedby');
                }

                // WooCommerce puts the messages on the page, scrolls to them and then triggers this
                $(document.body).on('checkout_error', function() {
                    clear();
                    var notices = $('.woocommerce-NoticeGroup-checkout');
                    if (notices.text().indexOf(message) === -1) return;

                    var box = $('.gesloten-dagen-alcohol-check');
                    if (!box.length) {
                        // Alcohol was added in another tab: load the box
                        $(document.body).trigger('update_checkout');
                        return;
                    }
                    box.addClass('gesloten-dagen-missed').append(
                        $('<span class="gesloten-dagen-alcohol-error" id="gesloten-dagen-alcohol-error"></span>').text(message)
                    );
                    var input = box.find('input').attr({ 'aria-invalid': 'true', 'aria-describedby': 'gesloten-dagen-alcohol-error' });

                    // One message is not always in a list
                    if (notices.find('li').length < 2) {
                        input[0].focus({ preventScroll: true });
                        $('html, body').stop(true).animate({
                            scrollTop: Math.max(0, box.offset().top - (window.innerHeight - box.outerHeight()) / 2)
                        }, 500);
                    }
                });
                $(document.body).on('change', '#gesloten_dagen_alcohol_age_check', function() { if (this.checked) clear(); });
            }

            // Some themes load jQuery later
            if (window.jQuery) init(); else window.addEventListener('load', init);
        })();
        </script>
        <?php
    }

    // =========================================================================
    // [v3.2] ORDERING (runs on ALL days, each part has its own setting)
    // =========================================================================

    /** The time field of the WooCommerce Food plugin starts empty, so the customer has to choose. */
    public static function time_slot_js() {
        if ( ! is_checkout() || is_order_received_page() ) return;
        $label = __( 'Kies een tijd', 'gesloten-dagen' );
        ?>
        <script id="gesloten-dagen-time-slot-js">
        jQuery(function($) {
            var label = <?php echo wp_json_encode( $label, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
            var chosen = '';

            function addPlaceholder() {
                $('select[name="exwfood_time_deli"]').each(function() {
                    var $s = $(this);
                    if ($s.find('option.gd-tslot-ph').length) return;
                    $s.prepend($('<option value="" class="gd-tslot-ph"></option>').text(label));
                    $s.attr('required', 'required');
                    var keep = chosen && $s.find('option').filter(function() { return this.value === chosen; }).length;
                    $s.val(keep ? chosen : '');
                });
            }

            // WooCommerce redraws the checkout after each change; "chosen" survives that
            $(document.body).on('change', 'select[name="exwfood_time_deli"]', function() { chosen = $(this).val(); });
            $(document.body).on('updated_checkout', addPlaceholder);
            addPlaceholder();
        });
        </script>
        <?php
    }

    /** Runs on init: WooCommerce adds the form after plugins_loaded. */
    public static function remove_coupon_form() {
        remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
    }

    /** Only the link goes; the discount itself stays. */
    public static function remove_coupon_link( $html ) {
        return preg_replace( '#\s*<a[^>]*woocommerce-remove-coupon[^>]*>.*?</a>#s', '', $html ) ?? $html;
    }

    /**
     * Runs before the handler of the WooCommerce Food plugin, which crashes when
     * the item is no longer in the cart. That plugin styles .exfd-out-notice.
     */
    public static function guard_update_quantity() {
        if ( ! WC()->cart ) return;
        $key  = isset( $_POST['key'] ) ? wc_clean( wp_unslash( $_POST['key'] ) ) : '';
        $item = $key && is_string( $key ) ? WC()->cart->get_cart_item( $key ) : array();
        if ( empty( $item ) || empty( $item['data'] ) ) {
            wp_send_json( array( 'message' => '<div class="exfd-out-notice">' . esc_html__( 'Je winkelwagen is bijgewerkt. Voeg je gerechten opnieuw toe.', 'gesloten-dagen' ) . '</div>' ) );
        }
    }

    // =========================================================================
    // SERVER-SIDE BLOCKS (closed days only)
    // =========================================================================

    /**
     * [v3.0.6] The server leaves out the order buttons on closed days and the
     * script can't put them back, so these pages must not be cached.
     */
    public static function prevent_caching() {
        if ( ! self::is_menu_page() && ! is_product() && ! is_product_category() ) return;
        if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
        nocache_headers();
    }

    /** The menu page from the settings, or the shop page. */
    private static function is_menu_page() {
        $page_id = (int) self::get_settings()['menu_page_id'];
        return ( $page_id > 0 && is_page( $page_id ) ) || is_shop();
    }

    public static function empty_cart() {
        if ( function_exists( 'WC' ) && WC()->cart && ! WC()->cart->is_empty() ) {
            WC()->cart->empty_cart();
        }
    }

    public static function block_checkout() {
        if ( is_checkout() || is_cart() ) {
            wp_safe_redirect( self::get_menu_page_url() );
            exit;
        }
    }

    // =========================================================================
    // CSS (closed days only)
    // =========================================================================

    private static function get_hiding_css() {
        return '
            /* Hide Order / Add-to-cart / + buttons */
            .exwf-order-btn, .exwf-btn-order, .wf-order-btn,
            a.button.product_type_simple,
            .exwf-product-item .exwf-btn,
            .exwf-product-item a[href*="add-to-cart"],
            .single_add_to_cart_button, .exwf-cart-btn,
            .food-item .order-btn, .food-item .btn-order,
            .add_to_cart_button,
            .exwf-add-to-cart, .exwf-btn-add, .exwf-plus,
            .exwf-product-item .exwf-add,
            .exwf-item-add, .exwf-item-btn,
            a.exwf-order, button.exwf-order,
            .woocommerce-food-item .add-btn,
            .exwf-product-item button,
            .exwf-list-item button,
            .exwf-table-item button
            { display: none !important; }

            /* [v2.2.2] WooCommerce Food exfd- prefix buttons */
            .exfd-icon-plus,
            button.exfd-choice,
            button.exfd_modal_click,
            .exfd-choice,
            .exfd_modal_click,
            .exwf-list-content button,
            .exwf-list-content a.exwf-btn,
            .exwf-list-content .exwf-order,
            .exwf-grid-content button,
            .exwf-grid-content a.exwf-btn,
            .exwf-table-content button,
            .exwf_food_item button,
            .exwf_food_item a.exwf-btn,
            .exwf-food-item button,
            .exwf-food-item a.exwf-btn,
            .wf-btn-cart, .exwf-btn-cart,
            .wf_add_to_cart_btn, .exwf_add_to_cart_btn,
            a[class*="add-to-cart"], a[class*="add_to_cart"],
            button[class*="add-to-cart"], button[class*="add_to_cart"],
            a[class*="btn-order"], a[class*="btn_order"],
            a[class*="order-btn"], a[class*="order_btn"]
            { display: none !important; }

            /* [v3.0.1] The dish name is also .exfd_modal_click: show it, without the click */
            .exfd-list-name a.exfd_modal_click
            { display: inline !important; pointer-events: none; cursor: default; }

            /* Hide floating cart */
            .exwf-cart-float, .exwf-minicart, .exwf-floating-cart,
            #exwf-floating-cart, .wf-cart-float, .exwf-cart-bottom,
            .exwf-sticky-cart,
            .exfd-shopping-cart, .exfd-cart-parent,
            .exwf-mbnav,
            #et-top-navigation .et-cart-info
            { display: none !important; }

            /* Hide delivery/pickup popup */
            .exwf-delivery-popup, .exwf-popup-delivery,
            .exwf-order-type, .exwf-delivery-type,
            .exwf-order-method
            { display: none !important; }

            /* Hide single product add-to-cart */
            .single-product .cart, .single-product form.cart
            { display: none !important; }
        ';
    }

    private static function get_banner_css() {
        $settings = self::get_settings();
        $color    = sanitize_hex_color( $settings['banner_color'] );
        return '
            .gesloten-dagen-closed-banner {
                background: ' . ( $color ? $color : '#b71c1c' ) . ';
                color: #fff;
                text-align: center;
                padding: 18px 20px;
                font-size: 17px;
                font-weight: 700;
                line-height: 1.5;
                position: relative;
                z-index: 1; /* [v3.0.5] Below the header, so the open mobile menu covers it */
                box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            }
            .gesloten-dagen-closed-banner .gesloten-dagen-sub {
                display: block;
                font-weight: 400;
                font-size: 14px;
                margin-top: 4px;
                opacity: 0.9;
            }
        ';
    }

    public static function closed_css() {
        ?>
        <style id="gesloten-dagen-css">
            <?php echo self::get_banner_css(); ?>
            .gesloten-dagen-closed-inline {
                background: #fff3cd;
                border: 2px solid #ffc107;
                border-radius: 8px;
                padding: 20px 24px;
                margin-bottom: 24px;
                text-align: center;
                font-size: 16px;
                line-height: 1.6;
            }
            .gesloten-dagen-closed-inline strong {
                display: block;
                font-size: 18px;
                margin-bottom: 6px;
                color: #856404;
            }
            <?php echo self::get_hiding_css(); ?>
        </style>
        <?php
    }

    public static function inject_closed_notice( $content ) {
        if ( ! self::is_menu_page() ) return $content;

        $today   = self::today();
        $closure = self::closure( $today );
        if ( ! $closure ) return $content;

        $notice  = '<div class="gesloten-dagen-closed-inline" data-date="' . esc_attr( $today ) . '">';
        $notice .= '<strong>' . esc_html( $closure['title'] ) . '</strong>';
        $notice .= esc_html( $closure['text'] );
        if ( $closure['next'] ) {
            // Within a week the weekday is enough, after that add the date.
            $label = $closure['next'] < self::add_days( $today, 7 )
                ? self::day_labels()[ self::weekday( $closure['next'] ) ]
                : self::format_date( $closure['next'] );
            $notice .= '<br><em>' . sprintf(
                esc_html__( 'Volgende openingsdag: %s', 'gesloten-dagen' ),
                esc_html( $label )
            ) . '</em>';
        }
        $notice .= '</div>';
        return $notice . $content;
    }

    // =========================================================================
    // CACHE-SAFE JAVASCRIPT
    // =========================================================================

    public static function cache_safe_js() {
        if ( is_admin() ) return;

        // Closed dates for the next 60 days, so a cached page still knows about
        // days that start after it was cached. The server blocks orders anyway.
        $dates = array();
        for ( $i = -1; $i <= 60; $i++ ) {
            $date    = self::add_days( self::today(), $i );
            $closure = self::closure( $date );
            if ( $closure ) $dates[ $date ] = array( $closure['title'], $closure['text'] );
        }
        $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
        $css   = preg_replace( '/\s+/', ' ', self::get_banner_css() . self::get_hiding_css() );
        ?>
        <script id="gesloten-dagen-js">
        (function() {
            var closedDates = <?php echo wp_json_encode( (object) $dates, $flags ); ?>;

            // Safari-safe timezone detection
            var parts = {};
            new Intl.DateTimeFormat('en-US', { timeZone: 'Europe/Amsterdam', year: 'numeric', month: '2-digit', day: '2-digit' })
                .formatToParts(new Date()).forEach(function(p) { parts[p.type] = p.value; });
            var today = parts.year + '-' + parts.month + '-' + parts.day;
            var closure = closedDates[today];
            var isClosed = !!closure;

            if (!isClosed) {
                var b = document.getElementById('gesloten-dagen-closed-banner');
                if (b) b.remove();
                var c = document.getElementById('gesloten-dagen-css');
                if (c) c.remove();
                document.querySelectorAll('.gesloten-dagen-closed-inline').forEach(function(n) { n.remove(); });
                return;
            }

            if (!document.getElementById('gesloten-dagen-css')) {
                var s = document.createElement('style');
                s.id = 'gesloten-dagen-css';
                s.textContent = <?php echo wp_json_encode( $css, $flags ); ?>;
                document.head.appendChild(s);
            }

            // A cached page can hold the notice of an earlier closed day
            document.querySelectorAll('.gesloten-dagen-closed-inline').forEach(function(n) {
                if (n.getAttribute('data-date') !== today) n.remove();
            });

            // Banner only on pages without the yellow inline notice
            var hasInlineNotice = document.querySelector('.gesloten-dagen-closed-inline');
            if (!hasInlineNotice && !document.getElementById('gesloten-dagen-closed-banner')) {
                var bEl = document.createElement('div');
                bEl.id = 'gesloten-dagen-closed-banner';
                bEl.className = 'gesloten-dagen-closed-banner';
                bEl.textContent = closure[0];
                var sub = document.createElement('span');
                sub.className = 'gesloten-dagen-sub';
                sub.textContent = closure[1];
                bEl.appendChild(sub);

                var header = document.querySelector('#main-header, #site-header, header.fixed-header, .site-header, header[role="banner"], header');
                if (header) {
                    header.parentNode.insertBefore(bEl, header.nextSibling);
                } else {
                    var main = document.querySelector('#et-main-area, main, #main-content, .page-container');
                    if (main) main.insertBefore(bEl, main.firstChild);
                    else document.body.appendChild(bEl);
                }
            }

            // Hide remaining +/Order buttons by text content
            document.querySelectorAll('a, button, span, div').forEach(function(el) {
                var text = (el.textContent || '').trim();
                if ((text === '+' || text === 'Order' || text === 'Bestellen') && el.textContent.length < 12) {
                    var parent = el.closest('.entry-content, .et_pb_text, .exwf-list, .exwf-grid, .exwf-table, .woocommerce, [class*="exwf"], [class*="exfd"], [class*="food"]');
                    if (parent) el.style.display = 'none';
                }
            });

            // Block clicks
            document.addEventListener('click', function(e) {
                var el = e.target.closest('a, button');
                if (!el) return;
                var h = el.getAttribute('href') || '';
                var c = el.className || '';
                if (h.indexOf('add-to-cart') > -1 || h.indexOf('winkelmand') > -1 || h.indexOf('afrekenen') > -1 ||
                    c.indexOf('add_to_cart') > -1 || c.indexOf('exwf-order') > -1 || c.indexOf('exwf-btn') > -1 ||
                    c.indexOf('exfd-choice') > -1 || c.indexOf('exfd_modal') > -1) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);

            document.addEventListener('submit', function(e) {
                if (e.target && e.target.classList && e.target.classList.contains('cart')) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);
        })();
        </script>
        <?php
    }

    // =========================================================================
    // SETTINGS (tabs in WooCommerce > Settings)
    // =========================================================================

    public static function add_tabs( $tabs ) {
        $tabs['gesloten-dagen']    = __( 'Gesloten dagen', 'gesloten-dagen' );
        $tabs['leeftijdscontrole'] = __( '18+ controle', 'gesloten-dagen' );
        $tabs['bestellen']         = __( 'Bestellen', 'gesloten-dagen' );
        return $tabs;
    }

    private static function settings_url() {
        return admin_url( 'admin.php?page=wc-settings&tab=gesloten-dagen' );
    }

    /** [v3.1] Bookmarks of the page that was under WooCommerce > Gesloten Dagen. */
    public static function redirect_old_page() {
        if ( 'gesloten-dagen' !== ( $_GET['page'] ?? '' ) || ! current_user_can( 'manage_woocommerce' ) || ! class_exists( 'WooCommerce' ) ) return;
        wp_safe_redirect( self::settings_url() );
        exit;
    }

    /** Link on the plugins page, before "Deactivate". */
    public static function settings_link( $links ) {
        if ( ! current_user_can( 'manage_woocommerce' ) ) return $links;
        return array( 'settings' => '<a href="' . esc_url( self::settings_url() ) . '">' . esc_html__( 'Instellingen', 'gesloten-dagen' ) . '</a>' ) + $links;
    }

    public static function save_closed_tab() {
        self::save_tab( 'gesloten-dagen' );
    }

    public static function save_age_tab() {
        self::save_tab( 'leeftijdscontrole' );
    }

    public static function save_order_tab() {
        self::save_tab( 'bestellen' );
    }

    /** WooCommerce has checked the nonce and the user before this runs. */
    private static function save_tab( $tab ) {
        $input = wp_unslash( $_POST[ self::OPTION_KEY ] ?? array() );
        update_option( self::OPTION_KEY, self::sanitize_settings( self::merge_tab( $tab, (array) $input ) ) );
    }

    /**
     * The settings with the fields of one tab replaced. A field that was not
     * sent is an unticked box; the fields of the other tabs keep their value.
     */
    private static function merge_tab( $tab, $input ) {
        $settings = self::get_settings();
        foreach ( self::TABS[ $tab ] as $field ) $settings[ $field ] = $input[ $field ] ?? null;
        return $settings;
    }

    /** WP Super Cache. Its optional argument is a site ID, so don't pass on what the hook gives. */
    public static function clear_page_cache() {
        if ( function_exists( 'wp_cache_clear_cache' ) ) wp_cache_clear_cache();
    }

    public static function sanitize_settings( $input ) {
        $clean = array();

        $clean['closed_days'] = array();
        if ( ! empty( $input['closed_days'] ) && is_array( $input['closed_days'] ) ) {
            foreach ( $input['closed_days'] as $day ) {
                $day = (int) $day;
                if ( $day >= 1 && $day <= 7 ) $clean['closed_days'][] = $day;
            }
        }

        $clean['holidays'] = self::sanitize_holidays( $input['holidays'] ?? array() );

        $clean['banner_title'] = sanitize_text_field( $input['banner_title'] ?? '' );
        if ( empty( $clean['banner_title'] ) ) $clean['banner_title'] = self::defaults()['banner_title'];

        $clean['banner_text'] = sanitize_text_field( $input['banner_text'] ?? '' );
        if ( empty( $clean['banner_text'] ) ) $clean['banner_text'] = self::defaults()['banner_text'];

        $clean['banner_color'] = sanitize_hex_color( $input['banner_color'] ?? '' );
        if ( empty( $clean['banner_color'] ) ) $clean['banner_color'] = self::defaults()['banner_color'];

        $clean['menu_page_id'] = (int) ( $input['menu_page_id'] ?? 0 );

        // [v2.3] Alcohol settings
        $clean['alcohol_check']       = ! empty( $input['alcohol_check'] );
        $clean['alcohol_products']    = array_values( array_unique( array_filter( array_map( 'intval', (array) ( $input['alcohol_products'] ?? array() ) ), function ( $id ) { return $id > 0; } ) ) );
        $clean['alcohol_check_text']  = sanitize_text_field( $input['alcohol_check_text'] ?? '' );
        if ( empty( $clean['alcohol_check_text'] ) ) $clean['alcohol_check_text'] = self::defaults()['alcohol_check_text'];

        $clean['alcohol_check_error'] = sanitize_text_field( $input['alcohol_check_error'] ?? '' );
        if ( empty( $clean['alcohol_check_error'] ) ) $clean['alcohol_check_error'] = self::defaults()['alcohol_check_error'];

        foreach ( self::TABS['bestellen'] as $field ) $clean[ $field ] = ! empty( $input[ $field ] );

        return $clean;
    }

    /** [v2.4] Also runs on already clean data, so the output must be valid input. */
    private static function sanitize_holidays( $rows ) {
        $clean = array();
        foreach ( (array) $rows as $row ) {
            if ( ! is_array( $row ) ) continue;
            $start = sanitize_text_field( $row['start'] ?? '' );
            $end   = sanitize_text_field( $row['end'] ?? '' );
            $name  = sanitize_text_field( $row['name'] ?? '' );
            $text  = sanitize_text_field( $row['text'] ?? '' );
            if ( '' === $start && '' === $end && '' === $name && '' === $text ) continue;

            if ( ! self::is_valid_date( $start ) ) {
                self::settings_warning( sprintf( __( 'Feestdag "%s" is niet opgeslagen: vul een geldige begindatum in.', 'gesloten-dagen' ), $name ) );
                continue;
            }
            if ( '' === $end ) $end = $start;
            if ( ! self::is_valid_date( $end ) || $end < $start ) {
                self::settings_warning( sprintf( __( 'Feestdag "%1$s" (%2$s): de einddatum klopte niet en is gelijk gezet aan de begindatum.', 'gesloten-dagen' ), $name, $start ) );
                $end = $start;
            }
            $yearly = ! empty( $row['yearly'] );
            if ( $yearly && $end >= self::shift_year( $start, 1 ) ) {
                self::settings_warning( sprintf( __( 'Feestdag "%1$s" (%2$s): een periode van een jaar of langer kan niet jaarlijks herhalen.', 'gesloten-dagen' ), $name, $start ) );
                $yearly = false;
            }
            $clean[] = compact( 'start', 'end', 'name', 'text', 'yearly' );
        }
        usort( $clean, function ( $a, $b ) { return strcmp( $a['start'], $b['start'] ); } );
        return $clean;
    }

    /** Shown by render_closed_tab(). WooCommerce saves before add_settings_error() exists. */
    private static $warnings = array();

    private static function settings_warning( $message ) {
        self::$warnings[] = $message;
    }

    private static function holiday_row( $i, $h ) {
        $name   = self::OPTION_KEY . '[holidays][' . $i . ']';
        $today  = self::today();
        $status = '';
        if ( '' !== $h['start'] ) {
            if ( self::find_holiday( $today ) === $h )              $status = __( 'Vandaag gesloten', 'gesloten-dagen' );
            elseif ( empty( $h['yearly'] ) && $h['end'] < $today ) $status = __( 'Verlopen', 'gesloten-dagen' );
            else                                                  $status = __( 'Gepland', 'gesloten-dagen' );
        }
        ?>
        <tr>
            <td><input type="date" name="<?php echo esc_attr( $name ); ?>[start]" value="<?php echo esc_attr( $h['start'] ); ?>" aria-label="<?php esc_attr_e( 'Van', 'gesloten-dagen' ); ?>" /></td>
            <td><input type="date" name="<?php echo esc_attr( $name ); ?>[end]" value="<?php echo esc_attr( $h['end'] === $h['start'] ? '' : $h['end'] ); ?>" aria-label="<?php esc_attr_e( 'Tot en met', 'gesloten-dagen' ); ?>" /></td>
            <td><input type="text" name="<?php echo esc_attr( $name ); ?>[name]" value="<?php echo esc_attr( $h['name'] ); ?>" placeholder="Eerste Kerstdag" style="width:100%;" aria-label="<?php esc_attr_e( 'Naam', 'gesloten-dagen' ); ?>" /></td>
            <td><input type="text" name="<?php echo esc_attr( $name ); ?>[text]" value="<?php echo esc_attr( $h['text'] ); ?>" placeholder="<?php esc_attr_e( 'Automatisch: Bestellen kan weer op ...', 'gesloten-dagen' ); ?>" style="width:100%;" aria-label="<?php esc_attr_e( 'Eigen melding', 'gesloten-dagen' ); ?>" /></td>
            <td style="text-align:center;"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[yearly]" value="1" <?php checked( ! empty( $h['yearly'] ) ); ?> aria-label="<?php esc_attr_e( 'Elk jaar', 'gesloten-dagen' ); ?>" /></td>
            <td><?php echo esc_html( $status ); ?></td>
            <td><button type="button" class="button-link button-link-delete gesloten-dagen-holiday-remove"><?php esc_html_e( 'Verwijderen', 'gesloten-dagen' ); ?></button></td>
        </tr>
        <?php
    }

    private static function holidays_section( $holidays ) {
        $empty = array( 'start' => '', 'end' => '', 'name' => '', 'text' => '', 'yearly' => false );
        ?>
        <h2><?php esc_html_e( 'Feestdagen en vakanties', 'gesloten-dagen' ); ?></h2>
        <p><?php esc_html_e( 'Op deze datums zijn bestellingen de hele dag geblokkeerd. Laat "Tot en met" leeg voor één dag. Gebruik "Elk jaar" alleen voor feestdagen met een vaste datum, dus niet voor Pasen of Pinksteren.', 'gesloten-dagen' ); ?></p>
        <table class="widefat striped" style="max-width:1200px;">
            <thead><tr>
                <th style="width:140px;"><?php esc_html_e( 'Van', 'gesloten-dagen' ); ?></th>
                <th style="width:140px;"><?php esc_html_e( 'Tot en met', 'gesloten-dagen' ); ?></th>
                <th><?php esc_html_e( 'Naam (zichtbaar voor klanten)', 'gesloten-dagen' ); ?></th>
                <th><?php esc_html_e( 'Eigen melding (optioneel)', 'gesloten-dagen' ); ?></th>
                <th style="width:70px;"><?php esc_html_e( 'Elk jaar', 'gesloten-dagen' ); ?></th>
                <th style="width:120px;"><?php esc_html_e( 'Status', 'gesloten-dagen' ); ?></th>
                <th style="width:90px;"></th>
            </tr></thead>
            <tbody id="gesloten-dagen-holidays">
                <?php foreach ( array_values( $holidays ) as $i => $h ) self::holiday_row( $i, $h ); ?>
            </tbody>
        </table>
        <p><button type="button" class="button" id="gesloten-dagen-holiday-add"><?php esc_html_e( 'Feestdag toevoegen', 'gesloten-dagen' ); ?></button></p>
        <template id="gesloten-dagen-holiday-template"><?php self::holiday_row( '__i__', $empty ); ?></template>
        <script>
        (function() {
            var body = document.getElementById('gesloten-dagen-holidays');
            var next = body.rows.length;
            // WooCommerce enables its save button when a field changes, but doesn't see added or removed rows
            function changed() {
                document.querySelector('[name="<?php echo esc_attr( self::OPTION_KEY ); ?>[closed_days][]"]').dispatchEvent(new Event('change', { bubbles: true }));
            }
            document.getElementById('gesloten-dagen-holiday-add').addEventListener('click', function() {
                var html = document.getElementById('gesloten-dagen-holiday-template').innerHTML.replace(/__i__/g, next++);
                body.insertAdjacentHTML('beforeend', html);
                body.lastElementChild.querySelector('input').focus();
                changed();
            });
            body.addEventListener('click', function(e) {
                if (!e.target.classList.contains('gesloten-dagen-holiday-remove')) return;
                e.target.closest('tr').remove();
                changed();
            });
        })();
        </script>
        <?php
    }

    public static function render_closed_tab() {
        $settings = self::get_settings();
        foreach ( self::$warnings as $warning ) echo '<div class="notice notice-warning inline"><p>' . esc_html( $warning ) . '</p></div>';
        self::$warnings = array();
        ?>
        <h2><?php esc_html_e( 'Vaste gesloten dagen', 'gesloten-dagen' ); ?></h2>
        <p><?php esc_html_e( 'Selecteer op welke dagen bestellingen geblokkeerd moeten worden.', 'gesloten-dagen' ); ?></p>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><?php esc_html_e( 'Gesloten op', 'gesloten-dagen' ); ?></th>
                <td>
                    <fieldset>
                        <?php foreach ( self::day_labels() as $num => $label ) : ?>
                            <label style="display:inline-block; margin:0 18px 8px 0 !important;">
                                <input type="checkbox"
                                       name="<?php echo esc_attr( self::OPTION_KEY ); ?>[closed_days][]"
                                       value="<?php echo esc_attr( $num ); ?>"
                                       <?php checked( in_array( $num, (array) $settings['closed_days'], true ) ); ?>
                                />
                                <?php echo esc_html( $label ); ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                </td>
            </tr>
        </table>

        <?php self::holidays_section( (array) $settings['holidays'] ); ?>

        <h2><?php esc_html_e( 'Melding op gesloten dagen', 'gesloten-dagen' ); ?></h2>
        <p><?php esc_html_e( 'Op feestdagen maakt de plugin zelf een melding met de naam van de feestdag, in dezelfde kleur.', 'gesloten-dagen' ); ?></p>
        <table class="form-table" role="presentation">
            <tr>
                <th><label for="gesloten_dagen_banner_title"><?php esc_html_e( 'Banner titel', 'gesloten-dagen' ); ?></label></th>
                <td><input type="text" id="gesloten_dagen_banner_title" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[banner_title]" value="<?php echo esc_attr( $settings['banner_title'] ); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="gesloten_dagen_banner_text"><?php esc_html_e( 'Banner ondertekst', 'gesloten-dagen' ); ?></label></th>
                <td><input type="text" id="gesloten_dagen_banner_text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[banner_text]" value="<?php echo esc_attr( $settings['banner_text'] ); ?>" class="large-text" /></td>
            </tr>
            <tr>
                <th><label for="gesloten_dagen_banner_color"><?php esc_html_e( 'Banner kleur', 'gesloten-dagen' ); ?></label></th>
                <td><input type="color" id="gesloten_dagen_banner_color" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[banner_color]" value="<?php echo esc_attr( $settings['banner_color'] ); ?>" style="width:60px; height:36px; padding:2px; cursor:pointer;" /></td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e( 'Voorbeeld', 'gesloten-dagen' ); ?></th>
                <td>
                    <div id="gesloten_dagen_example" style="background:<?php echo esc_attr( $settings['banner_color'] ); ?>; color:#fff; text-align:center; padding:18px 20px; border-radius:6px; max-width:600px;">
                        <strong style="font-size:17px;"><?php echo esc_html( $settings['banner_title'] ); ?></strong><br />
                        <span style="font-size:14px; opacity:0.9;"><?php echo esc_html( $settings['banner_text'] ); ?></span>
                    </div>
                    <script>
                    (function() {
                        var example = document.getElementById('gesloten_dagen_example');
                        function follow(id, change) {
                            document.getElementById(id).addEventListener('input', function(e) { change(e.target.value); });
                        }
                        follow('gesloten_dagen_banner_title', function(v) { example.querySelector('strong').textContent = v; });
                        follow('gesloten_dagen_banner_text', function(v) { example.querySelector('span').textContent = v; });
                        follow('gesloten_dagen_banner_color', function(v) { example.style.background = v; });
                    })();
                    </script>
                </td>
            </tr>
        </table>

        <h2><?php esc_html_e( 'Menupagina', 'gesloten-dagen' ); ?></h2>
        <table class="form-table" role="presentation">
            <tr>
                <th><label for="gesloten_dagen_menu_page"><?php esc_html_e( 'Menu / Bestel pagina', 'gesloten-dagen' ); ?></label></th>
                <td>
                    <?php wp_dropdown_pages( array(
                        'name' => self::OPTION_KEY . '[menu_page_id]', 'id' => 'gesloten_dagen_menu_page',
                        'selected' => (int) $settings['menu_page_id'],
                        'show_option_none' => __( '-- WooCommerce Shop pagina --', 'gesloten-dagen' ),
                        'option_none_value' => 0,
                    ) ); ?>
                    <p class="description"><?php esc_html_e( 'Op gesloten dagen gaan bezoekers van de winkelwagen en het afrekenen naar deze pagina. Ook staat hier de gesloten-melding.', 'gesloten-dagen' ); ?></p>
                </td>
            </tr>
        </table>
        <?php
    }

    public static function render_age_tab() {
        $settings = self::get_settings();
        ?>
        <h2><?php esc_html_e( '18+ controle bij alcohol', 'gesloten-dagen' ); ?></h2>
        <p><?php esc_html_e( 'Conform de Alcoholwet moet bij elke online bestelling met alcohol de leeftijd van de koper worden geverifieerd. De NVWA houdt hier toezicht op.', 'gesloten-dagen' ); ?></p>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><?php esc_html_e( 'Leeftijdscontrole actief', 'gesloten-dagen' ); ?></th>
                <td>
                    <label>
                        <input type="checkbox"
                               name="<?php echo esc_attr( self::OPTION_KEY ); ?>[alcohol_check]"
                               value="1"
                               <?php checked( ! empty( $settings['alcohol_check'] ) ); ?>
                        />
                        <?php esc_html_e( 'Toon leeftijdsverificatie checkbox bij afrekenen', 'gesloten-dagen' ); ?>
                    </label>
                    <p class="description"><?php esc_html_e( 'Schakel uit als u geen alcoholhoudende dranken meer verkoopt.', 'gesloten-dagen' ); ?></p>
                </td>
            </tr>
            <?php self::alcohol_products_row( (array) $settings['alcohol_products'] ); ?>
            <tr>
                <th><label for="gesloten_dagen_alcohol_text"><?php esc_html_e( 'Checkbox tekst', 'gesloten-dagen' ); ?></label></th>
                <td>
                    <textarea id="gesloten_dagen_alcohol_text"
                              name="<?php echo esc_attr( self::OPTION_KEY ); ?>[alcohol_check_text]"
                              class="large-text" rows="3"><?php echo esc_textarea( $settings['alcohol_check_text'] ); ?></textarea>
                    <p class="description"><?php esc_html_e( 'Deze tekst verschijnt naast de checkbox op de afrekenpagina.', 'gesloten-dagen' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="gesloten_dagen_alcohol_error"><?php esc_html_e( 'Foutmelding', 'gesloten-dagen' ); ?></label></th>
                <td>
                    <input type="text" id="gesloten_dagen_alcohol_error"
                           name="<?php echo esc_attr( self::OPTION_KEY ); ?>[alcohol_check_error]"
                           value="<?php echo esc_attr( $settings['alcohol_check_error'] ); ?>"
                           class="large-text" />
                    <p class="description"><?php esc_html_e( 'Foutmelding als de klant de checkbox niet aanvinkt.', 'gesloten-dagen' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e( 'Voorbeeld', 'gesloten-dagen' ); ?></th>
                <td>
                    <div id="gesloten_dagen_age_example" style="max-width:600px;"><?php self::age_box( 'disabled' ); ?></div>
                    <script>
                    document.getElementById('gesloten_dagen_alcohol_text').addEventListener('input', function(e) {
                        document.querySelector('#gesloten_dagen_age_example span').textContent = e.target.value;
                    });
                    </script>
                </td>
            </tr>
        </table>
        <?php
    }

    public static function render_order_tab() {
        $settings = self::get_settings();
        $rows     = array(
            'require_time_slot' => array( __( 'Tijdvak', 'gesloten-dagen' ), __( 'Klant moet zelf een tijd kiezen', 'gesloten-dagen' ), __( 'Bij het afrekenen staat eerst "Kies een tijd" in plaats van automatisch het eerste tijdvak.', 'gesloten-dagen' ) ),
            'hide_coupon'       => array( __( 'Kortingscode', 'gesloten-dagen' ), __( 'Verberg de kortingscode bij het afrekenen', 'gesloten-dagen' ), __( 'Het invulveld verdwijnt en een automatische korting kan niet worden weggehaald.', 'gesloten-dagen' ) ),
            'cart_guard'        => array( __( 'Winkelwagen', 'gesloten-dagen' ), __( 'Vang een verlopen winkelwagen op', 'gesloten-dagen' ), __( 'Klanten krijgen een duidelijke melding als een gerecht niet meer in de winkelwagen staat.', 'gesloten-dagen' ) ),
        );
        ?>
        <h2><?php esc_html_e( 'Bestellen', 'gesloten-dagen' ); ?></h2>
        <table class="form-table" role="presentation">
            <?php foreach ( $rows as $field => list( $title, $label, $description ) ) : ?>
            <tr>
                <th scope="row"><?php echo esc_html( $title ); ?></th>
                <td>
                    <label>
                        <input type="checkbox"
                               name="<?php echo esc_attr( self::OPTION_KEY . "[$field]" ); ?>"
                               value="1"
                               <?php checked( ! empty( $settings[ $field ] ) ); ?>
                        />
                        <?php echo esc_html( $label ); ?>
                    </label>
                    <p class="description"><?php echo esc_html( $description ); ?></p>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }

    /** [v3.0.8] Checkbox list of all products, the selected ones first. */
    private static function alcohol_products_row( $selected ) {
        // Drafts too: a product that is hidden for a while must keep its tick
        $products = get_posts( array(
            'post_type'   => 'product',
            'post_status' => array( 'publish', 'private', 'draft', 'pending', 'future' ),
            'numberposts' => -1,
            'orderby'     => 'title',
            'order'       => 'ASC',
        ) );
        $on  = array();
        $off = array();
        foreach ( $products as $product ) {
            if ( in_array( (int) $product->ID, $selected, true ) ) $on[] = $product;
            else $off[] = $product;
        }
        ?>
        <tr>
            <th scope="row"><?php esc_html_e( 'Alcoholhoudende producten', 'gesloten-dagen' ); ?></th>
            <td>
                <div class="wc-settings-prevent-change-event"><?php // Searching is not a change to save ?>
                <input type="search" id="gesloten_dagen_product_filter" class="regular-text"
                       placeholder="<?php esc_attr_e( 'Zoek op product of categorie', 'gesloten-dagen' ); ?>"
                       aria-label="<?php esc_attr_e( 'Zoek op product of categorie', 'gesloten-dagen' ); ?>" />
                </div>
                <fieldset id="gesloten_dagen_products" style="max-width:600px; max-height:260px; overflow:auto; margin-top:8px; padding:8px 12px; background:#fff; border:1px solid #c3c4c7;">
                    <?php foreach ( array_merge( $on, $off ) as $product ) :
                        $terms = get_the_terms( $product->ID, 'product_cat' );
                        $label = $product->post_title . ( is_array( $terms ) ? ' (' . implode( ', ', array_column( $terms, 'name' ) ) . ')' : '' );
                        ?>
                        <label style="display:block; margin-bottom:6px;">
                            <input type="checkbox"
                                   name="<?php echo esc_attr( self::OPTION_KEY ); ?>[alcohol_products][]"
                                   value="<?php echo esc_attr( $product->ID ); ?>"
                                   <?php checked( in_array( (int) $product->ID, $selected, true ) ); ?>
                            />
                            <?php echo esc_html( wp_specialchars_decode( $label, ENT_QUOTES ) ); ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
                <p class="description"><?php esc_html_e( 'Het 18+ vakje verschijnt alleen als een van deze producten in de winkelwagen zit. Niets geselecteerd: het vakje verschijnt bij elke bestelling. Vink nieuwe producten met alcohol hier ook aan.', 'gesloten-dagen' ); ?></p>
                <script>
                (function() {
                    var filter = document.getElementById('gesloten_dagen_product_filter');
                    filter.addEventListener('input', function() {
                        var text = filter.value.trim().toLowerCase();
                        document.querySelectorAll('#gesloten_dagen_products label').forEach(function(l) {
                            l.style.display = l.textContent.toLowerCase().indexOf(text) > -1 ? 'block' : 'none';
                        });
                    });
                    // Enter would save the settings
                    filter.addEventListener('keydown', function(e) { if (e.key === 'Enter') e.preventDefault(); });
                })();
                </script>
            </td>
        </tr>
        <?php
    }

    // =========================================================================
    // ADMIN NOTICE
    // =========================================================================

    public static function admin_notice() {
        $holiday = self::find_holiday( self::today() );
        $name    = self::format_date( self::today() );
        if ( $holiday && '' !== $holiday['name'] ) $name .= ' (' . $holiday['name'] . ')';
        echo '<div class="notice notice-warning"><p>';
        echo '<strong>Horeca instellingen:</strong> ';
        printf( esc_html__( 'Het is vandaag %s. Bestellingen zijn geblokkeerd.', 'gesloten-dagen' ), esc_html( $name ) );
        echo '</p></div>';
    }
}

add_action( 'plugins_loaded', array( 'Gesloten_Dagen', 'init' ) );
