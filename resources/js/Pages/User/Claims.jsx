import { Link } from '@inertiajs/react';
import UserSidebar from '@/Layouts/UserSidebar';

export default function Claims({ claims, items }) {
    return (
        <UserSidebar>
            <h1 className="text-xl font-bold mb-6">Claims</h1>

            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                {claims.map((claim) => {
                    const item = items.find((i) => i.ItemID === claim.ItemID);
                    if (!item) return null;
                    return (
                        <Link key={claim.ClaimID} href={`/user/claims/${claim.ClaimID}/details`} className="block">
                            <div className="bg-white rounded-2xl shadow-md overflow-hidden transition duration-300 transform hover:scale-[1.03] hover:shadow-xl">
                                <img src={item.Image2} alt="Item Image" className="w-full h-48 object-cover" />
                                <div className="p-4">
                                    <h2 className="text-lg font-semibold">{item.ItemName}</h2>
                                    <p className="text-gray-500 text-sm mt-1">{item.Location}</p>
                                </div>
                            </div>
                        </Link>
                    );
                })}
            </div>
        </UserSidebar>
    );
}
