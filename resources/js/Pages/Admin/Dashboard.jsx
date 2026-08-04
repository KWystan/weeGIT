import { Link } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';

export default function Dashboard({
    registeredUsersCount,
    listedItemsCount,
    totalClaimsCount,
    newClaimsCount,
    inProcessClaimsCount,
    claimedItemsCount,
    rejectedClaimsCount,
}) {
    const cards = [
        { label: 'Registered Users', count: registeredUsersCount, icon: 'fa-user', color: '#FFFFFF', text: '#0F9E99', href: '/admin/users', bordered: true },
        { label: 'Listed Found Items', count: listedItemsCount, icon: 'fa-person-walking-luggage', color: '#FFFFFF', text: '#0F9E99', href: '/admin/items', bordered: true },
        { label: 'Total Claim Requests', count: totalClaimsCount, icon: 'fa-id-badge', color: '#FFFFFF', text: '#0F9E99', href: '/admin/claims', bordered: true },
        { label: 'New Requests', count: newClaimsCount, icon: 'fa-user-plus', color: '#0F9E99', text: '#FFFFFF', href: '/admin/claims/new', bordered: false },
        { label: 'In-Process Requests', count: inProcessClaimsCount, icon: 'fa-user-clock', color: '#EBBD34', text: '#FFFFFF', href: '/admin/claims/inprocess', bordered: false },
        { label: 'Claimed Items', count: claimedItemsCount, icon: 'fa-check-square', color: '#2AD43B', text: '#FFFFFF', href: '/admin/claims/claimed', bordered: false },
        { label: 'Rejected Request', count: rejectedClaimsCount, icon: 'fa-user-xmark', color: '#AB361F', text: '#FFFFFF', href: '/admin/claims/rejected', bordered: false },
    ];

    return (
        <AdminSidebar>
            <header className="flex justify-between items-center">
                <h1 className="text-[28px]" style={{ color: '#009688' }}>Overview</h1>
            </header>
            <section className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                {cards.map((card) => (
                    <Link key={card.href} href={card.href}>
                        <div
                            className="rounded-xl shadow-md p-6 flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105"
                            style={{ backgroundColor: card.color, color: card.text }}
                        >
                            <div className="card-title" style={{ color: card.text }}>{card.label}</div>
                            <div className="card-content flex items-center justify-between mt-2">
                                <span className="text-2xl font-bold" style={{ color: card.text }}>{card.count}</span>
                                <i className={`fa-solid ${card.icon} text-2xl`} style={{ color: card.text }}></i>
                            </div>
                            <div className={`mt-4 border-b-4 ${card.bordered ? 'border-[#0F9E99]' : 'border-white'} rounded`}></div>
                        </div>
                    </Link>
                ))}
            </section>
        </AdminSidebar>
    );
}
