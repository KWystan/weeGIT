import Swal from 'sweetalert2';

/**
 * Promise wrapper around a SweetAlert2 confirmation dialog.
 * Resolves `true` when the user confirms, `false` otherwise.
 *
 * Usage: `if (await Confirm({ text: 'Delete this item?' })) { form.delete(url); }`
 */
export default async function Confirm({
    title = 'Are you sure?',
    text = 'You will not be able to undo this action.',
    confirmButtonText = 'Yes, continue',
    confirmButtonColor = '#009688',
    icon = 'warning',
}) {
    const result = await Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText: 'Cancel',
        confirmButtonColor,
        cancelButtonColor: '#6b7280',
    });

    return result.isConfirmed;
}
