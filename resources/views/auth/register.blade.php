@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="container">
        <h2>Register</h2>

        <form id="registerForm">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div id="message"></div>

            <button type="submit">Register</button>
            <a href="/login">Already have an account? Login</a>
        </form>
    </div>
</div>
@endsection


@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Redirect if already logged in - do this AFTER DOM loads
        if (isAuthenticated()) {
            window.location.href = '/dashboard';
            return;
        }

        // Set up REGISTER form listener (was incorrectly setup for login)
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            // Get ALL the registration fields
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const password_confirmation = document.getElementById('password_confirmation').value;
            const messageDiv = document.getElementById('message');

            clearMessages(messageDiv);

            try {
                // Call the REGISTER endpoint with ALL required fields
                const response = await apiCall('/register', {
                    method: 'POST',
                    body: JSON.stringify({
                        name,
                        email,
                        password,
                        password_confirmation
                    })
                });

                const data = await response.json();
                console.log('Register response:', data); // Debug line

                if (response.ok) {
                    // Registration successful, save token and redirect
                    setToken(data.token);
                    console.log('Registration token saved:', data.token); // Debug line
                    console.log('Token in storage after save:', localStorage.getItem('jwt_token')); // Debug line
                    window.location.href = '/dashboard';
                } else {
                    showError(messageDiv, data.message || 'Registration failed');
                }
            } catch (error) {
                showError(messageDiv, 'Network error. Please try again.');
            }
        });
    });
</script>
@endsection
