<?php

namespace App\Http\Controllers;

use App\Exports\FakturPajakExport;
use App\Imports\FakturPajakImport;
use App\Models\DetilSO;
use App\Models\Gudang;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class TaxController extends Controller
{
    public function index(Request $request) {
        $id = $request->id;
        $startDate = $request->tglAwal;
        $endDate = $request->tglAkhir;

        if($startDate == NULL) {
            $startDate = Carbon::today()->subDays(7)->startOfDay();
        } else {
            $startDate = Carbon::parse($startDate)->format('Y-m-d');
        }

        if($endDate == NULL) {
            $endDate   = Carbon::today()->endOfDay();
        } else {
            $endDate = Carbon::parse($endDate)->format('Y-m-d');
        }

        $baseQuery = SalesOrder::query()
            ->join('customer', 'customer.id', 'so.id_customer')
            ->select('so.id as id', 'so.*', 'customer.nama as customer_name');

        if($id) {
            $baseQuery->where('so.id', $id);
        } else {
            $baseQuery->whereBetween('tgl_so', [$startDate, $endDate]);
        }

        
        $items = $baseQuery->orderBy('so.id')->get();

        $data = [
            'items' => $items,
            'id' => $id,
            'startDate' => Carbon::parse($startDate)->format('d-m-Y'),
            'endDate' => Carbon::parse($endDate)->format('d-m-Y')
        ];

        return view('pages.tax.index', $data);
    }

    public function edit(Request $request, $id) {
        $item = SalesOrder::query()
            ->where('id', $id)
            ->first();
            
        $gudang = Gudang::where('tipe', 'BIASA')->get();
        
        $data = [
            'item' => $item,
            'gudang' => $gudang,
        ];

        return view('pages.tax.edit', $data);
    }

    public function update(Request $request, $id) {
        $uniqueNumber = SalesOrder::where('tax_number', $request->tax_number)
            ->where('id', '!=', $id)
            ->exists();

        if ($uniqueNumber) {
            return redirect()->back()->withErrors(['tax_number' => 'Nomor Pajak sudah digunakan. Silakan gunakan nomor pajak yang berbeda.'])->withInput();
        }

        $item = SalesOrder::query()
            ->where('id', $id)
            ->first();

        if($item) {
            $item->tax_number = $request->tax_number;
            $item->save();
        }
        
        return redirect()->route('tax');
    }

    public function indexPrint(Request $request) {
        $startDate = $request->tglAwal;
        $endDate = $request->tglAkhir;

        if($startDate == NULL) {
            $startDate = Carbon::today()->subDays(14)->startOfDay();
        } else {
            $startDate = Carbon::parse($startDate)->format('Y-m-d');
        }

        if($endDate == NULL) {
            $endDate   = Carbon::today()->endOfDay();
        } else {
            $endDate = Carbon::parse($endDate)->format('Y-m-d');
        }
        
        $items = SalesOrder::query()
            ->join('customer', 'customer.id', 'so.id_customer')
            ->select('so.id as id', 'so.*', 'customer.nama as customer_name')
            ->whereBetween('tgl_so', [$startDate, $endDate])
            ->whereNotNull('tax_number')
            ->orderBy('so.tax_number')
            ->get();

        $data = [
            'items' => $items,
            'startDate' => Carbon::parse($startDate)->format('d-m-Y'),
            'endDate' => Carbon::parse($endDate)->format('d-m-Y')
        ];

        return view('pages.tax.index-print', $data);
    }

    public function print(Request $request) {
        $data = [
            'awal' => $request->kodeAwal,
            'akhir' => $request->kodeAkhir,
        ];

        return redirect()->route('tax-print-all', ['awal' => $request->kodeAwal, 'akhir' => $request->kodeAkhir]);
    }

    public function printAll($awal, $akhir) {
        set_time_limit(600);

        $items = SalesOrder::query()
            ->leftJoin('customer', 'customer.id', 'so.id_customer')
            ->leftJoin('users', 'users.id', 'so.id_user')
            ->select('so.id as id', 'so.*', 'customer.nama as customer_name', 'customer.alamat as customer_address', 'users.name as user_name')
            ->whereBetween('so.tax_number', [$awal, $akhir])
            ->whereNotNull('tax_number')
            ->orderBy('so.tax_number')
            ->get();

        foreach($items as $i) {
            $item = SalesOrder::where('id', $i->id)->get();
            $detil = DetilSO::select('id_barang', 'diskon')
                    ->selectRaw('avg(harga) as harga, sum(qty) as qty, sum(diskonRp) as diskonRp')
                    ->where('id_so', $item->first()->id)
                    ->groupBy('id_barang', 'diskon')
                    ->get();
            $tabel = ceil($detil->count() / 12);

            if($tabel > 1) {
                for($j = 1; $j < $tabel; $j++) {
                    $newItem = collect([
                        'id' => $item->first()->id.'Z',
                        'tgl_so' => $item->first()->tgl_so,
                        'tgl_kirim' => $item->first()->tgl_kirim,
                        'total' => $item->first()->total,
                        'diskon' => $item->first()->diskon,
                        'kategori' => $item->first()->kategori,
                        'tempo' => $item->first()->tempo,
                        'id_customer' => $item->first()->id_customer,
                        'id_sales' => $item->first()->id_sales,
                        'id_user' => $item->first()->id_user,
                    ]);

                    $items->push($newItem);
                }
            }
        }

        $items = $items->sortBy(function ($product, $key) {
                    return $product['tax_number'].$product['id'];
                });
        $items = $items->values();

        $today = Carbon::now()->isoFormat('dddd, D MMM Y');
        $waktu = Carbon::now();
        $waktu = Carbon::parse($waktu)->format('H:i:s');

        $data = [
            'items' => $items,
            'today' => $today,
            'waktu' => $waktu,
            'awal' => $awal,
            'akhir' => $akhir
        ];

        return view('pages.tax.print', $data);
    }

    public function excel(Request $request) {
        $tanggal = Carbon::now()->toDateString();
        $tglFile = Carbon::parse($tanggal)->format('d-M');

        $id = $request->number;
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        if($startDate == NULL) {
            $startDate = Carbon::today()->subDays(14)->startOfDay();
        } else {
            $startDate = Carbon::parse($startDate)->format('Y-m-d');
        }

        if($endDate == NULL) {
            $endDate   = Carbon::today()->endOfDay();
        } else {
            $endDate = Carbon::parse($endDate)->format('Y-m-d');
        }

        return Excel::download(new FakturPajakExport($id, $startDate, $endDate), 'Template-Import-Faktur-Pajak.xlsx');
    }

    public function import(Request $request) {
        try {
            $request->validate([
                'file' => 'required|mimes:xls,xlsx'
            ]);

            Excel::import(new FakturPajakImport, $request->file('file'));

            return back()->with('success', 'Import berhasil');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
