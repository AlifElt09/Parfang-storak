<?php

namespace App\Http\Controllers;

use App\Models\parfum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class parfumcontroller extends Controller
{
    public function index()
    {
        $columns = array_values(array_filter([
            'id',
            Schema::hasColumn('parfums', 'name') ? 'name' : null,
            Schema::hasColumn('parfums', 'brand') ? 'brand' : null,
            Schema::hasColumn('parfums', 'category') ? 'category' : null,
            Schema::hasColumn('parfums', 'price') ? 'price' : null,
            Schema::hasColumn('parfums', 'stock') ? 'stock' : null,
            Schema::hasColumn('parfums', 'description') ? 'description' : null,
            Schema::hasColumn('parfums', 'image_source') ? 'image_source' : null,
            Schema::hasColumn('parfums', 'image_path') ? 'image_path' : null,
            Schema::hasColumn('parfums', 'image_url') ? 'image_url' : null,
            Schema::hasColumn('parfums', 'link') ? 'link' : null,
            'created_at',
            'updated_at',
        ]));

        return view('parfums.index', [
            'parfums' => parfum::query()->select($columns)->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('parfums.create');
    }

    public function store(Request $request)
    {
        $rules = [];

        if (Schema::hasColumn('parfums', 'name')) {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        if (Schema::hasColumn('parfums', 'brand')) {
            $rules['brand'] = ['required', 'string', 'max:255'];
        }

        if (Schema::hasColumn('parfums', 'category')) {
            $rules['category'] = ['required', 'string', 'max:100'];
        }

        if (Schema::hasColumn('parfums', 'price')) {
            $rules['price'] = ['required', 'numeric', 'min:0'];
        }

        if (Schema::hasColumn('parfums', 'stock')) {
            $rules['stock'] = ['required', 'integer', 'min:0'];
        }

        if (Schema::hasColumn('parfums', 'description')) {
            $rules['description'] = ['nullable', 'string'];
        }

        if (Schema::hasColumn('parfums', 'image_source')) {
            $rules['image_source'] = ['nullable', 'in:upload,link'];
        }

        if (Schema::hasColumn('parfums', 'image_path')) {
            $rules['image'] = ['nullable', 'image', 'max:2048'];
        }

        if (Schema::hasColumn('parfums', 'image_url')) {
            $rules['image_url'] = ['nullable', 'url', 'max:255'];
        }

        if (Schema::hasColumn('parfums', 'link')) {
            $rules['link'] = ['nullable', 'url', 'max:255'];
        }

        $data = $request->validate($rules);

        if (Schema::hasColumn('parfums', 'image_path') && Schema::hasColumn('parfums', 'image_url')) {
            $source = $request->input('image_source', 'upload');

            if ($source === 'upload' && $request->hasFile('image')) {
                $data['image_path'] = $request->file('image')->store('parfums', 'public');
                $data['image_url'] = null;
            }

            if ($source === 'link' && !empty($data['image_url'])) {
                $data['image_path'] = null;
            }

            if (Schema::hasColumn('parfums', 'image_source')) {
                $data['image_source'] = $source;
            }
        }

        parfum::create($data);

        return redirect()->route('parfums.index');
    }

    public function edit(parfum $parfum)
    {
        return view('parfums.edit', compact('parfum'));
    }

    public function update(Request $request, parfum $parfum)
    {
        $rules = [];

        if (Schema::hasColumn('parfums', 'name')) {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        if (Schema::hasColumn('parfums', 'brand')) {
            $rules['brand'] = ['required', 'string', 'max:255'];
        }

        if (Schema::hasColumn('parfums', 'category')) {
            $rules['category'] = ['required', 'string', 'max:100'];
        }

        if (Schema::hasColumn('parfums', 'price')) {
            $rules['price'] = ['required', 'numeric', 'min:0'];
        }

        if (Schema::hasColumn('parfums', 'stock')) {
            $rules['stock'] = ['required', 'integer', 'min:0'];
        }

        if (Schema::hasColumn('parfums', 'description')) {
            $rules['description'] = ['nullable', 'string'];
        }

        if (Schema::hasColumn('parfums', 'image_source')) {
            $rules['image_source'] = ['nullable', 'in:upload,link'];
        }

        if (Schema::hasColumn('parfums', 'image_path')) {
            $rules['image'] = ['nullable', 'image', 'max:2048'];
        }

        if (Schema::hasColumn('parfums', 'image_url')) {
            $rules['image_url'] = ['nullable', 'url', 'max:255'];
        }

        if (Schema::hasColumn('parfums', 'link')) {
            $rules['link'] = ['nullable', 'url', 'max:255'];
        }

        $data = $request->validate($rules);

        if (Schema::hasColumn('parfums', 'image_path') && Schema::hasColumn('parfums', 'image_url')) {
            $source = $request->input('image_source', $parfum->image_source ?? 'upload');

            if ($source === 'upload' && $request->hasFile('image')) {
                if ($parfum->image_path) {
                    Storage::disk('public')->delete($parfum->image_path);
                }

                $data['image_path'] = $request->file('image')->store('parfums', 'public');
                $data['image_url'] = null;
            }

            if ($source === 'link') {
                if ($parfum->image_path) {
                    Storage::disk('public')->delete($parfum->image_path);
                }

                $data['image_path'] = null;
            }

            if (Schema::hasColumn('parfums', 'image_source')) {
                $data['image_source'] = $source;
            }
        }

        $parfum->update($data);

        return redirect()->route('parfums.index');
    }

    public function destroy(parfum $parfum)
    {
        if (Schema::hasColumn('parfums', 'image_path') && $parfum->image_path) {
            Storage::disk('public')->delete($parfum->image_path);
        }

        $parfum->delete();

        return redirect()->route('parfums.index');
    }
}
