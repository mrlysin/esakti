<?php

namespace App\Controllers;

use App\Models\SuratModel;

class Home extends BaseController
{
	public function index()
	{
		$rekapSurat = new SuratModel();
		$jumlah = $rekapSurat->rekapSurat();
		$data['content'] = 'index';
		$data['jumlah'] = $jumlah;
		return view('layout/frontend/page_layout', $data);
	}
}
