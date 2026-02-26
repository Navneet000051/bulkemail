<?php

use Illuminate\Support\Facades\Route;

$currentRoute = Route::currentRouteName();
?>
<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
    <title><?php echo e($title); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Besic Funde Clear" name="description" />
    <meta content="CMS" name="author" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <!-- App favicon -->
    <link rel="icon" href="<?php echo e(asset('assets/images/favicon.png')); ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/datepicker.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/nouislider.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/tagsinput.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/select2.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/bootstrap-colorpicker/css/bootstrap-colorpicker.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.12.4/sweetalert2.min.css" />

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/dropify.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/main.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/css1.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/toastr.min.css')); ?>">
    <!----Custom CSS---->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.min.css')); ?>">
        <!-- Tagify Css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.26.3/tagify.css" integrity="sha512-ZMGRhlU3S8DU8D/kpefGIIebVOyAiTk5xOkM6YGiDJYKlHzYePf+uTNkkyf/jnamBK4SBxT1kmp2LniCXa8Z2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!--summernote css-->
      <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
   
    <?php echo $__env->yieldPushContent('css'); ?>
</head>

<body>

    <div id="layout" class="theme-cyan">

        <!-- Page Loader -->
        <div class="page-loader-wrapper text-center">
            <div class="loader">
                <img src="<?php echo e(asset('assets/images/favicon.png')); ?>" alt="logo-dark" height="60">
                <div class="h5 fw-light mt-3">Please wait</div>
            </div>
        </div>

        <div id="wrapper">

            <!-- top navbar -->
            <nav class="navbar navbar-fixed-top">
                <div class="container-fluid">
                    <div class="navbar-btn">
                        <button type="button" class="btn-toggle-offcanvas"><i class="fa fa-bars"></i></button>
                    </div>

                    <div class="navbar-brand ps-2 py-0 d-flex align-items-center">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="d-none d-lg-flex">
                            <img src="<?php echo e(asset('assets/images/favicon.png')); ?>" alt="logo-dark" height="40">
                            <h5 class="d-flex fw-bold mb-0 align-items-center"><b style="color:#d44042;">CHORUS MAIL</b></h5>
                        </a>
                    </div>
                    <div class="navbar-brand ps-2 py-0">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="d-lg-none d-sm-flex">
                            <img src="<?php echo e(asset('assets/images/favicon.png')); ?>" alt="logo-dark" height="30">
                        </a>
                    </div>

                    <div class="d-flex flex-grow-1 align-items-center">
                        <div class="d-flex">

                            <form id="navbar-search" class="navbar-form search-form position-relative d-none d-md-block">
                                <input value="" class="form-control" placeholder="Search here..." type="text">
                                <button type="button" class="btn btn-secondary"><i class="fa fa-search"></i></button>
                            </form>
                        </div>

                        <div class="flex-grow-1">
                            <ul class="nav navbar-nav flex-row justify-content-end align-items-center">
                               

                                <!-- more link -->
                                <li class="dropdown">

                                    <a class="dropdown-toggle icon-menu" href="<?php echo e(!empty(auth()->user()->icon) ? asset('storage/'.auth()->user()->icon) : asset('assets/images/user.jpg')); ?>" target="_blank" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <img class="rounded-circle" src="<?php echo e(!empty(auth()->user()->icon) ? asset('storage/'.auth()->user()->icon) : asset('assets/images/user.jpg')); ?>" target="_blank" alt="logo-dark" height="35" width="35"><span class="d-none d-xl-inline-block ms-1" style="color:gray;"><?php echo e(auth()->user()->name); ?> </span> <i class="fa fa-angle-down d-none d-xl-inline-block"></i></a>
                                    <ul class="dropdown-menu dropdown-menu-end p-2 shadow">
                                        <li><a class="dropdown-item rounded-pill" href="<?php echo e(route('admin.adminprofile')); ?>"><i class="me-2 fa fa-user"></i> <span>Profile</span></a></li>
                                        <li><a class="dropdown-item rounded-pill" href="<?php echo e(route('admin.changePassword')); ?>"><i class="me-2 fa fa-unlock-alt"></i> <span>Change Password</span></a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item rounded-pill" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#smallModal"><i class="me-2 fa fa-power-off"></i> <span>Logout</span></a></li>

                                    </ul>
                                </li>

                                <!-- <li class=""><a href="<?php echo e(route('admin.adminprofile')); ?>" class="icon-menu"><i class="fa fa-user"></i></a></li> -->
                                <li><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#smallModal" class="icon-menu"><i class="fa fa-sign-out"></i></a></li>

                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Default Size -->

            <!-- Small Size -->
            <div class="modal fade" id="smallModal" tabindex="-1" aria-labelledby="smallModal" aria-hidden="false">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header pb-0" style="border-bottom:none;">
                            <h5 class="modal-title">Logout <?php echo e(config('app.name')); ?></h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body pt-0">
                            Would you like to logout?
                        </div>
                        <div class="modal-footer">
                            <a class="btn btn-primary" data-bs-dismiss="modal">NO</a>
                            <a class="btn btn-danger" href="<?php echo e(route('admin.logout')); ?>">YES</a>
                        </div>
                    </div>
                </div>
            </div>

            
            <!-- Sidbar menu -->
            <div id="left-sidebar" class="sidebar">

                <!-- nav tab: menu list -->
                <ul class="nav nav-tabs text-center mb-2" role="tablist">
                    <li class="nav-item flex-fill"><a class="nav-link active" data-bs-toggle="tab" href="#hr_menu" role="tab">Main Menu</a></li>
                    <!-- <li class="nav-item flex-fill"><a class="nav-link" data-bs-toggle="tab" href="#project_menu" role="tab">Project</a></li>
                    <li class="nav-item flex-fill"><a class="nav-link" data-bs-toggle="tab" href="#sub_menu" role="tab"><i class="fa fa-th-large"></i></a></li> -->
                    <li class="nav-item flex-fill"><a class="nav-link" data-bs-toggle="tab" href="#setting_menu" role="tab"><i class="fa fa-cog"></i></a></li>
                </ul>

                <!-- nav tab: content -->
                <div class="tab-content px-0">
                    <div class="tab-pane active" id="hr_menu">
                        <nav class="sidebar-nav">
                            <ul class="main-menu metismenu active list-unstyled">

                                <li class="<?php echo e($currentRoute == 'admin.dashboard' ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_roles')): ?>
                                <li class="<?php echo e(in_array($currentRoute, ['admin.role.index', 'admin.role.create', 'admin.role.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.role.index')); ?>"><i class="fa fa-puzzle-piece"></i><span>Roles Management</span></a></li>
                                <?php endif; ?>
                             
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_staffs', 'add_staffs', 'edit_staffs',])): ?>
                                <li class="<?php echo e(in_array($currentRoute, ['admin.staff.index','admin.staff.create','admin.staff.edit']) ? 'active mm-active' : ''); ?>">
                                    <a href="#Staffs" class="has-arrow"><i class="fa fa-users"></i><span>Staff Managment</span></a>
                                    <ul class="list-unstyled <?php echo e(in_array($currentRoute, ['admin.staff.index','admin.staff.create','admin.staff.edit']) ? 'mm-show' : ''); ?>">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_staffs')): ?>
                                        <li class="<?php echo e($currentRoute == 'admin.staff.index' ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.staff.index')); ?>">All Staffs</a></li>
                                        <?php endif; ?>
                                    </ul>
                                </li>
                                <?php endif; ?>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_company', 'view_department', 'view_designation'])): ?>
                                <li class="<?php echo e(in_array($currentRoute, ['admin.department.index', 'admin.department.create', 'admin.department.edit', 'admin.company.index', 'admin.company.create', 'admin.company.edit', 'admin.designation.index', 'admin.designation.create', 'admin.designation.edit']) ? 'active mm-active' : ''); ?>">
                                    <a href="#Company" class="has-arrow"><i class="fa fa-building-o"></i><span>Company Details</span></a>
                                    <ul class="list-unstyled <?php echo e(in_array($currentRoute, ['admin.department.index', 'admin.department.create', 'admin.department.edit', 'admin.company.index', 'admin.company.create', 'admin.company.edit', 'admin.designation.index', 'admin.designation.create', 'admin.designation.edit']) ? 'mm-show' : ''); ?>">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_company')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.company.index', 'admin.company.create', 'admin.company.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.company.index')); ?>">Company</a></li>
                                        <?php endif; ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.department.index', 'admin.department.create', 'admin.department.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.department.index')); ?>">Departments</a></li>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.designation.index', 'admin.designation.create', 'admin.designation.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.designation.index')); ?>">Designation</a></li>

                                    </ul>
                                </li>
                                <?php endif; ?>
                                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_smtp-settings', 'view_signature-settings', 'view_template-settings'])): ?>
                                <li class="<?php echo e(in_array($currentRoute, ['admin.smtpsettings.index', 'admin.signaturesettings.index', 'admin.templatesettings.index']) ? 'active mm-active' : ''); ?>">
                                    <a href="#MailManagement" class="has-arrow"><i class="fa fa-envelope"></i><span>Mail Management</span></a>
                                    <ul class="list-unstyled <?php echo e(in_array($currentRoute, ['admin.smtpsettings.index', 'admin.smtpsettings.create', 'admin.smtpsettings.edit']) ? 'mm-show' : ''); ?>">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_smtp-settings')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.smtpsettings.index', 'admin.smtpsettings.create', 'admin.smtpsettings.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.smtpsettings.index')); ?>">SMTP Settings</a></li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_signature-settings')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.signaturesettings.index', 'admin.signaturesettings.create', 'admin.signaturesettings.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.signaturesettings.index')); ?>">Signature Settings</a></li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_template-settings')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.templatesettings.index', 'admin.templatesettings.create', 'admin.templatesettings.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.templatesettings.index')); ?>">Template Settings</a></li>
                                        <?php endif; ?>
                                    </ul>
                                </li>
                                <?php endif; ?>
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_capital-clients', 'view_softtech-clients', 'view_publication-clients', 'view_prodigypro-clients', 'view_prodigypro-newsletters', 'view_klf-clients'])): ?>
                                <li class="<?php echo e(in_array($currentRoute, ['admin.capital-clients.index', 'admin.softtech-clients.index', 'admin.publication-clients.index']) ? 'active mm-active' : ''); ?>">
                                    <a href="#ClientManagement" class="has-arrow"><i class="fa fa-globe"></i><span>Client Management</span></a>
                                    <ul class="list-unstyled <?php echo e(in_array($currentRoute, [ 'admin.capital-clients.index','admin.softtech-clients.index', 'admin.publication-clients.index']) ? 'mm-show' : ''); ?>">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_capital-clients')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.capital-clients.index', 'admin.capital-clients.create', 'admin.capital-clients.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.capital-clients.index')); ?>">Capital Clients</a></li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_prodigypro-clients')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.prodigypro-clients.index', 'admin.prodigypro-clients.create', 'admin.prodigypro-clients.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.prodigypro-clients.index')); ?>">ProdigyPro Clients</a></li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_prodigypro-newsletters')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.prodigypro-newsletters.index', 'admin.prodigypro-newsletters.create', 'admin.prodigypro-newsletters.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.prodigypro-newsletters.index')); ?>">ProdigyPro Newsletter</a></li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_publication-clients')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.publication-clients.index', 'admin.publication-clients.create', 'admin.publication-clients.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.publication-clients.index')); ?>">Publication Clients</a></li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_klf-clients')): ?>
                                        <li class="<?php echo e(in_array($currentRoute, ['admin.klf-clients.index', 'admin.klf-clients.create', 'admin.klf-clients.edit']) ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.klf-clients.index')); ?>">KLF Clients</a></li>
                                        <?php endif; ?>    
                                    </ul>
                                </li>
                                <?php endif; ?>
                              
                            </ul>
                        </nav>
                    </div>
                    <div class="tab-pane fade" id="project_menu" role="tabpanel">
                        <nav class="sidebar-nav">
                            <ul class="main-menu metismenu list-unstyled">
                                <li><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>

                            </ul>
                        </nav>
                    </div>

                    <div class="tab-pane" id="sub_menu">
                        <nav class="sidebar-nav">
                            <ul class="main-menu metismenu list-unstyled">
                                <li>
                                    <a href="#Blog" class="has-arrow"><i class="fa fa-globe"></i><span>Blog</span></a>
                                    <ul class="list-unstyled">
                                        <li><a href="#">Dashboard</a></li>
                                        <li><a href="#">New Post</a></li>
                                        <li><a href="#">Blog List</a></li>
                                        <li><a href="#">Blog Detail</a></li>
                                    </ul>
                                </li>


                            </ul>
                        </nav>
                    </div>
                    <div class="tab-pane fade" id="setting_menu" role="tabpanel">
                        <div class="px-3">
                            <h6>Choose Skin</h6>
                            <ul class="choose-skin list-unstyled">
                                <li data-theme="purple" class="mb-2">
                                    <div class="purple"></div>
                                    <span>Purple</span>
                                </li>
                                <li data-theme="blue" class="mb-2">
                                    <div class="blue"></div>
                                    <span>Blue</span>
                                </li>
                                <li data-theme="cyan" class="active mb-2">
                                    <div class="cyan"></div>
                                    <span>Cyan</span>
                                </li>
                                <li data-theme="green" class="mb-2">
                                    <div class="green"></div>
                                    <span>Green</span>
                                </li>
                                <li data-theme="orange" class="active mb-2">
                                    <div class="orange"></div>
                                    <span>Orange</span>
                                </li>
                                <li data-theme="blush" class="mb-2">
                                    <div class="blush"></div>
                                    <span>Blush</span>
                                </li>
                            </ul>
                            <hr>
                            <h6>Theme Option</h6>
                            <ul class="list-unstyled">
                                <li class="d-flex align-items-center mb-1">
                                    <div class="form-check form-switch theme-switch">
                                        <input class="form-check-input" type="checkbox" id="theme-switch">
                                        <label class="form-check-label" for="theme-switch">Enable Dark Mode!</label>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center mb-1">
                                    <div class="form-check form-switch theme-high-contrast">
                                        <input class="form-check-input" type="checkbox" id="theme-high-contrast">
                                        <label class="form-check-label" for="theme-high-contrast">Enable High
                                            Contrast</label>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center mb-1">
                                    <div class="form-check form-switch theme-rtl">
                                        <input class="form-check-input" type="checkbox" id="theme-rtl">
                                        <label class="form-check-label" for="theme-rtl">Enable RTL Mode!</label>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center mb-1">
                                    <div class="form-check form-switch minisidebar-active">
                                        <input class="form-check-input" type="checkbox" id="mini-active">
                                        <label class="form-check-label" for="mini-active">Mini Sidebar</label>
                                    </div>
                                </li>
                            </ul>
                            <hr>
                            <h6>General Settings</h6>
                            <ul class="setting-list list-unstyled">
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                        <label class="form-check-label" for="flexCheckDefault">Default checkbox</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault1">
                                        <label class="form-check-label" for="flexCheckDefault1">Email Redirect</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault2" checked>
                                        <label class="form-check-label" for="flexCheckDefault2">Notifications</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault3">
                                        <label class="form-check-label" for="flexCheckDefault3">Auto Updates</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault4">
                                        <label class="form-check-label" for="flexCheckDefault4">Offline</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault5">
                                        <label class="form-check-label" for="flexCheckDefault5">Location Permission</label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <?php echo e($slot); ?>


        </div>
