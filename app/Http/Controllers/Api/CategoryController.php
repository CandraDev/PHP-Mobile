<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $posts = Category::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $posts,
            'message' => 'List posts',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }


        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name, '-');
        $category->description = $request->description;

        $category->save();

        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Category created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $category = Category::find($id);

        if (! $category) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 404);
        };

        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Show Category Detail',
        ], 200);
    }




    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\JsonResponse
     */

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }


        $category = Category::find($id);

        if (! $category) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 404);
        };


        $category->name = $request->name;
        $category->slug = Str::slug($request->name, '-');
        $category->description = $request->description;

        $category->save();


        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Category updated successfully.',
        ], 200);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Data not Found', 404]);
        };

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data deleted',
        ], 204);
    }
}
