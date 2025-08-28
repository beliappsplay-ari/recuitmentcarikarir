# Implementasi Notifikasi Status Aplikasi dan Email Hire Candidate

## Overview
Sistem notifikasi telah diimplementasikan untuk mengirim notifikasi kepada candidate ketika:
1. Status aplikasi mereka berubah (application_group_id berubah)
2. Mereka di-hire (application_group_id = 5)

## Files yang Dibuat/Dimodifikasi

### 1. Notification Classes
- `app/Notifications/Website/Candidate/ApplicationStatusChangedNotification.php`
- `app/Notifications/Website/Candidate/CandidateHiredNotification.php`

### 2. Email Templates
- `resources/views/emails/candidate/application-status-changed.blade.php`
- `resources/views/emails/candidate/candidate-hired.blade.php`

### 3. Event & Listener System
- `app/Events/ApplicationStatusChanged.php`
- `app/Listeners/SendApplicationStatusNotification.php`
- Event terdaftar di `app/Providers/EventServiceProvider.php`

### 4. Controller Updates
- `app/Http/Controllers/Website/CompanyController.php` - method `moveApplication()`
- `app/Http/Traits/HasCompanyApplication.php` - method `applicationsSync()`

### 5. Testing Command
- `app/Console/Commands/TestNotificationCommand.php`

## Cara Kerja

### 1. Perubahan Status via AJAX (moveApplication)
Ketika company mengubah status aplikasi melalui dropdown atau drag & drop:

```php
// CompanyController@moveApplication
$application->update(['application_group_id' => $request->group_id]);
event(new ApplicationStatusChanged($application, $newStatus, $oldStatus));
```

### 2. Perubahan Status via Drag & Drop (applicationsSync)
Ketika company menggunakan kanban board untuk drag & drop:

```php
// HasCompanyApplication@applicationsSync
if ($oldStatus->id !== $newStatus->id) {
    event(new ApplicationStatusChanged($applications, $newStatus, $oldStatus));
}
```

### 3. Event Listener
```php
// SendApplicationStatusNotification@handle
- Mengirim ApplicationStatusChangedNotification untuk semua perubahan status
- Mengirim CandidateHiredNotification khusus jika application_group_id = 5
```

## Notifikasi yang Dikirim

### 1. General Status Change
- **Channel**: Database + Email
- **Template**: `emails/candidate/application-status-changed.blade.php`
- **Trigger**: Setiap perubahan application_group_id

### 2. Hire Notification  
- **Channel**: Database + Email
- **Template**: `emails/candidate/candidate-hired.blade.php`
- **Trigger**: Ketika application_group_id = 5 (hired)
- **Special**: Email dengan design congratulations yang menarik

## Database Notifications

Notifikasi tersimpan di tabel `notifications` dengan structure:
```json
{
    "title": "Application Status Updated",
    "message": "Your application for JobTitle at CompanyName has been updated to: StatusName",
    "url": "route('candidate.dashboard')",
    "job_id": 123,
    "application_id": 456,
    "status": "status_name"
}
```

## Testing

### Manual Testing
1. Login sebagai company
2. Buka job applications
3. Ubah status aplikasi candidate (drag & drop atau dropdown)
4. Check:
   - Database notifications table
   - Email yang terkirim
   - Log files untuk debug

### Command Testing
```bash
# Test status change notification
php artisan test:notification --type=status --user_id=1 --application_id=1

# Test hire notification  
php artisan test:notification --type=hire --user_id=1 --application_id=1
```

## Configuration

### Email Configuration
Pastikan email configuration di `.env` sudah benar:
```
MAIL_MAILER=smtp
MAIL_HOST=mailer.diangraha.com
MAIL_PORT=587
MAIL_USERNAME=system@mailer.diangraha.com
MAIL_PASSWORD=DGEmailer@2022
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=recruitment@diangraha.com
MAIL_FROM_NAME="Dian Graha"
```

### Queue Configuration
Saat ini menggunakan `QUEUE_CONNECTION=sync` untuk immediate processing.
Untuk production, disarankan menggunakan Redis/Database queue.

## Logging

Semua aktivitas notifikasi di-log untuk debugging:
```php
Log::info('ApplicationStatusChanged: Sending notification to user ID: ' . $user->id);
Log::error('ApplicationStatusChanged: Error sending notification - ' . $e->getMessage());
```

Check log files di `storage/logs/laravel.log`

## Features

### Email Templates
- **Responsive design** untuk mobile dan desktop
- **Professional styling** dengan gradient backgrounds
- **Company branding** dengan logo dan colors
- **Call-to-action buttons** untuk redirect ke dashboard/job details
- **Personalized content** dengan candidate name dan job details

### Database Notifications
- **Real-time updates** untuk in-app notifications
- **Rich metadata** dengan job_id, application_id, status
- **URL routing** untuk direct navigation

### Error Handling
- **Try-catch blocks** untuk prevent system crashes
- **Comprehensive logging** untuk debugging
- **Graceful fallbacks** jika user/candidate tidak ada

## Routes yang Digunakan

- `candidate.dashboard` - Candidate dashboard untuk view applications
- `job.details` - Job detail page untuk hired notifications

## Next Steps

1. **Testing**: Test semua scenarios dengan data real
2. **Queue**: Setup queue workers untuk better performance
3. **Templates**: Customize email templates sesuai brand
4. **Push Notifications**: Tambah push notifications untuk mobile app
5. **Analytics**: Track notification delivery rates

## Troubleshooting

### Common Issues

1. **Email tidak terkirim**
   - Check email configuration di `.env`
   - Check `storage/logs/laravel.log` untuk error
   - Verify SMTP credentials

2. **Notification tidak muncul**
   - Check apakah event terdaftar di EventServiceProvider
   - Verify database notifications table
   - Check user permissions

3. **Error saat testing**
   - Pastikan user dan application data exists
   - Check foreign key relationships
   - Verify route definitions exist
