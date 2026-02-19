<?php

namespace App\Http\Controllers;

use App\Models\Costumes;
use App\Models\Peminjamen;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class AdminController extends Controller
{ 
    public function viewPeminjaman(){
        $viewPinjam = Peminjamen::where('status','=','dipinjam')->get();

        return view('admin.dashboardAdmin', compact('viewPinjam'));
    }

    public function dikembalikan(){
        $dikembalikan = Peminjamen::select('peminjamen.*',  'pengembalians.*')
                                    ->distinct()
                                    ->join('pengembalians', 'peminjamen.id_kostum', '=', 'pengembalians.id_kostum')
                                    ->where('status','=','dikembalikan')
                                    ->get();

        return view('admin.pengembalian', compact('dikembalikan'));
    }

    public function viewAddCostume(){
        return view('admin.addCostume');
    }

    public function view() { 
        $viewKostum = Costumes::all();
        return view('admin.listCostume', compact('viewKostum'));
    }

   public function addCostume(Request $request){
    // dd($request);
    $fileName = now()-> timestamp .'.' . $request->file('foto')->getClientOriginalExtension();
       Costumes::create([
           'namaKostum' => $request->namaKostum,
           'size' => $request->input('size'),
           'deskripsi' => $request->deskripsi,
           'hargaKostum' => $request->hargaKostum,
           'stokAwal' => $request->stokAwal,
           'stokAkhir' => $request->stokAkhir,
            'foto' => $request->file('foto')->storeAs('foto',$fileName)
        ]);
        
        // return $request -> file('foto')->store('post-image');
    return redirect()->route('admin.listCostume')->with('success', 'Berhasil!');
    
   }

   public function delete($id){
    $Costume = Costumes::find($id);

    $Costume->delete();
    return redirect()->back()->with('success','berhasil!');
    }

   public function selesai($id){
      
    $pengembalian = Pengembalian::find($id);
    $pengembalian->delete();

    return redirect()->back()->with('success','berhasil!');
    }


    public function showPinjam($id){
        $data = Peminjamen::find($id);
        $costumes = Costumes::find($data->id_kostum);

        return view('admin.showCostume', compact('data','costumes'));
    }

    public function bukti($id){
        $bukti = Pengembalian::find($id);

        return view('admin.barangBukti', compact('bukti'));
    }

    public function viewUpdate($id){
        $data = Costumes::find($id);

        return view('admin.updateCostume', compact('data'));
    }

    public function update(Request $request, $id){
        $costume = Costumes::find($id);
        $size = $request->input('size') ?? []; // Menangani situasi di mana tidak ada size yang dipilih

        // Pemrosesan Inputan Foto
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto', 'public'); // Simpan foto ke direktori 'public/foto'
            $costume->foto = $fotoPath;
        }
    
        // Update Data Kostum
        $costume->update([
            'namaKostum' => $request->input('namaKostum'),
            'size' => $size,
            'deskripsi' => $request->input('deskripsi'),
            'hargaKostum' => $request->input('hargaKostum'),
            'stokAwal' => $request->input('stokAwal'),
        ]);
        return redirect()->route('admin.listCostume')->with('success', 'Berhasil!');
    }
    
}
