<?php


namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use League\Csv\Writer;

class OrderExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Order::select(
            'id',
            'first_name',
            'user_email',
            'phone',
            'country',
            'address',
            'payment_method',
            'grand_total',
            'order_status',
            'created_at',
        )->get();
    }

    public function headings(): array
    {
        return [
            'Id',
            'Name',
            'Email',
            'Phone',
            'Country',
            'Address',
            'Payment by',
            'Total',
            'Status',
            'Ordered at',
        ];
    }
}
