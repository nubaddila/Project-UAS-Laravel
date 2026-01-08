<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CategoryController extends Controller
{
    public function index()
    {
        $baseUrl = 'http://localhost:8000';
        $categories = [];
        $response = Http::get($baseUrl . '/api/categories');

        if ($response->successful()) {
            $body = $response->json();
            if (isset($body['data']) && is_array($body['data'])) {
                $categories = $body['data'];
            }
        }

        return view('home.index', [
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        return view('home.create');
    }

    public function store(Request $request)
    {
        $baseUrl = 'http://localhost:8000';

        $request->validate([
            'id' => ['required', 'regex:/^\S+$/'],
            'name' => ['required'],
            'description' => ['required'],
        ]);

        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ];

        $response = Http::post($baseUrl . '/api/categories', $payload);

        if ($response->successful()) {
            $body = $response->json();
            $message = isset($body['message']) ? $body['message'] : 'Category created successfully';

            return redirect()->route('home.index')->with('success', $message);
        }

        return back()->withInput()->with('error', 'Gagal membuat category');
    }

    /**
     * Tambahkan fungsi destroy di bawah ini
     */
    public function destroy($id)
    {
        $baseUrl = 'http://localhost:8000';

        // Mengirim permintaan DELETE ke API
        $response = Http::delete($baseUrl . '/api/categories/' . $id);

        if ($response->successful()) {
            $body = $response->json();
            $message = isset($body['message']) ? $body['message'] : 'Category deleted successfully';
            
            return redirect()->route('home.index')->with('success', $message);
        }

        return redirect()->route('home.index')->with('error', 'Gagal menghapus kategori melalui API');
    }
}