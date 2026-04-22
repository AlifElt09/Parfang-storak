<div class="sticky top-0 z-30 border-b border-black/10 bg-white/95 backdrop-blur">
    <div class="navbar mx-auto max-w-6xl px-0 sm:px-2">
        <div class="navbar-start">
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost btn-circle lg:hidden">
                    <i class="fa-solid fa-bars text-base"></i>
                </div>
                <ul tabindex="0" class="menu dropdown-content z-[1] mt-3 w-56 rounded-box border border-black/10 bg-white p-2 shadow-lg">
                    <li><a href="{{ route('dashboard') }}" class="rounded-xl">Dashboard</a></li>
                    <li><a href="{{ route('parfums.index') }}" class="rounded-xl">Parfums</a></li>
                </ul>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-ghost text-xl font-semibold normal-case text-black hover:bg-transparent">Perfume Store</a>
        </div>

        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal rounded-full border border-black/10 bg-neutral-100 p-1">
                <li>
                    <a href="{{ route('dashboard') }}" @class([
                        'rounded-full px-5',
                        'bg-black text-white hover:bg-black hover:text-white' => request()->routeIs('dashboard'),
                        'text-black hover:bg-white' => !request()->routeIs('dashboard'),
                    ])>Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('parfums.index') }}" @class([
                        'rounded-full px-5',
                        'bg-black text-white hover:bg-black hover:text-white' => request()->routeIs('parfums.*'),
                        'text-black hover:bg-white' => !request()->routeIs('parfums.*'),
                    ])>Parfums</a>
                </li>
            </ul>
        </div>

        <div class="navbar-end">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn rounded-full border border-black/10 bg-white text-black hover:bg-neutral-100">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>
