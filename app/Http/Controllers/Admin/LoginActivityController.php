<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginActivityController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = in_array($request->input('per_page'), [10, 25, 50, 100]) ? $request->input('per_page') : 25;
        $activities = LoginActivity::with('user:id,name,email')
            ->latest('created_at')
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->user_id))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->paginate($perPage)
            ->withQueryString();

        $users = User::select('id', 'name')->orderBy('name')->get();

        return view('admin.login-activities.index', compact('activities', 'users'));
    }
}
