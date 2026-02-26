<x-app-layout :title="$title">
    @push('css')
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
                            <form id="addForm" action="{{ route('admin.smtpsettings.update', $smtpsetting->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row g-3 clearfix">
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail Mailer <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="mail_mailer" value="{{ old('mail_mailer', $smtpsetting->mail_mailer ?? '') }}" placeholder="Mail Mailer">
                                        @error('mail_mailer')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail Host <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="mail_host" value="{{ old('mail_host' , $smtpsetting->mail_host ?? '') }}" placeholder="Mail Host">
                                        @error('mail_host')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 col-md-2">
                                        <label class="form-label">Mail Port <small class="text-danger">*</small></label>
                                        <input type="number" class="form-control" name="mail_port" value="{{ old('mail_port' , $smtpsetting->mail_port ?? '') }}" placeholder="Mail Port">
                                        @error('mail_port')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                      <div class="col-sm-6 col-md-2">
                                        <label class="form-label">Mail Encryption <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="mail_encryption" value="{{ old('mail_encryption' , $smtpsetting->mail_encryption ?? '') }}" placeholder="Mail Encryption">
                                        @error('mail_encryption')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail Username <small class="text-danger">*</small></label>
                                        <input type="email" class="form-control" name="mail_username" value="{{ old('mail_username' , $smtpsetting->mail_username ?? '') }}" placeholder="Mail Username">
                                        @error('mail_username')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail Password <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="mail_password" value="{{ old('mail_password' , $smtpsetting->mail_password ?? '') }}" placeholder="Mail Password">
                                        @error('mail_password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                  
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail From Address <small class="text-danger">*</small></label>
                                        <input type="email" class="form-control" name="mail_from_address" value="{{ old('mail_from_address' , $smtpsetting->mail_from_address ?? '') }}" placeholder="Mail From Address">
                                        @error('mail_from_address')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail From Name <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control" name="mail_from_name" value="{{ old('mail_from_name' , $smtpsetting->mail_from_name ?? '') }}" placeholder="Mail From Name">
                                        @error('mail_from_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail CC <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control mail_cc" name="mail_cc" value="{{ old('mail_cc' , $smtpsetting->mail_cc ?? '') }}" placeholder="Mail CC">
                                        @error('mail_cc')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4">
                                        <label class="form-label">Mail BCC <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control mail_bcc" name="mail_bcc" value="{{ old('mail_bcc' , $smtpsetting->mail_bcc ?? '') }}" placeholder="Mail BCC">
                                        @error('mail_bcc')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <a href="{{ route('admin.smtpsettings.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
                mail_mailer: { required: true },
                mail_host: { required: true },
                mail_port: { required: true },
                mail_username: { required: true,
                    email: true
                 },
                mail_password: { required: true },
                mail_encryption: { required: true },
                mail_from_address: { required: true,
                    email: true
                 },
                mail_from_name: { required: true },
                mail_cc: { required: true },
                mail_bcc: { required: true },
            },
            messages: {
                mail_mailer: { required: "Please enter mailer name" },
                mail_host: { required: "Please enter mail host" },
                mail_port: { required: "Please enter mail port" },
                mail_username: { required: "Please enter mail username" },
                mail_password: { required: "Please enter mail password" },
                mail_encryption: { required: "Please enter mail encryption" },
                mail_from_address: { required: "Please enter mail from address" },
                mail_from_name: { required: "Please enter mail from name" },
                mail_cc: { required: "Please enter mail cc" },
                mail_bcc: { required: "Please enter mail bcc" },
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
@endpush

</x-app-layout>