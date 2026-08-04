import { Link, useForm } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';

export default function ClaimSubmitReport({ item, founder, now }) {
    const { data, setData, post, processing, errors } = useForm({
        claimer_name: '',
    });

    const dateRequested = now ? new Date(now).toLocaleDateString('en-CA') : '';
    const timeRequested = now ? new Date(now).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) : '';

    function submit(e) {
        e.preventDefault();
        post(`/admin/reports/claim/items/${item.ItemID}/submit`);
    }

    return (
        <AdminSidebar>
            <div className="p-6 bg-white rounded shadow w-full">
                <div className="flex items-center mb-4 mt-2">
                    <Link href="/admin/reports" className="mr-3 flex-shrink-0" title="Back">
                        <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                    </Link>
                    <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Claim Request</h1>
                </div>

                <form onSubmit={submit} encType="multipart/form-data" className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div className="space-y-4">
                        <div className="flex items-center">
                            <label className="w-1/3 font-medium text-[#0F9E99]">Claim ID:</label>
                            <p className="w-2/3 text-gray-800">Generating...</p>
                        </div>
                        <div className="flex items-center">
                            <label className="w-1/3 font-medium text-[#0F9E99]">Item ID:</label>
                            <p className="w-2/3 text-gray-800">{item.ItemID}</p>
                        </div>
                        <div className="flex items-center">
                            <label className="w-1/3 font-medium text-[#0F9E99]">Date Requested:</label>
                            <p className="w-2/3 text-gray-800">{dateRequested}</p>
                        </div>
                        <div className="flex items-center">
                            <label className="w-1/3 font-medium text-[#0F9E99]">Time Requested:</label>
                            <p className="w-2/3 text-gray-800">{timeRequested}</p>
                        </div>
                        <div className="flex items-center">
                            <label className="w-1/3 font-medium text-[#0F9E99]">Claim Status:</label>
                            <p className="w-2/3 text-green-600 font-semibold">Claimed</p>
                        </div>
                        <div className="flex items-center">
                            <label htmlFor="claimer_name" className="w-1/3 font-medium text-[#0F9E99]">Claimed By:</label>
                            <input
                                type="text"
                                id="claimer_name"
                                name="claimer_name"
                                required
                                value={data.claimer_name}
                                onChange={(e) => setData('claimer_name', e.target.value)}
                                className="w-2/3 border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                        </div>
                        {errors.claimer_name && <p className="text-red-500 text-sm mt-1">{errors.claimer_name}</p>}
                    </div>

                    <div className="space-y-4">
                        <div>
                            <label className="block text-[#0F9E99] font-medium mb-2">Item Images</label>
                            <div className="flex gap-4 flex-wrap">
                                {item.Image1 && <img src={item.Image1} alt="Item Image 1" className="w-40 h-40 object-cover border border-gray-300 rounded-md" />}
                                {item.Image2 && <img src={item.Image2} alt="Item Image 2" className="w-40 h-40 object-cover border border-gray-300 rounded-md" />}
                            </div>
                        </div>
                    </div>

                    <div className="md:col-span-2 flex justify-end mt-4">
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-[#0F9E99] hover:bg-[#127e7d] text-white font-medium px-6 py-2 rounded transition duration-200"
                        >
                            Submit Claim
                        </button>
                    </div>
                </form>
            </div>
        </AdminSidebar>
    );
}
