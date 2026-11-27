<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class NotifikasiController extends Controller {
    public function index() {
        $notifications=auth()->user()->notifications()->latest()->paginate(20);
        return view('notifikasi.index',compact('notifications'));
    }
    public function baca(Request $request,string $id) {
        $notifikasi=$request->user()->notifications()->whereKey($id)->firstOrFail();
        $notifikasi->markAsRead();
        $url=$notifikasi->data['url']??'/';
        // Batasi link pada path internal dan cegah open redirect.
        if(!is_string($url)||!str_starts_with($url,'/')||str_starts_with($url,'//')) $url='/';
        return redirect($url);
    }
}
