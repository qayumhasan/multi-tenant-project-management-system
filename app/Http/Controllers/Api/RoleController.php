<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Http\Request;
use Silber\Bouncer\Database\Role;
use Silber\Bouncer\Database\Ability;
use Bouncer;

class RoleController extends Controller
{
    function __construct(protected RoleRepositoryInterface $roleRepository){}
    public function index()
    {
        if (!Bouncer::can('role-view')) {
            abort(403, 'Unauthorized');
        }
        $roles = $this->roleRepository->getRoles();
        return response()->json($roles);
    }

    public function store(Request $request)
    {
        if (!Bouncer::can('role-create')) {
            abort(403, 'Unauthorized');
        }
       return $this->roleRepository->store($request);
    }

    public function permissions()
    {
        return response()->json(Ability::select('id', 'name', 'title')->get());
    }

}
