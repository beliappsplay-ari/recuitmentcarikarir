<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment Confirmation</title>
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
            background-color: #2196F3;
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
            background-color: #e3f2fd;
            padding: 15px;
            border-left: 4px solid #2196F3;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #2196F3;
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
        .success-badge {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✅ Assignment Confirmed</h1>
        <h2>Candidate Successfully Assigned</h2>
    </div>
    
    <div class="content">
        <p>Dear {{ $companyName }},</p>
        
        <p><span class="success-badge">SUCCESS</span></p>
        
        <p>You have successfully assigned a candidate to your project. Here are the assignment details:</p>
        
        <div class="highlight">
            <strong>Assignment Summary:</strong><br>
            <strong>Candidate:</strong> {{ $candidateName }}<br>
            <strong>Email:</strong> {{ $candidateEmail }}<br>
            <strong>Project:</strong> {{ $projectName }}<br>
            <strong>Position:</strong> {{ $jobTitle }}<br>
            <strong>Assignment Date:</strong> {{ $assignmentDate }}
        </div>
        
        <p><strong>What happens next:</strong></p>
        <ul>
            <li>The candidate has been notified about their assignment</li>
            <li>Employee details have been automatically processed</li>
            <li>The candidate is now ready to start work on the project</li>
            <li>You can view all assigned candidates in your company dashboard</li>
        </ul>
        
        <p><strong>Important Notes:</strong></p>
        <ul>
            <li>The candidate has completed all required forms and documentation</li>
            <li>Their employee record has been created automatically</li>
            <li>They are ready for project onboarding</li>
        </ul>
        
        <div style="text-align: center;">
            <a href="{{ url('/company/hire') }}" class="button">View Hired Candidates</a>
        </div>
        
        <p>Thank you for using our platform to manage your hiring process.</p>
        
        <p>Best regards,<br>
        The Platform Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated confirmation email.</p>
    </div>
</body>
</html>
