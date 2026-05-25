# To-Do List Application

A fully functional to-do list web application built with PHP, HTML, CSS, Bootstrap, and MySQL. This application allows users to register, log in, and manage their tasks efficiently.

## Features

- **User Authentication**: Register and login functionality with password hashing for security
- **Dashboard**: A responsive dashboard displaying all user tasks with statistics
- **CRUD Operations**:
  - **Create**: Add new tasks with title and description
  - **Read**: View all tasks in a clean, organized list
  - **Update**: Edit existing tasks (title and description)
  - **Delete**: Remove tasks from the list
  - **Mark as Complete**: Toggle task completion status
- **Task Statistics**: Display total, completed, and pending tasks
- **Session Management**: Secure logout functionality
- **Responsive Design**: Bootstrap-based responsive layout for all devices

## Project Structure

```
To-do List/
├── config/
│   └── db.php              # Database configuration and connection
├── auth/
│   ├── register.php        # User registration handler
│   ├── login.php           # User login handler
│   └── logout.php          # User logout handler
├── tasks/
│   ├── add.php             # Add new task handler
│   ├── edit.php            # Edit task page and handler
│   ├── delete.php          # Delete task handler
│   └── complete.php        # Toggle task completion
├── css/
│   └── styles.css          # Custom CSS styles
├── index.php               # Login/Register landing page
├── dashboard.php           # Main dashboard with task list
└── database_setup.sql      # Database schema and tables
```

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, etc.)
- Web browser

## Installation

### 1. Database Setup

1. Open your MySQL client (phpMyAdmin, MySQL Command Line, etc.)
2. Execute the SQL file to create the database and tables:
   ```sql
   -- Copy and paste contents from database_setup.sql
   ```
   Or run from command line:
   ```bash
   mysql -u root -p < database_setup.sql
   ```

### 2. Configuration

1. Open `config/db.php`
2. Update database credentials if needed:
   ```php
   $db_host = "localhost";
   $db_name = "todo_database";
   $db_user = "root";
   $db_password = "";
   ```

### 3. Deployment

1. Place the project in your web server's document root:
   - For Apache: `/htdocs/` or `/var/www/html/`
   - For Nginx: `/usr/share/nginx/html/`

2. Ensure proper permissions:
   ```bash
   chmod 755 -R To-do\ List/
   ```

## Usage

### Initial Setup

1. Open your browser and navigate to: `http://localhost/To-do%20List/` (or your configured path)
2. On the landing page, you'll see two tabs: **Login** and **Register**

### Registration

1. Click the **Register** tab
2. Enter:
   - Username (minimum 3 characters)
   - Email address
   - Password (minimum 6 characters)
   - Confirm password
3. Click **Create Account**
4. If successful, you'll be redirected to the login page

### Login

1. Click the **Login** tab
2. Enter your registered email and password
3. Click **Login**
4. You'll be taken to your dashboard

### Managing Tasks

#### Add a Task

1. In the left sidebar, fill in the task title (required)
2. Optionally add a description
3. Click **Add Task**
4. The new task will appear in your task list

#### View Tasks

- All your tasks are displayed in the center panel
- Each task shows:
  - Title and description
  - Creation date
  - Current status (Completed/Pending)
  - Action buttons

#### Edit a Task

1. Click the **Edit** button (pencil icon) on any task
2. Update the title and/or description
3. Click **Save Changes**
4. You'll be redirected to the dashboard

#### Delete a Task

1. Click the **Delete** button (trash icon) on any task
2. Confirm the deletion when prompted
3. The task will be permanently removed

#### Mark as Complete/Incomplete

1. Click the **Complete** button (checkmark icon) to mark a task as complete
2. Click the same button again to mark it as pending
3. Completed tasks will appear with strikethrough text

### Logout

1. Click the **Logout** button in the top-right navigation bar
2. You'll be taken back to the login page

## Security Features

- **Password Hashing**: Passwords are hashed using bcrypt algorithm
- **SQL Injection Prevention**: Uses prepared statements with parameterized queries
- **Session Management**: Secure session handling with session validation
- **Input Sanitization**: User input is trimmed and validated
- **User Isolation**: Tasks are isolated by user ID - users can only see their own tasks
- **CSRF Protection**: Implied through PHP session management

## Code Comments

All PHP, HTML, and CSS files include comprehensive comments explaining:
- Purpose of each file
- Functionality of code blocks
- Database queries and operations
- Security measures
- Bootstrap classes and custom styling

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check credentials in `config/db.php`
- Ensure database exists and tables are created

### Tasks Not Displaying
- Verify user is logged in (check session)
- Confirm tasks are created for the current user
- Check browser console for JavaScript errors

### Styling Issues
- Clear browser cache (Ctrl+F5 or Cmd+Shift+R)
- Verify Bootstrap CDN is accessible
- Check that `css/styles.css` is loading properly

### Login Issues
- Verify email exists in database
- Check password is correct (case-sensitive)
- Ensure session is enabled in PHP

## Browser Compatibility

- Chrome/Chromium 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Future Enhancements

- Task categories and tags
- Due dates and notifications
- Task priorities
- Recurring tasks
- Task sharing with other users
- Dark mode theme
- Email notifications
- Two-factor authentication

## License

This project is open source and available for personal and educational use.

## Support

For issues or questions, review the code comments for detailed explanations of each feature.

---

**Created**: May 26, 2026
**Technology Stack**: PHP, MySQL, HTML5, CSS3, Bootstrap 5
