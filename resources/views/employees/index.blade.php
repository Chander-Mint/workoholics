@extends('layouts/contentNavbarLayout')

@section('title', 'Tables - Employees Tables')

@section('content')

    <div class="card">
        <h5 class="card-header">Employees List</h5>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Address</th>
                            <th>Aadhar</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td><i class="bx bxl-angular bx-sm text-danger me-3"></i> <span
                                        class="fw-medium">{{ $employee->name }}</span>
                                </td>
                                <td>{{ $employee->company }}</td>

                                <td>{{ $employee->address }}</td>
                                <td> <img src="{{ asset($employee->aadhaar) }}" alt="Aadhar Image" style="max-width: 100px;">
                                    <img src="{{ asset($employee->aadhaar_back) }}" alt="Aadhar Image"
                                        style="max-width: 100px;">
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--/ Bordered Table -->



@endsection
