<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Todo App Interaktif</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<style>
body {
    background: linear-gradient(135deg, #0a1e3f, #1d3b70);
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    padding: 2rem;
    color: #f1faee;
}
.todo-card {
    position: relative;
    transition: all 0.4s ease;
    border-radius: 1.5rem;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    margin-bottom: 1rem;
    background: rgba(10,30,63,0.85);
}
.todo-card:hover {transform: scale(1.02);}
.done-text h5, .done-text p {text-decoration: line-through; color:#a8dadc; opacity: 0.7;}
.done-animate {box-shadow:0 0 15px rgba(0,255,128,0.7); border:2px solid #00ff91;}
.undone-animate {box-shadow:0 0 15px rgba(255,255,0,0.5); border:2px solid #ffee00;}

.status-label {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    font-size: 0.8rem;
    border-radius: 10px;
    margin-top: 0.3rem;
}
.status-selesai {background-color: #00c896; color: #fff;}
.status-belum {background-color: #ffc107; color: #000;}

.pencil-icon {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 1.5rem;
    color: #90e0ef;
    opacity: 0.8;
}
.animate-check {
    animation: pop 0.4s ease;
}
@keyframes pop {
    0% {transform: scale(0.8); opacity: 0.5;}
    100% {transform: scale(1); opacity: 1;}
}
</style>
</head>
<body>

<h1 class="text-center">📝 My Todo List</h1>

@if(session('success'))
<div class="alert alert-success text-center">{{ session('success') }}</div>
@endif

<div class="text-center mb-3">
    <a href="{{ route('todos.create') }}" class="btn btn-primary btn-lg"><i class="bi bi-plus-circle"></i> Tambah Todo</a>
</div>

<div class="text-center mb-4">
    <a href="{{ route('todos.index', ['filter'=>'all']) }}" class="btn btn-sm {{ $filter=='all'?'btn-primary':'btn-outline-light' }}">All</a>
    <a href="{{ route('todos.index', ['filter'=>'done']) }}" class="btn btn-sm {{ $filter=='done'?'btn-primary':'btn-outline-info' }}">Done</a>
    <a href="{{ route('todos.index', ['filter'=>'undone']) }}" class="btn btn-sm {{ $filter=='undone'?'btn-primary':'btn-outline-warning' }}">Undone</a>
</div>

<div class="container">
    <div class="row">
        @forelse($todos as $todo)
        <div class="col-md-6 col-lg-4">
            <div class="todo-card {{ $todo->done ? 'done-animate' : 'undone-animate' }}">
                <i class="bi bi-pencil pencil-icon"></i>
                <div class="{{ $todo->done ? 'done-text' : '' }}">
                    <h5>{{ $todo->title }}</h5>
                    @if($todo->description)<p>{{ $todo->description }}</p>@endif
                </div>

                @if($filter == 'all')
                    @if($todo->done)
                        <span class="status-label status-selesai">Selesai ✅</span>
                    @else
                        <span class="status-label status-belum">Belum Selesai ⏳</span>
                    @endif
                @endif

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <form action="{{ route('todos.toggle', $todo->id) }}" method="POST" class="toggle-form">@csrf
                        <button type="submit" class="btn btn-sm btn-outline-info toggle-btn">
                            <i class="bi {{ $todo->done?'bi-arrow-counterclockwise':'bi-check2' }}"></i>
                        </button>
                    </form>
                    <form action="{{ route('todos.delete', $todo->id) }}" method="POST">@csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                @if($filter=='done') Belum ada todo yang selesai ✅
                @elseif($filter=='undone') Belum ada todo yang belum selesai ⏳
                @else Belum ada todo, ayo buat sekarang! 🎉
                @endif
            </div>
        </div>
        @endforelse
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', ()=>{
    document.querySelectorAll('.toggle-btn').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            btn.classList.add('animate-check');
            setTimeout(()=>btn.classList.remove('animate-check'), 400);
        });
    });
});
</script>

</body>
</html>
