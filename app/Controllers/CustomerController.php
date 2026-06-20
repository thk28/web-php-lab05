<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\DuplicateRecordException;
use App\Repositories\CustomerRepository;

class CustomerController
{
    private function repository(): CustomerRepository
    {
        $config = require __DIR__ . '/../../config/database.php';
        $pdo = (new Database($config))->getConnection();
        return new CustomerRepository($pdo);
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $sort = $_GET['sort'] ?? 'created_at';
        $direction = $_GET['direction'] ?? 'desc';
        $offset = ($page - 1) * $perPage;

        $repo = $this->repository();
        $total = $repo->countAll($q);
        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $offset = ($page - 1) * $perPage;
        }

        $customers = $repo->getPaginated($q, $perPage, $offset, $sort, $direction);

        view('customers/index', compact('customers', 'q', 'page', 'perPage', 'total', 'totalPages', 'sort', 'direction'));
    }

    public function create(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => '', 'phone' => '', 'status' => 'new'];
        view('customers/create', compact('errors', 'old'));
    }

    public function store(): void
    {
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('customers/create', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->create($data['values']);
            flash_set('success', 'Khách hàng đã được tạo thành công.');
            redirect('/customers');
        } catch (DuplicateRecordException $e) {
            $errors['email'] = 'Email này đã tồn tại trong hệ thống.';
            view('customers/create', compact('errors', 'old'));
        } catch (\Exception $e) {
            error_log($e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $customer = $this->repository()->findById($id);

        if (!$customer) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $errors = [];
        $old = [
            'id' => $customer['id'],
            'name' => $customer['name'],
            'email' => $customer['email'],
            'phone' => $customer['phone'] ?? '',
            'status' => $customer['status'],
        ];

        view('customers/edit', compact('errors', 'old'));
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = array_merge(['id' => $id], $data['values']);

        if (!empty($errors)) {
            view('customers/edit', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->update($id, $data['values']);
            flash_set('success', 'Khách hàng đã được cập nhật thành công.');
            redirect('/customers');
        } catch (DuplicateRecordException $e) {
            $errors['email'] = 'Email này đã tồn tại trong hệ thống.';
            view('customers/edit', compact('errors', 'old'));
        } catch (\Exception $e) {
            error_log($e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $this->repository()->delete($id);
            flash_set('success', 'Khách hàng đã được xóa thành công.');
        } catch (\Exception $e) {
            error_log($e->getMessage());
            flash_set('error', 'Không thể xóa khách hàng.');
        }

        redirect('/customers');
    }

    private function validate(array $input): array
    {
        $values = [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
            'status' => trim($input['status'] ?? 'new'),
        ];

        $errors = [];
        $allowedStatuses = ['new', 'contacted', 'qualified', 'lost'];

        if ($values['name'] === '') {
            $errors['name'] = 'Vui lòng nhập họ tên.';
        }

        if ($values['email'] === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }

        if (!in_array($values['status'], $allowedStatuses, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        return ['values' => $values, 'errors' => $errors];
    }
}
