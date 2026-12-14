@auth
@if(empty($hideBadge))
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
@endif

@php
    $shRole = auth()->user()->role;

    $shBlocked = match ($shRole) {
        'teacher' => ['/teachers', '/classrooms', '/classes', '/subjects', '/class-subjects',
                      '/teacher-assignments', '/reports', '/payments'],
        'accountant' => ['/teachers', '/classrooms', '/classes', '/subjects', '/class-subjects',
                         '/teacher-assignments', '/attendances', '/grades', '/reports/students'],
        default => [],
    };
@endphp

<script>
// Display only: hides links/buttons this role is not allowed to use.
// The server still blocks access (403) even if someone types the URL.
document.addEventListener('DOMContentLoaded', function () {
    var role = @json($shRole);
    var blocked = @json($shBlocked);
    var userName = @json(auth()->user()->name);

    var basePath = new URL(@json(route('dashboard')), location.href).pathname.replace(/\/dashboard\/?$/, '');

    function localPath(urlString) {
        var url;
        try { url = new URL(urlString, location.href); } catch (e) { return null; }
        if (url.origin !== location.origin) { return null; }

        var path = url.pathname.replace(/\/+$/, '');
        if (basePath && path.indexOf(basePath) === 0) { path = path.substring(basePath.length); }

        return path;
    }

    function isBlocked(path) {
        if (role === 'admin' || path === null) { return false; }

        if (/^\/students\/(create|\d+\/edit)$/.test(path)) { return true; }

        return blocked.some(function (b) {
            return path === b || path.indexOf(b + '/') === 0;
        });
    }

    document.querySelectorAll('a[href]').forEach(function (a) {
        if (isBlocked(localPath(a.getAttribute('href')))) { a.style.display = 'none'; }
    });

    document.querySelectorAll('form[action]').forEach(function (form) {
        var path = localPath(form.getAttribute('action'));
        var method = form.querySelector('input[name="_method"]');
        var isDelete = method && method.value.toUpperCase() === 'DELETE';

        if (isBlocked(path)) { form.style.display = 'none'; }

        // students: everyone can view, only admin can delete
        if (role !== 'admin' && isDelete && /^\/students\/\d+$/.test(path || '')) {
            form.style.display = 'none';
        }
    });

    // Replace the hard-coded "Administrator" label with the real user
    if (role !== 'admin') {
        var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        var node;
        while ((node = walker.nextNode())) {
            var label = node.nodeValue.trim();
            if (label === 'Administrator' || label === 'Admin') {
                node.nodeValue = node.nodeValue.replace(label, userName + ' (' + role + ')');
            }
        }
    }
});
</script>
@endauth
