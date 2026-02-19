<?php

namespace App\Http\Controllers;

use App\Models\Costumes;
use App\Models\Peminjaman;
use App\Models\Peminjamen;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class CustomerController extends Controller
{ 
    public function viewAll(){
        $view = Costumes::all();
        $size = Costumes::pluck('size');
        // dd($view);
        return view('customer.dashboard', compact('view','size'));
    }

    public function detailCostume($id)
    {
        $detailCostume = Costumes::find($id);
        // dd($detailCostume);

        if ($detailCostume->stokAwal <= 0) {

            return redirect()->route('customer.dashboard')->with('error', 'Stok kostum habis!');
        }

        if (!$id) {
            return redirect()->route('home')->with('error', 'Produk tidak ditemukan!');
        }

        return view('customer.formPeminjaman', compact('detailCostume'));
    }

    public function pinjam(Request $request, $id){
        $costume = Costumes::find($id);
        
        $fileName = now()-> timestamp .'.' . $request->file('struk')->getClientOriginalExtension();
        Peminjamen::create([
            'id_kostum' => $costume-> id,
            'namaPeminjam' => $request->namaPeminjam,
            'email' => $request->email,
            'tlp' => $request->tlp,
            'size' => $request->input('size'),
            'alamat' => $request->alamat,
            'struk' => $request->file('struk')->storeAs('struk',$fileName)
        ]);
        
        $costume->decrement('stokAkhir');
        
        return redirect()->route('customer.dashboard')->with('success','Peminjaman Berhasil!');
        
    }

    public function viewPengembalian(){
        $pinjam = Peminjamen::select('peminjamen.*',  'costumes.namaKostum', 'costumes.size')
                            ->distinct()
                            ->join('costumes', 'peminjamen.id_kostum', '=', 'costumes.id')
                            ->where('status','=','dipinjam')
                            ->get();
    

        return view('customer.formPengembalian',compact('pinjam'));
    }

    public function pengembalian(Request $request){

        $fileName = now()-> timestamp .'.' . $request->file('bukti_kostum')->getClientOriginalExtension();
           Pengembalian::create([
               'id_kostum' =>$request->id_kostum,
               'namaPeminjam' => $request->namaPeminjam,
               'email' => $request->email,
               'jenis_kostum' => $request->jenis_kostum,
               'jenis_pengiriman' => $request->jenis_pengiriman,
               'status_kostum' => $request->status_kostum,
               'bukti_kostum' => $request->file('bukti_kostum')->storeAs('bukti_kostum',$fileName)
            ]);

            Peminjamen::where('email', $request->input('email'))->update([
                'status' => 'dikembalikan',
            ]);
            
            return redirect()->route('customer.dashboard')->with('success','Peminjaman Berhasil!');        
       }

      
}
