<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\ShippingAddress;

class AccountController extends Controller
{
    public function index()
    {

        // $user = \App\Models\User::find(Auth::id());
        $user = Auth::user();
        $addresses = ShippingAddress::where('user_id', Auth::id())->get();
        $orders = Order::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        return view('clients.pages.account', compact('user', 'addresses', 'orders'));
    }

    //cập nhật thông tin trong chi tiết tài khoản
    public function update(Request $request)
    {
        $request->validate(
            [
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'ltn__name' => 'required|string|max:255',
                'ltn__address' => 'nullable|string|max:255',
                'ltn__phone' => 'nullable|string|max:15',
            ],
            [
                'avatar.image' => 'Ảnh đại diện phải là file hình ảnh.',
                'avatar.mimes' => 'Ảnh chỉ chấp nhận định dạng: jpeg, png, jpg, gif.',
                'avatar.max' => 'Ảnh không được vượt quá 2MB.',

                'ltn__name.required' => 'Họ và tên không được để trống.',
                'ltn__name.max' => 'Họ và tên không quá 255 ký tự.',

                'ltn__phone.max' => 'Số điện thoại không được quá 15 chữ số.',
                'ltn__address.max' => 'Địa chỉ không quá 255 ký tự.',
            ]
        );

        /** @var \App\Models\User $user */
        $user = Auth::user();

        //handle avt
        if ($request->hasFile('avatar')) {
            //Delete old photo if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $file = $request->file('avatar');

            //create new name with timestamp
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            //save img to folder storage/app/public/uploads/users/tenfile.jpg
            $avatarPath = $file->storeAs('uploads/users', $fileName, 'public');
            $user->avatar = $avatarPath;
        }

        // update other fields
        $user->name = $request->input('ltn__name');
        $user->address = $request->input('ltn__address');
        $user->phone = $request->input('ltn__phone');

        // save user
        $user->save();

        return response()->json(
            [
                'success' => true,
                'message' => 'Cập nhật thông tin thành công',
                'avatar' => asset('/storage/' . $user->avatar)
            ]
        );
    }

    // thay đổi mật khẩu
    public function changePassword(Request $request)
    {
        $request->validate(
            [
                'current_password' => 'required',
                'new_password' => 'required|min:6',
                'confirm_new_password' => 'required|same:new_password'
            ],
            [
                'current_password.required' => 'Bạn phải nhập mật khẩu hiện tại.',
                'new_password.required' => 'Bạn phải nhập mật khẩu mới.',
                'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
                'confirm_new_password.required' => 'Bạn phải nhập lại mật khẩu mới.',
                'confirm_new_password.same' => 'Mật khẩu nhập lại không khớp với mật khẩu mới.'
            ]
        );

        /** @var \App\Models\User $user */
        $user = Auth::user();

        //check current password is incorrect ?
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['errors' => ['current_password' => 'Mật khẩu hiện tại không đúng !']], 422); //422 là mã lỗi chuẩn validation error
        }

        //update password
        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(
            [
                'success' => true,
                'message' => 'Đổi mật khẩu thành công',
            ]
        );
    }

    // Thêm địa chỉ mới
    public function addAddress(Request $request)
    {
        $request->validate(
            [
                'full_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
            ],
            [
                'full_name.required' => 'Vui lòng nhập họ và tên.',
                'full_name.string'   => 'Họ và tên phải là chuỗi ký tự.',
                'full_name.max'      => 'Họ và tên không được vượt quá 255 ký tự.',

                'phone.required' => 'Vui lòng nhập số điện thoại.',
                'phone.string'   => 'Số điện thoại phải là chuỗi ký tự.',
                'phone.max'      => 'Số điện thoại không được vượt quá 20 ký tự.',

                'address.required' => 'Vui lòng nhập địa chỉ.',
                'address.string'   => 'Địa chỉ phải là chuỗi ký tự.',
                'address.max'      => 'Địa chỉ không được vượt quá 255 ký tự.',

                'city.required' => 'Vui lòng nhập tên thành phố.',
                'city.string'   => 'Tên thành phố phải là chuỗi ký tự.',
                'city.max'      => 'Tên thành phố không được vượt quá 100 ký tự.',
            ]
        );

        // Địa chỉ mới được set mặc định => các địa chỉ khác của người dùng đó sẽ có cột default = 0
        if ($request->has('default')) {
            ShippingAddress::where('user_id', Auth::id())->update(['default' => 0]);
        }

        ShippingAddress::create([
            'user_id' => Auth::id(),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'default' => $request->has('default') ? 1 : 0,
        ]);

        return back()->with('success', 'Địa chỉ đã được thêm!');
    }
    //Chọn địa chỉ mặc định
    public function updatePrimaryAddress($id)
    {
        //tìm địa chỉ đó
        $address = ShippingAddress::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        //đặt các địa chỉ khác của user này lại = 0
        ShippingAddress::where('user_id', Auth::id())->update([
            'default' => 0
        ]);

        //đặt địa chỉ được chọn default = 1
        $address->update([
            'default' => 1
        ]);

        toastr()->success('Địa chỉ mặc định đã được cập nhậtnhật');
        return back();
    }

    public function deleteAddress($id)
    {
        $address = ShippingAddress::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$address) {
            toastr()->error('Địa chỉ không tồn tại');
            return back();
        }

        if ($address->default) {
            toastr()->error('Không thể xóa địa chỉ mặc định');
            return back();
        }

        $address->delete();
        toastr()->success('Địa chỉ đã được xóa');
        return back();
    }
}
