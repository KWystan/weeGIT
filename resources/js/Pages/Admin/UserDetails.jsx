import { Link, router } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';
import Confirm from '@/Components/Confirm';

export default function UserDetails({ user, claims }) {
    async function deleteUser(e) {
        e.preventDefault();
        if (await Confirm({ text: 'Delete this user permanently?' })) {
            router.delete(`/admin/users/${user.UserID}`);
        }
    }

    async function toggleType(e) {
        e.preventDefault();
        const action = user.UserType === 'admin' ? 'demote' : 'promote';
        if (await Confirm({ text: `${action === 'promote' ? 'Promote' : 'Demote'} this user?` })) {
            router.post(`/admin/users/${user.UserID}/toggle-type`);
        }
    }

    return (
        <AdminSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/admin/users" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>User Details</h1>
            </div>

            {/* NOTE: the Password field is intentionally NOT displayed (security). */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 mb-6">
                <p><span className="font-semibold">User ID:</span> {user.UserID}</p>
                <p><span className="font-semibold">Contact:</span> {user.ContactNumber}</p>
                <p><span className="font-semibold">User Type:</span> {user.UserType}</p>
                <p className="md:col-span-2"><span className="font-semibold">Full Name:</span> {user.FirstName} {user.LastName}</p>
                <p><span className="font-semibold">Email:</span> {user.Email}</p>
                <p><span className="font-semibold">Created Date:</span> {user.CreatedAt}</p>
            </div>

            <h2 className="text-xl font-semibold mt-6 mb-3">User Transactions</h2>
            <div className="overflow-x-auto">
                <table className="min-w-full bg-white border border-gray-300 text-sm text-left text-gray-600">
                    <thead className="bg-gray-100 text-gray-700 font-semibold">
                        <tr>
                            <th className="px-4 py-2 border">Item ID</th>
                            <th className="px-4 py-2 border">Item Status</th>
                            <th className="px-4 py-2 border">Claim ID</th>
                            <th className="px-4 py-2 border">Claim Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {claims.map((claim) => (
                            <tr key={claim.ClaimID} className="hover:bg-gray-50">
                                <td className="px-4 py-2 border">{claim.item?.ItemID}</td>
                                <td className="px-4 py-2 border">{claim.item?.Status}</td>
                                <td className="px-4 py-2 border">{claim.ClaimID}</td>
                                <td className="px-4 py-2 border">{claim.ClaimStatus}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            <div className="flex gap-4 mt-6">
                <form onSubmit={deleteUser}>
                    <button type="submit" className="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                        Delete User
                    </button>
                </form>

                <form onSubmit={toggleType}>
                    <button type="submit" className="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                        {user.UserType === 'admin' ? 'Demote to User' : 'Promote to Admin'}
                    </button>
                </form>
            </div>
        </AdminSidebar>
    );
}
