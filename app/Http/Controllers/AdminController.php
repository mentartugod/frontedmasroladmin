<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function users(Request $request)
{
    $url = env('URL_SERVER_API') . '/users';

    if ($request->has('name') || $request->has('email')) {
        $url = env('URL_SERVER_API') . '/admin/users/search?' . http_build_query([
            'name' => $request->name,
            'email' => $request->email
        ]);
    }

    $response = Http::get($url);
    $users = $response->successful() ? $response->json() : [];

    return view('admin.users', compact('users'));
}

public function delete($id)
{
    Http::delete(env('URL_SERVER_API') . '/admin/users/' . $id);

    return redirect()->route('admin.users');
}
}
