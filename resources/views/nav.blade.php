<li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Dashboard</a></li>
<li class="nav-item"><a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="/products">Products</a></li>
@if(auth()->user()->hasRole('admin'))
<li class="nav-item"><a class="nav-link {{ request()->is('lists/categories') ? 'active' : '' }}" href="/lists/categories">Categories</a></li>
<li class="nav-item"><a class="nav-link {{ request()->is('lists/suppliers') ? 'active' : '' }}" href="/lists/suppliers">Suppliers</a></li>
<li class="nav-item"><a class="nav-link {{ request()->is('report') ? 'active' : '' }}" href="/report">Report</a></li>
@endif
