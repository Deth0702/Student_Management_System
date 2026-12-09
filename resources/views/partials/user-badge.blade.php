@auth
    <div class="sh-user-badge">
        <span>
            <i class="fas fa-user-circle"></i>
            {{ auth()->user()->name }}
            <small>({{ auth()->user()->role }})</small>
        </span>

        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit">
                <i class="fas fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>

    <style>
        .sh-user-badge {
            position: fixed;
            right: 16px;
            bottom: 16px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #111c36;
            color: #fff;
            padding: 8px 8px 8px 14px;
            border-radius: 30px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
        }
        .sh-user-badge small { color: #8492ad; text-transform: capitalize; }
        .sh-user-badge button {
            border: none;
            background: #ef4444;
            color: #fff;
            padding: 7px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }
        @media print { .sh-user-badge { display: none !important; } }
    </style>
@endauth
