<?php
namespace Core;

class App
{
    private $router;

    public function __construct()
    {
        $this->router = require ROOT_PATH . '/config/routes.php';
    }

    public function run($path)
    {
        try {
            // Loại bỏ tên thư mục gốc khỏi path
            $basePath = str_replace('/', '\/', BASE_URL);
            $path = preg_replace('/^' . $basePath . '/', '', $path);

            // Nếu path rỗng, đặt thành '/'
            if (empty($path)) {
                $path = '/';
            }

            // Xử lý route cho trang lỗi 403
            if ($path === '/403') {
                $this->show403();
                return;
            }

            // Xử lý request, tìm route phù hợp
            $params = $this->router->match($path);

            if ($params === false) {
                $this->show404();
                return;
            }

            // Tạo tên controller đầy đủ
            $controller = ucfirst($params['controller']);
            $controllerClass = "App\\Controllers\\{$controller}Controller";

            // Kiểm tra xem controller có tồn tại không
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass();
                $action = $params['action'];

                // Kiểm tra xem action có tồn tại trong controller không
                if (method_exists($controllerInstance, $action)) {
                    $actionParams = $params['params'] ?? [];
                    // Truyền params theo thứ tự nếu là associative array
                    if (!empty($actionParams)) {
                        call_user_func_array([$controllerInstance, $action], array_values($actionParams));
                    } else {
                        call_user_func([$controllerInstance, $action]);
                    }
                } else {
                    $this->show404();
                }
            } else {
                $this->show404();
            }
        } catch (\Exception $e) {
            error_log($e->getMessage());
            $this->show500($e->getMessage());
        }
    }

    // Hiển thị trang 404
    protected function show404()
    {
        http_response_code(404);
        require_once ROOT_PATH . "/src/App/Views/404.php";
        exit();
    }

    // Hiển thị trang 403
    protected function show403()
    {
        http_response_code(403);
        require_once ROOT_PATH . "/src/App/Views/403.php";
        exit();
    }

    // Hiển thị trang 500
    protected function show500($message = '')
    {
        http_response_code(500);
        require_once ROOT_PATH . "/src/App/Views/500.php";
        exit();
    }
}
