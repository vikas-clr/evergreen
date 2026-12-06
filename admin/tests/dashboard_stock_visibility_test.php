<?php
// Run with: php -d error_reporting=24575 admin/tests/dashboard_stock_visibility_test.php
class CI_model {}
class StockResult {
    private $rows;
    public function __construct($rows = []) { $this->rows = $rows; }
    public function result() { return $this->rows; }
}
class StockDatabase {
    public $stockQueries = 0;
    public function query($sql, $parameters = []) { return new StockResult(); }
    public function select($value) { return $this; }
    public function from($value) { return $this; }
    public function get() {
        $this->stockQueries++;
        return new StockResult([(object)['m_pro_name' => 'Stock test product', 'm_pro_stock' => 12345]]);
    }
}
class StockSession {
    private $type;
    private $role;
    public function __construct($type, $role) { $this->type = $type; $this->role = $role; }
    public function userdata($key) { return ['user_type' => $this->type, 'user_id' => 125, 'roll_id' => $this->role][$key] ?? null; }
}
class StockHrModel {
    public function get_emp_salecount($id, $role, $month = '') { return ['comm_amt' => 330]; }
}
function site_url($path) { return $path; }
function base_url($path) { return $path; }
require __DIR__ . '/../application/models/General_model.php';
class StockDashboardModel extends General_model {
    public function build_product_query($month, $operator, $emp_ids = []) { return []; }
}
class DashboardRenderer {
    public $session;
    public function view($name) {}
    public function render($alldata) {
        $for_month = '2026-12';
        ob_start();
        include __DIR__ . '/../application/views/dashboard.php';
        return ob_get_clean();
    }
}
foreach ([[1, 0, true], [0, 4, false], [0, 3, false], [0, 2, false], [0, 1, false]] as [$type, $role, $admin]) {
    $model = new StockDashboardModel();
    $model->db = new StockDatabase();
    $model->session = new StockSession($type, $role);
    $model->Hr_model = new StockHrModel();
    $data = $model->get_dashboard_counts('2026-12');
    $renderer = new DashboardRenderer();
    $renderer->session = $model->session;
    $html = $renderer->render($data);
    $hasChart = strpos($html, 'id="stockDonutChart"') !== false;
    $hasScript = strpos($html, 'const stockDonutChart') !== false;
    $hasStockData = strpos($html, 'Stock test product') !== false;
    if ($hasChart !== $admin || $hasScript !== $admin || $hasStockData !== $admin || $model->db->stockQueries !== (int)$admin) {
        fwrite(STDERR, "Stock visibility failed for user type $type, role $role\n");
        exit(1);
    }
    if (strpos($html, 'productPieChart') === false || strpos($html, 'productmonthlyPieChart') === false) {
        fwrite(STDERR, "Sales charts missing for user type $type, role $role\n");
        exit(1);
    }
}
echo "Admin-only stock data and chart visibility passed for administrator and four employee roles\n";
