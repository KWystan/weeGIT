import { Link } from '@inertiajs/react';
import AdminSidebar from '@/Layouts/AdminSidebar';

export default function Reports() {
    return (
        <AdminSidebar>
            <div className="flex items-center mb-4 mt-2">
                <Link href="/admin/dashboard" className="mr-3 flex-shrink-0" title="Back">
                    <img src="/icons/back.png" alt="Back" className="w-7 h-7 hover:opacity-80 transition" />
                </Link>
                <h1 className="heading text-2xl" style={{ color: '#0F9E99' }}>Lost and Found Reports</h1>
            </div>
            <div className="flex flex-col gap-16 mt-20 items-center">
                <Link href="/admin/report/found">
                    <div className="w-full max-w-2xl rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-5 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105">
                        <div className="card-title">Create Found Report</div>
                        <div className="card-content flex items-center justify-between mt-2">
                            <i className="fa-solid fa-box-open text-2xl" style={{ color: '#0F9E99' }}></i>
                        </div>
                    </div>
                </Link>
                <Link href="/admin/reports/claim/items">
                    <div className="w-full max-w-2xl rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-5 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105">
                        <div className="card-title">Create Claim Report</div>
                        <div className="card-content flex items-center justify-between mt-2">
                            <i className="fa-solid fa-clipboard-check text-2xl" style={{ color: '#0F9E99' }}></i>
                        </div>
                    </div>
                </Link>
            </div>
        </AdminSidebar>
    );
}
