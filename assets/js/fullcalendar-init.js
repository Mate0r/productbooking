document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('product-booking-calendar');
    if (!calendarEl) return;

    var idProduct = calendarEl.dataset.idProduct;

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        selectable: true,
        events: `/modules/productbooking/ajaxBooking.php?id_product=${idProduct}`, 
        select: function(info) {
            var date = info.startStr;
            fetch(`/modules/productbooking/ajaxBooking.php`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id_product: idProduct, booking_date: date})
            }).then(res => res.json()).then(data => {
                if (data.success) calendar.addEvent({title: 'Booked', start: date});
            });
        }
    });
    calendar.render();
});
