<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        return view('admin.activity.index', [
            'activities' => Activity::with('user:id,name')->latest('id')->paginate(30),
        ]);
    }
}
