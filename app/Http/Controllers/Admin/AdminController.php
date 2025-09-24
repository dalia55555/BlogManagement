<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\AdminDataTable;
use App\DTO\Dashboard\AdminDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Admin\ProfileRequest;
use App\Http\Requests\Admin\Admin\StoreRequest;
use App\Http\Requests\Admin\Admin\UpdateRequest;
use App\Models\Admin;
use App\Services\Dashboard\AdminService;

class AdminController extends Controller
{
    public function __construct(protected AdminService $adminService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(AdminDataTable $dataTable)
    {
        return $dataTable->render('dashboard.admins.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $adminDTO = AdminDTO::from($request->validated());
        $this->adminService->create($adminDTO);

        return redirect()->route('admin.admins.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        return view('dashboard.admins.edit', ['admin' => $admin]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Admin $admin)
    {
        $adminDTO = AdminDTO::from($request->validated());
        $this->adminService->update($admin, $adminDTO);

        return redirect()->route('admin.admins.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        if (auth()->id() == $admin->id) {
            alert()->error(__('You cannot delete your account.'));
            return back();
        }

        $this->adminService->delete($admin);

        return back();
    }

    public function changeStatus(Admin $admin)
    {
        $this->adminService->activation($admin);

        return back();
    }

    public function editProfile()
    {
        return view('dashboard.admins.profile', ['admin' => auth()->user()]);
    }

    public function updateProfile(ProfileRequest $request)
    {
        $admin = auth()->user();
        $adminDTO = AdminDTO::from($request->validated());
        $this->adminService->update($admin, $adminDTO);

        return back();
    }
}
