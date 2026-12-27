 //assesst.js
 const trips = [
            {
                id: 1,
                departure: "Casablanca",
                destination: "Marrakech",
                date: "2026-12-26",
                time: "08:30",
                price: 90,
                seats: 3,
                driver: "Yassine B."
            },
            {
                id: 2,
                departure: "Rabat",
                destination: "Tanger",
                date: "2026-12-27",
                time: "10:00",
                price: 120,
                seats: 2,
                driver: "Amine K."
            },
            {
                id: 3,
                departure: "Casablanca",
                destination: "Rabat",
                date: "2026-12-28",
                time: "09:00",
                price: 45,
                seats: 4,
                driver: "Sara M."
            },
            {
                id: 4,
                departure: "Marrakech",
                destination: "Agadir",
                date: "2026-12-29",
                time: "14:00",
                price: 85,
                seats: 2,
                driver: "Omar A."
            },
            {
                id: 5,
                departure: "Fès",
                destination: "Casablanca",
                date: "2026-12-30",
                time: "07:30",
                price: 110,
                seats: 3,
                driver: "Mehdi R."
            },
            {
                id: 6,
                departure: "Rabat",
                destination: "Marrakech",
                date: "2026-12-31",
                time: "11:00",
                price: 100,
                seats: 1,
                driver: "Salma T."
            }
        ];

        const tripList = document.getElementById("tripList");
        const searchForm = document.getElementById("searchForm");
        const emptyMessage = document.getElementById("emptyMessage");

        function displayTrips(data) {

            tripList.innerHTML = "";

            emptyMessage.classList.toggle("hidden", data.length !== 0);

            data.forEach(trip => {

                const card = document.createElement("div");

                card.className = "bg-white border border-gray-100 rounded-2xl p-6 hover:shadow-xl transition";

                card.innerHTML = `
                    <div class="flex justify-between items-center">
                        <span class="bg-orange-50 text-brand text-xs font-bold px-3 py-2 rounded-full">
                            Trajet disponible
                        </span>
                        <span class="font-bold text-xl">${trip.price} DH</span>
                    </div>

                    <div class="flex items-center gap-4 my-7">

                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-brand"></div>
                            <div class="w-0.5 h-12 bg-gray-200"></div>
                            <div class="w-3 h-3 rounded-full bg-gray-800"></div>
                        </div>

                        <div class="flex-1">
                            <div>
                                <h3 class="font-bold text-lg">${trip.departure}</h3>
                                <p class="text-gray-400 text-xs">${trip.time}</p>
                            </div>

                            <div class="mt-5">
                                <h3 class="font-bold text-lg">${trip.destination}</h3>
                                <p class="text-gray-400 text-xs">${trip.date}</p>
                            </div>
                        </div>

                    </div>

                    <div class="border-t border-gray-100 pt-5 flex justify-between items-center">

                        <div>
                            <p class="text-xs text-gray-400">Conducteur</p>
                            <p class="font-semibold text-sm mt-1">${trip.driver}</p>
                        </div>

                        <div class="text-right">
                            <p class="text-xs text-gray-400">Places disponibles</p>
                            <p class="font-bold text-sm mt-1">${trip.seats} places</p>
                        </div>

                    </div>
                `;

                tripList.appendChild(card);

            });
        }

        searchForm.addEventListener("submit", function(e) {

            e.preventDefault();

            const departure = document.getElementById("departure").value.trim().toLowerCase();
            const destination = document.getElementById("destination").value.trim().toLowerCase();
            const date = document.getElementById("date").value;

            const results = trips.filter(trip => {

                return trip.departure.toLowerCase().includes(departure) &&
                       trip.destination.toLowerCase().includes(destination) &&
                       (!date || trip.date === date);

            });

            displayTrips(results);

            document.getElementById("trajets").scrollIntoView({
                behavior: "smooth"
            });

        });

        document.getElementById("resetSearch").addEventListener("click", function() {

            searchForm.reset();
            displayTrips(trips);

        });
        
        displayTrips(trips);
