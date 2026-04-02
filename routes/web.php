<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// ================= LOGIN =================
Route::get('/', function () {
    return view('login');
});

Route::post('/login', function(Request $r){

    $user = DB::table('petugas')
        ->where('username',$r->username)
        ->first();

    if($user && Hash::check($r->password, $user->password)){

        session([
            'login'=>true,
            'id'=>$user->id,
            'nama'=>$user->nama,
            'level'=>$user->level
        ]);

        if($user->level == 'admin'){
            return redirect('/admin');
        }elseif($user->level == 'petugas'){
            return redirect('/petugas');
        }else{
            return redirect('/user');
        }
    }

    return back()->with('error','Login gagal');
});

// ================= REGISTER =================
Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function(Request $r){

    $level = $r->level;
    $kodeAdmin = "ADMIN123";

    if($level == 'admin'){
        if($r->kode != $kodeAdmin){
            return back()->with('error','Kode admin salah!');
        }
    }

    DB::table('petugas')->insert([
        'nik'=>$r->nik,
        'nama'=>$r->nama,
        'username'=>$r->username,
        'password'=>Hash::make($r->password),
        'telp'=>$r->telp,
        'level'=>$level
    ]);

    return redirect('/')->with('success','Berhasil daftar');
});

// ================= LOGOUT =================
Route::get('/logout', function(){
    session()->flush();
    return redirect('/');
});

// ================= DASHBOARD =================

// USER
Route::get('/user', function(){

    $data = DB::table('pengaduan')
        ->where('petugas_id', session('id'))
        ->get();

    return view('user', compact('data'));
});

// PETUGAS
Route::get('/petugas', function(){

    $data = DB::table('pengaduan')->get();

    return view('petugas', compact('data'));
});

// ADMIN
Route::get('/admin', function(Request $r){

    $bulan = $r->bulan; // dari dropdown

    $query = DB::table('pengaduan');

    if($bulan){
        $query->whereMonth('tg_pengaduan', $bulan);
    }

    $data = $query->get();

    // ========================
    // STATISTIK
    // ========================
    $belum = $query->clone()->where('status','0')->count();
    $proses = $query->clone()->where('status','proses')->count();
    $selesai = $query->clone()->where('status','selesai')->count();
    $tolak = $query->clone()->where('status','tolak')->count();

    return view('admin', compact(
        'data',
        'belum',
        'proses',
        'selesai',
        'tolak',
        'bulan'
    ));
});


// ================= KIRIM PENGADUAN =================
Route::post('/kirim', function(Request $r){

    $namaFile = null;

    if($r->file('foto')){
        $file = $r->file('foto');
        $namaFile = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('foto'), $namaFile);
    }

    DB::table('pengaduan')->insert([
        'tg_pengaduan'=>now(),
        'isi_laporan'=>$r->isi,
        'foto'=>$namaFile,
        'status'=>'0',
        'petugas_id'=>session('id')
    ]);

    return back();
});

// ================= TANGGAPAN =================

// TAMBAH (petugas / user)
Route::post('/tanggapan/{id}', function(Request $r, $id){

    DB::table('tanggapan')->insert([
        'tg_tanggapan'=>now(),
        'isi_tanggapan'=>$r->isi,
        'petugas_id'=>session('id'),
        'pengaduan_id'=>$id
    ]);

    return back();
});

// BALAS (user)
Route::post('/balas/{id}', function(Request $r, $id){

    DB::table('tanggapan')->insert([
        'tg_tanggapan'=>now(),
        'isi_tanggapan'=>$r->isi,
        'petugas_id'=>session('id'),
        'pengaduan_id'=>$id
    ]);

    return back();
});

// UPDATE
Route::post('/tanggapan-update/{id}', function(Request $r, $id){

    DB::table('tanggapan')->where('id_tanggapan',$id)->update([
        'isi_tanggapan'=>$r->isi
    ]);

    return back();
});

// HAPUS
Route::get('/tanggapan-hapus/{id}', function($id){

    DB::table('tanggapan')->where('id_tanggapan',$id)->delete();

    return back();
});

// ================= STATUS =================

Route::get('/proses/{id}', function($id){
    DB::table('pengaduan')->where('id',$id)->update(['status'=>'proses']);
    return back();
});

Route::get('/selesai/{id}', function($id){
    DB::table('pengaduan')->where('id',$id)->update(['status'=>'selesai']);
    return back();
});

Route::get('/tolak/{id}', function($id){
    DB::table('pengaduan')->where('id',$id)->update(['status'=>'tolak']);
    return back();
});

// ================= ADMIN =================

// DATA PETUGAS
Route::get('/petugas-data', function(){

   $data = DB::table('petugas')
    ->where('level','petugas')
    ->get();

    return view('data_petugas', compact('data'));
});

// TAMBAH
Route::get('/petugas-tambah', function(){
    return view('tambah_petugas');
});

Route::post('/petugas-simpan', function(Request $r){

    DB::table('petugas')->insert([
        'nik'=>$r->nik,
        'nama'=>$r->nama,
        'username'=>$r->username,
        'password'=>Hash::make($r->password),
        'telp'=>$r->telp,
        'level'=>$r->level
    ]);

    return redirect('/petugas-data');
});

// EDIT
Route::get('/petugas-edit/{id}', function($id){

    $data = DB::table('petugas')->where('id',$id)->first();

    return view('edit_petugas', compact('data'));
});

Route::post('/petugas-update/{id}', function(Request $r, $id){

    DB::table('petugas')->where('id',$id)->update([
        'nik'=>$r->nik,
        'nama'=>$r->nama,
        'username'=>$r->username,
        'telp'=>$r->telp,
        'level'=>$r->level
    ]);

    return redirect('/petugas-data');
});

// HAPUS
Route::get('/petugas-hapus/{id}', function($id){

    DB::table('petugas')->where('id',$id)->delete();

    return back();
});

Route::get('/print', function(){

    $data = DB::table('pengaduan')->get();

    return view('print', compact('data'));
});

