<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Todo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg,#0a1e3f,#1d3b70);
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color:#f1faee;
}
.card-form {
    background: rgba(10,30,63,0.85);
    border-radius: 2rem;
    padding: 2rem;
    max-width: 500px;
    width:100%;
}
</style>
</head>
<body>
<div class="card-form">
    <h1 class="text-center text-info">Tambah Todo</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('todos.store') }}" method="POST">@csrf
        <div class="mb-3">
            <label for="title" class="form-label">Judul Todo</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Keterangan</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-info w-100 mb-2"><i class="bi bi-check2-circle"></i> Simpan</button>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary w-100"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
    </form>
</div>
</body>
</html>
