import { Link, usePage } from '@inertiajs/react';
import Flash from '@/Components/Flash';

export default function UserSidebar({ children }) {
    const { auth } = usePage().props;
    const url = usePage().url;
    const user = auth.user;

    const nav = [
        { label: 'Browse All', href: '/user/dashboard', icon: 'fa-th-large' },
        { label: 'Inbox', href: '/user/inbox', icon: 'fa-inbox' },
        { label: 'Claims', href: '/user/claims', icon: 'fa-clipboard-check' },
        { label: 'List an Item', href: '/user/reports', icon: 'fa-list' },
        { label: 'About Us', href: '/user/aboutus', icon: 'fa-info-circle' },
    ];

    return (
        <div className="dashboard-container flex bg-gray-100">
            <Flash />

            {/* Sidebar */}
            <div
                className="w-64 min-h-screen text-white flex flex-col justify-between px-4 py-6"
                style={{ backgroundColor: '#159895' }}
            >
                <div>
                    <div className="logo mb-8 flex items-center space-x-2 px-2">
                        <img src="/images/weegit.png" alt="weeGIT Logo" className="h-8" />
                    </div>

                    <div className="user-info font-semibold mb-6 px-2">
                        Welcome, {user?.FirstName || user?.Username || 'User'} <br />
                        ID: {user?.UserID || user?.Username || 'User'}
                    </div>

                    <nav className="nav-links flex flex-col space-y-2">
                        {nav.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full ${url.startsWith(item.href) ? 'bg-[#13807e]' : ''}`}
                            >
                                <i className={`fas ${item.icon}`}></i> {item.label}
                            </Link>
                        ))}
                    </nav>
                </div>

                <div className="logout mt-8">
                    <Link href="/user/logout/user" className="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                        <i className="fa-solid fa-right-from-bracket"></i> Logout
                    </Link>
                </div>
            </div>

            {/* Main Content */}
            <div className="main-content flex-1 p-6">
                {children}
            </div>
        </div>
    );
}
