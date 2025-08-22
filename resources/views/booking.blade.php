<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #f7971e, #ffd200);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}
.container {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 400px;
}
h2 { color: #333; text-align:center; margin-bottom:20px; }
input, button { width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc; }
button { background: #f7971e; color:white; font-size:16px; border:none; cursor:pointer; }
button:hover { background: #f06c00; }
</style>
</head>
<body>
<div class="container">
<h2>Create Booking</h2>
<input type="text" id="from_city" placeholder="From City">
<input type="text" id="to_city" placeholder="To City">
<input type="text" id="Vehicle_name" placeholder="Vehicle Name">
<input type="text" id="Seat_number" placeholder="Seat Number">
<input type="text" id="trip_types" placeholder="Trip Type">
<input type="text" id="Start_time" placeholder="Start Time">
<input type="text" id="passenger_firstname" placeholder="Passenger First Name">
<input type="text" id="passenger_lastname" placeholder="Passenger Last Name">
<input type="text" id="passenger_phone" placeholder="Passenger Phone">
<input type="text" id="passenger_email" placeholder="Passenger Email">
<input type="text" id="passenger_count" placeholder="Passenger Count">
<input type="text" id="Arrival_time" placeholder="Arrival Time">
<input type="text" id="Duration" placeholder="Duration">
<input type="datetime-local" id="returndate" placeholder="Return Date">
<button onclick="createBooking()">Submit Booking</button>
</div>

<script>
function createBooking() {
    const token = sessionStorage.getItem('token');
    const data = {
        from_city: document.getElementById('from_city').value,
        to_city: document.getElementById('to_city').value,
        Vehicle_name: document.getElementById('Vehicle_name').value,
        Seat_number: document.getElementById('Seat_number').value,
        trip_types: document.getElementById('trip_types').value,
        Start_time: document.getElementById('Start_time').value,
        passenger_firstname: document.getElementById('passenger_firstname').value,
        passenger_lastname: document.getElementById('passenger_lastname').value,
        passenger_phone: document.getElementById('passenger_phone').value,
        passenger_email: document.getElementById('passenger_email').value,
        passenger_count: document.getElementById('passenger_count').value,
        Arrival_time: document.getElementById('Arrival_time').value,
        Duration: document.getElementById('Duration').value,
        returndate: document.getElementById('returndate').value || null
    };

    fetch('http://127.0.0.1:8000/api/bookings', {
        method: 'POST',
        headers: {'Content-Type':'application/json', 'Authorization':'Bearer '+token},
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if(data.error){
            alert("Error: " + data.error);
        } else {
            alert("Booking Created! ID: "+data.Booking_id);
        }
    });
}
</script>
</body>
</html>
