<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pimpinan extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		$this->load->model('Mainmodel','m');
	}
	 
	function index()
	{
		$data['title'] = "e-Office | Pimpinan-Dashboard";
		$this->load->view('pimpinan/header',$data);
		$this->load->view('pimpinan/dashboard');
		$this->load->view('pimpinan/footer');
	}
	function suratmasuk()
	{
		$data['title']   = "e-Office | Surat Masuk";
		$data['masuk'] = $this->db->query("SELECT * FROM masuk ORDER BY id_smasuk DESC");
		//$data['masuk'] = $this->m->get_table('masuk');
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/daftar_suratmasuk');
		$this->load->view('pimpinan/footer'); 
	}

	function detailsuratmasuk($id)
	{
		
		$data['title']= "e-Office | Surat Masuk Detail";
		$data['lama'] = $this->m->get_where('masuk', ['id_smasuk' => $id])->result();
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/detail_suratmasuk');
		$this->load->view('pimpinan/footer');		
	}

	function suratkeluar()
	{
		$data['title']   = "e-Office | Surat Keluar";
		//$data['keluar'] = $this->m->get_table('keluar');
		$data['keluar'] = $this->db->query("SELECT * FROM keluar ORDER BY id_skeluar DESC");
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/daftar_suratkeluar');
		$this->load->view('pimpinan/footer');
	}

	function detailsuratkeluar($id)
	{
		$data['title']= "e-Office | Surat Keluar Detail";
		$data['lama'] = $this->m->get_where('keluar', ['id_skeluar' => $id])->result();
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/detail_suratkeluar');
		$this->load->view('pimpinan/footer');		
	}

	function disposisi()
	{
		$data['title']   = "e-Office | Disposisi Surat";
		//$data['disposisi'] = $this->m->get_table('disposisi');
		$data['disposisi'] = $this->db->query("SELECT * FROM disposisi ORDER BY id_disposisi DESC");
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/monitoring_disposisi');
		$this->load->view('pimpinan/footer');
	}

	function daftardisposisi()
	{
		$data['title']   = "APS | Disposisi Surat";
		$data['disposisi'] = $this->m->get_table('disposisi');
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/daftar_disposisi');
		$this->load->view('pimpinan/footer'); 
	}

	function tambah_disposisi(){
		$data['title']   = "e-Office | Disposisi Surat";
		$data['disposisi'] = $this->m->get_table('disposisi');
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/tambah_disposisi');
		$this->load->view('pimpinan/footer'); 
	}

	function getsuratmasuk(){
		$nomer_surat = $this->input->post('nomer');
		$validasi_disposisi =  $this->db->query("SELECT * FROM disposisi WHERE no_surat = '$nomer_surat'")->num_rows();
		if ($validasi_disposisi > 0) {
			$hasil = array("hasil" => "ada");
		}else{
			$validasi = $this->db->query("SELECT * FROM masuk WHERE no_surat = '$nomer_surat'")->row_array();
			$hasil = array("surat_dari" => $validasi['pengirim'], "tgl_diterima" => $validasi['tgl_masuk'], "tgl_surat" => $validasi['tgl_surat'], "perihal" => $validasi['perihal']);	
		}

		echo json_encode($hasil);
	}

	function detaildisposisi($id)
	{
		$data['title']   = "e-Office | Detail Disposisi Surat";
		$data['list'] 	 = $this->m->get_where('disposisi',['id_disposisi'=>$id])->row();
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/detail_disposisi');
		$this->load->view('pimpinan/footer');
	}

	function add_disposisi()
	{
		$this->m->insert('disposisi',[
			'no_surat'	=>	$this->input->post('no_surat'),
			'dari'	=>	$this->input->post('dari'),
			'tgl_diterima'	=>	$this->input->post('tgl_diterima'),
			'tgl_surat'	=>	$this->input->post('tgl_surat'),
			'perihal'	=>	$this->input->post('perihal'),
			'sifat'	=>	$this->input->post('sifat'),
			'diteruskan'	=>	$this->input->post('diteruskan'),
			'dgn_hormat'	=>	$this->input->post('dgn_hormat'),
			'catatan'	=>	$this->input->post('catatan'),
		]);

		$this->session->set_flashdata('success', 'Disposisi berhasil di tambahkan');
		redirect($this->agent->referrer());
	}

	function update_disposisi($id)
	{
		$list  = $this->m->get_where('disposisi', ['id_disposisi' => $id])->result();

		$this->m->update('disposisi',['id_disposisi'=>$id],[
			'no_surat'	=>	$this->input->post('no_surat'),
			'dari'	=>	$this->input->post('dari'),
			'tgl_diterima'	=>	$this->input->post('tgl_diterima'),
			'tgl_surat'	=>	$this->input->post('tgl_surat'),
			'perihal'	=>	$this->input->post('perihal'),
			'sifat'	=>	$this->input->post('sifat'),
			'diteruskan'	=>	$this->input->post('diteruskan'),
			'dgn_hormat'	=>	$this->input->post('dgn_hormat'),
			'catatan'	=>	$this->input->post('catatan'),
		]);
		$this->session->set_flashdata('success', 'Disposisi berhasil di ubah!');
		redirect($this->agent->referrer());
	}

	function del_disposisi($di)
	{
		$this->m->drop('disposisi',['id_disposisi'=>$di]);
		$this->session->set_flashdata('success', 'Disposisi berhasil di hapus!');
		redirect($this->agent->referrer());	
	}

	function rekapitulasisurat()
	{
		$data['title']   = "e-Office | Laporan Rekapitulasi";
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/rekapitulasi_surat');
		$this->load->view('pimpinan/footer');	
	}

	function hasilrekap()
	{
		$data['masuk']  = $this->db->where("tgl_masuk BETWEEN '".$this->input->post('dari')."' and '".$this->input->post('sampai')."' ")->get('masuk')->num_rows();
		$data['keluar']  = $this->db->where("tgl_keluar BETWEEN '".$this->input->post('dari')."' and '".$this->input->post('sampai')."' ")->get('keluar')->num_rows();
		$data['disposisi']  = $this->db->where("tgl_diterima BETWEEN '".$this->input->post('dari')."' and '".$this->input->post('sampai')."' ")->get('disposisi')->num_rows();
		$data['title']   = "e-Office | Laporan Rekapitulasi";
		$this->load->view('pimpinan/header', $data);
		$this->load->view('pimpinan/hasil_rekap');
		$this->load->view('pimpinan/footer');	
	}
}