<!-- top navigation -->
<div class="top_nav">
    <div class="nav_menu">
        <div class="nav toggle">
            <a id="menu_toggle"><i class="fa fa-bars"></i></a>
        </div>
        <nav class="nav navbar-nav">
            <ul class=" navbar-right">
                <li class="nav-item dropdown open" style="padding-left: 15px;">
                    <a href="javascript:;" class="user-profile dropdown-toggle" aria-haspopup="true" id="navbarDropdown"
                        data-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('storage/' . ($userAdmin->avatar ?? 'uploads/users/default-avatar.jpg')) }}"
                            alt="">{{ $userAdmin->name }}
                    </a>
                    <div class="dropdown-menu dropdown-usermenu pull-right" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="{{ route('admin.profile') }}"> Tài khoản </a>

                        <a class="dropdown-item" href="#" data-toggle="tooltip" data-placement="top" title="Logout"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span>Đăng xuất</span>
                            <i class="fa fa-sign-out pull-right"></i>
                        </a>

                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>

                <li role="presentation" class="nav-item dropdown open">
                    <a href="javascript:;" class="dropdown-toggle info-number" id="navbarDropdown1"
                        data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-envelope-o"></i>
                        <span class="badge bg-green">{{ $messages->count() }}</span>
                    </a>
                    <ul class="dropdown-menu list-unstyled msg_list" role="menu" aria-labelledby="navbarDropdown1">
                        @for ($i = 0; $i < min(3, $messages->count()); $i++)
                            <li class="nav-item">
                                <a class="dropdown-item">
                                    <span class="image"><img src="{{ asset('storage/uploads/users/default-avatar.jpg') }}"
                                            alt="Profile Image" /></span>
                                    <span>
                                        <span>{{ $messages[$i]->full_name }}</span>
                                        <span
                                            class="time">{{ $messages[$i]->created_at->setTimezone('Asia/Ho_Chi_Minh')->diffForHumans() }}</span>
                                    </span>
                                    <span class="message custom-message-top-nav">
                                        {{ $messages[$i]->message }}
                                    </span>
                                </a>
                            </li>
                        @endfor

                        <li class="nav-item">
                            <div class="text-center">
                                <a href="{{ route('admin.contacts.index') }}" class="dropdown-item">
                                    <strong>Xem tất cả</strong>
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>

                <li class="nav-item dropdown open">
                    <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa fa-bell-o"></i>
                        <span class="badge bg-green">{{ $notifications->count() }}</span>
                    </a>
                    <ul class="dropdown-menu list-unstyled msg_list">
                        @for ($i = 0; $i < min(3, $notifications->count()); $i++)
                            <li class="nav-item">
                                <a class="dropdown-item">
                                    <span><i class="fa fa-bell-o"></i></span>
                                    <span>
                                        <span>{{ $notifications[$i]->title }}</span>
                                        <span
                                            class="time">{{ $notifications[$i]->created_at->setTimezone('Asia/Ho_Chi_Minh')->diffForHumans() }}
                                        </span>
                                    </span>
                                    <span class="message custom-message-top-nav">
                                        {{ $notifications[$i]->message }}
                                    </span>
                                </a>
                            </li>
                        @endfor
                        <li class="nav-item">
                            <div class="text-center">
                                <a href="{{ route('admin.notification.index') }}" class="dropdown-item">
                                    <strong>Xem tất cả thông báo </strong>
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</div>
<!-- /top navigation -->