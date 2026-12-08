<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Store;
use App\Models\StoreConcept;

use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $stores = Store::query()

            ->with('concept')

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
                                'code',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhere(
                                'city',
                                'like',
                                "%{$search}%"
                            );

                        }
                    );

                }
            )

            ->orderBy('name')

            ->paginate(10)

            ->withQueryString();


        return view(
            'admin.stores.index',
            compact('stores')
        );
    }


    public function create()
    {
        $concepts = StoreConcept::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view(
            'admin.stores.create',
            compact('concepts')
        );
    }


    public function store(Request $request)
    {
        $data = $request->validate([

            'store_concept_id' => [
                'required',
                'exists:store_concepts,id'
            ],

            'code' => [
                'required',
                'max:50',
                'unique:stores,code'
            ],

            'name' => [
                'required',
                'max:255'
            ],

            'city' => [
                'nullable',
                'max:100'
            ],

            'address' => [
                'nullable'
            ],

            'phone' => [
                'nullable',
                'max:30'
            ],

        ]);


        $data['is_active'] =
            $request->boolean('is_active');


        Store::create($data);


        return redirect()
            ->route('admin.stores.index')
            ->with(
                'success',
                'Outlet berhasil ditambahkan.'
            );
    }


    public function edit(Store $store)
    {
        $concepts = StoreConcept::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view(
            'admin.stores.edit',
            compact(
                'store',
                'concepts'
            )
        );
    }


    public function update(
        Request $request,
        Store $store
    ) {

        $data = $request->validate([

            'store_concept_id' => [
                'required',
                'exists:store_concepts,id'
            ],

            'code' => [
                'required',
                'max:50',
                'unique:stores,code,'
                    .$store->id
            ],

            'name' => [
                'required',
                'max:255'
            ],

            'city' => [
                'nullable',
                'max:100'
            ],

            'address' => [
                'nullable'
            ],

            'phone' => [
                'nullable',
                'max:30'
            ],

        ]);


        $data['is_active'] =
            $request->boolean('is_active');


        $store->update($data);


        return redirect()
            ->route('admin.stores.index')
            ->with(
                'success',
                'Outlet berhasil diperbarui.'
            );
    }


    public function destroy(Store $store)
    {
        if ($store->users()->exists()) {

            return back()->with(
                'error',
                'Outlet masih digunakan oleh user.'
            );
        }


        $store->delete();


        return back()->with(
            'success',
            'Outlet berhasil dihapus.'
        );
    }
}
