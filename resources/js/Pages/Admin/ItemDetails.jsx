import { Link, router } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';
import Confirm from '@/Components/Confirm';

export default function ItemDetails({ item, user }) {
    async function deleteItem(e) {
        e.preventDefault();
        if (await Confirm({ text: 'Delete this item?' })) {
            router.delete(`/admin/details/${item.ItemID}`);
        }
    }

    return (
        <AdminSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/admin/items" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Item Details</h1>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 mb-6">
                <p><span className="font-semibold">Item ID:</span> {item.ItemID}</p>
                <p><span className="font-semibold">Type:</span> {item.Type}</p>
                <p><span className="font-semibold">Item Name:</span> {item.ItemName}</p>
                <p><span className="font-semibold">Found By:</span> {item.FounderName}</p>
                <p><span className="font-semibold">Date:</span> {item.Date}</p>
                <p><span className="font-semibold">Description:</span> {item.Description}</p>
                <p><span className="font-semibold">Area Found:</span> {item.Location}</p>
                <p><span className="font-semibold">Contact Number:</span> {user ? user.ContactNumber : 'N/A'}</p>
                <p className="md:col-span-2"><span className="font-semibold">Status:</span> {item.Status}</p>
            </div>

            <h2 className="text-lg font-semibold mb-2">Item Images</h2>
            <div className="flex gap-4 mb-6">
                <img src={item.Image1} alt="Image 1" className="w-64 border rounded shadow-sm" />
                <img src={item.Image2} alt="Image 2" className="w-64 border rounded shadow-sm" />
            </div>

            <div className="flex gap-4">
                <form onSubmit={deleteItem}>
                    <button type="submit" className="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                        Delete
                    </button>
                </form>

                <Link href={`/admin/items/details/${item.ItemID}/claims`}>
                    <button className="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        View Claim Requests
                    </button>
                </Link>
            </div>
        </AdminSidebar>
    );
}
