<?php

// Admin Settings for Leasing Calculator
function autodealer_leasing_settings_init() {
    register_setting( 'autodealer_leasing', 'autodealer_leasing_wibor' );
    register_setting( 'autodealer_leasing', 'autodealer_leasing_margin' );

    add_settings_section(
        'autodealer_leasing_section',
        'Ustawienia Kalkulatora Leasingu',
        'autodealer_leasing_section_callback',
        'autodealer_leasing'
    );

    add_settings_field(
        'autodealer_leasing_wibor',
        'WIBOR (%)',
        'autodealer_leasing_wibor_render',
        'autodealer_leasing',
        'autodealer_leasing_section'
    );

    add_settings_field(
        'autodealer_leasing_margin',
        'Marża (%)',
        'autodealer_leasing_margin_render',
        'autodealer_leasing',
        'autodealer_leasing_section'
    );
}
add_action( 'admin_init', 'autodealer_leasing_settings_init' );

function autodealer_leasing_wibor_render() {
    $options = get_option( 'autodealer_leasing_wibor' );
    $val = !empty($options) ? $options : '5.85';
    echo "<input type='text' name='autodealer_leasing_wibor' value='" . esc_attr($val) . "'>%";
}

function autodealer_leasing_margin_render() {
    $options = get_option( 'autodealer_leasing_margin' );
    $val = !empty($options) ? $options : '3.00';
    echo "<input type='text' name='autodealer_leasing_margin' value='" . esc_attr($val) . "'>%";
}

function autodealer_leasing_section_callback() {
    echo 'Ustawienia stóp procentowych używanych w kalkulatorze (Oprocentowanie = WIBOR + Marża).';
}

function autodealer_leasing_options_page() {
    add_options_page(
        'Kalkulator Leasingu',
        'Kalkulator Leasingu',
        'manage_options',
        'autodealer_leasing',
        'autodealer_leasing_options_page_html'
    );
}
add_action( 'admin_menu', 'autodealer_leasing_options_page' );

function autodealer_leasing_options_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>Ustawienia Kalkulatora Leasingu</h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'autodealer_leasing' );
            do_settings_sections( 'autodealer_leasing' );
            submit_button( 'Zapisz ustawienia' );
            ?>
        </form>
    </div>
    <?php
}

// Shortcode
function autodealer_leasing_calculator_shortcode($atts) {
    $atts = shortcode_atts( array(
        'wartosc' => '100000',
    ), $atts, 'kalkulator_leasingu' );

    $wibor = get_option('autodealer_leasing_wibor', '5.85');
    $margin = get_option('autodealer_leasing_margin', '3.00');
    $interest_rate = floatval($wibor) + floatval($margin);

    ob_start();
    ?>
    <div class="leasing-calculator" data-interest="<?php echo esc_attr($interest_rate); ?>">
        <div style="display:flex; flex-wrap:wrap; gap:30px;">
            <div style="flex:1; min-width:250px;">
                <div class="calculator-row">
                    <label>Wartość pojazdu (PLN netto):</label>
                    <input type="number" id="calc_car_value" value="<?php echo esc_attr($atts['wartosc']); ?>">
                </div>

                <div class="calculator-row">
                    <label>Wpłata własna:</label>
                    <div style="display:flex; gap:10px;">
                        <input type="number" id="calc_deposit_percent" value="20" min="0" max="100" style="width:40%;"> %
                        <input type="number" id="calc_deposit_amount" style="width:60%;"> PLN
                    </div>
                </div>

                <div class="calculator-row">
                    <label>Okres leasingu (miesiące):</label>
                    <select id="calc_months">
                        <option value="24">24 miesiące</option>
                        <option value="36">36 miesięcy</option>
                        <option value="48" selected>48 miesięcy</option>
                        <option value="60">60 miesięcy</option>
                    </select>
                </div>

                <div class="calculator-row">
                    <label>Wykup:</label>
                    <div style="display:flex; gap:10px;">
                        <input type="number" id="calc_buyout_percent" value="1" min="1" max="50" style="width:40%;"> %
                        <input type="number" id="calc_buyout_amount" style="width:60%;"> PLN
                    </div>
                </div>
            </div>

            <div style="flex:1; min-width:250px; display:flex; flex-direction:column; justify-content:center;">
                <div class="calculator-result">
                    Miesięczna rata netto:<br>
                    <strong id="calc_monthly_installment">-- PLN</strong>
                </div>

                <div style="margin-top:20px; background:#f8f9fa; padding:15px; border-radius:4px;">
                    <h4 style="margin-top:0;">Wyślij zapytanie o ten leasing</h4>
                    <form id="leasing_inquiry_form">
                        <input type="text" id="inquiry_name" placeholder="Imię i nazwisko" required>
                        <input type="email" id="inquiry_email" placeholder="Adres e-mail" required>
                        <input type="hidden" id="inquiry_car_val">
                        <input type="hidden" id="inquiry_deposit">
                        <input type="hidden" id="inquiry_months">
                        <input type="hidden" id="inquiry_buyout">
                        <input type="hidden" id="inquiry_installment">
                        <button type="submit" class="btn" style="width:100%;">Wyślij zapytanie</button>
                    </form>
                    <div id="inquiry_feedback" style="margin-top:10px; text-align:center; display:none;"></div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('kalkulator_leasingu', 'autodealer_leasing_calculator_shortcode');

// AJAX handler for form
add_action('wp_ajax_send_leasing_inquiry', 'autodealer_send_leasing_inquiry');
add_action('wp_ajax_nopriv_send_leasing_inquiry', 'autodealer_send_leasing_inquiry');

function autodealer_send_leasing_inquiry() {
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);

    $val = sanitize_text_field($_POST['val']);
    $deposit = sanitize_text_field($_POST['deposit']);
    $months = sanitize_text_field($_POST['months']);
    $buyout = sanitize_text_field($_POST['buyout']);
    $installment = sanitize_text_field($_POST['installment']);

    $to = get_option('admin_email');
    $subject = 'Nowe zapytanie o leasing - ' . get_bloginfo('name');

    $message = "Otrzymano nowe zapytanie o leasing:\n\n";
    $message .= "Od: $name ($email)\n\n";
    $message .= "Parametry leasingu:\n";
    $message .= "- Wartość pojazdu: $val PLN\n";
    $message .= "- Wpłata własna: $deposit PLN\n";
    $message .= "- Okres: $months miesięcy\n";
    $message .= "- Wykup: $buyout PLN\n";
    $message .= "- Orientacyjna rata: $installment PLN\n";

    $headers = array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email);

    if(wp_mail($to, $subject, $message, $headers)) {
        wp_send_json_success('Zapytanie wysłane. Skontaktujemy się z Tobą wkrótce.');
    } else {
        wp_send_json_error('Wystąpił błąd. Spróbuj ponownie później.');
    }
}
