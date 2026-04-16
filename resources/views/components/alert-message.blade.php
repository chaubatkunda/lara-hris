@props([
    'status',
])
@if(session('status'))
    <div class="mb-4">
        <div class="alert alert-success">
            {{session('status')}}
        </div>
    </div>
@endif
