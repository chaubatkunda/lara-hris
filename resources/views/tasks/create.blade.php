<x-app-layout title="Create Task">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Tasks</h3>
                    <p class="text-subtitle text-muted">
                        Create a new task
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                            <li aria-current="page" class="breadcrumb-item active">
                                <a href="{{route('tasks.index')}}">Tasks</a>
                            </li>
                            <li aria-current="page" class="breadcrumb-item active">
                                Create
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>


        <!-- validations start -->
        <section id="input-validation">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <form action="{{route('tasks.store')}}" method="post" autocomplete="off">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="valid-state">Title</label>
                                                <input
                                                    class="form-control @error('title') is-invalid @enderror"
                                                    name="title" id="valid-state"
                                                    placeholder="Title"
                                                    type="text" value="{{old('title') ?? ''}}">
                                                @error('title')
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="valid-state">Due Date</label>
                                                <input
                                                    class="form-control date @error('due_date') is-invalid @enderror"
                                                    name="due_date" id="valid-state"
                                                    placeholder="Due Date"
                                                    type="date" value="{{old('due_date') ?? ''}}">
                                                @error('due_date')
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="invalid-state">Assigned</label>

                                                <select name="employee" id="employee"
                                                        class="form-control @error('employee') is-invalid @enderror">
                                                    <option value="">Select Employee</option>
                                                    @foreach ($employees as $emp)
                                                        <option
                                                            value="{{ $emp->id }}" @selected(old('employee') == $emp->id)>
                                                            {{ $emp->fullname }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('employee')
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="valid-state">Description</label>
                                                <textarea
                                                    class="form-control @error('description') is-invalid @enderror"
                                                    name="description" id="valid-state"
                                                    placeholder="Description"
                                                >{{old('description') ?? ''}}</textarea>
                                                @error('description')
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="invalid-state">Status</label>

                                                <select name="status" id="status"
                                                        class="form-control @error('status') is-invalid @enderror">
                                                    <option value="">Select Status</option>
                                                    @foreach ($status as $item)
                                                        <option
                                                            value="{{ $item->value }}" @selected(old('status') == $item->value)>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('status')
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <button type="submit"
                                                        class="btn btn-primary rounded-pill bg-gradient">
                                                    Create Task
                                                </button>
                                                <a href="{{route('tasks.index')}}"
                                                   class="btn btn-outline-danger rounded-pill bg-gradient">Back
                                                    to list</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- validations end -->

    </div>
    @push('scripts')
        <script>
            let dateTime = flatpickr('.date', {
                dateFormat: "Y-m-d",
                enableTime: false,
                noCalendar: false,
                time_24hr: false,
            })
        </script>
    @endpush
</x-app-layout>
