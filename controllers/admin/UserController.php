<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseAdminController.php';
require_once PROJECT_ROOT . '/dao/UserDAO.php';

class UserController extends BaseAdminController
{
    public function index(): void
    {
        $users = [];
        $error = '';
        try {
            $users = (new UserDAO())->getAll();
        } catch (PDOException $exception) {
            $error = 'Không thể tải danh sách người dùng.';
        }
        $this->render('user/index', [
            'title' => 'Quản lý người dùng',
            'page' => 'user',
            'users' => $users,
            'dataReady' => true,
            'error' => $error,
        ]);
    }
}