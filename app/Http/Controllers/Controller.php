<?php

namespace App\Http\Controllers;
use Auth;
use App\Permission;
use App\Role;
use App\User;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    function permission_verify($permission_name) {
        // get role
        $role_id = Auth::user()->role;
        // $role_id = 3;
        if($role_id == 0) {
            return true;
        }
        $role_data = Role::where('id', $role_id)->first(array('permission_name'))->permission_name;
        $role_data = explode(", ", $role_data);

        if(in_array($permission_name, $role_data)) {
            return true;
        }
        return false;

    }

}
