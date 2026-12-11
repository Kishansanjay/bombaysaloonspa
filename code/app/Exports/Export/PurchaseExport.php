<?php

namespace App\Exports\Export;

use App\admin\PurchaseReturn;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\admin\PurchaseOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseExport implements  FromView, ShouldAutoSize
{
//    public function collection()
//    {
//        return PurchaseOrder::all();
//    }
    protected $id;

    function __construct($id) {
        
        $this->id = $id;
    }


    public function view(): View
    {
        $data = db::table("tb_purchase_order")->where(["id"=>$this->id])->get();
        return view('admin.excel_export.purchaseExport',compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
//                $cellRange = 'A1:D1'; // All headers
//                $event->sheet->getDelegate()->getStyle('B3:B4')->getFont()->setSize(20);

            },
        ];
    }
}
