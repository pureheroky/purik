import { Head } from '@inertiajs/react';
import UserForm from '@/components/users/user-form';
import { index, update } from '@/routes/admin/users';
import type { User } from '@/types';

export default function EditUser({ user }: { user: User }) {
    return (
        <>
            <Head title={`Edit ${user.name}`} />

            <div className="mx-auto w-full max-w-xl space-y-6 p-4 lg:p-6">
                <h1 className="font-pixel text-3xl font-semibold">
                    Edit {user.name}
                </h1>

                <UserForm
                    form={update.form(user)}
                    user={user}
                    submitLabel="Save changes"
                />
            </div>
        </>
    );
}

EditUser.layout = {
    breadcrumbs: [
        {
            title: 'Manage players',
            href: index(),
        },
    ],
};
