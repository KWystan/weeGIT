import { Link } from '@inertiajs/react';
import UserSidebar from '@/Layouts/UserSidebar';

function formatDate(timestamp) {
    return new Date(timestamp).toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
}

export default function Inbox({ messages }) {
    return (
        <UserSidebar>
            <h1 className="text-xl font-bold mb-4">Inbox</h1>

            {messages.length === 0 ? (
                <p>No messages yet.</p>
            ) : (
                <ul className="space-y-4">
                    {messages.map((message) => (
                        <Link key={message.MessageID} href={`/user/claims/${message.ClaimID}/details`}>
                            <li className="border border-gray-300 rounded p-4 shadow-sm bg-white">
                                <p className="text-gray-800">{message.MessageContent}</p>
                                <small className="text-gray-500">{formatDate(message.TimeStamp)}</small>
                            </li>
                        </Link>
                    ))}
                </ul>
            )}
        </UserSidebar>
    );
}
