<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrewDivision;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CrewDivisionController extends Controller
{
    public function index()
    {
        $divisions = CrewDivision::query()
            ->withCount('users')
            ->orderBy('name')
            ->paginate(10);


        return view(
            'admin.crew-divisions.index',
            compact('divisions')
        );
    }


    public function create()
    {
        return view(
            'admin.crew-divisions.create'
        );
    }


    public function store(Request $request)
    {
        $data = $request->validate([

            'code' => [
                'required',
                'string',
                'max:50',
                'unique:crew_divisions,code',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

        ]);


        $data['is_active'] =
            $request->boolean('is_active');


        CrewDivision::create($data);


        return redirect()
            ->route(
                'admin.crew-divisions.index'
            )
            ->with(
                'success',
                'Crew Division berhasil ditambahkan.'
            );
    }


    public function edit(
        CrewDivision $crewDivision
    ) {

        return view(
            'admin.crew-divisions.edit',
            compact('crewDivision')
        );
    }


    public function update(
        Request $request,
        CrewDivision $crewDivision
    ) {

        $data = $request->validate([

            'code' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'crew_divisions',
                    'code'
                )->ignore(
                    $crewDivision->id
                ),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

        ]);


        $data['is_active'] =
            $request->boolean(
                'is_active'
            );


        $crewDivision->update($data);


        return redirect()
            ->route(
                'admin.crew-divisions.index'
            )
            ->with(
                'success',
                'Crew Division berhasil diperbarui.'
            );
    }


    public function destroy(
        CrewDivision $crewDivision
    ) {

        if ($crewDivision->users()->exists()) {

            return back()->with(
                'error',
                'Division tidak dapat dihapus karena masih digunakan oleh user.'
            );
        }


        if (
            $crewDivision
                ->sopAudiences()
                ->exists()
        ) {

            return back()->with(
                'error',
                'Division masih digunakan oleh SOP.'
            );
        }


        $crewDivision->delete();


        return redirect()
            ->route(
                'admin.crew-divisions.index'
            )
            ->with(
                'success',
                'Crew Division berhasil dihapus.'
            );
    }
}
