<?php
error_reporting(0);
defined('BASEPATH') OR exit ('No direct script access allowed ');

class Staff extends CI_Controller{

	function __construct(){
		parent ::__construct();
		$this->load->model('Mainmodel','m');
	}

	function index()
	{
		$data['title'] = "e-Office | Staff-Dashboard";
		$this->load->view('staff/header',$data);
		$this->load->view('staff/dashboard');
		$this->load->view('staff/footer');
	}

	function suratmasuk()
	{
		$data['title']   = "e-Office | Kelola Surat Masuk";
		$data['masuk'] = $this->m->get_table('masuk');
		$this->load->view('staff/header', $data);
		$this->load->view('staff/surat_masuk');
		$this->load->view('staff/footer');
	}

	function carinosurat($i)
	{
		$kata = str_replace('%20', ' ', $i);
		$cek  = $this->db->where(array('no_surat' => $kata))->get('masuk');
		if ($cek->num_rows() > 0) {
			echo '1';
            // echo $cek->num_rows();
		} else {
			echo '0';
            // echo $cek->num_rows();
		}
	}

	function addmasuk()
	{
		$config['upload_path']="upload/masuk/"; //path folder file upload
        $config['allowed_types']='pdf|jpg|png|jpeg|zip|rar'; //type file yang boleh di upload
        $judul = "Surat_".$this->input->post('no_surat');
        $config['file_name'] = $judul;
        
        $this->load->library('upload',$config); 

        if($this->upload->do_upload("foto")){ 
        	$data = array('upload_data' => $this->upload->data()); 
        	$foto= $data['upload_data']['file_name']; 

        	$data = array(
        		'no_surat'			=> $this->input->post('no_surat'),
        		'kode_surat'			=> $this->input->post('kode_surat'),
        		'kategori' 			=>$this->input->post('kategori'),
        		'pengirim'			=> $this->input->post('pengirim'),
        		'perihal'			=> $this->input->post('perihal'),
        		'tgl_masuk'			=> $this->input->post('tgl_masuk'),
        		'ditujukan'			=> $this->input->post('ditujukan'),
        		'keterangan'			=> $this->input->post('keterangan'),
        		'foto'			=> $foto
        	);
        	$this->m->insert('masuk',$data);
        	$this->session->set_flashdata('success', 'Surat masuk berhasil di tambahkan');
        	redirect($this->agent->referrer());
        }else{
        	$this->session->set_flashdata('error', $this->upload->display_errors());
        	redirect($this->agent->referrer());
        }
    }

    function updatemasuk($id)
    {
    	$lama  = $this->m->get_where('masuk', ['id_smasuk' => $id])->result();

    	if(!empty($_FILES['foto']['name'])){
			$config['upload_path']="upload/masuk/"; //path folder file upload
	        $config['allowed_types']='pdf|jpg|png|jpeg|zip|rar'; //type file yang boleh di upload
	        $judul = "Surat_".$this->input->post('no_surat');
	        $config['file_name'] = $judul;

	        $this->load->library('upload',$config); 

	        if($this->upload->do_upload("foto")){ 
	        	if (file_exists("upload/masuk/".$lama[0]->foto)) {	
	        		unlink('upload/masuk/'.$lama[0]->foto);
	        	}
	        	$data = array('upload_data' => $this->upload->data()); 
	        	$foto= $data['upload_data']['file_name']; 

	        	$data = array(
	        		'no_surat'			=> $this->input->post('no_surat'),
	        		'kode_surat'			=> $this->input->post('kode_surat'),
	        		'kategori'			=>$this->input->post('kategori'),
	        		'pengirim'			=> $this->input->post('pengirim'),
	        		'perihal'			=> $this->input->post('perihal'),
	        		'tgl_masuk'			=> $this->input->post('tgl_masuk'),
	        		'ditujukan'			=> $this->input->post('ditujukan'),
	        		'keterangan'			=> $this->input->post('keterangan'),
	        		'foto'			=> $foto
	        	);
	        	$this->m->update('masuk',['id_smasuk'=>$id],$data);
	        	$this->session->set_flashdata('success', 'Data berhasil diubah');
	        	redirect($this->agent->referrer());
	        }else{
	        	$this->session->set_flashdata('error', $this->upload->display_errors());
	        	redirect($this->agent->referrer());
	        }
	    }else{

	    	$data = array(
	    		'no_surat'			=> $this->input->post('no_surat'),
	    		'kode_surat'			=> $this->input->post('kode_surat'),
	    		'kategori' 			=>$this->input->kategori('kategori'),
	    		'pengirim'			=> $this->input->post('pengirim'),
	    		'perihal'			=> $this->input->post('perihal'),
	    		'tgl_masuk'			=> $this->input->post('tgl_masuk'),
	    		'ditujukan'			=> $this->input->post('ditujukan'),
	    		'keterangan'			=> $this->input->post('keterangan'),
	    	);
	    	$this->m->update('masuk',['id_smasuk'=>$id],$data);
	    	$this->session->set_flashdata('success', 'Data berhasil diubah');
	    	redirect($this->agent->referrer());
	    }
	}

