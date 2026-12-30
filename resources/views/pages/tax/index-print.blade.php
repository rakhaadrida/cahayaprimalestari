@extends('layouts.admin')

@push('addon-style')
    <link href="{{ url('backend/vendor/datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
    <link href="{{ url('backend/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-0">
        <h1 class="h3 mb-0 text-gray-800 menu-title">Cetak Faktur Pajak</h1>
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
                        <form action="">
                            @csrf
                            <div class="container so-container">
                                <div class="form-group row">
                                    <label for="kode" class="col-2 col-form-label text-bold text-right">Tanggal Faktur</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2">
                                        <input type="text" class="form-control datepicker form-control-sm text-bold mt-1" name="tglAwal" id="tglAwal" value="{{ $startDate }}" autocomplete="off">
                                    </div>
                                    <label for="tanggal" class="col-auto col-form-label text-bold ">s/d</label>
                                    <div class="col-2">
                                        <input type="text" class="form-control datepicker form-control-sm text-bold mt-1" name="tglAkhir" id="tglAkhir" value="{{ $endDate }}" autocomplete="off">
                                    </div>
                                    <div class="col-1 mt-1" style="margin-left: -10px">
                                        <button type="submit" formaction="{{ route('tax-index-print') }}" formmethod="GET" id="btn-cari" class="btn btn-primary btn-sm btn-block text-bold">Cari</button>
                                    </div>
                                </div> 
                                <div class="form-group row">
                                    <label for="kode" class="col-2 col-form-label text-bold text-right">Nomor Faktur</label>
                                    <span class="col-form-label text-bold">:</span>
                                    <div class="col-2">
                                        <input type="text" tabindex="1" class="form-control form-control-sm mt-1 kodeAwal" name="kodeAwal" id="kodeAwal" placeholder="Kode Awal" data-toogle="tooltip" data-placement="top" title="Kolom ini harus diisi" autofocus>
                                    </div>
                                    <label for="tanggal" class="col-auto col-form-label text-bold ">s/d</label>
                                    <div class="col-2">
                                        <input type="text" tabindex="2" class="form-control form-control-sm mt-1 kodeAkhir" name="kodeAkhir" id="kodeAkhir" placeholder="Kode Akhir" data-toogle="tooltip" data-placement="top" title="Kolom ini harus diisi">
                                    </div>
                                    <div class="col-1 mt-1" style="margin-left: -10px">
                                        <button type="submit" tabindex="3" id="btnCetak" class="btn btn-success btn-sm btn-block text-bold btnCetak" onclick="return checkRequired(event)" >Cetak</button>
                                    </div>
                                </div> 
                            </div>
                            <hr>
                            <table class="table table-sm table-bordered table-striped table-responsive-sm table-hover" id="dataTable" width="100%" cellspacing="0">
                                <thead class="text-center text-bold text-dark">
                                    <th style="width: 20px" class="align-middle">No</th>
                                    <th style="width: 70px" class="align-middle">Nomor Faktur</th>
                                    <th style="width: 70px" class="align-middle">Nomor Pajak</th>
                                    <th style="width: 80px" class="align-middle">Tgl Faktur</th>
                                    <th class="align-middle">Customer</th>
                                    <th style="width: 80px" class="align-middle">Total</th>
                                    <th style="width: 80px" class="align-middle">Kategori</th>
                                    <th class="align-middle">Tempo</th>
                                    <th style="width: 100px" class="align-middle">Status</th>
                                </thead>
                                <tbody>
                                    @php $i=1; $tab = 3; @endphp
                                    @forelse ($items as $item)
                                        <tr class="text-dark">
                                            <td align="center" class="align-middle">{{ $i }}</td>
                                            <td class="text-center"><a href="{{ route('tax-edit', $item->id) }}" class="btn btn-link btn-sm text-bold">{{ $item->id }}</a></td>
                                            <td class="text-center align-middle">{{ $item->tax_number }}</td>
                                            <td class="text-center align-middle">{{ \Carbon\Carbon::parse($item->tgl_so)->format('d-M-y')  }}</td>
                                            <td class="align-middle">{{ $item->customer_name }}</td>
                                            <td class="text-right align-middle">{{ number_format($item->total, 0, "", ",") }}</td>
                                            <td class="text-center align-middle">{{ $item->kategori }}</td>
                                            <td class="text-center align-middle">{{ $item->tempo }} Hari</td>
                                            <td class="text-center align-middle">{{ $item->status }}</td>
                                        </tr>
                                        @php $i++; @endphp
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-bold text-dark h4 py-2">Tidak Ada Data Transaksi pada Tanggal Ini</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
    <script src="{{ url('backend/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('backend/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('backend/js/demo/datatables-demo.js') }}"></script>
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

        $('#dataTable').dataTable({
            "pageLength": 50
        });

        const id = document.getElementById('id');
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

        function checkRequired(e) {
            if((kodeAwal.value == '') || (kodeAkhir.value == '')) {
                $(kodeAwal).tooltip('show');
                $(kodeAkhir).tooltip('show');
                return false;
            } else {
                document.getElementById('btnCetak').formMethod = "POST";
                document.getElementById('btnCetak').formAction = "{{ route('tax-print') }}";
            }
        }

        /** Autocomplete Input Text **/
        $(function() {
            var numbers = [];
            @foreach($items as $i)
                numbers.push('{{ $i->tax_number }}');
            @endforeach
                
            function split(val) {
                return val.split(/,\s*/);
            }

            function extractLast(term) {
                return split(term).pop();
            }

            /*-- Autocomplete Input Kode SO --*/
            $(kodeAwal).on("keydown", function(event) {
                if(event.keyCode === $.ui.keyCode.TAB && $(this).autocomplete("instance").menu.active) {
                    event.preventDefault();
                }
            })
            .autocomplete({
                minLength: 0,
                source: function(request, response) {
                    // delegate back to autocomplete, but extract the last term
                    response($.ui.autocomplete.filter(numbers, extractLast(request.term)));
                },
                focus: function() {
                    // prevent value inserted on focus
                    return false;
                },
                select: function(event, ui) {
                    var terms = split(this.value);
                    // remove the current input
                    terms.pop();
                    // add the selected item
                    terms.push(ui.item.value);
                    // add placeholder to get the comma-and-space at the end
                    terms.push("");
                    this.value = terms.join("");
                    return false;
                }
            });

            $(kodeAkhir).on("keydown", function(event) {
                if(event.keyCode === $.ui.keyCode.TAB && $(this).autocomplete("instance").menu.active) {
                    event.preventDefault();
                }
            })
            .autocomplete({
                minLength: 0,
                source: function(request, response) {
                    // delegate back to autocomplete, but extract the last term
                    response($.ui.autocomplete.filter(numbers, extractLast(request.term)));
                },
                focus: function() {
                    // prevent value inserted on focus
                    return false;
                },
                select: function(event, ui) {
                    var terms = split(this.value);
                    // remove the current input
                    terms.pop();
                    // add the selected item
                    terms.push(ui.item.value);
                    // add placeholder to get the comma-and-space at the end
                    terms.push("");
                    this.value = terms.join("");
                    return false;
                }
            });
        });
    </script>
@endpush