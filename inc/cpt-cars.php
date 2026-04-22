<?php

// Register Custom Post Type
function autodealer_cpt_car() {
    $labels = array(
        'name'                  => 'Samochody',
        'singular_name'         => 'Samochód',
        'menu_name'             => 'Samochody',
        'name_admin_bar'        => 'Samochód',
        'add_new'               => 'Dodaj nowy',
        'add_new_item'          => 'Dodaj nowy samochód',
        'new_item'              => 'Nowy samochód',
        'edit_item'             => 'Edytuj samochód',
        'view_item'             => 'Zobacz samochód',
        'all_items'             => 'Wszystkie samochody',
        'search_items'          => 'Szukaj samochodów',
        'not_found'             => 'Nie znaleziono samochodów.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'samochody' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-car',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => true, // Enable Gutenberg for CPT
    );

    register_post_type( 'car', $args );
}
add_action( 'init', 'autodealer_cpt_car' );

// Register Meta Boxes
function autodealer_add_car_metaboxes() {
    add_meta_box(
        'autodealer_car_details',
        'Dane Samochodu',
        'autodealer_car_details_callback',
        'car',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'autodealer_add_car_metaboxes' );

function autodealer_car_details_callback( $post ) {
    wp_nonce_field( 'autodealer_save_car_data', 'autodealer_car_meta_nonce' );

    $price = get_post_meta( $post->ID, '_car_price', true );
    $brand = get_post_meta( $post->ID, '_car_brand', true );
    $model = get_post_meta( $post->ID, '_car_model', true );
    $year = get_post_meta( $post->ID, '_car_year', true );
    $mileage = get_post_meta( $post->ID, '_car_mileage', true );
    $fuel = get_post_meta( $post->ID, '_car_fuel', true );
    $gearbox = get_post_meta( $post->ID, '_car_gearbox', true );

    ?>
    <style>
        .autodealer-admin-meta-row { margin-bottom: 15px; }
        .autodealer-admin-meta-row label { display: inline-block; width: 120px; font-weight: bold; }
        .autodealer-admin-meta-row input[type="text"], .autodealer-admin-meta-row input[type="number"] { width: 300px; }
    </style>
    <div class="autodealer-admin-meta-row">
        <label for="car_price">Cena (PLN):</label>
        <input type="number" id="car_price" name="car_price" value="<?php echo esc_attr( $price ); ?>">
    </div>
    <div class="autodealer-admin-meta-row">
        <label for="car_brand">Marka:</label>
        <input type="text" id="car_brand" name="car_brand" value="<?php echo esc_attr( $brand ); ?>">
    </div>
    <div class="autodealer-admin-meta-row">
        <label for="car_model">Model:</label>
        <input type="text" id="car_model" name="car_model" value="<?php echo esc_attr( $model ); ?>">
    </div>
    <div class="autodealer-admin-meta-row">
        <label for="car_year">Rocznik:</label>
        <input type="number" id="car_year" name="car_year" value="<?php echo esc_attr( $year ); ?>">
    </div>
    <div class="autodealer-admin-meta-row">
        <label for="car_mileage">Przebieg (km):</label>
        <input type="number" id="car_mileage" name="car_mileage" value="<?php echo esc_attr( $mileage ); ?>">
    </div>
    <div class="autodealer-admin-meta-row">
        <label for="car_fuel">Rodzaj paliwa:</label>
        <input type="text" id="car_fuel" name="car_fuel" value="<?php echo esc_attr( $fuel ); ?>">
    </div>
    <div class="autodealer-admin-meta-row">
        <label for="car_gearbox">Skrzynia biegów:</label>
        <input type="text" id="car_gearbox" name="car_gearbox" value="<?php echo esc_attr( $gearbox ); ?>">
    </div>
    <?php
}

function autodealer_save_car_meta( $post_id ) {
    if ( ! isset( $_POST['autodealer_car_meta_nonce'] ) || ! wp_verify_nonce( $_POST['autodealer_car_meta_nonce'], 'autodealer_save_car_data' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array( 'car_price', 'car_brand', 'car_model', 'car_year', 'car_mileage', 'car_fuel', 'car_gearbox' );

    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
        }
    }
}
add_action( 'save_post', 'autodealer_save_car_meta' );

// Shortcode to display cars listing
function autodealer_cars_listing_shortcode() {
    ob_start();

    $args = array(
        'post_type' => 'car',
        'posts_per_page' => -1,
    );
    $query = new WP_Query($args);

    if ( $query->have_posts() ) {
        echo '<div class="cars-grid">';
        while ( $query->have_posts() ) {
            $query->the_post();
            $price = get_post_meta( get_the_ID(), '_car_price', true );
            $year = get_post_meta( get_the_ID(), '_car_year', true );
            $mileage = get_post_meta( get_the_ID(), '_car_mileage', true );
            $fuel = get_post_meta( get_the_ID(), '_car_fuel', true );

            ?>
            <div class="car-card">
                <a href="<?php the_permalink(); ?>" class="car-thumbnail">
                    <?php
                    if(has_post_thumbnail()) {
                        the_post_thumbnail('medium');
                    } else {
                        echo '<img src="https://via.placeholder.com/400x250?text=Brak+zdjęcia" alt="Brak zdjęcia">';
                    }
                    ?>
                </a>
                <div class="car-content">
                    <h3 class="car-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="car-price"><?php echo $price ? number_format($price, 0, ',', ' ') . ' PLN' : 'Brak ceny'; ?></div>
                    <div class="car-meta">
                        <span><i class="dashicons dashicons-calendar-alt"></i> <?php echo esc_html($year); ?></span>
                        <span><i class="dashicons dashicons-dashboard"></i> <?php echo esc_html($mileage); ?> km</span>
                        <span><i class="dashicons dashicons-filter"></i> <?php echo esc_html($fuel); ?></span>
                    </div>
                    <div class="car-actions" style="display:flex; justify-content: space-between;">
                        <a href="<?php the_permalink(); ?>" class="btn">Szczegóły</a>
                        <button class="btn add-to-compare" data-id="<?php echo get_the_ID(); ?>">Porównaj</button>
                    </div>
                </div>
            </div>
            <?php
        }
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p>Brak samochodów w ofercie.</p>';
    }

    return ob_get_clean();
}
add_shortcode('samochody_lista', 'autodealer_cars_listing_shortcode');
