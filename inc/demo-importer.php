<?php
/**
 * Auto-create pages and demo content on theme activation
 */

function autodealer_create_demo_content() {
    // Flag to ensure we only run this once
    if ( get_option( 'autodealer_demo_installed' ) ) {
        return;
    }

    // 1. Create Pages
    $pages = array(
        'Strona Główna' => array(
            'content' => '<h1>Witamy w AutoDealer</h1><p>Najlepsze samochody w najlepszych cenach.</p>[samochody_lista]',
            'template' => 'page-fullwidth.php'
        ),
        'O nas' => array(
            'content' => '<h2>O naszej firmie</h2><p>Jesteśmy wiodącym dealerem samochodowym na rynku z wieloletnim doświadczeniem. Zapewniamy najwyższą jakość obsługi oraz szeroki wybór pojazdów dopasowanych do potrzeb każdego klienta.</p>',
            'template' => ''
        ),
        'Kontakt' => array(
            'content' => '<h2>Skontaktuj się z nami</h2><p>Masz pytania? Chętnie na nie odpowiemy!</p><ul><li>Telefon: +48 123 456 789</li><li>Email: kontakt@autodealer.pl</li><li>Adres: ul. Przykładowa 12, 00-001 Warszawa</li></ul>',
            'template' => ''
        ),
        'Porównywarka' => array(
            'content' => '[porownywarka_samochodow]',
            'template' => 'page-fullwidth.php'
        )
    );

    $homepage_id = 0;
    $blogpage_id = 0;

    foreach ( $pages as $title => $data ) {
        $page_check = get_page_by_title( $title );
        if ( ! isset( $page_check->ID ) ) {
            $new_page = array(
                'post_type'    => 'page',
                'post_title'   => $title,
                'post_content' => $data['content'],
                'post_status'  => 'publish',
                'post_author'  => 1,
            );
            $page_id = wp_insert_post( $new_page );

            if ( ! empty( $data['template'] ) ) {
                update_post_meta( $page_id, '_wp_page_template', $data['template'] );
            }

            if ( $title === 'Strona Główna' ) {
                $homepage_id = $page_id;
            }
        } else {
            if ( $title === 'Strona Główna' ) {
                $homepage_id = $page_check->ID;
            }
        }
    }

    // Create Blog Page
    $blog_check = get_page_by_title( 'Aktualności' );
    if ( ! isset( $blog_check->ID ) ) {
        $blog_page = array(
            'post_type'    => 'page',
            'post_title'   => 'Aktualności',
            'post_content' => '',
            'post_status'  => 'publish',
            'post_author'  => 1,
        );
        $blogpage_id = wp_insert_post( $blog_page );
    } else {
        $blogpage_id = $blog_check->ID;
    }

    // Set reading settings to use static front page
    if ( $homepage_id && $blogpage_id ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $homepage_id );
        update_option( 'page_for_posts', $blogpage_id );
    }

    // 2. Create Sample Cars
    $cars = array(
        array(
            'title' => 'BMW Seria 3 320i',
            'desc'  => 'Elegancki i dynamiczny sedan, idealny zarówno do miasta jak i w dłuższe trasy.',
            'meta'  => array(
                '_car_price'   => '165000',
                '_car_brand'   => 'BMW',
                '_car_model'   => 'Seria 3',
                '_car_year'    => '2021',
                '_car_mileage' => '45000',
                '_car_fuel'    => 'Benzyna',
                '_car_gearbox' => 'Automatyczna',
            )
        ),
        array(
            'title' => 'Audi Q5 40 TDI Quattro',
            'desc'  => 'Przestronny SUV klasy premium. Niezawodny napęd na cztery koła i bogate wyposażenie.',
            'meta'  => array(
                '_car_price'   => '210000',
                '_car_brand'   => 'Audi',
                '_car_model'   => 'Q5',
                '_car_year'    => '2022',
                '_car_mileage' => '28000',
                '_car_fuel'    => 'Diesel',
                '_car_gearbox' => 'Automatyczna',
            )
        ),
        array(
            'title' => 'Toyota Corolla Hybrid',
            'desc'  => 'Niezawodna i ekonomiczna hybryda. Bardzo niskie spalanie i komfort jazdy.',
            'meta'  => array(
                '_car_price'   => '115000',
                '_car_brand'   => 'Toyota',
                '_car_model'   => 'Corolla',
                '_car_year'    => '2020',
                '_car_mileage' => '62000',
                '_car_fuel'    => 'Hybryda',
                '_car_gearbox' => 'Automatyczna',
            )
        )
    );

    foreach ( $cars as $car_data ) {
        $car_check = get_page_by_title( $car_data['title'], OBJECT, 'car' );
        if ( ! isset( $car_check->ID ) ) {
            $new_car = array(
                'post_type'    => 'car',
                'post_title'   => $car_data['title'],
                'post_content' => $car_data['desc'],
                'post_status'  => 'publish',
                'post_author'  => 1,
            );
            $car_id = wp_insert_post( $new_car );

            foreach ( $car_data['meta'] as $meta_key => $meta_value ) {
                update_post_meta( $car_id, $meta_key, $meta_value );
            }
        }
    }

    // Mark demo content as installed
    update_option( 'autodealer_demo_installed', true );
}
add_action( 'after_switch_theme', 'autodealer_create_demo_content' );
