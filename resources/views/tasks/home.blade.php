<x-app-layout title="Tasks">
    @push('styles')
        <link href="{{asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}"
              rel="stylesheet">
        <link href="{{asset('assets/compiled/css/table-datatable-jquery.css')}}" rel="stylesheet">
    @endpush
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Tasks</h3>
                    <p class="text-subtitle text-muted">Handle Employee Tasks</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{route('dashboard')}}">Dashboard</a>
                            </li>
                            <li aria-current="page" class="breadcrumb-item active">
                                Tasks
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>


        <!-- Basic Tables start -->
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <x-alert-message :status="session('status')"/>
                    <div class="d-flex mb-3">
                        <a href="{{route('tasks.create')}}" class="btn btn-primary rounded-pill ms-auto">New Task</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>Employee</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Option</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($tasks as $task)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$task->title}}</td>
                                    <td>{{$task->employee->fullname}}</td>
                                    <td>{{$task->due_date}}</td>
                                    <td>
                                        <span @class([
                                            'badge text-capitalize rounded-pill bg-gradient',
                                            'bg-success' => $task->status === 'done',
                                            'bg-warning' => $task->status === 'pending',
                                            'bg-info' => $task->status === 'in_progress',
                                        ])>
                                            {{$task->status}}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{route('tasks.show', $task->id)}}"
                                               class="btn btn-info btn-sm rounded-pill">
                                                <i class="bi bi-eye-fill text-white"></i>
                                            </a>
                                            @if($task->status === 'pending')
                                                <form action="{{route('tasks.done', $task->id)}}" method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                            class="btn btn-primary btn-sm rounded-pill">
                                                        <i class="bi bi-check2-circle"></i>
                                                    </button>
                                                </form>

                                            @else
                                                <form action="{{route('tasks.pending', $task->id)}}" method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                            class="btn btn-warning btn-sm rounded-pill">
                                                        <i class="bi bi-pause"></i>
                                                    </button>
                                                </form>

                                            @endif
                                            <a href="{{route('tasks.edit', $task->id)}}"
                                               class="btn btn-warning btn-sm rounded-pill">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{route('tasks.destroy', $task->id)}}" method="post">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm rounded-pill">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No tasks found</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </section>
        <!-- Basic Tables end -->

    </div>
    @push('scripts')
        <script src="{{asset('assets/extensions/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/static/js/pages/datatables.js')}}"></script>
    @endpush
</x-app-layout>