	function delmasuk($id)
	{
		$lama  = $this->m->get_where('masuk', ['id_smasuk' => $id])->result();
		if (file_exists("upload/masuk/".$lama[0]->foto)) {	
			unlink('upload/masuk/'.$lama[0]->foto);
		}

		$this->m->drop('masuk',['id_smasuk'=>$id]);
		$this->session->set_flashdata('success', 'Surat masuk berhasil di hapus');
		redirect($this->agent->referrer());
	}

	function detailsuratmasuk($id)
	{
		$data['title']= "e-Office | Surat Masuk Detail";
		$data['lama'] = $this->m->get_where('masuk', ['id_smasuk' => $id])->result();
		$this->load->view('staff/header', $data);
		$this->load->view('staff/detail_suratmasuk');
		$this->load->view('staff/footer');		
	}

	function suratkeluar()
	{
		$data['title']   = "e-Office | Kelola Surat Keluar";
		$data['keluar'] = $this->db->query("SELECT * FROM keluar ORDER BY id_skeluar DESC");
		$this->load->view('staff/header', $data);
		$this->load->view('staff/surat_keluar');
		$this->load->view('staff/footer');
	}

	function carinosurat_keluar($i)
	{
		$kata = str_replace('%20', ' ', $i);
		$cek  = $this->db->where(array('no_surat' => $kata))->get('keluar');
		if ($cek->num_rows() > 0) {
			echo '1';
            // echo $cek->num_rows();
		} else {
			echo '0';
            // echo $cek->num_rows();
		}
	}

	function addkeluar($value='')
	{
		$config['upload_path']="upload/keluar/"; //path folder file upload
        $config['allowed_types']='pdf|jpg|png|jpeg|zip|rar'; //type file yang boleh di upload
        $judul = "Surat_".$this->input->post('no_surat');
        $config['file_name'] = $judul;
        
        $this->load->library('upload',$config); 

        if($this->upload->do_upload("foto")){ 
        	$data = array('upload_data' => $this->upload->data()); 
        	$foto= $data['upload_data']['file_name']; 

        	$data = array(
        		'no_surat'			=> $this->input->post('no_surat'),
        		'kode_surat'			=> $this->input->post('kode_surat'),
        		'ditujukan'			=> $this->input->post('ditujukan'),
        		'kategori'			=> $this->input->post('kategori'),
        		'tgl_keluar'			=> $this->input->post('tgl_keluar'),
        		'tgl_surat'			=> $this->input->post('tgl_surat'),
        		'perihal'			=> $this->input->post('perihal'),
        		'keterangan'			=> $this->input->post('keterangan'),
        		'foto'			=> $foto
        	);
        	$this->m->insert('keluar',$data);
        	$this->session->set_flashdata('success', 'Surat keluar berhasil di tambahkan');
        	redirect($this->agent->referrer());
        }else{
        	$this->session->set_flashdata('error', $this->upload->display_errors());
        	redirect($this->agent->referrer());
        }
    }

