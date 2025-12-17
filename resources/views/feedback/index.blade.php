@extends('layouts/contentNavbarLayout')

@section('title', 'Tables - Feedback Tables')

@section('content')


<!-- Bordered Table -->
<div class="card">
  <h5 class="card-header">FeedBack List</h5>
  <div class="card-body">
    <div class="table-responsive text-nowrap">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Name</th>
            <th>Company</th>
            <th>Message</th>

          </tr>
        </thead>
        <tbody>
          @foreach($feedbacks as $feedback)
          <tr>
            <td><i class="bx bxl-angular bx-sm text-danger me-3"></i> <span class="fw-medium">{{$feedback->name}}</span>
            </td>
            <td>{{$feedback->company}}</td>

            <td>{{$feedback->message}}</td>

          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
<!--/ Bordered Table -->



@endsection