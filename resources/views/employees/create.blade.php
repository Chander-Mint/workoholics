@extends('layouts/blankLayout')

@section('title', 'Blank layout - Layouts')

@section('content')
    <style>
        body {
            /* Set background image URL and other background properties */
            background-image: url('assets/img/pages/feedback/1.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;


        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
            /* Adjust margin based on your design */
        }

        .logo-container img {
            max-width: 100%;
            height: auto;

        }
    </style>

    <h4 class="p-4">Employees Form</h4>
    <div class="logo-container">
        <img src="{{ asset('assets/img/pages/login/logo.png') }}" alt="Logo">
    </div>
    <div class="row center-container">
        <div class="col-md-6">
            <div class="card mb-4">

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            <ul>
                                <li>Success! {{ session('success') }}</li>
                            </ul>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="post" action="{{ route('employees.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Name</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                            class="bx bx-user"></i></span>
                                    <input type="text" class="form-control" id="basic-icon-default-fullname"
                                        placeholder="John Doe" aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2" name="name"
                                        value="{{ old('name') }}" />
                                </div>
                                @error('name')
                                    <p class='text-danger inputerror'>{{ $message }} </p>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-icon-default-company">Company</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i
                                            class="bx bx-buildings"></i></span>

                                    <select class="form-control" name="company">
                                        <option disabled selected>--Select Option--</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->name }}">
                                                {{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('company')
                                    <p class='text-danger inputerror'>{{ $message }} </p>
                                @enderror
                            </div>

                        </div>


                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Address</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i
                                            class="bx bx-building"></i></span>
                                    <textarea id="basic-icon-default-message" class="form-control" placeholder="H # 1 Street 123"
                                        aria-label="Hi, Do you have a moment to talk Joe?" aria-describedby="basic-icon-default-message2" name="address">{{ old('address') }}</textarea>
                                </div>
                                @error('address')
                                    <p class='text-danger inputerror'>{{ $message }} </p>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="formFile" class="form-label">Aadhaar Card Front</label>
                            <input class="form-control" type="file" id="formFile" name="aadhaar" required>
                        </div>
                        <div class="mb-3">
                            <label for="formFile" class="form-label">Aadhaar Card Back</label>
                            <input class="form-control" type="file" id="formFile" name="aadhaar_back" required>
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">Send</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
