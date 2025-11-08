<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="{{ Storage::url(Auth::guard('admin')->user()->image) }}" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                @can('view dashboard')
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            ড্যাশবোর্ড
                        </p>
                    </a>
                </li>
                @endcan

                @canany(['create auto-loan','edit auto-loan','view auto-loan','delete auto-loan','create auto-dps','edit auto-dps','view auto-dps','delete auto-dps'])
                <li class="nav-item {{ Route::is('admin.process-loan') || Route::is('admin.process-dps') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-receipt"></i>
                        <p>
                            অটো প্রসেস
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view auto-loan')
                        <li class="nav-item">
                            <a href="{{ route('admin.process-loan') }}" class="nav-link {{ Route::is('admin.process-loan') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>লোন</p>
                            </a>
                        </li>
                        @endcan
                        @can('view auto-dps')
                        <li class="nav-item">
                            <a href="{{ route('admin.process-dps') }}" class="nav-link {{ Route::is('admin.process-dps') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>ডিপিএস</p>
                            </a>

                        </li>
                        @endcan

                    </ul>
                </li>
                @endcanany



                <!-- Members  -->
                @canany(['create loan-member','edit loan-member','view loan-member','delete loan-member','create loan','edit loan','view loan','delete loan','create loan-receive','edit loan-receive','view loan-receive','delete loan-receive','create loan-savings','edit loan-savings','view loan-savings','delete loan-savings','create loan-reports','edit loan-reports','view loan-reports','delete loan-reports'])

                <li class="nav-item {{ Route::is('admin.members.*') || Route::is('admin.loans.*') || Route::is('admin.loan-receive.*') || Route::is('admin.groups.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            সদস্যগণ
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view group')
                        <li class="nav-item">
                            <a href="{{ route('admin.groups.index') }}" class="nav-link {{ Route::is('admin.groups.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>সদস্য গ্রুপ</p>
                            </a>
                        </li>
                        @endcan
                        @can('view loan-member')
                        <li class="nav-item">
                            <a href="{{ route('admin.members.index') }}" class="nav-link {{ Route::is('admin.members.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>সদস্য তালিকা</p>
                            </a>
                        </li>
                        @endcan
                        @can('create loan-member')
                        <li class="nav-item">
                            <a href="{{ route('admin.members.create') }}" class="nav-link">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>নতুন সদস্য তৈরি করুন</p>
                            </a>
                        </li>
                        @endcan

                        @can('view loan')
                        <li class="nav-item">
                            <a href="{{ route('admin.loans.index') }}" class="nav-link {{ Route::is('admin.loans.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p> ঋণ তালিকা</p>
                            </a>
                        </li>
                        @endcan

                        @can('view loan-receive')
                        <li class="nav-item">
                            <a href="{{ route('admin.loan-receive.index') }}" class="nav-link {{ Route::is('admin.loan-receive.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>ঋণ গ্রহণ</p>
                            </a>
                        </li>
                        @endcan


                        @can('view loan-savings')
                        <li class="nav-item">
                            <a href="{{ route('admin.loan-savings-withdrawal.index') }}" class="nav-link {{ Route::is('admin.loan-savings-withdrawal.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p> সঞ্চয় উত্তোলন</p>
                            </a>

                        </li>
                        @endcan
                        @can('view loan-report')
                        <li class="nav-item">
                            <a href="{{ route('admin.loan-reports.index') }}" class="nav-link {{ Route::is('admin.loan-reports.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>রিপোর্টসমূহ</p>
                            </a>

                        </li>
                        @endcan

                    </ul>
                </li>
                @endcanany

                @canany(['create dps-member','edit dps-member','view dps-member','delete dps-member','create dps','edit dps','view dps','delete dps','create dps-receive','edit dps-receive','view dps-receive','delete dps-receive','create dps-withdrawal','edit dps-withdrawal','view dps-withdrawal','delete dps-withdrawal','create dps-reports','edit dps-reports','view dps-reports','delete dps-reports','create dps-close','edit dps-close','view dps-close','delete dps-close'])


                <li class="nav-item {{ Route::is('admin.dps-members.*') || Route::is('admin.dps.*') || Route::is('admin.dps-receive.*') || Route::is('admin.dps-withdrawal.*') || Route::is('admin.dps-reports.*') || Route::is('admin.dps-close.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas  fa-user-friends"></i>
                        <p>
                            ডিপিএস সদস্যগণ
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view dps-member')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-members.index') }}" class="nav-link {{ Route::is('admin.dps-members.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>সদস্য তালিকা</p>
                            </a>
                        </li>
                        @endcan
                        @can('create dps-member')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-members.create') }}" class="nav-link {{ Route::is('admin.dps-members.create') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>সদস্য তৈরি করুন</p>
                            </a>
                        </li>
                        @endcan
                        @can('view dps')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps.index') }}" class="nav-link {{ Route::is('admin.dps.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>ডিপিএস তৈরি করুন</p>
                            </a>
                        </li>
                        @endcan
                        @can('view dps-receive')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-receive.index') }}" class="nav-link {{ Route::is('admin.dps-receive.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p> ডিপিএস গ্রহণ করুন</p>
                            </a>
                        </li>
                        @endcan
                        @can('view dps-withdrawal')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-withdrawal.index') }}" class="nav-link {{ Route::is('admin.dps-withdrawal.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p> ডিপিএস সঞ্চয় উত্তোলন</p>
                            </a>
                        </li>
                        @endcan
                        @can('view dps-close')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-close.index') }}" class="nav-link {{ Route::is('admin.dps-close.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p> ডিপিএস উত্তোলন</p>
                            </a>
                        </li>
                        @endcan
                        @can('view dps-reports')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-reports.index') }}" class="nav-link {{ Route::is('admin.dps-reports.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>রিপোর্টসমূহ</p>
                            </a>
                        </li>
                        @endcan

                    </ul>
                </li>
                @endcanany

                @canany(['create expense','edit expense','view expense','delete expense'])
                <li class="nav-item {{ Route::is('admin.expenses.*') || Route::is('admin.expenses-reports.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-receipt"></i>
                        <p>
                            ব্যয়
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.expenses.index') }}" class="nav-link {{ Route::is('admin.expenses.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>ব্যয়ের তালিকা</p>
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a href="{{ route('admin.expenses-reports.index') }}" class="nav-link {{ Route::is('admin.expenses-reports.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>রিপোর্টসমূহ</p>
                            </a>

                        </li>
                       

                    </ul>
                </li>
                 @endcanany

                @canany(['create salary','edit salary','view salary','delete salary'])
                <li class="nav-item {{ Route::is('admin.employe-salary.*') || Route::is('admin.employe-reports.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-hand-holding-usd"></i>
                        <p>
                            কর্মচারী বেতন
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.employe-salary.index') }}" class="nav-link {{ Route::is('admin.employe-salary.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>কর্মচারী তালিকা</p>
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a href="{{ route('admin.employe-reports.index') }}" class="nav-link {{ Route::is('admin.employe-reports.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>রিপোর্টসমূহ</p>
                            </a>

                        </li>
                       

                    </ul>
                </li>
                @endcanany


                @can('view reports')
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ Route::is('admin.reports.index') || Route::is('admin.reports-query') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            রিপোর্টসমূহ
                        </p>
                    </a>
                </li>
                @endcan


                @canany(['create loanlimit','edit loanlimit','view loanlimit','delete loanlimit','create percentage','edit percentage','view percentage','delete percentage','create investment','edit investment','view investment','delete investment'])
                <li class="nav-item {{ Route::is('admin.percentages.*') || Route::is('admin.investments.*') || Route::is('admin.loan-limits.*') || Route::is('admin.dps-settings.*') ? 'menu-open' : '' }}">
                    <a href="{{ route('admin.loan-limits.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-sliders-h"></i>
                        <p>
                            ঋণ সেটিংস
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view loanlimit')
                        <li class="nav-item">
                            <a href="{{ route('admin.loan-limits.index') }}" class="nav-link {{ Route::is('admin.loan-limits.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>ঋণের সীমা</p>
                            </a>
                        </li>
                        @endcan
                        @can('view percentage')
                        <li class="nav-item">
                            <a href="{{ route('admin.percentages.index') }}" class="nav-link {{ Route::is('admin.percentages.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>লাভের হার (%)</p>
                            </a>
                        </li>
                        @endcan
                        @can('view investment')
                        <li class="nav-item">
                            <a href="{{ route('admin.investments.index') }}" class="nav-link {{ Route::is('admin.investments.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>বিনিয়োগসমূহ</p>
                            </a>
                        </li>
                        @endcan
                        @can('view investment')
                        <li class="nav-item">
                            <a href="{{ route('admin.dps-settings.index') }}" class="nav-link {{ Route::is('admin.dps-settings.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>ডিপিএস</p>
                            </a>
                        </li>
                        @endcan

                    </ul>
                </li>
                @endcanany


                <!-- Role Managment  -->
                @canany(['create user','edit user','view user','delete user','create role','edit role','view role','delete role'])
                <li class="nav-item {{ Route::is('admin.roles.*') || Route::is('admin.users.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-circle"></i>
                        <p>
                            রোল ম্যানেজমেন্ট
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view user')
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>স্টাফ</p>
                            </a>
                        </li>
                        @endcan
                        @can('view role')
                        <li class="nav-item">
                            <a href="{{ route('admin.roles.index') }}" class="nav-link {{ Route::is('admin.roles.*') ? 'active' : '' }}">
                                <i class="fa fa-angle-right nav-icon"></i>
                                <p>রোল</p>
                            </a>
                        </li>
                        @endcan

                    </ul>
                </li>
                @endcanany


                @can('view setting')
                <li class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Route::is('admin.settings.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            সেটিংস
                        </p>
                    </a>
                </li>
                @endcan


        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>