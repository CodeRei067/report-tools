<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporkan Keluhan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      padding-top: 40px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-4px);
    }

    .card-title {
      font-weight: 600;
      color: #333;
    }

    .card-text {
      color: #555;
    }

    .card-link {
      color: #ffc107;
      font-weight: 500;
      text-decoration: none;
    }

    .card-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h1 class="text-center mb-5 text-warning">
     Laporan Terkini
  </h1>
<div class="container">

   <a href="{{ route('keluhan.create') }}" class="btn btn-danger">Ajukan Keluhan</a>
   <br>
   <br>
  <div class="row g-4">
    @foreach ($keluhan as $item)
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">{{ $item->keluhan }}</h5>
            <h6 class="card-subtitle mb-2 text-danger">ADA KELUHAN!!</h6>
            <p class="card-text">{{ $item->why }}</p>
            <a href="{{ route('keluhan.detail', $item->id) }}" class="card-link btn btn-danger text-white" class="">Selengkapnya</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <br>

  {{ $keluhan->links('pagination::bootstrap-5') }}

</div>
 <br>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
