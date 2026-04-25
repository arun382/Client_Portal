<?php

declare(strict_types=1);

class DashboardController
{
    public function index(): void
    {
        require_login();
        $tenant = (new Tenant())->find(tenant_id());
        render('dashboard/index', ['title' => 'Dashboard', 'tenant' => $tenant]);
    }
}

