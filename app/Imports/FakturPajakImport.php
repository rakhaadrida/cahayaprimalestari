<?php

namespace App\Imports;

use App\Models\SalesOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FakturPajakImport implements ToCollection, WithHeadingRow
{
    public function headingRow(): int
    {
        return 4;
    }

    public function collection(Collection $rows)
    {
        $rows = $rows->filter(function ($row) {
            return !empty($row['nomor_pajak']);
        });

        $duplicates = collect();

        foreach ($rows as $row) {
            $taxNumber = trim($row['nomor_pajak']);
            $OrderNumber = trim($row['nomor_faktur']);

            $exists = SalesOrder::where('tax_number', $taxNumber)
                ->where('id', '!=', $OrderNumber)
                ->exists();

            if ($exists) {
                $duplicates->push($taxNumber);
            }
        }

        if ($duplicates->isNotEmpty()) {
            throw new \Exception(
                'Import dibatalkan. Nomor pajak berikut sudah digunakan oleh faktur lain: ' .
                $duplicates->unique()->implode(', ')
            );
        }

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                SalesOrder::where('id', $row['nomor_faktur'])
                    ->update([
                        'tax_number' => trim($row['nomor_pajak'])
                    ]);
            }
        });
    }
}
