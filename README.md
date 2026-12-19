# Dr. Amrani Samir - Dental Clinic CMS

## Installation Instructions

### Prerequisites
- XAMPP (or similar) with PHP 8.0+ and MySQL 5.7+
- Web browser (Chrome, Firefox, Safari, Edge)

### Step 1: Database Setup

1. Start XAMPP and ensure Apache and MySQL are running
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Import the database:
   - Click "Import" tab
   - Choose file: `install/database.sql`
   - Click "Go" to execute

The database will be created with:
- Default admin user: `admin` / `admin123`
- Sample content and settings
- All required tables

### Step 2: Configuration

1. Open `config/config.php`
2. Verify the `SITE_URL` constant matches your local setup:
   ```php
   define('SITE_URL', 'http://localhost/WEBSITEAMRANI');
   ```
3. If needed, update database credentials in `config/database.php`

### Step 3: File Permissions

Ensure the `uploads` directory is writable:
```bash
chmod -R 755 uploads/
```

### Step 4: Access the System

**Public Website:**
```
http://localhost/WEBSITEAMRANI
```

**Admin Dashboard:**
```
http://localhost/WEBSITEAMRANI/admin
```

**Default Login:**
- Username: `admin`
- Password: `admin123`

---

## Admin Dashboard Features

### 1. Theme Customization (`admin/theme.php`)
- Change primary, secondary, and accent colors
- Select heading and body fonts
- Live preview of changes
- Save/reset functionality

### 2. Content Management (`admin/content.php`)
- Edit all website text dynamically
- Manage page sections
- Enable/disable sections
- Rich text editing

### 3. Media Library (`admin/media.php`)
- Upload images with automatic optimization
- Thumbnail generation
- Category organization
- Usage tracking

### 4. Services Management (`admin/services.php`)
- Add/edit/delete services
- Set pricing and duration
- Upload service images
- Reorder services

### 5. Before/After Cases (`admin/cases.php`)
- Upload before/after images
- Associate with services
- Add descriptions and disclaimers
- Control visibility

### 6. Appointments (`admin/appointments.php`)
- View all bookings
- Confirm/cancel appointments
- Add admin notes
- Filter by status

### 7. Availability (`admin/availability.php`)
- Set clinic hours
- Configure time slots
- Manage capacity

---

## API Endpoints

### Authentication
- `POST /api/auth/login.php` - Admin login
- `GET /api/auth/logout.php` - Logout
- `GET /api/auth/check.php` - Session check

### Settings
- `GET /api/settings/get.php` - Get all settings
- `POST /api/settings/update.php` - Update settings (auth required)

### Content
- `GET /api/content/get.php?page=home` - Get page content
- `POST /api/content/update.php` - Update content (auth required)

### Media
- `POST /api/media/upload.php` - Upload file (auth required)
- `GET /api/media/list.php` - List media (auth required)
- `DELETE /api/media/delete.php` - Delete media (auth required)

### Services
- `GET /api/services/list.php` - Get all services (public)

### Appointments
- `POST /api/appointments/create.php` - Book appointment (public)

---

## Customization Guide

### Changing Theme Colors

1. Login to admin dashboard
2. Go to "Theme Customization"
3. Use color pickers to select new colors
4. Preview changes in real-time
5. Click "Save Changes"
6. Refresh public website to see updates

### Editing Homepage Content

1. Login to admin dashboard
2. Go to "Content Management"
3. Select "Home" page
4. Edit section content
5. Save changes
6. Content updates immediately on public site

### Adding a Service

1. Go to "Services" in admin
2. Click "Add New Service"
3. Fill in details (name, description, pricing)
4. Upload service image
5. Save
6. Service appears on public website

### Managing Appointments

1. Go to "Appointments" in admin
2. View pending bookings
3. Click "Confirm" or "Cancel"
4. Add admin notes if needed
5. Patient receives status update

---

## Security Features

✅ Password hashing with bcrypt
✅ Prepared statements (SQL injection prevention)
✅ CSRF token protection
✅ Session timeout (30 minutes)
✅ File upload validation
✅ Input sanitization
✅ Activity logging

---

## Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify credentials in `config/database.php`
- Ensure database `dental_clinic_cms` exists

### Images Not Uploading
- Check `uploads/media/` directory exists
- Verify directory permissions (755)
- Check file size limits in `config/config.php`

### Theme Changes Not Showing
- Clear browser cache
- Verify settings saved in admin
- Check browser console for errors

### Appointments Not Working
- Verify availability is configured
- Check selected date/time is in future
- Ensure service exists

---

## Production Deployment

### Before Going Live:

1. **Update Configuration:**
   ```php
   // config/config.php
   define('SITE_URL', 'https://yourdomain.com');
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

2. **Change Admin Password:**
   - Login to admin
   - Go to "Users"
   - Change default password

3. **Enable HTTPS:**
   - Get SSL certificate
   - Update `session.cookie_secure` to `1`

4. **Configure Email:**
   - Update SMTP settings in `config/config.php`
   - Test appointment confirmations

5. **Backup Database:**
   - Regular automated backups
   - Store securely off-site

---

## Support

For issues or questions:
- Check this README
- Review code comments
- Check browser console for errors
- Verify database structure matches schema

---

## License

This is a custom-built CMS for Dr. Amrani Samir Dental Clinic.
All rights reserved.
