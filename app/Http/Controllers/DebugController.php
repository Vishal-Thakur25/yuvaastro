<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class DebugController extends Controller {
    public function debug() {
        $flags = DB::table('systemflag')->whereIn('name', ['AgoraAppId', 'AgoraAppCertificate', '100MS', 'Agora', 'Zegocloud'])->get();
        dd($flags);
    }
}
