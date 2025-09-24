<?php

namespace App\Services\Dashboard;

use App\Repositories\AdminRepository;

class AdminService
{
    public function __construct(protected AdminRepository $adminRepository) {}

    public function create($request)
    {
        return $this->adminRepository->create($request);
    }

    public function update($model, $request)
    {
        return $this->adminRepository->update($model, $request);
    }

    public function delete($model)
    {
        return $this->adminRepository->delete($model);
    }

    public function activation($model)
    {
        $status = $model->is_active == 1 ? 0 : 1;

        return $this->adminRepository->activation($model, ['is_active' => $status]);
    }
}
