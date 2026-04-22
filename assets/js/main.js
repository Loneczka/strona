jQuery(document).ready(function($) {

    // === KALKULATOR LEASINGU ===
    if($('.leasing-calculator').length > 0) {

        function updateCalculator() {
            var value = parseFloat($('#calc_car_value').val()) || 0;
            var depositPercent = parseFloat($('#calc_deposit_percent').val()) || 0;
            var buyoutPercent = parseFloat($('#calc_buyout_percent').val()) || 0;
            var months = parseInt($('#calc_months').val()) || 48;
            var interestRate = parseFloat($('.leasing-calculator').data('interest')) || 8.85; // default fallback

            // Calculate amounts based on percentages
            var depositAmount = (value * (depositPercent / 100)).toFixed(2);
            var buyoutAmount = (value * (buyoutPercent / 100)).toFixed(2);

            $('#calc_deposit_amount').val(depositAmount);
            $('#calc_buyout_amount').val(buyoutAmount);

            // Simplified PMT formula calculation
            var principal = value - depositAmount;

            if(principal <= 0) {
                $('#calc_monthly_installment').text('0.00 PLN');
                return;
            }

            var monthlyInterestRate = (interestRate / 100) / 12;
            var presentValueOfBuyout = buyoutAmount / Math.pow(1 + monthlyInterestRate, months);
            var loanAmount = principal - presentValueOfBuyout;

            var installment = 0;
            if (monthlyInterestRate > 0) {
                installment = loanAmount * (monthlyInterestRate * Math.pow(1 + monthlyInterestRate, months)) / (Math.pow(1 + monthlyInterestRate, months) - 1);
            } else {
                installment = loanAmount / months;
            }

            installment = installment.toFixed(2);
            $('#calc_monthly_installment').text(installment + ' PLN');

            // Update hidden form fields
            $('#inquiry_car_val').val(value);
            $('#inquiry_deposit').val(depositAmount);
            $('#inquiry_months').val(months);
            $('#inquiry_buyout').val(buyoutAmount);
            $('#inquiry_installment').val(installment);
        }

        // Initial calc
        updateCalculator();

        // Listeners for changes
        $('#calc_car_value, #calc_deposit_percent, #calc_buyout_percent, #calc_months').on('input change', function() {
            updateCalculator();
        });

        // If user changes amounts directly, update percents
        $('#calc_deposit_amount').on('input', function() {
            var val = parseFloat($('#calc_car_value').val()) || 1;
            var amt = parseFloat($(this).val()) || 0;
            $('#calc_deposit_percent').val(((amt / val) * 100).toFixed(2));
            updateCalculator();
        });

        $('#calc_buyout_amount').on('input', function() {
            var val = parseFloat($('#calc_car_value').val()) || 1;
            var amt = parseFloat($(this).val()) || 0;
            $('#calc_buyout_percent').val(((amt / val) * 100).toFixed(2));
            updateCalculator();
        });

        // Form submission
        $('#leasing_inquiry_form').on('submit', function(e) {
            e.preventDefault();
            var $btn = $(this).find('button');
            $btn.prop('disabled', true).text('Wysyłanie...');

            var data = {
                action: 'send_leasing_inquiry',
                name: $('#inquiry_name').val(),
                email: $('#inquiry_email').val(),
                val: $('#inquiry_car_val').val(),
                deposit: $('#inquiry_deposit').val(),
                months: $('#inquiry_months').val(),
                buyout: $('#inquiry_buyout').val(),
                installment: $('#inquiry_installment').val()
            };

            $.post(autodealer_ajax.ajax_url, data, function(response) {
                $('#inquiry_feedback').show().text(response.data);
                if(response.success) {
                    $('#inquiry_feedback').css('color', 'green');
                    $('#leasing_inquiry_form')[0].reset();
                } else {
                    $('#inquiry_feedback').css('color', 'red');
                }
                $btn.prop('disabled', false).text('Wyślij zapytanie');
            });
        });
    }

    // === PORÓWNYWARKA SAMOCHODÓW ===
    var compareList = JSON.parse(localStorage.getItem('autodealer_compare')) || [];
    var maxCompare = 4;

    function updateCompareUI() {
        if(compareList.length > 0) {
            $('#compare-floating-bar').show();
            $('#compare-count').text(compareList.length);
        } else {
            $('#compare-floating-bar').hide();
        }

        // Update buttons state
        $('.add-to-compare').each(function() {
            var id = $(this).data('id');
            if(compareList.includes(id)) {
                $(this).text('Dodano do porównania').css('background-color', '#4caf50');
            } else {
                $(this).text('Porównaj').css('background-color', '#e53935');
            }
        });
    }

    $('.add-to-compare').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');

        if(compareList.includes(id)) {
            // Remove
            compareList = compareList.filter(item => item !== id);
        } else {
            // Add
            if(compareList.length >= maxCompare) {
                alert('Możesz porównać maksymalnie ' + maxCompare + ' samochody.');
                return;
            }
            compareList.push(id);
        }

        localStorage.setItem('autodealer_compare', JSON.stringify(compareList));
        updateCompareUI();
    });

    $('#clear-compare').on('click', function() {
        compareList = [];
        localStorage.setItem('autodealer_compare', JSON.stringify(compareList));
        updateCompareUI();

        // If on compare page, reload
        if($('#autodealer-compare-wrapper').length > 0) {
            location.reload();
        }
    });

    // Handle the comparison page rendering
    if($('#autodealer-compare-wrapper').length > 0) {
        if(compareList.length === 0) {
            $('#autodealer-compare-wrapper').html('<p>Brak samochodów do porównania. Przejdź do oferty i wybierz interesujące Cię pojazdy.</p>');
        } else {
            $.post(autodealer_ajax.ajax_url, {
                action: 'get_compare_data',
                ids: compareList
            }, function(response) {
                if(response.success) {
                    $('#autodealer-compare-wrapper').html(response.data);
                } else {
                    $('#autodealer-compare-wrapper').html('<p>' + response.data + '</p>');
                }
            });
        }
    }

    // Handle remove from comparison table dynamically
    $(document).on('click', '.remove-from-compare', function() {
        var id = $(this).data('id');
        compareList = compareList.filter(item => item !== id);
        localStorage.setItem('autodealer_compare', JSON.stringify(compareList));
        updateCompareUI();

        if(compareList.length === 0) {
            $('#autodealer-compare-wrapper').html('<p>Brak samochodów do porównania. Przejdź do oferty i wybierz interesujące Cię pojazdy.</p>');
        } else {
            // re-fetch data
            $('#autodealer-compare-wrapper').html('<p>Aktualizacja...</p>');
            $.post(autodealer_ajax.ajax_url, {
                action: 'get_compare_data',
                ids: compareList
            }, function(response) {
                if(response.success) {
                    $('#autodealer-compare-wrapper').html(response.data);
                }
            });
        }
    });

    updateCompareUI();

});
