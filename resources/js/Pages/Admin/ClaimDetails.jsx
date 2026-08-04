import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';
import Confirm from '@/Components/Confirm';

export default function ClaimDetails({ claim, item, user }) {
    const [invoice, setInvoice] = useState(null); // null | 'claim' | 'reject'

    async function updateStatus(route) {
        if (await Confirm({ text: 'Update this claim status?' })) {
            router.put(route);
        }
    }

    return (
        <AdminSidebar>
            <div className="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-md mt-6 space-y-6">
                <div className="flex items-center mb-4 mt-2">
                    <Link href="/admin/dashboard" className="mr-3 flex-shrink-0" title="Back">
                        <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                    </Link>
                    <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Back to Dashboard</h1>
                </div>

                <h1 className="text-2xl font-bold text-gray-800">Claim Details</h1>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                    <p><strong>Claim ID:</strong> {claim.ClaimID}</p>
                    <p><strong>Item ID:</strong> {item.ItemID}</p>
                    <p><strong>Applicant:</strong> {claim.ClaimerName}</p>
                    <p><strong>Date Requested:</strong> {claim.ClaimDate}</p>
                    <p><strong>Time Requested:</strong> {claim.ClaimTimestamp}</p>
                    <p>
                        <strong>Status:</strong>{' '}
                        <span className="inline-block px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                            {claim.ClaimStatus}
                        </span>
                    </p>
                    {claim.ClaimStatus === 'New' && (
                        <form onSubmit={(e) => { e.preventDefault(); updateStatus(`/admin/claims/${claim.ClaimID}/details/inprocess`); }}>
                            <button type="submit" className="mt-2 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                                Receive Request
                            </button>
                        </form>
                    )}
                    <p className="md:col-span-2"><strong>Proof of Ownership:</strong> {claim.Message}</p>
                </div>

                <div className="mt-8">
                    <h2 className="text-xl font-semibold mb-4">Item Details</h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                        <p><strong>Name:</strong> {item.ItemName}</p>
                        <p><strong>Description:</strong> {item.Description}</p>
                        <p><strong>Date Found:</strong> {item.Date}</p>
                        <p><strong>Location:</strong> {item.Location}</p>
                    </div>

                    <div className="mt-4">
                        <p className="font-semibold mb-2">Item Images:</p>
                        <Link href={`/admin/items/${item.ItemID}/details`} className="text-indigo-600 hover:underline">
                            View Item Details
                        </Link>
                        <div className="flex gap-4 mt-2">
                            <img src={item.Image1} className="w-60 h-auto border rounded" alt="Image 1" />
                            <img src={item.Image2} className="w-60 h-auto border rounded" alt="Image 2" />
                        </div>
                    </div>
                </div>

                {claim.ClaimStatus === 'In Process' && (
                    <div className="mt-8">
                        <div className="flex gap-4">
                            <button onClick={() => setInvoice('claim')} className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">CLAIM</button>
                            <button onClick={() => setInvoice('reject')} className="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">REJECT</button>
                        </div>

                        {invoice && (
                            <div className="mt-6 p-4 bg-gray-100 border rounded">
                                <h3 className="text-lg font-semibold mb-2">Invoice Summary</h3>
                                <div className="space-y-1 text-gray-800 text-sm">
                                    <p><strong>Claim ID:</strong> {claim.ClaimID}</p>
                                    <p><strong>Item ID:</strong> {item.ItemID}</p>
                                    <p><strong>Item Name:</strong> {item.ItemName}</p>
                                    <p><strong>Item Status:</strong> {item.Status}</p>
                                    <p><strong>Claimed By:</strong> {user.FirstName} {user.LastName} (ID: {user.UserID})</p>
                                    <p><strong>Claim Date:</strong> {claim.ClaimDate}</p>
                                    <p><strong>Description:</strong> {item.Description}</p>
                                    <p><strong>Location:</strong> {item.Location}</p>
                                </div>

                                <div className="mt-4 flex gap-4">
                                    <button
                                        onClick={() => updateStatus(`/admin/claims/${claim.ClaimID}/details/claimed`)}
                                        className={`bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded ${invoice === 'claim' ? '' : 'hidden'}`}
                                    >
                                        Confirm Claim
                                    </button>
                                    <button
                                        onClick={() => updateStatus(`/admin/claims/${claim.ClaimID}/details/rejected`)}
                                        className={`bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded ${invoice === 'reject' ? '' : 'hidden'}`}
                                    >
                                        Confirm Rejection
                                    </button>
                                    <button onClick={() => setInvoice(null)} className="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        )}
                    </div>
                )}
            </div>
        </AdminSidebar>
    );
}
