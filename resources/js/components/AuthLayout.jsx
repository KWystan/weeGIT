export default function AuthLayout({ heading, subheading, children }) {
    return (
        <div className="min-h-screen flex items-center justify-center py-12 relative overflow-hidden">
            {/* Background image with reduced opacity */}
            <img
                src="/icons/qh.jpg"
                alt="Background"
                className="absolute inset-0 w-full h-full object-cover opacity-90 pointer-events-none z-0"
            />
            {/* Main content above the background */}
            <div className="flex flex-col md:flex-row w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden relative z-10">
                {/* Left Side (Logo & Text) */}
                <div className="md:w-1/2 bg-teal-600 flex flex-col items-center justify-center p-8 text-white">
                    <img
                        src="/icons/primary.png"
                        alt="weeGIT Logo"
                        className="w-24 h-24 mb-6 animate-bounce"
                    />
                    <div className="heading text-2xl md:text-3xl font-bold mb-2 text-center">{heading}</div>
                    <div className="text-lg mb-1 text-center">{subheading}</div>
                    <img
                        src="/icons/secondary.png"
                        alt="weeGIT Text Logo"
                        className="w-32 mb-2"
                    />
                    <div className="text-sm opacity-80 text-center">it.</div>
                </div>
                {/* Right Side (Form) */}
                <div className="md:w-1/2 flex flex-col justify-center p-8">
                    {children}
                </div>
            </div>
        </div>
    );
}
