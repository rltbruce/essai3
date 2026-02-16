<?php
namespace App\Traits\Controllers;

trait Request {
    private array $methods = [];
    private array $roles = [];
    private bool $shouldBeLoggedIn = false;
    private array $whitelist = [];
    private bool $authorizedByCallback = true;
    
    private function getMethod(): string {
        return $_SERVER['REQUEST_METHOD'];
    }

    private function isMethod(string $method): bool {
        return strtolower($this->getMethod()) === strtolower($method);
    }

    private function middleware(array $methods, bool $shouldBeLoggedIn = false, array $roles = []): self {
        $this->methods = $methods;
        $this->shouldBeLoggedIn = $shouldBeLoggedIn;
        $this->roles = $roles;
        
        return $this;
    }

    private function security(array $whitelist, ?callable $callback = null): self {
        $this->whitelist = $whitelist;
        $this->authorizedByCallback = $callback ? $callback() : true;
        return $this;
    }

    private function init(): void {
        if (!in_array($this->getMethod(), $this->methods)) {
            echo $this->response()
                ->setStatusCode(405)
                ->setJSON([
                    "error" => "Method not allowed"
                ])->send();

            exit;
        }

        if (
            $this->shouldBeLoggedIn
            && !$this->session->userdata('isUserLoggedIn')
        ) {
            echo $this->response()
                ->setStatusCode(301)
                ->redirect(site_url("/users/login"))
                ->send();

            exit;
        }elseif(
            $this->shouldBeLoggedIn
            && !in_array($this->session->userdata('userRole'), $this->roles)
        ) {
            echo $this->response()
                ->setStatusCode(401)
                ->setJSON([
                    "error" => "Unauthorized"
                ])->send();

            exit;
        }

        if (count($this->whitelist) > 0 && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $is_allowed = false;
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            // check if ips are in whitelist
            foreach ($ips as $ip) {
                if (in_array($ip, $this->whitelist)) {
                    $is_allowed = true;
                    break;
                }
            }
            if (!$is_allowed) {
                echo $this->response()
                    ->setStatusCode(401)
                    ->setJSON([
                        "error" => "Unauthorized"
                    ])->send();

                exit;
            }
        }elseif(count($this->whitelist) > 0) {
            echo $this->response()
                ->setStatusCode(401)
                ->setJSON([
                    "error" => "Unauthorized"
                ])->send();

            exit;
        }

        if (!$this->authorizedByCallback) {
            echo $this->response()
                ->setStatusCode(401)
                ->setJSON([
                    "error" => "Unauthorized by callback"
                ])->send();

            exit;
        }
    }
}
