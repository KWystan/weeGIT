import { Link, usePage } from '@inertiajs/react';
import Flash from '@/Components/Flash';

export default function AdminSidebar({ children }) {
    const { auth } = usePage().props;
    const url = usePage().url;
    const user = auth.user;

    const nav = [
        { label: 'Dashboard', href: '/admin/dashboard', icon: 'fa-chart-line' },
        { label: 'Listed Items', href: '/admin/items', icon: 'fa-box-open' },
        { label: 'Claims', href: '/admin/claims', icon: 'fa-clipboard-check' },
        { label: 'Reports', href: '/admin/reports', icon: 'fa-chart-pie' },
        { label: 'Users', href: '/admin/users', icon: 'fa-users' },
    ];

    function isActive(item) {
        if (item.href === '/admin/reports') {
            return url === '/admin/reports' || url.startsWith('/admin/reports/') || url.startsWith('/admin/report');
        }
        return url.startsWith(item.href);
    }

    return (
        <div className="dashboard-container flex bg-gray-100">
            <Flash />

            {/* Sidebar */}
            <aside
                className="w-[250px] sticky top-0 h-screen text-white flex flex-col justify-between p-5"
                style={{ backgroundColor: '#009688' }}
            >
                <div>
                    <div className="logo text-center">
                        <i className="fa-solid fa-crown text-[40px] mb-2"></i>
                        <h2 className="text-2xl">ADMIN</h2>
                        <p className="text-xs text-[#e0f2f1]">localhost.admin</p>

                        <div className="user-info font-semibold mb-6 px-2">
                            Logged in user, {user?.FirstName || user?.Username || 'User'}!
                        </div>
                    </div>

                    <nav className="nav-links flex flex-col gap-4 mt-8">
                        {nav.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`flex items-center gap-2.5 text-white no-underline text-base p-2.5 rounded-lg ${isActive(item) ? 'bg-[#00796b]' : 'hover:bg-[#00796b]'}`}
                            >
                                <i className={`fa-solid ${item.icon}`}></i> {item.label}
                            </Link>
                        ))}
                    </nav>
                </div>

                <Link href="/admin/logout/admin" className="flex items-center gap-2.5 text-white no-underline text-base mt-5">
                    <i className="fa-solid fa-right-from-bracket"></i> Logout
                </Link>
            </aside>

            {/* Main Content */}
            <main className="main-content flex-1 p-5">
                {children}
            </main>
        </div>
    );
}
