<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keluhan Internal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="text-center text-danger">ADA KELUHAN!</h1>
    <br>
    <table class="table">
  <thead class="table-warning">
    <tr>
      <th scope="col">No</th>
      <th scope="col">Pelapor</th>
      <th scope="col">Keluhan</th>
      <th scope="col">Isi Keluhan</th>
      <th scope="col">Tanggapapan</th>
    </tr>
  </thead>
  @php
    $no = 1;
  @endphp
  @foreach ($data as $item)
  <tbody class="table-danger">
    <tr>
      <th>{{ $no++ }}</th>
      <td>{{ $item->pelapor }}</td>
      <td>{{ $item->keluhan }}</td>
      <td>{{ $item->why }}</td>
      <td>
        <a href="{{ route('keluhan.edit', $item->id) }}" class="btn btn-warning">Tanggapi</a>
      </td>
    </tr>
  </tbody>
  @endforeach
</table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>