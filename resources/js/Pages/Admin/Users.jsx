import { Link } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';
import Pagination from '@/Components/Pagination';

export default function Users({ users }) {
    return (
        <AdminSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/admin/dashboard" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Registered Users</h1>
            </div>
            <div className="overflow-x-auto">
                <table
                    className="min-w-full border-separate border-spacing-2 border-2 rounded-lg shadow"
                    style={{ backgroundColor: '#F9FAFB', borderColor: '#0F9E99', width: '100%' }}
                >
                    <thead>
                        <tr>
                            {['UserID', 'Full Name', 'Email', 'Action'].map((col) => (
                                <th key={col} className="border border-gray-300 px-4 py-2 text-left" style={{ backgroundColor: '#0F9E99', color: 'white' }}>
                                    {col}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody>
                        <Pagination
                            items={users}
                            renderRow={(user) => (
                                <tr key={user.UserID} className="hover:bg-gray-50 transition">
                                    <td className="border border-gray-300 px-4 py-2">{user.UserID}</td>
                                    <td className="border border-gray-300 px-4 py-2">{user.FirstName} {user.LastName}</td>
                                    <td className="border border-gray-300 px-4 py-2">{user.Email}</td>
                                    <td className="border border-gray-300 px-4 py-2">
                                        <Link href={`/admin/users/${user.UserID}/details`}>
                                            <button className="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition">Details</button>
                                        </Link>
                                    </td>
                                </tr>
                            )}
                        />
                    </tbody>
                </table>
            </div>
        </AdminSidebar>
    );
}
