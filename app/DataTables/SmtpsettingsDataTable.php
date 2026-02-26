<?php

namespace App\DataTables;

use App\Models\Smtpsetting;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class SmtpsettingsDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $tableName = (new Smtpsetting)->getTable();
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('mail_cc', function ($query) {
                $cc = json_decode($query->mail_cc, true);
                if (is_array($cc)) {
                    return collect($cc)->pluck('value')->implode(', ');
                }
                return $query->mail_cc; // fallback if not JSON
            })
            ->editColumn('mail_bcc', function ($query) {
                $bcc = json_decode($query->mail_bcc, true);
                if (is_array($bcc)) {
                    return collect($bcc)->pluck('value')->implode(', ');
                }
                return $query->mail_bcc; // fallback if not JSON
            })
            ->editColumn('action', function ($query) use ($tableName) {
                $edit_url = route('admin.smtpsettings.edit', $query->id);
                $user = Auth::user();

                // Check permissions
                $canEdit = $user->can('edit_smtp-settings');
                $canDelete = $user->can('delete_smtp-settings');

                // If user has no permission, return nothing
                if (!$canEdit && !$canDelete) {
                    return '';
                }

                // Build dropdown only if at least one permission is true
                $html = '<div class="dropdown d-inline-block user-dropdown">
                <button type="button" class="btn text-dark waves-effect" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-xl-inline-block ms-1">
                        <div class="badge bg-info-subtle text-info font-size-12"><i class="fa fa-cog"></i></div>
                    </span>
                    <i class="fa fa-angle-down"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-2">';

                if ($canEdit) {
                    $html .= "<a class='dropdown-item' href='$edit_url'><i class='fa fa-edit'></i> Edit</a>";
                }

                if ($canDelete) {
                    $html .= "<a class='dropdown-item' href='javascript:void(0)' onclick=\"deleteSmtpSetting('id', '$query->id', '$tableName')\"><i class='fa fa-trash'></i> Delete</a>";
                }

                $html .= '</div></div>';

                return $html;
            })

            ->setRowId('id')
            ->rawColumns(['action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Smtpsetting $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('id', 'desc');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('smtpsettings-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            //->dom('Bfrtip')
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                // Button::make('excel'),
                // Button::make('csv'),
                // Button::make('pdf'),
                // Button::make('print'),
                // Button::make('reset'),
                // Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->data('DT_RowIndex')->searchable(false)->orderable(false),
            Column::make('mail_mailer')->title('Mail Mailer'),
            Column::make('mail_host')->title('Mail Host'),
            Column::make('mail_username')->title('Mail Username'),
            Column::make('mail_from_address')->title('Mail From Address'),
            Column::make('mail_from_name')->title('Mail From Name'),
            Column::make('mail_port')->title('Mail Port'),
            Column::make('mail_encryption')->title('Mail Encryption'),
            Column::make('mail_cc')->title('Mail CC'),
            Column::make('mail_bcc')->title('Mail BCC'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-start'),

        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Smtpsettings_' . date('YmdHis');
    }
}
