import { Link, useForm } from '@inertiajs/react';
import AuthLayout from '@/Components/AuthLayout';

export default function SignUpStepOne() {
    const { data, setData, post, processing, errors } = useForm({
        FirstName: '',
        LastName: '',
        ContactNumber: '',
        Email: '',
    });

    function submit(e) {
        e.preventDefault();
        post('/signup/step1');
    }

    return (
        <AuthLayout heading="Lost something?" subheading="I get it, You get it,">
            <div className="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Sign Up</div>
            <form onSubmit={submit} className="space-y-5">
                <div>
                    <label className="block text-teal-700 mb-1">First Name</label>
                    <input
                        value={data.FirstName}
                        onChange={(e) => setData('FirstName', e.target.value)}
                        type="text"
                        className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.FirstName ? 'border-red-500' : ''}`}
                        placeholder="Enter your first name"
                    />
                    {errors.FirstName && <p className="text-red-500 text-sm mt-1">{errors.FirstName}</p>}
                </div>
                <div>
                    <label className="block text-teal-700 mb-1">Last Name</label>
                    <input
                        value={data.LastName}
                        onChange={(e) => setData('LastName', e.target.value)}
                        type="text"
                        className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.LastName ? 'border-red-500' : ''}`}
                        placeholder="Enter your last name"
                    />
                    {errors.LastName && <p className="text-red-500 text-sm mt-1">{errors.LastName}</p>}
                </div>
                <div>
                    <label className="block text-teal-700 mb-1">Contact Number</label>
                    <input
                        value={data.ContactNumber}
                        onChange={(e) => setData('ContactNumber', e.target.value)}
                        type="text"
                        className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.ContactNumber ? 'border-red-500' : ''}`}
                        placeholder="Enter your contact number"
                    />
                    {errors.ContactNumber && <p className="text-red-500 text-sm mt-1">{errors.ContactNumber}</p>}
                </div>
                <div>
                    <label className="block text-teal-700 mb-1">Email</label>
                    <input
                        value={data.Email}
                        onChange={(e) => setData('Email', e.target.value)}
                        type="email"
                        className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.Email ? 'border-red-500' : ''}`}
                        placeholder="Enter your WVSU email"
                    />
                    {errors.Email && <p className="text-red-500 text-sm mt-1">{errors.Email}</p>}
                </div>
                <button
                    type="submit"
                    disabled={processing}
                    className="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
                >
                    Next
                </button>
            </form>
            <div className="text-center mt-4 text-sm">
                Already have an account?{' '}
                <Link href="/login" className="text-teal-700 font-bold hover:underline">Login here</Link>
            </div>
        </AuthLayout>
    );
}
