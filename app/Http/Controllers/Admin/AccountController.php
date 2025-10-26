<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::guard('admin')->user();
        return view('admin.pages.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('admin')->user();

        if ($request->type === 'profile') {
            $request->validate([
                'name' => 'required|string|min:3',
                'phone' => 'required|string|max:15',
                'address' => 'required|string',
            ]);

            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật thông tin thành công!',
            ]);
        } elseif ($request->type === 'password') {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:6',
                'confirm_password' => 'required|same:new_password',
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mật khẩu hiện tại không đúng',
                ],422);
            }

            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Đổi mật khẩu thành công',
            ]);
        } elseif ($request->type === 'avatar') {
            if ($request->hasFile('avatar')) {
                //Xóa ảnh cũ
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $avatarPath = $request->file('avatar');
                $fileName = now()->timestamp . '_' . uniqid() . '.' . $avatarPath->getClientOriginalExtension();
                $avatarPath = $avatarPath->storeAs('uploads/users', $fileName, 'public'); //lưu vào thư mục categories trong public

                $user->avatar = $avatarPath;
                $user->save();

                return response()->json([
                    'status' => true,
                    'message' => 'Cập nhật ảnh đại diện thành công!',
                    // Tạo URL công khai để client hiển thị
                    'avatar_url' => asset('storage/' . $avatarPath),
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Vui lòng chọn ảnh đại diện.',
                ], 400);
            }
        }
        return response()->json([
            'status' => false,
            'message' => 'Loại yêu cầu không hợp lệ.',
        ], 400);
    }
}
