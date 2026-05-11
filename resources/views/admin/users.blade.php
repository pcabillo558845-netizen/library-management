<x-app-layout>
    <x-slot name="header">
        <style>
            :root {
                --ink:      #1a1612;
                --cream:    #faf7f2;
                --parchment:#f5f0e8;
                --gold:     #c9954a;
                --gold-lt:  #e8c07a;
                --muted:    #7a7065;
                --border:   #e0d8cc;
                --sage:     #4a6741;
                --rust:     #8b3a2a;
                --r:        10px;
            }

            .usr-root { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--ink); min-height: 100vh; }

            .usr-topbar {
                background: var(--ink); padding: 1rem 2rem;
                display: flex; align-items: center; gap: .75rem;
            }
            .usr-topbar-title {
                font-family: 'Playfair Display', serif; font-size: 1.1rem;
                color: var(--gold-lt); display: flex; align-items: center; gap: .5rem;
            }
            .usr-badge {
                font-size: .65rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase;
                background: var(--gold); color: var(--ink); padding: .15rem .55rem; border-radius: 20px;
            }

            .usr-content { padding: 2rem; max-width: 1100px; margin: 0 auto; }

            .usr-table-wrap {
                background: #fff; border: 1px solid var(--border);
                border-radius: var(--r); overflow: hidden;
            }

            .usr-table-head {
                padding: .85rem 1.25rem;
                background: var(--parchment);
                border-bottom: 1px solid var(--border);
                display: flex; align-items: center; justify-content: space-between;
            }
            .usr-table-head-label {
                font-size: .7rem; font-weight: 700; letter-spacing: .08em;
                text-transform: uppercase; color: var(--muted);
            }

            table.usr-table { width: 100%; border-collapse: collapse; }
            table.usr-table thead tr {
                background: var(--parchment);
                border-bottom: 2px solid var(--border);
            }
            table.usr-table thead th {
                padding: .75rem 1.25rem;
                text-align: left;
                font-size: .68rem; font-weight: 700; letter-spacing: .08em;
                text-transform: uppercase; color: var(--muted);
            }
            table.usr-table tbody tr {
                border-bottom: 1px solid #f5f2ee;
                transition: background .13s;
            }
            table.usr-table tbody tr:last-child { border-bottom: none; }
            table.usr-table tbody tr:hover { background: var(--parchment); }
            table.usr-table tbody td {
                padding: .85rem 1.25rem;
                font-size: .85rem; color: var(--ink);
                vertical-align: middle;
            }

            .usr-avatar {
                width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
                background: linear-gradient(135deg, var(--gold), var(--gold-lt));
                color: var(--ink); font-size: .8rem; font-weight: 700;
                display: inline-flex; align-items: center; justify-content: center;
                margin-right: .65rem;
            }
            .usr-name-cell { display: flex; align-items: center; }
            .usr-name { font-weight: 600; }
            .usr-email { font-size: .78rem; color: var(--muted); }

            .badge-admin {
                display: inline-flex; align-items: center; gap: .3rem;
                font-size: .68rem; font-weight: 700; letter-spacing: .06em;
                text-transform: uppercase; padding: .2rem .6rem; border-radius: 20px;
                background: #fdf8ec; color: #7a5c1a; border: 1px solid var(--gold-lt);
            }
            .badge-member {
                display: inline-flex; align-items: center; gap: .3rem;
                font-size: .68rem; font-weight: 700; letter-spacing: .06em;
                text-transform: uppercase; padding: .2rem .6rem; border-radius: 20px;
                background: var(--parchment); color: var(--muted); border: 1px solid var(--border);
            }

            .usr-pagination { padding: 1.25rem 1.25rem; border-top: 1px solid var(--border); }

            @media (max-width: 640px) {
                .usr-content { padding: 1rem; }
                table.usr-table thead th:nth-child(3),
                table.usr-table tbody td:nth-child(3) { display: none; }
            }
        </style>

        <div class="usr-topbar">
            <div class="usr-topbar-title">
                👥 Users
                <span class="usr-badge">Admin</span>
            </div>
        </div>
    </x-slot>

    <div class="usr-root">
        <div class="usr-content">

            <div class="usr-table-wrap">
                <div class="usr-table-head">
                    <span class="usr-table-head-label">{{ $users->total() }} Registered Users</span>
                </div>

                <table class="usr-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                            <th>Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="usr-name-cell">
                                        <div class="usr-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                        <span class="usr-name">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="usr-email">{{ $user->email }}</span>
                                </td>
                                <td>{{ $user->created_at->format('M j, Y') }}</td>
                                <td>
                                    @if($user->isAdmin())
                                        <span class="badge-admin">⭐ Admin</span>
                                    @else
                                        <span class="badge-member">Member</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;padding:2rem;color:var(--muted);font-size:.9rem;">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($users->hasPages())
                    <div class="usr-pagination">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
