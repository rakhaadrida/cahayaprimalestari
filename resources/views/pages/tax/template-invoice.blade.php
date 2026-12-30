<html>
  <body>
    <center>
      <h2 class="text-bold text-dark">Template Import Faktur Pajak</h2>
      <h2></h2>
    </center>
    <br>
    <table class="table table-sm table-bordered table-cetak">
      <thead class="text-center text-dark text-bold" style="background-color: lightgreen">
        <tr>
          <th>No</th>
          <th>Nomor Faktur</th>
          <th>Nomor Pajak</th>
          <th>Tanggal Faktur</th>
          <th>Customer</th>
          <th>Total</th>
          <th>Kategori</th>
          <th>Tempo</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $key => $item)
          @php
            $invoice_date = \App\Utilities\Helper::getReceivableDate($item->tgl_so);
            $temp = \App\Utilities\Helper::getReceivableTempo($item->tgl_so, $item->tempo);
            $tempo = \App\Utilities\Helper::getReceivableDate($temp);
          @endphp
          <tr class="text-dark">
            <td align="center">{{ ++$key }}</td>
            <td align="center">{{ $item->id }}</td>
            <td align="center">{{ $item->tax_number }}</td>
            <td align="center">{{ $begin->diffInDays($invoice_date) }}</td>
            <td>{{ $item->customer_name }}</td>
            <td align="right">{{ $item->total }}</td>
            <td align="center">{{ $item->kategori }}</td>
            <td align="center">{{ $begin->diffInDays($tempo) }}</td>
            <td align="center">{{ $item->status }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <br>
  </body>
</html>
