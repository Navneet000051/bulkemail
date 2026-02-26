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
        .error {
            color: #dc3545 !important;
            font-size: 0.875rem;
            margin-top: 0.25rem;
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
                            <form id="addForm" action="<?php echo e(route('admin.templatesettings.update', $templatesetting->id)); ?>" method="post" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>

                                <div class="row g-3 clearfix">
                                    
                                    <div class="col-12">
                                        <label class="form-label">
                                            Template Type <small class="text-danger">(Max 50 characters)*</small>
                                        </label>
                                        <input type="text"
                                            class="form-control"
                                            name="templatetype"
                                            value="<?php echo e(old('templatetype', $templatesetting->templatetype ?? '')); ?>"
                                            placeholder="Template Type"
                                            maxlength="50">
                                        <?php $__errorArgs = ['templatetype'];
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

                                    
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Template Subject <small class="text-danger">*</small></label>
                                        <input type="text"
                                            class="form-control"
                                            name="templatesubject"
                                            value="<?php echo e(old('templatesubject', $templatesetting->templatesubject ?? '')); ?>"
                                            placeholder="Template Subject">
                                        <?php $__errorArgs = ['templatesubject'];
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

                                    
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Template Media <small class="text-muted">(optional)</small></label>
                                        <input type="file"
                                            class="form-control"
                                            name="templatemedia"
                                            accept=".jpg,.jpeg,.png,.gif,.mp4,.pdf,.docx">

                                        
                                        <?php if(!empty($templatesetting->templatemedia)): ?>
                                        <div class="mt-2">
                                            <small>Current File:</small><br>
                                            <a href="<?php echo e(asset('storage/' . $templatesetting->templatemedia)); ?>"
                                                target="_blank"
                                                class="text-primary">
                                                View Current File
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <?php $__errorArgs = ['templatemedia'];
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

                                    
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Template Data <small class="text-danger">*</small></label>
                                        <textarea class="form-control summernote"
                                            name="templatedata"
                                            placeholder="Template Data"><?php echo e(old('templatedata', $templatesetting->templatedata ?? '')); ?></textarea>
                                        <?php $__errorArgs = ['templatedata'];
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

                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <a href="<?php echo e(route('admin.templatesettings.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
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
                    templatesubject: {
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
                    templatesubject: {
                        required: "Please enter template subject"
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
<?php endif; ?><?php /**PATH /home/bulkmail/public_html/resources/views/admin/templatesetting/edit.blade.php ENDPATH**/ ?>