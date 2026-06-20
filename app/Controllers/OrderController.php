<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\DuplicateRecordException;
use App\Repositories\OrderRepository;

class OrderController
{
    private function repository(): OrderRepository
    {
        $config = require __DIR__ . '/../../config/database.php';
        $pdo = (new Database($config))->getConnection();
        return new OrderRepository($pdo);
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

        $orders = $repo->getPaginated($q, $perPage, $offset, $sort, $direction);

        view('orders/index', compact('orders', 'q', 'page', 'perPage', 'total', 'totalPages', 'sort', 'direction'));
    }

    public function create(): void
    {
        $errors = [];
        $old = ['order_code' => '', 'customer_name' => '', 'customer_email' => '', 'total_amount' => 0, 'status' => 'pending'];
        view('orders/create', compact('errors', 'old'));
    }

    public function store(): void
    {
        $values = [
            'order_code' => trim($_POST['order_code'] ?? ''),
            'customer_name' => trim($_POST['customer_name'] ?? ''),
            'customer_email' => trim($_POST['customer_email'] ?? ''),
            'total_amount' => (float) ($_POST['total_amount'] ?? 0),
            'status' => trim($_POST['status'] ?? 'pending'),
        ];

        $errors = [];
        $allowedStatuses = ['pending', 'paid', 'cancelled', 'shipped'];

        if ($values['order_code'] === '') {
            $errors['order_code'] = 'Vui lòng nhập mã đơn hàng.';
        }

        if ($values['customer_name'] === '') {
            $errors['customer_name'] = 'Vui lòng nhập tên khách hàng.';
        }

        if ($values['customer_email'] !== '' && !filter_var($values['customer_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['customer_email'] = 'Email khách hàng không đúng định dạng.';
        }

        if ($values['total_amount'] < 0) {
            $errors['total_amount'] = 'Tổng tiền không được âm.';
        }

        if (!in_array($values['status'], $allowedStatuses, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        if (!empty($errors)) {
            $old = $values;
            view('orders/create', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->create($values);
            flash_set('success', 'Đơn hàng đã được tạo thành công.');
            redirect('/orders');
        } catch (DuplicateRecordException $e) {
            $errors['order_code'] = 'Mã đơn hàng này đã tồn tại.';
            $old = $values;
            view('orders/create', compact('errors', 'old'));
        } catch (\Exception $e) {
            error_log($e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $order = $this->repository()->findById($id);

        if (!$order) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $errors = [];
        $old = [
            'id' => $order['id'],
            'order_code' => $order['order_code'],
            'customer_name' => $order['customer_name'],
            'customer_email' => $order['customer_email'] ?? '',
            'total_amount' => $order['total_amount'],
            'status' => $order['status'],
        ];

        view('orders/edit', compact('errors', 'old'));
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $values = [
            'order_code' => trim($_POST['order_code'] ?? ''),
            'customer_name' => trim($_POST['customer_name'] ?? ''),
            'customer_email' => trim($_POST['customer_email'] ?? ''),
            'total_amount' => (float) ($_POST['total_amount'] ?? 0),
            'status' => trim($_POST['status'] ?? 'pending'),
        ];

        $errors = [];
        $allowedStatuses = ['pending', 'paid', 'cancelled', 'shipped'];

        if ($values['order_code'] === '') {
            $errors['order_code'] = 'Vui lòng nhập mã đơn hàng.';
        }

        if ($values['customer_name'] === '') {
            $errors['customer_name'] = 'Vui lòng nhập tên khách hàng.';
        }

        if ($values['customer_email'] !== '' && !filter_var($values['customer_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['customer_email'] = 'Email khách hàng không đúng định dạng.';
        }

        if ($values['total_amount'] < 0) {
            $errors['total_amount'] = 'Tổng tiền không được âm.';
        }

        if (!in_array($values['status'], $allowedStatuses, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        $old = array_merge(['id' => $id], $values);

        if (!empty($errors)) {
            view('orders/edit', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->update($id, $values);
            flash_set('success', 'Đơn hàng đã được cập nhật thành công.');
            redirect('/orders');
        } catch (DuplicateRecordException $e) {
            $errors['order_code'] = 'Mã đơn hàng này đã tồn tại.';
            view('orders/edit', compact('errors', 'old'));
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
            flash_set('success', 'Đơn hàng đã được xóa thành công.');
        } catch (\Exception $e) {
            error_log($e->getMessage());
            flash_set('error', 'Không thể xóa đơn hàng.');
        }

        redirect('/orders');
    }
}
