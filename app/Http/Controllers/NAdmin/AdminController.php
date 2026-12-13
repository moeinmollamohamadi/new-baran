<?php

namespace App\Http\Controllers\NAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Kavoshgaran\Validators\Mobile;

class AdminController extends Controller
{
    public function update(Admin $admin, Request $request)
    {
        $request->validate([

            'Name' => 'required|string|min:3|max:200',
            'Lname' => 'required|string|min:3|max:200',
            'Mobile' => 'required|mobile',
        ]);

        $data = $request->only([
            'Name', 'Lname',
        ]);

        $data['Mobile'] = Mobile::refactor($request->Mobile);

        $admin->update($data);

        User::query()->updateOrCreate(
            [
                'mobile' => $data['Mobile'],
            ],
            [
                'name' => $data['Name'] . ' ' . $data['Lname'],
            ]
        );

        return redirect()->route('nAdmin.admins');
    }

    public function store(Request $request)
    {
        $request->validate([

            'Name' => 'required|string|min:3|max:200',
            'Lname' => 'required|string|min:3|max:200',
            'Mobile' => 'required|mobile',
        ]);

        $data = $request->only([
            'Name', 'Lname',
        ]);

        $data['Mobile'] = Mobile::refactor($request->Mobile);

        $admin = Admin::create($data);

        User::query()->updateOrCreate(
            [
                'mobile' => $data['Mobile'],
            ],
            [
                'name' => $data['Name'] . ' ' . $data['Lname'],
            ]
        );

        return redirect()->route('nAdmin.admins');
    }
}