    function updatekeluar($id)
    {
    	$lama  = $this->m->get_where('keluar', ['id_skeluar' => $id])->result();

    	if(!empty($_FILES['foto']['name'])){
			$config['upload_path']="upload/keluar/"; //path folder file upload
	        $config['allowed_types']='pdf|jpg|png|jpeg|zip|rar'; //type file yang boleh di upload
	        $judul = "Surat_".$this->input->post('foto');
	        $config['file_name'] = $judul;

	        $this->load->helper('form');

			$this->load->library('upload',$config);
			$this->upload->initialize($config);

			$this->upload->set_allowed_types('*');

			if($this->upload->do_upload('file_name'))
			{
			$upload_data = $this->upload->data();
			}

	        $this->load->library('upload',$config); 

	        if($this->upload->do_upload("foto")){ 
	        	if (file_exists("upload/keluar/".$lama[0]->foto)) {	
	        		unlink('upload/keluar/'.$lama[0]->foto);
	        	}
	        	$data = array('upload_data' => $this->upload->data()); 
	        	$foto= $data['upload_data']['file_name']; 

	        	$data = array(
	        		'no_surat'			=> $this->input->post('no_surat'),
	        		'kode_surat'			=> $this->input->post('kode_surat'),
	        		'ditujukan'			=> $this->input->post('ditujukan'),
	        		'kategori'			=> $this->input->post('kategori'),
	        		'tgl_keluar'			=> $this->input->post('tgl_keluar'),
	        		'tgl_surat'			=> $this->input->post('tgl_surat'),
	        		'perihal'			=> $this->input->post('perihal'),
	        		'keterangan'			=> $this->input->post('keterangan'),
	        		'foto'			=> $foto
	        	);
	        	$this->m->update('keluar',['id_skeluar'=>$id],$data);
	        	$this->session->set_flashdata('success', 'Data berhasil diubah');
	        	redirect($this->agent->referrer());
	        }else{
	        	$this->session->set_flashdata('error', $this->upload->display_errors());
	        	redirect($this->agent->referrer());
	        }
	    }else{

	    	$data = array(
	    		'no_surat'			=> $this->input->post('no_surat'),
	    		'kode_surat'			=> $this->input->post('kode_surat'),
	    		'ditujukan'			=> $this->input->post('ditujukan'),
	    		'kategori'			=> $this->input->post('kategori'),
	    		'tgl_keluar'			=> $this->input->post('tgl_keluar'),
	    		'tgl_surat'			=> $this->input->post('tgl_surat'),
	    		'perihal'			=> $this->input->post('perihal'),
	    		'keterangan'			=> $this->input->post('keterangan'),
	    		
	    	);
	    	$this->m->update('keluar',['id_skeluar'=>$id],$data);
	    	$this->session->set_flashdata('success', 'Data berhasil diubah');
	    	redirect($this->agent->referrer());
	    }
	}

	function detailsuratkeluar($id)
	{
		$data['title']= "e-Office | Surat Keluar Detail";
		$data['lama'] = $this->m->get_where('keluar', ['id_skeluar' => $id])->result();
		$this->load->view('staff/header', $data);
		$this->load->view('staff/detail_suratkeluar');
		$this->load->view('staff/footer');		
	}


	function delkeluar($id)
	{
		$lama  = $this->m->get_where('keluar', ['id_skeluar' => $id])->result();
		if (file_exists("upload/keluar/".$lama[0]->foto)) {	
			unlink('upload/keluar/'.$lama[0]->foto);
		}

		$this->m->drop('keluar',['id_skeluar'=>$id]);
		$this->session->set_flashdata('success', 'Surat keluar berhasil di hapus');
		redirect($this->agent->referrer());
	}

	function disposisi()
	{
		$data['title']   = "e-Office | Disposisi Surat";
		$data['list'] = $this->db->query("SELECT * FROM disposisi ORDER BY id_disposisi DESC");
		//$data['list'] 	 = $this->m->get_table('disposisi');
		$this->load->view('staff/header', $data);
		$this->load->view('staff/disposisi');
		$this->load->view('staff/footer');
	}


	function detail($id)
	{
		$data['title']   = "e-Office | Detail Disposisi Surat";
		$data['list'] 	 = $this->m->get_where('disposisi',['id_disposisi'=>$id])->row();
		$this->load->view('staff/header', $data);
		$this->load->view('staff/detail');
		$this->load->view('staff/footer');
	}

