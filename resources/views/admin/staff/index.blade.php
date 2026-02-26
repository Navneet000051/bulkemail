<x-app-layout :title="$title">
@push('css')
<style>
    .dropify-wrapper {
        height: 120px !important;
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
                    <h2 class="m-0 fs-5"><a href="javascript:void(0);" class="btn btn-sm btn-link ps-0 btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a>Staff List</h2>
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
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title">Staff List</h6>
                        @can('add_staffs')
                        <ul class="header-dropdown">
                            <li><a href="{{ route('admin.staff.create') }}" class="btn btn-sm btn-outline-primary">Add New</a></li>
                        </ul>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                        {{ $dataTable->table(['class' => ' table-hover table table-bordered data-table dt-responsive nowrap']) }}
                          
                        </div>
                   
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!---Delet Model--->
<div class="modal fade" id="delete_modal" tabindex="-1" aria-labelledby="delete_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center pt-4">
                <i class="fa fa-warning fa-4x text-warning"></i>
                <h3>Delete Data</h3>
                <p>Are you sure want to delete?</p>
                <div class="mb-3">
                <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="Id" id="delId" />
                                            <input type="hidden" name="column" id="delColumn" />
                                            <input type="hidden" name="table" id="delTable" />
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" >Yes, delete it!</button>
                </form>
            </div>
        </div>
    </div>
    </div>
</div>
@push('scripts')
{{ $dataTable->scripts() }}
<script>
    function deleteStaff(where_column, where_id, where_table) {
        $('#delete_modal').modal('show');

        // Set hidden input values
        $('#delColumn').val(where_column);
        $('#delId').val(where_id);
        $('#delTable').val(where_table);

        // Dynamically set the form action with the correct ID
        let deleteUrl = "{{ route('admin.staff.destroy',':id') }}".replace(':id',where_id);
        $('#deleteForm').attr('action',deleteUrl);
    }
</script>
@endpush
</x-app-layout>