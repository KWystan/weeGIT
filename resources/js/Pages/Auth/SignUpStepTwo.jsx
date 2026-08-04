import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthLayout from '@/Components/AuthLayout';

export default function SignUpStepTwo() {
    const { data, setData, post, processing, errors } = useForm({
        Username: '',
        Password: '',
        ConfirmPassword: '',
    });
    const [showPassword, setShowPassword] = useState(false);
    const [showConfirm, setShowConfirm] = useState(false);

    function submit(e) {
        e.preventDefault();
        post('/signup/step2');
    }

    return (
        <AuthLayout heading="Almost there!" subheading="Create your account credentials">
            <div className="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Sign Up</div>
            <form onSubmit={submit} className="space-y-5">
                <div>
                    <label className="block text-teal-700 mb-1">Username</label>
                    <input
                        value={data.Username}
                        onChange={(e) => setData('Username', e.target.value)}
                        type="text"
                        className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.Username ? 'border-red-500' : ''}`}
                        placeholder="Choose a username"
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
                            placeholder="Create a password"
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
                <div>
                    <label className="block text-teal-700 mb-1">Confirm Password</label>
                    <div className="relative">
                        <input
                            value={data.ConfirmPassword}
                            onChange={(e) => setData('ConfirmPassword', e.target.value)}
                            type={showConfirm ? 'text' : 'password'}
                            className={`w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition ${errors.ConfirmPassword ? 'border-red-500' : ''}`}
                            placeholder="Confirm your password"
                        />
                        <button
                            type="button"
                            onClick={() => setShowConfirm(!showConfirm)}
                            className="absolute right-2 top-1/2 -translate-y-1/2 focus:outline-none transform"
                        >
                            <img
                                src={showConfirm ? '/icons/eyeOpen.png' : '/icons/eyeClose.png'}
                                alt="Toggle confirm password visibility"
                                className="w-4 h-4"
                            />
                        </button>
                    </div>
                    {errors.ConfirmPassword && <p className="text-red-500 text-sm mt-1">{errors.ConfirmPassword}</p>}
                </div>
                <button
                    type="submit"
                    disabled={processing}
                    className="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
                >
                    Sign Up
                </button>
            </form>
            <div className="text-center mt-4 text-sm">
                Already have an account?{' '}
                <Link href="/login" className="text-teal-700 font-bold hover:underline">Login here</Link>
            </div>
        </AuthLayout>
    );
}
