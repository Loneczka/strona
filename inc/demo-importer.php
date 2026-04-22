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

    // HTML Strony Głównej
    $home_html = '
    <div class="hero-section" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url(\'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80\');">
        <div class="hero-content">
            <h1>Znajdź swój wymarzony samochód</h1>
            <p>Najwyższa jakość, sprawdzone pojazdy i atrakcyjne finansowanie. Odwiedź nasz salon i wyjedź nowym autem.</p>
            <div class="hero-buttons">
                <a href="#oferta" class="btn btn-primary">Zobacz ofertę</a>
                <a href="/kontakt" class="btn btn-secondary">Skontaktuj się</a>
            </div>
        </div>
    </div>
    <div class="features-section container">
        <div class="feature-box">
            <i class="dashicons dashicons-shield"></i>
            <h3>Gwarancja Jakości</h3>
            <p>Każdy samochód przechodzi rygorystyczny przegląd składający się z 150 punktów kontrolnych.</p>
        </div>
        <div class="feature-box">
            <i class="dashicons dashicons-bank"></i>
            <h3>Elastyczne Finansowanie</h3>
            <p>Współpracujemy z największymi bankami, oferując korzystny leasing i kredyty dopasowane do Ciebie.</p>
        </div>
        <div class="feature-box">
            <i class="dashicons dashicons-car"></i>
            <h3>Jazda Próbna</h3>
            <p>Umów się na jazdę testową dowolnym pojazdem z naszej oferty bez żadnych zobowiązań.</p>
        </div>
    </div>
    <div id="oferta" class="container" style="margin-top:60px;">
        <h2 style="text-align:center; font-size: 32px; margin-bottom:40px;">Sprawdź nasze nowości</h2>
        [samochody_lista]
    </div>';

    // HTML O nas
    $about_html = '
    <div class="page-header-banner" style="background-image: url(\'https://images.unsplash.com/photo-1560179707-f14e90ef3623?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80\');">
        <h1>O naszej firmie</h1>
    </div>
    <div class="container about-section">
        <div class="about-grid">
            <div class="about-text">
                <h2>Twoje zaufanie to nasz priorytet</h2>
                <p>Jesteśmy obecni na rynku motoryzacyjnym od ponad dekady. Naszą misją jest dostarczanie najwyższej jakości sprawdzonych samochodów używanych oraz nowych. Z dumą doradzamy naszym klientom w podejmowaniu kluczowych decyzji motoryzacyjnych.</p>
                <p>W naszym salonie pracują pasjonaci motoryzacji. Znamy się na tym co robimy i chętnie dzielimy się wiedzą, pomagając dopasować samochód idealnie do Twojego stylu życia i potrzeb biznesowych.</p>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Zespół AutoDealer" style="border-radius:8px; box-shadow:0 10px 20px rgba(0,0,0,0.1);">
            </div>
        </div>
        <div class="stats-grid" style="margin-top:60px;">
            <div class="stat-box">
                <div class="stat-number">12</div>
                <div class="stat-label">Lat na rynku</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">5000+</div>
                <div class="stat-label">Zadowolonych klientów</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">250</div>
                <div class="stat-label">Aut w ciągłej ofercie</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Wsparcie po sprzedażowe</div>
            </div>
        </div>
    </div>';

    // HTML Kontakt
    $contact_html = '
    <div class="page-header-banner" style="background-image: url(\'https://images.unsplash.com/photo-1516733725897-1aa73b87c8e8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80\');">
        <h1>Skontaktuj się z nami</h1>
    </div>
    <div class="container contact-section">
        <div class="contact-grid">
            <div class="contact-card">
                <i class="dashicons dashicons-location" style="font-size:40px; width:40px; height:40px; color:#e53935; margin-bottom:15px;"></i>
                <h3>Odwiedź Nas</h3>
                <p>ul. Motoryzacyjna 12<br>00-001 Warszawa, Polska</p>
            </div>
            <div class="contact-card">
                <i class="dashicons dashicons-phone" style="font-size:40px; width:40px; height:40px; color:#e53935; margin-bottom:15px;"></i>
                <h3>Zadzwoń</h3>
                <p>Salon: +48 111 222 333<br>Serwis: +48 333 222 111</p>
            </div>
            <div class="contact-card">
                <i class="dashicons dashicons-email" style="font-size:40px; width:40px; height:40px; color:#e53935; margin-bottom:15px;"></i>
                <h3>Napisz</h3>
                <p>kontakt@autodealer.pl<br>leasing@autodealer.pl</p>
            </div>
        </div>
        <div class="opening-hours" style="margin-top:60px; text-align:center; background:#f8f9fa; padding:40px; border-radius:8px;">
            <h2>Godziny Otwarcia Salonu</h2>
            <p style="font-size:18px;">Poniedziałek - Piątek: <strong>09:00 - 18:00</strong><br>
            Sobota: <strong>09:00 - 14:00</strong><br>
            Niedziela: <strong>Zamknięte</strong></p>
        </div>
    </div>';

    $pages = array(
        'Strona Główna' => array(
            'content' => $home_html,
            'template' => 'page-fullwidth.php'
        ),
        'O nas' => array(
            'content' => $about_html,
            'template' => 'page-fullwidth.php'
        ),
        'Kontakt' => array(
            'content' => $contact_html,
            'template' => 'page-fullwidth.php'
        ),
        'Porównywarka' => array(
            'content' => '<div class="page-header-banner" style="background-image: url(\'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80\');"><h1>Porównaj Samochody</h1></div><div class="container" style="margin-top:40px;">[porownywarka_samochodow]</div>',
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
