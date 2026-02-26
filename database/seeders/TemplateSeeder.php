<?php

namespace Database\Seeders;

use App\Models\TemplateSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $html = <<<'HTML'
          '<meta charset="UTF-8">
  <title>Thank You - BFC Capital</title>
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
      text-align: center;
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
      <img src="https://bfcgroup.in/assets/images/bfc-cap-logo.png" width="220" alt="BFC Capital Logo">
    </div>

    <p>Dear {{ $name }},</p>

    <p style="text-align: justify;">
      As BFC Capital proudly marks 21 years of guiding financial journeys and
      celebrates approaching the ₹1,000 Crore AUM milestone, we remain deeply
      committed to what matters most — you.
    </p>
    <p style="text-align: justify;">
      Over the years, we've gone far beyond the conventional. From curating
      handpicked investment strategies to empowering you through advanced
      investment apps and tools like <span style="font-weight: 700;"> Prodigy Pro </span> to providing data-backed
      insights, every move we make is with one goal: to make your investment
      journey seamless, smart, and stress-free. To take personalisation to the
      next level, we've appointed a Dedicated Relationship Manager — someone
      who will be with you at every step of your journey, from wealth creation
      to grievance resolution.
    </p>

    <p style="text-align: justify;">
      We're doing everything we can — but even with the best of systems and
      people in place, we know that small gaps may still exist. And that's
      exactly what we want to eliminate for you. We're not just aiming for
      service excellence — we're aiming for perfection. Every feedback, every
      insight from you helps us refine, realign, and raise the bar even
      higher.
    </p>

    <p style="text-align: justify;">
      To ensure transparent and timely support, we are sharing our official
      Escalation Matrix:
    </p>
    <div class="company-font">Escalation Matrix</div>

    <p style="font-weight: bold">Level 1 - Customer Support</p>

    <p>
      <img src="https://cdn-icons-png.flaticon.com/512/455/455705.png" alt="Mobile Icon" width="16" style="vertical-align: middle; margin-right: 5px">
      <a href="tel:7347700888">7347700888</a>
    </p>

    <p>
      <span class="svg">✉</span>
      <a href="mailto:customersupport@bfccapital.com">&nbsp;customersupport@bfccapital.com</a>
    </p>

    <p style="font-weight: bold; margin-top: 10px">
      Level 2 – For unresolved or critical concerns
    </p>

    <span>
      <span style="color: #f06292; font-size: 16px">🧑‍💼</span>
      <span style="font-weight: bold"> Sunil Gupta (Director) </span>
    </span>
    <p>
      <span class="svg">✉</span>
      <a href="mailto:sunilgupta@bfccapital.com">&nbsp;sunilgupta@bfccapital.com</a>
    </p>
    <p>Let's continue building a smarter financial future!</p>
    <p>- Team BFC Capital</p>

    <!-- Footer -->
    <div>
      <table cellpadding="0" cellspacing="0" style="max-width: 600px" width="100%">
        <tbody>
          <tr>
            <td style="padding: 12px 0">
              <table cellpadding="0" cellspacing="0" style="width: 100%">
                <tbody>
                  <tr>
                    <td style="width: 200px" width="200">
                      <div style="
                            margin: 0 auto;
                            line-height: 0;
                            text-align: center;
                            width: 160px;
                            height: 160px;
                            border-radius: 50%;
                            background-color: #c10707;
                          ">
                        <img src="https://bfcgroup.in/uploads/signtemp/sejal.jpeg" style="
                              max-width: 130px;
                              height: auto;
                              object-fit: cover;
                              border-radius: 50%;
                              margin-top: 13px;
                            " width="130px">
                      </div>
                      <div>
                        <img alt="bfc-cap" src="https://bfcgroup.in/uploads/signtemp/bfc-logo.png" style="
                              width: 180px;
                              height: auto;
                              border: 0;
                              margin-top: 1px;
                            " width="100">
                      </div>
                    </td>
                    <td>
                      <table cellpadding="0" cellspacing="0" style="width: 100%">
                        <tbody>
                          <tr>
                            <td style="
                                  border-bottom: 1px solid #a1a4aa;
                                  padding-bottom: 0;
                                ">
                              <p style="
                                    font-family: system-ui, -apple-system,
                                      Segoe UI, Roboto, Ubuntu, Cantarell,
                                      Noto Sans, sans-serif;
                                    font-size: 20px;
                                    color: #c10707;
                                    font-weight: 700;
                                    text-transform: uppercase;
                                    margin: 0;
                                  ">
                                Sejal Verma
                              </p>
                              <p style="
                                    font-family: system-ui, -apple-system,
                                      Segoe UI, Roboto, Ubuntu, Cantarell,
                                      Noto Sans, sans-serif;
                                    font-size: 14px;
                                    margin: 5px 0 0;
                                  ">Manager -Customer Support <span style="
                                      font-weight: 600;
                                      font-family: system-ui, -apple-system,
                                        Segoe UI, Roboto, Ubuntu, Cantarell,
                                        Noto Sans, sans-serif;
                                      font-size: 14px;
                                      margin: 5px 0;
                                    ">
                                </span>
                              </p>
                            </td>
                          </tr>
                          <tr>
                            <td style="line-height: 1.6; padding-top: 16px" valign="top">
                              <table cellpadding="0" cellspacing="0" style="
                                    font-family: system-ui, -apple-system,
                                      Segoe UI, Roboto, Ubuntu, Cantarell,
                                      Noto Sans, sans-serif;
                                    font-size: 14px;
                                    width: 100%;
                                  ">
                                <tbody>
                                  <tr>
                                    <td>
                                      <b style="color: #c10707"> Phone </b>
                                    </td>
                                    <td style="width: 30px; text-align: center">
                                      :
                                    </td>
                                    <td style="color: #444444;">7347700888, 0522-3514141</td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <b style="color: #c10707"> Email </b>
                                    </td>
                                    <td style="width: 30px; text-align: center">
                                      :
                                    </td>
                                    <td>
                                      <a href="mailto:customersupport@bfccapital.com" rel="noopener" style="
                                            text-decoration: none;
                                            color: #444444;
                                          " target="_blank">
                                        customersupport@bfccapital.com
                                      </a>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <b style="color: #c10707"> Website </b>
                                    </td>
                                    <td style="width: 30px; text-align: center">
                                      :
                                    </td>
                                    <td>
                                      <a href="#" rel="noopener" style="text-decoration: none; color: #444444;" target="_blank">
                                        www.bfccapital.com
                                      </a>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td style="vertical-align: top">
                                      <b style="color: #c10707"> Address </b>
                                    </td>
                                    <td style="vertical-align: top; width: 30px;text-align: center;">: </td>
                                    <td style="color: #444444 !important">
                                      <span style="color: #000000 !important">
                                        <a href="#" rel="noopener" style="
                                            text-decoration: none;
                                            color: #444444;
                                          " target="_blank"> CP-61, Viraj Khand-4, Viraj Khand,
                                          Gomti Nagar, Lucknow, Uttar Pradesh
                                          226010
                                        </a>
                                      </span>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td></td>

                          </tr>
                        </tbody>
                      </table>
                    </td>
                  </tr>
                </tbody>
              </table>
            </td>
          </tr>
        </tbody>
      </table>
      <div style="font-family: Arial, sans-serif;">
        <table style="width: 100%; font-size: 18px; color: #212121;max-width: 600px;">
          <tbody><tr>
            <td colspan="3">
              <p style="
                font-family: system-ui, -apple-system,
                                      Segoe UI, Roboto, Ubuntu, Cantarell,
                                      Noto Sans, sans-serif;
                                    font-size: 14px;
                                    width: 100%;font-weight: bold;">
                BFC in Numbers!
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding: 10px 0">
              <span style="color: #f06292; font-size: 22px"><img src="https://bfcgroup.in/uploads/signtemp/rupee.png" alt="investment" style="width: 18px; height: 18px"></span>
              <strong style="color: #000"> 9.5 Billion+</strong><br>
              <span style="color: #757575; font-size: 14px">AUM</span>
            </td>
            <td style="padding: 10px 0">
              <span style="color: #f06292; font-size: 22px"><img src="https://bfcgroup.in/uploads/signtemp/cities.png" alt="building" style="width: 18px; height: 18px"></span>
              <strong style="color: #000"> 80+</strong><br>
              <span style="color: #757575; font-size: 14px">Cities</span>
            </td>
            <td style="padding: 10px 0">
              <span style="color: #f06292; font-size: 22px">
                <img src="https://bfcgroup.in/uploads/signtemp/rupee.png" alt="pms" style="width: 18px; height: 18px"></span>
              <strong style="color: #000"> 300 Million+</strong><br>
              <span style="color: #757575; font-size: 14px">Assets in PMS</span>
            </td>
          </tr>
          <tr>
            <td style="padding: 10px 5px 10px 0">
              <span style="color: #f06292; font-size: 32px"><img src="https://bfcgroup.in/uploads/signtemp/happy.png" alt="happy" style="width: 25px; height: 25px"></span>
              <strong style="color: #000"> 100+</strong><br>
              <span style="color: #757575; font-size: 14px">Institutional Clients</span>
            </td>
            <td style="padding: 10px 10px 10px 0">
              <span style="color: #f06292; font-size: 22px"><img src="https://bfcgroup.in/uploads/signtemp/client.png" alt="client" style="width: 25px; height: 25px"></span>
              <strong style="color: #000"> 16,000+</strong><br>
              <span style="color: #757575; font-size: 14px">Retail Clients</span><br>
            </td>
            <td style="padding: 10px 10px 10px 0">
              <span style="color: #f06292; font-size: 22px"><img src="https://bfcgroup.in/uploads/signtemp/manager.png" alt="manager" style="width: 25px; height: 25px"></span>
              <strong style="color: #000"> 22+</strong><br>
              <span style="color: #757575; font-size: 14px">Managers</span>
            </td>
          </tr>
          <tr>
            <td colspan="3" style="margin: auto !important;">
              <hr>
              <center>
                <a href="https://www.facebook.com/bfccapital/" style="
                                      display: inline-block;
                                      line-height: 0;
                                      margin-right: 8px;
                                    " target="_blank">
                  <img alt="Facebook" src="https://bfcgroup.in/uploads/signtemp/newfacebook.png" style="
                                        max-width: 24px;
                                        height: auto;
                                        border: 0;
                                      " width="24">
                </a>
                <a href="https://twitter.com/BFCCapital?t=uEm_AvwxJ-ZYgOHCBOQUJg&amp;s=09" style="
                                      display: inline-block;
                                      line-height: 0;
                                      margin-right: 8px;
                                    " target="_blank">
                  <img alt="Twitter" src="https://bfcgroup.in/uploads/signtemp/newtwitter.png" style="
                                        max-width: 24px;
                                        height: auto;
                                        border: 0;
                                      " width="24">
                </a>
                <a href="https://www.linkedin.com/company/bfccapitalpvtltd" style="
                                      display: inline-block;
                                      line-height: 0;
                                      margin-right: 8px;
                                    " target="_blank">
                  <img alt="LinkedIn" src="https://bfcgroup.in/uploads/signtemp/newlinkedin.png" style="
                                        max-width: 24px;
                                        height: auto;
                                        border: 0;
                                      " width="24">
                </a>
                <a href="https://www.youtube.com/@bfccapitalpvtltd" style="
                                      display: inline-block;
                                      line-height: 0;
                                      margin-right: 8px;
                                    " target="_blank">
                  <img alt="YouTube" src="https://bfcgroup.in/uploads/signtemp/newyoutube.png" style="
                                        max-width: 24px;
                                        height: auto;
                                        border: 0;
                                      " width="24">
                </a>
                <a href="https://instagram.com/bfccapitalpvtltd" style="
                                      display: inline-block;
                                      line-height: 0;
                                      margin-right: 8px;
                                    " target="_blank">
                  <img alt="Instagram" src="https://bfcgroup.in/uploads/signtemp/newinstagram.png" style="
                                        max-width: 24px;
                                        height: auto;
                                        border: 0;
                                      " width="24">
                </a>
              </center>

            </td>
          </tr>
        </tbody></table>
      </div>
    </div>
  </div>'
  HTML;

        TemplateSetting::updateOrCreate(
            ['templatetype' => 'BFC Capital Mail Template'],
            ['templatedata' => $html]
        );
      }
}