	function tugas()
	{
		$data['title']   = "e-Office | Monitoring Tugas";
		$data['keluar'] = $this->m->get_table('keluar');
		$this->load->view('staff/header', $data);
		$this->load->view('staff/tugas');
		$this->load->view('staff/footer');
	}

	function laporan()
	{
		$data['title']   = "e-Office | Rekapitulasi Surat";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/laporan');
		$this->load->view('staff/footer');	
	}

	function rekap()
	{
		$data['masuk']  = $this->db->where("tgl_masuk BETWEEN '".$this->input->post('dari')."' and '".$this->input->post('sampai')."' ")->get('masuk');
		$data['keluar']  = $this->db->where("tgl_keluar BETWEEN '".$this->input->post('dari')."' and '".$this->input->post('sampai')."' ")->get('keluar');
		$data['disposisi']  = $this->db->where("tgl_diterima BETWEEN '".$this->input->post('dari')."' and '".$this->input->post('sampai')."' ")->get('disposisi');
		$data['title']   = "e-Office | Rekapitulasi Surat";
		$data['dari'] = $this->input->post('dari');
		$data['sampai'] = $this->input->post('sampai');
		$this->load->view('staff/header', $data);
		$this->load->view('staff/rekap');
		$this->load->view('staff/footer');	
	}

	function buatsurat()
	{
		$data['title']   = "e-Office | Buat Surat";
		$data['sub'] = "Surat";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/buat_surat');
		$this->load->view('staff/footer');		
	}

	function buatsurat2()
	{
		$data['title']   = "e-Office | Buat Surat";
		$data['sub'] = "Surat";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/buat_surat2');
		$this->load->view('staff/footer');	
	}

		function undangan()
	{
		$data['title']   = "e-Office | Buat Surat";
		$data['sub'] = "Surat";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/undangan');
		$this->load->view('staff/footer');		
	}

	function permohonan() 
	{
		$data['title']   = "e-Office | Buat Permohonan";
		$data['sub'] = "Permohonan";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/permohonan');
		$this->load->view('staff/footer');		
	}

	public function buat_laporan()
	{
		$data['title']   = "e-Office | Buat Laporan";
		$data['sub'] = "Laporan";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/surat_laporan');
		$this->load->view('staff/footer');
	}

	public function pemberitahuan()
	{
	
		$data['title']   = "e-Office | Buat Pemberitahuan";
		$data['sub'] = "Pemberitahuan";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/pemberitahuan');
		$this->load->view('staff/footer');			
	}


	public function himbauan()
	{
	
		$data['title']   = "e-Office | Buat Himbauan";
		$data['sub'] = "Himbauan";
		$this->load->view('staff/header', $data);
		$this->load->view('staff/himbauan');
		$this->load->view('staff/footer');			
	}

	function cetak_surat(){
		$kode = $this->input->post('nomor');
		$validasi_Data = $this->db->query("SELECT * FROM keluar ORDER BY id_skeluar DESC");
		$now = date("Y-m-d");
		$tahun = date('Y');

		if ($validasi_Data->num_rows() > 0) {
			$datasurat = $validasi_Data->row();
			$nomer = ($now == "$tahun-01-01")? "0": substr($datasurat->no_surat, 0, 3) ;
			$addlist = $nomer+1;
			$no_surat = $addlist."/".$kode."";
		}else{
			$no_surat = "1/".$kode."";
		}

    	$kepada = $this->input->post('kepada');
		if ($kepada == "Lain-lain") {
			$text_kepada = $this->input->post('text_lainkepada');
		}else{
			$text_kepada = $kepada;
		}

		$tembusan = $this->input->post('tembusan');
		if ($tembusan == "Lain-lain") {
			$text_tembusan = $this->input->post('text_laintembusan');
		}else{
			$text_tembusan = $tembusan;
		}
    	$data = array(
    				"tempat_tanggal" => $this->input->post('tempat_tanggal'),
    				"kepada" => $text_kepada,
    				"nomor" => $no_surat,
    				"sifat" => $this->input->post('sifat'),
    				"ttd" => $this->input->post('ttd'),
    				"lampiran" => $this->input->post('lampiran'),
    				"perihal" => $this->input->post('perihal'),
    				"isi_surat" => $this->input->post('isi_surat'),
    				"tembusan" => $text_tembusan
    			);
    	$datakeluar =  array(
			    		"no_surat"=>$no_surat,
			    		"kode_surat"=> $this->input->post('nomor'),
			    		"tgl_keluar"=>date('Y-m-d'),
			    		"ditujukan"=> $text_kepada,
			    		"perihal"=>$this->input->post('perihal'),
			    		"keterangan"=>$this->input->post('isi_surat'),
			    		"kategori"=>$this->input->post('kategori'),
			    		"foto"=>'-',
			    		"id_pegawai"=>'0',
			    		"lampiran"=> $this->input->post('lampiran'),
			    		"sifat"=>$this->input->post('sifat'),
			    		"ttd" => $this->input->post('ttd')
    				);
    	$this->m->insert('keluar',$datakeluar);
    	$this->load->view('staff/cetak_print', $data);
    }

