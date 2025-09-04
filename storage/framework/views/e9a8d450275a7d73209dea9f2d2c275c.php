<?php $__env->startSection('content'); ?>
<div class="auth-container">
    <div class="container">
        <h2>Login</h2>

        <form id="loginForm">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div id="message"></div>

            <button type="submit">Login</button>
            <a href="/register">Don't have an account? Register</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Redirect if already logged in - do this AFTER DOM loads
        if (isAuthenticated()) {
            window.location.href = '/dashboard';
            return;
        }

        // Set up login form listener
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const messageDiv = document.getElementById('message');

            clearMessages(messageDiv);

            try {
                const response = await apiCall('/login', {
                    method: 'POST',
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();
                console.log('Login response:', data); // Debug line

                if (response.ok) {
                    setToken(data.token); // Changed from data.access_token to data.token
                    console.log('Token saved:', data.token); // Debug line
                    console.log('Token in storage after save:', localStorage.getItem('jwt_token')); // Debug line
                    window.location.href = '/dashboard';
                } else {
                    showError(messageDiv, data.message || 'Login failed');
                }
            } catch (error) {
                showError(messageDiv, 'Network error. Please try again.');
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/yujon/projects/laravel/note-taking-app/resources/views/auth/login.blade.php ENDPATH**/ ?>