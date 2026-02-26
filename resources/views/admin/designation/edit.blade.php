<x-app-layout :title="$title">
@push('css')
<style>
    .dropify-wrapper {
        height: 150px !important;
    }

    .profile .dropify-wrapper {
        height: 200px !important;
    }
</style>
@endpush
<div id="main-content">
    <div class="container-fluid">
        <div class="block-header py-lg-4 py-3">
            <div class="row g-3">
                <div class="col-md-6 col-sm-12">
                    <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>Add Designation</h2>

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
                        <form id="addForm" action="{{ route('admin.designation.update', $editdesignation->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row g-2">
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label">Company Name <small class="text-danger">*</small></label>
                                        <select id="company_id" class="form-select select2" aria-label="Default select example" name="company_id" onchange="setDepartment()">
                                            <option value="">Choose Company Name</option>
                                            @foreach($companies as $company)
                                            <option value="{{ $company->id }}" @if(!empty($editdesignation) && $editdesignation->company_id == $company->id) selected @endif> {{ $company->company_name }} </option>
                                            @endforeach()
                                        </select>
                                        @error('company_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label">Department Name <small class="text-danger">*</small></label>
                                        <select id="department_id" class="form-select select2" aria-label="Default select example" name="department_id">
                                            <option value="">First Choose Company Name</option>
                                            @forelse($departments as $department)
                                            <option value="{{ $department->id }}" @if(!empty($editdesignation) && $editdesignation->department_id == $department->id) selected @endif> {{ $department->department_name }} </option>
                                            @empty
                                            @endforelse
                                        </select>

                                        @error('department_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label">Designation Name <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" placeholder="Designation Name" name="designation_name" value="{{ !empty($editdesignation) ? $editdesignation->designation_name : old('designation_name') }}">
                                        @error('designation_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row my-2">
                                    <div class="col-md-12">
                                        <button class="mt-3 btn btn-primary form-btn" id="videoBtn" type="submit">SAVE <i class="fa fa-spin fa-spinner" id="videoSpin" style="display:none;"></i></button>
                                        <a class="text-white mt-3 btn btn-danger form-btn" href="{{ route('admin.designation.index')}}">Cancel</a>
                                    </div>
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
<script type="text/javascript">
    $(document).ready(function() {
        // Form-validation *****************************
        $('.dropify').dropify();
        $('#addForm').validate({
            ignore: 'hidden',
            rules: {
                company_id: {
                    required: true
                },
                department_id: {
                    required: true
                },
                designation_name: {
                    required: true
                },

            },
            messages: {
                company_id: {
                    required: "Please choose company name"
                },
                department_id: {
                    required: "Please choose department name"
                },
                designation_name: {
                    required: "Please choose designation name"
                },

            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                if (element.attr("name") == "userid" || "month") {
                    error.addClass('text-danger');
                    error.insertAfter(element.parent());
                } else {
                    error.addClass('text-danger');
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid mb-1');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid mb-1');
            }
        });
        // Custom validation for Summernote description

    });
</script>
<!---Get Department Data ---->
<script>
    function setDepartment() {
        var company_id = $('#company_id').val();
        var departmentDropdown = $('#department_id');

        departmentDropdown.empty().append('<option value="">Loading...</option>');

        if (company_id) {
            $.ajax({
                url: "{{ route('admin.getDepartments') }}",
                type: "GET",
                data: { company_id: company_id },
                dataType: "json",
                success: function (response) {
                    departmentDropdown.empty().append('<option value="">Choose Department</option>');

                    $.each(response, function (key, value) {
                        departmentDropdown.append('<option value="' + key + '">' + value + '</option>');
                    });
                },
                error: function () {
                    departmentDropdown.empty().append('<option value="">Failed to load departments</option>');
                }
            });
        } else {
            departmentDropdown.empty().append('<option value="">First Choose Company Name</option>');
        }
    }
</script>
@endpush
</x-app-layout>