import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthLayout from '@/Components/AuthLayout';

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({
        Username: '',
        Password: '',
    });
    const [showPassword, setShowPassword] = useState(false);

    function submit(e) {
        e.preventDefault();
        post('/login');
    }

    return (
        <AuthLayout heading="Welcome back!" subheading="Log in to your weeGIT account">
            <div className="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Login</div>
            <form onSubmit={submit} className="space-y-5">
                <div>
                    <label className="block text-teal-700 mb-1">Username</label>
                    <input
                        value={data.Username}
                        onChange={(e) => setData('Username', e.target.value)}
                        type="text"
                        className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.Username ? 'border-red-500' : ''}`}
                        placeholder="Enter your username"
                    />
                    {errors.Username && <p className="text-red-500 text-sm mt-1">{errors.Username}</p>}
                </div>
                <div>
                    <label className="block text-teal-700 mb-1">Password</label>
                    <div className="relative">
                        <input
                            value={data.Password}
                            onChange={(e) => setData('Password', e.target.value)}
                            type={showPassword ? 'text' : 'password'}
                            className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.Password ? 'border-red-500' : ''}`}
                            placeholder="Enter your password"
                        />
                        <button
                            type="button"
                            onClick={() => setShowPassword(!showPassword)}
                            className="absolute right-2 top-1/2 -translate-y-1/2 focus:outline-none transform"
                        >
                            <img
                                src={showPassword ? '/icons/eyeOpen.png' : '/icons/eyeClose.png'}
                                alt="Toggle password visibility"
                                className="w-4 h-4"
                            />
                        </button>
                    </div>
                    {errors.Password && <p className="text-red-500 text-sm mt-1">{errors.Password}</p>}
                </div>

                <button
                    type="submit"
                    disabled={processing}
                    className="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
                >
                    Login
                </button>
            </form>
            <div className="text-center mt-4 text-sm">
                Don't have an account?{' '}
                <Link href="/signup/step1" className="text-teal-700 font-bold hover:underline">Sign up here</Link>
            </div>
        </AuthLayout>
    );
}
