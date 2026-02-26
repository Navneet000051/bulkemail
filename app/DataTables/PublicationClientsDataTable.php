<?php

namespace App\DataTables;

use App\Models\PublicationClient;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PublicationClientsDataTable extends DataTable
{
    public $status; // variable to hold filter value

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
{
    return (new EloquentDataTable($query))
        ->addIndexColumn()
        ->addColumn('action_checkbox', function ($query) {
            if ($query->status == 1) {
                return '<i class="fa fa-check-circle text-success" title="Already mailed"></i>';
            } elseif ($query->status == 2) {
                return '<i class="fa fa-times-circle text-danger" title="Fake or bounced email"></i>';
            } else {
                return '<input type="checkbox" class="row-checkbox" value="'.$query->id.'">';
            }
        })
        ->addColumn('status', function ($query) {
            switch ($query->status) {
                case 1:
                    $label = 'Active';
                    $badgeClass = 'bg-success-subtle text-success';
                    break;
                case 2:
                    $label = 'Fake';
                    $badgeClass = 'bg-warning-subtle text-warning';
                    break;
                case 0:
                    $label = 'Inactive';
                    $badgeClass = 'bg-danger-subtle text-danger';
                    break;
                default:
                    $label = 'Unknown';
                    $badgeClass = 'bg-secondary';
                    break;
            }

            return "<span class='badge {$badgeClass}'>{$label}</span>";
        })
        ->rawColumns(['status', 'action_checkbox'])
        ->setRowClass('text-start')
        ->setRowId('id');
}



    /**
     * Get the query source of dataTable.
     */
    public function query(PublicationClient $model): QueryBuilder
    {
        $query = $model->newQuery()->orderBy('id', 'desc');

        if (!is_null($this->status) && in_array($this->status, ['0', '1', '2'])) {
            $query->where('status', $this->status);
        }

        return $query;
    }


    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('publicationclients-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {

       return [
    Column::computed('action_checkbox')
        ->title('') // Empty header, will replace in frontend with checkbox + button
        ->exportable(false)
        ->printable(false)
        ->width(80)
        ->addClass('text-start'),
    Column::make('id')->data('DT_RowIndex')->searchable(false)->orderable(false),
    Column::make('name'),
    Column::make('email'),
    Column::make('mobile'),
    Column::make('pcname'),
    Column::make('pmname'),
    Column::make('financialyear'),
    Column::computed('status')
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
        return 'PublicationClients_' . date('YmdHis');
    }
}
