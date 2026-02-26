<meta charset="UTF-8">
  <title>Thank You - BFC Prodigy</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f6f6f6;
      margin: 0;
      padding: 20px;
    }

    .container-flex {
      max-width: 700px;
      margin: auto;
      background: #ffffff;
      padding: 30px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    .logo {
      text-align: center !important;
      margin-bottom: 20px;
    }

    a {
      color: #0f4bde;
      text-decoration: none;
    }

    p {
      margin: 10px 0;
    }

    .svg {
      color: #d0302f;
      font-size: 18px;
    }

    .company-font {
      font-size: 22px;
      color: #d0302f;
      text-transform: uppercase;
      font-weight: bold;
      margin-top: 20px;
    }

    .margin-top12 {
      margin-top: 30px;
      font-weight: bold;
    }

    .footer {
      font-size: 12px;
      color: #777;
      padding-top: 20px;
      border-top: 1px solid #ddd;
      margin-top: 30px;
    }

    .footer-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .social-icons a {
      margin-left: 10px;
      display: inline-block;
    }

    .social-icons img {
      width: 20px;
      height: 20px;
      vertical-align: middle;
    }

    @media (max-width: 600px) {
      .footer-content {
        flex-direction: column;
        text-align: center;
      }

      .social-icons {
        margin-top: 10px;
      }
    }
  </style>



  <div class="container-fluid">
    <!-- Logo -->
    <div class="logo">
      <img src="https://bfcgroup.in/uploads/signtemp/bfc-prodigypro.png" width="350" alt="BFC Capital Logo" style="display:block !important; margin:auto !important;justify-content:center;">
    </div>

    <p>Dear {{ $name }},</p> 

    <p style="text-align: justify;">
At BFC Capital, we believe that trust is the foundation of every successful financial relationship. Over the years, your confidence in us has inspired our commitment to maintaining the highest standards of honesty, transparency, and ethical conduct.
</p>
    <p style="text-align: justify;">
We are proud to share that BFC Capital has officially taken the <b>"Satyanishtha Pratigya"</b>:  a national pledge of integrity and accountability against all forms of corruption and malpractice. This represents our continued dedication to doing what’s right, both for our clients and for the larger financial ecosystem.</p>

    <p style="text-align: justify;">
        To ensure complete transparency in our operations and remove any possibility of malpractice, we would like to reaffirm that:
  </p>
   <p style="text-align: justify;">
In compliance with the Prevention of money laundering Act BFC Capital neither deals in nor encourages its clients to deal in cash transactions of any kind.

    </p>
     <p style="text-align: justify;">
All our services are delivered through customised, client-specific financial advisory, designed to align perfectly with your individual goals and needs.
    </p>
     <p style="text-align: justify;">
Every interaction, recommendation, and transaction is guided by compliance, ethics, and regulatory integrity.
    </p>
     <p style="text-align: justify;">
While we’re doing everything we can — but to remove slightest possibility of any deviation from compliance, we are sharing details of our Top management which can be contacted for any unresolved or critical concerns
  </p>
  <p style="margin: 0;"><strong>Mr. Sunil Gupta – Director</strong></p>
      <div style="margin: 0;">sunilgupta@bfccapital.com</div>
      <p style="margin: 0;"><strong>Mr. Sharad Bindal – Director</strong></p>
      <div style="margin: 0;">sharadbindal@bfccapital.com</div>
   

    <p style="text-align: justify;"> Your trust is our greatest asset, and we remain committed to safeguarding it with sincerity, clarity, and fairness in every step of our journey together.
  </p>
  
    


    <p>Warm regards,
</p>
    <p>Team Customer Support</p>

<p>{!! $signature !!}</p>


  </div>