@php use Carbon\Carbon; @endphp
<x-app-layout title="Show {{$task->title}}">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Tasks</h3>
                    <p class="text-subtitle text-muted">Handle Employee Show Task {{$task->title}}</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{route('dashboard')}}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{route('tasks.index')}}">Tasks</a>
                            </li>

                            <li aria-current="page" class="breadcrumb-item active">
                                Tasks {{$task->title}}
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
                    <div class="mb-2">
                        <label for="" class="fw-bold">Title</label>
                        <p>{{$task->title}}</p>
                    </div>
                    <div class="mb-2">
                        <label for="" class="fw-bold">Assigned</label>
                        <p>{{$task->employee->fullname}}</p>
                    </div>
                    <div class="mb-2">
                        <label for="" class="fw-bold">Due Date</label>
                        <p>{{Carbon::parse($task->due_date)->format('d F Y')}}</p>
                    </div>

                    <div class="mb-2">
                        <label for="" class="fw-bold">Status</label>
                        <p>
                            <span @class([
                                'badge text-capitalize rounded-pill',
                                'bg-success' => $task->status == 'done',
                                'bg-warning' => $task->status == 'pending',
                            ])>
                                {{ucfirst($task->status)}}
                            </span>
                        </p>
                    </div>
                    <div class="mb-2">
                        <label for="" class="fw-bold">Description</label>
                        <p>{{$task->description}}</p>
                    </div>
                    <hr class="mt-3 mb-2">
                    <a href="{{route('tasks.index')}}" class="btn btn-outline-danger rounded-pill">Back to list</a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
