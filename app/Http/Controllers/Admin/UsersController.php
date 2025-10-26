<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

use function Laravel\Prompts\search;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');
        $search = $request->input('search');
        if($search)
        {
            $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");

            // $query->where(function($q) use ($search) {
            //     $q->where('name', 'like', "%{$search}%")
            //       ->orWhere('email', 'like', "%{$search}%")
            //       ->orWhereHas('role', function($roleQuery) use ($search) {
            //           $roleQuery->where('name', 'like', "%{$search}%");
            //       });
            // });
        }

        $users = $query->paginate(9);


        return view('admin.pages.users', compact('users'));
    }


    // upgrade user to staff
    public function upgradeToStaff(Request $request)
    {
        $userId = $request->user_id;
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy người dùng.'
            ]);
        }

        $user->role_id = 2; //role = 2 => staff
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Đã upgrade thành nhân viên.'
        ]);
    }

    // update status user
    public function updateStatus(Request $request)
    {
        $userId = $request->user_id;
        $status = $request->status;

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy người dùng.'
            ]);
        }

        $user->status = $status;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật trạng thái thành công.'
        ]);
    }
}
