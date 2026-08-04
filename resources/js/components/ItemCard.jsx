import { Link } from '@inertiajs/react';

export default function ItemCard({ item }) {
    return (
        <Link href={`/user/dashboard/${item.ItemID}/display`} className="block">
            <div className="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-200">
                <img
                    src={item.Image2}
                    alt={`Image of ${item.ItemName}`}
                    className="w-full h-44 object-cover"
                />
                <div className="p-4">
                    <h2 className="text-teal-700 font-semibold truncate">{item.ItemName}</h2>
                    <p className="text-gray-600 text-sm mt-1 truncate">{item.Location}</p>
                </div>
            </div>
        </Link>
    );
}
