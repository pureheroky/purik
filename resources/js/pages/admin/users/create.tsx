import { Head } from '@inertiajs/react';
import UserForm from '@/components/users/user-form';
import { create, index, store } from '@/routes/admin/users';

export default function CreateUser() {
    return (
        <>
            <Head title="New player" />

            <div className="mx-auto w-full max-w-xl space-y-6 p-4 lg:p-6">
                <h1 className="font-pixel text-3xl font-semibold">
                    New player
                </h1>

                <UserForm form={store.form()} submitLabel="Add player" />
            </div>
        </>
    );
}

CreateUser.layout = {
    breadcrumbs: [
        {
            title: 'Manage players',
            href: index(),
        },
        {
            title: 'New player',
            href: create(),
        },
    ],
};
