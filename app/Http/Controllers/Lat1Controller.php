<?php

/**
 * @project     Tutorial 05 - PHP | Telkom University
 * @author      Muhammad Farid (1304221029)
 * @created     2026-03-09
 * @copyright   (c) 2026 Farid. All rights reserved.
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Lat1Controller extends Controller
{
    public function index() {
        $data['nama'] = 'Agus';
        $data['asal'] = 'Bandung';
        return view('v_latihan1', $data);
    }

    public function method2() {
        $data['title'] = "Daftar Mahasiswa";
        $data['daf_mhs'] = array(
            array("nama" => "Agus", "asal" => "Bandung"),
            array("nama" => "Budi", "asal" => "Jakarta"),
            array("nama" => "Roni", "asal" => "Surabaya")
        );
        return view('v_latihan2', $data);
    }
}
