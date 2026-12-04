<?php defined('BASEPATH') or exit('No direct script access allowed');

date_default_timezone_set('Asia/Kolkata');

class QrProduct_model extends CI_Model
{
	private $table = 'qr_products';

	public function __construct()
	{
		parent::__construct();
		$this->ensure_table();
	}

	public function ensure_table()
	{
		if ($this->db->table_exists($this->table)) {
			$this->ensure_columns();
			return;
		}

		$sql = "CREATE TABLE `{$this->table}` (
			`qr_product_id` INT(11) NOT NULL AUTO_INCREMENT,
			`product_type` VARCHAR(150) NOT NULL,
			`product_name` VARCHAR(200) NOT NULL,
			`product_image` VARCHAR(255) NULL,
			`product_composition` TEXT NULL,
			`composition_items` TEXT NULL,
			`batch_no` VARCHAR(100) NOT NULL,
			`manufacturing_date` DATE NULL,
			`expiry_date` DATE NULL,
			`crop_name` VARCHAR(255) NULL,
			`dose` TEXT NULL,
			`benefits` TEXT NULL,
			`benefit_items` TEXT NULL,
			`manufacturer_address` TEXT NULL,
			`label_pdf_page` INT(11) NULL,
			`public_slug` VARCHAR(255) NOT NULL,
			`qr_token` VARCHAR(64) NOT NULL,
			`status` TINYINT(1) NOT NULL DEFAULT 1,
			`added_by` INT(11) NULL,
			`added_on` DATETIME NOT NULL,
			`updated_on` DATETIME NULL,
			PRIMARY KEY (`qr_product_id`),
			UNIQUE KEY `public_slug` (`public_slug`),
			UNIQUE KEY `qr_token` (`qr_token`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

		$this->db->query($sql);
	}

	private function ensure_columns()
	{
		$columns = array(
			'product_image' => "ALTER TABLE `{$this->table}` ADD `product_image` VARCHAR(255) NULL AFTER `product_name`",
			'composition_items' => "ALTER TABLE `{$this->table}` ADD `composition_items` TEXT NULL AFTER `product_composition`",
			'benefit_items' => "ALTER TABLE `{$this->table}` ADD `benefit_items` TEXT NULL AFTER `benefits`",
		);

		foreach ($columns as $column => $sql) {
			if (!$this->db->field_exists($column, $this->table)) {
				$this->db->query($sql);
			}
		}
	}

	public function get_all()
	{
		return $this->db->order_by('qr_product_id', 'desc')->get($this->table)->result();
	}

	public function get_active()
	{
		return $this->db->where('status', 1)->order_by('product_name')->get($this->table)->result();
	}

	public function get_by_id($id)
	{
		return $this->db->where('qr_product_id', $id)->get($this->table)->row();
	}

	public function get_by_slug_or_token($value)
	{
		return $this->db
			->group_start()
			->where('public_slug', $value)
			->or_where('qr_token', $value)
			->group_end()
			->where('status', 1)
			->get($this->table)
			->row();
	}

	public function save_from_post()
	{
		$id = $this->input->post('qr_product_id');
		$product_name = trim((string) $this->input->post('product_name'));
		$batch_no = trim((string) $this->input->post('batch_no'));
		$existing = !empty($id) ? $this->get_by_id($id) : null;
		$composition_items = $this->collect_composition_items();
		$benefit_items = $this->collect_line_items('benefit_items');

		$data = array(
			'product_type' => trim((string) $this->input->post('product_type')),
			'product_name' => $product_name,
			'product_composition' => trim((string) $this->input->post('product_composition')),
			'composition_items' => json_encode($composition_items),
			'batch_no' => $batch_no,
			'manufacturing_date' => $this->format_date($this->input->post('manufacturing_date')),
			'expiry_date' => $this->format_date($this->input->post('expiry_date')),
			'crop_name' => trim((string) $this->input->post('crop_name')),
			'dose' => trim((string) $this->input->post('dose')),
			'benefits' => implode("\n", $benefit_items),
			'benefit_items' => json_encode($benefit_items),
			'manufacturer_address' => trim((string) $this->input->post('manufacturer_address')),
			'label_pdf_page' => (int) $this->input->post('label_pdf_page') ?: null,
			'status' => (int) $this->input->post('status'),
		);

		$image = $this->upload_product_image($existing);
		if ($image !== null) {
			$data['product_image'] = $image;
		}

		if (!empty($id)) {
			if ($existing && ($existing->product_name !== $product_name || $existing->batch_no !== $batch_no)) {
				$data['public_slug'] = $this->unique_slug($product_name, $batch_no, $id);
			}

			$data['updated_on'] = date('Y-m-d H:i:s');
			$this->db->where('qr_product_id', $id)->update($this->table, $data);
			return 2;
		}

		$data['public_slug'] = $this->unique_slug($product_name, $batch_no);
		$data['qr_token'] = $this->unique_token();
		$data['added_by'] = (int) $this->session->userdata('user_id');
		$data['added_on'] = date('Y-m-d H:i:s');
		$this->db->insert($this->table, $data);
		return 1;
	}

	public function delete($id)
	{
		return $this->db->where('qr_product_id', $id)->delete($this->table);
	}

	public function seed_default_products()
	{
		$products = $this->default_products();
		$inserted = 0;
		$updated = 0;

		foreach ($products as $product) {
			$exists = $this->db
				->where('product_name', $product['product_name'])
				->where('batch_no', $product['batch_no'])
				->get($this->table)
				->row();

			$data = $product;
			$data['composition_items'] = json_encode(array(array('label' => $product['product_composition'], 'value' => '')));
			$data['benefit_items'] = json_encode(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $product['benefits']))));
			$data['manufacturer_address'] = 'Near Fataka Badi, Borai Road, Village Borai, Dist - Durg (C.G) 491001';
			$data['status'] = 1;