<!-- Template Data Modal -->
<div class="modal fade" id="templateDataModal" tabindex="-1" aria-labelledby="templateDataLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title bg-primary text-white" id="templateDataLabel">Template Data</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="templateDataContent">
        <!-- Template Data will be loaded here dynamically -->
      </div>
    </div>
  </div>
</div>
    </div>


    <!-- core js file -->

    <script src="<?php echo e(asset('assets/bundles/libscripts.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/datepicker.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/nouislider.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/tagsinput.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/select2.bundle.js')); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.12.4/sweetalert2.min.js"></script>
    <script src="<?php echo e(asset('assets/plugin/bootstrap-colorpicker/js/bootstrap-colorpicker.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/inputmask.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/maskedinput.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/dropify.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/jquerysteps.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/dataTables.bundle.js')); ?>"></script>

    <script src="<?php echo e(asset('assets/bundles/mainscripts.bundle.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/pages/forms/advanced-form-elements.js')); ?>"></script>
    <!-- page js file -->

    <script src="<?php echo e(asset('assets/js/pages/forms/form-wizard.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bundles/toastr.bundle.js')); ?>"></script>
    <!-- Dropify Js -->
    <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
 
    <!-- Summernote -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js" integrity="sha512-ZESy0bnJYbtgTNGlAD+C2hIZCt4jKGF41T5jZnIXy4oP8CQqcrBGWyxNP16z70z/5Xy6TS/nUZ026WmvOcjNIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
    <script type="text/javascript">
    $(document).ready(function() {
        $('.summernote').summernote({
            tabsize: 2,
            height: 100,
            toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]

        ]

        });

    });
