<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $title] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startPush('css'); ?>
    <style>
        .dropify-wrapper {
            height: 150px !important;
        }

        .profile .dropify-wrapper {
            height: 200px !important;
        }

        .is-invalid-tagify {
            border-color: var(--bs-form-invalid-border-color);
            padding-right: calc(1.5em + .94rem);
            background-image: url('https://basicfundeclear.com/assets/images/error-icon.svg');
            background-repeat: no-repeat;
            background-position: right calc(.375em + .235rem) center;
            background-size: calc(.75em + .47rem) calc(.75em + .47rem);
        }
    </style>
    <?php $__env->stopPush(); ?>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header py-lg-4 py-3">
                <div class="row g-3">
                    <div class="col-md-6 col-sm-12">
                        <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a><?php echo e($title); ?></h2>
                    </div>
                    <div class="col-md-6 col-sm-12 text-md-end">
                        <div class="d-inline-flex text-start">
                            <div class="me-2">
                                <h6 class="mb-0"><i class="fa fa-user"></i> 1,784</h6>
                                <small>Visitors</small>
                            </div>
                            <span id="bh_visitors"></span>
                        </div>
                        <div class="d-inline-flex text-start ms-lg-3 me-lg-3 ms-1 me-1">
                            <div class="me-2">
                                <h6 class="mb-0"><i class="fa fa-globe"></i> 325</h6>
                                <small>Visits</small>
                            </div>
                            <span id="bh_visits"></span>
                        </div>
                        <div class="d-inline-flex text-start">
                            <div class="me-2">
                                <h6 class="mb-0"><i class="fa fa-comments"></i> 13</h6>
                                <small>Chats</small>
                            </div>
                            <span id="bh_chats"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row clearfix">
                <div class="col-12">
                    <div class="card form-card">
                        <div class="card-body">
                            <form id="addForm" action="<?php echo e(route('admin.signaturesettings.store')); ?>" method="post" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <div class="row g-3 clearfix">

                                    <div class="col-sm-12 col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Choose Layout <span class="text-danger fw-bold">*</span></label>
                                            <select class="form-control select2" name="layout_id">
                                                <option disabled selected>Choose Layout</option>
                                                <option value="layout_1">Layout 1</option>
                                                <option value="layout_2">Layout 2</option>
                                                <option value="layout_3">Layout 3</option>
                                                <option value="layout_4">Layout 4</option>
                                                <option value="layout_5">Layout 5</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 ">
                                        <label class="form-label">Mail Template <small class="text-danger">*</small></label>
                                        <div class="mailbox border">

                                            <!-- <table class="signature_1 d-none" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px">
                                                <tbody>
                                                    <tr>
                                                        <td style="padding:12px 0">
                                                            <table cellpadding="0" cellspacing="0" style="width:100%">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="DISPLAYPICTURE" style="width:200px" width="200">
                                                                            <div style="margin:0 auto;line-height:0;text-align:center;width:160px;height:160px;border-radius:50%;background-color:#c10707">
                                                                                <img width="130px" style="width: 150px;height: 130px;border-radius: 50%; margin-top: 14px;" src="https://bfcgroup.in/uploads/company/logo.png">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <table cellpadding="0" cellspacing="0" style="width:100%">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td style="border-bottom:1px solid #a1a4aa;padding-bottom:0">

                                                                                            <p
                                                                                                style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:20px;color:#c10707;font-weight:700;text-transform:uppercase;margin:0">
                                                                                                Navneet Singh</p>
                                                                                            <p
                                                                                                style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:14px;margin:5px 0 0">
                                                                                                Project Reporting Manager <span style="font-weight: 600; font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:14px;margin:5px 0 0">
                                                                                                    &ndash; BFC Softtech Pvt. Ltd.</span>
                                                                                            </p>

                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td valign="top" style="line-height:1.6;padding-top:16px">
                                                                                            <table cellpadding="0" cellspacing="0"
                                                                                                style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:14px;width:100%">
                                                                                                <tbody>
                                                                                                    <tr class="PHONENUMBER">
                                                                                                        <td><b style="color:#c10707">Phone</b></td>
                                                                                                        <td style="width:30px;text-align:center">:</td>
                                                                                                        <td>0522-3514141, 7347700888 </td>
                                                                                                    </tr>
                                                                                                    <tr class="EMAIL">
                                                                                                        <td><b style="color:#c10707">Email</b></td>
                                                                                                        <td style="width:30px;text-align:center">:</td>
                                                                                                        <td><a href="mailto:customersupport@bfccapital.com"
                                                                                                                target="_blank" rel="noopener" style=" text-decoration:none;color:#444444;">customersupport@bfccapital.com</a>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr class="WEBSITE">
                                                                                                        <td><b style="color:#c10707">Website</b></td>
                                                                                                        <td style="width:30px;text-align:center">:</td>
                                                                                                        <td><a href="https://www.bfccapital.com"
                                                                                                                target="_blank" rel="noopener" style=" text-decoration:none;color:#444444;">www.bfccapital.com</a>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr class="ADDRESS">
                                                                                                        <td style="vertical-align:top"><b
                                                                                                                style="color:#c10707">Address</b></td>
                                                                                                        <td
                                                                                                            style="vertical-align:top;width:30px;text-align:center">
                                                                                                            :</td>
                                                                                                        <td style="color:#444444;"> C.P.- 61, Viraj Khand-4, Viraj Khand, Gomti Nagar, Lucknow, Uttar Pradesh 226010</td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td style="padding-top:8px">
                                                                                            <p
                                                                                                style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:14px;margin:0;padding-top:6px;height:30px">
                                                                                                <a class="FACEBOOKURL" href="https://www.facebook.com/bfccapital/"
                                                                                                    target="_blank"
                                                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                                                        alt="Facebook" width="24"
                                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                                        src="https://static.zohocdn.com/toolkit/assets/f365fd888609adb4592a.png"></a>
                                                                                                <a class="TWITTERURL" href="https://twitter.com/BFCCapital?t=uEm_AvwxJ-ZYgOHCBOQUJg&s=09"
                                                                                                    target="_blank"
                                                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                                                        alt="Twitter" width="24"
                                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                                        src="https://static.zohocdn.com/toolkit/assets/2a322e4d20895f8456e3.png"></a>
                                                                                                <a class="LINKEDINURL" href="https://www.linkedin.com/company/bfccapitalpvtltd"
                                                                                                    target="_blank"
                                                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                                                        alt="LinkedIn" width="24"
                                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                                        src="https://static.zohocdn.com/toolkit/assets/44994ddd001121ef78ab.png"></a>
                                                                                                <a class="YOUTUBEURL" href="https://www.youtube.com/@bfccapitalpvtltd"
                                                                                                    target="_blank"
                                                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                                                        alt="YouTube" width="24"
                                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                                        src="https://static.zohocdn.com/toolkit/assets/bfa7da0565ea269e27e3.png"></a>
                                                                                                <a class="INSTAGRAMURL"
                                                                                                    href="https://instagram.com/bfccapitalpvtltd" target="_blank"
                                                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                                                        alt="Instagram" width="24"
                                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                                        src="https://static.zohocdn.com/toolkit/assets/3581a585b3c1ed74caa7.png"></a>
                                                                                            </p>
                                                                                        </td>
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
                                            <table class="signature_2 d-none" style="FONT-FAMILY: Verdana, sans-serif; COLOR: #033440;max-width:620px;" width="100%" cellspacing="0" cellpadding="0" border="0">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 175px; line-height: 1px"><img src="https://bfccapital.com/_next/image?url=%2Fimg%2Fteam%2FNavneet.webp&w=828&q=75" alt="photograph" style="margin: 0px; padding: 0px; height:110px; width:115px" width="115" height="110"></td>
                                                        <td style="width: 25px;"></td>
                                                        <td style="width: 280px; vertical-align: top; line-height: 1px">
                                                            <p style="padding: 0px; margin: 0px; line-height: 1px; font-size: 0;">
                                                                <a href="https://www.codetwo.com/email-signatures/" target="_blank" rel="noopener"><img src="https://bfcgroup.in/uploads/signtemp/bfc-prodigypro.png" alt="Banner" style="max-width:380px; height:auto; border:0;" width="350" border="0"></a>

                                                            </p>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="height: 16px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 175px; text-align: center; vertical-align: top;">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="border-bottom: 1px solid #d79320; text-align: center; padding-bottom: 3px;"><strong><span style="font-size: 16pt; line-height: 20pt; font-family: Verdana, sans-serif; color:#033440;">Navneet Singh</span></strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="text-align: center; padding-top: 3px; margin: 0px;">
                                                                            <span style="font-family: Verdana, sans-serif; font-size:8pt; line-height: 12pt; color:#033440;"> Project Reporting Manager</span><br />
                                                                            <span style="font-family: Verdana, sans-serif; font-size:8pt; line-height: 12pt; color:#033440;"> BFC Softtech</span>
                                                                            <p
                                                                                style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:14px;margin-bottom:10px;padding:6px;height:30px">
                                                                                <a class="FACEBOOKURL" href="https://www.facebook.com/bfccapital/"
                                                                                    target="_blank"
                                                                                    style="display:inline-block;line-height:0;margin-right:3px"><img
                                                                                        alt="Facebook" width="24"
                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                        src="<?php echo e(asset('assets/images/fb.png')); ?>"></a>
                                                                                <a class="TWITTERURL" href="https://twitter.com/BFCCapital?t=uEm_AvwxJ-ZYgOHCBOQUJg&s=09"
                                                                                    target="_blank"
                                                                                    style="display:inline-block;line-height:0;margin-right:3px"><img
                                                                                        alt="Twitter" width="24"
                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                        src="<?php echo e(asset('assets/images/tt.png')); ?>"></a>
                                                                                <a class="LINKEDINURL" href="https://www.linkedin.com/company/bfccapitalpvtltd"
                                                                                    target="_blank"
                                                                                    style="display:inline-block;line-height:0;margin-right:3px"><img
                                                                                        alt="LinkedIn" width="24"
                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                        src="<?php echo e(asset('assets/images/ln.png')); ?>"></a>
                                                                                <a class="YOUTUBEURL" href="https://www.youtube.com/@bfccapitalpvtltd"
                                                                                    target="_blank"
                                                                                    style="display:inline-block;line-height:0;margin-right:3px"><img
                                                                                        alt="YouTube" width="24"
                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                        src="<?php echo e(asset('assets/images/yt.png')); ?>"></a>
                                                                                <a class="INSTAGRAMURL"
                                                                                    href="https://instagram.com/bfccapitalpvtltd" target="_blank"
                                                                                    style="display:inline-block;line-height:0;margin-right:3px"><img
                                                                                        alt="Instagram" width="24"
                                                                                        style="max-width:24px;height:auto;border:0"
                                                                                        src="<?php echo e(asset('assets/images/it.png')); ?>"></a>
                                                                            </p>
                                                                        </td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td style="width: 25px;"></td>
                                                        <td style="width: 220px;">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 100%; padding: 0px; margin: 0px;">
                                                                            <table style="margin-bottom: 6px;" cellspacing="0" cellpadding="0" border="0">
                                                                                <tbody>

                                                                                    <tr>
                                                                                        <td style="width: 30px; padding-right: 10px; margin: 0px; height: 22px;"><img src="<?php echo e(asset('assets/images/website.png')); ?>" alt="website icon" style="border:0; width:15px; height:15px;" width="15" height="15" border="0"></td>

                                                                                        <td style="width: 100%; padding: 0px; margin: 0px; height: 22px;">
                                                                                            <a href="www.bfccapital.com" target="_blank" rel="noopener" style="FONT-FAMILY: Verdana, sans-serif; font-size: 8pt; line-height: 10pt; color: #033440 !important; text-decoration:none;"><span style="FONT-FAMILY: Verdana, sans-serif; font-size: 8pt;line-height: 10px; color: #033440 !important; text-decoration:none;">www.bfccapital.com</span></a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td style="width: 30px; padding: 0px; margin: 0px; height: 22px;"><img src="<?php echo e(asset('assets/images/email.png')); ?>" alt="website icon" style="border:0; width:15px; height:14px;" width="15" height="14" border="0"></td>
                                                                                        <td style="width: 100%; padding: 0px; margin: 0px; height: 22px;">
                                                                                            <a href="mailto:customersupport@bfccapital.com" style="FONT-FAMILY: Verdana, sans-serif; text-decoration: none; font-size: 8pt; line-height: 10pt;color: #033440;"><span style="FONT-FAMILY: Verdana, sans-serif; text-decoration: none; font-size: 8pt; line-height: 10px;color: #033440">customersupport@bfccapital.com</span></a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td style="width: 30px; padding: 0px; margin: 0px;  height: 22px;"><img src="<?php echo e(asset('assets/images/address.png')); ?>" alt="address icon" style="border:0; width:15px; height:16px;" width="15" height="16" border="0"></td>
                                                                                        <td style="width: 100%; padding: 0px; margin: 0px; height: 22px;">

                                                                                            <span style="FONT-FAMILY: Verdana, sans-serif; font-size: 8pt; line-height: 10pt;color: #033440">C.P.- 61, Viraj Khand-4, Viraj Khand, Gomti Nagar, Lucknow, Uttar Pradesh 226010</span>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr>

                                                    </tr>

                                                </tbody>
                                            </table>
                                            <table class="signature_3 d-none" style="WIDTH: 440px; background: transparent !important; FONT-FAMILY: Arial, sans-serif;margin:10px;" width="450" cellspacing="0" cellpadding="0" border="0">
                                                <tbody>
                                                    <tr>
                                                        <td style="FONT-SIZE: 10pt; FONT-FAMILY: Arial, sans-serif; WIDTH: 290px; PADDING-BOTTOM: 5px; line-height:13pt;" width="290" valign="top">

                                                            <strong>
                                                                <span style="FONT-SIZE: 18pt; FONT-FAMILY: Arial, sans-serif; COLOR: #0682b0">Sejal Verma</span>
                                                            </strong><br>
                                                            <span style="FONT-SIZE: 11pt; FONT-FAMILY: Arial, sans-serif; COLOR: #666666">Manager - Customer Support</span>

                                                        </td>

                                                        <td valign="top" width="150" align="right" style="width:150px">

                                                            <span>
                                                                <a href="https://bfcgroup.in/uploads/signtemp/bfc-logo.png" target="_blank" rel="noopener"><img border="0" src="https://bfcgroup.in/uploads/signtemp/bfc-logo.png" alt="Logo" width="147" style="max-width:147px; height:auto; border:0;"></a>

                                                            </span>

                                                        </td>

                                                    </tr>


                                                    <tr>
                                                        <td colspan="2" style="padding-top:10px; BORDER-TOP: #0682b0 1px solid; font-size:10pt">

                                                            <span style="color:#666666;"><strong style="color:#0682b0;">Mobile:</strong> 7347700888</span>
                                                            <span style="color:#666666;"><span style="color:#666666;">&nbsp;&nbsp;|&nbsp;&nbsp;</span><strong style="color:#0682b0;">Phone:</strong> 0522-3514141</span>
                                                            <span style="color:#666666;"><br><strong style="color:#0682b0;">Email:</strong> <a href="mailto:customersupport@bfccapital.com" style="text-decoration: none; COLOR: #666666;"><span style="text-decoration: none; ">customersupport@bfccapital.com</span></a></span>


                                                            <span style="font-size:10pt; color:#666666;">
                                                                <br><strong style="color:#0682b0;">Address:</strong><span>CP-61, Viraj Khand-4, Viraj Khand, Gomti Nagar, Lucknow, Uttar Pradesh 226010</span>
                                                            </span>
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td style="line-height:12pt; FONT-SIZE: 10pt; FONT-FAMILY: Arial, sans-serif;" valign="bottom">

                                                            <span>
                                                                <a href="www.bfccapital.com" target="_blank" rel="noopener" style=" text-decoration:none;"><strong style="color:#0682b0; font-family:Arial, sans-serif;">www.bfccapital.com</strong></a>
                                                            </span>
                                                        </td>
                                                        <td align="right">
                                                            <span><a href="https://www.facebook.com/bfccapital/" target="_blank" rel="noopener"><img border="0" width="13" src="<?php echo e(asset('assets/images/fb-blue.png')); ?>" alt="facebook icon" style="border:0; height:13px; width:13px"></a>&nbsp;&nbsp;</span>
                                                            <span><a href="https://twitter.com/bfccapital" target="_blank" rel="noopener"><img border="0" width="13" src="<?php echo e(asset('assets/images/tt-blue.png')); ?>" alt="twitter icon" style="border:0; height:13px; width:13px"></a>&nbsp;&nbsp;</span>
                                                            <span><a href="https://www.youtube.com/user/bfccapital" target="_blank" rel="noopener"><img border="0" width="13" src="<?php echo e(asset('assets/images/yt-blue.png')); ?>" alt="youtube icon" style="border:0; height:13px; width:13px"></a>&nbsp;&nbsp;</span>
                                                            <span><a href="https://www.linkedin.com/company/bfccapital" target="_blank" rel="noopener"><img border="0" width="13" src="<?php echo e(asset('assets/images/ln-blue.png')); ?>" alt="linkedin icon" style="border:0; height:13px; width:13px"></a>&nbsp;&nbsp;</span>
                                                            <span><a href="https://www.instagram.com/bfccapital/" target="_blank" rel="noopener"><img border="0" width="13" src="<?php echo e(asset('assets/images/it-blue.png')); ?>" alt="instagram icon" style="border:0; height:13px; width:13px"></a>&nbsp;&nbsp;</span>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                            <table class="signature_4 d-none p-5" cellspacing="0" cellpadding="0" border="0" style="FONT-FAMILY: Arial, sans-serif; COLOR: #ca2929;width:550px;background: transparent !important;">
                                                <tbody>
                                                    <tr class="mt-2">
                                                        <td width="126" style="FONT-SIZE: 10pt; FONT-FAMILY: Arial, sans-serif; COLOR: #ca2929; line-height:12pt; padding-right:10px; text-align:center; width:126px" valign="top" align="center">

                                                            <div style="margin: 0 auto; line-height: 0;text-align: center;border-radius: 50%; ">
                                                                <img src="https://bfcgroup.in/uploads/signtemp/sejal.jpeg" style="height: auto;object-fit: cover;border-radius: 50%;margin-top: 13px;border: 15px solid #ca2929;" width="130px" />
                                                            </div>
                                                            <div>
                                                                <img alt="bfc-cap" src="https://bfcgroup.in/uploads/signtemp/bfc-logo.png" style="width: 180px;height: auto;border: 0; margin-top: 1px;" width="100" />
                                                            </div>
                                                        </td>

                                                        <td valign="top" style="FONT-FAMILY: Arial, sans-serif; padding-top:15px;">

                                                            <p style="border-bottom:1px solid #ca2929;">
                                                                <span style="FONT-SIZE: 16px; COLOR: #444444; FONT-FAMILY: Arial, sans-serif;"><strong> Sejal Verma</strong></span>
                                                                <span style="letter-spacing:-1px; FONT-SIZE: 15px; COLOR: #444444;"> | Manager -Customer Support</span>
                                                            </p>

                                                            <span style="FONT-SIZE: 12px; COLOR: #444444;"><strong>BFC Capital Pvt. Ltd.</strong><br></span>

                                                            <span style="white-space: nowrap;">
                                                                <span style="FONT-SIZE: 12px; color:#444444;"><img src="<?php echo e(asset('assets/images/mobile-icon.png')); ?>" alt="phone-icon" border="0" height="13" width="13" style="border:0; height:13px; width:13px">&nbsp; 7347700888</span>
                                                                <span style="FONT-SIZE: 12px; color:#444444;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="<?php echo e(asset('assets/images/phone-icon.png')); ?>" alt="phone-icon" border="0" height="15" width="14" style="border:0; height:15px; width:14px">&nbsp; 0522-3514141</span>
                                                            </span>
                                                            <br>

                                                            <span style="white-space: nowrap;">
                                                                <span style="FONT-SIZE: 12px;color:#444444;"><img src="<?php echo e(asset('assets/images/email-icon.png')); ?>" alt="phone-icon" border="0" height="13" width="13" style="border:0; height:13px; width:13px">&nbsp; <a href="mailto:   customersupport@bfccapital.com" target="_blank" rel="noopener" style=" text-decoration:none;"><span style="color:#444444; font-family:Arial, sans-serif; font-size:12px">customersupport@bfccapital.com</span></a></span>

                                                            </span>
                                                            <br />
                                                            <span style="display: inline-block"><img src="<?php echo e(asset('assets/images/website-icon.png')); ?>" alt="website-icon" border="0" height="13" width="14" style="border:0; height:13px; width:14px">&nbsp; <a href="  www.bfccapital.com" target="_blank" rel="noopener" style=" text-decoration:none;"><span style="color:#444444; font-family:Arial, sans-serif; font-size:12px"> www.bfccapital.com</span></a></span>
                                                            <span style="FONT-SIZE: 12px; color:#444444;"><br><img src="<?php echo e(asset('assets/images/address-icon.png')); ?>" alt="address-icon" border="0" width="15" height="13" style="border:0;width:15px;height:13px; ">&nbsp;CP-61, Viraj Khand-4, Viraj Khand,
                                                                Gomti Nagar, Lucknow, Uttar Pradesh
                                                                226010<br></span>

                                                            <p
                                                                style="border-top:1px solid #ca2929; font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;font-size:14px;margin-bottom:10px;padding-top:10px;height:30px">
                                                                <a class="FACEBOOKURL" href="https://www.facebook.com/bfccapital/"
                                                                    target="_blank"
                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                        alt="Facebook" width="24"
                                                                        style="max-width:24px;height:auto;border:0"
                                                                        src="https://static.zohocdn.com/toolkit/assets/f365fd888609adb4592a.png"></a>
                                                                <a class="TWITTERURL" href="https://twitter.com/BFCCapital?t=uEm_AvwxJ-ZYgOHCBOQUJg&s=09"
                                                                    target="_blank"
                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                        alt="Twitter" width="24"
                                                                        style="max-width:24px;height:auto;border:0"
                                                                        src="https://static.zohocdn.com/toolkit/assets/2a322e4d20895f8456e3.png"></a>
                                                                <a class="LINKEDINURL" href="https://www.linkedin.com/company/bfccapitalpvtltd"
                                                                    target="_blank"
                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                        alt="LinkedIn" width="24"
                                                                        style="max-width:24px;height:auto;border:0"
                                                                        src="https://static.zohocdn.com/toolkit/assets/44994ddd001121ef78ab.png"></a>
                                                                <a class="YOUTUBEURL" href="https://www.youtube.com/@bfccapitalpvtltd"
                                                                    target="_blank"
                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                        alt="YouTube" width="24"
                                                                        style="max-width:24px;height:auto;border:0"
                                                                        src="https://static.zohocdn.com/toolkit/assets/bfa7da0565ea269e27e3.png"></a>
                                                                <a class="INSTAGRAMURL"
                                                                    href="https://instagram.com/bfccapitalpvtltd" target="_blank"
                                                                    style="display:inline-block;line-height:0;margin-right:8px"><img
                                                                        alt="Instagram" width="24"
                                                                        style="max-width:24px;height:auto;border:0"
                                                                        src="https://static.zohocdn.com/toolkit/assets/3581a585b3c1ed74caa7.png"></a>
                                                            </p>


                                                        </td>
                                                    </tr>


                                                </tbody>
                                            </table> -->
                                     
                                            <?php if (isset($component)) { $__componentOriginalb75d1209e0c253dd0359d0375aee8fd8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb75d1209e0c253dd0359d0375aee8fd8 = $attributes; } ?>
