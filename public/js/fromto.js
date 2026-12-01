
$('#from-location').on('change', function() {
    let fromValue = $('#from-location').val();
    let options = $('#to-location option').show();
    if( $(this).val() !== '' ){
        options.siblings('option[value="' + fromValue + '"]').hide()
    }
    });

$('#to-location').on('change', function() {
        let toValue = $('#to-location').val();
        let options = $('#from-location option').show();
        if( $(this).val() !== '' ){
            options.siblings('option[value="' + toValue + '"]').hide()
        }
    });

    
