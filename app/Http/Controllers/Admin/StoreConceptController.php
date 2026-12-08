<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreConcept;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreConceptController extends Controller
{
    public function index()
    {
        $concepts = StoreConcept::query()
            ->withCount('stores')
            ->orderBy('name')
            ->paginate(10);


        return view(
            'admin.store-concepts.index',
            compact('concepts')
        );
    }


    public function create()
    {
        return view(
            'admin.store-concepts.create'
        );
    }


    public function store(Request $request)
    {
        $data = $request->validate([

            'code' => [
                'required',
                'string',
                'max:50',
                'unique:store_concepts,code',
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


        StoreConcept::create($data);


        return redirect()
            ->route(
                'admin.store-concepts.index'
            )
            ->with(
                'success',
                'Store Concept berhasil ditambahkan.'
            );
    }


    public function edit(
        StoreConcept $storeConcept
    ) {

        return view(
            'admin.store-concepts.edit',
            compact('storeConcept')
        );
    }


    public function update(
        Request $request,
        StoreConcept $storeConcept
    ) {

        $data = $request->validate([

            'code' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'store_concepts',
                    'code'
                )->ignore(
                    $storeConcept->id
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


        $storeConcept->update($data);


        return redirect()
            ->route(
                'admin.store-concepts.index'
            )
            ->with(
                'success',
                'Store Concept berhasil diperbarui.'
            );
    }


    public function destroy(
        StoreConcept $storeConcept
    ) {

        if ($storeConcept->stores()->exists()) {

            return back()->with(
                'error',
                'Store Concept tidak dapat dihapus karena masih digunakan oleh outlet.'
            );
        }


        if ($storeConcept->sopAudiences()->exists()) {

            return back()->with(
                'error',
                'Store Concept masih digunakan oleh SOP.'
            );
        }


        $storeConcept->delete();


        return redirect()
            ->route(
                'admin.store-concepts.index'
            )
            ->with(
                'success',
                'Store Concept berhasil dihapus.'
            );
    }
}
