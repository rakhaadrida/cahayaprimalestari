<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FakturPajakExport implements FromView, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function __construct(String $id = null, String $startDate, String $endDate)
    {
        $this->id = $id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function view(): View
    {
        $items = $this->getItems($this->id, $this->startDate, $this->endDate);
        $begin = Carbon::createFromFormat('Y-m-d', '1899-12-30');

        $data = [
            'items' => $items,
            'begin' => $begin
        ];

        return view('pages.tax.template-invoice', $data);
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Faktur_Pajak');

        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
        $drawing->setName('Logo');
        $drawing->setPath(public_path('/backend/img/Logo_CPL.jpg'));
        $drawing->setHeight(50);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($sheet);
        $sheet->getColumnDimension('A')->setAutoSize(false)->setWidth(8);

        $items = $this->getItems($this->id, $this->startDate, $this->endDate);

        $range = 4 + $items->count();
        $rangeStr = strval($range);
        $rangeTab = 'I'.$rangeStr;

        $header = 'A4:I4';
        $sheet->getStyle($header)->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle($header)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($header)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('ffddb5');

        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $title = 'A1:I2';
        $sheet->getStyle($title)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2:I2')->getFont()->setBold(false)->setSize(12);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ];

        $rangeTot = 'F5:F'.$rangeStr;
        $sheet->getStyle($rangeTot)->getNumberFormat()->setFormatCode('#,##0');

        $sheet->getStyle('D5:D'.$rangeStr)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_XLSX15);
        $sheet->getStyle('H5:H'.$rangeStr)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_XLSX15);

        $rangeTable = 'A4:'.$rangeTab;
        $sheet->getStyle($rangeTable)->applyFromArray($styleArray);

        $rangeIsiTable = 'A5:'.$rangeTab;
        $sheet->getStyle($rangeIsiTable)->getFont()->setSize(12);

    }

    protected function getItems($id, $startDate, $endDate)
    {
        $baseQuery = SalesOrder::query()
            ->join('customer', 'customer.id', 'so.id_customer')
            ->select('so.id as id', 'so.*', 'customer.nama as customer_name');

        if($id) {
            $baseQuery->where('so.id', $id);
        } else {
            $baseQuery->whereBetween('tgl_so', [$startDate, $endDate]);
        }

        return $baseQuery->orderBy('so.id')->get();
    }
}
