@extends('layouts.admin')

@push('addon-style')
    <link href="{{ url('backend/vendor/datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-0">
            <h1 class="h3 mb-0 text-gray-800 menu-title">Detail Faktur Pajak</h1>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="card show">
                        <div class="card-body">
                            <form action="{{ route('tax-update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="container so-update-container text-dark">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group row">
                                                <label for="tanggal" class="col-2 form-control-sm text-bold text-right mt-1">Tanggal SO</label>
                                                <span class="col-form-label text-bold">:</span>
                                                <div class="col-2">
                                                    <input type="text" readonly class="form-control-plaintext col-form-label-sm text-bold text-dark" value="{{ \Carbon\Carbon::parse($item->tgl_so)->format('d-M-y') }}" >
                                                </div>
                                            </div>
                                        </div> 
                                        <div class="col" style="margin-left: -500px">
                                            <div class="form-group row">
                                                <label for="tanggal" class="col-4 form-control-sm text-bold text-right mt-1">Nama Customer</label>
                                                <span class="col-form-label text-bold">:</span>
                                                <div class="col-7">
                                                    <input type="text" readonly class="form-control-plaintext col-form-label-sm text-bold text-dark" value="{{ $item->customer->nama }}" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group row customer-detail">
                                                <label for="kode" class="col-2 form-control-sm text-bold text-right mt-1">Nomor SO</label>
                                                <span class="col-form-label text-bold">:</span>
                                                <div class="col-2">
                                                    <input type="text" readonly class="form-control-plaintext col-form-label-sm text-bold text-dark" value="{{ $item->id }}" >
                                                </div>
                                            </div>
                                        </div> 
                                        <div class="col" style="margin-left: -500px">
                                            <div class="form-group row customer-detail">
                                                <label for="tanggal" class="col-4 form-control-sm text-bold text-right mt-1">Nama Sales</label>
                                                <span class="col-form-label text-bold">:</span>
                                                <div class="col-4">
                                                    <input type="text" readonly class="form-control-plaintext col-form-label-sm text-bold text-dark" value="{{ $item->sales->nama }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group row customer-detail">
                                                <label for="tanggal" class="col-2 form-control-sm text-bold text-right mt-2">Nomor Pajak</label>
                                                <span class="col-form-label text-bold mt-1">:</span>
                                                <div class="col-2">
                                                    <input type="text" tabindex="1" name="tax_number" id="taxNumber" class="form-control form-control-sm mt-2 text-dark" value="{{ $item->tax_number }}" required autofocus>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col" style="margin-left: -500px">
                                            <div class="form-group row customer-detail">
                                                <label for="tanggal" class="col-4 form-control-sm text-bold text-right mt-1">Jatuh Tempo</label>
                                                <span class="col-form-label text-bold">:</span>
                                                <div class="col-4">
                                                <input type="text" readonly class="form-control-plaintext col-form-label-sm text-bold text-dark" value="{{ \Carbon\Carbon::parse($item->tgl_so)->add($item->tempo, 'days')->format('d-M-y') }}" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <table class="table table-sm table-bordered table-striped table-responsive-sm table-hover mt-2" id="tablePO">
                                    <thead class="text-center text-bold text-dark">
                                        <td style="width: 30px">No</td>
                                        <td style="width: 80px">Kode</td>
                                        <td>Nama Barang</td>
                                        <td style="width: 50px">Qty</td>
                                        @if((Auth::user()->roles == 'ADMIN') || (Auth::user()->roles == 'SUPER'))
                                            @foreach($gudang as $g)
                                                <td style="width: 50px">{{ substr($g->nama, 0, 3) }}</td>
                                            @endforeach
                                        @endif
                                        <td>Harga</td>
                                        <td>Jumlah</td>
                                        <td style="width: 100px">Diskon(%)</td>
                                        <td style="width: 110px">Diskon(Rp)</td>
                                        <td style="width: 120px">Netto (Rp)</td>
                                    </thead>
                                    <tbody>
                                        @php 
                                        $i = 1; $subtotal = 0;
                                        $itemsDetail = \App\Models\DetilSO::with(['barang'])
                                                    ->select('id_barang', 'diskon')
                                                    ->selectRaw('avg(harga) as harga, sum(qty) as qty, sum(diskonRp) as diskonRp')
                                                    ->where('id_so', $item->id)
                                                    ->groupBy('id_barang', 'diskon')
                                                    ->get();
                                        @endphp
                                        @foreach($itemsDetail as $itemDet)
                                            <tr class="text-dark">
                                                <td align="center">{{ $i }}</td>
                                                <td align="center">{{ $itemDet->id_barang }} </td>
                                                <td>{{ $itemDet->barang->nama }}</td>
                                                <td align="right">{{ $itemDet->qty }}</td>
                                                @if((Auth::user()->roles == 'ADMIN') || (Auth::user()->roles == 'SUPER'))
                                                    @foreach($gudang as $g)
                                                    @php
                                                        $itemGud = \App\Models\DetilSO::where('id_so', $item->id)
                                                                ->where('id_barang', $itemDet->id_barang)
                                                                ->where('id_gudang', $g->id)->get();
                                                    @endphp
                                                    @if($itemGud->count() != 0)
                                                        <td align="right">{{ $itemGud[0]->qty }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                    @endforeach
                                                @endif
                                                <td align="right">
                                                    {{ number_format($itemDet->harga, 0, "", ".") }}
                                                </td>
                                                <td align="right">
                                                    {{number_format(($itemDet->qty * $itemDet->harga), 0, "", ".")}}
                                                </td>
                                                <td align="right">{{ $itemDet->diskon }}</td>
                                                @php 
                                                    $diskon = 100;
                                                    $itemDet->diskon = str_replace(",", ".", $itemDet->diskon);
                                                    $arrDiskon = explode("+", $itemDet->diskon);
                                                    for($j = 0; $j < sizeof($arrDiskon); $j++) {
                                                        $diskon -= ($arrDiskon[$j] * $diskon) / 100;
                                                    } 
                                                    $diskon = number_format((($diskon - 100) * -1), 2, ",", "");
                                                @endphp
                                                <td align="right">
                                                    {{ number_format($itemDet->diskonRp, 0, "", ".") }}
                                                </td>
                                                <td align="right">
                                                    {{ number_format(($itemDet->qty * $itemDet->harga) - $itemDet->diskonRp, 0, "", ".") }}
                                                </td>
                                                @php $subtotal += ($itemDet->qty * $itemDet->harga) - $itemDet->diskonRp; @endphp
                                                </tr>
                                            @php $i++; @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="form-group row justify-content-end subtotal-so">
                                    <label for="totalNotPPN" class="col-2 col-form-label text-bold text-right text-dark">Sub Total</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2 mr-1">
                                        <input type="text" name="totalNotPPN" id="totalNotPPN" readonly class="form-control-plaintext col-form-label-sm text-bold text-danger text-right" value="{{ number_format($subtotal, 0, "", ".") }}" />
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end total-so">
                                    <label for="totalNotPPN" class="col-2 col-form-label text-bold text-right text-dark">Diskon Faktur</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2 mr-1">
                                        <input type="text" name="diskonFaktur" id="diskonFaktur" readonly class="form-control-plaintext col-form-label-sm text-bold text-danger text-right" value="{{ number_format($item->diskon, 0, "", ".") }}" />
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end total-so">
                                    <label for="totalNotPPN" class="col-2 col-form-label text-bold text-right text-dark">Total Sebelum PPN</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2 mr-1">
                                        <input type="text" name="totalNotPPN" id="totalNotPPN" readonly class="form-control-plaintext col-form-label-sm text-bold text-danger text-right" value="{{ number_format($subtotal - $item->diskon, 0, "", ".") }}" />
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end total-so">
                                    <label for="ppn" class="col-1 col-form-label text-bold text-right text-dark">PPN</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2 mr-1">
                                        <input type="text" name="ppn" id="ppn" readonly class="form-control-plaintext col-form-label-sm text-bold text-danger text-right" value="0" />
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end grandtotal-so">
                                    <label for="grandtotal" class="col-2 col-form-label text-bold text-right text-dark">Total Tagihan</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2 mr-1">
                                        <input type="text" name="grandtotal" id="grandtotal" readonly class="form-control-plaintext text-bold text-secondary text-lg text-right" value="{{number_format($subtotal - $item->diskon, 0, "", ".")}}" />
                                    </div>
                                </div>
                                <hr>
                                <div class="form-row justify-content-center">
                                    <div class="col-2">
                                        <button type="submit" class="btn btn-success btn-block text-bold">Submit</>
                                    </div>
                                    <div class="col-2">
                                        <a href="{{ url()->previous() }}" class="btn btn-outline-primary btn-block text-bold">Kembali</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('addon-script')
<script src="{{ url('backend/vendor/datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script type="text/javascript">
    $.fn.datepicker.dates['id'] = {
        days:["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"],
        daysShort:["Mgu","Sen","Sel","Rab","Kam","Jum","Sab"],
        daysMin:["Min","Sen","Sel","Rab","Kam","Jum","Sab"],
        months:["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"],
        monthsShort:["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Ags","Sep","Okt","Nov","Des"],
        today:"Hari Ini",
        clear:"Kosongkan"
    };

    $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true,
        language: 'id',
    });

    const tglAwal = document.getElementById('tglAwal');
    const tglAkhir = document.getElementById('tglAkhir');

    tglAwal.addEventListener("keyup", formatTanggal);
    tglAkhir.addEventListener("keyup", formatTanggal);

    function formatTanggal(e) {
        var value = e.target.value.replaceAll("-","");
        var arrValue = value.split("", 3);
        var kode = arrValue.join("");

        if(value.length > 2 && value.length <= 4) 
            value = value.slice(0,2) + "-" + value.slice(2);
        else if(value.length > 4 && value.length <= 8)
            value = value.slice(0,2) + "-" + value.slice(2,4) + "-" + value.slice(4);
        
        if(e.target.id == 'tglAwal')
            tglAwal.value = value;
        else
            tglAkhir.value = value;
    }

    $(function() {
        $("[autofocus]").on("focus", function() {
            if (this.setSelectionRange) {
                var len = this.value.length * 2;
                this.setSelectionRange(len, len);
            } else {
                this.value = this.value;
            }
            this.scrollTop = 999999;
        }).focus();
    });
</script>
@endpush