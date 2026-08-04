import { Link } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';
import Pagination from '@/Components/Pagination';

export default function Items({ items }) {
    return (
        <AdminSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/admin/dashboard" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Listed Items</h1>
            </div>
            <table className="min-w-full border-separate border-spacing-2 border-2 rounded-lg shadow">
                <thead>
                    <tr>
                        {['ItemID', 'Item Type', 'Date Posted', 'Action', 'Status'].map((col) => (
                            <th key={col} className={`border border-gray-300 px-4 py-2 text-left ${col === 'Action' || col === 'Status' ? 'text-center' : ''}`} style={{ backgroundColor: '#0F9E99', color: 'white' }}>
                                {col}
                            </th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    <Pagination
                        items={items}
                        renderRow={(item) => (
                            <tr key={item.ItemID}>
                                <td className="border border-gray-300 px-4 py-2">{item.ItemID}</td>
                                <td className="border border-gray-300 px-4 py-2">{item.Type}</td>
                                <td className="border border-gray-300 px-4 py-2">{item.Date}</td>
                                <td className="border border-gray-300 px-4 py-2 text-center">
                                    <Link href={`/admin/items/${item.ItemID}/details`}>
                                        <button className="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition">Details</button>
                                    </Link>
                                </td>
                                <td className="border border-gray-300 px-4 py-2 text-center">
                                    {String(item.Status).toLowerCase() === 'claimed' ? (
                                        <span className="px-3 py-1 rounded font-semibold" style={{ backgroundColor: '#2AD43B', color: 'white' }}>Claimed</span>
                                    ) : (
                                        <span className="px-3 py-1 rounded font-semibold" style={{ backgroundColor: '#0F9E99', color: '#FFFFFF' }}>Unclaimed</span>
                                    )}
                                </td>
                            </tr>
                        )}
                    />
                </tbody>
            </table>
        </AdminSidebar>
    );
}
