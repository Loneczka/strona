<?php
/**
 * Single Car Template
 */

get_header();

while ( have_posts() ) :
    the_post();

    $price = get_post_meta( get_the_ID(), '_car_price', true );
    $brand = get_post_meta( get_the_ID(), '_car_brand', true );
    $model = get_post_meta( get_the_ID(), '_car_model', true );
    $year = get_post_meta( get_the_ID(), '_car_year', true );
    $mileage = get_post_meta( get_the_ID(), '_car_mileage', true );
    $fuel = get_post_meta( get_the_ID(), '_car_fuel', true );
    $gearbox = get_post_meta( get_the_ID(), '_car_gearbox', true );
    ?>

    <div class="container" style="margin-top: 40px; margin-bottom: 40px;">
        <div class="car-single-layout" style="display: flex; flex-wrap: wrap; gap: 40px;">
            <div class="car-gallery" style="flex: 1; min-width: 300px;">
                <?php
                if(has_post_thumbnail()) {
                    the_post_thumbnail('large', array('style' => 'width:100%; border-radius: 8px;'));
                } else {
                    echo '<img src="https://via.placeholder.com/800x500?text=Brak+zdjęcia" alt="Brak zdjęcia" style="width:100%; border-radius: 8px;">';
                }
                ?>
            </div>

            <div class="car-details" style="flex: 1; min-width: 300px;">
                <h1 style="margin-top: 0;"><?php the_title(); ?></h1>
                <div class="car-price" style="font-size: 32px; color: #e53935; font-weight: bold; margin-bottom: 20px;">
                    <?php echo $price ? number_format($price, 0, ',', ' ') . ' PLN' : 'Brak ceny'; ?>
                </div>

                <div class="car-specs" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <h3 style="margin-top:0; border-bottom: 1px solid #eee; padding-bottom:10px;">Specyfikacja</h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="padding: 10px 0; border-bottom: 1px solid #f5f5f5;"><strong>Marka:</strong> <?php echo esc_html($brand); ?></li>
                        <li style="padding: 10px 0; border-bottom: 1px solid #f5f5f5;"><strong>Model:</strong> <?php echo esc_html($model); ?></li>
                        <li style="padding: 10px 0; border-bottom: 1px solid #f5f5f5;"><strong>Rocznik:</strong> <?php echo esc_html($year); ?></li>
                        <li style="padding: 10px 0; border-bottom: 1px solid #f5f5f5;"><strong>Przebieg:</strong> <?php echo esc_html($mileage); ?> km</li>
                        <li style="padding: 10px 0; border-bottom: 1px solid #f5f5f5;"><strong>Paliwo:</strong> <?php echo esc_html($fuel); ?></li>
                        <li style="padding: 10px 0; border-bottom: 1px solid #f5f5f5;"><strong>Skrzynia biegów:</strong> <?php echo esc_html($gearbox); ?></li>
                    </ul>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button class="btn add-to-compare" data-id="<?php echo get_the_ID(); ?>">Porównaj</button>
                    <a href="#leasing" class="btn" style="background-color: #333;">Oblicz Leasing</a>
                </div>
            </div>
        </div>

        <div class="car-description" style="margin-top: 40px; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <h2>Opis pojazdu</h2>
            <?php the_content(); ?>
        </div>

        <div id="leasing" style="margin-top: 40px;">
            <h2 style="text-align:center;">Kalkulator Leasingowy</h2>
            <?php echo do_shortcode('[kalkulator_leasingu wartosc="' . esc_attr($price) . '"]'); ?>
        </div>
    </div>

    <?php
endwhile;

get_footer();
