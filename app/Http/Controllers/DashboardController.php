<?php

namespace App\Http\Controllers;

use App\Models\DosenModel;
use App\Models\MatakuliahModel;
use App\Models\RuanganModel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $dosenCount = DosenModel::count();
        $matakuliahCount = MatakuliahModel::count();
        $ruanganCount = RuanganModel::count();

        return view('dashboard', compact('dosenCount', 'matakuliahCount', 'ruanganCount'));
    }
}
