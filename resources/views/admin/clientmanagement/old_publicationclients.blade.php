<!DOCTYPE html>
<html>

<head>
    <title>Laravel 11 Import Export Excel to Database Example - ItSolutionStuff.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- DataTables Buttons Extension CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <div class="container">
        <div class="card mt-5">
            <h3 class="card-header p-3"><i class="fa fa-star"></i> BFC SEND MAIL DATA
                <a href="{{ asset('assets/demo-user-import.xlsx') }}" class="btn btn-sm btn-primary float-end" target="_blank">
                    <i class="fa fa-file-excel-o"></i> Download Demo Excel
                </a>


            </h3>
            <div class="card-body table-responsive">
                @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
                @endif

                @if(session('warning'))
                <div class="alert alert-warning" role="alert">
                    {{ session('warning') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form id="excel-import-form" action="{{ route('admin.publication-clients.import') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                    @csrf
                    <input type="file" name="file" id="excel-file-input" accept=".xlsx,.xls,.csv">
                </form>

                {{-- Trigger file input --}}
                <button class="btn btn-success mb-3" id="upload-trigger">
                    <i class="fa fa-upload"></i> Import User Data
                </button>

                <a href="{{ route('admin.publication-clients.index', ['status' => 2]) }}" class="btn btn-warning btn-sm float-end ms-2">
                    <i class="fa fa-ban"></i> Fake Users
                </a>
                <a href="{{ route('admin.publication-clients.index') }}" class="btn btn-dark btn-sm float-end ms-2">
                    <i class="fa fa-list"></i> All Users
                </a>
                  <a href="{{ route('admin.publication-clients.index', ['status' => 1]) }}" class="btn btn-success btn-sm float-end ms-2">
                    <i class="fa fa-check-circle"></i> Active Users
                </a>
                <a href="{{ route('admin.publication-clients.index', ['status' => 0]) }}" class="btn btn-danger btn-sm float-end ms-2">
                    <i class="fa fa-user"></i> Inactive Users
                </a>
                <table class="table table-striped bootstrap-table" id="maildata-table">
                    <thead>
                        <tr>
                            <th style="padding-right: 0;">
                                <input type="checkbox" id="select-all">
                                <button id="send-mail" class="btn btn-sm btn-danger d-none" style="font-size: .65rem;">
                                    Send Mail
                                </button>
                            </th>
                            <th style="padding-left: 0;">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>PC Name</th>
                            <th>PM Name</th>
                            <th>Financial Year</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($publicationclients as $publicationclient)

                        <tr>
                            <!-- <td><input type="checkbox" class="row-checkbox" value="{{ $publicationclient->id }}"></td> -->
                            <td style="width: 80px;">
                                @if($publicationclient->status == 1)
                                <i class="fa fa-check-circle text-success" title="Already mailed"></i>
                                @elseif($publicationclient->status == 2)
                                <i class="fa fa-times-circle text-danger" title="Fake or bounced email"></i>
                                @else
                                <input type="checkbox" class="row-checkbox" value="{{ $publicationclient->id }}">
                                @endif
                            </td>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $publicationclient->name }}</td>
                            <td>{{ $publicationclient->email }}</td>
                            <td>{{ $publicationclient->mobile }}</td>
                            <td>{{ $publicationclient->pcname ?? 'N/A' }}</td>
                            <td>{{ $publicationclient->pmname ?? 'N/A' }}</td>
                            <td>{{ $publicationclient->financialyear ?? 'N/A' }}</td>
                            <td>
                                @if($publicationclient->status == 1)
                                <span class="badge bg-success">Active</span>
                                @elseif($publicationclient->status == 2)
                                <span class="badge bg-warning text-dark">Fake</span>
                                @elseif($publicationclient->status == 0)
                                <span class="badge bg-danger">Inactive</span>
                                @else
                                <span class="badge bg-secondary">Unknown</span>
                                @endif
                            </td>
                        </tr>

                        @empty
                    
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- JS Libraries -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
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
                    url: '{{ route("admin.publication-clients") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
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


</body>

</html>
