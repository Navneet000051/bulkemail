<?php

namespace App\DataTables;

use App\Models\TemplateSetting;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\Auth;

class TemplatesettingsDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $tableName = (new TemplateSetting)->getTable();
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('view_data', function ($query) {
                return "<button type='button' class='btn text-dark waves-effect' 
                onclick=\"viewTemplateData('$query->id', `" . e($query->templatedata) . "`)\" 
                title='View Template Data'>
                  <span class='d-xl-inline-block ms-1'>
                        <div class='badge bg-danger-subtle text-danger font-size-12'><i class='fa fa-eye'></i></div>
                    </span>
            </button>";
            })
            ->editColumn('action', function ($query) use ($tableName) {
                $edit_url = route('admin.templatesettings.edit', $query->id);
                $user = Auth::user();

                // Check permissions
                $canEdit = $user->can('edit_template-settings');
                $canDelete = $user->can('delete_template-settings');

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
                    $html .= "<a class='dropdown-item' href='javascript:void(0)' onclick=\"deleteTemplateSetting('id', '$query->id', '$tableName')\"><i class='fa fa-trash'></i> Delete</a>";
                }

                $html .= '</div></div>';

                return $html;
            })

            ->setRowId('id')
            ->rawColumns(['action', 'view_data']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(TemplateSetting $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('id', 'desc');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('templatesettings-table')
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
            Column::make('templatetype')->title('Template Type'),
            Column::make('view_data')->title('View Template Data')->searchable(false)->orderable(false),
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
        return 'Templatesettings_' . date('YmdHis');
    }
}
