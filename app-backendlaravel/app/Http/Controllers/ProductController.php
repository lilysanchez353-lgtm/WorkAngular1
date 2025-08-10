<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// CRUD DE Producto
class ProductController extends Controller
{
    public function read()
    {
        try {
            $allProducts = Product::all(); // SELECT * FROM products
        } catch (QueryException $error) {
            return response('Something went wrong!', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $error) {
            return response($error->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response($allProducts, Response::HTTP_OK);
    }

    public function readActive() {
        try {
            $activeProducts = Product::where('status', 1)->get(); // SELECT * FROM products WHERE status = 1
        } catch (QueryException $error) {
            return response('Something went wrong!', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $error) {
            return response($error->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response($activeProducts, Response::HTTP_OK);
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required'
        ]);

        try {
            $product = new Product($request->all());
            $product->save();
        } catch (QueryException $error) {
            return response('Something went wrong!', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $error) {
            return response($error->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response($product, Response::HTTP_OK);
    }

    public function update($productId, Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required'
        ]);

        try {
            // $product = Product::where('id', $productId)->get();
            // $product = Product::find($productId);
            $product = Product::findOrFail($productId);
            $product->update($request->all());
        } catch (QueryException $error) {
            return response('Something went wrong!', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $error) {
            return response($error->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response($product, Response::HTTP_OK);
    }

    public function patch($productId, Request $request)
    {
        $request->validate([
            'status' => 'required'
        ]);

        try {
            // $product = Task::where('id', $taskId)->get();
            // $product = Task::find($taskId);
            $product = Product::findOrFail($productId);
            $product->status = $request->status;
            $product->update();
        } catch (QueryException $error) {
            return response('Something went wrong!', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $error) {
            return response($error->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response($product, Response::HTTP_OK);
    }

    public function delete($productId)
    {
        try {
            // $product = Product::where('id', $productId)->get();
            // $product = Product::find($productId);
            $product = product::findOrFail($productId);
            $product->delete();
        } catch (QueryException $error) {
            return response('Something went wrong!', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $error) {
            return response($error->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response('product Deleted!', Response::HTTP_OK);
    }
}