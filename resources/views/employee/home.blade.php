<x-app-layout title="Employee">
    @push('styles')
        <link href="{{asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}"
              rel="stylesheet">
        <link href="{{asset('assets/compiled/css/table-datatable-jquery.css')}}" rel="stylesheet">
    @endpush
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Employees</h3>
                    <p class="text-subtitle text-muted">Handle Employees</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{route('dashboard')}}">Dashboard</a>
                            </li>
                            <li aria-current="page" class="breadcrumb-item active">
                                Employees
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
                        <a href="{{route('employees.create')}}" class="btn btn-primary rounded-pill ms-auto">
                            New Employee
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Fullname</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Status</th>
                                <th>Option</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($employees as $employee)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$employee->fullname}}</td>
                                    <td>{{$employee->email}}</td>
                                    <td>{{$employee->phone_number}}</td>
                                    <td>
                                        <span @class([
                                            'badge text-capitalize rounded-pill bg-gradient',
                                            'bg-success' => $employee->status === 'active',
                                            'bg-danger' => $employee->status === 'inactive',
                                        ])>
                                            {{$employee->status}}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="#" class="btn btn-info btn-sm rounded-pill">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            @if($employee->status == 'active')
                                                <form action="{{route('employees.inactive', $employee->id)}}"
                                                      method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                            class="btn btn-warning btn-sm rounded-pill">
                                                        <i class="bi bi-pause"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{route('employees.active', $employee->id)}}"
                                                      method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                            class="btn btn-success btn-sm rounded-pill">
                                                        <i class="bi bi-check2-circle"></i>

                                                    </button>
                                                </form>
                                            @endif
                                            <a href="#" class="btn btn-warning btn-sm rounded-pill">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{route('employees.destroy', $employee->id)}}"
                                                  method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm rounded-pill">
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
