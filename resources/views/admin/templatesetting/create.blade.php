<x-app-layout :title="$title">
    @push('css')
<style>
    .error {
    color: #dc3545 !important; 
    font-size: 0.875rem;
    margin-top: 0.25rem;
}
</style>
    @endpush
    <div id="main-content">
        <div class="container-fluid">

            <div class="block-header py-lg-4 py-3">
                <div class="row g-3">
                    <div class="col-md-6 col-sm-12">
                        <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>{{ $title }}</h2>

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
                            <form id="addForm" action="{{ route('admin.templatesettings.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3 clearfix">
                                    <div class="col-12">
                                        <label class="form-label">Template Type <small class="text-danger"> (Max 50 characters)*</small></label>
                                        <input type="text" class="form-control" name="templatetype" value="{{ old('templatetype') }}" placeholder="Template Type" maxlength="50">
                                        @error('templatetype')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Template Subject <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="templatesubject" value="{{ old('templatesubject') }}" placeholder="Template Subject">
                                        @error('templatesubject')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Template Media <small class="text-danger">*</small></label>
                                       <input type="file" class="form-control" name="templatemedia" value="{{ old('templatemedia') }}" placeholder="Template Media">
                                       @error('templatemedia')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Template Data <small class="text-danger">*</small></label>
                                        <textarea class="form-control summernote" name="templatedata" placeholder="Template Data">{{ old('templatedata') }}</textarea>
                                        @error('templatedata')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                               
                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Create</button>
                                        <a href="{{ route('admin.templatesettings.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
            $('#addForm').validate({
                ignore: 'hidden',

                rules: {
                    templatetype: {
                        required: true,
                        maxlength: 50

                    },
                    templatesubject: {
                        required: true
                    },
                    templatedata: {
                        required: true
                    },
                },
                messages: {
                    templatetype: {
                        required: "Please enter template type"
                    },
                    templatesubject: {
                        required: "Please enter template subject"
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
    @endpush

</x-app-layout>