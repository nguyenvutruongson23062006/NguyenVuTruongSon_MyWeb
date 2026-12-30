<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseAdminController.php';
require_once PROJECT_ROOT . '/dao/CategoryDAO.php';

class CategoryController extends BaseAdminController
{
    public function index(): void
    {
        $categories = [];
        $error = '';
        try {
            $categories = (new CategoryDAO())->getAll();
        } catch (PDOException $exception) {
            $error = 'Không thể tải danh sách danh mục.';
        }
        $this->render('category/index', [
            'title' => 'Quản lý danh mục', 'page' => 'category',
            'categories' => $categories, 'dataReady' => true, 'error' => $error,
        ]);
    }

    public function create(): void
    {
        $this->form('create');
    }

    public function store(): void
    {
        if (!$this->postOnly()) {
            return;
        }
        [$category, $old, $error] = $this->readForm();
        if ($error === '') {
            try {
                if ((new CategoryDAO())->insert($category)) {
                    $this->redirect('created');
                }
                $error = 'Không thể thêm danh mục.';
            } catch (PDOException $exception) {
                $error = 'Không thể thêm danh mục. Kiểm tra slug có bị trùng không.';
            }
        }
        $this->form('create', $category, $old, $error);
    }

    public function edit(): void
    {
        $id = $this->positiveId($_GET['id'] ?? null);
        if ($id === null) {
            $this->redirect('not_found');
        }
        try {
            $category = (new CategoryDAO())->getById($id);
        } catch (PDOException $exception) {
            $this->render('category/index', [
                'title' => 'Quản lý danh mục', 'page' => 'category',
                'categories' => [], 'dataReady' => true, 'error' => 'Không thể tải danh mục.',
            ]);
            return;
        }
        if ($category === null) {
            $this->redirect('not_found');
        }
        $this->form('edit', $category);
    }

    public function update(): void
    {
        if (!$this->postOnly()) {
            return;
        }
        $id = $this->positiveId($_POST['id'] ?? null);
        if ($id === null) {
            $this->redirect('not_found');
        }
        [$category, $old, $error] = $this->readForm();
        $category->id = $id;
        try {
            $dao = new CategoryDAO();
            if ($dao->getById($id) === null) {
                $this->redirect('not_found');
            }
            if ($error === '' && $dao->update($category)) {
                $this->redirect('updated');
            }
        } catch (PDOException $exception) {
            $error = 'Không thể cập nhật danh mục. Kiểm tra slug có bị trùng không.';
        }
        $this->form('edit', $category, $old, $error ?: 'Không thể cập nhật danh mục.');
    }

    public function delete(): void
    {
        if (!$this->postOnly()) {
            return;
        }
        $id = $this->positiveId($_POST['id'] ?? null);
        if ($id === null) {
            $this->redirect('not_found');
        }
        try {
            $deleted = (new CategoryDAO())->delete($id);
            $this->redirect($deleted ? 'deleted' : 'not_found');
        } catch (PDOException $exception) {
            $this->redirect('delete_failed');
        }
    }

    private function form(string $mode, ?Category $category = null, array $old = [], string $error = ''): void
    {
        $this->render('category/' . $mode, [
            'title' => $mode === 'create' ? 'Thêm danh mục' : 'Cập nhật danh mục',
            'page' => 'category', 'category' => $category, 'old' => $old,
            'error' => $error, 'canSubmit' => true,
        ]);
    }

    private function readForm(): array
    {
        $text = static fn(string $key): string => is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
        $old = [
            'name' => $text('name'), 'slug' => $text('slug'),
            'description' => $text('description'), 'image' => $text('image'),
            'status' => $text('status'),
        ];
        $category = new Category($old['name']);
        $category->slug = $old['slug'] === '' ? null : $old['slug'];
        $category->description = $old['description'] === '' ? null : $old['description'];
        $category->image = $old['image'] === '' ? null : $old['image'];
        $category->status = $old['status'] === '0' ? 0 : 1;
        $length = static fn(string $value): int => function_exists('mb_strlen')
            ? mb_strlen($value, 'UTF-8') : strlen($value);
        $error = '';
        if ($old['name'] === '') {
            $error = 'Tên danh mục không được để trống.';
        } elseif ($length($old['name']) > 100 || $length($old['slug']) > 150 || $length($old['image']) > 255) {
            $error = 'Tên, slug hoặc đường dẫn hình ảnh vượt quá độ dài cho phép.';
        } elseif (!in_array($old['status'], ['0', '1'], true)) {
            $error = 'Trạng thái không hợp lệ.';
        }
        return [$category, $old, $error];
    }

    private function positiveId(mixed $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }

    private function postOnly(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Phương thức không được hỗ trợ.';
            return false;
        }
        return true;
    }

    private function redirect(string $message): void
    {
        header('Location: index.php?page=category&mess=' . rawurlencode($message), true, 303);
        exit;
    }
}