			if ($exists) {
				$data['updated_on'] = date('Y-m-d H:i:s');
				$this->db->where('qr_product_id', $exists->qr_product_id)->update($this->table, $data);
				$updated++;
			} else {
				$data['public_slug'] = $this->unique_slug($product['product_name'], $product['batch_no']);
				$data['qr_token'] = $this->unique_token();
				$data['added_by'] = (int) $this->session->userdata('user_id');
				$data['added_on'] = date('Y-m-d H:i:s');
				$this->db->insert($this->table, $data);
				$inserted++;
			}
		}

		return array('inserted' => $inserted, 'updated' => $updated);
	}

	public function qr_url($product)
	{
		return $this->public_base_url() . 'qr/' . $product->public_slug;
	}

	public function qr_image_url($product, $size = 300)
	{
		return 'https://api.qrserver.com/v1/create-qr-code/?size=' . (int) $size . 'x' . (int) $size . '&data=' . rawurlencode($this->qr_url($product));
	}

	public function product_image_url($product)
	{
		if (!empty($product->product_image) && file_exists(FCPATH . 'uploads/qr_products/' . $product->product_image)) {
			return base_url('uploads/qr_products/' . $product->product_image);
		}

		return '';
	}

	public function composition_items($product)
	{
		$items = json_decode((string) $product->composition_items, true);
		if (is_array($items) && !empty($items)) {
			return $items;
		}

		if (!empty($product->product_composition)) {
			return array(array('label' => $product->product_composition, 'value' => ''));
		}

		return array();
	}

	public function benefit_items($product)
	{
		$items = json_decode((string) $product->benefit_items, true);
		if (is_array($items) && !empty($items)) {
			return array_filter(array_map('trim', $items));
		}

		return array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $product->benefits)));
	}

	private function public_base_url()
	{
		$base = base_url();
		$public = preg_replace('#/admin/?$#i', '/', rtrim($base, '/'));
		return rtrim($public ?: $base, '/') . '/';
	}

	private function collect_line_items($field)
	{
		$items = $this->input->post($field);
		if (!is_array($items)) {
			return array();
		}

		$clean = array();
		foreach ($items as $item) {
			$item = trim((string) $item);
			if ($item !== '') {
				$clean[] = $item;
			}
		}

		return $clean;
	}

	private function collect_composition_items()
	{
		$labels = $this->input->post('composition_label');
		$values = $this->input->post('composition_value');
		$items = array();

		if (!is_array($labels)) {
			return $items;
		}

		foreach ($labels as $index => $label) {
			$label = trim((string) $label);
			$value = isset($values[$index]) ? trim((string) $values[$index]) : '';
			if ($label !== '' || $value !== '') {
				$items[] = array('label' => $label, 'value' => $value);
			}
		}

		return $items;
	}

	private function upload_product_image($existing = null)
	{
		if (empty($_FILES['product_image']['name'])) {
			return $existing ? $existing->product_image : null;
		}

		$upload_path = FCPATH . 'uploads/qr_products/';
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0755, true);
		}

		$name = $_FILES['product_image']['name'];
		$extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
		$file_name = md5(microtime() . $name) . '.' . $extension;

		$config = array(
			'upload_path' => $upload_path,
			'allowed_types' => 'jpg|jpeg|png|webp',
			'file_name' => $file_name,
			'remove_spaces' => true,
		);

		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		if (!$this->upload->do_upload('product_image')) {
			return $existing ? $existing->product_image : null;
		}

		if ($existing && !empty($existing->product_image) && file_exists($upload_path . $existing->product_image)) {
			unlink($upload_path . $existing->product_image);
		}

		$upload = $this->upload->data();
		return $upload['file_name'];
	}

	private function format_date($date)
	{
		if (empty($date)) {
			return null;
		}

		$timestamp = strtotime($date);
		return $timestamp ? date('Y-m-d', $timestamp) : null;
	}

	private function unique_slug($product_name, $batch_no, $ignore_id = null)
	{
		$base = $this->slugify($product_name . '-' . str_replace('/', '-', $batch_no));
		$slug = $base;
		$count = 2;

		while ($this->slug_exists($slug, $ignore_id)) {
			$slug = $base . '-' . $count;
			$count++;
		}

		return $slug;
	}

	private function slug_exists($slug, $ignore_id = null)
	{
		$this->db->where('public_slug', $slug);
		if (!empty($ignore_id)) {
			$this->db->where('qr_product_id !=', $ignore_id);
		}
		return $this->db->get($this->table)->num_rows() > 0;
	}

	private function slugify($value)
	{
		$value = strtolower(trim($value));
		$value = preg_replace('/[^a-z0-9]+/', '-', $value);
		$value = trim($value, '-');
		return $value ?: 'qr-product';
	}

	private function unique_token()
	{
		do {
			$token = bin2hex(random_bytes(8));
		} while ($this->db->where('qr_token', $token)->get($this->table)->num_rows() > 0);

		return $token;
	}

	private function default_products()
	{
		return array(
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Active Grow', 'product_composition' => 'Humic Acid 6% (Liquid)', 'batch_no' => 'HML/01MAY26', 'manufacturing_date' => '2026-05-02', 'expiry_date' => '2031-05-02', 'crop_name' => 'Tomato', 'dose' => 'Three foliar applications at 1.250 ml/ha.', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps to maintain the strength of plant.\nIt helps plants to uptake nutrients from soil.\nIt maintains the fertility of the soil.\nIt helps to maintain the chlorophyll level of crop.", 'label_pdf_page' => 1),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Growup', 'product_composition' => 'Humic Acid 1.5% (Granules)', 'batch_no' => 'HAG01MAY26', 'manufacturing_date' => '2026-05-03', 'expiry_date' => '2031-05-03', 'crop_name' => 'Chilli', 'dose' => 'Two soil applications at 30 kg/ha.', 'benefits' => "It helps to promote root system of the plant.\nIt helps to increase shoot system of plant.", 'label_pdf_page' => 2),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Flora Max', 'product_composition' => 'Spirulina 10% (Liquid)', 'batch_no' => 'ST/01MAY26', 'manufacturing_date' => '2026-05-04', 'expiry_date' => '2031-05-04', 'crop_name' => 'Chilli & Tomato', 'dose' => 'Two foliar sprays at 750 ml/ha.', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps to maintain chlorophyll level of crop.\nIt helps to promote the uniform weight of fruits.\nIt increases flowering and fruiting.", 'label_pdf_page' => 3),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Newtree Booster', 'product_composition' => 'Ascophyllum nodosum 7% (Liquid)', 'batch_no' => 'ANL/01MAY26', 'manufacturing_date' => '2026-05-05', 'expiry_date' => '2031-05-05', 'crop_name' => 'Tomato', 'dose' => 'One soil application as drenching and three foliar applications at 2.5 l/ha.', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps to maintain the strength of plant.\nIt increases flowering and fruiting.", 'label_pdf_page' => 4),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Sampurna', 'product_composition' => 'Mixture of Seaweed extract; Humic and Fulvic acid, Amino acids and Vitamins (Liquid)', 'batch_no' => 'MFA/01LMAY26', 'manufacturing_date' => '2026-05-06', 'expiry_date' => '2031-05-06', 'crop_name' => 'Cotton', 'dose' => 'Two foliar applications at 2 l/ha.', 'benefits' => "It helps plants to uptake nutrients from soil.\nIt maintains the fertility of the soil.\nIt helps to maintain chlorophyll level of crop.", 'label_pdf_page' => 5),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Sampurna G', 'product_composition' => 'Mixture of Seaweed extract, Protein Hydrolysate and Humic acid (Granule)', 'batch_no' => 'PHHG/01MAY26', 'manufacturing_date' => '2026-05-08', 'expiry_date' => '2031-05-08', 'crop_name' => 'Groundnut', 'dose' => 'Two soil applications at 7.5 kg/ha.', 'benefits' => "It helps to promote root system of the plant.", 'label_pdf_page' => 6),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Root Gainer', 'product_composition' => 'Mixture of Humic acid and Seaweed extract (Powder)', 'batch_no' => 'MHSP/01MAY26', 'manufacturing_date' => '2026-05-09', 'expiry_date' => '2031-05-09', 'crop_name' => 'Green gram', 'dose' => 'Two soil applications at 1.5 kg/ha.', 'benefits' => "Promotes overall growth of plant and balances plant nutrition.\nIncreases immunity power in plant and promotes root system.\nImproves uptake of micronutrients.", 'label_pdf_page' => 7),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Chamatkar', 'product_composition' => 'Humic Acid 51% (Granular)', 'batch_no' => 'HG/01MAY26', 'manufacturing_date' => '2026-05-10', 'expiry_date' => '2031-05-10', 'crop_name' => 'Green Gram', 'dose' => 'Two soil applications at 1.5 kg/ha.', 'benefits' => "It helps to promote root system of the plant.\nIt helps to increase shoot system of plant.", 'label_pdf_page' => 8),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Hike Pro', 'product_composition' => 'Humic acid and Fulvic acid 19.5% (Liquid)', 'batch_no' => 'HFL/01MAY26', 'manufacturing_date' => '2026-05-11', 'expiry_date' => '2031-05-11', 'crop_name' => '', 'dose' => '', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps plants to uptake nutrients from soil.\nIt maintains the fertility of the soil.", 'label_pdf_page' => 9),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Dhurandhar', 'product_composition' => 'Humic acid and Fulvic acid 85% (Powder)', 'batch_no' => 'HFP/01MAY26', 'manufacturing_date' => '2026-05-12', 'expiry_date' => '2031-05-12', 'crop_name' => 'Green gram', 'dose' => 'Two soil applications at 1.5 kg/ha.', 'benefits' => "Promotes overall growth of plant and balances plant nutrition.\nIncreases immunity power in plant and promotes root system.", 'label_pdf_page' => 10),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'UFO', 'product_composition' => 'Humic Acids 40% (Powder)', 'batch_no' => 'HAP/01MAY26', 'manufacturing_date' => '2026-05-13', 'expiry_date' => '2031-05-13', 'crop_name' => 'Green gram', 'dose' => 'Two soil applications at 1.5 kg/ha.', 'benefits' => "Promotes overall growth of plant and balances plant nutrition.\nIncreases immunity power in plant and promotes root system.", 'label_pdf_page' => 11),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Dhani Gold', 'product_composition' => 'Humic Acid 1.2% (Granules)', 'batch_no' => 'HAG/001MAY26', 'manufacturing_date' => '2026-05-15', 'expiry_date' => '2031-05-15', 'crop_name' => 'Soyabean, Potato, Chilli and Paddy', 'dose' => 'As given in product label table.', 'benefits' => "It helps to promote root system of the plant.\nIt helps to increase shoot system of plant.", 'label_pdf_page' => 12),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Bhumi Sutra', 'product_composition' => 'Sargassum tenerrimum 1.2% (Granules)', 'batch_no' => 'STG/01MAY26', 'manufacturing_date' => '2026-05-17', 'expiry_date' => '2031-05-17', 'crop_name' => 'Tomato and Rice', 'dose' => 'Rice: two soil applications at 15 kg/ha. Tomato: two soil applications at 17.5 kg/ha.', 'benefits' => '', 'label_pdf_page' => 13),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Root Max', 'product_composition' => 'Ascophyllum nodosum 90% (Flakes)', 'batch_no' => 'ANF/01MAY26', 'manufacturing_date' => '2026-05-19', 'expiry_date' => '2031-05-19', 'crop_name' => 'Tomato', 'dose' => 'Three foliar applications at 750 g/ha.', 'benefits' => "Promotes overall growth of plant and balances plant nutrition.\nIt converts unavailable micronutrients into available form.\nIt improves the uptake of micronutrients.\nIncreases root growth vigorously.\nFastens crop maturity.", 'label_pdf_page' => 14),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Multibooster', 'product_composition' => 'Sargassum tenerrimum 10% (Liquid)', 'batch_no' => 'STL/01MAY26', 'manufacturing_date' => '2026-05-20', 'expiry_date' => '2031-05-20', 'crop_name' => '', 'dose' => '', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps to maintain chlorophyll level of crop.\nIt increases flowering and fruiting.", 'label_pdf_page' => 15),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Grow Max', 'product_composition' => 'Ascophyllum nodosum 20% (Liquid)', 'batch_no' => 'ASPN/100MAY26', 'manufacturing_date' => '2026-05-23', 'expiry_date' => '2031-05-23', 'crop_name' => '', 'dose' => '', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps plants to uptake nutrients from soil.\nIt maintains the fertility of the soil.", 'label_pdf_page' => 16),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Dhan Vita', 'product_composition' => 'Ascophyllum nodosum 22% (Liquid)', 'batch_no' => 'ASPN22L/01MAY26', 'manufacturing_date' => '2026-05-25', 'expiry_date' => '2031-05-25', 'crop_name' => '', 'dose' => '', 'benefits' => "It helps to promote roots and shoot system of plant.\nIt helps to maintain chlorophyll level of crop.", 'label_pdf_page' => 17),
			array('product_type' => 'Bio Stimulant', 'product_name' => 'Root Mantra', 'product_composition' => 'Humalite 100% (Granular Powder)', 'batch_no' => 'HGP/01MAY26', 'manufacturing_date' => '2026-05-29', 'expiry_date' => '2031-05-29', 'crop_name' => 'Ridge gourd', 'dose' => 'One soil application at 112.5 kg/ha.', 'benefits' => "Promotes overall growth of plant and balances plant nutrition.\nIncreases immunity power in plant and promotes root system.\nImproves uptake of micronutrients.\nIncreases root growth vigorously.\nFastens crop maturity.", 'label_pdf_page' => 18),
		);
	}
}