<?php $component = App\View\Components\SignatureOne::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('signature-one'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SignatureOne::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb75d1209e0c253dd0359d0375aee8fd8)): ?>
<?php $attributes = $__attributesOriginalb75d1209e0c253dd0359d0375aee8fd8; ?>
<?php unset($__attributesOriginalb75d1209e0c253dd0359d0375aee8fd8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb75d1209e0c253dd0359d0375aee8fd8)): ?>
<?php $component = $__componentOriginalb75d1209e0c253dd0359d0375aee8fd8; ?>
<?php unset($__componentOriginalb75d1209e0c253dd0359d0375aee8fd8); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginalfb8b5c70f42e520829e81be43e6142c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfb8b5c70f42e520829e81be43e6142c7 = $attributes; } ?>
<?php $component = App\View\Components\SignatureTwo::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('signature-two'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SignatureTwo::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfb8b5c70f42e520829e81be43e6142c7)): ?>
<?php $attributes = $__attributesOriginalfb8b5c70f42e520829e81be43e6142c7; ?>
<?php unset($__attributesOriginalfb8b5c70f42e520829e81be43e6142c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfb8b5c70f42e520829e81be43e6142c7)): ?>
<?php $component = $__componentOriginalfb8b5c70f42e520829e81be43e6142c7; ?>
<?php unset($__componentOriginalfb8b5c70f42e520829e81be43e6142c7); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginal5f1bd392070d41c1504f34e1c57be231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5f1bd392070d41c1504f34e1c57be231 = $attributes; } ?>
<?php $component = App\View\Components\SignatureThree::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('signature-three'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SignatureThree::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5f1bd392070d41c1504f34e1c57be231)): ?>
<?php $attributes = $__attributesOriginal5f1bd392070d41c1504f34e1c57be231; ?>
<?php unset($__attributesOriginal5f1bd392070d41c1504f34e1c57be231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5f1bd392070d41c1504f34e1c57be231)): ?>
<?php $component = $__componentOriginal5f1bd392070d41c1504f34e1c57be231; ?>
<?php unset($__componentOriginal5f1bd392070d41c1504f34e1c57be231); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginal6e61af0607692800aec56b1281a76099 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6e61af0607692800aec56b1281a76099 = $attributes; } ?>
<?php $component = App\View\Components\SignatureFour::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('signature-four'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SignatureFour::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6e61af0607692800aec56b1281a76099)): ?>
<?php $attributes = $__attributesOriginal6e61af0607692800aec56b1281a76099; ?>
<?php unset($__attributesOriginal6e61af0607692800aec56b1281a76099); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6e61af0607692800aec56b1281a76099)): ?>
<?php $component = $__componentOriginal6e61af0607692800aec56b1281a76099; ?>
<?php unset($__componentOriginal6e61af0607692800aec56b1281a76099); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginala51cda91093a32d6bcb256bbc2e2bdeb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala51cda91093a32d6bcb256bbc2e2bdeb = $attributes; } ?>
<?php $component = App\View\Components\SignatureFive::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('signature-five'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SignatureFive::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala51cda91093a32d6bcb256bbc2e2bdeb)): ?>
<?php $attributes = $__attributesOriginala51cda91093a32d6bcb256bbc2e2bdeb; ?>
<?php unset($__attributesOriginala51cda91093a32d6bcb256bbc2e2bdeb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala51cda91093a32d6bcb256bbc2e2bdeb)): ?>
<?php $component = $__componentOriginala51cda91093a32d6bcb256bbc2e2bdeb; ?>
<?php unset($__componentOriginala51cda91093a32d6bcb256bbc2e2bdeb); ?>
<?php endif; ?>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['mail_template'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="text-danger"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Create</button>
                                        <a href="<?php echo e(route('admin.signaturesettings.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <?php $__env->startPush('scripts'); ?>
    <script type="text/javascript">
        //tagify ****************************************************************************
        // The DOM element you wish to replace with Tagify
        var input = document.querySelector('input[name=mail_cc]');
        var input2 = document.querySelector('input[name=mail_bcc]');

        // initialize Tagify on the above input node reference
        new Tagify(input)
        new Tagify(input2)
        $(document).ready(function() {
            $('#addForm').validate({
                ignore: 'hidden',

                rules: {
                    mail_mailer: {
                        required: true
                    },
                    mail_host: {
                        required: true
                    },
                    mail_port: {
                        required: true
                    },
                    mail_username: {
                        required: true,
                        email: true
                    },
                    mail_password: {
                        required: true
                    },
                    mail_encryption: {
                        required: true
                    },
                    mail_from_address: {
                        required: true,
                        email: true
                    },
                    mail_from_name: {
                        required: true
                    },
                    mail_cc: {
                        required: true
                    },
                    mail_bcc: {
                        required: true
                    },
                },
                messages: {
                    mail_mailer: {
                        required: "Please enter mailer name"
                    },
                    mail_host: {
                        required: "Please enter mail host"
                    },
                    mail_port: {
                        required: "Please enter mail port"
                    },
                    mail_username: {
                        required: "Please enter mail username"
                    },
                    mail_password: {
                        required: "Please enter mail password"
                    },
                    mail_encryption: {
                        required: "Please enter mail encryption"
                    },
                    mail_from_address: {
                        required: "Please enter mail from address"
                    },
                    mail_from_name: {
                        required: "Please enter mail from name"
                    },
                    mail_cc: {
                        required: "Please enter mail cc"
                    },
                    mail_bcc: {
                        required: "Please enter mail bcc"
                    },
                },
                errorElement: 'div',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback d-block'); // Bootstrap style
                    error.insertAfter(element); // error directly after input
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });
        });

        // -------------------------- Tagify validation ------------------------------



        $('#addForm').submit(function(event) {
            // Check if the form has validation errors
            if (!this.checkValidity()) {
                // If there are validation errors, prevent the form from submitting
                event.preventDefault();
                event.stopPropagation();

                // Get the number of tags inside the Tagify input
                var keynumTags = $('.mail_cc .tagify__tag').length;

                // Check if there are no tags present
                if (keynumTags === 0) {
                    // Add a class to the Tagify component
                    $('.mail_cc').addClass('is-invalid-tagify');
                }
                // Get the number of tags inside the Tagify input
                var attributenumTags = $('.mail_bcc .tagify__tag').length;

                // Check if there are no tags present
                if (attributenumTags === 0) {
                    // Add a class to the Tagify component
                    $('.mail_bcc').addClass('is-invalid-tagify');
                }
            }
        });


        // Listen for input events on both Tagify inputs
        $('.mail_cc .tagify__input').on('input', function() {
            // Remove the class when the user starts typing in the mail_cc field
            $('.mail_cc').removeClass('is-invalid-tagify');
            $('#mail_cc-error').addClass('d-none');
        });

        $('.mail_bcc .tagify__input').on('input', function() {
            // Remove the class when the user starts typing in the mail_bcc field
            $('.mail_bcc').removeClass('is-invalid-tagify');
            $('#mail_bcc-error').addClass('d-none');
        });
    </script>
    <script>
$(document).ready(function() {
    // When layout is changed
    $('select[name="layout_id"]').on('change', function() {
        // Hide all signature layouts
        $('.signature_1, .signature_2, .signature_3, .signature_4, .signature_5').addClass('d-none');

        // Get selected value
        let selectedLayout = $(this).val();

        // Show the selected one
        if (selectedLayout === 'layout_1') {
            $('.signature_1').removeClass('d-none');
        } else if (selectedLayout === 'layout_2') {
            $('.signature_2').removeClass('d-none');
        } else if (selectedLayout === 'layout_3') {
            $('.signature_3').removeClass('d-none');
        } else if (selectedLayout === 'layout_4') {
            $('.signature_4').removeClass('d-none');
        }
        else if (selectedLayout === 'layout_5') {
            $('.signature_5').removeClass('d-none');
        }
    });
});
</script>

    <?php $__env->stopPush(); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH D:\xampp\htdocs\bulkmail\resources\views/admin/signaturesetting/create.blade.php ENDPATH**/ ?>