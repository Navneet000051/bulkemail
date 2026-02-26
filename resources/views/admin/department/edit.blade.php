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
                    <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>Add Department</h2>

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
                        <form id="addForm" action="{{ route('admin.department.update', $editdepartment->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row g-2">

                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-label">Company Name <small class="text-danger">*</small></label>
                                        <select class="form-select select2" aria-label="Default select example" name="company_id">
                                            @if(empty($editdepartment))
                                            <option value="">Choose Company Name</option>
                                            @endif
                                            @foreach($companies as $company)
                                            <option value="{{ $company->id }}" @if(!empty($editdepartment) && $editdepartment->company_id == $company->id) selected @endif> {{ $company->company_name }} </option>
                                            @endforeach()

                                        </select>
                                        @error('company_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-label">Department Name <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" placeholder="Department Name" name="department_name" value="{{ !empty($editdepartment) ? $editdepartment->department_name : old('department_name') }}">
                                        @error('department_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row m-2">
                                <div class="col-md-12">
                                    <button class="mt-3 btn btn-primary form-btn" id="videoBtn" type="submit">SAVE <i class="fa fa-spin fa-spinner" id="videoSpin" style="display:none;"></i></button>
                                    <a class="text-white mt-3 btn btn-danger  form-btn" href="{{ route('admin.department.index')}}">Cancel</a>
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
   
    $('.dropify').dropify();
    $('#addForm').validate({
        ignore: 'hidden',
        rules: {
            company_id: {
                required: true
            },
            department_name: {
                required: true
            },
        },
        messages: {
            company_id: {
                required: "Please choose company name"
            },
            department_name: {
                required: "Please enter department name"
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
  
});
</script>

@endpush
</x-app-layout>