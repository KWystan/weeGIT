import { Link, router } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';

export default function ClaimItemDetails({ item, founder }) {
    return (
        <AdminSidebar>
            <div className="p-6 bg-white rounded shadow w-full">
                <div className="flex items-center mb-4 mt-2">
                    <Link href="/admin/reports" className="mr-3 flex-shrink-0" title="Back">
                        <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                    </Link>
                    <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Found Report</h1>
                </div>

                <div className="space-y-4 text-gray-800">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <p><strong className="text-[#0F9E99]">Item ID:</strong> {item.ItemID}</p>
                        <p><strong className="text-[#0F9E99]">Item Type:</strong> {item.Type}</p>
                        <p><strong className="text-[#0F9E99]">Item Name:</strong> {item.ItemName}</p>
                        <p><strong className="text-[#0F9E99]">Found By:</strong> {item.FounderName}</p>
                        <p><strong className="text-[#0F9E99]">Date Found:</strong> {item.Date}</p>
                        <p><strong className="text-[#0F9E99]">Area Found:</strong> {item.Location}</p>
                        <p className="md:col-span-2"><strong className="text-[#0F9E99]">Description:</strong> {item.Description}</p>
                        <p><strong className="text-[#0F9E99]">Status:</strong> {item.Status}</p>
                    </div>

                    <div>
                        <h3 className="text-lg font-medium text-[#0F9E99] mb-2">Item Images</h3>
                        <div className="flex gap-4 flex-wrap">
                            {item.Image1 && <img src={item.Image1} alt="Image 1" className="w-40 h-40 object-cover border border-gray-300 rounded-md" />}
                            {item.Image2 && <img src={item.Image2} alt="Image 2" className="w-40 h-40 object-cover border border-gray-300 rounded-md" />}
                        </div>
                    </div>

                    <div className="flex justify-end">
                        <button
                            onClick={() => router.get(`/admin/report/claims/items/${item.ItemID}/report/form`)}
                            className="bg-[#0F9E99] hover:bg-[#127e7d] text-white font-medium px-6 py-2 rounded transition duration-200"
                        >
                            Request Claim
                        </button>
                    </div>
                </div>
            </div>
        </AdminSidebar>
    );
}
