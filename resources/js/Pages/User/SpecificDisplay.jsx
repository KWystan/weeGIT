import { Link, useForm } from '@inertiajs/react';
import UserSidebar from '@/Layouts/UserSidebar';

export default function SpecificDisplay({ item }) {
    const { data, setData, post, processing, errors } = useForm({
        message: '',
    });

    function submit(e) {
        e.preventDefault();
        post(`/user/dashboard/${item.ItemID}/display/submit`);
    }

    return (
        <UserSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/user/dashboard" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Found Item Details</h1>
            </div>

            <section>
                <form onSubmit={submit}>
                    <div className="flex flex-col md:flex-row gap-6">
                        {/* Image on the left */}
                        <div className="md:w-1/2">
                            <img src={item.Image2} alt="Item Image" className="w-full h-auto object-cover border rounded" />
                        </div>

                        {/* Details on the right */}
                        <div className="md:w-1/2 p-4 border rounded shadow">
                            <div className="card-title text-xl font-semibold">{item.ItemName}</div>
                            <p className="text-gray-600 mt-2">Location: {item.Location}</p>
                            <p className="text-gray-600 mt-2">Description: {item.Description}</p>
                            <p className="text-gray-600 mt-2">Found By (User ID): {item.FounderUserID}</p>
                            <p className="text-gray-600 mt-2">Date Found: {item.Date}</p>

                            <label htmlFor="message" className="block mt-4 font-medium">Proof of Ownership:</label>
                            <textarea
                                id="message"
                                name="message"
                                required
                                value={data.message}
                                onChange={(e) => setData('message', e.target.value)}
                                className="border border-gray-300 rounded w-full p-2 mt-1"
                                placeholder="Enter description or details to prove ownership..."
                            ></textarea>
                            {errors.message && <p className="text-red-500 text-sm mt-1">{errors.message}</p>}

                            <button
                                type="submit"
                                disabled={processing}
                                className="bg-[#0F9E99] hover:bg-[#127e7d] text-white font-medium px-6 py-2 rounded transition duration-200"
                            >
                                Send Claim Request
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </UserSidebar>
    );
}
