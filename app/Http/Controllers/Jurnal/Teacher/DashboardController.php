<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('jurnal.teacher.dashboard');
    }
}
