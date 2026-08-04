import { Link } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';

export default function ClaimItems({ items }) {
    return (
        <AdminSidebar>
            <div className="p-6 bg-white rounded shadow w-full">
                <div className="flex items-center mb-4 mt-2">
                    <Link href="/admin/reports" className="mr-3 flex-shrink-0" title="Back">
                        <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                    </Link>
                    <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Item List</h1>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    {items.map((item) => (
                        <Link
                            key={item.ItemID}
                            href={`/admin/reports/claim/items/${item.ItemID}/report`}
                            className="bg-gray-100 hover:bg-gray-200 transition rounded-lg p-4 shadow-sm border border-gray-200"
                        >
                            <img src={item.Image1} alt="Item Image" className="w-full h-40 object-cover rounded mb-3 border border-gray-300" />
                            <h3 className="text-lg font-semibold text-gray-800 truncate">{item.ItemName}</h3>
                            <p className="text-sm text-gray-600">{item.Location}</p>
                        </Link>
                    ))}
                </div>
            </div>
        </AdminSidebar>
    );
}
