<?php

namespace App\Http\Controllers;

use App\Models\CollegeAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminCollegeController extends Controller
{
    public function index()
    {
        try {
            // withCount builds a raw subquery and bypasses the Schema guard in
            // CollegeAdmin::students(). Only use it when the column is confirmed present.
            $columnExists = \Illuminate\Support\Facades\Schema::hasTable('campus_students')
                && \Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id');

            if ($columnExists) {
                $colleges = CollegeAdmin::withCount('students')->latest()->paginate(20);
            } else {
                // Column missing — load without count, set students_count = 0 on each
                $colleges = CollegeAdmin::latest()->paginate(20);
                $colleges->getCollection()->transform(function ($c) {
                    $c->students_count = 0;
                    return $c;
                });
                Log::warning('AdminCollegeController@index: college_admin_id column missing on campus_students — run php artisan migrate');
            }
        } catch (\Throwable $e) {
            Log::warning('AdminCollegeController@index: ' . $e->getMessage());
            // Last-resort fallback — still return a valid paginator so the view renders
            try {
                $colleges = CollegeAdmin::latest()->paginate(20);
                $colleges->getCollection()->transform(function ($c) {
                    $c->students_count = 0;
                    return $c;
                });
            } catch (\Throwable $e2) {
                $colleges = new \Illuminate\Pagination\LengthAwarePaginator(collect(), 0, 20);
            }
        }
        return view('admin.colleges.index', compact('colleges'));
    }

    public function create()
    {
        return view('admin.colleges.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'college_name'   => 'required|string|max:255',
            'email'          => 'required|email|unique:college_admins,email',
            'password'       => 'required|min:6',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:500',
            'website'        => 'nullable|url|max:255',
            'domain'         => 'nullable|string|max:100',
            'status'         => 'required|in:pending,active,inactive',
        ]);

        try {
            CollegeAdmin::create([
                'college_name'   => $request->college_name,
                'email'          => strtolower($request->email),
                'password'       => Hash::make($request->password),
                'contact_person' => $request->contact_person,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'website'        => $request->website,
                'domain'         => $request->domain ? strtolower($request->domain) : null,
                'status'         => $request->status,
                'notes'          => $request->notes,
            ]);
        } catch (\Throwable $e) {
            return back()->with('error', 'Could not create college: ' . $e->getMessage());
        }

        return redirect()->route('admin.colleges.index')
            ->with('success', 'College account created successfully.');
    }

    public function edit(CollegeAdmin $college)
    {
        return view('admin.colleges.edit', compact('college'));
    }

    public function update(Request $request, CollegeAdmin $college)
    {
        $request->validate([
            'college_name'   => 'required|string|max:255',
            'email'          => 'required|email|unique:college_admins,email,' . $college->id,
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'status'         => 'required|in:pending,active,inactive',
        ]);

        try {
            $college->update($request->only('college_name', 'email', 'contact_person', 'phone', 'address', 'website', 'domain', 'status', 'notes'));

            if ($request->filled('password')) {
                $request->validate(['password' => 'min:6']);
                $college->update(['password' => Hash::make($request->password)]);
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.colleges.index')
            ->with('success', 'College updated.');
    }

    public function destroy(CollegeAdmin $college)
    {
        try {
            $college->delete();
        } catch (\Throwable $e) {
            return back()->with('error', 'Delete failed: ' . $e->getMessage());
        }
        return back()->with('success', 'College account deleted.');
    }

    public function toggleStatus(CollegeAdmin $college)
    {
        try {
            $college->update(['status' => $college->isActive() ? 'inactive' : 'active']);
        } catch (\Throwable $e) {
            return back()->with('error', 'Status update failed: ' . $e->getMessage());
        }
        return back()->with('success', 'College status updated.');
    }
}
