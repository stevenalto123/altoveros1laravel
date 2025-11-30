<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function loadAllUsers()
    {
        $all_users = User::all();
        return view('index-page', compact('all_users'));
    }

    public function loadAddUserForm()
    {
        return view('Create-page');
    }

    public function AddUser(Request $request)
    {
        $request->validate([
            'full_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[A-Za-zÀ-ÿ\s\'-]+$/', 
                function ($attribute, $value, $fail) {
                    if (str_word_count($value) < 2) {
                        $fail('Please enter both first and last name.');
                    }
                }
            ],
            'email' => 'required|email|unique:users|max:255',
            'phone_number' => 'required|numeric',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:50',
            'password' => 'required|confirmed|min:4|max:8',
        ]);

        try {
            User::create([
                'name' => $request->full_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'course' => $request->course,
                'year_level' => $request->year_level,
                'password' => Hash::make($request->password),
            ]);

            return redirect('/users')->with('success', 'User Added Successfully');
        } catch (\Exception $e) {
            return redirect('/add/user')->with('fail', $e->getMessage());
        }
    }

    public function loadEditForm($id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect('/users')->with('fail', 'User not found');
        }
        return view('Edit-page', compact('user'));
    }

    public function EditUser(Request $request)
    {
        $request->validate([
            'full_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[A-Za-zÀ-ÿ\s\'-]+$/',
                function ($attribute, $value, $fail) {
                    if (str_word_count($value) < 2) {
                        $fail('Please enter both first and last name.');
                    }
                }
            ],
            'email' => 'required|email|unique:users,email,' . $request->user_id . '|max:255',
            'phone_number' => 'required|numeric',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:50',
            'password' => 'nullable|confirmed|min:4|max:8', 
        ]);

        try {
            $data = [
                'name' => $request->full_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'course' => $request->course,
                'year_level' => $request->year_level,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            User::where('id', $request->user_id)->update($data);

            return redirect('/users')->with('success', 'User Updated Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('fail', $e->getMessage());
        }
    }

    public function deleteUser($id)
    {
        try {
            User::where('id', $id)->delete();
            return redirect('/users')->with('success', 'User Deleted Successfully');
        } catch (\Exception $e) {
            return redirect('/users')->with('fail', $e->getMessage());
        }
    }
}
