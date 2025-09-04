@extends('layouts.default')

@section('content')
    <div class="card shadow-sm" style="max-width: 500px">
        <form method="POST" action="" class="p-3">
            <div class="mb-3">
                <input type="text" name="title" class="form-control">
            </div>
            <div class="mb-3">
                <input type="datetime-local" name="deadline" class="form-control">
            </div>
            <div class="mb-3">
                <textarea class="form-control" name="description" rows="3"></textarea>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>
@endsection