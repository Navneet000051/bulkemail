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
        table.dataTable td {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
        }
    </style>
    <?php $__env->stopPush(); ?>

    <div id="main-content">
        <div class="container-fluid">

            <div class="block-header py-lg-4 py-3">
                <div class="row g-3">
                    <div class="col-md-6 col-sm-12">
                        <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a><?php echo e($title); ?> List </h2>
                    </div>
                    <div class="col-md-6 col-sm-12 text-md-end">
                        <a href="<?php echo e(asset('assets/klf-client-import.xlsx')); ?>" class="btn btn-sm btn-primary float-end" target="_blank">
                            <i class="fa fa-file-excel-o"></i> &nbsp;Download Sample File
                        </a>

                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <form id="excel-import-form" action="<?php echo e(route('admin.klf-clients.import')); ?>" method="POST" enctype="multipart/form-data" style="display: none;">
                                    <?php echo csrf_field(); ?>
                                    <input type="file" name="file" id="excel-file-input" accept=".xlsx,.xls,.csv">
                                </form>

                                
                                <button class="btn btn-sm btn-outline-success" id="upload-trigger">
                                    <i class="fa fa-upload"></i> Import User Data
                                </button>
                                  <a class="btn btn-sm btn-outline-primary mb-1" href="<?php echo e(route('admin.klf-clients.export')); ?>">
                                            <i class="fa fa-download"></i> Export User Data </a>
                                             <a href="<?php echo e(route('admin.klf-clients.index', ['status' => 0])); ?>" class="btn btn-sm btn-outline-danger ms-1 float-md-end">Inactive Users</a>
                                    <a href="<?php echo e(route('admin.klf-clients.index', ['status' => 1])); ?>" class="btn btn-sm btn-outline-success ms-1 float-md-end">Active Users</a>
                                    <a href="<?php echo e(route('admin.klf-clients.index')); ?>" class="btn btn-sm btn-outline-primary ms-1 float-md-end">All Users</a>
                                    <a href="<?php echo e(route('admin.klf-clients.index', ['status' => 2])); ?>" class="btn btn-sm btn-outline-warning ms-1 float-md-end">Fake Users</a>
                            </div>
                           
                                   

                               
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped bootstrap-table" id="maildata-table">
                                    <thead>
                                        <tr>
                                            <th style="padding-right: 0;">
                                                <input type="checkbox" id="select-all">
                                                <button id="send-mail" class="btn btn-sm btn-danger d-none" style="font-size: .7rem;padding: 5px 10px;">
                                                    Send Mail
                                                </button>
                                            </th>
                                            <th style="padding-left: 5px;">ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Mobile</th>
                                            <th>Template</th>
                                            <th>PC Name</th>
                                            <th>PM Name</th>
                                            <th>Financial Year</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $klfclients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $klfclient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                        <tr>
                                            <!-- <td><input type="checkbox" class="row-checkbox" value="<?php echo e($klfclient->id); ?>"></td> -->
                                            <td style="width: 80px;">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($klfclient->status == 1): ?>
                                                <i class="fa fa-check-circle text-success" title="Already mailed"></i>
                                                <?php elseif($klfclient->status == 2): ?>
                                                <i class="fa fa-times-circle text-danger" title="Fake or bounced email"></i>
                                                <?php else: ?>
                                                <input type="checkbox" class="row-checkbox" value="<?php echo e($klfclient->id); ?>">
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </td>
                                            <td><?php echo e($loop->iteration); ?></td>
                                            <td><?php echo e($klfclient->name); ?></td>
                                            <td><?php echo e($klfclient->email); ?></td>
                                            <td class="text-nowrap"><?php echo e($klfclient->mobile ?? 'N/A'); ?></td>
                                               <td>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($klfclient->template): ?>
                                                    <button type="button"
                                                        class="btn text-dark waves-effect"
                                                        onclick="viewTemplateData(
                                                            '<?php echo e($klfclient->template->id); ?>',
                                                            `<?php echo e($klfclient->template->templatedata); ?>`
                                                        )">
                                                        <div class="badge bg-danger-subtle text-danger font-size-12">
                                                            <i class="fa fa-eye"></i>
                                                        </div>
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">No Template</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </td>
                                            <td><?php echo e($klfclient->pcname ?? 'N/A'); ?></td>
                                            <td><?php echo e($klfclient->pmname ?? 'N/A'); ?></td>
                                            <td><?php echo e($klfclient->financialyear ?? 'N/A'); ?></td>
                                            <td>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($klfclient->status == 1): ?>
                                                <span class="badge bg-success-subtle text-success">Active</span>
                                                <?php elseif($klfclient->status == 2): ?>
                                                <span class="badge bg-warning-subtle text-warning">Fake</span>
                                                <?php elseif($klfclient->status == 0): ?>
                                                <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary">Unknown</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </td>
                                        </tr>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function() {
            $('#maildata-table').DataTable({
                pageLength: 50,
                lengthMenu: [10, 25, 50, 100],
                order: [
                    [1, "asc"]
                ],
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'copyHtml5',
                        className: 'btn btn-sm btn-secondary',
                        title: 'BFC Group'
                    },
                    {
                        extend: 'excelHtml5',
                        className: 'btn btn-sm btn-success',
                        title: 'BFC Group'
                    },
                    {
                        extend: 'csvHtml5',
                        className: 'btn btn-sm btn-info',
                        title: 'BFC Group'
                    },
                    {
                        extend: 'pdfHtml5',
                        className: 'btn btn-sm btn-danger',
                        title: 'BFC Group',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-sm btn-primary',
                        title: 'BFC Group'
                    }
                ],
                columnDefs: [{
                    targets: 0,
                    orderable: false
                }]
            });
        });
    </script>
    <script>
        // Trigger file input          
        $('#upload-trigger').click(function() {
            $('#excel-file-input').click();
        });

        // Auto-submit form when file selected
        $('#excel-file-input').change(function() {
            $('#excel-import-form').submit();
        });
    </script>

    <script>
        $(document).ready(function() {
            // Toggle all checkboxes but skip disabled ones (already mailed)
            $('#select-all').on('change', function() {
                let isChecked = $(this).is(':checked');
                $('.row-checkbox').each(function() {
                    if (!$(this).prop('disabled')) {
                        $(this).prop('checked', isChecked);
                    }
                });
                toggleSendButton();
            });

            // Toggle Send Mail button on any checkbox change
            $(document).on('change', '.row-checkbox', function() {
                toggleSendButton();
            });

            function toggleSendButton() {
                let selected = $('.row-checkbox:checked').length;
                $('#send-mail').toggleClass('d-none', selected === 0);
            }

            // Handle mail send
            $('#send-mail').on('click', function() {
                let selectedIds = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) return;

                if (!confirm("Are you sure you want to send emails to selected users?")) return;

                $.ajax({
                    url: '<?php echo e(route("admin.klf-clients")); ?>',
                    type: 'POST',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>',
                        user_ids: selectedIds
                    },
                    beforeSend: function() {
                        $('#send-mail').html('<i class="fa fa-spinner fa-spin"></i> Sending...');
                    },
                    success: function(response) {
                        location.reload(); // Reload to update status badges
                    },
                    error: function() {
                        alert('Something went wrong.');
                    },
                    complete: function() {
                        $('#send-mail').html('<i class="fa fa-envelope"></i> Send Mail');
                    }
                });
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
<?php endif; ?><?php /**PATH D:\xampp\htdocs\bulkmail\resources\views/admin/clientmanagement/klfclients.blade.php ENDPATH**/ ?>