<x-app-layout :title="$title">
@push('css')
<style>
    .dropify-wrapper {
        height: 150px !important;
    }
</style>
@endpush
<div id="main-content">
    <div class="container-fluid">
        <div class="block-header py-lg-4 py-3">
            <div class="row g-3">
                <div class="col-md-6 col-sm-12">
                    <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>Edit Company</h2>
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
                    <form id="addForm" action="{{ route('admin.company.update', $company->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                        <div class="row g-3 clearfix">
                            <div class="col-sm-12 col-md-8">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label">Company Name <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="company_name" placeholder="Company Name" value="{{ $company->company_name }}" required="">
                                        @error('company_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Company Address <small class="text-danger">*</small></label>
                                        <textarea name="address" cols="30" rows="2" placeholder="Address *" class="form-control no-resize" required="">{{ $company->address }}</textarea>
                                        @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <label class="form-label">Company Logo <small class="text-danger">*</small></label>
                                <input type="file" id="dropify-event" class="dropify" data-default-file="{{ old('logo', !empty($company->logo) ? asset('storage/'.$company->logo) : '') }}" name="logo">
                                @error('logo')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('admin.company.index') }}" class="btn btn-outline-secondary">Cancel</a>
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

        var defaultlogo = $('.dropify').data('default-file');
        $('#addForm').validate({
            ignore: 'hidden',
            rules: {
                company_name: {
                    required: true
                },
                address: {
                    required: true
                },

                logo: {
                    required: !defaultlogo, 
                }
            },
            messages: {
                company_name: {
                    required: "Please choose company name"
                },
                address: {
                    required: "Please enter address"
                },

                logo: {
                    required: "Please select logo",

                }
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