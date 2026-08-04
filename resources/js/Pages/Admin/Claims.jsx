import { Link } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';
import Pagination from '@/Components/Pagination';

export default function Claims({ claims }) {
    return (
        <AdminSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/admin/dashboard" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Claim Requests</h1>
            </div>
            <table className="min-w-full border-separate border-spacing-2 border-2 rounded-lg shadow">
                <thead>
                    <tr>
                        {['ClaimID', 'Claimed By', 'ItemID', 'Action', 'Status'].map((col) => (
                            <th key={col} className="border border-gray-300 px-4 py-2 text-center" style={{ backgroundColor: '#0F9E99', color: 'white' }}>
                                {col}
                            </th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    <Pagination
                        items={claims}
                        renderRow={(claim) => (
                            <tr key={claim.ClaimID}>
                                <td className="border border-gray-300 px-4 py-2 text-center">{claim.ClaimID}</td>
                                <td className="border border-gray-300 px-4 py-2 text-center">{claim.UserID}</td>
                                <td className="border border-gray-300 px-4 py-2 text-center">{claim.ItemID}</td>
                                <td className="border border-gray-300 px-4 py-2 text-center">
                                    <Link href={`/admin/claims/${claim.ClaimID}/details`}>
                                        <button className="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition">Details</button>
                                    </Link>
                                </td>
                                <td className="border border-gray-300 px-4 py-2 text-center">
                                    {String(claim.ClaimStatus).toLowerCase() === 'claimed' ? (
                                        <span className="px-3 py-1 rounded font-semibold" style={{ backgroundColor: '#2AD43B', color: 'white' }}>Claimed</span>
                                    ) : (
                                        <span className="px-3 py-1 rounded font-semibold" style={{ backgroundColor: '#0F9E99', color: '#FFFFFF' }}>
                                            {claim.ClaimStatus}
                                        </span>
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
