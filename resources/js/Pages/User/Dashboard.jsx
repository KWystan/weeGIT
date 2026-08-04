import { useState } from 'react';
import { router } from '@inertiajs/react';
import UserSidebar from '@/Layouts/UserSidebar';
import ItemCard from '@/Components/ItemCard';

export default function Dashboard({ items, filters }) {
    const [search, setSearch] = useState(filters?.search || '');

    function submitSearch(e) {
        e.preventDefault();
        router.get('/user/dashboard', { search }, { preserveState: true, replace: true });
    }

    return (
        <UserSidebar>
            {/* Search Bar */}
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-2xl font-bold text-[#123841] mb-4">Found Items</h1>
                <form onSubmit={submitSearch} className="relative w-1/3">
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Search weeGIT..."
                        autoComplete="off"
                        className="w-full pl-4 pr-10 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#2F5D8A]"
                    />
                    <button type="submit" className="absolute right-3 top-2 text-[#2F5D8A]">
                        <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            {/* Cards Section */}
            <section className="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 cards">
                {items.length === 0 ? (
                    <p className="text-gray-500 col-span-full">No items found.</p>
                ) : (
                    items.map((item) => <ItemCard key={item.ItemID} item={item} />)
                )}
            </section>
        </UserSidebar>
    );
}
