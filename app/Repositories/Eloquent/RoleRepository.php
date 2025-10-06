<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Services\RouteInspector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Bouncer;
use Silber\Bouncer\Database\Role;
use Silber\Bouncer\Database\Ability;

class RoleRepository implements RoleRepositoryInterface
{

    public function getRoles()
    {
        return Role::withCount('abilities')->latest()->get();
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,title',
        ]);
        try {
            DB::beginTransaction();
            $permissionNames = $request->input('permissions', []);
            $snakeTitle = Str::snake($request->get('name'));
            $role = new Role;
            $role->title = $request->get('name');
            $role->name = $snakeTitle;
            $role->save();
            Bouncer::allow($snakeTitle)->to($request->input('permissions', []));
            DB::commit();
            return response()->json($role);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Role $role, Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,title,' . $role->id,
        ]);
        try {
            DB::beginTransaction();
            $permissionNames = $request->input('permissions', []);
            $snakeTitle = Str::snake($request->get('name'));
            $role->title = $request->get('name');
            $role->name = $snakeTitle;
            $role->save();
            $permissionIds = Ability::whereIn('name', $permissionNames)->pluck('id')->toArray();
            $role->abilities()->sync($permissionIds);
            Bouncer::refreshFor($role);
            DB::commit();
            return redirect()->back()->with('success', 'Role Updated Successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Something went wrong: ' . $e->getMessage());
        }
    }

    public function getPermissions()
    {
        return Ability::all();
    }

}
