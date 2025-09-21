document.addEventListener('DOMContentLoaded', function() {
    
    // Booking form price calculation
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        const checkInInput = document.getElementById('check_in_date');
        const checkOutInput = document.getElementById('check_out_date');
        const totalNightsSpan = document.getElementById('total-nights');
        const totalPriceSpan = document.getElementById('total-price');
        const pricePerNight = parseFloat(document.getElementById('price-per-night').value);

        function calculateTotal() {
            const checkInDate = new Date(checkInInput.value);
            const checkOutDate = new Date(checkOutInput.value);

            if (checkInInput.value && checkOutInput.value && checkOutDate > checkInDate) {
                const timeDiff = checkOutDate.getTime() - checkInDate.getTime();
                const numNights = Math.ceil(timeDiff / (1000 * 3600 * 24));
                
                if (numNights > 0) {
                    const totalPrice = numNights * pricePerNight;
                    totalNightsSpan.textContent = numNights;
                    totalPriceSpan.textContent = totalPrice.toFixed(2);
                } else {
                     totalNightsSpan.textContent = 0;
                     totalPriceSpan.textContent = '0.00';
                }
            } else {
                totalNightsSpan.textContent = 0;
                totalPriceSpan.textContent = '0.00';
            }
        }

        checkInInput.addEventListener('change', calculateTotal);
        checkOutInput.addEventListener('change', calculateTotal);

        // Set min date for check-out based on check-in
        checkInInput.addEventListener('change', () => {
            if (checkInInput.value) {
                let minCheckOutDate = new Date(checkInInput.value);
                minCheckOutDate.setDate(minCheckOutDate.getDate() + 1);
                checkOutInput.min = minCheckOutDate.toISOString().split('T')[0];
            }
        });
    }

});