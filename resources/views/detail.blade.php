<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $keluhan->keluhan }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container py-5">
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali</a>
    <hr>

     <div class="card shadow-sm">
       <div class="card body">
            <h5 class="card-title mt-3">{{ $keluhan->keluhan }}</h5>
            <p class="text-muted">{{ $keluhan->created_at->format('d-F-Y')}}</p>
            <p class="text-muted">Pelapor: {{ $keluhan->pelapor }}</p>
            <hr>
            <p class="card-text">{{ $keluhan->why }}</p>

       </div>
     </div>
    </div>
    <center>
        <form action="{{ route('keluhan.destroy', $keluhan)  }}" method="POST">
         @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger" onclick="return confirm('Keluhan Sudah Diatasi?')">Akhiri Keluhan</button>
       </form>
    </center>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>