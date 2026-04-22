<?php

// Shortcode to display comparison page
function autodealer_compare_shortcode() {
    ob_start();
    ?>
    <div id="autodealer-compare-wrapper">
        <p>Ładowanie porównywarki...</p>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('porownywarka_samochodow', 'autodealer_compare_shortcode');

// AJAX handler to get car data for comparison
add_action('wp_ajax_get_compare_data', 'autodealer_get_compare_data');
add_action('wp_ajax_nopriv_get_compare_data', 'autodealer_get_compare_data');

function autodealer_get_compare_data() {
    if(!isset($_POST['ids']) || empty($_POST['ids'])) {
        wp_send_json_error('Brak wybranych samochodów.');
    }

    $ids = array_map('intval', $_POST['ids']);

    $args = array(
        'post_type' => 'car',
        'post__in' => $ids,
        'posts_per_page' => -1,
        'orderby' => 'post__in'
    );
    $query = new WP_Query($args);

    if(!$query->have_posts()) {
        wp_send_json_error('Nie znaleziono samochodów.');
    }

    $cars = array();
    while($query->have_posts()) {
        $query->the_post();

        $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'medium') : 'https://via.placeholder.com/300x200?text=Brak+zdj%C4%99cia';

        $cars[] = array(
            'id' => get_the_ID(),
            'title' => get_the_title(),
            'link' => get_permalink(),
            'thumb' => $thumb,
            'price' => get_post_meta(get_the_ID(), '_car_price', true),
            'brand' => get_post_meta(get_the_ID(), '_car_brand', true),
            'model' => get_post_meta(get_the_ID(), '_car_model', true),
            'year' => get_post_meta(get_the_ID(), '_car_year', true),
            'mileage' => get_post_meta(get_the_ID(), '_car_mileage', true),
            'fuel' => get_post_meta(get_the_ID(), '_car_fuel', true),
            'gearbox' => get_post_meta(get_the_ID(), '_car_gearbox', true),
        );
    }
    wp_reset_postdata();

    // Generate HTML Table
    ob_start();
    ?>
    <div style="overflow-x: auto;">
        <table class="compare-table">
            <thead>
                <tr>
                    <th>Parametr</th>
                    <?php foreach($cars as $car): ?>
                        <th>
                            <img src="<?php echo esc_url($car['thumb']); ?>" alt="<?php echo esc_attr($car['title']); ?>" style="width:100%; max-width:200px; border-radius:4px;"><br>
                            <a href="<?php echo esc_url($car['link']); ?>"><?php echo esc_html($car['title']); ?></a><br>
                            <button class="remove-from-compare btn" data-id="<?php echo esc_attr($car['id']); ?>" style="padding: 5px 10px; font-size: 12px; margin-top:10px; background:#555;">Usuń</button>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Cena</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td style="color:#e53935; font-weight:bold;"><?php echo $car['price'] ? number_format($car['price'], 0, ',', ' ') . ' PLN' : '-'; ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td><strong>Marka</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td><?php echo esc_html($car['brand'] ?: '-'); ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td><strong>Model</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td><?php echo esc_html($car['model'] ?: '-'); ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td><strong>Rocznik</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td><?php echo esc_html($car['year'] ?: '-'); ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td><strong>Przebieg</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td><?php echo esc_html($car['mileage'] ? $car['mileage'] . ' km' : '-'); ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td><strong>Rodzaj paliwa</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td><?php echo esc_html($car['fuel'] ?: '-'); ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td><strong>Skrzynia biegów</strong></td>
                    <?php foreach($cars as $car): ?>
                        <td><?php echo esc_html($car['gearbox'] ?: '-'); ?></td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </div>
    <?php
    $html = ob_get_clean();

    wp_send_json_success($html);
}

// Add compare floating bar to footer
function autodealer_compare_floating_bar() {
    ?>
    <div id="compare-floating-bar" class="compare-floating-bar" style="display:none;">
        <div>Samochody do porównania: <strong id="compare-count">0</strong>/4</div>
        <div style="display:flex; gap:10px;">
            <button id="clear-compare" class="btn" style="background:#555;">Wyczyść</button>
            <a href="<?php echo esc_url(site_url('/porownywarka')); ?>" class="btn">Porównaj</a>
        </div>
    </div>
    <?php
}
add_action('wp_footer', 'autodealer_compare_floating_bar');
