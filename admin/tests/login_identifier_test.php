<?php
// Run with: php admin/tests/login_identifier_test.php
class CI_model {}
class CI_Controller {}
class TestInput {
    public $values = [];
    public function post($key) { return $this->values[$key] ?? null; }
}
class TestDb {
    public $records = [], $field, $value;
    public function select($columns) { return $this; }
    public function where($field, $value) { $this->field = $field; $this->value = $value; return $this; }
    public function limit($count) { return $this; }
    public function get($table) { return $this; }
    public function result() {
        return array_map(function ($record) { return (object)$record; }, array_values(array_filter($this->records, function ($record) {
            return $record[$this->field] === $this->value;
        })));
    }
}
class TestValidation { public function set_message($rule, $message) {} }
define('BASEPATH', __DIR__);
require __DIR__ . '/../application/models/Login_model.php';
require __DIR__ . '/../application/controllers/Login.php';
$input = new TestInput();
$db = new TestDb();
$db->records = [
    ['m_emp_id' => 1, 'm_emp_email' => 'user@example.com', 'm_emp_mobile' => '9876543210', 'm_emp_password' => 'test', 'm_login_type' => 0, 'm_emp_roll' => 4],
    ['m_emp_id' => 2, 'm_emp_email' => 'other@example.com', 'm_emp_mobile' => '9999999999', 'm_emp_password' => 'other', 'm_login_type' => 0, 'm_emp_roll' => 3],
];
$model = new Login_model(); $model->input = $input; $model->db = $db;
$controller = new Login(); $controller->form_validation = new TestValidation();
foreach (['user@example.com', '9876543210'] as $identifier) {
    $input->values = ['login_email' => $identifier, 'login_pass' => 'test'];
    $result = $model->validate_user();
    if (!is_array($result) || $result[0]->m_emp_id !== 1 || isset($result[0]->m_emp_password)) throw new Exception('Valid login failed');
}
$input->values['login_pass'] = 'wrong';
if ($model->validate_user() !== 'invalid') throw new Exception('Wrong password accepted');
$db->records[1]['m_emp_mobile'] = '9876543210';
$input->values['login_pass'] = 'test';
if ($model->validate_user() !== 'invalid') throw new Exception('Duplicate mobile accepted');
foreach (['user@example.com' => true, '9876543210' => true, 'bad-email' => false, '12345' => false, '123456789a' => false] as $value => $expected) {
    if ($controller->valid_login_identifier((string)$value) !== $expected) throw new Exception('Identifier validation failed');
}
echo "Email, mobile, password, duplicate and identifier validation checks passed\n";
