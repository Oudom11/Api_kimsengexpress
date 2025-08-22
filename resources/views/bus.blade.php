<!DOCTYPE html>
<html>
<head>
    <title>Bus Booking</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
        .bus-card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .bus-card h2 { margin-top: 0; }
        .info { display: flex; align-items: center; margin: 8px 0; }
        .info svg { margin-right: 8px; }
        .price { font-weight: bold; font-size: 18px; margin-top: 10px; }
        .book-btn { margin-top: 15px; background: #1abc9c; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
        .book-btn:hover { background: #16a085; }
    </style>
</head>
<body>

<h1>Available Buses</h1>
<div id="bus-container"></div>

<script>
async function fetchBuses() {
    try {
        const response = await fetch('/api/routes'); // your API endpoint
        const buses = await response.json();

        const container = document.getElementById('bus-container');
        container.innerHTML = '';

        buses.forEach(bus => {
            const busCard = document.createElement('div');
            busCard.className = 'bus-card';
            busCard.innerHTML = `
                // <h2>${bus.name}</h2>
                <div class="info">📍 ${bus.from_city.City_name} → ${bus.to_city.City_name}</div>
                <div class="info">🕓 Arrival: ${bus.Arrival_time}</div>
                <div class="info">⏳ Duration: ${bus.Duration}</div>
                <div class="info">👥 Passengers: ${'123'}</div>
                <div class="price">price: $${'12'}</div>
                <button class="book-btn" onclick="bookNow(${bus.Route_id})">Book Now</button>
            `;
            container.appendChild(busCard);
        });

    } catch (err) {
        document.getElementById('bus-container').innerHTML = 'Error loading buses: ' + err.message;
    }
}

function bookNow(busId) {
    alert('Booking bus with ID: ' + busId);
    // Here you can call your booking API endpoint
}

fetchBuses();
</script>

</body>
</html>
