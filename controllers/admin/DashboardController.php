<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseAdminController.php';

class DashboardController extends BaseAdminController
{
    public function index(): void
    {
        $this->render('dashboard', ['title' => 'Trang tổng quan', 'page' => 'dashboard']);
    }
}