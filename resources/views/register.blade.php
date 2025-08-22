<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>
    <style>
        .success { color: green; }
        .error { color: red; }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Register</h1>

    <form id="registerForm">
        <input type="text" id="first_name" placeholder="First Name" /><br><br>
        <input type="text" id="last_name" placeholder="Last Name" /><br><br>
        <input type="email" id="email" placeholder="Email" /><br><br>
        <input type="text" id="phone_number" placeholder="Phone Number" /><br><br>
        <input type="password" id="password" placeholder="Password" /><br><br>
        <input type="password" id="password_confirmation" placeholder="Confirm Password" /><br><br>
        <label>
            <input type="checkbox" id="terms" /> I agree to the Terms of Service and Privacy Policy
        </label><br><br>
        <button type="submit">Register</button>
    </form>

    <div id="message"></div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const data = {
                first_name: document.getElementById('first_name').value.trim() || null,
                last_name: document.getElementById('last_name').value.trim() || null,
                email: document.getElementById('email').value.trim() || null,
                phone_number: document.getElementById('phone_number').value.trim() || null,
                password: document.getElementById('password').value || null,
                password_confirmation: document.getElementById('password_confirmation').value || null,
                terms: document.getElementById('terms').checked
            };

            try {
                const response = await fetch('/api/Register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(data)
                });

                const contentType = response.headers.get('content-type');

                if (contentType && contentType.includes('application/json')) {
                    const result = await response.json();

                    if (response.ok) {
                       const user = result.user || {};
                       const firstName = user.first_name || 'User';

                       document.getElementById('message').innerHTML = `<div class="success">Welcome, ${firstName}!</div>`;

                       // Redirect to welcome page after success:
                       window.location.href = '/welcome';
                    } else {
                        let errorsHtml = '<div class="error"><ul>';
                        if (result.errors) {
                            for (const key in result.errors) {
                                result.errors[key].forEach(msg => errorsHtml += `<li>${msg}</li>`);
                            }
                        } else {
                            errorsHtml += `<li>${result.message || 'Registration failed.'}</li>`;
                        }
                        errorsHtml += '</ul></div>';
                        document.getElementById('message').innerHTML = errorsHtml;
                    }
                } else {
                    const text = await response.text();
                    document.getElementById('message').innerHTML = `<div class="error">Unexpected response: ${text}</div>`;
                }

            } catch (error) {
                document.getElementById('message').innerHTML = `<div class="error">Error: ${error.message}</div>`;
            }
        });
    </script>
</body>
</html>
