<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;

use App\Models\User;
use App\Models\Store;
use App\Models\CrewDivision;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()

            ->with([
                'store.concept',
                'crewDivision',
            ])

            ->when(
                $request->search,
                function ($query, $search) {

                    $query->where(
                        function ($q) use ($search) {

                            $q->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhere(
                                'employee_code',
                                'like',
                                "%{$search}%"
                            );

                        }
                    );

                }
            )

            ->latest()

            ->paginate(10)

            ->withQueryString();


        return view(
            'admin.users.index',
            compact('users')
        );
    }


    public function create()
    {
        $stores = Store::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        $divisions = CrewDivision::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view(
            'admin.users.create',
            compact(
                'stores',
                'divisions'
            )
        );
    }


    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();


        if ($data['role'] === 'admin') {

            $data['store_id'] = null;

            $data['crew_division_id'] = null;
        }


        $data['is_active'] =
            $request->boolean('is_active');


        User::create($data);


        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'User berhasil ditambahkan.'
            );
    }


    public function show(User $user)
    {
        $user->load([
            'store.concept',
            'crewDivision',
        ]);


        return view(
            'admin.users.show',
            compact('user')
        );
    }


    public function edit(User $user)
    {
        $stores = Store::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        $divisions = CrewDivision::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view(
            'admin.users.edit',
            compact(
                'user',
                'stores',
                'divisions'
            )
        );
    }


    public function update(
        UpdateUserRequest $request,
        User $user
    ) {

        $data = $request->validated();


        if ($data['role'] === 'admin') {

            $data['store_id'] = null;

            $data['crew_division_id'] = null;
        }


        if (
            !isset($data['password'])
            ||
            empty($data['password'])
        ) {
            unset($data['password']);
        }


        $data['is_active'] =
            $request->boolean('is_active');


        $user->update($data);


        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'User berhasil diperbarui.'
            );
    }


    public function destroy(User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | TIDAK BOLEH HAPUS DIRI SENDIRI
        |--------------------------------------------------------------------------
        */

        if ($user->id === auth()->id()) {

            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | OPTIONAL PROTECTION
        |--------------------------------------------------------------------------
        |
        | Sisakan minimal satu admin.
        |
        */

        if ($user->isAdmin()) {

            $adminCount = User::query()
                ->where(
                    'role',
                    'admin'
                )
                ->count();


            if ($adminCount <= 1) {

                return back()->with(
                    'error',
                    'Minimal harus tersedia satu akun Admin.'
                );
            }
        }


        $user->delete();


        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'User berhasil dihapus.'
            );
    }
}