    function cetak_surat2(){
		$kode = $this->input->post('nomor');
		$validasi_Data = $this->db->query("SELECT * FROM keluar ORDER BY id_skeluar DESC");
		$now = date("Y-m-d");
		$tahun = date('Y');

		if ($validasi_Data->num_rows() > 0) {
			$datasurat = $validasi_Data->row();
			$nomer = ($now == "$tahun-01-01")? "0": substr($datasurat->no_surat, 0, 3) ;
			$addlist = $nomer+1;
			$no_surat = $addlist."/".$kode."";
		}else{
			$no_surat = "1/".$kode."";
		}
		 
    	$kepada = $this->input->post('kepada');
		if ($kepada == "Lain-lain") {
			$text_kepada = $this->input->post('text_lainkepada');
		}else{
			$text_kepada = $kepada;
		}

		$tembusan = $this->input->post('tembusan');
		if ($tembusan == "Lain-lain") {
			$text_tembusan = $this->input->post('text_laintembusan');
		}else{
			$text_tembusan = $tembusan;
		}
    	$data = array(
    				"tempat_tanggal" => $this->input->post('tempat_tanggal'),
    				"kepada" => $text_kepada,
    				"nomor" => $no_surat,
    				"sifat" => $this->input->post('sifat'),
    				"ttd" => $this->input->post('ttd'),
    				"jabatan" => $this->input->post('jabatan'),
    				"lampiran" => $this->input->post('lampiran'),
    				"perihal" => $this->input->post('perihal'),
    				"isi_surat" => $this->input->post('isi_surat'),
    				"tembusan" => $text_tembusan
    			);
    	$datakeluar =  array(
			    		"no_surat"=>$no_surat,
			    		"kode_surat"=> $this->input->post('nomor'),
			    		"tgl_keluar"=>date('Y-m-d'),
			    		"ditujukan"=> $text_kepada,
			    		"perihal"=>$this->input->post('perihal'),
			    		"keterangan"=>$this->input->post('isi_surat'),
			    		"kategori"=>$this->input->post('kategori'),
			    		"foto"=>'-',
			    		"id_pegawai"=>'0',
			    		"lampiran"=> $this->input->post('lampiran'),
			    		"sifat"=>$this->input->post('sifat'),
			    		"ttd" => $this->input->post('ttd'),
			    		"jabatan" => $this->input->post('jabatan')
    				);
    	$this->m->insert('keluar',$datakeluar);
    	$this->load->view('staff/cetak_print2', $data);
    }

    function cetak_export(){
		$dari = $this->uri->segment(3);
		$sampai = $this->uri->segment(4);
		$data['masuk']  = $this->db->where("tgl_masuk BETWEEN '".$dari."' and '".$sampai."' ")->get('masuk');
		$data['keluar']  = $this->db->where("tgl_keluar BETWEEN '".$dari."' and '".$sampai."' ")->get('keluar');
		$data['disposisi']  = $this->db->where("tgl_diterima BETWEEN '".$dari."' and '".$sampai."' ")->get('disposisi');
		$data['dari'] = $dari;
		$data['sampai'] = $sampai;
		$this->load->view('staff/export_excel', $data);
	}
}