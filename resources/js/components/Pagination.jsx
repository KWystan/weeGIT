import { useState } from 'react';

/**
 * Client-side pagination (10 rows/page), porting the duplicated inline
 * Blade pagination JS. `renderRow` is a function receiving one item.
 */
export default function Pagination({ items, renderRow, rowsPerPage = 10 }) {
    const [currentPage, setCurrentPage] = useState(1);
    const totalPages = Math.max(1, Math.ceil(items.length / rowsPerPage));
    const start = (currentPage - 1) * rowsPerPage;
    const visible = items.slice(start, start + rowsPerPage);

    return (
        <>
            {items.length === 0 ? (
                <p className="text-gray-500">No items found.</p>
            ) : (
                <>
                    {visible.map(renderRow)}
                    {totalPages > 1 && (
                        <div className="flex justify-end items-center mt-4 gap-2">
                            <button
                                type="button"
                                onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                disabled={currentPage === 1}
                                className="px-4 py-1 border-2 rounded disabled:opacity-50"
                                style={{ borderColor: '#0F9E99', backgroundColor: '#0F9E99', color: 'white' }}
                            >
                                Previous
                            </button>
                            <span className="mx-2 text-teal-700">
                                Page {currentPage} of {totalPages}
                            </span>
                            <button
                                type="button"
                                onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                disabled={currentPage === totalPages}
                                className="px-4 py-1 border-2 rounded disabled:opacity-50"
                                style={{ borderColor: '#0F9E99', backgroundColor: '#0F9E99', color: 'white' }}
                            >
                                Next
                            </button>
                        </div>
                    )}
                </>
            )}
        </>
    );
}
