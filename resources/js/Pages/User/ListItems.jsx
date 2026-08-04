import { useForm } from '@inertiajs/react';
import UserSidebar from '@/Layouts/UserSidebar';

export default function ListItems() {
    const { data, setData, post, processing, errors } = useForm({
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
        post('/user/reports/submit');
    }

    function setImage(index, files) {
        const file = files[0] || null;
        const next = [...data.images];
        next[index] = file;
        setData('images', next);
    }

    return (
        <UserSidebar>
            <div className="p-6 bg-white rounded shadow w-full">
                <h2 className="text-2xl font-semibold text-teal-700 mb-6 flex items-center">
                    <svg className="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    List an Item
                </h2>

                <form onSubmit={submit} encType="multipart/form-data" className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div className="space-y-4">
                        <div>
                            <label htmlFor="item_type" className="block text-teal-700 font-medium">Item Type</label>
                            <input
                                type="text"
                                id="item_type"
                                value={data.item_type}
                                onChange={(e) => setData('item_type', e.target.value)}
                                placeholder="Item type"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                            />
                            {errors.item_type && <p className="text-red-500 text-sm mt-1">{errors.item_type}</p>}
                        </div>
                        <div>
                            <label htmlFor="item_name" className="block text-teal-700 font-medium">Item Name</label>
                            <input
                                type="text"
                                id="item_name"
                                value={data.item_name}
                                onChange={(e) => setData('item_name', e.target.value)}
                                placeholder="Item name"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                            />
                            {errors.item_name && <p className="text-red-500 text-sm mt-1">{errors.item_name}</p>}
                        </div>
                        <div>
                            <label htmlFor="area_found" className="block text-teal-700 font-medium">Area Found</label>
                            <input
                                type="text"
                                id="area_found"
                                value={data.area_found}
                                onChange={(e) => setData('area_found', e.target.value)}
                                placeholder="Location found"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                            />
                            {errors.area_found && <p className="text-red-500 text-sm mt-1">{errors.area_found}</p>}
                        </div>
                        <div>
                            <label className="block text-teal-700 font-medium">Add Images</label>
                            <div className="flex space-x-4">
                                <label className="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                                    <input
                                        type="file"
                                        accept="image/*"
                                        className="hidden"
                                        onChange={(e) => setImage(0, e.target.files)}
                                    />
                                    <svg className="w-10 h-10 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </label>
                                <label className="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                                    <input
                                        type="file"
                                        accept="image/*"
                                        className="hidden"
                                        onChange={(e) => setImage(1, e.target.files)}
                                    />
                                    <svg className="w-10 h-10 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </label>
                            </div>
                            {errors.images && <p className="text-red-500 text-sm mt-1">{errors.images}</p>}
                        </div>
                    </div>

                    <div className="space-y-4">
                        <div>
                            <label htmlFor="date_found" className="block text-teal-700 font-medium">Date Found</label>
                            <input
                                type="date"
                                id="date_found"
                                value={data.date_found}
                                onChange={(e) => setData('date_found', e.target.value)}
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                            />
                            {errors.date_found && <p className="text-red-500 text-sm mt-1">{errors.date_found}</p>}
                        </div>
                        <div>
                            <label htmlFor="description" className="block text-teal-700 font-medium">Description</label>
                            <textarea
                                id="description"
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                                placeholder="Enter description..."
                                rows="4"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                            ></textarea>
                            {errors.description && <p className="text-red-500 text-sm mt-1">{errors.description}</p>}
                        </div>
                        <div>
                            <label htmlFor="contact_no" className="block text-teal-700 font-medium">Contact No</label>
                            <input
                                type="text"
                                id="contact_no"
                                value={data.contact_no}
                                onChange={(e) => setData('contact_no', e.target.value)}
                                placeholder="Contact number"
                                className="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                            />
                            {errors.contact_no && <p className="text-red-500 text-sm mt-1">{errors.contact_no}</p>}
                        </div>
                    </div>

                    <div className="md:col-span-2 flex justify-end">
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-teal-600 hover:bg-teal-700 text-black font-medium px-6 py-2 rounded"
                        >
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </UserSidebar>
    );
}
