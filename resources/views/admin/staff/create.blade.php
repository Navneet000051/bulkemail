<x-app-layout :title="$title">
    @push('css')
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
    @endpush
    <div id="main-content">
        <div class="container-fluid">

            <div class="block-header py-lg-4 py-3">
                <div class="row g-3">
                    <div class="col-md-6 col-sm-12">
                        <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>Add Staff</h2>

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
                            <form id="addForm" action="{{ route('admin.staff.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-2">
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">First Name <small class="text-danger">*</small></label>
                                            <input type="text" name="first_name" placeholder="First Name *" class="form-control" value="{{ old('first_name') }}" required>
                                            @error('first_name')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Last Name <small class="text-danger">*</small></label>
                                            <input type="text" name="last_name" placeholder="Last Name *" class="form-control" value="{{ old('last_name') }}" required>
                                            @error('last_name')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Email ID <small class="text-danger">*</small></label>
                                            <input type="email" name="email" placeholder="Email ID  *" class="form-control" value="{{ old('email') }}" required>
                                            @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Password<small class="text-danger">*</small></label>
                                            <input type="password" class="form-control" placeholder="Password *" name="password" id="password" value="old('password')" required>
                                            @error('password')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Mobile Number <small class="text-danger">*</small></label>
                                            <input type="number" name="mobile" placeholder="Mobile Number *" maxlength="10"
                                                pattern="\d{10}" class="form-control" value="{{ old('mobile') }}">
                                            @error('mobile')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Role <small class="text-danger">*</small></label>
                                            <select class="form-select select1" aria-label="Default select example" name="role_id" required>
                                                <option value="">Choose Role</option>
                                                @foreach($roles as $role)
                                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                      <div class="mb-3 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Company Name <small class="text-danger">*</small></label>
                                            <select id="company_id" class="form-select select1" aria-label="Default select example" name="company_id"  onchange="setDepartment()" required>
                                                <option value="">Choose Company Name</option>
                                                @foreach($companies as $company)
                                                <option value="{{ $company->id }}"> {{ $company->company_name }} </option>
                                                @endforeach()
                                            </select>
                                            @error('company_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Department Name <small class="text-danger">*</small></label>
                                            <select id="department_id" class="form-select select1" aria-label="Default select example" name="department_id" onchange="setDesignation()" required>
                                                <option value="">First Choose Company Name</option>
                                            </select>
                                            @error('department_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Designation Name <small class="text-danger">*</small></label>
                                            <select id="designation_id" class="form-select select1" aria-label="Default select example" name="designation_id" required>
                                                <option value="">First Choose Department Name</option>
                                            </select>
                                            @error('designation_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label"> Choose Signature <small class="text-danger">*</small></label>

                                            <select class="form-control select2" name="signature_id">
                                                <option disabled selected>Choose Layout</option>
                                                <option value="1">Layout 1</option>
                                                <option value="2">Layout 2</option>
                                                <option value="3">Layout 3</option>
                                                <option value="4">Layout 4</option>
                                                <option value="5">Layout 5</option>
                                            </select>
                                            @error('signature_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Choose Smtp Details <small class="text-danger">*</small></label>
                                            <select id="smtpsetting_id" class="form-select select1" aria-label="Default select example" name="smtpsetting_id" required>
                                                <option value="">Choose Smtp Name</option>
                                                @foreach($smtpsettings as $smtp)
                                                <option value="{{ $smtp->id }}"> {{ $smtp->mail_username }} </option>
                                                @endforeach()
                                            </select>
                                            @error('smtpsetting_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Choose Template <small class="text-danger">*</small></label>
                                            <select id="template_id" class="form-select select1" aria-label="Default select example" name="template_id" required>
                                                <option value="">Choose Template Name</option>
                                                @foreach($templatesettings as $template)
                                                <option value="{{ $template->id }}"> {{ $template->templatetype }} </option>
                                                @endforeach()
                                            </select>
                                            @error('template_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-md-6 ">
                                        <label class="form-label">Mail Template <small class="text-danger">*</small></label>
                                        <div class="mailbox border">
                                            <x-signature-one />
                                            <x-signature-two />
                                            <x-signature-three />
                                            <x-signature-four />
                                            <x-signature-five />
                                        </div>
                                    </div>
                                </div>
                               

                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Create</button>
                                        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function setDepartment() {
            var company_id = $('#company_id').val();
            var departmentDropdown = $('#department_id');
            departmentDropdown.empty().append('<option value="">Loading...</option>');
            if (company_id) {
                $.ajax({
                    url: "{{ route('admin.getDepartments') }}",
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
                    url: "{{ route('admin.getDesignations') }}",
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
    <script>
        $(document).ready(function() {
            // When layout is changed
            $('select[name="signature_id"]').on('change', function() {
                // Hide all signature layouts
                $('.signature_1, .signature_2, .signature_3, .signature_4, .signature_5').addClass('d-none');

                // Get selected value
                let selectedLayout = $(this).val();

                // Show the selected one
                if (selectedLayout === '1') {
                    $('.signature_1').removeClass('d-none');
                } else if (selectedLayout === '2') {
                    $('.signature_2').removeClass('d-none');
                } else if (selectedLayout === '3') {
                    $('.signature_3').removeClass('d-none');
                } else if (selectedLayout === '4') {
                    $('.signature_4').removeClass('d-none');
                } else if (selectedLayout === '5') {
                    $('.signature_5').removeClass('d-none');
                }
            });
        });
    </script>
    @endpush
</x-app-layout>