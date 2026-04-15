<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Congratulations! You've Been Hired!</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            padding: 50px 30px;
            text-align: center;
            color: white;
            position: relative;
        }
        .header::before {
            content: "🎉";
            font-size: 60px;
            display: block;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 18px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .congratulations-text {
            font-size: 18px;
            text-align: center;
            margin-bottom: 30px;
            color: #2c5530;
            font-weight: 500;
        }
        .job-details {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            border-left: 5px solid #28a745;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .job-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a5a1e;
            margin-bottom: 8px;
        }
        .company-name {
            font-size: 18px;
            color: #28a745;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .job-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        .job-info-item {
            background-color: white;
            padding: 10px 15px;
            border-radius: 8px;
            flex: 1;
            min-width: 200px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .job-info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .job-info-value {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }
        .btn {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            margin: 25px 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        .next-steps {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .next-steps h3 {
            color: #856404;
            margin-top: 0;
            font-size: 18px;
        }
        .next-steps p {
            color: #856404;
            margin-bottom: 0;
        }
        .footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 35px 30px;
            text-align: center;
            color: #666;
        }
        .footer h4 {
            color: #28a745;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .social-links {
            margin: 20px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #28a745;
            text-decoration: none;
            font-size: 14px;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 10px;
            }
            .header {
                padding: 30px 20px;
            }
            .content {
                padding: 25px 20px;
            }
            .job-info {
                flex-direction: column;
            }
            .job-info-item {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Congratulations!</h1>
            <p>You've been hired!</p>
        </div>
        
        <div class="content">
            <div class="congratulations-text">
                <strong>Dear {{ $candidate->name }},</strong><br>
                We are thrilled to inform you that you have been selected for the position!
            </div>
            
            <div class="job-details">
                <div class="job-title">{{ $job->title }}</div>
                <div class="company-name">{{ $company->name }}</div>
                
                <div class="job-info">
                    <div class="job-info-item">
                        <div class="job-info-label">Application Date</div>
                        <div class="job-info-value">{{ $applicationDate }}</div>
                    </div>
                    <div class="job-info-item">
                        <div class="job-info-label">Hired Date</div>
                        <div class="job-info-value">{{ $hiredDate }}</div>
                    </div>
                </div>
            </div>
            
            <div class="next-steps">
                <h3>🔄 What's Next?</h3>
                <p>The hiring team will contact you soon with details about your start date, onboarding process, and any necessary paperwork. Please keep an eye on your email and phone for their communication.</p>
            </div>
            
            <p style="font-size: 16px; line-height: 1.6;">
                Your qualifications and experience impressed our hiring team, and we are excited to have you join our organization. This is a significant achievement, and you should be proud of your success!
            </p>
            
            <div style="text-align: center;">
                <a href="{{ $actionUrl }}" class="btn">View Job Details</a>
            </div>
            
            <p style="text-align: center; margin-top: 30px; font-style: italic; color: #28a745;">
                "Success is not the key to happiness. Happiness is the key to success. If you love what you are doing, you will be successful." - Albert Schweitzer
            </p>
        </div>
        
        <div class="footer">
            <h4>Welcome to the team!</h4>
            <p>Best regards,<br>
            <strong>{{ config('app.name') }} Team</strong></p>
            
            <div class="social-links">
                <a href="#">Follow us</a> |
                <a href="#">Contact Support</a> |
                <a href="#">Visit Website</a>
            </div>
            
            <p style="margin-top: 25px; font-size: 12px; color: #999;">
                This email was sent because you applied for a position through {{ config('app.name') }}.
            </p>
        </div>
    </div>
</body>
</html>
