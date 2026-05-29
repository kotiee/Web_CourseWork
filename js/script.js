function openMenuPDF() {
    var pdfUrl = "js/Menu.pdf";
    
    window.open(pdfUrl, "_blank");
}

$(document).ready(function(){
    $('#reservationForm').submit(function(e){
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: 'process_reservation.php',
            data: $('#reservationForm :input').serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                } else {
                    alert('Ошибка бронирования: ' + response.error);
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                alert('Произошла ошибка: ' + status + ', ' + error);
            }
        });
    });
});


function openMap(address) {
    // Замените 'ru_RU' на язык, который вам необходим
    var mapUrl = 'https://yandex.ru/maps/?lang=ru_RU&text=' + encodeURIComponent(address);
    window.open(mapUrl, '_blank');
}
