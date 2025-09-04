<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="header">
        <h1>My Notes</h1>
        <div>
            <button onclick="showCreateForm()">Add New Note</button>
            <button onclick="logout()" class="btn-danger">Logout</button>
        </div>
    </div>

    <!-- Search Form -->
    <div class="search-container" style="margin-bottom: 20px;">
        <form id="searchForm" style="display: flex; gap: 10px; align-items: center;">
            <input type="text" id="searchQuery" placeholder="Search notes..." style="flex: 1;">
            <button type="submit">Search</button>
            <button type="button" onclick="clearSearch()" style="background: #6c757d;">Clear</button>
        </form>
    </div>

    <div id="message"></div>

    <!-- Create Note Form -->
    <div id="createForm" class="hidden">
        <h3>Create New Note</h3>
        <form id="noteForm">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <input type="text" id="category" name="category" placeholder="Optional">
            </div>

            <div class="form-group">
                <label for="content">Content:</label>
                <textarea id="content" name="content" required></textarea>
            </div>

            <button type="submit">Save Note</button>
            <button type="button" onclick="hideCreateForm()">Cancel</button>
        </form>
    </div>

    <!-- Edit Note Form -->
    <div id="editForm" class="hidden">
        <h3>Edit Note</h3>
        <form id="editNoteForm">
            <input type="hidden" id="editNoteId">
            <div class="form-group">
                <label for="editTitle">Title:</label>
                <input type="text" id="editTitle" name="title" required>
            </div>

            <div class="form-group">
                <label for="editCategory">Category:</label>
                <input type="text" id="editCategory" name="category" placeholder="Optional">
            </div>

            <div class="form-group">
                <label for="editContent">Content:</label>
                <textarea id="editContent" name="content" required></textarea>
            </div>

            <button type="submit">Update Note</button>
            <button type="button" onclick="hideEditForm()">Cancel</button>
        </form>
    </div>

    <!-- Notes List -->
    <div id="notesList">
        <!-- Notes will be loaded here -->
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    let notes = [];

    // Load notes and check authentication on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Debug: Check what's in localStorage
        console.log('Token in localStorage:', localStorage.getItem('jwt_token'));
        console.log('isAuthenticated() returns:', isAuthenticated());

        // Check if user is authenticated after DOM is loaded
        if (!isAuthenticated()) {
            console.log('Not authenticated, redirecting to login');
            window.location.href = '/login';
            return;
        }

        console.log('User is authenticated, loading notes');
        // Load notes only if authenticated
        loadNotes();

        // Set up search form listener
        document.getElementById('searchForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const query = document.getElementById('searchQuery').value.trim();

            if (!query) {
                loadNotes(); // Load all notes if search is empty
                return;
            }

            await searchNotes(query);
        });
    });

    async function loadNotes() {
        try {
            const response = await apiCall('/notes');
            const data = await response.json();

            if (response.ok) {
                // API returns notes in data property
                notes = data.data || [];
                renderNotes();
            } else {
                showError(document.getElementById('message'), data.message || 'Failed to load notes');
            }
        } catch (error) {
            showError(document.getElementById('message'), 'Failed to load notes');
        }
    }

    // Search functionality
    async function searchNotes(query) {
        const messageDiv = document.getElementById('message');

        try {
            const response = await apiCall(`/notes/search?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (response.ok) {
                notes = data.data || [];
                renderNotes();
                showSuccess(messageDiv, `Found ${notes.length} notes matching "${query}"`);
            } else {
                showError(messageDiv, data.message || 'Search failed');
            }
        } catch (error) {
            showError(messageDiv, 'Search failed. Please try again.');
        }
    }

    function clearSearch() {
        document.getElementById('searchQuery').value = '';
        loadNotes(); // Reload all notes
        clearMessages(document.getElementById('message'));
    }

    function renderNotes() {
        const notesList = document.getElementById('notesList');

        if (notes.length === 0) {
            notesList.innerHTML = '<p>No notes found. Create your first note!</p>';
            return;
        }

        notesList.innerHTML = notes.map(note => `
            <div class="note-item">
                <div class="note-title">${escapeHtml(note.title)}</div>
                ${note.category ? `<div class="note-category">Category: ${escapeHtml(note.category)}</div>` : ''}
                <div class="note-content">${escapeHtml(note.content)}</div>
                <div class="note-actions">
                    <button onclick="editNote(${note.id})">Edit</button>
                    <button onclick="deleteNote(${note.id})" class="btn-danger">Delete</button>
                </div>
            </div>
        `).join('');
    }

    function showCreateForm() {
        document.getElementById('createForm').classList.remove('hidden');
        document.getElementById('editForm').classList.add('hidden');
    }

    function hideCreateForm() {
        document.getElementById('createForm').classList.add('hidden');
        document.getElementById('noteForm').reset();
    }

    function hideEditForm() {
        document.getElementById('editForm').classList.add('hidden');
        document.getElementById('editNoteForm').reset();
    }

    // Create note
    document.getElementById('noteForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const title = document.getElementById('title').value;
        const category = document.getElementById('category').value;
        const content = document.getElementById('content').value;
        const messageDiv = document.getElementById('message');

        try {
            const response = await apiCall('/notes', {
                method: 'POST',
                body: JSON.stringify({ title, category, content })
            });

            if (response.ok) {
                hideCreateForm();
                showSuccess(messageDiv, 'Note created successfully!');
                loadNotes();
            } else {
                const data = await response.json();
                showError(messageDiv, data.message || 'Failed to create note');
            }
        } catch (error) {
            showError(messageDiv, 'Network error. Please try again.');
        }
    });

    // Edit note
    function editNote(noteId) {
        const note = notes.find(n => n.id === noteId);
        if (!note) return;

        document.getElementById('editNoteId').value = note.id;
        document.getElementById('editTitle').value = note.title;
        document.getElementById('editCategory').value = note.category || '';
        document.getElementById('editContent').value = note.content;

        document.getElementById('editForm').classList.remove('hidden');
        document.getElementById('createForm').classList.add('hidden');
    }

    // Update note
    document.getElementById('editNoteForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const noteId = document.getElementById('editNoteId').value;
        const title = document.getElementById('editTitle').value;
        const category = document.getElementById('editCategory').value;
        const content = document.getElementById('editContent').value;
        const messageDiv = document.getElementById('message');

        try {
            const response = await apiCall(`/notes/${noteId}`, {
                method: 'PUT',
                body: JSON.stringify({ title, category, content })
            });

            if (response.ok) {
                hideEditForm();
                showSuccess(messageDiv, 'Note updated successfully!');
                loadNotes();
            } else {
                const data = await response.json();
                showError(messageDiv, data.message || 'Failed to update note');
            }
        } catch (error) {
            showError(messageDiv, 'Network error. Please try again.');
        }
    });

    // Delete note
    async function deleteNote(noteId) {
        if (!confirm('Are you sure you want to delete this note?')) return;

        const messageDiv = document.getElementById('message');

        try {
            const response = await apiCall(`/notes/${noteId}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                showSuccess(messageDiv, 'Note deleted successfully!');
                loadNotes();
            } else {
                showError(messageDiv, 'Failed to delete note');
            }
        } catch (error) {
            showError(messageDiv, 'Network error. Please try again.');
        }
    }

    // Logout
    function logout() {
        removeToken();
        window.location.href = '/login';
    }

    // Utility function to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/yujon/projects/laravel/note-taking-app/resources/views/dashboard.blade.php ENDPATH**/ ?>