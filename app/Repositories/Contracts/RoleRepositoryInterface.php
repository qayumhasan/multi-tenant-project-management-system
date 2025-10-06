<?php

namespace App\Repositories\Contracts;
use Illuminate\Http\Request;
use Silber\Bouncer\Database\Role;

interface RoleRepositoryInterface
{
    public function store(Request $request);
    public function update(Role $role, Request $request);
    public function getPermissions();
}
