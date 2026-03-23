$(document).ready(function() {
    function getAds() {
        let search = $('#searchInput').val();
        let marka_id = $('#brandDropdown').val();
        $.ajax({
            type: 'GET',
            url: 'oglasi.php',
            data: { search: search, marka_id: marka_id },
            success: function(html) {
                $('#adsBody').html(html);
            },
            error: function() {
                $('#adsBody').html('<tr><td colspan="5">Greška!</td></tr>');
            }
        });
    }
    getAds();
    $('#brandDropdown').on('change', getAds);
    $('#searchInput').on('input', getAds);
});


$(document).on('click', '.delete-btn', function() {
    if(!confirm('Da li ste sigurni da želite da obrišete ovaj oglas?')) return;

    let id = $(this).data('id');
    let row = $(this).closest('tr');
    $.ajax({
        url: 'obrisi.php',
        type: 'POST',
        data: { id: id },
        success: function(response) {
            row.remove();
        },
        error: function(xhr) {
            if(xhr.status == 404) {
                alert('Oglas nije pronađen!');
            } else {
                alert('Greška pri brisanju!');
            }
        }
    });
});

