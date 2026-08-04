import UserSidebar from '@/Layouts/UserSidebar';

export default function AboutUs() {
    return (
        <UserSidebar>
            <div className="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
                <h1 className="text-2xl font-bold text-[#159895] mb-4">About weeGIT</h1>
                <p className="text-gray-700 leading-relaxed mb-4">
                    weeGIT is a lost-and-found platform that helps students and campus personnel find and return misplaced items easily.
                </p>
                <p className="text-gray-700 leading-relaxed mb-4">
                    Our mission is to create a connected and responsible community where everyone looks out for one another. Whether it's a water bottle, umbrella, or smartphone, weeGIT makes it easier to report and reclaim lost items.
                </p>
                <p className="text-gray-700 leading-relaxed">
                    Built with love using Laravel, React, and Tailwind CSS.
                </p>
            </div>
        </UserSidebar>
    );
}
