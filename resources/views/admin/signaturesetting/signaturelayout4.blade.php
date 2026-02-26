<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Signature</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .signature-container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .signature {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.4;
            color: #333;
        }
        .signature-main {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            border-left: 4px solid #2c5aa0;
            padding-left: 15px;
        }
        .profile-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #2c5aa0;
            flex-shrink: 0;
        }
        .content {
            flex: 1;
        }
        .name {
            font-size: 18px;
            font-weight: bold;
            color: #2c5aa0;
            margin: 0 0 5px 0;
        }
        .title {
            font-size: 14px;
            color: #666;
            margin: 0 0 10px 0;
            font-weight: 500;
        }
        .company {
            font-size: 14px;
            color: #2c5aa0;
            font-weight: 600;
            margin: 0 0 15px 0;
        }
        .contact-info {
            font-size: 12px;
            color: #555;
        }
        .contact-row {
            margin: 3px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .contact-icon {
            width: 14px;
            height: 14px;
            opacity: 0.7;
        }
        .contact-link {
            color: #2c5aa0;
            text-decoration: none;
        }
        .contact-link:hover {
            text-decoration: underline;
        }
        .divider {
            height: 1px;
            background: linear-gradient(to right, #2c5aa0, transparent);
            margin: 12px 0 8px 0;
        }
        .address {
            font-size: 11px;
            color: #777;
            line-height: 1.3;
        }
        
        /* Alternative Design */
        .signature-alt {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 15px;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
        }
        .signature-alt .signature-main {
            border-left: none;
            padding-left: 0;
        }
        .signature-alt .profile-image {
            border-color: #d4af37;
        }
        .signature-alt .name {
            color: #d4af37;
        }
        .signature-alt .company {
            color: #8b0000;
        }
        .signature-alt .contact-link {
            color: #d4af37;
        }
        .signature-alt .divider {
            background: linear-gradient(to right, #d4af37, transparent);
        }
        
        .copy-instruction {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 4px;
            font-size: 12px;
            color: #2c5aa0;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h3 style="color: #333; margin-bottom: 10px;">Professional Email Signature - Option 1 (Blue Theme)</h3>
    
    <div class="signature-container">
        <div class="signature">
            <table cellpadding="0" cellspacing="0" style="width: 100%">
                <tbody>
                    <tr>
                        <td style="width: 80%">
                             <div class="signature-main">
                <div class="content">
                    <div class="name">ASHISH VERMA</div>
                    <div class="title">Project Head</div>
                    <div class="company">BFC PUBLICATIONS</div>
                    
                    <div class="contact-info">
                        <div class="contact-row">
                            <span>📞</span>
                            <a href="tel:+919506030542" class="contact-link">+91-9506030542</a>
                        </div>
                        <div class="contact-row">
                            <span>✉️</span>
                            <a href="mailto:ashishkverma@bfcpublications.com" class="contact-link">ashishkverma@bfcpublications.com</a>
                        </div>
                        <div class="contact-row">
                            <span>🌐</span>
                            <a href="http://www.bfcpublications.com" class="contact-link">www.bfcpublications.com</a>
                        </div>
                    </div>
                    
                    <div class="divider"></div>
                    <div class="address">
                        CP-61, Viraj Khand-4, Viraj Khand, Gomti Nagar<br>
                        Lucknow, Uttar Pradesh 226010
                    </div>
                </div>
            </div>
                        </td>
                         <td class="DISPLAYPICTURE" style="width: 20%">
                      <div
                        style="
                          margin: 0 auto;
                          line-height: 0;
                          text-align: center;
                          width: 160px;
                          height: 160px;
                          border-radius: 50%;
                          background-color: #2c5aa0;
                        "
                      >
                        <img
                          width="130px"
                          style="
                            width: 150px;
                            height: 130px;
                            /* border: 3px solid #fff; */
                            border-radius: 50%;
                            margin-top: 14px;
                          "
                          src="https://bfcgroup.in/uploads/company/logo.png"
                        />
                      </div>
                    </td>
                    </tr>
                </tbody>
            </table>
           
        </div>
        <div class="copy-instruction">
            💡 To use: Select all content above, copy (Ctrl+C), and paste into your email signature settings.
        </div>
    </div>


</body>
</html>