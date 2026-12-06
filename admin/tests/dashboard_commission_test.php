<?php
// Run with: php admin/tests/dashboard_commission_test.php
class CI_model {}
class FakeResult {
    public function result() { return []; }
}
class FakeDatabase {
    public function query($sql, $parameters = []) { return new FakeResult(); }
    public function select($value) { return $this; }
    public function from($value) { return $this; }
    public function join($table, $condition, $type = '') { return $this; }
    public function where_in($field, $values) { return $this; }
    public function group_by($value) { return $this; }
    public function get() { return new FakeResult(); }
}
class FakeSession {
    public function userdata($key) {
        return ['user_type' => 0, 'user_id' => 125, 'roll_id' => 4][$key] ?? null;
    }
}
class FakeHrModel {
    public function get_emp_salecount($id, $role, $month = '') {
        return ['total_sale' => 3, 'total_kit_sale' => 3, 'comm_amt' => $month === '' ? 990 : 330];
    }
}
require __DIR__ . '/../application/models/General_model.php';
$model = new General_model();
$model->db = new FakeDatabase();
$model->session = new FakeSession();
$model->Hr_model = new FakeHrModel();
$dashboard = $model->get_dashboard_counts('2026-12');
if ($dashboard->Earning->total_comm_amt !== 990 || $dashboard->Earning->monthly_comm_amt !== 330) {
    fwrite(STDERR, "Dashboard commission mapping failed\n");
    exit(1);
}
echo "Dashboard total and monthly commission mapping passed\n";