</script>
    <!--- Tagify Js--->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.26.3/tagify.js" integrity="sha512-Kw7ytRYA3AmEaBS8e8DLbVPFU0zBUSrll3d2+BymmQWz//HBPuqwxFVc0bAvhmTTKSLSUGowWrjtCfBdGQ49VQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  
    <script>
        $(document).ready(function() {
            $('.dropify').dropify({
                showErrors: true,
                errorTimeout: 3000,
                errorsPosition: 'overlay',
                imgFileExtensions: ['png', 'jpg', 'jpeg', 'gif', 'bmp', 'webp', 'mp4'],
                maxFileSizePreview: "5M",
                allowedFormats: ['portrait', 'square', 'landscape'],
                allowedFileExtensions: ['*'],
            });
            var drEvent = $("#dropify-event").dropify();
            drEvent.on("dropify.beforeClear", function(event, element) {
                return confirm(
                    'Do you really want to delete "' + element.file.name + '" ?'
                );
            });

            drEvent.on("dropify.afterClear", function(event, element) {
                alert("File deleted");
            });

            $(".dropify-fr").dropify({
                messages: {
                    default: "Glissez-dÃ©posez un fichier ici ou cliquez",
                    replace: "Glissez-dÃ©posez un fichier ou cliquez pour remplacer",
                    remove: "Supprimer",
                    error: "DÃ©solÃ©, le fichier trop volumineux",
                },
            });
        });
    </script>

    <script>
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
    </script>

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!---Make the table rows sortable -->

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($tablename)): ?>
    <script>
        $(document).ready(function() {
            // Make the table rows sortable
            $("#yajradb tbody").sortable({
                axis: "y", // Allow dragging only vertically
                cursor: "move", // Set cursor style to indicate draggable elements
                update: function(event, ui) {
                    // Get the new order of the rows
                    var newOrder = $(this).sortable('toArray', {
                        attribute: 'data-id'
                    });

                    // Perform AJAX call to update the database
                    var csrfToken = $('meta[name="csrf-token"]').attr('content');
                    var tablename = "<?php echo e($tablename); ?>";
                    $.ajax({
                        url: "<?php echo e(route('admin.updatePositions')); ?>",
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        data: {
                            newOrder: newOrder,
                            tablename: tablename
                        },
                        success: function(response) {
                            console.log(response);
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }).disableSelection(); // Prevent text selection while dragging
        });
    </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <!-- - Validation CDN --->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
    <!-- whitespace validation--->

    <script>
        $('input').keypress(function(e) {
            if (this.value.length === 0 && e.which === 32) e.preventDefault();
        });
        $('textarea').keypress(function(e) {
            if (this.value.length === 0 && e.which === 32) e.preventDefault();
        });
        $('input[name="mobile"]').on('input', function() {
            $(this).val($(this).val().replace(/\D/g, '')); // Remove non-digits
            if ($(this).val().length > 10) {
                $(this).val($(this).val().substr(0, 10)); // Limit to 10 digits
            }
        });
    </script>

    <!-- toastr init -->
    <script>
        <?php if(Session::has('message')): ?>
        var messageType = '<?php echo e(Session::get("status")); ?>';
        var message = '<?php echo e(Session::get("message")); ?>';

        toastr[messageType](message, '', {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": 300,
            "hideDuration": 1000,
            "timeOut": 5000,
            "extendedTimeOut": 1000,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        });
        <?php endif; ?>


        <?php if(Session::has('success')): ?>
        toastr.success('<?php echo e(Session::get("success")); ?>', '', {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": 300,
            "hideDuration": 1000,
            "timeOut": 5000,
            "extendedTimeOut": 1000,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        });
        <?php endif; ?>


        <?php if(Session::has('error')): ?>
        toastr.error('<?php echo e(Session::get("error")); ?>', '', {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": 300,
            "hideDuration": 1000,
            "timeOut": 5000,
            "extendedTimeOut": 1000,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        });
        <?php endif; ?>
    </script>
    <!--- Change status -->
    <script>
        function changeStatus(where_id, where_id_value, where_column, where_column_value, where_table) {

            // $('.table').html('<i class="fa fa-spinner fa-spin"></i>');

            $.ajax({
                url: "<?php echo e(route('admin.changeStatus')); ?>", // Replace with your Laravel route
                type: 'POST',
                data: {
                    "_token": "<?php echo e(csrf_token()); ?>",
                    "where_id": where_id,
                    "where_id_value": where_id_value,
                    "where_column": where_column,
                    "where_column_value": where_column_value,
                    "where_table": where_table,
                },
                success: function(data) {
                    if (data.status === 'success') {
                        // Display success message using Toastr
                        toastr.success('Update successful');

                        // Reload the page after a delay
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    } else {
                        // Display error message using Toastr
                        toastr.error('Error: ' + data.message);
                    }
                },
                error: function(error) {
                    // Display generic error message using Toastr
                    toastr.error('An error occurred');
                }
            });
        }
    </script>
    <!--- Delete model--->
    <script>
        function deleteData(where_column, where_id, where_table) {
            $('#delete_modal').modal('show');
            $('#delColumn').val(where_column);
            $('#delId').val(where_id);
            $('#delTable').val(where_table);
        }
    </script>
    <script>
function viewTemplateData1(id, templateData) {
    $('#templateDataModal').modal('show');
    $('#templateDataContent').html(templateData);
}

function viewTemplateData(id) {

    $('#templateDataModal').modal('show');
    $('#templateDataContent').html('<p>Loading...</p>');

    let url = "<?php echo e(route('admin.get-template-data', ':id')); ?>";
    url = url.replace(':id', id);

    $.get(url, function (response) {
        $('#templateDataContent').html(response.templatedata);
    });
}

</script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    


</body>

</html>
<?php /**PATH D:\xampp\htdocs\bulkmail\resources\views/admin/layout/app-layout.blade.php ENDPATH**/ ?>