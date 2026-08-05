<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>@yield('title', 'Dream Shop')</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/shop.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body class="sb-nav-fixed">
    @php
        $isSales = auth()->user()->isSales();
        $homeUrl = $isSales ? route('sale.index') : route('dashboard');
    @endphp
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ $homeUrl }}">Dream Shop</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
        @if(!$isSales)
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0"
              action="{{ route('dashboard') }}" method="GET">
            <div class="input-group">
                <input class="form-control" type="text" name="q" value="{{ request('q') }}"
                       placeholder="Search products..." />
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
        @else
        <div class="ms-auto"></div>
        @endif
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            @if(auth()->user()->hasLevel(['admin', 'manager']))
            <li class="nav-item me-2">
                <a class="nav-link position-relative low-stock-notify-btn"
                   href="{{ route('stock-messages.index') }}"
                   title="{{ ($pendingStockMessages ?? 0) > 0 ? $pendingStockMessages.' stock message(s) from sales' : 'Stock messages' }}">
                    <i class="fas fa-envelope fa-fw"></i>
                    @if(($pendingStockMessages ?? 0) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark low-stock-badge">
                            {{ $pendingStockMessages > 99 ? '99+' : $pendingStockMessages }}
                            <span class="visually-hidden">pending stock messages</span>
                        </span>
                    @endif
                </a>
            </li>
            <li class="nav-item me-2">
                <a class="nav-link position-relative low-stock-notify-btn"
                   href="{{ route('stock.index', ['low_stock' => 1]) }}"
                   title="{{ $lowStockCount > 0 ? $lowStockCount.' item(s) need more stock' : 'Stock levels OK' }}">
                    <i class="fas fa-bell fa-fw"></i>
                    @if($lowStockCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger low-stock-badge">
                            {{ $lowStockCount > 99 ? '99+' : $lowStockCount }}
                            <span class="visually-hidden">low stock items</span>
                        </span>
                    @endif
                </a>
            </li>
            @endif
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i>
                    {{ auth()->user()->name ?? 'Guest' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li class="dropdown-item-text small text-muted">
                        Role: <strong>{{ ucfirst(auth()->user()->level ?? '-') }}</strong>
                    </li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        @if(!$isSales)
                        <div class="sb-sidenav-menu-heading">Shop</div>

                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                            Shop
                        </a>
                        @else
                        <div class="sb-sidenav-menu-heading">Sales</div>
                        @endif

                        @if(auth()->user()->hasLevel(['admin', 'sales', 'manager']))
                        <a class="nav-link" href="{{ route('sale.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                            Sale
                        </a>
                        <a class="nav-link" href="{{ route('orders.index', ['status' => 'pay_ready']) }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                            Customer Orders
                            @if(($payReadyOrdersCount ?? 0) > 0)
                                <span class="badge bg-info text-dark ms-1">{{ $payReadyOrdersCount }}</span>
                            @elseif(($pendingOrdersCount ?? 0) > 0)
                                <span class="badge bg-warning text-dark ms-1">{{ $pendingOrdersCount }}</span>
                            @endif
                        </a>
                        <a class="nav-link" href="{{ route('staff-messages.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-bell"></i></div>
                            Order Messages
                            @if(($unreadStaffMessages ?? 0) > 0)
                                <span class="badge bg-danger ms-1">{{ $unreadStaffMessages }}</span>
                            @endif
                        </a>
                        @endif

                        @if(auth()->user()->hasLevel(['customer']))
                        <a class="nav-link" href="{{ route('buy.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Buy
                        </a>
                        <a class="nav-link" href="{{ route('messages.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                            Messages
                            @if(($unreadCustomerMessages ?? 0) > 0)
                                <span class="badge bg-danger ms-1">{{ $unreadCustomerMessages }}</span>
                            @endif
                        </a>
                        @endif

                        <a class="nav-link" href="{{ route('sale.history') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>
                            Sale History
                        </a>

                        @if(auth()->user()->hasLevel(['admin', 'manager', 'sales']))
                        <div class="sb-sidenav-menu-heading">{{ $isSales ? 'Stock check' : 'Management' }}</div>
                        @if(auth()->user()->hasLevel(['admin', 'manager']))
                        <a class="nav-link" href="{{ route('category.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                            Categories
                        </a>
                        @endif
                        <a class="nav-link" href="{{ route('product.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            Products
                        </a>
                        @if(auth()->user()->hasLevel(['admin', 'manager']))
                        <a class="nav-link" href="{{ route('stock.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-warehouse"></i></div>
                            Stock
                        </a>
                        <a class="nav-link" href="{{ route('stock-messages.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                            Stock Messages
                            @if(($pendingStockMessages ?? 0) > 0)
                                <span class="badge bg-warning text-dark ms-1">{{ $pendingStockMessages }}</span>
                            @endif
                        </a>
                        @endif
                        @endif

                        @if(auth()->user()->hasLevel(['admin']))
                        <div class="sb-sidenav-menu-heading">Admin</div>
                        <a class="nav-link" href="{{ route('qr-bank.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-qrcode"></i></div>
                            QR Bank
                        </a>
                        <a class="nav-link" href="{{ route('user.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            User Logins
                        </a>
                        <a class="nav-link" href="{{ route('user.create') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-plus"></i></div>
                            Create User Login
                        </a>
                        @endif
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    {{ auth()->user()->username ?? '-' }}
                    ({{ auth()->user()->level ?? '-' }})
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 py-3">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Dream Shop {{ date('Y') }}</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>
