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

        .error {
            color: #fc5a69;
        }
    </style>
    <?php $__env->stopPush(); ?>
    <div id="main-content">
        <div class="container-fluid">

            <div class="block-header py-lg-4 py-3">
                <div class="row g-3">
                    <div class="col-md-6 col-sm-12">
                        <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>Edit Staff</h2>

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
                            <form id="addForm" class="erte-validation" action="<?php echo e(route('admin.staff.update', $editstaff->id)); ?>" method="post" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="row g-2">
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">First Name <small class="text-danger">*</small></label>
                                            <input type="text" name="first_name" placeholder="First Name *" class="form-control" value="<?php echo e(!empty($editstaff->first_name) ? $editstaff->first_name : old('first_name')); ?>" required>
                                            <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Last Name <small class="text-danger">*</small></label>
                                            <input type="text" name="last_name" placeholder="Last Name *" class="form-control" value="<?php echo e(!empty($editstaff->last_name) ? $editstaff->last_name : old('last_name')); ?>">
                                            <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Email ID <small class="text-danger">*</small></label>
                                            <input type="email" name="email" placeholder="Email ID  *" class="form-control" value="<?php echo e(!empty($editstaff->email) ? $editstaff->email : ''); ?>" required>
                                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Password<small class="text-danger">*</small></label>
                                            <input type="password" class="form-control" placeholder="Password *" name="password" id="password" value="old('password')" required>
                                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Mobile Number <small class="text-danger">*</small></label>
                                            <input type="number" name="mobile" placeholder="Mobile Number *" maxlength="10"
                                                pattern="\d{10}" class="form-control" value="<?php echo e(!empty($editstaff->mobile) ? $editstaff->mobile : old('mobile')); ?>">
                                            <?php $__errorArgs = ['mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>

                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Role <small class="text-danger">*</small></label>
                                            <select class="form-select select1" aria-label="Default select example" name="role_id">
                                                <option value="">Choose Role</option>
                                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($role->name); ?>" <?php if(!empty($editstaff) && $editstaff->role_id == $role->name): ?> selected <?php endif; ?>><?php echo e($role->name); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Company Name <small class="text-danger">*</small></label>
                                            <select id="company_id" class="form-select select1" aria-label="Default select example" name="company_id" onchange="setDepartment()">
                                                <option value="">Choose Company Name</option>
                                                <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($company->id); ?>" <?php if(!empty($editstaff) && $editstaff->company_id == $company->id): ?> selected <?php endif; ?>> <?php echo e($company->company_name); ?> </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php $__errorArgs = ['company_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Department Name <small class="text-danger">*</small></label>
                                            <select id="department_id" class="form-select select1" aria-label="Default select example" name="department_id" onchange="setDesignation()">
                                                <option value="">First Choose Company Name</option>
                                                <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <option value="<?php echo e($department->id); ?>" <?php if(!empty($editstaff) && $editstaff->department_id == $department->id): ?> selected <?php endif; ?>> <?php echo e($department->department_name); ?> </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <?php endif; ?>
                                            </select>
                                            <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Designation Name <small class="text-danger">*</small></label>
                                            <select id="designation_id" class="form-select select1" aria-label="Default select example" name="designation_id">
                                                <option value="">First Choose Department Name</option>
                                                <?php $__empty_1 = true; $__currentLoopData = $designations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <option value="<?php echo e($designation->id); ?>" <?php if(!empty($editstaff) && $editstaff->designation_id == $designation->id): ?> selected <?php endif; ?>> <?php echo e($designation->designation_name); ?> </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <?php endif; ?>
                                            </select>
                                            <?php $__errorArgs = ['designation_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                   <div class="mb-3 col-md-4 col-sm-12">
    <div class="form-group">
        <label class="form-label">Choose Signature <small class="text-danger">*</small></label>
        <select class="form-control select2" name="signature_id" id="signature_id">
            <option disabled selected>Choose Layout</option>
            <option value="1" <?php echo e(!empty($editstaff) && $editstaff->signature_id == 1 ? 'selected' : ''); ?>>Layout 1</option>
            <option value="2" <?php echo e(!empty($editstaff) && $editstaff->signature_id == 2 ? 'selected' : ''); ?>>Layout 2</option>
            <option value="3" <?php echo e(!empty($editstaff) && $editstaff->signature_id == 3 ? 'selected' : ''); ?>>Layout 3</option>
            <option value="4" <?php echo e(!empty($editstaff) && $editstaff->signature_id == 4 ? 'selected' : ''); ?>>Layout 4</option>
            <option value="5" <?php echo e(!empty($editstaff) && $editstaff->signature_id == 5 ? 'selected' : ''); ?>>Layout 5</option>
        </select>
        <?php $__errorArgs = ['signature_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="text-danger"><?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Choose Smtp Details <small class="text-danger">*</small></label>
                                            <select id="smtpsetting_id" class="form-select select1" aria-label="Default select example" name="smtpsetting_id">
                                                <option value="">Choose Smtp Details</option>
                                                <?php $__currentLoopData = $smtpsettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $smtp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($smtp->id); ?>" <?php if(!empty($editstaff) && $editstaff->smtpsetting_id == $smtp->id): ?> selected <?php endif; ?>> <?php echo e($smtp->mail_username); ?> </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php $__errorArgs = ['smtpsetting_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Choose Template <small class="text-danger">*</small></label>
                                            <select id="template_id" class="form-select select1" aria-label="Default select example" name="template_id">
                                                <option value="">Choose Template</option>
                                                <?php $__currentLoopData = $templatesettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($template->id); ?>" <?php if(!empty($editstaff) && $editstaff->template_id == $template->id): ?> selected <?php endif; ?>> <?php echo e($template->templatetype); ?> </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php $__errorArgs = ['template_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-md-6 ">
                                        <label class="form-label">Mail Template <small class="text-danger">*</small></label>
                                        <div class="mailbox border">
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
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Upate</button>
                                        <a href="<?php echo e(route('admin.staff.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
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

    <script>
        function setDepartment() {
            var company_id = $('#company_id').val();
            var departmentDropdown = $('#department_id');
            departmentDropdown.empty().append('<option value="">Loading...</option>');
            if (company_id) {
                $.ajax({
                    url: "<?php echo e(route('admin.getDepartments')); ?>",
                    type: "GET",
                    data: {
                        company_id: company_id
                    },
                    dataType: "json",
                    success: function(response) {
                        departmentDropdown.empty().append('<option value="">Choose Department</option>');

                        $.each(response, function(key, value) {
                            departmentDropdown.append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function() {
                        departmentDropdown.empty().append('<option value="">Failed to load departments</option>');
                    }
                });
            } else {
                departmentDropdown.empty().append('<option value="">First Choose Company Name</option>');
            }
        }

        function setDesignation() {
            var department_id = $('#department_id').val();
            var designationDropdown = $('#designation_id');
            designationDropdown.empty().append('<option value="">Loading...</option>');
            if (department_id) {
                $.ajax({
                    url: "<?php echo e(route('admin.getDesignations')); ?>",
                    type: "GET",
                    data: {
                        department_id: department_id
                    },
                    dataType: "json",
                    success: function(response) {
                        designationDropdown.empty().append('<option value="">Choose Designation</option>');

                        $.each(response, function(key, value) {
                            designationDropdown.append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function() {
                        designationDropdown.empty().append('<option value="">Failed to load designations</option>');
                    }
                });
            } else {
                designationDropdown.empty().append('<option value="">First Choose Department Name</option>');
            }
        }
    </script>
 <script>
$(document).ready(function() {
    function showSignatureLayout(selectedLayout) {
        // Hide all signatures first
        $('.signature_1, .signature_2, .signature_3, .signature_4, .signature_5').addClass('d-none');

        // Show the selected one
        if (selectedLayout) {
            $('.signature_' + selectedLayout).removeClass('d-none');
        }
    }

    // 🔹 On dropdown change
    $('#signature_id').on('change', function() {
        showSignatureLayout($(this).val());
    });

    // 🔹 On page load (for edit mode)
    const defaultLayout = $('#signature_id').val();
    showSignatureLayout(defaultLayout);
});
</script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#addForm').validate({
                ignore: 'hidden',

                rules: {
                    templatetype: {
                        required: true,
                        maxlength: 50

                    },
                    templatedata: {
                        required: true
                    },
                },
                messages: {
                    templatetype: {
                        required: "Please enter template type"
                    },
                    templatedata: {
                        required: "Please enter template data"
                    },
                },
                errorPlacement: function(error, element) {
                    if (element.hasClass('summernote')) {
                        // Place error message after the Summernote editor
                        error.insertAfter(element.siblings('.note-editor'));
                    } else {
                        error.addClass('invalid-feedback d-block');
                        error.insertAfter(element);
                    }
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
<?php endif; ?><?php /**PATH /home/bulkmail/public_html/resources/views/admin/staff/edit.blade.php ENDPATH**/ ?>