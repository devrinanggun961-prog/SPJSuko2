<?php
namespace App\Http\Controllers;
use App\Models\Dokumen;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class DokumenController extends Controller
{
    private array $types = [
        'surat-tugas'=>['label'=>'Surat Perintah Tugas','heading'=>'SURAT TUGAS'],
        'sppd'=>['label'=>'Surat Perjalanan Dinas (SPPD)','heading'=>'SURAT PERJALANAN DINAS'],
        'laporan'=>['label'=>'Laporan Perjalanan Dinas / SPJ','heading'=>'LAPORAN HASIL PERJALANAN DINAS'],
        'pyd'=>['label'=>'Hasil PYD','heading'=>'HASIL PERJALANAN DINAS'],
    ];
    public function index(): View { $items = Dokumen::latest()->limit(30)->get(); return view('documents.index', compact('items')); }
    public function create(string $type): View { abort_unless(isset($this->types[$type]),404); $pegawai=Pegawai::orderBy('nama')->get(); return view('documents.create', ['type'=>$type,'meta'=>$this->types[$type],'pegawai'=>$pegawai]); }
    public function store(Request $request,string $type): RedirectResponse
    {
        abort_unless(isset($this->types[$type]),404);
        $rules=['nomor'=>['nullable','string','max:120'],'tanggal'=>['required','date'],'nama_pegawai'=>['nullable','string','max:180'],'nip'=>['nullable','string','max:40'],'pangkat_golongan'=>['nullable','string','max:100'],'jabatan'=>['nullable','string','max:180'],'tujuan'=>['nullable','string','max:255'],'maksud'=>['nullable','string','max:2000'],'tanggal_berangkat'=>['nullable','date'],'tanggal_kembali'=>['nullable','date'],'lama'=>['nullable','string','max:80'],'alat_angkut'=>['nullable','string','max:120'],'tempat_berangkat'=>['nullable','string','max:180'],'tempat_tujuan'=>['nullable','string','max:180'],'hasil'=>['nullable','string','max:5000'],'jumlah_hadir'=>['nullable','integer','min:0'],'balita'=>['nullable','integer','min:0'],'remaja'=>['nullable','integer','min:0'],'usia_produktif'=>['nullable','integer','min:0'],'lansia'=>['nullable','integer','min:0'],'s'=>['nullable','integer','min:0'],'k'=>['nullable','integer','min:0'],'d'=>['nullable','integer','min:0'],'n'=>['nullable','integer','min:0'],'hipertensi'=>['nullable','integer','min:0'],'gds_tinggi'=>['nullable','integer','min:0'],'penandatangan'=>['nullable','string','max:180'],'jabatan_penandatangan'=>['nullable','string','max:180'],'lokasi'=>['nullable','string','max:180'],'catatan'=>['nullable','string','max:2000']];
        $data=$request->validate($rules);
        $doc=Dokumen::create(['jenis'=>$type,'nomor'=>$data['nomor']??null,'tanggal'=>$data['tanggal'],'data'=>$data,'created_by'=>$request->user()->id]);
        return redirect()->route('dokumen.preview',$doc)->with('success','Dokumen berhasil dibuat. Periksa pratinjau sebelum dicetak.');
    }
    public function preview(Dokumen $dokumen): View { abort_unless(isset($this->types[$dokumen->jenis]),404); return view('documents.preview',['doc'=>$dokumen,'meta'=>$this->types[$dokumen->jenis]]); }
}
