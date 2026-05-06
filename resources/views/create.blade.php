<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajukan Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
  <form action="{{ route('keluhan.store') }}" method="POST">
    @csrf
     <h2 class="text-center">Laporkan Keluhan</h2>

  <div class="mb-3">
    <label class="form-label">Keluhan</label>
    <input type="text" class="form-control" id="keluhan" name="keluhan" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Keluhan Anda</label>
    <input type="text" class="form-control" id="why" name="why" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Pelapor</label>
    <input type="text" class="form-control" id="pelapor" name="pelapor" required>
  </div>

  <button type="submit" class="btn btn-danger">Lapor!</button>

 </form>
 <a href="{{ url('/') }}" class="btn btn-success">Batal</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>