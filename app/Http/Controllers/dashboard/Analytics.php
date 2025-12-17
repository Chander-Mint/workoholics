<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\FeedBack;
use Illuminate\Http\Request;

class Analytics extends Controller
{
  public function index()
  {
    $employees=Employee::all();
    $feedback=FeedBack::all();
    return view('content.dashboard.dashboards-analytics',compact('employees','feedback'));
  }
}
