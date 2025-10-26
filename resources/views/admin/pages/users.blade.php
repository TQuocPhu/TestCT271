@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')

    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3> Quản lý người dùng </h3>
                </div>
                <div class="title_right">
                    <form method="GET" action="{{ route('admin.users.index') }}">
                        @csrf
                        <div class="col-md-5 col-sm-5 form-group pull-right top_search">
                            <div class="input-group">
                                {{-- Thêm thuộc tính name="search" và giữ lại giá trị cũ --}}
                                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo Tên/SĐT..."
                                    value="{{ request('search') }}">

                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="submit">Tìm!</button>
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="x_panel">
                <div class="x_content">
                    <div class="clearfix"></div>
                    <div class="row row-user-card">
                        @foreach ($users as $user)
                            <div class="col-md-4 col-sm-4 profile_details">
                                <div class="well profile_view">
                                    <div class="profile-main-content">
                                        <div class="col-sm-12">
                                            <h4 class="brief text-uppercase"><i>{{ optional($user->role)->name }}</i></h4>
                                            <div class="left col-md-7 col-sm-7">
                                                <h2>{{ $user->name }}</h2>
                                                <p><strong>Email: </strong> {{ $user->email }} </p>
                                                <ul class="list-unstyled">
                                                    <li><i class="fa fa-building"></i> Địa chỉ: {{ $user->address }}</li>
                                                    <li><i class="fa fa-phone"></i> Số điện thoại: {{ $user->phone }}</li>
                                                </ul>
                                            </div>
                                            <div class="right col-md-5 col-sm-5 text-center">
                                                <img src="{{ asset('storage/' . ($user->avatar ?? 'uploads/users/default-avatar.jpg')) }}"
                                                    alt="" class="img-circle img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-bottom text-center">
                                        <div class=" col-sm-4 emphasis"></div>
                                        <div class=" col-sm-8 emphasis">
                                            @if ($user->role->name == 'customer')
                                                <button type="button" class="btn btn-primary btn-sm upgradeStaff"
                                                    data-userid="{{ $user->id }}">
                                                    <i class="fa fa-user"> </i> Nhân viên
                                                </button>
                                                @if ($user->status == 'banned')
                                                    <button type="button" class="btn btn-success btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="active">
                                                        <i class="fa fa-unlock-alt"> </i> Mở khóa
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-warning btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="banned">
                                                        <i class="fa fa-lock"> </i> Khóa
                                                    </button>
                                                @endif

                                                @if ($user->status == 'deleted')
                                                    <button type="button" class="btn btn-success btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="active">
                                                        <i class="fa fa-unlock-alt"> </i> Khôi phục
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-danger btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="deleted">
                                                        <i class="fa fa-lock"> </i> Xóa
                                                    </button>
                                                @endif
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /page content -->

@endsection