# Laravel Notes App

A simple and elegant note-taking application built with Laravel 12, featuring JWT authentication and SQLite database. Create, edit, search, and organize your notes with ease.

## ✨ Features

- **User Authentication** - Secure JWT-based registration and login
- **Note Management** - Create, edit, delete, and view notes
- **Search Functionality** - Search through your notes by content
- **Categories** - Organize notes with optional categories
- **Responsive Design** - Clean, mobile-friendly interface
- **SQLite Database** - Lightweight, file-based database

## 🛠️ Technologies Used

- **Backend**: Laravel 12
- **Authentication**: JWT (JSON Web Tokens)
- **Database**: SQLite
- **Frontend**: Vanilla JavaScript, HTML5, CSS3
- **API**: RESTful API endpoints

## 📋 Requirements

- PHP 8.1+
- Composer
- SQLite3
- Node.js (optional, for asset compilation)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/laravel-notes-app.git
cd laravel-notes-app
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret
```

### 4. Database Setup
```bash
# Create SQLite database file
touch database/database.sqlite

# Run migrations
php artisan migrate
```

### 5. Start the Application
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 📖 Usage

### Getting Started

1. **Register**: Navigate to `/register` to create a new account
2. **Login**: Use `/login` to access your dashboard
3. **Dashboard**: View, create, edit, and manage your notes

### Creating Notes

1. Click "Add New Note" on the dashboard
2. Fill in the title, optional category, and content
3. Click "Save Note" to store your note

### Managing Notes

- **Edit**: Click the "Edit" button on any note
- **Delete**: Click the "Delete" button (with confirmation)
- **Search**: Use the search bar to find notes by content

### Search Features

- Enter keywords in the search bar
- Press "Search" to filter notes
- Click "Clear" to show all notes again

## 🔧 API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - User login
- `POST /api/logout` - User logout

### Notes Management
- `GET /api/notes` - Get all user notes
- `POST /api/notes` - Create new note
- `PUT /api/notes/{id}` - Update note
- `DELETE /api/notes/{id}` - Delete note
- `GET /api/notes/search?q={query}` - Search notes

### Request Headers
```
Content-Type: application/json
Authorization: Bearer {jwt_token}
```

## 📁 Project Structure

```
laravel-notes-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   └── NotesController.php
│   └── Models/
│       ├── User.php
│       └── Note.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── auth/register.blade.php
│   └── dashboard.blade.php
├── routes/
│   ├── web.php
│   └── api.php
└── README.md
```

## 🔒 Security Features

- JWT token-based authentication
- Password hashing with bcrypt
- CSRF protection
- Input validation and sanitization
- SQL injection prevention with Eloquent ORM

## 🛠️ Development

### Running Tests
```bash
php artisan test
```

### Database Operations
```bash
# Reset database
php artisan migrate:fresh

# Create new migration
php artisan make:migration create_notes_table

# Create new controller
php artisan make:controller NotesController --api
```

### Debugging
```bash
# Clear application cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# View logs
tail -f storage/logs/laravel.log
```

## 📱 Browser Compatibility

- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 🐛 Known Issues

- Search is case-sensitive
- No file attachment support yet
- Limited to text-based notes

## 🚀 Future Enhancements

- [ ] Rich text editor
- [ ] File attachments
- [ ] Note sharing
- [ ] Dark mode theme
- [ ] Mobile app
- [ ] Export functionality

## 📞 Support

If you encounter any issues or have questions, please [open an issue](https://github.com/your-username/laravel-notes-app/issues) on GitHub.

## 🙏 Acknowledgments

- Laravel Community
- JWT-Auth Package Contributors
- SQLite Team

---

**Made with ❤️ using Laravel 12**
