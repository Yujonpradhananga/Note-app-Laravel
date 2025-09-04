<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Note Taking App</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 100px; resize: vertical; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        button:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .error { color: red; margin-top: 5px; }
        .success { color: green; margin-top: 5px; }
        .note-item { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 4px; }
        .note-title { font-weight: bold; margin-bottom: 5px; }
        .note-category { color: #666; font-size: 12px; margin-bottom: 10px; }
        .note-content { margin-bottom: 10px; }
        .note-actions { }
        .hidden { display: none; }
        .auth-container { max-width: 400px; margin: 100px auto; }
    </style>
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>

    <script>
        const API_BASE = '/api';

        function getToken() {
            return localStorage.getItem('jwt_token');
        }

        function setToken(token) {
            localStorage.setItem('jwt_token', token);
        }

        function removeToken() {
            localStorage.removeItem('jwt_token');
        }

        function isAuthenticated() {
            return !!getToken();
        }

        async function apiCall(endpoint, options = {}) {
            const token = getToken();
            const headers = {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...options.headers
            };

            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            const response = await fetch(API_BASE + endpoint, {
                ...options,
                headers
            });

            if (response.status === 401) {
                removeToken();
                window.location.href = '/login';
                return;
            }

            return response;
        }

        function showError(element, message) {
            element.innerHTML = `<div class="error">${message}</div>`;
        }

        function showSuccess(element, message) {
            element.innerHTML = `<div class="success">${message}</div>`;
        }

        function clearMessages(element) {
            element.innerHTML = '';
        }
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home/yujon/projects/laravel/note-taking-app/resources/views/layouts/app.blade.php ENDPATH**/ ?>