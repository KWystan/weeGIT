import { Link, router } from '@inertiajs/react';
import UserSidebar from '@/Layouts/UserSidebar';
import Confirm from '@/Components/Confirm';

export default function ClaimDetails({ claim, item, user }) {
    async function deleteClaim(e) {
        e.preventDefault();
        if (await Confirm({ text: 'Delete this claim?' })) {
            router.delete(`/user/claims/${claim.ClaimID}/delete`);
        }
    }

    return (
        <UserSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/user/dashboard" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Claim Request</h1>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 mb-6">
                <p><span className="font-semibold">Item ID:</span> {item.ItemID}</p>
                <p><span className="font-semibold">Item Type:</span> {item.Type}</p>
                <p><span className="font-semibold">Item Name:</span> {item.ItemName}</p>
                <p><span className="font-semibold">Date Found:</span> {item.Date}</p>
                <p className="md:col-span-2"><span className="font-semibold">Description:</span> {item.Description}</p>
                <p><span className="font-semibold">Area Found:</span> {item.Location}</p>
                <p><span className="font-semibold">Status:</span> {claim.ClaimStatus}</p>
                <p className="md:col-span-2"><span className="font-semibold">Proof of Ownership:</span> {claim.Message}</p>
            </div>

            <form onSubmit={deleteClaim} className="mb-6">
                <button type="submit" className="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg">
                    Delete Claim
                </button>
            </form>

            <div>
                <p className="font-semibold mb-2">Item Images:</p>
                <div className="flex gap-4 flex-wrap">
                    <img src={item.Image1} alt="Image 1" className="w-72 h-auto border border-gray-300 rounded shadow" />
                    <img src={item.Image2} alt="Image 2" className="w-72 h-auto border border-gray-300 rounded shadow" />
                </div>
            </div>
        </UserSidebar>
    );
}
