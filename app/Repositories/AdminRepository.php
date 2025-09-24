<?php

namespace App\Repositories;

use App\DTO\Dashboard\AdminDTO;
use App\Models\Admin;

class AdminRepository
{
    /**
     * AdminRepository constructor.
     */
    public function __construct(protected Admin $admin) {}

    public function create(AdminDTO $adminDTO)
    {
        $data = $adminDTO->toArray();

        return $this->admin->create($data);
    }

    public function update($model, AdminDTO $adminDTO)
    {
        $data = $adminDTO->toArray();
        $filteredData = array_filter($data, fn ($value) => ! is_null($value));

        return $model->update($filteredData);
    }

    public function delete($model)
    {
        $model->delete();

        return true;
    }

    public function activation($model, $data)
    {
        $model->update($data);

        return true;
    }
}
