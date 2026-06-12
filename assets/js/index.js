const form = document.getElementById('booking-form');
            const checkIn = document.getElementById('check-in');
            const checkOut = document.getElementById('check-out');

            function formatDateToInput(date) {
                return date.toISOString().split('T')[0];
            }

            // Establece fecha mínima para check-in (hoy)
            const today = new Date();
            checkIn.min = formatDateToInput(today);

            // Cuando cambia el check-in, actualiza la fecha mínima de check-out
            checkIn.addEventListener('change', () => {
                const selectedCheckIn = new Date(checkIn.value);
                if (isNaN(selectedCheckIn)) return;

                const nextDay = new Date(selectedCheckIn);
                nextDay.setDate(nextDay.getDate() + 1);
                checkOut.min = formatDateToInput(nextDay);

                // Si check-out actual es menor al nuevo mínimo, reinícialo
                if (new Date(checkOut.value) <= selectedCheckIn) {
                    checkOut.value = '';
                }
            });

            form.addEventListener('submit', function(event) {
                event.preventDefault();

                const checkInDate = new Date(checkIn.value);
                const checkOutDate = new Date(checkOut.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0); // para comparar solo fechas

                if (checkInDate < today) {
                    alert("La fecha de entrada no puede ser anterior a hoy.");
                    return;
                }

                if (checkOutDate <= checkInDate) {
                    alert("La fecha de salida debe ser al menos un día después de la fecha de entrada.");
                    return;
                }

                form.checkValidity()
            });