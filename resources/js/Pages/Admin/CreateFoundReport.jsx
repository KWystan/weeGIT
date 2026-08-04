import { Link, useForm } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';

export default function CreateFoundReport() {
    const { data, setData, post, processing, errors } = useForm({
        found_by: '',
        item_type: '',
        item_name: '',
        area_found: '',
        date_found: '',
        description: '',
        contact_no: '',
        images: [],
    });

    function submit(e) {
        e.preventDefault();
        post('/admin/reports/found/submit');
    }

    function setImage(index, files) {
        const file = files[0] || null;
        const next = [...data.images];
        next[index] = file;
        setData('images', next);
    }

    return (
        <AdminSidebar>
            <div className="p-6 bg-white rounded shadow w-full">
                <div className="flex items-center mb-4 mt-2">
                    <Link href="/admin/reports" className="mr-3 flex-shrink-0" title="Back">
                        <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                    </Link>
                    <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Found Report</h1>
                </div>

                <form onSubmit={submit} encType="multipart/form-data" className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div className="space-y-4">
                        <div>
                            <label htmlFor="found_by" className="block text-[#0F9E99] font-medium">Found By</label>
                            <input
                                type="text"
                                name="found_by"
                                id="found_by"
                                value={data.found_by}
                                onChange={(e) => setData('found_by', e.target.value)}
                                placeholder="Full Name"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                            {errors.found_by && <p className="text-red-500 text-sm mt-1">{errors.found_by}</p>}
                        </div>

                        <div>
                            <label htmlFor="item_type" className="block text-[#0F9E99] font-medium">Item Type</label>
                            <input
                                type="text"
                                name="item_type"
                                id="item_type"
                                value={data.item_type}
                                onChange={(e) => setData('item_type', e.target.value)}
                                placeholder="Item type"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                            {errors.item_type && <p className="text-red-500 text-sm mt-1">{errors.item_type}</p>}
                        </div>

                        <div>
                            <label htmlFor="item_name" className="block text-[#0F9E99] font-medium">Item Name</label>
                            <input
                                type="text"
                                name="item_name"
                                id="item_name"
                                value={data.item_name}
                                onChange={(e) => setData('item_name', e.target.value)}
                                placeholder="Item name"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                            {errors.item_name && <p className="text-red-500 text-sm mt-1">{errors.item_name}</p>}
                        </div>

                        <div>
                            <label htmlFor="area_found" className="block text-[#0F9E99] font-medium">Area Found</label>
                            <input
                                type="text"
                                name="area_found"
                                id="area_found"
                                value={data.area_found}
                                onChange={(e) => setData('area_found', e.target.value)}
                                placeholder="Location found"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                            {errors.area_found && <p className="text-red-500 text-sm mt-1">{errors.area_found}</p>}
                        </div>

                        <div>
                            <label className="block text-[#0F9E99] font-medium">Add Images</label>
                            <div className="flex space-x-4">
                                <label className="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                                    <input type="file" accept="image/*" className="hidden" onChange={(e) => setImage(0, e.target.files)} />
                                    <svg className="w-10 h-10 text-[#0F9E99]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </label>
                                <label className="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                                    <input type="file" accept="image/*" className="hidden" onChange={(e) => setImage(1, e.target.files)} />
                                    <svg className="w-10 h-10 text-[#0F9E99]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </label>
                            </div>
                            {errors.images && <p className="text-red-500 text-sm mt-1">{errors.images}</p>}
                        </div>
                    </div>

                    <div className="space-y-4">
                        <div>
                            <label htmlFor="date_found" className="block text-[#0F9E99] font-medium">Date Found</label>
                            <input
                                type="date"
                                name="date_found"
                                id="date_found"
                                value={data.date_found}
                                onChange={(e) => setData('date_found', e.target.value)}
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                            {errors.date_found && <p className="text-red-500 text-sm mt-1">{errors.date_found}</p>}
                        </div>

                        <div>
                            <label htmlFor="description" className="block text-[#0F9E99] font-medium">Description</label>
                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                                placeholder="Enter description..."
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            ></textarea>
                            {errors.description && <p className="text-red-500 text-sm mt-1">{errors.description}</p>}
                        </div>

                        <div>
                            <label htmlFor="contact_no" className="block text-[#0F9E99] font-medium">Contact No</label>
                            <input
                                type="text"
                                name="contact_no"
                                id="contact_no"
                                value={data.contact_no}
                                onChange={(e) => setData('contact_no', e.target.value)}
                                placeholder="Contact number"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"
                            />
                            {errors.contact_no && <p className="text-red-500 text-sm mt-1">{errors.contact_no}</p>}
                        </div>
                    </div>

                    <div className="md:col-span-2 flex justify-end">
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-[#0F9E99] hover:bg-[#0d8c89] text-white font-medium px-6 py-2 rounded transition"
                        >
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </AdminSidebar>
    );
}
