<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Assignment Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .highlight {
            background-color: #e8f5e8;
            padding: 15px;
            border-left: 4px solid #4CAF50;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Congratulations!</h1>
        <h2>You have been assigned to a project!</h2>
    </div>
    
    <div class="content">
        <p>Dear {{ $candidateName }},</p>
        
        <p>We are excited to inform you that you have been successfully assigned to a new project!</p>
        
        <div class="highlight">
            <strong>Assignment Details:</strong><br>
            <strong>Project:</strong> {{ $projectName }}<br>
            <strong>Position:</strong> {{ $jobTitle }}<br>
            <strong>Company:</strong> {{ $companyName }}<br>
            <strong>Assignment Date:</strong> {{ $assignmentDate }}
        </div>
        
        <p>This is an important milestone in your career journey with us. You have successfully completed all required documentation and are now ready to begin your new role.</p>
        
        <p><strong>Next Steps:</strong></p>
        <ul>
            <li>Check your candidate dashboard for project details</li>
            <li>You will receive further instructions from the project manager</li>
            <li>Ensure all your contact information is up to date</li>
        </ul>
        
        <div style="text-align: center;">
            <a href="{{ url('/candidate/dashboard') }}" class="button">View Dashboard</a>
        </div>
        
        <p>If you have any questions, please don't hesitate to contact us.</p>
        
        <p>Best regards,<br>
        {{ $companyName }} Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
    </div>
</body>
</html>
